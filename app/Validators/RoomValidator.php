<?php

namespace App\Validators;

/**
 * Room Validator
 * Validates room-related data
 */
class RoomValidator extends Validator
{
    /**
     * Validate room creation
     */
    public function validateCreate(): bool
    {
        // Validate room number
        $this->required('sophong', 'Số phòng là bắt buộc');
        $this->alphanumeric('sophong', 'Số phòng chỉ được chứa chữ và số');
        $this->maxLength('sophong', 10, 'Số phòng không được vượt quá 10 ký tự');

        // Validate room type
        $this->required('loaiphong', 'Loại phòng là bắt buộc');
        $this->in('loaiphong', ['Phòng đơn', 'Phòng đôi', 'Phòng 4 người', 'Phòng 6 người', 'Phòng 8 người'], 
                  'Loại phòng không hợp lệ');

        // Validate capacity
        $this->required('succhua', 'Sức chứa là bắt buộc');
        $this->integer('succhua', 'Sức chứa phải là số nguyên');
        $this->min('succhua', 1, 'Sức chứa phải lớn hơn 0');
        $this->max('succhua', 10, 'Sức chứa không được vượt quá 10 người');

        // Validate price
        $this->required('giathue', 'Giá thuê là bắt buộc');
        $this->numeric('giathue', 'Giá thuê phải là số');
        $this->min('giathue', 0, 'Giá thuê phải lớn hơn hoặc bằng 0');
        $this->max('giathue', 10000000, 'Giá thuê không được vượt quá 10,000,000');

        // Validate status
        if (isset($this->data['trangthai'])) {
            $this->in('trangthai', ['Hoạt động', 'Bảo trì'], 'Trạng thái không hợp lệ');
        }

        return $this->passes();
    }

    /**
     * Validate room update
     */
    public function validateUpdate(): bool
    {
        return $this->validateCreate();
    }

    /**
     * Validate room number uniqueness check data
     */
    public function validateRoomNumberCheck(): bool
    {
        $this->required('sophong', 'Số phòng là bắt buộc');
        $this->alphanumeric('sophong', 'Số phòng chỉ được chứa chữ và số');
        
        return $this->passes();
    }

    /**
     * Custom validation: Check capacity matches room type
     */
    public function validateCapacityMatchesType(): bool
    {
        $loaiphong = $this->data['loaiphong'] ?? '';
        $succhua = $this->data['succhua'] ?? 0;

        $capacityMap = [
            'Phòng đơn' => 1,
            'Phòng đôi' => 2,
            'Phòng 4 người' => 4,
            'Phòng 6 người' => 6,
            'Phòng 8 người' => 8,
        ];

        if (isset($capacityMap[$loaiphong]) && $capacityMap[$loaiphong] != $succhua) {
            $this->addError('succhua', "Sức chứa không khớp với loại phòng. Loại '{$loaiphong}' phải có sức chứa {$capacityMap[$loaiphong]} người");
            return false;
        }

        return true;
    }
}
