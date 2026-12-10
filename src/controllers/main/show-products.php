<?php

$mine = str_contains(parse_url($_SERVER['REQUEST_URI'])['path'], 'me');
if ($mine) {
    $userId = (int) $_SESSION['user']['id'];
}

$perPage = 10;
$filter = $_GET['filter'] ?? '';
$pageNum = max(1, ceil(($mine ? Products::countByUserId($userId, $filter) : Products::count($filter)) / $perPage));

$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$page = min($pageNum, $page);

$products = $mine ? Products::getByUserId($userId, $page, $perPage, $filter) : Products::get($page, $perPage, $filter);
require Router::VIEW_DIR . 'main/products.php';