<?php

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$user = Users::verifyUser($username, $password);

if ($user === null) {
    $_SESSION['errors'] = ['Invalid username or password.'];
    $_SESSION['old'] = ['username' => $username];
    header('Location: /login');
    exit;
}

Auth::login($user);

header('Location: /');
exit;