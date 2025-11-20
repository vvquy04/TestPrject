<?php

namespace App\Repositories;

/**
 * Contract Repository
 * Handles database operations for contracts
 */
class ContractRepository extends BaseRepository
{
    protected string $table = 'hopdong';
    protected string $primaryKey = 'mahopdong';

    /**
     * Get all contracts with details
     */
    public function getAllWithDetails(): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   s.email AS email_sinhvien,
                   s.lop,
                   p.sophong,
                   p.loaiphong,
                   p.giathue,
                   d.tendot,
                   d.ngaybatdau AS ngaybatdau_dot,
                   d.ngayketthuc AS ngayketthuc_dot
            FROM hopdong hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            INNER JOIN phong p ON hd.maphong = p.maphong
            LEFT JOIN dotdangky d ON hd.madot = d.madot
            ORDER BY hd.ngaybatdau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get active contracts
     */
    public function getActiveContracts(): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   p.sophong
            FROM hopdong hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            INNER JOIN phong p ON hd.maphong = p.maphong
            WHERE hd.trangthai = 'Hiệu lực'
            ORDER BY p.sophong, s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get contracts by status
     */
    public function getByStatus(string $trangthai): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   p.sophong
            FROM hopdong hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            INNER JOIN phong p ON hd.maphong = p.maphong
            WHERE hd.trangthai = '" . $this->escape($trangthai) . "'
            ORDER BY hd.ngaybatdau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get student's current contract
     */
    public function getStudentCurrentContract(string $masinhvien): ?array
    {
        $query = "
            SELECT hd.*, 
                   p.sophong,
                   p.loaiphong,
                   p.giathue
            FROM hopdong hd
            INNER JOIN phong p ON hd.maphong = p.maphong
            WHERE hd.masinhvien = '" . $this->escape($masinhvien) . "'
            AND hd.trangthai = 'Hiệu lực'
            ORDER BY hd.ngaybatdau DESC
            LIMIT 1
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result);
    }

    /**
     * Check if student has active contract
     */
    public function hasActiveContract(string $masinhvien): bool
    {
        $query = "
            SELECT COUNT(*) as total
            FROM hopdong
            WHERE masinhvien = '" . $this->escape($masinhvien) . "'
            AND trangthai = 'Hiệu lực'
        ";
        
        $result = $this->query($query);
        $data = $this->fetchOne($result);
        return (int)$data['total'] > 0;
    }

    /**
     * Get contracts expiring soon (within next 30 days)
     */
    public function getExpiringSoon(int $days = 30): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   s.email AS email_sinhvien,
                   p.sophong,
                   DATEDIFF(hd.ngayketthuc, CURDATE()) AS ngay_conlai
            FROM hopdong hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            INNER JOIN phong p ON hd.maphong = p.maphong
            WHERE hd.trangthai = 'Hiệu lực'
            AND hd.ngayketthuc BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL {$days} DAY)
            ORDER BY hd.ngayketthuc ASC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get contracts by registration period
     */
    public function getByRegistrationPeriod(string $madot): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   p.sophong
            FROM hopdong hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            INNER JOIN phong p ON hd.maphong = p.maphong
            WHERE hd.madot = '" . $this->escape($madot) . "'
            ORDER BY hd.ngaybatdau DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get contract statistics
     */
    public function getStatistics(): array
    {
        $query = "
            SELECT 
                COUNT(*) AS total_contracts,
                SUM(CASE WHEN trangthai = 'Hiệu lực' THEN 1 ELSE 0 END) AS active_contracts,
                SUM(CASE WHEN trangthai = 'Chờ duyệt' THEN 1 ELSE 0 END) AS pending_contracts,
                SUM(CASE WHEN trangthai = 'Hết hạn' THEN 1 ELSE 0 END) AS expired_contracts,
                SUM(CASE WHEN trangthai = 'Đã hủy' THEN 1 ELSE 0 END) AS cancelled_contracts
            FROM hopdong
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_contracts' => 0,
            'active_contracts' => 0,
            'pending_contracts' => 0,
            'expired_contracts' => 0,
            'cancelled_contracts' => 0
        ];
    }

    /**
     * Check if contract ID exists
     */
    public function contractIdExists(string $mahopdong): bool
    {
        return $this->exists(['mahopdong' => $mahopdong]);
    }

    /**
     * Update contract status
     */
    public function updateStatus(string $mahopdong, string $trangthai): bool
    {
        return $this->update($mahopdong, ['trangthai' => $trangthai]);
    }
}
