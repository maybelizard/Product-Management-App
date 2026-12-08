<?php

require __DIR__ . '/../../models/User.php';
require __DIR__ . '/../../Validator.php';

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = Validator::validateSignup($username, $email, $password);

if (empty($errors)) {
    $errors = User::addUser($username, $email, $password);
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['username' => $username, 'email' => $email];
    header('Location: /signup');
    exit;
}

$user = User::getUserByUsername($username);
Auth::login($user);

header('Location: /');
exit;