<?php
namespace App\Middleware;

use App\Helpers\Session;

/**
 * Authentication Middleware
 * Ensures user is logged in before accessing protected routes
 */
class AuthMiddleware
{
    /**
     * Handle authentication check
     */
    public function handle()
    {
        // Check if user is authenticated
        if (!Session::has('mataikhoan')) {
            // Not authenticated - redirect to login
            header('Location: /login');
            exit;
        }
    }
}
