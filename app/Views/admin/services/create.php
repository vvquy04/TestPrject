<?php 
$title = 'Thêm dịch vụ mới'; 
$activeMenu = 'services';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thêm dịch vụ mới</h1>
    <a href="/admin/services" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin dịch vụ</h6>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/admin/services/store">
                    <div class="form-group">
                        <label for="tendichvu">Tên dịch vụ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tendichvu" name="tendichvu" 
                               placeholder="Ví dụ: Điện, Nước, Internet..." required>
                    </div>

                    <div class="form-group">
                        <label for="mota">Mô tả</label>
                        <textarea class="form-control" id="mota" name="mota" rows="3" 
                                  placeholder="Mô tả chi tiết về dịch vụ"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="giadichvu">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="giadichvu" name="giadichvu" 
                               min="0" step="1000" placeholder="50000" required>
                        <small class="form-text text-muted">Giá áp dụng cho mỗi đơn vị sử dụng</small>
                    </div>

                    <div class="form-group">
                        <label for="trangthai">Trạng thái</label>
                        <select class="form-control" id="trangthai" name="trangthai">
                            <option value="Hoạt động" selected>Hoạt động</option>
                            <option value="Ngừng hoạt động">Ngừng hoạt động</option>
                        </select>
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu dịch vụ
                        </button>
                        <a href="/admin/services" class="btn btn-secondary">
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
                <p><strong>Các dịch vụ phổ biến:</strong></p>
                <ul>
                    <li>Tiền điện (theo kWh)</li>
                    <li>Tiền nước (theo m³)</li>
                    <li>Internet</li>
                    <li>Giặt ủi</li>
                    <li>Vệ sinh</li>
                </ul>
            </div>
        </div>
    </div>
</div>
