<?php

namespace App\Repositories;

/**
 * Room Repository
 * Handles database operations for rooms
 */
class RoomRepository extends BaseRepository
{
    protected string $table = 'phong';
    protected string $primaryKey = 'maphong';

    /**
     * Get all rooms with occupancy information
     */
    public function getAllWithOccupancy(): array
    {
        $query = "
            SELECT p.*, 
                   COUNT(hd.masinhvien) AS so_sinhvien,
                   CASE 
                       WHEN COUNT(hd.masinhvien) = p.succhua THEN 'Đầy'
                       WHEN COUNT(hd.masinhvien) > 0 THEN 'Còn trống'
                       ELSE 'Trống hoàn toàn'
                   END AS tinhtrang
            FROM phong p
            LEFT JOIN hopdong hd ON p.maphong = hd.maphong AND hd.trangthai = 'Hiệu lực'
            GROUP BY p.maphong
            ORDER BY p.sophong
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get room by room number
     */
    public function findByRoomNumber(string $sophong): ?array
    {
        return $this->first(['sophong' => $sophong]);
    }

    /**
     * Get available rooms
     */
    public function getAvailableRooms(): array
    {
        $query = "
            SELECT p.*, 
                   COUNT(hd.masinhvien) AS so_sinhvien
            FROM phong p
            LEFT JOIN hopdong hd ON p.maphong = hd.maphong AND hd.trangthai = 'Hiệu lực'
            WHERE p.trangthai = 'Hoạt động'
            GROUP BY p.maphong
            HAVING COUNT(hd.masinhvien) < p.succhua
            ORDER BY p.sophong
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get room statistics by type
     */
    public function getStatisticsByType(): array
    {
        $query = "
            SELECT 
                p.loaiphong,
                COUNT(DISTINCT p.maphong) AS total_rooms,
                COALESCE(SUM(CASE WHEN COUNT(hd.masinhvien) = p.succhua THEN 1 ELSE 0 END), 0) AS full_rooms,
                COALESCE(SUM(CASE WHEN COUNT(hd.masinhvien) > 0 AND COUNT(hd.masinhvien) < p.succhua THEN 1 ELSE 0 END), 0) AS partial_rooms,
                COALESCE(SUM(CASE WHEN COUNT(hd.masinhvien) = 0 THEN 1 ELSE 0 END), 0) AS empty_rooms
            FROM phong p
            LEFT JOIN hopdong hd ON p.maphong = hd.maphong AND hd.trangthai = 'Hiệu lực'
            GROUP BY p.loaiphong
            ORDER BY p.loaiphong
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Check if room number exists
     */
    public function roomNumberExists(string $sophong, ?string $excludeMaphong = null): bool
    {
        $conditions = ['sophong' => $sophong];
        
        if ($excludeMaphong) {
            $query = "
                SELECT COUNT(*) as total 
                FROM {$this->table} 
                WHERE sophong = '" . $this->escape($sophong) . "' 
                AND maphong != '" . $this->escape($excludeMaphong) . "'
            ";
            $result = $this->query($query);
            $data = $this->fetchOne($result);
            return (int)$data['total'] > 0;
        }
        
        return $this->exists($conditions);
    }

    /**
     * Get rooms by status
     */
    public function getRoomsByStatus(string $tinhtrang): array
    {
        $query = "
            SELECT p.*, 
                   COUNT(hd.masinhvien) AS so_sinhvien
            FROM phong p
            LEFT JOIN hopdong hd ON p.maphong = hd.maphong AND hd.trangthai = 'Hiệu lực'
            GROUP BY p.maphong
            HAVING CASE 
                       WHEN COUNT(hd.masinhvien) = p.succhua THEN 'Đầy'
                       WHEN COUNT(hd.masinhvien) > 0 THEN 'Còn trống'
                       ELSE 'Trống hoàn toàn'
                   END = '" . $this->escape($tinhtrang) . "'
            ORDER BY p.sophong
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get room occupancy rate
     */
    public function getOccupancyRate(): array
    {
        $query = "
            SELECT 
                SUM(p.succhua) AS total_capacity,
                COUNT(DISTINCT hd.masinhvien) AS total_occupied
            FROM phong p
            LEFT JOIN hopdong hd ON p.maphong = hd.maphong AND hd.trangthai = 'Hiệu lực'
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? ['total_capacity' => 0, 'total_occupied' => 0];
    }
}
