<?php

require __DIR__ . '/../../models/User.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$user = User::verifyUser($username, $password);

if ($user === null) {
    $_SESSION['errors'] = ['Invalid username or password.'];
    $_SESSION['old'] = ['username' => $username];
    header('Location: /login');
    exit;
}

session_regenerate_id(true);
$_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];

header('Location: /');
exit;