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
            if (isset($route['auth'])) {
                $this->routes[strtoupper($route['method'])][$route['path']] = ['file' => $route['file'], 'auth' => $route['auth']];
            } else {
                $this->routes[strtoupper($route['method'])][$route['path']] = ['file' => $route['file']];
            }
        }
    }

    public function route(string $path, string $method) {
        $route = $this->routes[strtoupper($method)][$path] ?? null;
        $file = $route['file'] ?? null;

        //echo "Routing to: $path with method: $method and file: $file\n";

        if ($file === null) {
            http_response_code(404);
            require self::VIEW_DIR . 'error/404.php';
            exit;
        }

        if (!is_file($file)) {
            http_response_code(500);
            require self::VIEW_DIR . 'error/500.php';
            exit;
        }

        if (isset($route['auth']) && $route['auth'] === true && !Auth::isLoggedIn()) {
            http_response_code(401);
            require self::VIEW_DIR . 'error/need-login.php';
            exit;
        }

        require $file;
        exit;
    }
}