<article>
	<h2>Initial Setup</h2>
	<p>Create the first admin user.</p>
	<form method="post" action="index.php?route=install">
		<label>Name
			<input type="text" name="name" required>
		</label>
		<label>Email
			<input type="email" name="email" required>
		</label>
		<label>Password
			<input type="password" name="password" required>
		</label>
		<button type="submit">Create Admin</button>
	</form>
</article>

