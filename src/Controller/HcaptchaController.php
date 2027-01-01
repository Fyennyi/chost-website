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

final class HcaptchaController extends AbstractController
{
	public function __construct(
		#[Autowire('%env(HCAPTCHA_SECRET_KEY)%')]
		private readonly string $secretKey,
		#[Autowire('%env(HCAPTCHA_SITE_KEY)%')]
		private readonly string $siteKey,
		private readonly LoggerInterface $logger
	) {
	}

	#[Route('/hcaptcha/verify', name: 'hcaptcha_verify', methods: ['POST'])]
	public function verify(Request $request): JsonResponse
	{
		$token = trim((string) ($request->getPayload()->all()['token'] ?? ''));
		if ($token === '' || \strlen($token) > 4096) {
			return $this->result(false, 400);
		}
		if ($this->secretKey === '' || $this->siteKey === '') {
			return $this->result(false, 503);
		}

		try {
			$response = (new Client(['connect_timeout' => 3, 'timeout' => 8]))->post(
				'https://api.hcaptcha.com/siteverify',
				['form_params' => ['secret' => $this->secretKey, 'response' => $token, 'sitekey' => $this->siteKey]]
			);
			$verification = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
		} catch (\Throwable) {
			$this->logger->warning('Could not reach the hCaptcha verification service.');

			return $this->result(false, 503);
		}
		if (!\is_array($verification)) {
			return $this->result(false, 502);
		}

		if (($verification['success'] ?? false) !== true) {
			return $this->result(false, 403);
		}

		return $this->result(true, 200);
	}

	private function result(bool $verified, int $status): JsonResponse
	{
		return new JsonResponse(['verified' => $verified], $status, ['Cache-Control' => 'no-store']);
	}
}
