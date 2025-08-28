<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\Customer;
use PDO;

class CustomerController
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
		$customers = Customer::all($this->pdo());
		$this->render('customers/index', compact('customers'));
	}

	public function create(): void
	{
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			$phone = trim($_POST['phone'] ?? '');
			if ($name === '') {
				$_SESSION['flash'] = 'Name is required';
				header('Location: ' . $this->url('index.php?route=customer_create'));
				exit;
			}
			Customer::create($this->pdo(), $name, $email, $phone);
			$_SESSION['flash'] = 'Customer created';
			header('Location: ' . $this->url('index.php?route=customers'));
			exit;
		}
		$this->render('customers/form', ['customer' => null]);
	}

	public function edit(): void
	{
		$id = (int)($_GET['id'] ?? 0);
		if ($id <= 0) {
			header('Location: ' . $this->url('index.php?route=customers'));
			exit;
		}
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			$phone = trim($_POST['phone'] ?? '');
			if ($name === '') {
				$_SESSION['flash'] = 'Name is required';
				header('Location: ' . $this->url('index.php?route=customer_edit&id=' . $id));
				exit;
			}
			Customer::update($this->pdo(), $id, $name, $email, $phone);
			$_SESSION['flash'] = 'Customer updated';
			header('Location: ' . $this->url('index.php?route=customers'));
			exit;
		}
		$customer = Customer::findById($this->pdo(), $id);
		$this->render('customers/form', compact('customer'));
	}

	public function delete(): void
	{
		$id = (int)($_GET['id'] ?? 0);
		if ($id > 0) {
			Customer::delete($this->pdo(), $id);
			$_SESSION['flash'] = 'Customer deleted';
		}
		header('Location: ' . $this->url('index.php?route=customers'));
		exit;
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

