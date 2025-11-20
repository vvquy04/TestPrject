/**
 * Form Enhancements - UI/UX Improvements
 * Quản lý KTX
 */

(function() {
    'use strict';

    // ========== FORM VALIDATION ==========
    window.addEventListener('load', function() {
        // Bootstrap validation
        var forms = document.getElementsByClassName('needs-validation');
        Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Scroll to first invalid field
                    var firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
                form.classList.add('was-validated');
            }, false);
        });
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Initialize popovers
        $('[data-toggle="popover"]').popover();
    });

    // ========== REAL-TIME VALIDATION ==========
    document.addEventListener('DOMContentLoaded', function() {
        // Phone number validation
        const phoneInputs = document.querySelectorAll('input[type="tel"]');
        phoneInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                const value = e.target.value.replace(/\D/g, '');
                if (value.length === 10) {
                    e.target.classList.add('is-valid');
                    e.target.classList.remove('is-invalid');
                } else if (value.length > 0) {
                    e.target.classList.add('is-invalid');
                    e.target.classList.remove('is-valid');
                }
            });
        });

        // Email validation
        const emailInputs = document.querySelectorAll('input[type="email"]');
        emailInputs.forEach(input => {
            input.addEventListener('blur', function(e) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (e.target.value && emailRegex.test(e.target.value)) {
                    e.target.classList.add('is-valid');
                    e.target.classList.remove('is-invalid');
                } else if (e.target.value) {
                    e.target.classList.add('is-invalid');
                    e.target.classList.remove('is-valid');
                }
            });
        });

        // Number inputs formatting
        const priceInputs = document.querySelectorAll('input[name="giathue"], input[name="dongia"]');
        priceInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                const value = parseInt(e.target.value);
                const preview = document.getElementById(e.target.id + 'Preview');
                if (value > 0 && preview) {
                    const formatted = new Intl.NumberFormat('vi-VN', {
                        style: 'currency',
                        currency: 'VND'
                    }).format(value);
                    preview.textContent = '💰 ' + formatted;
                    preview.classList.add('text-success');
                }
            });
        });
    });

    // ========== CHARACTER COUNTER ==========
    window.initCharCounter = function(textareaId, maxLength) {
        const textarea = document.getElementById(textareaId);
        if (!textarea) return;
        
        const counter = document.createElement('small');
        counter.className = 'form-text text-muted text-right';
        counter.id = textareaId + 'Counter';
        textarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = remaining + ' ký tự còn lại';
            if (remaining < 20) {
                counter.classList.add('text-danger');
                counter.classList.remove('text-muted');
            } else {
                counter.classList.add('text-muted');
                counter.classList.remove('text-danger');
            }
        }
        
        textarea.setAttribute('maxlength', maxLength);
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    };

    // ========== AUTO-FILL HELPERS ==========
    
    // Room type -> Capacity mapping
    window.setupRoomTypeAutoFill = function() {
        const roomTypeSelect = document.getElementById('loaiphong');
        const capacityInput = document.getElementById('succhua');
        
        if (!roomTypeSelect || !capacityInput) return;
        
        const capacityMap = {
            'Phòng đơn': 1,
            'Phòng đôi': 2,
            'Phòng 4 người': 4,
            'Phòng 6 người': 6,
            'Phòng 8 người': 8
        };
        
        roomTypeSelect.addEventListener('change', function(e) {
            const capacity = capacityMap[e.target.value];
            if (capacity) {
                capacityInput.value = capacity;
                capacityInput.dispatchEvent(new Event('input'));
            }
        });
    };

    // ========== DATE VALIDATION ==========
    window.setupDateValidation = function() {
        const startDateInput = document.getElementById('ngaybatdau');
        const endDateInput = document.getElementById('ngayketthuc');
        
        if (!startDateInput || !endDateInput) return;
        
        startDateInput.addEventListener('change', function() {
            const startDate = new Date(this.value);
            const minEndDate = new Date(startDate);
            minEndDate.setMonth(minEndDate.getMonth() + 1);
            
            endDateInput.min = minEndDate.toISOString().split('T')[0];
            
            if (endDateInput.value) {
                const endDate = new Date(endDateInput.value);
                if (endDate <= startDate) {
                    endDateInput.value = '';
                }
            }
        });
        
        endDateInput.addEventListener('change', function() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(this.value);
            const diffMonths = (endDate - startDate) / (1000 * 60 * 60 * 24 * 30);
            
            if (diffMonths < 1) {
                alert('Thời gian hợp đồng tối thiểu là 1 tháng');
                this.value = '';
            }
        });
    };

    // ========== CONFIRM BEFORE LEAVE ==========
    window.setupFormChangeDetection = function(formId) {
        const form = document.getElementById(formId);
        if (!form) return;
        
        let formChanged = false;
        
        form.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('change', function() {
                formChanged = true;
            });
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged && !form.classList.contains('submitted')) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });
        
        form.addEventListener('submit', function() {
            form.classList.add('submitted');
            formChanged = false;
        });
    };

    // ========== DYNAMIC SELECT OPTIONS ==========
    window.initSelect2 = function(selector, options) {
        if (typeof $.fn.select2 !== 'undefined') {
            $(selector).select2(Object.assign({
                placeholder: "Tìm kiếm...",
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() {
                        return "Không tìm thấy kết quả";
                    },
                    searching: function() {
                        return "Đang tìm kiếm...";
                    }
                }
            }, options));
        }
    };

    // ========== FILE UPLOAD PREVIEW ==========
    window.setupFilePreview = function(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        
        if (!input || !preview) return;
        
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        preview.innerHTML = `<img src="${event.target.result}" class="img-thumbnail" style="max-width: 200px;">`;
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.innerHTML = `
                        <div class="alert alert-info">
                            <i class="fas fa-file"></i> ${file.name} (${formatFileSize(file.size)})
                        </div>
                    `;
                }
            }
        });
    };

    // ========== UTILITY FUNCTIONS ==========
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // ========== PASSWORD STRENGTH METER ==========
    window.setupPasswordStrength = function(passwordId) {
        const password = document.getElementById(passwordId);
        if (!password) return;
        
        const meter = document.createElement('div');
        meter.className = 'password-strength-meter mt-2';
        meter.innerHTML = `
            <div class="progress" style="height: 5px;">
                <div class="progress-bar" id="${passwordId}StrengthBar"></div>
            </div>
            <small class="form-text" id="${passwordId}StrengthText"></small>
        `;
        password.parentNode.appendChild(meter);
        
        password.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            const bar = document.getElementById(passwordId + 'StrengthBar');
            const text = document.getElementById(passwordId + 'StrengthText');
            
            bar.style.width = strength.percent + '%';
            bar.className = 'progress-bar ' + strength.class;
            text.textContent = strength.text;
            text.className = 'form-text ' + strength.class;
        });
    };

    function calculatePasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]/)) strength += 25;
        if (password.match(/[A-Z]/)) strength += 25;
        if (password.match(/[0-9]/)) strength += 12.5;
        if (password.match(/[^a-zA-Z0-9]/)) strength += 12.5;
        
        if (strength < 40) {
            return { percent: strength, class: 'bg-danger', text: 'Yếu' };
        } else if (strength < 70) {
            return { percent: strength, class: 'bg-warning', text: 'Trung bình' };
        } else {
            return { percent: strength, class: 'bg-success', text: 'Mạnh' };
        }
    }

    // ========== PREVENT DOUBLE SUBMIT ==========
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
                    
                    // Re-enable after 3 seconds (in case of validation failure)
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = submitBtn.dataset.originalText || 'Lưu';
                    }, 3000);
                }
            });
        });
    });

})();

// ========== EXPORT FUNCTIONS ==========
window.FormEnhancements = {
    initCharCounter: initCharCounter,
    setupRoomTypeAutoFill: setupRoomTypeAutoFill,
    setupDateValidation: setupDateValidation,
    setupFormChangeDetection: setupFormChangeDetection,
    initSelect2: initSelect2,
    setupFilePreview: setupFilePreview,
    setupPasswordStrength: setupPasswordStrength
};
