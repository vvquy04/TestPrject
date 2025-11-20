<?php
namespace App\Models;

use App\Core\Model;

/**
 * Student Model
 * Handles student data and related operations
 */
class Student extends Model
{
    protected $table = 'sinhvien';
    protected $primaryKey = 'masinhvien';
    
    /**
     * Get student information with room and contract details
     * 
     * @param string $masinhvien Student ID
     * @return array|false
     */
    public function getStudentInfo($masinhvien)
    {
        $sql = "SELECT s.*, p.sophong, hd.ngayketthuc, hd.mahopdong, hd.trangthai
                FROM sinhvien s
                LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
                LEFT JOIN phong p ON hd.maphong = p.maphong
                WHERE s.masinhvien = ?
                LIMIT 1";
        return $this->db->fetch($sql, [$masinhvien]);
    }
    
    /**
     * Get students by department (khoa)
     * 
     * @param string $khoa Department name
     * @return array
     */
    public function getStudentsByKhoa($khoa)
    {
        $sql = "SELECT * FROM {$this->table} WHERE khoa = ?";
        return $this->db->fetchAll($sql, [$khoa]);
    }
    
    /**
     * Update student profile
     * 
     * @param string $masinhvien Student ID
     * @param array $data Profile data
     * @return bool
     */
    public function updateProfile($masinhvien, $data)
    {
        return $this->update($masinhvien, $data);
    }
    
    /**
     * Get active contracts for student
     * 
     * @param string $masinhvien Student ID
     * @return array
     */
    public function getActiveContracts($masinhvien)
    {
        $sql = "SELECT hd.*, p.sophong, p.loaiphong
                FROM hopdong hd
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.masinhvien = ? AND hd.trangthai = 'Hiệu lực'";
        return $this->db->fetchAll($sql, [$masinhvien]);
    }
    
    /**
     * Get all students with active contracts
     * 
     * @return array
     */
    public function getActiveStudents()
    {
        $sql = "SELECT s.*, p.sophong, hd.mahopdong
                FROM sinhvien s
                INNER JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
                INNER JOIN phong p ON hd.maphong = p.maphong";
        return $this->db->fetchAll($sql);
    }
}
