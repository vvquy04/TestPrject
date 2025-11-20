<?php

namespace App\Repositories;

/**
 * Invoice Repository
 * Handles database operations for invoices
 */
class InvoiceRepository extends BaseRepository
{
    protected string $table = 'hoadon';
    protected string $primaryKey = 'mahoadon';

    /**
     * Get invoice with details
     */
    public function getWithDetails(string $mahoadon): ?array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   s.email AS email_sinhvien,
                   s.lop,
                   p.sophong
            FROM hoadon hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            LEFT JOIN hopdong hop ON s.masinhvien = hop.masinhvien AND hop.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hop.maphong = p.maphong
            WHERE hd.mahoadon = '" . $this->escape($mahoadon) . "'
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result);
    }

    /**
     * Get invoice details (items)
     */
    public function getInvoiceDetails(string $mahoadon): array
    {
        $query = "
            SELECT ct.*, 
                   dv.tendichvu
            FROM chitiethoadon ct
            INNER JOIN dichvu dv ON ct.madichvu = dv.madichvu
            WHERE ct.mahoadon = '" . $this->escape($mahoadon) . "'
            ORDER BY ct.mact
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get all invoices with student information
     */
    public function getAllWithStudents(): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   s.lop,
                   p.sophong
            FROM hoadon hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            LEFT JOIN hopdong hop ON s.masinhvien = hop.masinhvien AND hop.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hop.maphong = p.maphong
            ORDER BY hd.thang DESC, hd.nam DESC, s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get unpaid invoices
     */
    public function getUnpaidInvoices(): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   s.email AS email_sinhvien,
                   p.sophong
            FROM hoadon hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            LEFT JOIN hopdong hop ON s.masinhvien = hop.masinhvien AND hop.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hop.maphong = p.maphong
            WHERE hd.trangthai = 'Chưa thanh toán'
            ORDER BY hd.thang DESC, hd.nam DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get student invoices
     */
    public function getStudentInvoices(string $masinhvien): array
    {
        $query = "
            SELECT hd.*
            FROM hoadon hd
            WHERE hd.masinhvien = '" . $this->escape($masinhvien) . "'
            ORDER BY hd.nam DESC, hd.thang DESC
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get invoices by month/year
     */
    public function getByMonthYear(int $thang, int $nam): array
    {
        $query = "
            SELECT hd.*, 
                   s.hoten AS ten_sinhvien,
                   p.sophong
            FROM hoadon hd
            INNER JOIN sinhvien s ON hd.masinhvien = s.masinhvien
            LEFT JOIN hopdong hop ON s.masinhvien = hop.masinhvien AND hop.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hop.maphong = p.maphong
            WHERE hd.thang = {$thang} AND hd.nam = {$nam}
            ORDER BY s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Check if invoice exists for student in month/year
     */
    public function existsForStudentInMonth(string $masinhvien, int $thang, int $nam, ?string $excludeMahoadon = null): bool
    {
        $query = "
            SELECT COUNT(*) as total
            FROM hoadon
            WHERE masinhvien = '" . $this->escape($masinhvien) . "'
            AND thang = {$thang}
            AND nam = {$nam}
        ";
        
        if ($excludeMahoadon) {
            $query .= " AND mahoadon != '" . $this->escape($excludeMahoadon) . "'";
        }
        
        $result = $this->query($query);
        $data = $this->fetchOne($result);
        return (int)$data['total'] > 0;
    }

    /**
     * Mark invoice as paid
     */
    public function markAsPaid(string $mahoadon): bool
    {
        return $this->update($mahoadon, [
            'trangthai' => 'Đã thanh toán',
            'ngaythanhtoan' => date('Y-m-d')
        ]);
    }

    /**
     * Get revenue by month
     */
    public function getRevenueByMonth(int $thang, int $nam): array
    {
        $query = "
            SELECT 
                COUNT(*) AS total_invoices,
                SUM(tongtien) AS total_revenue,
                SUM(CASE WHEN trangthai = 'Đã thanh toán' THEN tongtien ELSE 0 END) AS paid_revenue,
                SUM(CASE WHEN trangthai = 'Chưa thanh toán' THEN tongtien ELSE 0 END) AS unpaid_revenue
            FROM hoadon
            WHERE thang = {$thang} AND nam = {$nam}
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_invoices' => 0,
            'total_revenue' => 0,
            'paid_revenue' => 0,
            'unpaid_revenue' => 0
        ];
    }

    /**
     * Get invoice statistics
     */
    public function getStatistics(): array
    {
        $query = "
            SELECT 
                COUNT(*) AS total_invoices,
                SUM(CASE WHEN trangthai = 'Đã thanh toán' THEN 1 ELSE 0 END) AS paid_invoices,
                SUM(CASE WHEN trangthai = 'Chưa thanh toán' THEN 1 ELSE 0 END) AS unpaid_invoices,
                SUM(tongtien) AS total_amount,
                SUM(CASE WHEN trangthai = 'Đã thanh toán' THEN tongtien ELSE 0 END) AS paid_amount,
                SUM(CASE WHEN trangthai = 'Chưa thanh toán' THEN tongtien ELSE 0 END) AS unpaid_amount
            FROM hoadon
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_invoices' => 0,
            'paid_invoices' => 0,
            'unpaid_invoices' => 0,
            'total_amount' => 0,
            'paid_amount' => 0,
            'unpaid_amount' => 0
        ];
    }
}
