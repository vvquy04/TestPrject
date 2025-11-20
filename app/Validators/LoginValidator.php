<?php

namespace App\Validators;

/**
 * Login Validator
 * Validates authentication-related data
 */
class LoginValidator extends Validator
{
    /**
     * Validate login credentials
     */
    public function validateLogin(): bool
    {
        // Validate username
        $this->required('username', 'Vui lòng nhập mã đăng nhập');
        $this->minLength('username', 3, 'Mã đăng nhập phải có ít nhất 3 ký tự');
        $this->maxLength('username', 50, 'Mã đăng nhập không được vượt quá 50 ký tự');
        $this->alphanumeric('username', 'Mã đăng nhập chỉ được chứa chữ và số');

        // Validate password
        $this->required('password', 'Vui lòng nhập mật khẩu');
        $this->minLength('password', 6, 'Mật khẩu phải có ít nhất 6 ký tự');

        return $this->passes();
    }

    /**
     * Validate password change
     */
    public function validatePasswordChange(): bool
    {
        // Validate current password
        $this->required('current_password', 'Vui lòng nhập mật khẩu hiện tại');

        // Validate new password
        $this->required('new_password', 'Vui lòng nhập mật khẩu mới');
        $this->minLength('new_password', 6, 'Mật khẩu mới phải có ít nhất 6 ký tự');
        $this->maxLength('new_password', 100, 'Mật khẩu mới không được vượt quá 100 ký tự');

        // Validate confirm password
        $this->required('new_password_confirmation', 'Vui lòng xác nhận mật khẩu mới');
        $this->confirmed('new_password', 'Mật khẩu xác nhận không khớp');

        // Check if new password is different from current
        if (isset($this->data['current_password']) && isset($this->data['new_password'])) {
            if ($this->data['current_password'] === $this->data['new_password']) {
                $this->addError('new_password', 'Mật khẩu mới phải khác mật khẩu hiện tại');
            }
        }

        return $this->passes();
    }

    /**
     * Validate password reset request
     */
    public function validatePasswordResetRequest(): bool
    {
        $this->required('email', 'Vui lòng nhập email');
        $this->email('email', 'Email không hợp lệ');

        return $this->passes();
    }

    /**
     * Validate password reset
     */
    public function validatePasswordReset(): bool
    {
        $this->required('token', 'Token không hợp lệ');
        $this->required('password', 'Vui lòng nhập mật khẩu mới');
        $this->minLength('password', 6, 'Mật khẩu phải có ít nhất 6 ký tự');
        $this->confirmed('password', 'Mật khẩu xác nhận không khớp');

        return $this->passes();
    }
}
