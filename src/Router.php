<?php

class Router {
    private array $routes = [];

    const CONTROLLER_DIR = __DIR__ . '/controllers/';
    const VIEW_DIR = __DIR__ . '/../public/';

    public function __construct(array $routes = []) {
        foreach ($routes as $route) {
            $this->add($route);
        }
    }

    public function add(array $route): void {
        if (isset($route['path'], $route['method'], $route['file'])) {
            $this->routes[strtoupper($route['method'])][$route['path']] = $route['file'];
        }
    }

    public function route(string $path, string $method) {
        $file = $this->routes[strtoupper($method)][$path] ?? null;

        //echo "Routing to: $path with method: $method and file: $file\n";

        if ($file === null) {
            http_response_code(404);
            return;
        }

        if (!is_file($file)) {
            http_response_code(500);
            return;
        }

        require $file;
    }
}