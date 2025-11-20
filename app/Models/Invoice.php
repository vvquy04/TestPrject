<?php
namespace App\Models;

use App\Core\Model;

/**
 * Invoice Model
 * Handles billing and payments
 */
class Invoice extends Model
{
    protected $table = 'hoadon';
    protected $primaryKey = 'mahoadon';
    
    /**
     * Get all unpaid invoices (no filter) or for specific student
     * 
     * @param string|null $masinhvien Student ID (optional)
     * @return array
     */
    public function getUnpaidInvoices($masinhvien = null)
    {
        if ($masinhvien) {
            $sql = "SELECT *, 
                           MONTH(ngaytao) as thang,
                           YEAR(ngaytao) as nam
                    FROM {$this->table}
                    WHERE masinhvien = ? AND trangthaithanhtoan = 'Chưa thanh toán'
                    ORDER BY ngaytao DESC";
            return $this->db->fetchAll($sql, [$masinhvien]);
        }
        
        $sql = "SELECT h.*, 
                       s.hoten, s.masinhvien,
                       MONTH(h.ngaytao) as thang,
                       YEAR(h.ngaytao) as nam
                FROM {$this->table} h
                INNER JOIN sinhvien s ON h.masinhvien = s.masinhvien
                WHERE h.trangthaithanhtoan = 'Chưa thanh toán'
                ORDER BY h.ngaytao DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get total revenue for a date range
     * 
     * @param string|null $dateFrom Start date
     * @param string|null $dateTo End date
     * @return float
     */
    public function getTotalRevenue($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT SUM(tongtien) AS total 
                FROM {$this->table} 
                WHERE trangthaithanhtoan = 'Đã thanh toán'";
        
        $params = [];
        if ($dateFrom) {
            $sql .= " AND ngaytao >= ?";
            $params[] = $dateFrom;
        }
        if ($dateTo) {
            $sql .= " AND ngaytao <= ?";
            $params[] = $dateTo;
        }
        
        $result = $this->db->fetch($sql, $params);
        return (float)($result['total'] ?? 0);
    }
    
    /**
     * Get monthly revenue
     * 
     * @return float
     */
    public function getMonthlyRevenue()
    {
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->getTotalRevenue($firstDay, $lastDay);
    }
    
    /**
     * Mark invoice as paid
     * 
     * @param string $mahoadon Invoice ID
     * @return bool
     */
    public function markAsPaid($mahoadon)
    {
        return $this->update($mahoadon, [
            'trangthaithanhtoan' => 'Đã thanh toán'
        ]);
    }
    
    /**
     * Check if invoice exists for student in a specific month
     * 
     * @param string $masinhvien Student ID
     * @param int $thang Month
     * @param int $nam Year
     * @return bool
     */
    public function checkInvoiceExists($masinhvien, $thang, $nam)
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table}
                WHERE masinhvien = ? 
                AND MONTH(ngaytao) = ? 
                AND YEAR(ngaytao) = ?";
        $result = $this->db->fetch($sql, [$masinhvien, $thang, $nam]);
        return ($result['total'] ?? 0) > 0;
    }
    
    /**
     * Get invoices by status
     * 
     * @param string $status Status
     * @return array
     */
    public function getInvoicesByStatus($status)
    {
        $sql = "SELECT h.*, 
                       s.hoten, s.masinhvien,
                       MONTH(h.ngaytao) as thang,
                       YEAR(h.ngaytao) as nam
                FROM {$this->table} h
                INNER JOIN sinhvien s ON h.masinhvien = s.masinhvien
                WHERE h.trangthaithanhtoan = ?
                ORDER BY h.ngaytao DESC";
        return $this->db->fetchAll($sql, [$status]);
    }
    
    /**
     * Get all invoices with student info
     * 
     * @return array
     */
    public function getAllWithDetails()
    {
        $sql = "SELECT h.*, 
                       s.hoten, s.masinhvien, 
                       p.sophong,
                       MONTH(h.ngaytao) as thang,
                       YEAR(h.ngaytao) as nam
                FROM {$this->table} h
                INNER JOIN sinhvien s ON h.masinhvien = s.masinhvien
                LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
                LEFT JOIN phong p ON hd.maphong = p.maphong
                ORDER BY h.ngaytao DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get invoices for a student
     * 
     * @param string $masinhvien Student ID
     * @return array
     */
    public function getInvoicesByStudent($masinhvien)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE masinhvien = ?
                ORDER BY ngaytao DESC";
        return $this->db->fetchAll($sql, [$masinhvien]);
    }
    
    /**
     * Generate next invoice ID
     * 
     * @return string
     */
    public function generateInvoiceId()
    {
        $sql = "SELECT MAX(mahoadon) AS max_id FROM {$this->table}";
        $result = $this->db->fetch($sql);
        $maxId = $result['max_id'] ?? 'HĐ0000';
        
        $number = (int)substr($maxId, 2) + 1;
        return 'HĐ' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
