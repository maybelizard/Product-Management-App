<?php

require 'constants.php';

class Router {
    private array $routes = [];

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

    public function addFolder(string $folder, array $routes): void {
        foreach ($routes as $route) {
            $file = $folder . $route . '.php';
            $this->add(['path' => $route, 'method' => 'GET', 'file' => VIEW_DIR . $file]);
            $this->add(['path' => $route, 'method' => 'POST', 'file' => CONTROLLER_DIR . $file]);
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