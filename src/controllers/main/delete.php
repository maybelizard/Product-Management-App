<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$userId = (int) $_SESSION['user']['id'];

if ($id === null || !Products::deleteProduct($id, $userId)) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

header('Location: /me/products');
exit;