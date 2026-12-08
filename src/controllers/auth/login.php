<?php

require __DIR__ . '/../../models/User.php';
require __DIR__ . '/../../Auth.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$user = User::verifyUser($username, $password);

if ($user === null) {
    $_SESSION['errors'] = ['Invalid username or password.'];
    $_SESSION['old'] = ['username' => $username];
    header('Location: /login');
    exit;
}

Auth::login($user);

header('Location: /');
exit;