<?php
namespace App\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler)
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Gestion dynamique du script name pour supporter les sous-dossiers (ex: /ProjectPHP/public)
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/' && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }
        
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($route['path'] === $uri && $route['method'] === $method) {
                [$controllerClass, $action] = $route['handler'];
                if (class_exists($controllerClass) && method_exists($controllerClass, $action)) {
                    // Instanciation simple, les contrôleurs gèrent leurs dépendances via Singleton
                    $controller = new $controllerClass();
                    $controller->$action();
                    return;
                }
            }
        }

        http_response_code(404);
        echo "<h1>404 Page Not Found</h1>";
    }
}