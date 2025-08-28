<?php /** @var array $customers */ ?>
<section>
	<header>
		<h2>Customers</h2>
		<a role="button" href="index.php?route=customer_create">Add Customer</a>
	</header>
	<table>
		<thead>
			<tr>
				<th>Name</th>
				<th>Email</th>
				<th>Phone</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($customers as $c): ?>
			<tr>
				<td><?= htmlspecialchars($c['name']) ?></td>
				<td><?= htmlspecialchars($c['email'] ?? '') ?></td>
				<td><?= htmlspecialchars($c['phone'] ?? '') ?></td>
				<td>
					<a href="index.php?route=customer_edit&id=<?= (int)$c['id'] ?>">Edit</a>
					<a href="index.php?route=customer_delete&id=<?= (int)$c['id'] ?>" onclick="return confirm('Delete this customer?')">Delete</a>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</section>

