<?php
/**
 * Application Entry Point
 * All requests are routed through this file
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoloader for classes
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    // App\Controllers\AuthController -> app/Controllers/AuthController.php
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Start the application
$app = new App\Core\App();
$app->run();
