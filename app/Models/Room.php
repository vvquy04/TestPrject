<?php
namespace App\Models;

use App\Core\Model;

/**
 * Room Model
 * Handles room data and availability
 */
class Room extends Model
{
    protected $table = 'phong';
    protected $primaryKey = 'maphong';
    
    /**
     * Get all available rooms (not full)
     * 
     * @return array
     */
    public function getAvailableRooms()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE sothanhvienhientai < succhua
                ORDER BY sophong";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get room statistics (full, partially filled, empty)
     * 
     * @return array
     */
    public function getRoomStats()
    {
        $sql = "SELECT 
                    SUM(CASE WHEN sothanhvienhientai = succhua THEN 1 ELSE 0 END) AS day,
                    SUM(CASE WHEN sothanhvienhientai > 0 AND sothanhvienhientai < succhua THEN 1 ELSE 0 END) AS controng,
                    SUM(CASE WHEN sothanhvienhientai = 0 THEN 1 ELSE 0 END) AS tronghoantooan,
                    COUNT(*) AS total
                FROM {$this->table}";
        return $this->db->fetch($sql);
    }
    
    /**
     * Get room occupancy details
     * 
     * @param string $maphong Room ID
     * @return array|false
     */
    public function getRoomOccupancy($maphong)
    {
        $sql = "SELECT p.*, 
                    (p.succhua - p.sothanhvienhientai) AS slots_available,
                    CASE 
                        WHEN p.sothanhvienhientai = p.succhua THEN 'Đầy'
                        WHEN p.sothanhvienhientai > 0 THEN 'Còn trống'
                        ELSE 'Trống hoàn toàn'
                    END AS tinhtrang
                FROM {$this->table} p
                WHERE p.maphong = ?";
        return $this->db->fetch($sql, [$maphong]);
    }
    
    /**
     * Update room occupancy count
     * 
     * @param string $maphong Room ID
     * @param int $change Change in occupancy (+1 or -1)
     * @return bool
     */
    public function updateOccupancy($maphong, $change = 1)
    {
        $sql = "UPDATE {$this->table} 
                SET sothanhvienhientai = sothanhvienhientai + ? 
                WHERE maphong = ?";
        return $this->db->execute($sql, [$change, $maphong]);
    }
    
    /**
     * Check if room has available slots
     * 
     * @param string $maphong Room ID
     * @return bool
     */
    public function hasAvailableSlots($maphong)
    {
        $room = $this->find($maphong);
        return $room && $room['sothanhvienhientai'] < $room['succhua'];
    }
    
    /**
     * Generate next room ID
     * 
     * @return string
     */
    public function generateRoomId()
    {
        $sql = "SELECT MAX(maphong) AS max_id FROM {$this->table}";
        $result = $this->db->fetch($sql);
        $maxId = $result['max_id'] ?? 'P000';
        
        $number = (int)substr($maxId, 1) + 1;
        return 'P' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
