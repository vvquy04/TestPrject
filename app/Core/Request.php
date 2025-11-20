<?php
namespace App\Core;

/**
 * Request Class
 * Handle HTTP request data
 */
class Request
{
    /**
     * Get input value from request
     * 
     * @param string $key Input key
     * @param mixed $default Default value
     * @return mixed
     */
    public static function input($key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    /**
     * Get all input data
     * 
     * @return array
     */
    public static function all()
    {
        return array_merge($_GET, $_POST);
    }
    
    /**
     * Check if request is POST
     * 
     * @return bool
     */
    public static function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Check if request is GET
     * 
     * @return bool
     */
    public static function isGet()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Check if request is PUT
     * 
     * @return bool
     */
    public static function isPut()
    {
        return $_SERVER['REQUEST_METHOD'] === 'PUT' || 
               (self::isPost() && strtoupper($_POST['_method'] ?? '') === 'PUT');
    }
    
    /**
     * Check if request is DELETE
     * 
     * @return bool
     */
    public static function isDelete()
    {
        return $_SERVER['REQUEST_METHOD'] === 'DELETE' || 
               (self::isPost() && strtoupper($_POST['_method'] ?? '') === 'DELETE');
    }
    
    /**
     * Get request method
     * 
     * @return string
     */
    public static function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }
    
    /**
     * Get request URI
     * 
     * @return string
     */
    public static function uri()
    {
        return $_SERVER['REQUEST_URI'];
    }
}
