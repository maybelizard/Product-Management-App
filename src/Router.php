<?php

require 'constants.php';

class Router {
    private array $routes = [];

    public function __construct(array $routes = []) {
        foreach ($routes as $route) {
            if (isset($route['path'], $route['method'], $route['controller'])) {
                $this->add($route['path'], $route['method'], $route['controller']);
            }
        }
    }

    public function add(string $path, string $method, string $controller): void {
        $this->routes[strtoupper($method)][$path] = $controller;
    }

    public function route(string $path, string $method) {
        $file = $this->routes[strtoupper($method)][$path] ?? null;

        if ($file === null) {
            http_response_code(404);
            return;
        }

        $filePath = CONTROLLER_DIR . $file;

        if (!is_file($filePath)) {
            http_response_code(500);
            return;
        }

        require $filePath;
    }
}