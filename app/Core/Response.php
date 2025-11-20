<?php
namespace App\Core;

/**
 * Response Class
 * Handle HTTP responses
 */
class Response
{
    /**
     * Return JSON response
     * 
     * @param mixed $data Data to encode
     * @param int $status HTTP status code
     * @return void
     */
    public static function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Redirect to URL
     * 
     * @param string $url URL to redirect
     * @return void
     */
    public static function redirect($url)
    {
        header("Location: $url");
        exit;
    }
    
    /**
     * Set HTTP status code
     * 
     * @param int $code Status code
     * @return void
     */
    public static function status($code)
    {
        http_response_code($code);
    }
}
