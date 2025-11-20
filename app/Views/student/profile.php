<?php 
$title = 'Thông tin cá nhân'; 
$activeMenu = 'profile';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Thông tin cá nhân</h1>
</div>

<!-- Alert Messages -->
<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>

<!-- Profile Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Cập nhật thông tin</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="/student/profile/update">
                    <div class="form-group">
                        <label>Mã sinh viên</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($student['masinhvien']) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Họ tên</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($student['hoten']) ?>" disabled>
                        <small class="form-text text-muted">Liên hệ ban quản lý để thay đổi</small>
                    </div>

                    <div class="form-group">
                        <label>Lớp</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($student['lop'] ?? '') ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Khoa</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($student['khoa'] ?? '') ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="sdt">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="sdt" name="sdt" 
                               value="<?= htmlspecialchars($student['sdt'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="diachi">Địa chỉ</label>
                        <textarea class="form-control" id="diachi" name="diachi" rows="3"><?= htmlspecialchars($student['diachi'] ?? '') ?></textarea>
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                        <a href="/student/dashboard" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-info">Hình ảnh</h6>
            </div>
            <div class="card-body text-center">
                <img src="/assets/images/userstudent.png" class="img-fluid rounded-circle mb-3" 
                     style="max-width: 200px;" alt="Avatar">
                <p class="text-muted small">Liên hệ ban quản lý để cập nhật ảnh đại diện</p>
            </div>
        </div>
    </div>
</div>
