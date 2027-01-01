<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SiteController extends AbstractController
{
	public function __construct(
		#[Autowire('%env(SITE_CONTROL_PANEL_URL)%')]
		private readonly string $controlPanelUrl,
		#[Autowire('%env(SITE_RECAPTCHA_SITE_KEY)%')]
		private readonly string $recaptchaSiteKey
	) {
	}

	#[Route('/', name: 'site_root', methods: ['GET'])]
	public function root(): RedirectResponse
	{
		return $this->redirectToRoute('site_home', ['_locale' => 'uk']);
	}

	#[Route('/{_locale}/', name: 'site_home', requirements: ['_locale' => 'en|ru|uk'], methods: ['GET'])]
	public function home(string $_locale): Response
	{
		return $this->renderPage($_locale, 'home');
	}

	#[Route(
		'/{_locale}/{page}/',
		name: 'site_page',
		requirements: ['_locale' => 'en|ru|uk', 'page' => 'login|signup|support|whyus'],
		methods: ['GET']
	)]
	public function page(string $_locale, string $page): Response
	{
		return $this->renderPage($_locale, $page);
	}

	#[Route('/terms.php', name: 'site_terms', methods: ['GET'])]
	public function terms(): Response
	{
		return $this->render('pages/terms.html.twig', [
			'page' => 'terms',
			'control_panel_url' => rtrim($this->controlPanelUrl, '/'),
		]);
	}

	private function renderPage(string $locale, string $page): Response
	{
		$context = [
			'page' => $page,
			'control_panel_url' => rtrim($this->controlPanelUrl, '/'),
			'recaptcha_site_key' => $this->recaptchaSiteKey,
		];

		if ($page === 'signup') {
			$context['registration_id'] = bin2hex(random_bytes(16));
		}

		return $this->render(sprintf('pages/%s/%s.html.twig', $locale, $page), $context);
	}
}
