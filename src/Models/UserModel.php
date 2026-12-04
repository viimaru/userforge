<?php

namespace App\Models;

use App\Config\Database;

final class UserModel
{
	private Database $db;

	public function __construct(?Database $db = null)
	{
		$this->db = $db ?? new Database();
	}

	public function get(string $id): array
	{
		$query = "SELECT user_id, user_name, user_email, user_phone FROM users WHERE user_id = :user_id";
		$stmt = $this->db->exec($query, ['user_id' => $id]);

		return $stmt->fetch() ?: [];
	}

	public function create(string $id, string $user_name, string $user_email, string $user_phone): bool
	{
		$query = "INSERT INTO users (user_id, user_name, user_email, user_phone)
			VALUES (:user_id, :user_name, :user_email, :user_phone)";
		$stmt = $this->db->exec($query, [
			'user_id' => $id,
			'user_name' => $user_name,
			'user_email' => $user_email,
			'user_phone' => $user_phone,
		]);

		return $stmt->rowCount() > 0;
	}

	public function update(string $id, string $user_name, string $user_email, string $user_phone): bool
	{
		$query = "UPDATE users
			SET user_name = :user_name, user_email = :user_email, user_phone = :user_phone
			WHERE user_id = :user_id";
		$stmt = $this->db->exec($query, [
			'user_id' => $id,
			'user_name' => $user_name,
			'user_email' => $user_email,
			'user_phone' => $user_phone,
		]);

		return $stmt->rowCount() > 0;
	}

	public function delete(string $id): bool
	{
		$query = "DELETE FROM users WHERE user_id = :user_id";
		$stmt = $this->db->exec($query, ['user_id' => $id]);

		return $stmt->rowCount() > 0;
	}

	public static function __callStatic($name, $arguments)
	{
		return (new static())->$name(...$arguments);
	}
}
