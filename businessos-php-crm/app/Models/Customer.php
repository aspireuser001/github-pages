<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Customer
{
	public static function all(PDO $pdo): array
	{
		$stmt = $pdo->query('SELECT id, name, email, phone, created_at FROM customers ORDER BY created_at DESC');
		return $stmt->fetchAll();
	}

	public static function findById(PDO $pdo, int $id): ?array
	{
		$stmt = $pdo->prepare('SELECT id, name, email, phone FROM customers WHERE id = ?');
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	public static function create(PDO $pdo, string $name, ?string $email, ?string $phone): int
	{
		$stmt = $pdo->prepare('INSERT INTO customers (name, email, phone, created_at) VALUES (?, ?, ?, NOW())');
		$stmt->execute([$name, $email ?: null, $phone ?: null]);
		return (int)$pdo->lastInsertId();
	}

	public static function update(PDO $pdo, int $id, string $name, ?string $email, ?string $phone): void
	{
		$stmt = $pdo->prepare('UPDATE customers SET name = ?, email = ?, phone = ? WHERE id = ?');
		$stmt->execute([$name, $email ?: null, $phone ?: null, $id]);
	}

	public static function delete(PDO $pdo, int $id): void
	{
		$stmt = $pdo->prepare('DELETE FROM customers WHERE id = ?');
		$stmt->execute([$id]);
	}
}

