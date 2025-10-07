<?php include __DIR__ . '/includes/header.php'; ?>
<section class="content">
    <h1>Create Account</h1>
    <form id="registerForm" class="card" method="post" action="/k/process_register.php" novalidate>
        <div class="grid" style="grid-template-columns:repeat(2,1fr);gap:12px">
            <label>Full Name<input type="text" name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Password<input type="password" name="password" minlength="8" required></label>
            <label>Confirm Password<input type="password" name="confirm_password" minlength="8" required></label>
            <label>Phone<input type="tel" name="phone" pattern="[0-9]{10}" required></label>
            <label>Role<select name="role" required><option value="student">Student</option><option value="user">User</option></select></label>
        </div>
        <button class="cta" type="submit">Register</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

