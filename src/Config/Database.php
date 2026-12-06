<?php

namespace App\Config;

use PDO;

final class Database
{
	private PDO $conn;

	public function __construct(?string $dsn = null, ?string $username = null, ?string $password = null)
	{
		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];
		$dsn ??= $this->defaultDsn();
		$username ??= (string) (getenv("DB_USER") ?: "");
		$password ??= (string) (getenv("DB_PASSWORD") ?: "");
		$this->conn = new PDO($dsn, $username, $password, $options);
	}

	private function defaultDsn(): string
	{
		$dsn = getenv("DB_DSN");
		if ($dsn !== false && $dsn !== "") {
			return $dsn;
		}

		$path = dirname(__DIR__, 2)."/database/database.sqlite";
		$directory = dirname($path);
		if (!is_dir($directory)) {
			mkdir($directory, 0777, true);
		}

		return "sqlite:".$path;
	}

	public function exec(string $query, ?array $params = null): \PDOStatement
	{
		$stmt = $this->conn->prepare($query);
		$stmt->execute($params ?? []);
		return $stmt;
	}
}

