<?php

if (!isset($_SESSION['user'])) {
    require Router::VIEW_DIR . 'main/need-login.php';
    exit;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

require Router::VIEW_DIR . 'main/create.php';