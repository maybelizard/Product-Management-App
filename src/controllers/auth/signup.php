<?php

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = Validator::validateSignup($username, $email, $password);

if (empty($errors)) {
    $errors = Users::addUser($username, $email, $password);
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['username' => $username, 'email' => $email];
    header('Location: /signup');
    exit;
}

$user = Users::getUserByUsername($username);
Auth::login($user);

header('Location: /');
exit;