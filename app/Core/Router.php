<?php

namespace App\Core;

class Router
{
    protected $routes = [];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function resolve()
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        // Remove query string from path
        $position = strpos($path, '?');
        if ($position !== false) {
            $path = substr($path, 0, $position);
        }

        // Remove project folder from path if running in subdirectory
        $projectFolder = defined('BASE_URL') ? BASE_URL : '';
        
        // Debug logging (only if file is writable to avoid 500 errors)
        $logFile = __DIR__ . '/../../debug_router.log';
        if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
            @file_put_contents($logFile, date('Y-m-d H:i:s') . " | Method: $method | Request: $path | Base: $projectFolder\n", FILE_APPEND);
        }

        if ($projectFolder !== '' && stripos($path, $projectFolder) === 0) {
            $path = substr($path, strlen($projectFolder));
        }
        
        // Debug logging (only if file is writable to avoid 500 errors)
        if (is_writable(dirname($logFile)) || (file_exists($logFile) && is_writable($logFile))) {
            @file_put_contents($logFile, date('Y-m-d H:i:s') . " | Processed Path: $path\n", FILE_APPEND);
        }

        if ($path === '') {
            $path = '/';
        }

        // Try exact match first
        $callback = $this->routes[$method][$path] ?? false;
        $params = [];

        // If no exact match, try pattern matching for dynamic routes
        if ($callback === false) {
            foreach ($this->routes[$method] ?? [] as $route => $routeCallback) {
                // Convert route pattern to regex
                $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_]+)', $route);
                $pattern = '#^' . $pattern . '$#';
                
                if (preg_match($pattern, $path, $matches)) {
                    $callback = $routeCallback;
                    // Extract parameter names from route
                    preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $route, $paramNames);
                    // Map parameter values
                    array_shift($matches); // Remove full match
                    foreach ($paramNames[1] as $index => $paramName) {
                        $params[$paramName] = $matches[$index] ?? null;
                    }
                    break;
                }
            }
        }

        if ($callback === false) {
            http_response_code(404);
            echo "404 - Not Found";
            return;
        }

        if (is_string($callback)) {
            return $this->renderView($callback);
        }

        if (is_array($callback)) {
            if (!class_exists($callback[0])) {
                http_response_code(500);
                error_log("Controller class not found: " . $callback[0]);
                echo "500 - Controller not found";
                return;
            }
            $controller = new $callback[0]();
            $method = $callback[1];
            if (!method_exists($controller, $method)) {
                http_response_code(500);
                error_log("Controller method not found: " . $callback[0] . "::" . $method);
                echo "500 - Method not found";
                return;
            }
            // Pass parameters to controller method
            return call_user_func_array([$controller, $method], $params);
        }

        return call_user_func($callback);
    }

    public function renderView($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        // Start buffering
        ob_start();
        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "404 - View not found: $view";
            return;
        }
        include_once $viewFile;
        $content = ob_get_clean();

        // Render layout with content
        $layoutFile = __DIR__ . "/../Views/layout.php";
        if (!file_exists($layoutFile)) {
            echo $content; // Just output content if layout doesn't exist
            return;
        }
        include_once $layoutFile;
    }
}
