<?php
namespace App\Middleware;

use App\Helpers\Session;

/**
 * Role Middleware
 * Ensures user has required role to access route
 */
class RoleMiddleware
{
    /**
     * Handle role check
     * 
     * @param string $requiredRole Required role (quanly or sinhvien)
     */
    public function handle($requiredRole)
    {
        $userRole = Session::get('vaitro');
        
        // Check if user has required role
        if ($userRole !== $requiredRole) {
            http_response_code(403);
            echo "<h1>403 - Forbidden</h1>";
            echo "<p>Bạn không có quyền truy cập trang này.</p>";
            echo "<p><a href='/login'>Quay lại đăng nhập</a></p>";
            exit;
        }
    }
}
