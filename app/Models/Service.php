<?php
namespace App\Models;

use App\Core\Model;

/**
 * Service Model
 * Handles dormitory services
 */
class Service extends Model
{
    protected $table = 'dichvu';
    protected $primaryKey = 'madichvu';
    
    /**
     * Get all active services
     * 
     * @return array
     */
    public function getActiveServices()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE trangthai = 'Hoạt động'
                ORDER BY tendichvu";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get service by name
     * 
     * @param string $tendichvu Service name
     * @return array|false
     */
    public function getServiceByName($tendichvu)
    {
        $sql = "SELECT * FROM {$this->table} WHERE tendichvu = ? LIMIT 1";
        return $this->db->fetch($sql, [$tendichvu]);
    }
    
    /**
     * Update service status
     * 
     * @param string $madichvu Service ID
     * @param string $status New status
     * @return bool
     */
    public function updateServiceStatus($madichvu, $status)
    {
        return $this->update($madichvu, ['trangthai' => $status]);
    }
    
    /**
     * Toggle service status (active/inactive)
     * 
     * @param string $madichvu Service ID
     * @return bool
     */
    public function toggleStatus($madichvu)
    {
        $service = $this->find($madichvu);
        if (!$service) {
            return false;
        }
        
        $newStatus = $service['trangthai'] === 'Hoạt động' ? 'Ngừng hoạt động' : 'Hoạt động';
        return $this->updateServiceStatus($madichvu, $newStatus);
    }
    
    /**
     * Generate next service ID
     * 
     * @return string
     */
    public function generateServiceId()
    {
        $sql = "SELECT MAX(madichvu) AS max_id FROM {$this->table}";
        $result = $this->db->fetch($sql);
        $maxId = $result['max_id'] ?? 'DV000';
        
        $number = (int)substr($maxId, 2) + 1;
        return 'DV' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
