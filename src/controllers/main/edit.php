<?php

//TODO: image upload

$id = (int) $_GET['id'] ?? null;

if ($id === null) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

$userId = (int) $_SESSION['user']['id'];

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'description' => trim($_POST['description'] ?? ''),
    'price' => trim($_POST['price'] ?? ''),
    'availabilityDate' => trim($_POST['availabilityDate'] ?? ''),
    'inStock' => isset($_POST['inStock']) ? 1 : 0,
    'image' => ''
];

$errors = Validator::validateProduct($data);

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: /me/product?id=' . $id);
    exit;
}

Products::updateProduct($id, $data, Auth::getUser()['id']);

header('Location: /product?id=' . $id);
exit;