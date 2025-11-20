<?php
namespace App\Core;

/**
 * Application Class
 * Bootstrap and run the application
 */
class App
{
    private $router;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Set timezone
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        
        // Initialize router
        $this->router = new Router();
        
        // Load routes
        $this->loadRoutes();
    }
    
    /**
     * Load routes from config
     */
    private function loadRoutes()
    {
        $router = $this->router;
        require __DIR__ . '/../../config/routes.php';
    }
    
    /**
     * Run the application
     */
    public function run()
    {
        $this->router->dispatch();
    }
}
