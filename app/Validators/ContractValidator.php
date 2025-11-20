<?php

namespace App\Validators;

/**
 * Contract Validator
 * Validates contract-related data
 */
class ContractValidator extends Validator
{
    /**
     * Validate contract creation
     */
    public function validateCreate(): bool
    {
        // Validate contract ID
        $this->required('mahopdong', 'Mã hợp đồng là bắt buộc');
        $this->alphanumeric('mahopdong', 'Mã hợp đồng chỉ được chứa chữ và số');
        $this->maxLength('mahopdong', 20, 'Mã hợp đồng không được vượt quá 20 ký tự');

        // Validate student ID
        $this->required('masinhvien', 'Mã sinh viên là bắt buộc');
        $this->alphanumeric('masinhvien', 'Mã sinh viên không hợp lệ');

        // Validate room ID
        $this->required('maphong', 'Mã phòng là bắt buộc');

        // Validate registration period ID (if provided)
        if (isset($this->data['madot']) && !empty($this->data['madot'])) {
            $this->alphanumeric('madot', 'Mã đợt đăng ký không hợp lệ');
        }

        // Validate start date
        $this->required('ngaybatdau', 'Ngày bắt đầu là bắt buộc');
        $this->date('ngaybatdau', 'Y-m-d', 'Ngày bắt đầu không hợp lệ');

        // Validate end date
        $this->required('ngayketthuc', 'Ngày kết thúc là bắt buộc');
        $this->date('ngayketthuc', 'Y-m-d', 'Ngày kết thúc không hợp lệ');

        // Validate end date is after start date
        $this->after('ngayketthuc', 'ngaybatdau', 'Ngày kết thúc phải sau ngày bắt đầu');

        // Validate contract duration (at least 1 month)
        $this->validateMinimumDuration();

        // Validate status
        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Chờ duyệt', 'Hiệu lực', 'Hết hạn', 'Bị từ chối'], 
                      'Trạng thái hợp đồng không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate contract update
     */
    public function validateUpdate(): bool
    {
        // Only validate dates if provided
        if (isset($this->data['ngaybatdau'])) {
            $this->date('ngaybatdau', 'Y-m-d', 'Ngày bắt đầu không hợp lệ');
        }

        if (isset($this->data['ngayketthuc'])) {
            $this->date('ngayketthuc', 'Y-m-d', 'Ngày kết thúc không hợp lệ');
        }

        if (isset($this->data['ngaybatdau']) && isset($this->data['ngayketthuc'])) {
            $this->after('ngayketthuc', 'ngaybatdau', 'Ngày kết thúc phải sau ngày bắt đầu');
            $this->validateMinimumDuration();
        }

        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Chờ duyệt', 'Hiệu lực', 'Hết hạn', 'Bị từ chối'], 
                      'Trạng thái hợp đồng không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate contract approval
     */
    public function validateApproval(): bool
    {
        $this->required('mahopdong', 'Mã hợp đồng là bắt buộc');
        return $this->passes();
    }

    /**
     * Validate contract rejection
     */
    public function validateRejection(): bool
    {
        $this->required('mahopdong', 'Mã hợp đồng là bắt buộc');
        
        // Reason is optional but if provided, must not be too long
        if (isset($this->data['lydo']) && !empty($this->data['lydo'])) {
            $this->maxLength('lydo', 500, 'Lý do từ chối không được vượt quá 500 ký tự');
        }

        return $this->passes();
    }

    /**
     * Validate contract termination
     */
    public function validateTermination(): bool
    {
        $this->required('mahopdong', 'Mã hợp đồng là bắt buộc');
        
        if (isset($this->data['lydo']) && !empty($this->data['lydo'])) {
            $this->maxLength('lydo', 500, 'Lý do chấm dứt không được vượt quá 500 ký tự');
        }

        return $this->passes();
    }

    /**
     * Validate minimum contract duration (at least 1 month)
     */
    private function validateMinimumDuration(): bool
    {
        $ngaybatdau = $this->data['ngaybatdau'] ?? '';
        $ngayketthuc = $this->data['ngayketthuc'] ?? '';

        if (empty($ngaybatdau) || empty($ngayketthuc)) {
            return true;
        }

        $start = \DateTime::createFromFormat('Y-m-d', $ngaybatdau);
        $end = \DateTime::createFromFormat('Y-m-d', $ngayketthuc);

        if (!$start || !$end) {
            return true;
        }

        $interval = $start->diff($end);
        $months = $interval->y * 12 + $interval->m;

        if ($months < 1) {
            $this->addError('ngayketthuc', 'Hợp đồng phải có thời hạn ít nhất 1 tháng');
            return false;
        }

        return true;
    }

    /**
     * Validate contract renewal
     */
    public function validateRenewal(): bool
    {
        $this->required('mahopdong', 'Mã hợp đồng là bắt buộc');
        $this->required('ngayketthuc_moi', 'Ngày kết thúc mới là bắt buộc');
        $this->date('ngayketthuc_moi', 'Y-m-d', 'Ngày kết thúc mới không hợp lệ');

        return $this->passes();
    }
}
