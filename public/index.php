<?php

session_start();

require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/constants.php';

$router = new Router();

$router->addFolder('auth', [
    '/login',
    '/signup',
]);

$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_SERVER['REQUEST_METHOD'];
$router->route($path, $method);
