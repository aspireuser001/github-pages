<?php
declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Database
{
	private static ?PDO $connection = null;

	public static function getConnection(array $config): PDO
	{
		if (self::$connection instanceof PDO) {
			return self::$connection;
		}

		$host = $config['db']['host'];
		$port = $config['db']['port'];
		$db = $config['db']['database'];
		$charset = $config['db']['charset'];
		$username = $config['db']['username'];
		$password = $config['db']['password'];

		$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

		$options = [
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		];

		try {
			self::$connection = new PDO($dsn, $username, $password, $options);
			return self::$connection;
		} catch (PDOException $e) {
			http_response_code(500);
			echo 'Database connection failed.';
			exit;
		}
	}
}

