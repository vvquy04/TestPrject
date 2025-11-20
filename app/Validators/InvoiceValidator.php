<?php

namespace App\Validators;

/**
 * Invoice Validator
 * Validates invoice-related data
 */
class InvoiceValidator extends Validator
{
    /**
     * Validate invoice creation
     */
    public function validateCreate(): bool
    {
        // Validate invoice ID
        $this->required('mahoadon', 'Mã hóa đơn là bắt buộc');
        $this->alphanumeric('mahoadon', 'Mã hóa đơn chỉ được chứa chữ và số');
        $this->maxLength('mahoadon', 20, 'Mã hóa đơn không được vượt quá 20 ký tự');

        // Validate student ID
        $this->required('masinhvien', 'Mã sinh viên là bắt buộc');
        $this->alphanumeric('masinhvien', 'Mã sinh viên không hợp lệ');

        // Validate month
        $this->required('thang', 'Tháng là bắt buộc');
        $this->integer('thang', 'Tháng phải là số nguyên');
        $this->min('thang', 1, 'Tháng phải từ 1-12');
        $this->max('thang', 12, 'Tháng phải từ 1-12');

        // Validate year
        $this->required('nam', 'Năm là bắt buộc');
        $this->integer('nam', 'Năm phải là số nguyên');
        $this->min('nam', 2020, 'Năm không hợp lệ');
        $this->max('nam', 2050, 'Năm không hợp lệ');

        // Validate total amount
        $this->required('tongtien', 'Tổng tiền là bắt buộc');
        $this->numeric('tongtien', 'Tổng tiền phải là số');
        $this->min('tongtien', 0, 'Tổng tiền phải lớn hơn hoặc bằng 0');

        // Validate creation date
        if (isset($this->data['ngaytao'])) {
            $this->date('ngaytao', 'Y-m-d', 'Ngày tạo không hợp lệ');
        }

        // Validate payment date (optional)
        if (isset($this->data['ngaythanhtoan']) && !empty($this->data['ngaythanhtoan'])) {
            $this->date('ngaythanhtoan', 'Y-m-d H:i:s', 'Ngày thanh toán không hợp lệ');
        }

        // Validate status
        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Chưa thanh toán', 'Đã thanh toán'], 'Trạng thái không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate invoice update
     */
    public function validateUpdate(): bool
    {
        // Only validate provided fields
        if (isset($this->data['tongtien'])) {
            $this->numeric('tongtien', 'Tổng tiền phải là số');
            $this->min('tongtien', 0, 'Tổng tiền phải lớn hơn hoặc bằng 0');
        }

        if (isset($this->data['ngaythanhtoan']) && !empty($this->data['ngaythanhtoan'])) {
            $this->date('ngaythanhtoan', 'Y-m-d H:i:s', 'Ngày thanh toán không hợp lệ');
        }

        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Chưa thanh toán', 'Đã thanh toán'], 'Trạng thái không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate mark as paid
     */
    public function validateMarkPaid(): bool
    {
        $this->required('mahoadon', 'Mã hóa đơn là bắt buộc');
        return $this->passes();
    }

    /**
     * Validate invoice deletion
     */
    public function validateDelete(): bool
    {
        $this->required('mahoadon', 'Mã hóa đơn là bắt buộc');
        return $this->passes();
    }

    /**
     * Validate invoice detail item
     */
    public function validateDetailItem(): bool
    {
        $this->required('mahoadon', 'Mã hóa đơn là bắt buộc');
        $this->required('madichvu', 'Mã dịch vụ là bắt buộc');
        
        $this->required('soluong', 'Số lượng là bắt buộc');
        $this->numeric('soluong', 'Số lượng phải là số');
        $this->min('soluong', 0, 'Số lượng phải lớn hơn hoặc bằng 0');

        $this->required('dongia', 'Đơn giá là bắt buộc');
        $this->numeric('dongia', 'Đơn giá phải là số');
        $this->min('dongia', 0, 'Đơn giá phải lớn hơn hoặc bằng 0');

        $this->required('thanhtien', 'Thành tiền là bắt buộc');
        $this->numeric('thanhtien', 'Thành tiền phải là số');
        $this->min('thanhtien', 0, 'Thành tiền phải lớn hơn hoặc bằng 0');

        return $this->passes();
    }

    /**
     * Custom validation: Check if invoice period is valid
     */
    public function validateInvoicePeriod(): bool
    {
        $thang = $this->data['thang'] ?? 0;
        $nam = $this->data['nam'] ?? 0;

        if (empty($thang) || empty($nam)) {
            return true;
        }

        $currentYear = (int)date('Y');
        $currentMonth = (int)date('m');

        // Don't allow invoices more than 3 months in the future
        if ($nam > $currentYear || ($nam == $currentYear && $thang > $currentMonth + 3)) {
            $this->addError('thang', 'Không thể tạo hóa đơn quá xa trong tương lai');
            return false;
        }

        return true;
    }
}
