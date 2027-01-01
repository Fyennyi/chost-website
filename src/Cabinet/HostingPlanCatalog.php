<?php

declare(strict_types=1);

namespace App\Cabinet;

final class HostingPlanCatalog
{
	/**
	 * @var array<string, array{package: string, translation: string}>
	 */
	private const PLANS = [
		'eco' => ['package' => 'Eco Chost', 'translation' => 'hosting_plan.eco'],
		'unlimited' => ['package' => 'Unlimited Chost', 'translation' => 'hosting_plan.unlimited'],
	];

	/**
	 * @return array<string, array{package: string, translation: string}>
	 */
	public function all(): array
	{
		return self::PLANS;
	}

	/**
	 * @return array{package: string, translation: string}|null
	 */
	public function get(string $key): ?array
	{
		return self::PLANS[$key] ?? null;
	}
}
