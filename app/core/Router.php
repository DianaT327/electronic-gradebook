<?php

class Router
{
    private array $routes = [];

    public function add(
        string $method,
        string $route,
        callable $handler
    ): void {
        $this->routes[$method][$route] = $handler;
    }

    public function dispatch(
        string $method,
        string $route
    ): void {
        if (!isset($this->routes[$method][$route])) {
            http_response_code(404);
            echo 'Страница не найдена';
            return;
        }

        $handler = $this->routes[$method][$route];

        $handler();
    }
}