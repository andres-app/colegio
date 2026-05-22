<?php

declare(strict_types=1);

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = $_GET['url'] ?? '';
        $path = $this->normalize($path);

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            view('errores/404', ['titulo' => 'Página no encontrada'], 'empty');
            return;
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            $controller = new $class();
            $controller->$action();
            return;
        }

        $handler();
    }

    private function normalize(string $path): string
    {
        $path = trim($path, '/');
        $path = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $path) ?? '';
        return $path;
    }
}
