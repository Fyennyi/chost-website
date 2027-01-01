<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cabinet\HostingPlanCatalog;
use App\Cabinet\Store;
use Fyennyi\MofhApi\Client;
use Fyennyi\MofhApi\Connection;
use Fyennyi\MofhApi\Dto\Account\CreateAccountRequest;
use Fyennyi\MofhApi\Exception\MofhException;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Psr7\HttpFactory;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CabinetController extends AbstractController
{
	private const MAX_SITES = 3;

	public function __construct(
		private readonly Store $store,
		private readonly HostingPlanCatalog $plans,
		private readonly CacheItemPoolInterface $cache,
		private readonly LoggerInterface $logger,
		#[Autowire('%env(MOFH_API_USERNAME)%')] private readonly string $apiUsername,
		#[Autowire('%env(MOFH_API_KEY)%')] private readonly string $apiKey,
		#[Autowire('%env(csv:MOFH_RESELLER_DOMAINS)%')] private readonly array $resellerDomains,
		#[Autowire('%env(SITE_CONTROL_PANEL_URL)%')] private readonly string $panelUrl
	) {
	}

	#[Route('/{_locale}/cabinet/{view}/{id}', name: 'cabinet', requirements: ['_locale' => 'en|uk', 'view' => 'sites|logout|new|site|password|settings', 'id' => '\d+'], defaults: ['view' => 'sites', 'id' => 0], methods: ['GET', 'POST'])]
	public function index(Request $request, string $view, int $id): Response
	{
		$session = $request->getSession();
		$token = $session->get('token') ?? bin2hex(random_bytes(32));
		$session->set('token', $token);
		$user = $session->has('user') ? $this->store->byId($session->get('user')) : null;

		if (!$user) {
			$parameters = ['_locale' => $request->getLocale(), 'page' => 'login'];
			$plan = $this->plans->get($request->query->getString('plan'));
			if ($plan !== null) {
				$parameters['plan'] = $request->query->getString('plan');
			}

			return $this->redirectToRoute('site_page', $parameters);
		}

		$sites = $user ? $this->store->sites((int) $user['id']) : [];
		$pendingPlan = $session->get('pending_hosting_plan');
		$queryPlan = $request->query->getString('plan');
		$selectedPlan = '';
		if (is_string($pendingPlan) && $this->plans->get($pendingPlan) !== null) {
			$selectedPlan = $pendingPlan;
		} elseif ($this->plans->get($queryPlan) !== null) {
			$selectedPlan = $queryPlan;
		}
		// Лише власні сайти: чужий id дає 404.
		$site = array_column($sites, null, 'id')[$id] ?? null;
		if (\in_array($view, ['site', 'password'], true) && !$site) {
			throw $this->createNotFoundException();
		}

		$error = null;
		if ($request->isMethod('POST')) {
			try {
				if (!hash_equals($token, $request->request->getString('token'))) {
					throw new \DomainException($this->trans('cabinet.error.expired'));
				}

				return $this->submit($request, $view, $user, $sites, $site);
			} catch (\DomainException $e) {
				$error = $e->getMessage();
			} catch (MofhException $e) {
				$this->logger->error('MOFH: '.$e->getMessage());
				$error = $this->trans('cabinet.error.mofh', ['%message%' => $e->getMessage()]);
			}
		}
		if ($view === 'new' && $request->isMethod('POST')) {
			$submittedPlan = $request->request->getString('hosting_plan');
			if ($this->plans->get($submittedPlan) !== null) {
				$selectedPlan = $submittedPlan;
			}
		}

		$domains = [];
		$status = null;
		if ($view === 'site' || $view === 'password') {
			try {
				$domains = array_column($this->api()->getDomain()->getUserDomains($site['vp_username']), 'domain');
				$status = $this->api()->getDomain()->getUserByDomain($site['domain'])[0] ?? null;
			} catch (MofhException|\DomainException $e) {
				$this->logger->error('MOFH: '.$e->getMessage());
				$error ??= $this->trans('cabinet.error.hosting_unavailable');
			}
		}

		$response = $this->render('cabinet/index.html.twig', [
			'locale' => $request->getLocale(),
			'control_panel_url' => rtrim($this->panelUrl, '/'),
			'reseller_domains' => $this->configuredResellerDomains(),
			'view' => $view === 'password' ? 'site' : $view,
			'user' => $user,
			'sites' => $sites,
			'site' => $site,
			'max' => self::MAX_SITES,
			'token' => $token,
			'error' => $error,
			'notices' => $session->getFlashBag()->get('notice'),
			'hosting_plans' => $this->plans->all(),
			'selected_plan' => $selectedPlan,
			'domains' => $domains ?: array_filter([$site['domain'] ?? null]),
			'status' => $status,
			'panel_url' => 'https://cpanel.'.preg_replace('~^(https?://)?(cpanel\.)?~', '', rtrim($this->panelUrl, '/')),
		]);
		$response->headers->set('Cache-Control', 'no-store');
		$response->headers->set('X-Frame-Options', 'DENY');

		return $response;
	}

	private function submit(Request $request, string $view, ?array $user, array $sites, ?array $site): Response
	{
		$session = $request->getSession();
		$input = $request->request;
		$password = $input->getString('password');

		if ($view === 'logout') {
			$session->invalidate();

			return $this->redirectToRoute('site_page', ['_locale' => $request->getLocale(), 'page' => 'login']);
		}

		if ($view === 'new') {
			if (\count($sites) >= self::MAX_SITES) {
				throw new \DomainException($this->trans('cabinet.error.site_limit', ['%max%' => self::MAX_SITES]));
			}
			$subdomain = strtolower(trim($input->getString('subdomain')));
			$domainSuffix = strtolower(trim($input->getString('domain_suffix')));
			if (!preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $subdomain)) {
				throw new \DomainException($this->trans('cabinet.error.invalid_subdomain'));
			}
			if (!in_array($domainSuffix, $this->configuredResellerDomains(), true)) {
				throw new \DomainException($this->trans('cabinet.error.choose_domain'));
			}
			$planKey = $input->getString('hosting_plan');
			$plan = $this->plans->get($planKey);
			if ($plan === null) {
				throw new \DomainException($this->trans('cabinet.error.choose_plan'));
			}
			$domain = $subdomain.'.'.$domainSuffix;
			$this->limit('create'.$user['id'], 5);
			if (!$this->api()->getDomain()->checkAvailability($domain)) {
				throw new \DomainException($this->trans('cabinet.error.domain_taken'));
			}
			$availablePlans = array_map(
				static fn (\Fyennyi\MofhApi\Dto\System\Package $package): string => $package->name,
				$this->api()->getSystem()->getPackages()
			);
			if (!in_array($plan['package'], $availablePlans, true)) {
				throw new \DomainException($this->trans('cabinet.error.plan_unavailable'));
			}
			$account = 'c'.substr(bin2hex(random_bytes(4)), 0, 7);
			$secret = bin2hex(random_bytes(8));
			$created = $this->api()->getAccount()->create(new CreateAccountRequest($account, $secret, $user['email'], $domain, $plan['package']));
			$new = $this->store->addSite((int) $user['id'], $account, $created->vPanelUsername, $domain, implode(', ', $created->nameservers), $planKey);
			$session->remove('pending_hosting_plan');
			$this->addFlash('notice', $this->trans('cabinet.notice.site_created', ['%password%' => $secret]));

			return $this->redirectToRoute('cabinet', ['_locale' => $request->getLocale(), 'view' => 'site', 'id' => $new]);
		}

		if ($view === 'password') {
			if (!preg_match('/^[A-Za-z0-9]{8,32}$/', $password)) {
				throw new \DomainException($this->trans('cabinet.error.invalid_hosting_password'));
			}
			$this->api()->getAccount()->changePassword($site['account'], $password);
			$this->addFlash('notice', $this->trans('cabinet.notice.hosting_password_changed'));

			return $this->redirectToRoute('cabinet', ['_locale' => $request->getLocale(), 'view' => 'site', 'id' => $site['id']]);
		}
		if ($view === 'settings') {
			$this->limit('settings'.$user['id'], 10);
			if (!password_verify($input->getString('current'), $user['password']) || \strlen($password) < 8) {
				throw new \DomainException($this->trans('cabinet.error.invalid_portal_password'));
			}
			$this->store->setPassword((int) $user['id'], $password);
			$this->addFlash('notice', $this->trans('cabinet.notice.portal_password_changed'));

			return $this->redirectToRoute('cabinet', ['_locale' => $request->getLocale(), 'view' => 'settings']);
		}

		throw $this->createNotFoundException();
	}

	private function limit(string $key, int $max): void
	{
		$item = $this->cache->getItem('cabinet_'.hash('sha256', $key));
		[$count, $until] = $item->get() ?? [0, time() + 900];
		if ($count >= $max) {
			throw new \DomainException($this->trans('cabinet.error.rate_limited'));
		}
		$this->cache->save($item->set([$count + 1, $until])->expiresAt(new \DateTimeImmutable("@$until")));
	}

	/** @return list<string> */
	private function configuredResellerDomains(): array
	{
		$domains = array_map(static fn (string $domain): string => strtolower(trim($domain)), $this->resellerDomains);
		$domains = array_filter($domains, static fn (string $domain): bool => preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $domain) === 1);

		return array_values(array_unique($domains));
	}

	private function api(): Client
	{
		if ($this->apiUsername === '' || $this->apiKey === '') {
			throw new \DomainException($this->trans('cabinet.error.not_connected'));
		}

		return new Client(new Connection($this->apiUsername, $this->apiKey), new HttpClient(['timeout' => 20]), new HttpFactory());
	}
}
