<?php
require __DIR__ . '/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$identifier = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

$user = ct_find_user($identifier);
if (!$user || !password_verify($password, $user['password_hash'])) {
    header('Location: /k/login.php?error=1');
    exit;
}

$_SESSION['ct_user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'username' => $user['username'],
    'email' => $user['email'],
    'role' => $user['role'] ?? 'user'
];

if ($remember) {
    setcookie('ct_remember', $user['id'], time() + 60*60*24*30, '/');
}

header('Location: /k/index.php?login=1');
exit;

