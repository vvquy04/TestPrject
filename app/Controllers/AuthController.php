<?php
namespace App\Controllers;

use App\Services\AuthService;
use App\Helpers\Session;

/**
 * Authentication Controller
 * Handles login, logout, and authentication
 */
class AuthController extends BaseController
{
    private $authService;
    
    public function __construct()
    {
        $this->authService = new AuthService();
    }
    
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        // If already logged in, redirect to appropriate dashboard
        if ($this->authService->isAuthenticated()) {
            $role = Session::get('vaitro');
            $url = ($role === 'quanly') ? '/admin/dashboard' : '/student/dashboard';
            return $this->redirect($url);
        }
        
        // Generate CSRF token if not exists
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
        
        return $this->loadView('auth/login', [
            'error' => Session::getFlash('error')
        ], 'guest');
    }
    
    /**
     * Process login
     */
    public function login()
    {
        $username = trim($this->input('username', ''));
        $password = trim($this->input('password', ''));
        
        // Validate input
        if (empty($username)) {
            Session::flash('error', 'Vui lòng nhập mã đăng nhập');
            return $this->redirect('/login');
        }
        
        if (empty($password)) {
            Session::flash('error', 'Vui lòng nhập mật khẩu');
            return $this->redirect('/login');
        }
        
        // Attempt login
        if ($this->authService->attemptLogin($username, $password)) {
            $role = Session::get('vaitro');
            $url = ($role === 'quanly') ? '/admin/dashboard' : '/student/dashboard';
            return $this->redirect($url);
        }
        
        Session::flash('error', 'Thông tin đăng nhập không hợp lệ');
        return $this->redirect('/login');
    }
    
    /**
     * Logout user
     */
    public function logout()
    {
        $this->authService->destroySession();
        return $this->redirect('/login');
    }
}
