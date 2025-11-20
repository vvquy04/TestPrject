<?php
namespace App\Models;

use App\Core\Model;

/**
 * Notification Model
 * Handles system notifications
 */
class Notification extends Model
{
    protected $table = 'thongbao';
    protected $primaryKey = 'mathongbao';
    
    /**
     * Get all notifications (newest first)
     * 
     * @param int $limit Number of notifications
     * @param int $offset Offset for pagination
     * @return array
     */
    public function getRecent($limit = 10, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY ngaygui DESC
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Get unread notifications count
     * 
     * @return int
     */
    public function getUnreadCount()
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE dadoc = 0";
        $result = $this->db->fetch($sql);
        return (int)($result['total'] ?? 0);
    }
    
    /**
     * Mark notification as read
     * 
     * @param string $mathongbao Notification ID
     * @return bool
     */
    public function markAsRead($mathongbao)
    {
        return $this->update($mathongbao, ['dadoc' => 1]);
    }
    
    /**
     * Mark all notifications as read
     * 
     * @return bool
     */
    public function markAllAsRead()
    {
        $sql = "UPDATE {$this->table} SET dadoc = 1 WHERE dadoc = 0";
        return $this->db->execute($sql);
    }
}
