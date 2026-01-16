<?php

namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->add('GET', $path, $handler);
    }

    public function post($path, $handler) {
        $this->add('POST', $path, $handler);
    }

    public function put($path, $handler) {
        $this->add('PUT', $path, $handler);
    }

    public function delete($path, $handler) {
        $this->add('DELETE', $path, $handler);
    }

    private function add($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Normalize URI (remove trailing slash unless root)
        $uri = ($uri !== '/' && substr($uri, -1) === '/') ? substr($uri, 0, -1) : $uri;

        // Strip prefix if running in subdirectory (optional, assuming root for now or handle via .htaccess/server config)
        // For built-in server, usually it's root.

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                return $this->handle($route['handler']);
            }
            
            // Simple regex for parameters (e.g., /patients/{id})
            // Converting {id} to regex capturing group
            if (strpos($route['path'], '{') !== false) {
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
                $pattern = "#^" . $pattern . "$#";

                if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                     // Filter out integer keys from matches
                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                    return $this->handle($route['handler'], $params);
                }
            }
        }

        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }

    private function handle($handler, $params = []) {
        if (is_array($handler)) {
            $controllerName = $handler[0];
            $method = $handler[1];
            $controller = new $controllerName();
            return call_user_func_array([$controller, $method], array_values($params));
        }
        
        return call_user_func($handler, $params);
    }
}
