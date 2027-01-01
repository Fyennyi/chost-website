<?php

declare(strict_types=1);

namespace App\Controller;

use App\Security\HcaptchaVerifier;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class HcaptchaController extends AbstractController
{
	public function __construct(private readonly HcaptchaVerifier $verifier)
	{
	}

	#[Route('/hcaptcha/verify', name: 'hcaptcha_verify', methods: ['POST'])]
	public function verify(Request $request): JsonResponse
	{
		$token = trim((string) ($request->getPayload()->all()['token'] ?? ''));
		if ($token === '' || \strlen($token) > 4096) {
			return $this->result(false, 400);
		}
		if (!$this->verifier->isConfigured()) {
			return $this->result(false, 503);
		}

		try {
			$verified = $this->verifier->verify($token);
		} catch (\RuntimeException) {
			return $this->result(false, 503);
		}

		return $this->result($verified, $verified ? 200 : 403);
	}

	private function result(bool $verified, int $status): JsonResponse
	{
		return new JsonResponse(['verified' => $verified], $status, ['Cache-Control' => 'no-store']);
	}
}
