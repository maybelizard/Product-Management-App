<?php

if (Validator::postTooLarge()) {
    $_SESSION['errors'] = ['The upload is too large (maximum 2 MB).'];
    header('Location: /me/products/create');
    exit;
}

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
    header('Location: /me/products/create');
    exit;
}

Products::addProduct($data, Auth::getUser()['id'], $_FILES['image'] ?? null);

header('Location: /me/products');
exit;