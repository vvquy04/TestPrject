<?php

namespace App\Repositories;

/**
 * Service Repository
 * Handles database operations for services
 */
class ServiceRepository extends BaseRepository
{
    protected string $table = 'dichvu';
    protected string $primaryKey = 'madichvu';

    /**
     * Get all active services
     */
    public function getActiveServices(): array
    {
        return $this->where(['trangthai' => 'Hoạt động'], 'tendichvu ASC');
    }

    /**
     * Get service by ID with registration count
     */
    public function getWithRegistrationCount(string $madichvu): ?array
    {
        $query = "
            SELECT dv.*, 
                   COUNT(DISTINCT dkdv.masinhvien) AS so_dangky
            FROM dichvu dv
            LEFT JOIN dangkydichvu dkdv ON dv.madichvu = dkdv.madichvu AND dkdv.trangthai = 'Đang sử dụng'
            WHERE dv.madichvu = '" . $this->escape($madichvu) . "'
            GROUP BY dv.madichvu
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result);
    }

    /**
     * Get all services with registration counts
     */
    public function getAllWithRegistrationCounts(): array
    {
        $query = "
            SELECT dv.*, 
                   COUNT(DISTINCT dkdv.masinhvien) AS so_dangky
            FROM dichvu dv
            LEFT JOIN dangkydichvu dkdv ON dv.madichvu = dkdv.madichvu AND dkdv.trangthai = 'Đang sử dụng'
            GROUP BY dv.madichvu
            ORDER BY dv.tendichvu
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get services registered by student
     */
    public function getStudentServices(string $masinhvien): array
    {
        $query = "
            SELECT dv.*, 
                   dkdv.madangky,
                   dkdv.ngaydangky,
                   dkdv.trangthai AS trangthai_dangky
            FROM dichvu dv
            INNER JOIN dangkydichvu dkdv ON dv.madichvu = dkdv.madichvu
            WHERE dkdv.masinhvien = '" . $this->escape($masinhvien) . "'
            ORDER BY dkdv.ngaydangky DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get active services not registered by student
     */
    public function getAvailableForStudent(string $masinhvien): array
    {
        $query = "
            SELECT dv.*
            FROM dichvu dv
            WHERE dv.trangthai = 'Hoạt động'
            AND dv.madichvu NOT IN (
                SELECT madichvu 
                FROM dangkydichvu 
                WHERE masinhvien = '" . $this->escape($masinhvien) . "'
                AND trangthai = 'Đang sử dụng'
            )
            ORDER BY dv.tendichvu
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Check if service ID exists
     */
    public function serviceIdExists(string $madichvu): bool
    {
        return $this->exists(['madichvu' => $madichvu]);
    }

    /**
     * Get service statistics
     */
    public function getStatistics(): array
    {
        $query = "
            SELECT 
                COUNT(*) AS total_services,
                SUM(CASE WHEN trangthai = 'Hoạt động' THEN 1 ELSE 0 END) AS active_services,
                SUM(CASE WHEN trangthai = 'Ngừng hoạt động' THEN 1 ELSE 0 END) AS inactive_services
            FROM dichvu
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_services' => 0,
            'active_services' => 0,
            'inactive_services' => 0
        ];
    }
}
