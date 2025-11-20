<?php
namespace App\Services;

use App\Models\User;
use App\Helpers\Session;

/**
 * Authentication Service
 * Handles authentication logic
 */
class AuthService
{
    private $userModel;
    
    public function __construct()
    {
        $this->userModel = new User();
    }
    
    /**
     * Attempt to login user
     * 
     * @param string $username Username (masinhvien or maquanly)
     * @param string $password Password
     * @return bool
     */
    public function attemptLogin($username, $password)
    {
        // Find user
        $user = $this->userModel->findByUsername($username);
        
        if (!$user) {
            return false;
        }
        
        // Verify password
        if (!$this->verifyPassword($password, $user['matkhau'])) {
            return false;
        }
        
        // Create session
        $this->createSession($user, $username);
        
        // Update last login (optional)
        $this->userModel->updateLastLogin($username);
        
        return true;
    }
    
    /**
     * Verify password
     * 
     * @param string $password Plain password
     * @param string $hash Stored password (hash or plain)
     * @return bool
     */
    private function verifyPassword($password, $hash)
    {
        // Check if password is hashed
        if (password_get_info($hash)['algo']) {
            // Password is hashed
            return password_verify($password, $hash);
        } else {
            // Legacy password (plain text) - compare directly
            // TODO: Update to hashed password after login
            return $password === $hash;
        }
    }
    
    /**
     * Create session for authenticated user
     * 
     * @param array $user User data
     * @param string $username Username used to login
     */
    public function createSession($user, $username)
    {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        // Set session variables
        Session::set('mataikhoan', $user['tentaikhoan']);
        Session::set('vaitro', $user['vaitro']);
        Session::set('user', $username);
        Session::set('session_token', bin2hex(random_bytes(16)));
        Session::set('csrf_token', bin2hex(random_bytes(32)));
    }
    
    /**
     * Destroy user session
     */
    public function destroySession()
    {
        Session::destroy();
    }
    
    /**
     * Check if user is authenticated
     * 
     * @return bool
     */
    public function isAuthenticated()
    {
        return Session::has('mataikhoan');
    }
    
    /**
     * Check if user has specific role
     * 
     * @param string $role Role to check
     * @return bool
     */
    public function hasRole($role)
    {
        return Session::get('vaitro') === $role;
    }
    
    /**
     * Get current user ID
     * 
     * @return string|null
     */
    public function getCurrentUserId()
    {
        return Session::get('user');
    }
    
    /**
     * Get current user role
     * 
     * @return string|null
     */
    public function getCurrentUserRole()
    {
        return Session::get('vaitro');
    }
}
