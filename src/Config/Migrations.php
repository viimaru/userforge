<?php

namespace App\Config;

final class Migrations
{
	public static function run(Database $db): void
	{
		$db->exec("CREATE TABLE IF NOT EXISTS users (
			user_id TEXT PRIMARY KEY,
			user_name TEXT NOT NULL,
			user_email TEXT NOT NULL,
			user_phone TEXT NOT NULL
		)");
	}
}
