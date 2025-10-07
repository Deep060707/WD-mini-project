<?php include __DIR__ . '/includes/header.php'; ?>
<section class="content">
    <h1>Login</h1>
    <form class="card" method="post" action="/k/process_login.php">
        <label>Email or Username<input type="text" name="username" required></label>
        <label>Password<input type="password" name="password" required></label>
        <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remember"> Remember me</label>
        <button class="cta" type="submit">Sign In</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

