<?php
namespace App\Controllers;

/**
 * Base Controller
 * All controllers should extend this class
 */
class BaseController
{
    /**
     * Load a view with optional layout
     * 
     * @param string $view View file path (without .php)
     * @param array $data Data to pass to view
     * @param string|null $layout Layout to use (admin, student, guest, or null for no layout)
     * @return void
     */
    protected function loadView($view, $data = [], $layout = null)
    {
        // Extract data to make variables available in view
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Load the view
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View not found: $view");
        }
        
        // Get view content
        $content = ob_get_clean();
        
        // If layout is specified, wrap content in layout
        if ($layout) {
            $layoutPath = __DIR__ . '/../Views/layouts/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }
    
    /**
     * Redirect to a URL
     * 
     * @param string $url URL to redirect to
     * @return void
     */
    protected function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
    
    /**
     * Return JSON response
     * 
     * @param mixed $data Data to encode as JSON
     * @param int $status HTTP status code
     * @return void
     */
    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Get input from request
     * 
     * @param string $key Input key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    protected function input($key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
