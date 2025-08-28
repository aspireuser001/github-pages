<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class Invoice
{
	public static function all(PDO $pdo): array
	{
		$sql = 'SELECT i.id, i.date, i.due_date, i.total, c.name AS customer_name
			FROM invoices i
			JOIN customers c ON c.id = i.customer_id
			ORDER BY i.date DESC, i.id DESC';
		$stmt = $pdo->query($sql);
		return $stmt->fetchAll();
	}

	public static function create(PDO $pdo, int $customer_id, string $date, ?string $due_date, float $total): int
	{
		$stmt = $pdo->prepare('INSERT INTO invoices (customer_id, date, due_date, total, created_at) VALUES (?, ?, ?, ?, NOW())');
		$stmt->execute([$customer_id, $date, $due_date, $total]);
		return (int)$pdo->lastInsertId();
	}
}

