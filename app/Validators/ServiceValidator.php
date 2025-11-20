<?php

namespace App\Validators;

/**
 * Service Validator
 * Validates service-related data
 */
class ServiceValidator extends Validator
{
    /**
     * Validate service creation
     */
    public function validateCreate(): bool
    {
        // Validate service ID
        $this->required('madichvu', 'Mã dịch vụ là bắt buộc');
        $this->alphanumeric('madichvu', 'Mã dịch vụ chỉ được chứa chữ và số');
        $this->maxLength('madichvu', 20, 'Mã dịch vụ không được vượt quá 20 ký tự');

        // Validate service name
        $this->required('tendichvu', 'Tên dịch vụ là bắt buộc');
        $this->minLength('tendichvu', 2, 'Tên dịch vụ phải có ít nhất 2 ký tự');
        $this->maxLength('tendichvu', 100, 'Tên dịch vụ không được vượt quá 100 ký tự');

        // Validate price
        $this->required('giadichvu', 'Đơn giá là bắt buộc');
        $this->numeric('giadichvu', 'Đơn giá phải là số');
        $this->min('giadichvu', 0, 'Đơn giá phải lớn hơn hoặc bằng 0');
        $this->max('giadichvu', 100000000, 'Đơn giá không được vượt quá 100,000,000');

        // Validate description (optional)
        if (isset($this->data['mota']) && !empty($this->data['mota'])) {
            $this->maxLength('mota', 500, 'Mô tả không được vượt quá 500 ký tự');
        }

        // Validate status
        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Hoạt động', 'Ngừng hoạt động'], 'Trạng thái không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate service update
     */
    public function validateUpdate(): bool
    {
        return $this->validateCreate();
    }

    /**
     * Validate service registration by student
     */
    public function validateRegistration(): bool
    {
        $this->required('madichvu', 'Mã dịch vụ là bắt buộc');
        $this->required('masinhvien', 'Mã sinh viên là bắt buộc');

        return $this->passes();
    }

    /**
     * Validate service cancellation
     */
    public function validateCancellation(): bool
    {
        $this->required('madangky', 'Mã đăng ký là bắt buộc');

        if (isset($this->data['lydo']) && !empty($this->data['lydo'])) {
            $this->maxLength('lydo', 500, 'Lý do hủy không được vượt quá 500 ký tự');
        }

        return $this->passes();
    }
}
