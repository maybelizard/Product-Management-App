<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

set_exception_handler(function (Throwable $e) {
    error_log($e);
    http_response_code(500);
    require __DIR__ . '/error/500.php';
});

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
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
    ['path' => '/logout', 'method' => 'DELETE', 'file' => Router::CONTROLLER_DIR . 'auth/logout.php', 'auth' => true],
    ['path' => '/', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/index.php'],
    ['path' => '/products', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-products.php'],
    ['path' => '/product', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-product.php'],
    ['path' => '/me/products', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-products.php', 'auth' => true],
    ['path' => '/me/product', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-edit.php', 'auth' => true],
    ['path' => '/me/product', 'method' => 'PUT', 'file' => Router::CONTROLLER_DIR . 'main/edit.php', 'auth' => true],
    ['path' => '/me/product', 'method' => 'DELETE', 'file' => Router::CONTROLLER_DIR . 'main/delete.php', 'auth' => true],
    ['path' => '/me/products/create', 'method' => 'GET', 'file' => Router::CONTROLLER_DIR . 'main/show-create.php', 'auth' => true],
    ['path' => '/me/products/create', 'method' => 'POST', 'file' => Router::CONTROLLER_DIR . 'main/create.php', 'auth' => true],
]);

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST' && isset($_POST['_method'])) {
    $override = strtoupper($_POST['_method']);

    if ($override === 'PUT' || $override === 'DELETE') {
        $method = $override;
    }
}

$router->route($path, $method);
