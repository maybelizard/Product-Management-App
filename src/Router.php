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

    public function addFolder(string $folder, array $routes): void {
        foreach ($routes as $route) {
            if ($route === '') {
                $postFile = $folder . '/index.php';
                $getFile = $folder . '/show-index.php';
            }
            else {
                $postFile = $folder . '/' . $route . '.php';
                $getFile = $folder . '/show-' . $route . '.php';
            }
            $this->add(['path' => '/' . $route, 'method' => 'GET', 'file' => self::CONTROLLER_DIR . $getFile]);
            $this->add(['path' => '/' . $route, 'method' => 'POST', 'file' => self::CONTROLLER_DIR . $postFile]);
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