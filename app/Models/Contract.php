<?php
namespace App\Models;

use App\Core\Model;

/**
 * Contract Model
 * Handles dorm contracts and registrations
 */
class Contract extends Model
{
    protected $table = 'hopdong';
    protected $primaryKey = 'mahopdong';
    
    /**
     * Get active contract for student
     * 
     * @param string $masinhvien Student ID
     * @return array|false
     */
    public function getActiveContract($masinhvien)
    {
        $sql = "SELECT hd.*, p.sophong, p.loaiphong, p.giathue
                FROM {$this->table} hd
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.masinhvien = ? AND hd.trangthai = 'Hiệu lực'
                LIMIT 1";
        return $this->db->fetch($sql, [$masinhvien]);
    }
    
    /**
     * Get contracts by status
     * 
     * @param string $status Contract status
     * @return array
     */
    public function getContractsByStatus($status)
    {
        $sql = "SELECT hd.*, s.hoten, s.lop, p.sophong
                FROM {$this->table} hd
                INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.trangthai = ?
                ORDER BY hd.ngaybatdau DESC";
        return $this->db->fetchAll($sql, [$status]);
    }
    
    /**
     * Get all contracts with student and room info
     * 
     * @return array
     */
    public function getAllWithDetails()
    {
        $sql = "SELECT hd.*, s.hoten, s.lop, s.khoa, p.sophong, p.loaiphong
                FROM {$this->table} hd
                INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
                INNER JOIN phong p ON hd.maphong = p.maphong
                ORDER BY hd.ngaybatdau DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Check if room is available for new contract
     * 
     * @param string $maphong Room ID
     * @return bool
     */
    public function checkRoomAvailability($maphong)
    {
        $roomModel = new Room();
        return $roomModel->hasAvailableSlots($maphong);
    }
    
    /**
     * Update contract status
     * 
     * @param string $mahopdong Contract ID
     * @param string $status New status
     * @return bool
     */
    public function updateContractStatus($mahopdong, $status)
    {
        return $this->update($mahopdong, ['trangthai' => $status]);
    }
    
    /**
     * Generate next contract ID
     * 
     * @return string
     */
    public function generateContractId()
    {
        $sql = "SELECT MAX(mahopdong) AS max_id FROM {$this->table}";
        $result = $this->db->fetch($sql);
        $maxId = $result['max_id'] ?? 'HD0000';
        
        $number = (int)substr($maxId, 2) + 1;
        return 'HD' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get contracts expiring soon (within days)
     * 
     * @param int $days Number of days
     * @return array
     */
    public function getExpiringSoon($days = 30)
    {
        $sql = "SELECT hd.*, s.hoten, s.sodienthoai, p.sophong
                FROM {$this->table} hd
                INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.trangthai = 'Hiệu lực'
                AND hd.ngayketthuc BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
                ORDER BY hd.ngayketthuc";
        return $this->db->fetchAll($sql, [$days]);
    }
    
    /**
     * Get recent contracts
     * 
     * @param int $limit Number of contracts
     * @return array
     */
    public function getRecentContracts($limit = 10)
    {
        $sql = "SELECT hd.*, s.hoten, p.sophong
                FROM {$this->table} hd
                INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
                INNER JOIN phong p ON hd.maphong = p.maphong
                ORDER BY hd.ngaybatdau DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    /**
     * Count active students
     * 
     * @return int
     */
    public function countActiveStudents()
    {
        $sql = "SELECT COUNT(DISTINCT masinhvien) AS total
                FROM {$this->table}
                WHERE trangthai = 'Hiệu lực'";
        $result = $this->db->fetch($sql);
        return (int)($result['total'] ?? 0);
    }
    
    /**
     * Get contract with full details
     * 
     * @param string $id Contract ID
     * @return array|false
     */
    public function getContractWithDetails($id)
    {
        $sql = "SELECT hd.*, s.hoten, s.sodienthoai, s.email, s.lop, s.khoa,
                       p.sophong, p.loaiphong, p.giathue
                FROM {$this->table} hd
                INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.{$this->primaryKey} = ?
                LIMIT 1";
        return $this->db->fetch($sql, [$id]);
    }
}
