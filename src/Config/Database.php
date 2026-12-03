<?php

namespace App\Config;

use PDO;

final class Database
{
	private PDO $conn;

	public function __construct()
	{
		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];
		$dsn = sprintf("mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4", getenv("DB_HOST"), getenv("DB_PORT"), getenv("DB_NAME"));
		$this->conn = new PDO($dsn, getenv("DB_USER"), getenv("DB_PASSWORD"), $options);
	}

	public function exec(string $query, ?array $params = null): \PDOStatement
	{
		$stmt = $this->conn->prepare($query);
		$stmt->execute($params ?? []);
		return $stmt;
	}
}

