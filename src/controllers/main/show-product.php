<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($id === null) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

$product = Products::getProduct($id);

if ($product === null) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

require Router::VIEW_DIR . 'main/product.php';