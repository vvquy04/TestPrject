<?php

namespace App\Validators;

/**
 * Request Validator
 * Validates student request-related data
 */
class RequestValidator extends Validator
{
    /**
     * Validate request creation
     */
    public function validateCreate(): bool
    {
        // Validate request ID
        $this->required('mayeucau', 'Mã yêu cầu là bắt buộc');
        $this->alphanumeric('mayeucau', 'Mã yêu cầu chỉ được chứa chữ và số');
        $this->maxLength('mayeucau', 20, 'Mã yêu cầu không được vượt quá 20 ký tự');

        // Validate student ID
        $this->required('masinhvien', 'Mã sinh viên là bắt buộc');
        $this->alphanumeric('masinhvien', 'Mã sinh viên không hợp lệ');

        // Validate request type
        $this->required('loaiyeucau', 'Loại yêu cầu là bắt buộc');
        $this->in('loaiyeucau', ['Sửa chữa', 'Thay đổi phòng', 'Khác'], 'Loại yêu cầu không hợp lệ');

        // Validate content
        $this->required('noidung', 'Nội dung là bắt buộc');
        $this->minLength('noidung', 10, 'Nội dung phải có ít nhất 10 ký tự');
        $this->maxLength('noidung', 1000, 'Nội dung không được vượt quá 1000 ký tự');

        // Validate request date
        if (isset($this->data['ngayyeucau'])) {
            $this->date('ngayyeucau', 'Y-m-d', 'Ngày yêu cầu không hợp lệ');
        }

        // Validate status
        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Đang chờ', 'Đã xử lý', 'Từ chối'], 'Trạng thái không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate request processing
     */
    public function validateProcess(): bool
    {
        $this->required('mayeucau', 'Mã yêu cầu là bắt buộc');
        $this->required('trangthai', 'Trạng thái là bắt buộc');
        $this->in('trangthai', ['Đã xử lý', 'Từ chối'], 'Trạng thái không hợp lệ');

        // Response is optional but if provided, must not be too long
        if (isset($this->data['phanhoi']) && !empty($this->data['phanhoi'])) {
            $this->maxLength('phanhoi', 500, 'Phản hồi không được vượt quá 500 ký tự');
        }

        return $this->passes();
    }
}
