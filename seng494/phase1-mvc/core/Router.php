<?php

/**
 * Tiny router. Routes look like 'appointments/{id}/edit'.
 * {id} segments must be digits and are passed to the action as int.
 */
class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][trim($path, '/')] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][trim($path, '/')] = $action;
    }

    public function dispatch(string $method, string $path): void
    {
        $path = trim($path, '/');

        foreach ($this->routes[$method] ?? [] as $route => [$controller, $action]) {
            $pattern = '#^' . preg_replace('#\{id\}#', '(\d+)', $route) . '$#';
            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                $params = array_map('intval', $matches);
                (new $controller())->$action(...$params);
                return;
            }
        }

        http_response_code(404);
        require APP_PATH . '/views/errors/404.php';
    }
}
