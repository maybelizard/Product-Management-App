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

$router = new Router();

$router->addFolder('auth', [
    'login',
    'signup',
]);
$router->addFolder('main', [
    '',
]);

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_SERVER['REQUEST_METHOD'];
$router->route($path, $method);
