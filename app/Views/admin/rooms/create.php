<?php 
$title = 'Thêm phòng mới'; 
$activeMenu = 'rooms';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thêm phòng mới</h1>
    <a href="/admin/rooms" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin phòng</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/rooms/store" class="needs-validation" novalidate>
                    <!-- Section: Thông tin phòng -->
                    <div class="form-section">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-door-open"></i> Thông tin phòng
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sophong" class="required">
                                        Số phòng
                                        <i class="fas fa-question-circle text-muted" 
                                           data-toggle="tooltip" 
                                           title="Nhập số hoặc mã định danh phòng (VD: 101, 102A)"></i>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-hashtag"></i>
                                            </span>
                                        </div>
                                        <input type="text" 
                                               class="form-control form-control-lg" 
                                               id="sophong" 
                                               name="sophong" 
                                               placeholder="101, 102A..." 
                                               pattern="[A-Za-z0-9]+"
                                               required
                                               autocomplete="off">
                                        <div class="invalid-feedback">
                                            Vui lòng nhập số phòng hợp lệ
                                        </div>
                                        <div class="valid-feedback">
                                            <i class="fas fa-check"></i> Hợp lệ
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="loaiphong" class="required">
                                        Loại phòng
                                        <i class="fas fa-question-circle text-muted" 
                                           data-toggle="tooltip" 
                                           title="Chọn loại phòng phù hợp với sức chứa"></i>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-bed"></i>
                                            </span>
                                        </div>
                                        <select class="form-control form-control-lg" id="loaiphong" name="loaiphong" required>
                                            <option value="">-- Chọn loại phòng --</option>
                                            <option value="Phòng đơn">Phòng đơn (1 người)</option>
                                            <option value="Phòng đôi">Phòng đôi (2 người)</option>
                                            <option value="Phòng 4 người" selected>Phòng 4 người</option>
                                            <option value="Phòng 6 người">Phòng 6 người</option>
                                            <option value="Phòng 8 người">Phòng 8 người</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Vui lòng chọn loại phòng
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="succhua" class="required">
                                        Sức chứa
                                        <i class="fas fa-question-circle text-muted" 
                                           data-toggle="tooltip" 
                                           title="Số sinh viên tối đa có thể ở trong phòng"></i>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-users"></i>
                                            </span>
                                        </div>
                                        <input type="number" 
                                               class="form-control form-control-lg" 
                                               id="succhua" 
                                               name="succhua" 
                                               min="1" 
                                               max="20" 
                                               value="4" 
                                               required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">người</span>
                                        </div>
                                        <div class="invalid-feedback">
                                            Sức chứa phải từ 1-20 người
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Khuyến nghị: 4-8 người/phòng
                                    </small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="giathue" class="required">
                                        Giá thuê (VNĐ/tháng)
                                        <i class="fas fa-question-circle text-muted" 
                                           data-toggle="tooltip" 
                                           title="Nhập giá thuê mỗi tháng cho phòng"></i>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </span>
                                        </div>
                                        <input type="number" 
                                               class="form-control form-control-lg" 
                                               id="giathue" 
                                               name="giathue" 
                                               min="100000" 
                                               max="10000000"
                                               step="50000" 
                                               placeholder="500000" 
                                               required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">₫</span>
                                        </div>
                                        <div class="invalid-feedback">
                                            Giá thuê phải từ 100,000₫ - 10,000,000₫
                                        </div>
                                    </div>
                                    <small class="form-text text-success" id="pricePreview"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sticky Actions -->
                    <div class="form-actions sticky-bottom bg-white p-3 border-top mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Lưu phòng
                        </button>
                        <button type="reset" class="btn btn-secondary btn-lg">
                            <i class="fas fa-undo"></i> Đặt lại
                        </button>
                        <a href="/admin/rooms" class="btn btn-light btn-lg">
                            <i class="fas fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Hướng dẫn</h6>
            </div>
            <div class="card-body">
                <p><strong>Lưu ý khi thêm phòng:</strong></p>
                <ul>
                    <li>Số phòng không được trùng với phòng đã có</li>
                    <li>Sức chứa phải lớn hơn 0</li>
                    <li>Giá thuê phải là số dương</li>
                    <li>Mã phòng sẽ được tự động tạo</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Price preview
document.getElementById('giathue').addEventListener('input', function(e) {
    const value = parseInt(e.target.value);
    if (value > 0) {
        const formatted = new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(value);
        document.getElementById('pricePreview').textContent = '💰 ' + formatted;
    }
});

// Auto-fill capacity based on room type
document.getElementById('loaiphong').addEventListener('change', function(e) {
    const capacityMap = {
        'Phòng đơn': 1,
        'Phòng đôi': 2,
        'Phòng 4 người': 4,
        'Phòng 6 người': 6,
        'Phòng 8 người': 8
    };
    const capacity = capacityMap[e.target.value];
    if (capacity) {
        document.getElementById('succhua').value = capacity;
    }
});

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script>

<style>
.form-section {
    padding: 20px;
    background: #f8f9fc;
    border-radius: 8px;
    margin-bottom: 20px;
}

.sticky-bottom {
    position: sticky;
    bottom: 0;
    z-index: 100;
    box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
}
</style>
