<?php /** @var string $viewFile */ ?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>BusinessOS CRM</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
<main class="container">
	<nav>
		<ul>
			<li><strong><a href="<?= htmlspecialchars($config['app']['base_url']) ?>/index.php">BusinessOS CRM</a></strong></li>
		</ul>
		<ul>
			<?php if (isset($_SESSION['user_id'])): ?>
				<li><a href="<?= htmlspecialchars($config['app']['base_url']) ?>/index.php?route=customers">Customers</a></li>
				<li><a href="<?= htmlspecialchars($config['app']['base_url']) ?>/index.php?route=invoices">Invoices</a></li>
				<li><a href="<?= htmlspecialchars($config['app']['base_url']) ?>/index.php?route=logout">Logout</a></li>
			<?php endif; ?>
		</ul>
	</nav>

	<?php if (!empty($flash)): ?>
		<article class="contrast">
			<?= htmlspecialchars($flash) ?>
		</article>
	<?php endif; ?>

	<?php require $viewFile; ?>
</main>
</body>
</html>

