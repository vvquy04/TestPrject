<?php
namespace App\Models;

use App\Core\Model;

/**
 * User Model
 * Handles user authentication and account management
 */
class User extends Model
{
    protected $table = 'taikhoan';
    protected $primaryKey = 'tentaikhoan';
    
    /**
     * Find user by username (masinhvien or maquanly)
     * 
     * @param string $username Username to search
     * @return array|false
     */
    public function findByUsername($username)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE masinhvien = ? OR maquanly = ? 
                LIMIT 1";
        return $this->db->fetch($sql, [$username, $username]);
    }
    
    /**
     * Verify password for user
     * 
     * @param string $username Username
     * @param string $password Password to verify
     * @return bool
     */
    public function verifyPassword($username, $password)
    {
        $user = $this->findByUsername($username);
        
        if (!$user) {
            return false;
        }
        
        // Check if password is hashed
        if (password_get_info($user['matkhau'])['algo']) {
            // Password is hashed, use password_verify
            return password_verify($password, $user['matkhau']);
        } else {
            // Password is not hashed (legacy), compare directly
            return $user['matkhau'] === $password;
        }
    }
    
    /**
     * Update last login time
     * 
     * @param string $username Username
     * @return bool
     */
    public function updateLastLogin($username)
    {
        $sql = "UPDATE {$this->table} 
                SET last_login = NOW() 
                WHERE masinhvien = ? OR maquanly = ?";
        return $this->db->execute($sql, [$username, $username]);
    }
    
    /**
     * Create new user account
     * 
     * @param array $data User data
     * @return bool
     */
    public function createUser($data)
    {
        // Hash password before storing
        if (isset($data['matkhau'])) {
            $data['matkhau'] = password_hash($data['matkhau'], PASSWORD_DEFAULT);
        }
        
        return $this->create($data);
    }
}
