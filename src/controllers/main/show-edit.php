<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($id === null) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

$userId = (int) $_SESSION['user']['id'];
$product = Products::getProductFromUser($id, $userId);

if ($product === null) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? $product->toArray();
unset($_SESSION['errors'], $_SESSION['old']);

require Router::VIEW_DIR . 'main/edit.php';