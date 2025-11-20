<?php

namespace App\Repositories;

/**
 * Request Repository
 * Handles database operations for student requests
 */
class RequestRepository extends BaseRepository
{
    protected string $table = 'yeucau';
    protected string $primaryKey = 'mayeucau';

    /**
     * Get all requests with student information
     */
    public function getAllWithStudents(): array
    {
        $query = "
            SELECT yc.*, 
                   s.hoten AS ten_sinhvien,
                   s.lop,
                   p.sophong
            FROM yeucau yc
            INNER JOIN sinhvien s ON yc.masinhvien = s.masinhvien
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            ORDER BY yc.ngayyeucau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get pending requests
     */
    public function getPendingRequests(): array
    {
        $query = "
            SELECT yc.*, 
                   s.hoten AS ten_sinhvien,
                   s.lop,
                   p.sophong
            FROM yeucau yc
            INNER JOIN sinhvien s ON yc.masinhvien = s.masinhvien
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            WHERE yc.trangthai = 'Chờ xử lý'
            ORDER BY yc.ngayyeucau ASC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get requests by status
     */
    public function getByStatus(string $trangthai): array
    {
        $query = "
            SELECT yc.*, 
                   s.hoten AS ten_sinhvien,
                   s.lop,
                   p.sophong
            FROM yeucau yc
            INNER JOIN sinhvien s ON yc.masinhvien = s.masinhvien
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            WHERE yc.trangthai = '" . $this->escape($trangthai) . "'
            ORDER BY yc.ngayyeucau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get requests by type
     */
    public function getByType(string $loaiyeucau): array
    {
        $query = "
            SELECT yc.*, 
                   s.hoten AS ten_sinhvien,
                   s.lop,
                   p.sophong
            FROM yeucau yc
            INNER JOIN sinhvien s ON yc.masinhvien = s.masinhvien
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            WHERE yc.loaiyeucau = '" . $this->escape($loaiyeucau) . "'
            ORDER BY yc.ngayyeucau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get student requests
     */
    public function getStudentRequests(string $masinhvien): array
    {
        $query = "
            SELECT yc.*
            FROM yeucau yc
            WHERE yc.masinhvien = '" . $this->escape($masinhvien) . "'
            ORDER BY yc.ngayyeucau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Process request
     */
    public function processRequest(string $mayeucau, string $trangthai, ?string $phanhoi = null): bool
    {
        $data = [
            'trangthai' => $trangthai,
            'ngayxuly' => date('Y-m-d')
        ];
        
        if ($phanhoi) {
            $data['phanhoi'] = $phanhoi;
        }
        
        return $this->update($mayeucau, $data);
    }

    /**
     * Get request statistics
     */
    public function getStatistics(): array
    {
        $query = "
            SELECT 
                COUNT(*) AS total_requests,
                SUM(CASE WHEN trangthai = 'Chờ xử lý' THEN 1 ELSE 0 END) AS pending_requests,
                SUM(CASE WHEN trangthai = 'Đã xử lý' THEN 1 ELSE 0 END) AS processed_requests,
                SUM(CASE WHEN trangthai = 'Từ chối' THEN 1 ELSE 0 END) AS rejected_requests,
                SUM(CASE WHEN loaiyeucau = 'Sửa chữa' THEN 1 ELSE 0 END) AS repair_requests,
                SUM(CASE WHEN loaiyeucau = 'Thay đổi phòng' THEN 1 ELSE 0 END) AS room_change_requests
            FROM yeucau
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_requests' => 0,
            'pending_requests' => 0,
            'processed_requests' => 0,
            'rejected_requests' => 0,
            'repair_requests' => 0,
            'room_change_requests' => 0
        ];
    }

    /**
     * Check if request ID exists
     */
    public function requestIdExists(string $mayeucau): bool
    {
        return $this->exists(['mayeucau' => $mayeucau]);
    }
}
