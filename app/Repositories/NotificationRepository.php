<?php

namespace App\Repositories;

/**
 * Notification Repository
 * Handles database operations for notifications
 */
class NotificationRepository extends BaseRepository
{
    protected string $table = 'thongbao';
    protected string $primaryKey = 'mathongbao';

    /**
     * Get all notifications with manager information
     */
    public function getAllWithManagers(): array
    {
        $query = "
            SELECT tb.*, 
                   ql.hoten AS ten_quanly
            FROM thongbao tb
            LEFT JOIN quanly ql ON tb.maquanly = ql.maquanly
            ORDER BY tb.ngaydang DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get recent notifications
     */
    public function getRecentNotifications(int $limit = 10): array
    {
        $query = "
            SELECT tb.*, 
                   ql.hoten AS ten_quanly
            FROM thongbao tb
            LEFT JOIN quanly ql ON tb.maquanly = ql.maquanly
            ORDER BY tb.ngaydang DESC
            LIMIT {$limit}
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get notifications by manager
     */
    public function getByManager(string $maquanly): array
    {
        $query = "
            SELECT tb.*
            FROM thongbao tb
            WHERE tb.maquanly = '" . $this->escape($maquanly) . "'
            ORDER BY tb.ngaydang DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get notifications in date range
     */
    public function getInDateRange(string $startDate, string $endDate): array
    {
        $query = "
            SELECT tb.*, 
                   ql.hoten AS ten_quanly
            FROM thongbao tb
            LEFT JOIN quanly ql ON tb.maquanly = ql.maquanly
            WHERE tb.ngaydang BETWEEN '" . $this->escape($startDate) . "' AND '" . $this->escape($endDate) . "'
            ORDER BY tb.ngaydang DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Check if notification ID exists
     */
    public function notificationIdExists(string $mathongbao): bool
    {
        return $this->exists(['mathongbao' => $mathongbao]);
    }
}
