<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /** {id} trong đường dẫn chỉ khớp với số nguyên. */
    private function add(string $method, string $path, array $handler): void
    {
        $regex = '#^' . preg_replace('#\{\w+\}#', '(\d+)', $path) . '$#D';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $path = '/' . trim($path, '/');
        foreach ($this->routes as [$routeMethod, $regex, [$class, $action]]) {
            if ($routeMethod === $method && preg_match($regex, $path, $matches)) {
                if ($method === 'POST') {
                    verify_csrf();
                }
                (new $class())->$action(...array_map('intval', array_slice($matches, 1)));
                return;
            }
        }
        http_response_code(404);
        view('errors/404', ['title' => 'Không tìm thấy trang']);
    }
}
