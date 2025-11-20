<?php

namespace App\Repositories;

/**
 * Student Repository
 * Handles database operations for students
 */
class StudentRepository extends BaseRepository
{
    protected string $table = 'sinhvien';
    protected string $primaryKey = 'masinhvien';

    /**
     * Find student by student ID
     */
    public function findByStudentId(string $masinhvien): ?array
    {
        return $this->find($masinhvien);
    }

    /**
     * Find student by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->first(['email' => $email]);
    }

    /**
     * Get students with contract information
     */
    public function getAllWithContracts(): array
    {
        $query = "
            SELECT s.*, 
                   p.sophong,
                   hd.mahopdong,
                   hd.ngaybatdau,
                   hd.ngayketthuc,
                   hd.trangthai AS trangthai_hopdong
            FROM sinhvien s
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            ORDER BY s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Get student with current contract
     */
    public function getWithCurrentContract(string $masinhvien): ?array
    {
        $query = "
            SELECT s.*, 
                   p.sophong,
                   p.loaiphong,
                   p.giathue,
                   hd.mahopdong,
                   hd.ngaybatdau,
                   hd.ngayketthuc,
                   hd.trangthai AS trangthai_hopdong
            FROM sinhvien s
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            WHERE s.masinhvien = '" . $this->escape($masinhvien) . "'
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result);
    }

    /**
     * Get students by class
     */
    public function getByClass(string $lop): array
    {
        return $this->where(['lop' => $lop], 'hoten ASC');
    }

    /**
     * Get students by faculty
     */
    public function getByFaculty(string $khoa): array
    {
        return $this->where(['khoa' => $khoa], 'hoten ASC');
    }

    /**
     * Get students by room
     */
    public function getByRoom(string $maphong): array
    {
        $query = "
            SELECT s.*
            FROM sinhvien s
            INNER JOIN hopdong hd ON s.masinhvien = hd.masinhvien
            WHERE hd.maphong = '" . $this->escape($maphong) . "'
            AND hd.trangthai = 'Hiệu lực'
            ORDER BY s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }

    /**
     * Check if student ID exists
     */
    public function studentIdExists(string $masinhvien): bool
    {
        return $this->exists(['masinhvien' => $masinhvien]);
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, ?string $excludeMasinhvien = null): bool
    {
        if ($excludeMasinhvien) {
            $query = "
                SELECT COUNT(*) as total 
                FROM {$this->table} 
                WHERE email = '" . $this->escape($email) . "' 
                AND masinhvien != '" . $this->escape($excludeMasinhvien) . "'
            ";
            $result = $this->query($query);
            $data = $this->fetchOne($result);
            return (int)$data['total'] > 0;
        }
        
        return $this->exists(['email' => $email]);
    }

    /**
     * Get student statistics
     */
    public function getStatistics(): array
    {
        $query = "
            SELECT 
                COUNT(DISTINCT s.masinhvien) AS total_students,
                COUNT(DISTINCT CASE WHEN hd.trangthai = 'Hiệu lực' THEN s.masinhvien END) AS students_with_contract,
                COUNT(DISTINCT s.khoa) AS total_faculties,
                COUNT(DISTINCT s.lop) AS total_classes
            FROM sinhvien s
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
        ";
        
        $result = $this->query($query);
        return $this->fetchOne($result) ?? [
            'total_students' => 0,
            'students_with_contract' => 0,
            'total_faculties' => 0,
            'total_classes' => 0
        ];
    }

    /**
     * Search students
     */
    public function search(string $keyword): array
    {
        $keyword = $this->escape($keyword);
        $query = "
            SELECT s.*, 
                   p.sophong,
                   hd.trangthai AS trangthai_hopdong
            FROM sinhvien s
            LEFT JOIN hopdong hd ON s.masinhvien = hd.masinhvien AND hd.trangthai = 'Hiệu lực'
            LEFT JOIN phong p ON hd.maphong = p.maphong
            WHERE s.masinhvien LIKE '%{$keyword}%'
            OR s.hoten LIKE '%{$keyword}%'
            OR s.email LIKE '%{$keyword}%'
            OR s.lop LIKE '%{$keyword}%'
            OR s.khoa LIKE '%{$keyword}%'
            ORDER BY s.hoten
        ";
        
        $result = $this->query($query);
        return $this->fetchAll($result);
    }
}
