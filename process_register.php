<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

// Basic sanitization
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$role = $_POST['role'] ?? 'user';
$username = strtolower(preg_replace('/\s+/', '', $name));

$errors = [];
if ($name === '') $errors[] = 'Name is required';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters';
if ($password !== $confirm) $errors[] = 'Passwords do not match';
if ($phone !== '' && !preg_match('/^[0-9]{10}$/', $phone)) $errors[] = 'Phone must be 10 digits';
if (ct_email_exists($email)) $errors[] = 'Email already registered';
if ($username === '' || ct_username_exists($username)) {
    // ensure a fallback unique username
    $username = $username !== '' ? $username : 'user';
    $i = 1;
    while (ct_username_exists($username . $i)) { $i++; }
    $username = $username . $i;
}

if ($errors) {
    http_response_code(400);
    echo '<h1>Registration Error</h1><ul>'; foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; echo '</ul><p><a href="/k/register.php">Go back</a></p>';
    exit;
}

$users = ct_load_users();
$users[] = [
    'id' => uniqid('u_', true),
    'name' => $name,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
    'role' => in_array($role, ['student','user','admin']) ? $role : 'user',
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'created_at' => date('c')
];

ct_save_users($users);

header('Location: /k/login.php?registered=1');
exit;

