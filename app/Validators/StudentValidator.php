<?php

namespace App\Validators;

/**
 * Student Validator
 * Validates student-related data
 */
class StudentValidator extends Validator
{
    /**
     * Validate student registration/creation
     */
    public function validateCreate(): bool
    {
        // Validate student ID
        $this->required('masinhvien', 'Mã sinh viên là bắt buộc');
        $this->alphanumeric('masinhvien', 'Mã sinh viên chỉ được chứa chữ và số');
        $this->minLength('masinhvien', 5, 'Mã sinh viên phải có ít nhất 5 ký tự');
        $this->maxLength('masinhvien', 20, 'Mã sinh viên không được vượt quá 20 ký tự');

        // Validate full name
        $this->required('hoten', 'Họ tên là bắt buộc');
        $this->alpha('hoten', 'Họ tên chỉ được chứa chữ cái');
        $this->minLength('hoten', 3, 'Họ tên phải có ít nhất 3 ký tự');
        $this->maxLength('hoten', 100, 'Họ tên không được vượt quá 100 ký tự');

        // Validate email
        $this->required('email', 'Email là bắt buộc');
        $this->email('email', 'Email không hợp lệ');
        $this->maxLength('email', 100, 'Email không được vượt quá 100 ký tự');

        // Validate phone
        if (isset($this->data['sdt']) && !empty($this->data['sdt'])) {
            $this->phone('sdt', 'Số điện thoại không hợp lệ (phải là 10 số và bắt đầu bằng 03, 05, 07, 08, 09)');
        }

        // Validate class
        if (isset($this->data['lop']) && !empty($this->data['lop'])) {
            $this->alphanumeric('lop', 'Lớp chỉ được chứa chữ và số');
            $this->maxLength('lop', 20, 'Lớp không được vượt quá 20 ký tự');
        }

        // Validate faculty
        if (isset($this->data['khoa']) && !empty($this->data['khoa'])) {
            $this->maxLength('khoa', 100, 'Khoa không được vượt quá 100 ký tự');
        }

        // Validate gender
        if (isset($this->data['gioitinh']) && !empty($this->data['gioitinh'])) {
            $this->in('gioitinh', ['Nam', 'Nữ'], 'Giới tính không hợp lệ');
        }

        // Validate date of birth
        if (isset($this->data['ngaysinh']) && !empty($this->data['ngaysinh'])) {
            $this->date('ngaysinh', 'Y-m-d', 'Ngày sinh không hợp lệ');
            $this->validateAge();
        }

        // Validate address
        if (isset($this->data['diachi']) && !empty($this->data['diachi'])) {
            $this->maxLength('diachi', 255, 'Địa chỉ không được vượt quá 255 ký tự');
        }

        return $this->passes();
    }

    /**
     * Validate student profile update
     */
    public function validateUpdate(): bool
    {
        // Full name
        if (isset($this->data['hoten'])) {
            $this->required('hoten', 'Họ tên là bắt buộc');
            $this->alpha('hoten', 'Họ tên chỉ được chứa chữ cái');
            $this->minLength('hoten', 3, 'Họ tên phải có ít nhất 3 ký tự');
            $this->maxLength('hoten', 100, 'Họ tên không được vượt quá 100 ký tự');
        }

        // Email
        if (isset($this->data['email'])) {
            $this->required('email', 'Email là bắt buộc');
            $this->email('email', 'Email không hợp lệ');
        }

        // Phone
        if (isset($this->data['sdt']) && !empty($this->data['sdt'])) {
            $this->phone('sdt', 'Số điện thoại không hợp lệ');
        }

        // Other optional fields
        if (isset($this->data['lop']) && !empty($this->data['lop'])) {
            $this->alphanumeric('lop', 'Lớp chỉ được chứa chữ và số');
        }

        if (isset($this->data['ngaysinh']) && !empty($this->data['ngaysinh'])) {
            $this->date('ngaysinh', 'Y-m-d', 'Ngày sinh không hợp lệ');
            $this->validateAge();
        }

        return $this->passes();
    }

    /**
     * Validate age (must be between 16 and 40)
     */
    private function validateAge(): bool
    {
        $ngaysinh = $this->data['ngaysinh'] ?? '';
        if (empty($ngaysinh)) {
            return true;
        }

        $birthDate = \DateTime::createFromFormat('Y-m-d', $ngaysinh);
        $today = new \DateTime();
        $age = $today->diff($birthDate)->y;

        if ($age < 16) {
            $this->addError('ngaysinh', 'Sinh viên phải từ 16 tuổi trở lên');
            return false;
        }

        if ($age > 40) {
            $this->addError('ngaysinh', 'Tuổi không hợp lệ (quá 40 tuổi)');
            return false;
        }

        return true;
    }
}
