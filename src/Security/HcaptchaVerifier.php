<?php

declare(strict_types=1);

namespace App\Security;

use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class HcaptchaVerifier
{
	public function __construct(
		#[Autowire('%env(HCAPTCHA_SECRET_KEY)%')]
		private readonly string $secretKey,
		#[Autowire('%env(HCAPTCHA_SITE_KEY)%')]
		private readonly string $siteKey,
		private readonly LoggerInterface $logger
	) {
	}

	public function isConfigured(): bool
	{
		return $this->secretKey !== '' && $this->siteKey !== '';
	}

	public function verify(string $token): bool
	{
		if (!$this->isConfigured() || $token === '' || \strlen($token) > 4096) {
			return false;
		}

		try {
			$response = (new Client(['connect_timeout' => 3, 'timeout' => 8]))->post(
				'https://api.hcaptcha.com/siteverify',
				['form_params' => ['secret' => $this->secretKey, 'response' => $token, 'sitekey' => $this->siteKey]]
			);
			$verification = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
		} catch (\Throwable $exception) {
			$this->logger->warning('Could not reach the hCaptcha verification service.');

			throw new \RuntimeException('hCaptcha verification is unavailable.', 0, $exception);
		}

		return \is_array($verification) && ($verification['success'] ?? false) === true;
	}
}
