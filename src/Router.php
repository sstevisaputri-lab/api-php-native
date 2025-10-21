<?php
namespace Src;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run()
    {
        // Ambil URI dan metode permintaan
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Hilangkan "/public" di URI jika ada
        $uri = str_replace('/public', '', $uri);

        // Hilangkan slash di akhir agar lebih fleksibel
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Cek setiap route yang terdaftar
        foreach ($this->routes as $route) {
            $routePath = rtrim($route['path'], '/');
            if ($route['method'] === $method && $routePath === $uri) {
                call_user_func($route['handler']);
                return;
            }
        }

        // Jika tidak ada route yang cocok
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "error" => "Route not found"
        ], JSON_PRETTY_PRINT);
    }
}
