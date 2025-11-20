<?php
namespace App\Middleware;

use App\Helpers\Session;

/**
 * CSRF Middleware
 * Protects against Cross-Site Request Forgery attacks
 */
class CsrfMiddleware
{
    /**
     * Handle CSRF token validation
     */
    public function handle()
    {
        // Validate CSRF token for POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            $sessionToken = Session::get('csrf_token');
            
            if (empty($sessionToken) || $token !== $sessionToken) {
                http_response_code(419);
                echo "<h1>419 - CSRF Token Mismatch</h1>";
                echo "<p>Your session has expired. Please try again.</p>";
                echo "<p><a href='javascript:history.back()'>Go Back</a></p>";
                exit;
            }
        }
        
        // Generate CSRF token if not exists
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
    }
}
