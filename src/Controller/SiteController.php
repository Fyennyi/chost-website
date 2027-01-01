<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cabinet\HostingPlanCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SiteController extends AbstractController
{
	public function __construct(
		private readonly HostingPlanCatalog $plans,
		#[Autowire('%env(SITE_CONTROL_PANEL_URL)%')]
		private readonly string $controlPanelUrl,
		#[Autowire('%env(HCAPTCHA_SITE_KEY)%')]
		private readonly string $hcaptchaSiteKey
	) {
	}

	#[Route('/', name: 'site_root', methods: ['GET'])]
	public function root(): RedirectResponse
	{
		return $this->redirectToRoute('site_home', ['_locale' => 'uk']);
	}

	#[Route('/{_locale}/', name: 'site_home', requirements: ['_locale' => 'en|uk'], methods: ['GET'])]
	public function home(Request $request, string $_locale): Response
	{
		return $this->renderPage($request, $_locale, 'home');
	}

	#[Route(
		'/{_locale}/{page}/',
		name: 'site_page',
		requirements: ['_locale' => 'en|uk', 'page' => 'login|signup|support|whyus'],
		methods: ['GET']
	)]
	public function page(Request $request, string $_locale, string $page): Response
	{
		return $this->renderPage($request, $_locale, $page);
	}

	#[Route('/terms.php', name: 'site_terms', methods: ['GET'])]
	public function terms(): Response
	{
		return $this->render('pages/terms.html.twig', [
			'page' => 'terms',
			'control_panel_url' => rtrim($this->controlPanelUrl, '/'),
		]);
	}

	private function renderPage(Request $request, string $locale, string $page): Response
	{
		$context = [
			'page' => $page,
			'control_panel_url' => rtrim($this->controlPanelUrl, '/'),
			'hcaptcha_site_key' => $this->hcaptchaSiteKey,
		];
		$planKey = $request->query->getString('plan');
		$context['hosting_plan'] = $this->plans->get($planKey) !== null ? $planKey : '';

		if ($page === 'signup') {
			$context['registration_id'] = bin2hex(random_bytes(16));
		}
		if (\in_array($page, ['login', 'signup'], true)) {
			$session = $request->getSession();
			$token = $session->get('cabinet_auth_token');
			if (!\is_string($token)) {
				$token = bin2hex(random_bytes(32));
				$session->set('cabinet_auth_token', $token);
			}
			$errors = $session->getFlashBag()->get('cabinet_auth_error');
			$context['auth_token'] = $token;
			$context['auth_error'] = $errors[0] ?? null;
		}

		return $this->render(sprintf('pages/%s/%s.html.twig', $locale, $page), $context);
	}
}
