<?php
require_once __DIR__ . '/includes/auth.php';

verify_csrf();

if (!is_post()) {
    redirect('login.php');
}

$email = strtolower(trim($_POST['email'] ?? $_POST['EMAIL'] ?? ''));
$password = (string) ($_POST['password'] ?? $_POST['PASS_WORD'] ?? '');

$statement = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$statement->execute([$email]);
$user = $statement->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    set_flash('danger', 'Invalid email or password.');
    redirect('login.php');
}

if ($user['status'] !== 'Active') {
    set_flash('danger', 'This account is inactive. Contact the administrator.');
    redirect('login.php');
}

login_user($user);
set_flash('success', 'Logged in successfully.');
redirect($user['role'] === 'admin' ? 'dashboard.php' : 'logged_in.php');
