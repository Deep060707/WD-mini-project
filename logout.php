<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
session_destroy();
setcookie('ct_remember', '', time() - 3600, '/');
include __DIR__ . '/includes/header.php'; ?>
<section class="content">
    <h1>Logout</h1>
    <p>You have been logged out.</p>
    <p><a class="cta" href="/k/login.php">Login again</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

