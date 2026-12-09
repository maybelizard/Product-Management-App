<?php

session_start();

spl_autoload_register(function ($class): void {
    $src = __DIR__ . '/../src/';

    foreach ([$src, $src . 'models/'] as $dir) {
        if (is_file($dir . $class . '.php')) {
            require $dir . $class . '.php';
            return;
        }
    }
});

$router = new Router([
    ['path' => '/login', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'auth/show-login.php'],
    ['path' => '/signup', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'auth/show-signup.php'],
    ['path' => '/login', 'method' => 'POST', 'file' => Router::CONTROLLER_DIR . 'auth/login.php'],
    ['path' => '/signup', 'method' => 'POST', 'file' => Router::CONTROLLER_DIR . 'auth/signup.php'],
    ['path' => '/products', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-products.php'],
    ['path' => '/me/products', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-products.php'],
]);

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_SERVER['REQUEST_METHOD'];
$router->route($path, $method);
