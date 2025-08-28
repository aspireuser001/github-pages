<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Invoice;
use App\Models\Customer;
use PDO;

class InvoiceController
{
	private array $config;

	public function __construct(array $config)
	{
		$this->config = $config;
	}

	private function pdo(): PDO
	{
		return Database::getConnection($this->config);
	}

	public function index(): void
	{
		$invoices = Invoice::all($this->pdo());
		$this->render('invoices/index', compact('invoices'));
	}

	public function create(): void
	{
		$pdo = $this->pdo();
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$customer_id = (int)($_POST['customer_id'] ?? 0);
			$date = trim($_POST['date'] ?? '');
			$due_date = trim($_POST['due_date'] ?? '');
			$total = (float)($_POST['total'] ?? 0);
			if ($customer_id <= 0 || $date === '' || $total <= 0) {
				$_SESSION['flash'] = 'Customer, date and total are required';
				header('Location: ' . $this->url('index.php?route=invoice_create'));
				exit;
			}
			Invoice::create($pdo, $customer_id, $date, $due_date ?: null, $total);
			$_SESSION['flash'] = 'Invoice created';
			header('Location: ' . $this->url('index.php?route=invoices'));
			exit;
		}
		$customers = Customer::all($pdo);
		$this->render('invoices/form', compact('customers'));
	}

	private function render(string $view, array $params): void
	{
		extract($params);
		$flash = $_SESSION['flash'] ?? null;
		unset($_SESSION['flash']);
		$config = $this->config;
		$viewFile = __DIR__ . '/../../views/' . $view . '.php';
		require __DIR__ . '/../../views/layout.php';
	}

	private function url(string $path = ''): string
	{
		$base = rtrim($this->config['app']['base_url'], '/');
		$path = ltrim($path, '/');
		return $base . ($path ? '/' . $path : '');
	}
}

