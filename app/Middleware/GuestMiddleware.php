<?php
namespace App\Middleware;

use App\Helpers\Session;

/**
 * Guest Middleware
 * Redirects authenticated users away from guest-only pages (like login)
 */
class GuestMiddleware
{
    /**
     * Handle guest check
     */
    public function handle()
    {
        // If already authenticated, redirect to dashboard
        if (Session::has('mataikhoan')) {
            $role = Session::get('vaitro');
            $url = ($role === 'quanly') ? '/admin/dashboard' : '/student/dashboard';
            header("Location: $url");
            exit;
        }
    }
}
