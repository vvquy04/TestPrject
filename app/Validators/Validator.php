<?php

namespace App\Validators;

/**
 * Base Validator Class
 * Provides common validation methods
 */
class Validator
{
    protected array $errors = [];
    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !$this->passes();
    }

    /**
     * Get all errors
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get first error message
     */
    public function firstError(): ?string
    {
        if (empty($this->errors)) {
            return null;
        }
        $firstKey = array_key_first($this->errors);
        return $this->errors[$firstKey][0] ?? null;
    }

    /**
     * Add error message
     */
    protected function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    /**
     * Validate required field
     */
    protected function required(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? null;
        if (empty($value) && $value !== '0' && $value !== 0) {
            $this->addError($field, $message ?? "Trường {$field} là bắt buộc");
            return false;
        }
        return true;
    }

    /**
     * Validate email format
     */
    protected function email(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, $message ?? "Email không hợp lệ");
            return false;
        }
        return true;
    }

    /**
     * Validate minimum length
     */
    protected function minLength(string $field, int $min, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && mb_strlen($value) < $min) {
            $this->addError($field, $message ?? "Trường {$field} phải có ít nhất {$min} ký tự");
            return false;
        }
        return true;
    }

    /**
     * Validate maximum length
     */
    protected function maxLength(string $field, int $max, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && mb_strlen($value) > $max) {
            $this->addError($field, $message ?? "Trường {$field} không được vượt quá {$max} ký tự");
            return false;
        }
        return true;
    }

    /**
     * Validate exact length
     */
    protected function exactLength(string $field, int $length, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && mb_strlen($value) !== $length) {
            $this->addError($field, $message ?? "Trường {$field} phải có đúng {$length} ký tự");
            return false;
        }
        return true;
    }

    /**
     * Validate numeric value
     */
    protected function numeric(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !is_numeric($value)) {
            $this->addError($field, $message ?? "Trường {$field} phải là số");
            return false;
        }
        return true;
    }

    /**
     * Validate integer value
     */
    protected function integer(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
            $this->addError($field, $message ?? "Trường {$field} phải là số nguyên");
            return false;
        }
        return true;
    }

    /**
     * Validate minimum value
     */
    protected function min(string $field, float $min, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && is_numeric($value) && (float)$value < $min) {
            $this->addError($field, $message ?? "Trường {$field} phải lớn hơn hoặc bằng {$min}");
            return false;
        }
        return true;
    }

    /**
     * Validate maximum value
     */
    protected function max(string $field, float $max, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && is_numeric($value) && (float)$value > $max) {
            $this->addError($field, $message ?? "Trường {$field} phải nhỏ hơn hoặc bằng {$max}");
            return false;
        }
        return true;
    }

    /**
     * Validate phone number (Vietnamese format)
     */
    protected function phone(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !preg_match('/^(0[3|5|7|8|9])+([0-9]{8})$/', $value)) {
            $this->addError($field, $message ?? "Số điện thoại không hợp lệ");
            return false;
        }
        return true;
    }

    /**
     * Validate date format
     */
    protected function date(string $field, string $format = 'Y-m-d', string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value)) {
            $d = \DateTime::createFromFormat($format, $value);
            if (!$d || $d->format($format) !== $value) {
                $this->addError($field, $message ?? "Ngày tháng không hợp lệ");
                return false;
            }
        }
        return true;
    }

    /**
     * Validate date after another date
     */
    protected function after(string $field, string $afterField, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        $afterValue = $this->data[$afterField] ?? '';
        
        if (!empty($value) && !empty($afterValue)) {
            if (strtotime($value) <= strtotime($afterValue)) {
                $this->addError($field, $message ?? "Ngày {$field} phải sau ngày {$afterField}");
                return false;
            }
        }
        return true;
    }

    /**
     * Validate date before another date
     */
    protected function before(string $field, string $beforeField, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        $beforeValue = $this->data[$beforeField] ?? '';
        
        if (!empty($value) && !empty($beforeValue)) {
            if (strtotime($value) >= strtotime($beforeValue)) {
                $this->addError($field, $message ?? "Ngày {$field} phải trước ngày {$beforeField}");
                return false;
            }
        }
        return true;
    }

    /**
     * Validate value is in array
     */
    protected function in(string $field, array $values, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !in_array($value, $values)) {
            $this->addError($field, $message ?? "Giá trị không hợp lệ");
            return false;
        }
        return true;
    }

    /**
     * Validate alpha only (letters)
     */
    protected function alpha(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !preg_match('/^[\p{L}\s]+$/u', $value)) {
            $this->addError($field, $message ?? "Trường {$field} chỉ được chứa chữ cái");
            return false;
        }
        return true;
    }

    /**
     * Validate alphanumeric
     */
    protected function alphanumeric(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !preg_match('/^[\p{L}0-9\s]+$/u', $value)) {
            $this->addError($field, $message ?? "Trường {$field} chỉ được chứa chữ cái và số");
            return false;
        }
        return true;
    }

    /**
     * Validate regex pattern
     */
    protected function regex(string $field, string $pattern, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !preg_match($pattern, $value)) {
            $this->addError($field, $message ?? "Định dạng không hợp lệ");
            return false;
        }
        return true;
    }

    /**
     * Validate confirmed field (e.g., password confirmation)
     */
    protected function confirmed(string $field, string $message = null): bool
    {
        $value = $this->data[$field] ?? '';
        $confirmValue = $this->data[$field . '_confirmation'] ?? '';
        
        if ($value !== $confirmValue) {
            $this->addError($field, $message ?? "Xác nhận không khớp");
            return false;
        }
        return true;
    }

    /**
     * Sanitize string
     */
    protected function sanitize(string $value): string
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Get sanitized data
     */
    public function getData(): array
    {
        $sanitized = [];
        foreach ($this->data as $key => $value) {
            $sanitized[$key] = is_string($value) ? $this->sanitize($value) : $value;
        }
        return $sanitized;
    }
}
