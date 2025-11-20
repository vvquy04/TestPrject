<?php

namespace App\Validators;

/**
 * Notification Validator
 * Validates notification-related data
 */
class NotificationValidator extends Validator
{
    /**
     * Validate notification creation
     */
    public function validateCreate(): bool
    {
        // Validate notification ID
        $this->required('mathongbao', 'Mã thông báo là bắt buộc');
        $this->alphanumeric('mathongbao', 'Mã thông báo chỉ được chứa chữ và số');
        $this->maxLength('mathongbao', 20, 'Mã thông báo không được vượt quá 20 ký tự');

        // Validate title
        $this->required('tieude', 'Tiêu đề là bắt buộc');
        $this->minLength('tieude', 5, 'Tiêu đề phải có ít nhất 5 ký tự');
        $this->maxLength('tieude', 200, 'Tiêu đề không được vượt quá 200 ký tự');

        // Validate content
        $this->required('noidung', 'Nội dung là bắt buộc');
        $this->minLength('noidung', 10, 'Nội dung phải có ít nhất 10 ký tự');
        $this->maxLength('noidung', 2000, 'Nội dung không được vượt quá 2000 ký tự');

        // Validate manager ID
        $this->required('maquanly', 'Mã quản lý là bắt buộc');
        $this->alphanumeric('maquanly', 'Mã quản lý không hợp lệ');

        // Validate creation date
        if (isset($this->data['ngaydang'])) {
            $this->date('ngaydang', 'Y-m-d H:i:s', 'Ngày đăng không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate notification update
     */
    public function validateUpdate(): bool
    {
        if (isset($this->data['tieude'])) {
            $this->required('tieude', 'Tiêu đề là bắt buộc');
            $this->minLength('tieude', 5, 'Tiêu đề phải có ít nhất 5 ký tự');
            $this->maxLength('tieude', 200, 'Tiêu đề không được vượt quá 200 ký tự');
        }

        if (isset($this->data['noidung'])) {
            $this->required('noidung', 'Nội dung là bắt buộc');
            $this->minLength('noidung', 10, 'Nội dung phải có ít nhất 10 ký tự');
            $this->maxLength('noidung', 2000, 'Nội dung không được vượt quá 2000 ký tự');
        }

        return $this->passes();
    }

    /**
     * Validate notification deletion
     */
    public function validateDelete(): bool
    {
        $this->required('mathongbao', 'Mã thông báo là bắt buộc');
        return $this->passes();
    }
}
