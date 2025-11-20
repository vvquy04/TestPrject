<?php
namespace App\Helpers;

/**
 * Helper Functions
 * Utility functions for common tasks
 */
class Helper
{
    /**
     * Format currency (VND)
     * 
     * @param float $amount Amount to format
     * @return string
     */
    public static function formatCurrency($amount)
    {
        return number_format($amount, 0, ',', '.') . ' VNĐ';
    }
    
    /**
     * Format date (Vietnamese format)
     * 
     * @param string $date Date string
     * @param string $format Output format
     * @return string
     */
    public static function formatDate($date, $format = 'd/m/Y')
    {
        if (empty($date)) {
            return '';
        }
        
        try {
            return date($format, strtotime($date));
        } catch (\Exception $e) {
            return $date;
        }
    }
    
    /**
     * Format datetime (Vietnamese format)
     * 
     * @param string $datetime Datetime string
     * @return string
     */
    public static function formatDateTime($datetime)
    {
        return self::formatDate($datetime, 'd/m/Y H:i');
    }
    
    /**
     * Get status badge class
     * 
     * @param string $status Status text
     * @return string Bootstrap badge class
     */
    public static function getStatusClass($status)
    {
        $classes = [
            'Hiệu lực' => 'success',
            'Chờ duyệt' => 'warning',
            'Bị từ chối' => 'danger',
            'Hết hạn' => 'secondary',
            'Đã thanh toán' => 'success',
            'Chưa thanh toán' => 'danger',
            'Hoạt động' => 'success',
            'Ngừng hoạt động' => 'secondary'
        ];
        
        return $classes[$status] ?? 'info';
    }
    
    /**
     * Sanitize input
     * 
     * @param string $input Input string
     * @return string
     */
    public static function sanitize($input)
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Generate random string
     * 
     * @param int $length Length of string
     * @return string
     */
    public static function randomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string = '';
        
        for ($i = 0; $i < $length; $i++) {
            $string .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $string;
    }
    
    /**
     * Check if date is past
     * 
     * @param string $date Date string
     * @return bool
     */
    public static function isPastDate($date)
    {
        return strtotime($date) < time();
    }
    
    /**
     * Get days between dates
     * 
     * @param string $date1 First date
     * @param string $date2 Second date
     * @return int
     */
    public static function daysBetween($date1, $date2)
    {
        $datetime1 = new \DateTime($date1);
        $datetime2 = new \DateTime($date2);
        $interval = $datetime1->diff($datetime2);
        
        return $interval->days;
    }
    
    /**
     * Redirect helper
     * 
     * @param string $url URL to redirect
     */
    public static function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * Get current URL
     * 
     * @return string
     */
    public static function currentUrl()
    {
        return $_SERVER['REQUEST_URI'] ?? '/';
    }
    
    /**
     * Check if current URL matches pattern
     * 
     * @param string $pattern URL pattern
     * @return bool
     */
    public static function isCurrentUrl($pattern)
    {
        return strpos(self::currentUrl(), $pattern) !== false;
    }
}
