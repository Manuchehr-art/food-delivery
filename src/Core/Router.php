<?php
namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes[] = ['method' => 'GET', 'path' => $path, 'handler' => $handler, 'regex' => $this->toRegex($path)];
    }

    public function post(string $path, array $handler): void
    {
        $this->routes[] = ['method' => 'POST', 'path' => $path, 'handler' => $handler, 'regex' => $this->toRegex($path)];
    }

    private function toRegex(string $path): string
    {
        // Превращаем /restaurants/{id} в регулярное выражение #^/restaurants/(?P<id>\d+)$#
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        // Убираем базовый путь, если запускаем через XAMPP в подпапке
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        if ($basePath && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }
        $path = $path ?: '/';

        $allowedMethods = [];
        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                if ($route['method'] !== $method) {
                    $allowedMethods[] = $route['method'];
                    continue;
                }
                // Извлекаем только именованные параметры (например, 'id' => '2')
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $params = array_map('intval', $params);

                [$class, $action] = $route['handler'];
                (new $class())->$action(...array_values($params));
                return;
            }
        }

        if (!empty($allowedMethods)) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_unique($allowedMethods)));
            echo '405 Method Not Allowed';
            return;
        }

        // Если маршрут не найден
        http_response_code(404);
        $view = new View(BASE_PATH . '/views');
        echo $view->render('errors/404', ['title' => 'Страница не найдена']);
    }
}