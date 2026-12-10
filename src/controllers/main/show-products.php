<?php

$perPage = 10;
$filter = $_GET['filter'] ?? '';
$pageNum = max(1, ceil(Products::count($filter) / $perPage));

$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$page = min($pageNum, $page);

$mine = str_contains(parse_url($_SERVER['REQUEST_URI'])['path'], 'me');

if ($mine) {
    if (!isset($_SESSION['user'])) {
        require Router::VIEW_DIR . 'main/need-login.php';
        exit;
    }
    $userId = (int) $_SESSION['user']['id'];
    $products = Products::getByUserId($userId, $page, $perPage, $filter);
} else {
    $products = Products::get($page, $perPage, $filter);
}
require Router::VIEW_DIR . 'main/products.php';