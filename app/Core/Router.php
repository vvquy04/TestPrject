<?php
namespace App\Core;

/**
 * Router Class
 * Handles routing and dispatching requests to controllers
 */
class Router
{
    private $routes = [];
    
    /**
     * Add a route
     * 
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $uri URI pattern
     * @param string $controller Controller@action
     * @param array $middlewares Middleware to apply
     */
    public function addRoute($method, $uri, $controller, $middlewares = [])
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'uri' => $uri,
            'controller' => $controller,
            'middlewares' => $middlewares
        ];
    }
    
    /**
     * Shorthand for GET route
     */
    public function get($uri, $controller, $middlewares = [])
    {
        $this->addRoute('GET', $uri, $controller, $middlewares);
    }
    
    /**
     * Shorthand for POST route
     */
    public function post($uri, $controller, $middlewares = [])
    {
        $this->addRoute('POST', $uri, $controller, $middlewares);
    }
    
    /**
     * Shorthand for PUT route
     */
    public function put($uri, $controller, $middlewares = [])
    {
        $this->addRoute('PUT', $uri, $controller, $middlewares);
    }
    
    /**
     * Shorthand for DELETE route
     */
    public function delete($uri, $controller, $middlewares = [])
    {
        $this->addRoute('DELETE', $uri, $controller, $middlewares);
    }
    
    /**
     * Dispatch the request
     */
    public function dispatch()
    {
        $uri = $this->getUri();
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Handle PUT and DELETE from POST with _method field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        
        foreach ($this->routes as $route) {
            // Check if method matches
            if ($route['method'] !== $method) {
                continue;
            }
            
            // Check if URI matches (with parameter support)
            $pattern = $this->convertUriToRegex($route['uri']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remove full match
                
                // Execute middlewares
                foreach ($route['middlewares'] as $middleware) {
                    $this->runMiddleware($middleware);
                }
                
                // Execute controller
                return $this->executeController($route['controller'], $matches);
            }
        }
        
        // No route found - 404
        $this->handle404();
    }
    
    /**
     * Get current URI
     * 
     * @return string
     */
    private function getUri()
    {
        $uri = $_SERVER['REQUEST_URI'];
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }
        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        
        // Add leading slash if missing
        if (empty($uri)) {
            $uri = '/';
        }
        
        return $uri;
    }
    
    /**
     * Convert URI pattern to regex
     * 
     * @param string $uri URI pattern
     * @return string Regex pattern
     */
    private function convertUriToRegex($uri)
    {
        // Convert {id} to regex capture group
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * Execute middleware
     * 
     * @param string $middleware Middleware name or name:param
     */
    private function runMiddleware($middleware)
    {
        if (strpos($middleware, ':') !== false) {
            // Middleware with parameter (e.g., role:quanly)
            list($name, $param) = explode(':', $middleware, 2);
            $class = "App\\Middleware\\" . ucfirst($name) . "Middleware";
            
            if (class_exists($class)) {
                (new $class())->handle($param);
            }
        } else {
            // Simple middleware (e.g., auth)
            $class = "App\\Middleware\\" . ucfirst($middleware) . "Middleware";
            
            if (class_exists($class)) {
                (new $class())->handle();
            }
        }
    }
    
    /**
     * Execute controller action
     * 
     * @param mixed $controllerAction Controller class and method
     * @param array $params URL parameters
     */
    private function executeController($controllerAction, $params = [])
    {
        // Handle array format [Class, method]
        if (is_array($controllerAction)) {
            list($controllerClass, $action) = $controllerAction;
        } else {
            // Handle string format Controller@action
            list($controller, $action) = explode('@', $controllerAction);
            $controllerClass = "App\\Controllers\\" . $controller;
        }
        
        // Check if controller exists
        if (!class_exists($controllerClass)) {
            die("Controller not found: $controllerClass");
        }
        
        // Check if action exists
        $instance = new $controllerClass();
        if (!method_exists($instance, $action)) {
            die("Action not found: $action in $controllerClass");
        }
        
        // Call controller action with parameters
        return call_user_func_array([$instance, $action], $params);
    }
    
    /**
     * Handle 404 error
     */
    private function handle404()
    {
        http_response_code(404);
        
        // Check if 404 view exists
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (file_exists($view404)) {
            require $view404;
        } else {
            echo "<h1>404 - Page Not Found</h1>";
            echo "<p>The page you are looking for does not exist.</p>";
        }
        exit;
    }
}
