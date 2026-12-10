<?php
namespace App\Core;

class Router {
    protected array $routes = [];

    public function get(string $path, callable|string $handler) {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable|string $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = rtrim($path, '/');
        if ($path === '') $path = '/';

        if (isset($this->routes[$method][$path])) {
            $handler = $this->routes[$method][$path];
            if (is_callable($handler)) {
                return call_user_func($handler);
            }
            // Controller@method
            [$controller, $action] = explode('@', $handler);
            $controllerClass = "App\\Controllers\\{$controller}";
            if (class_exists($controllerClass)) {
                $ctrlInstance = new $controllerClass();
                if (method_exists($ctrlInstance, $action)) {
                    return $ctrlInstance->$action();
                }
            }
        }

        http_response_code(404);
        if (file_exists(__DIR__ . '/../Views/errors/404.php')) {
            require __DIR__ . '/../Views/errors/404.php';
        } else {
            echo "404 Not Found";
        }
    }
}
