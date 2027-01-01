<?php

declare(strict_types=1);

namespace App\Cabinet;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class Store
{
	private ?\PDO $pdo = null;

	public function __construct(#[Autowire('%kernel.project_dir%/var/data')] private readonly string $dir)
	{
	}

	private function query(string $sql, array $params = []): \PDOStatement
	{
		if ($this->pdo === null) {
			if (!is_dir($this->dir)) {
				mkdir($this->dir, 0700, true);
			}
			$this->pdo = new \PDO('sqlite:'.$this->dir.'/cabinet.sqlite');
			$this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
			$this->pdo->exec('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, email TEXT UNIQUE NOT NULL, password TEXT NOT NULL)');
			$this->pdo->exec('CREATE TABLE IF NOT EXISTS sites (id INTEGER PRIMARY KEY, user_id INTEGER NOT NULL, account TEXT NOT NULL, vp_username TEXT NOT NULL, domain TEXT NOT NULL, nameservers TEXT)');
			$this->pdo->exec('CREATE TABLE IF NOT EXISTS site_plans (site_id INTEGER PRIMARY KEY, plan_key TEXT NOT NULL)');
		}
		$statement = $this->pdo->prepare($sql);
		$statement->execute($params);

		return $statement;
	}

	public function byEmail(string $email): ?array
	{
		return $this->query('SELECT * FROM users WHERE email = ?', [$email])->fetch(\PDO::FETCH_ASSOC) ?: null;
	}

	public function byId(int $id): ?array
	{
		return $this->query('SELECT * FROM users WHERE id = ?', [$id])->fetch(\PDO::FETCH_ASSOC) ?: null;
	}

	public function add(string $email, string $password): int
	{
		$this->query('INSERT INTO users (email, password) VALUES (?, ?)', [$email, password_hash($password, PASSWORD_DEFAULT)]);

		return (int) $this->pdo->lastInsertId();
	}

	public function sites(int $userId): array
	{
		return $this->query('SELECT sites.*, site_plans.plan_key FROM sites LEFT JOIN site_plans ON site_plans.site_id = sites.id WHERE sites.user_id = ? ORDER BY sites.id', [$userId])->fetchAll(\PDO::FETCH_ASSOC);
	}

	public function addSite(int $userId, string $account, string $vpUsername, string $domain, string $nameservers, string $planKey): int
	{
		$this->query('SELECT 1');
		$pdo = $this->pdo ?? throw new \LogicException('The cabinet database is not initialized.');
		$pdo->beginTransaction();
		try {
			$this->query('INSERT INTO sites (user_id, account, vp_username, domain, nameservers) VALUES (?, ?, ?, ?, ?)', [$userId, $account, $vpUsername, $domain, $nameservers]);
			$siteId = (int) $pdo->lastInsertId();
			$this->query('INSERT INTO site_plans (site_id, plan_key) VALUES (?, ?)', [$siteId, $planKey]);
			$pdo->commit();
		} catch (\Throwable $e) {
			if ($pdo->inTransaction()) {
				$pdo->rollBack();
			}
			throw $e;
		}

		return $siteId;
	}

	public function setPassword(int $id, string $password): void
	{
		$this->query('UPDATE users SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
	}
}
