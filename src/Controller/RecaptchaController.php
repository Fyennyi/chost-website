<?php

declare(strict_types=1);

namespace App\Controller;

use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class RecaptchaController extends AbstractController
{
	public function __construct(
		#[Autowire('%env(SITE_RECAPTCHA_SECRET_KEY)%')]
		private readonly string $secretKey,
		#[Autowire('%env(SITE_DOMAIN)%')]
		private readonly string $siteDomain,
		private readonly LoggerInterface $logger
	) {
	}

	#[Route('/recaptcha/verify', name: 'recaptcha_verify', methods: ['POST'])]
	public function verify(Request $request): JsonResponse
	{
		$token = trim($request->request->getString('token'));
		if ($token === '' || \strlen($token) > 4096) {
			return $this->result(false, 400);
		}
		if ($this->secretKey === '' || $this->siteDomain === '') {
			return $this->result(false, 503);
		}

		try {
			$response = (new Client(['connect_timeout' => 3, 'timeout' => 8]))->post(
				'https://www.google.com/recaptcha/api/siteverify',
				['form_params' => ['secret' => $this->secretKey, 'response' => $token]]
			);
			$verification = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
		} catch (\Throwable) {
			$this->logger->warning('Could not reach the reCAPTCHA verification service.');

			return $this->result(false, 503);
		}
		if (!\is_array($verification)) {
			return $this->result(false, 502);
		}

		$domain = strtolower((string) preg_replace('/^www\./i', '', trim($this->siteDomain)));
		$hostname = strtolower((string) ($verification['hostname'] ?? ''));
		if (($verification['success'] ?? false) !== true || !\in_array($hostname, [$domain, 'www.'.$domain], true)) {
			return $this->result(false, 403);
		}

		return $this->result(true, 200);
	}

	private function result(bool $verified, int $status): JsonResponse
	{
		return new JsonResponse(['verified' => $verified], $status, ['Cache-Control' => 'no-store']);
	}
}
