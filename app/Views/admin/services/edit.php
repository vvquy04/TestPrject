<?php 
$title = 'Sửa dịch vụ'; 
$activeMenu = 'services';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Sửa dịch vụ</h1>
    <a href="/admin/services" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin dịch vụ: <?= htmlspecialchars($service['tendichvu']) ?></h6>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/admin/services/<?= $service['madichvu'] ?>/update">
                    <div class="form-group">
                        <label>Mã dịch vụ</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($service['madichvu']) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="tendichvu">Tên dịch vụ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tendichvu" name="tendichvu" 
                               value="<?= htmlspecialchars($service['tendichvu']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="mota">Mô tả</label>
                        <textarea class="form-control" id="mota" name="mota" rows="3"><?= htmlspecialchars($service['mota'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="giadichvu">Đơn giá (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="giadichvu" name="giadichvu" 
                               min="0" step="1000" value="<?= htmlspecialchars($service['giadichvu']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="trangthai">Trạng thái</label>
                        <select class="form-control" id="trangthai" name="trangthai">
                            <option value="Hoạt động" <?= $service['trangthai'] == 'Hoạt động' ? 'selected' : '' ?>>Hoạt động</option>
                            <option value="Ngừng hoạt động" <?= $service['trangthai'] == 'Ngừng hoạt động' ? 'selected' : '' ?>>Ngừng hoạt động</option>
                        </select>
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                        <a href="/admin/services" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
