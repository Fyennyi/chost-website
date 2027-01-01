<?php

declare(strict_types=1);

namespace App\Controller;

use App\Cabinet\Store;
use App\Security\HcaptchaVerifier;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CabinetAuthController extends AbstractController
{
	public function __construct(
		private readonly Store $store,
		private readonly HcaptchaVerifier $hcaptcha,
		private readonly CacheItemPoolInterface $cache,
		#[Autowire('%kernel.environment%')]
		private readonly string $environment
	) {
	}

	#[Route('/{_locale}/{page}/', name: 'cabinet_auth_submit', requirements: ['_locale' => 'en|ru|uk', 'page' => 'login|signup'], methods: ['POST'])]
	public function submit(Request $request, string $_locale, string $page): RedirectResponse
	{
		$session = $request->getSession();
		$input = $request->request;
		$expectedToken = $session->get('cabinet_auth_token');
		if (!\is_string($expectedToken) || !hash_equals($expectedToken, $input->getString('auth_token'))) {
			return $this->fail($request, $_locale, $page, 'auth.error.expired');
		}

		$ip = $request->getClientIp() ?? 'unknown';
		$limit = $page === 'login' ? 10 : 5;
		if (!$this->allowAttempt($page.':'.$ip, $limit)) {
			return $this->fail($request, $_locale, $page, 'auth.error.rate_limited');
		}

		if ($this->hcaptcha->isConfigured()) {
			try {
				if (!$this->hcaptcha->verify($input->getString('captcha_token'))) {
					return $this->fail($request, $_locale, $page, 'auth.error.captcha');
				}
			} catch (\RuntimeException) {
				return $this->fail($request, $_locale, $page, 'auth.error.unavailable');
			}
		} elseif ($this->environment === 'prod') {
			return $this->fail($request, $_locale, $page, 'auth.error.unavailable');
		}

		$email = mb_strtolower(trim($input->getString('email')));
		$password = $input->getString('password');
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || \strlen($email) > 254 || \strlen($password) < 8 || \strlen($password) > 256) {
			return $this->fail($request, $_locale, $page, 'auth.error.invalid_form');
		}

		if ($page === 'signup') {
			if ($this->store->byEmail($email) !== null) {
				return $this->fail($request, $_locale, $page, 'auth.error.email_exists');
			}
			$userId = $this->store->add($email, $password);
		} else {
			$user = $this->store->byEmail($email);
			if ($user === null || !password_verify($password, $user['password'])) {
				return $this->fail($request, $_locale, $page, 'auth.error.credentials');
			}
			$userId = (int) $user['id'];
		}

		$session->migrate(true);
		$session->remove('cabinet_auth_token');
		$session->set('user', $userId);

		return $this->redirectToRoute('cabinet', ['_locale' => $_locale]);
	}

	private function allowAttempt(string $key, int $max): bool
	{
		$item = $this->cache->getItem('cabinet_auth_'.hash('sha256', $key));
		[$count, $until] = $item->get() ?? [0, time() + 900];
		if ($count >= $max) {
			return false;
		}
		$this->cache->save($item->set([$count + 1, $until])->expiresAt(new \DateTimeImmutable("@$until")));

		return true;
	}

	private function fail(Request $request, string $locale, string $page, string $message): RedirectResponse
	{
		$request->getSession()->getFlashBag()->add('cabinet_auth_error', $message);

		return $this->redirectToRoute('site_page', ['_locale' => $locale, 'page' => $page]);
	}
}
