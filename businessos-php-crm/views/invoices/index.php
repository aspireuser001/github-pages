<?php /** @var array $invoices */ ?>
<section>
	<header>
		<h2>Invoices</h2>
		<a role="button" href="index.php?route=invoice_create">Create Invoice</a>
	</header>
	<table>
		<thead>
			<tr>
				<th>#</th>
				<th>Date</th>
				<th>Customer</th>
				<th>Total</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($invoices as $i): ?>
			<tr>
				<td><?= (int)$i['id'] ?></td>
				<td><?= htmlspecialchars($i['date']) ?></td>
				<td><?= htmlspecialchars($i['customer_name']) ?></td>
				<td><?= number_format((float)$i['total'], 2) ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</section>

