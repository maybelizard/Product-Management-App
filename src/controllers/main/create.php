<?php

//TODO: image upload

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
    header('Location: /me/products/create');
    exit;
}

Products::addProduct($data, Auth::getUser()['id']);

header('Location: /me/products');
exit;