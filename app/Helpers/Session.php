<?php
namespace App\Helpers;

/**
 * Session Helper
 * Provides convenient session management methods
 */
class Session
{
    /**
     * Start session if not already started
     */
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Set session variable
     * 
     * @param string $key Session key
     * @param mixed $value Value to store
     */
    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session variable
     * 
     * @param string $key Session key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Check if session variable exists
     * 
     * @param string $key Session key
     * @return bool
     */
    public static function has($key)
    {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    /**
     * Remove session variable
     * 
     * @param string $key Session key
     */
    public static function remove($key)
    {
        self::start();
        unset($_SESSION[$key]);
    }
    
    /**
     * Set flash message (one-time message)
     * 
     * @param string $key Flash key
     * @param mixed $message Message to store
     */
    public static function flash($key, $message)
    {
        self::start();
        $_SESSION['flash_' . $key] = $message;
    }
    
    /**
     * Get and remove flash message
     * 
     * @param string $key Flash key
     * @return mixed
     */
    public static function getFlash($key)
    {
        self::start();
        $message = $_SESSION['flash_' . $key] ?? null;
        unset($_SESSION['flash_' . $key]);
        return $message;
    }
    
    /**
     * Destroy session
     */
    public static function destroy()
    {
        self::start();
        session_unset();
        session_destroy();
        $_SESSION = [];
    }
    
    /**
     * Regenerate session ID
     * 
     * @param bool $deleteOldSession Whether to delete old session
     */
    public static function regenerate($deleteOldSession = true)
    {
        self::start();
        session_regenerate_id($deleteOldSession);
    }
}
