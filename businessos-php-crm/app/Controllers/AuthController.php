<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Database;
use App\Models\User;
use PDO;

class AuthController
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

	public function showLogin(): void
	{
		$pdo = $this->pdo();
		$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
		if ($count === 0) {
			header('Location: ' . $this->url('index.php?route=install'));
			exit;
		}
		$this->render('login', []);
	}

	public function login(): void
	{
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';
		if ($email === '' || $password === '') {
			$_SESSION['flash'] = 'Email and password are required';
			header('Location: ' . $this->url('index.php?route=login'));
			exit;
		}
		$user = User::verifyLogin($this->pdo(), $email, $password);
		if ($user) {
			$_SESSION['user_id'] = (int)$user['id'];
			$_SESSION['user_name'] = $user['name'];
			header('Location: ' . $this->url('index.php?route=customers'));
			exit;
		}
		$_SESSION['flash'] = 'Invalid credentials';
		header('Location: ' . $this->url('index.php?route=login'));
		exit;
	}

	public function logout(): void
	{
		session_destroy();
		header('Location: ' . $this->url('index.php?route=login'));
		exit;
	}

	public function ensureAuthenticated(): void
	{
		if (!isset($_SESSION['user_id'])) {
			header('Location: ' . $this->url('index.php?route=login'));
			exit;
		}
	}

	public function install(): void
	{
		$pdo = $this->pdo();
		$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
		if ($count > 0) {
			header('Location: ' . $this->url('index.php?route=login'));
			exit;
		}
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim($_POST['name'] ?? '');
			$email = trim($_POST['email'] ?? '');
			$password = $_POST['password'] ?? '';
			if ($name === '' || $email === '' || $password === '') {
				$_SESSION['flash'] = 'All fields are required';
				header('Location: ' . $this->url('index.php?route=install'));
				exit;
			}
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())');
			$stmt->execute([$name, $email, $hash]);
			$_SESSION['flash'] = 'Admin user created. Please log in.';
			header('Location: ' . $this->url('index.php?route=login'));
			exit;
		}
		$this->render('install', []);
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

