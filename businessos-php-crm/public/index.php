<?php
declare(strict_types=1);

session_start();

$root = dirname(__DIR__);
$config = require $root . '/config/config.php';

spl_autoload_register(function ($class) use ($root) {
	$prefix = 'App\\';
	$base_dir = $root . '/app/';
	if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
		return;
	}
	$relative_class = substr($class, strlen($prefix));
	$file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
	if (file_exists($file)) {
		require $file;
	}
});

use App\Controllers\AuthController;
use App\Controllers\CustomerController;
use App\Controllers\InvoiceController;

$action = $_GET['route'] ?? 'home';

function url(string $path = ''): string {
	global $config;
	$base = rtrim($config['app']['base_url'], '/');
	$path = ltrim($path, '/');
	return $base . ($path ? '/' . $path : '');
}

$auth = new AuthController($config);
$customer = new CustomerController($config);
$invoice = new InvoiceController($config);

switch ($action) {
	case 'login':
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$auth->login();
		} else {
			$auth->showLogin();
		}
		break;
	case 'logout':
		$auth->logout();
		break;
	case 'customers':
		$auth->ensureAuthenticated();
		$customer->index();
		break;
	case 'customer_create':
		$auth->ensureAuthenticated();
		$customer->create();
		break;
	case 'customer_edit':
		$auth->ensureAuthenticated();
		$customer->edit();
		break;
	case 'customer_delete':
		$auth->ensureAuthenticated();
		$customer->delete();
		break;
	case 'invoices':
		$auth->ensureAuthenticated();
		$invoice->index();
		break;
	case 'invoice_create':
		$auth->ensureAuthenticated();
		$invoice->create();
		break;
	default:
		if (isset($_SESSION['user_id'])) {
			header('Location: ' . url('index.php?route=customers'));
			exit;
		}
		header('Location: ' . url('index.php?route=login'));
		exit;
}

