<?php
namespace App;

class Router {
    private array $routes = [];

    public function get(string $path, callable|array $handler): void {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, callable|array $handler): void {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, callable|array $handler): void {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable|array $handler): void {
        // Convert route params like :id to regex
        $pattern = preg_replace('/:([a-zA-Z0-9_]+)/', '([^/]+)', $path);
        // Ensure path matches exactly
        $pattern = "#^" . $pattern . "$#";
        
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function dispatch(string $uri, string $method): void {
        // Strip query string
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $path, $matches)) {
                array_shift($matches); // Remove the full match
                
                $handler = $route['handler'];
                
                try {
                    if (is_array($handler) && count($handler) === 2) {
                        // It's a [ControllerClass::class, 'method'] array
                        $controllerClass = $handler[0];
                        $methodName = $handler[1];
                        $controller = new $controllerClass();
                        $controller->$methodName(...$matches);
                    } elseif (is_callable($handler)) {
                        call_user_func_array($handler, $matches);
                    } else {
                        throw new \Exception("Invalid route handler format");
                    }
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
                }
                return;
            }
        }

        // Not found
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Route not found"]);
    }
}
