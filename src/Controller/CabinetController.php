<?php

declare(strict_types=1);

namespace App\Controller;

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
		private readonly CacheItemPoolInterface $cache,
		private readonly LoggerInterface $logger,
		#[Autowire('%env(MOFH_API_USERNAME)%')] private readonly string $apiUsername,
		#[Autowire('%env(MOFH_API_KEY)%')] private readonly string $apiKey,
		#[Autowire('%env(MOFH_PLAN)%')] private readonly string $plan,
		#[Autowire('%env(SITE_CONTROL_PANEL_URL)%')] private readonly string $panelUrl
	) {
	}

	#[Route('/cabinet/{view}/{id}', name: 'cabinet', requirements: ['view' => 'register|login|logout|new|site|password|settings', 'id' => '\d+'], defaults: ['view' => 'sites', 'id' => 0], methods: ['GET', 'POST'], locale: 'uk')]
	public function index(Request $request, string $view, int $id): Response
	{
		$session = $request->getSession();
		$token = $session->get('token') ?? bin2hex(random_bytes(32));
		$session->set('token', $token);
		$user = $session->has('user') ? $this->store->byId($session->get('user')) : null;
		$guest = \in_array($view, ['login', 'register'], true);

		if (!$user && !$guest) {
			return $this->redirectToRoute('cabinet', ['view' => 'login']);
		}
		if ($user && $guest) {
			return $this->redirectToRoute('cabinet');
		}

		$sites = $user ? $this->store->sites((int) $user['id']) : [];
		// Лише власні сайти: чужий id дає 404.
		$site = array_column($sites, null, 'id')[$id] ?? null;
		if (\in_array($view, ['site', 'password'], true) && !$site) {
			throw $this->createNotFoundException();
		}

		$error = null;
		if ($request->isMethod('POST')) {
			try {
				if (!hash_equals($token, $request->request->getString('token'))) {
					throw new \DomainException('Сторінка застаріла. Спробуйте ще раз.');
				}

				return $this->submit($request, $view, $user, $sites, $site);
			} catch (\DomainException $e) {
				$error = $e->getMessage();
			} catch (MofhException $e) {
				$this->logger->error('MOFH: '.$e->getMessage());
				$error = 'Сервер хостингу відхилив запит: '.$e->getMessage();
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
				$error ??= 'Не вдалося отримати свіжі дані від сервера хостингу.';
			}
		}

		$response = $this->render($guest ? 'cabinet/guest.html.twig' : 'cabinet/index.html.twig', [
			'page' => $view === 'register' ? 'signup' : 'login',
			'control_panel_url' => rtrim($this->panelUrl, '/'),
			'view' => $view === 'password' ? 'site' : $view,
			'user' => $user,
			'sites' => $sites,
			'site' => $site,
			'max' => self::MAX_SITES,
			'token' => $token,
			'error' => $error,
			'notices' => $session->getFlashBag()->get('notice'),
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

			return $this->redirectToRoute('cabinet', ['view' => 'login']);
		}

		if ($view === 'register' || $view === 'login') {
			$this->limit($view.$request->getClientIp(), $view === 'login' ? 10 : 5);
			$email = mb_strtolower(trim($input->getString('email')));
			if ($view === 'register') {
				if (!filter_var($email, FILTER_VALIDATE_EMAIL) || \strlen($password) < 8) {
					throw new \DomainException('Вкажіть справжній email і пароль від 8 символів.');
				}
				if ($this->store->byEmail($email)) {
					throw new \DomainException('Такий email уже зареєстрований.');
				}
				$id = $this->store->add($email, $password);
			} else {
				$found = $this->store->byEmail($email);
				if (!$found || !password_verify($password, $found['password'])) {
					throw new \DomainException('Неправильний email або пароль.');
				}
				$id = (int) $found['id'];
			}
			$session->migrate(true);
			$session->set('user', $id);

			return $this->redirectToRoute('cabinet');
		}

		if ($view === 'new') {
			if (\count($sites) >= self::MAX_SITES) {
				throw new \DomainException('Досягнуто ліміту: '.self::MAX_SITES.' сайти.');
			}
			$domain = strtolower(trim($input->getString('domain')));
			if (!preg_match('/^([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}$/', $domain)) {
				throw new \DomainException('Введіть домен повністю, наприклад mysite.example.com.');
			}
			$this->limit('create'.$user['id'], 5);
			if (!$this->api()->getDomain()->checkAvailability($domain)) {
				throw new \DomainException('Цей домен уже зайнятий.');
			}
			$account = 'c'.substr(bin2hex(random_bytes(4)), 0, 7);
			$secret = bin2hex(random_bytes(8));
			$created = $this->api()->getAccount()->create(new CreateAccountRequest($account, $secret, $user['email'], $domain, $this->plan));
			$new = $this->store->addSite((int) $user['id'], $account, $created->vPanelUsername, $domain, implode(', ', $created->nameservers));
			$this->addFlash('notice', "Сайт створено. Пароль VistaPanel (показуємо лише раз): $secret");

			return $this->redirectToRoute('cabinet', ['view' => 'site', 'id' => $new]);
		}

		if ($view === 'password') {
			if (!preg_match('/^[A-Za-z0-9]{8,32}$/', $password)) {
				throw new \DomainException('Пароль хостингу: від 8 до 32 латинських літер і цифр.');
			}
			$this->api()->getAccount()->changePassword($site['account'], $password);
			$this->addFlash('notice', 'Пароль VistaPanel змінено.');

			return $this->redirectToRoute('cabinet', ['view' => 'site', 'id' => $site['id']]);
		}
		if ($view === 'settings') {
			$this->limit('settings'.$user['id'], 10);
			if (!password_verify($input->getString('current'), $user['password']) || \strlen($password) < 8) {
				throw new \DomainException('Перевірте поточний пароль. Новий має бути від 8 символів.');
			}
			$this->store->setPassword((int) $user['id'], $password);
			$this->addFlash('notice', 'Пароль кабінету змінено.');

			return $this->redirectToRoute('cabinet', ['view' => 'settings']);
		}

		throw $this->createNotFoundException();
	}

	private function limit(string $key, int $max): void
	{
		$item = $this->cache->getItem('cabinet_'.hash('sha256', $key));
		[$count, $until] = $item->get() ?? [0, time() + 900];
		if ($count >= $max) {
			throw new \DomainException('Забагато спроб. Зачекайте 15 хвилин.');
		}
		$this->cache->save($item->set([$count + 1, $until])->expiresAt(new \DateTimeImmutable("@$until")));
	}

	private function api(): Client
	{
		if ($this->apiUsername === '' || $this->apiKey === '') {
			throw new \DomainException('Кабінет ще не підключений до сервера хостингу.');
		}

		return new Client(new Connection($this->apiUsername, $this->apiKey), new HttpClient(['timeout' => 20]), new HttpFactory());
	}
}
