<?php /** @var ?array $customer */ ?>
<article>
	<h2><?= $customer ? 'Edit' : 'Add' ?> Customer</h2>
	<form method="post">
		<label>Name
			<input type="text" name="name" value="<?= htmlspecialchars($customer['name'] ?? '') ?>" required>
		</label>
		<label>Email
			<input type="email" name="email" value="<?= htmlspecialchars($customer['email'] ?? '') ?>">
		</label>
		<label>Phone
			<input type="text" name="phone" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>">
		</label>
		<button type="submit">Save</button>
	</form>
	<p><a href="index.php?route=customers">Back</a></p>
</article>

