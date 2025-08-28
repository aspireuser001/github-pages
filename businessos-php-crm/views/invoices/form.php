<?php /** @var array $customers */ ?>
<article>
	<h2>Create Invoice</h2>
	<form method="post">
		<label>Customer
			<select name="customer_id" required>
				<option value="">Select...</option>
				<?php foreach ($customers as $c): ?>
					<option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label>Date
			<input type="date" name="date" required>
		</label>
		<label>Due Date
			<input type="date" name="due_date">
		</label>
		<label>Total
			<input type="number" step="0.01" min="0" name="total" required>
		</label>
		<button type="submit">Create</button>
	</form>
	<p><a href="index.php?route=invoices">Back</a></p>
</article>

