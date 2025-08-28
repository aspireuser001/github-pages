<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class User
{
	public static function findByEmail(PDO $pdo, string $email): ?array
	{
		$stmt = $pdo->prepare('SELECT id, email, password_hash, name FROM users WHERE email = ? LIMIT 1');
		$stmt->execute([$email]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	public static function findById(PDO $pdo, int $id): ?array
	{
		$stmt = $pdo->prepare('SELECT id, email, name FROM users WHERE id = ? LIMIT 1');
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	public static function verifyLogin(PDO $pdo, string $email, string $password): ?array
	{
		$user = self::findByEmail($pdo, $email);
		if (!$user) {
			return null;
		}
		if (password_verify($password, $user['password_hash'])) {
			return $user;
		}
		return null;
	}
}

