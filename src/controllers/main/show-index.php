<?php

$perPage = 10;
$pageNum = ceil(Products::count() / $perPage);

$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$page = min($pageNum, $page);

$products = Products::get($page, $perPage);
require Router::VIEW_DIR . 'main/index.php';