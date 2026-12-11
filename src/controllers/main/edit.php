<?php

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if (Validator::postTooLarge()) {
    $_SESSION['errors'] = ['The upload is too large (maximum 2 MB).'];
    header('Location: /me/product?id=' . $id);
    exit;
}

$userId = (int) $_SESSION['user']['id'];

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'description' => trim($_POST['description'] ?? ''),
    'price' => trim($_POST['price'] ?? ''),
    'availabilityDate' => trim($_POST['availabilityDate'] ?? ''),
    'inStock' => isset($_POST['inStock']) ? 1 : 0,
];

$errors = Validator::validateProduct($data, $_FILES['image'] ?? null);

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: /me/product?id=' . $id);
    exit;
}

if ($id === null || !Products::updateProduct($id, $data, $userId, $_FILES['image'] ?? null)) {
    http_response_code(404);
    require Router::VIEW_DIR . 'error/404.php';
    exit;
}

header('Location: /product?id=' . $id);
exit;