<?php

require __DIR__ . '/../src/Router.php';

$router = new Router([
    ['path' => '/', 'method' => 'GET', 'controller' => 'dashboard/products.php'],
    ['path' => '/login', 'method' => 'GET', 'controller' => 'auth/showLogin.php'],
    ['path' => '/login', 'method' => 'POST', 'controller' => 'auth/login.php'],
]);

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_SERVER['REQUEST_METHOD'];
$router->route($path, $method);
