<?php 
$title = 'Đăng ký nội trú'; 
$activeMenu = 'contracts';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Đăng ký nội trú</h1>
    <a href="/student/contracts" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Thông tin đăng ký</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="/student/contracts/register">
                    <div class="form-group">
                        <label for="maphong">Chọn phòng <span class="text-danger">*</span></label>
                        <select class="form-control" id="maphong" name="maphong" required>
                            <option value="">-- Chọn phòng --</option>
                            <?php if (!empty($rooms)): ?>
                                <?php foreach ($rooms as $room): ?>
                                    <?php
                                        $available = $room['succhua'] - $room['sothanhvienhientai'];
                                    ?>
                                    <option value="<?= htmlspecialchars($room['maphong']) ?>">
                                        Phòng <?= htmlspecialchars($room['sophong']) ?> - 
                                        <?= htmlspecialchars($room['loaiphong']) ?> - 
                                        Còn <?= $available ?> chỗ - 
                                        <?= number_format($room['giathue'], 0, ',', '.') ?> VNĐ/tháng
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>Không có phòng trống</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ngaybatdau">Ngày bắt đầu <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="ngaybatdau" name="ngaybatdau" 
                                       min="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ngayketthuc">Ngày kết thúc <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="ngayketthuc" name="ngayketthuc" 
                                       min="<?= date('Y-m-d', strtotime('+1 month')) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Lưu ý:</strong>
                        <ul class="mb-0">
                            <li>Hợp đồng cần được ban quản lý duyệt</li>
                            <li>Chỉ có thể đăng ký khi chưa có hợp đồng đang hiệu lực</li>
                            <li>Thời gian hợp đồng tối thiểu 1 tháng</li>
                        </ul>
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Gửi đăng ký
                        </button>
                        <a href="/student/contracts" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-info">Quy trình đăng ký</h6>
            </div>
            <div class="card-body">
                <ol>
                    <li class="mb-2">Chọn phòng phù hợp</li>
                    <li class="mb-2">Chọn thời gian ở</li>
                    <li class="mb-2">Gửi đăng ký</li>
                    <li class="mb-2">Chờ ban quản lý duyệt</li>
                    <li class="mb-2">Nhận thông báo và thanh toán</li>
                </ol>
            </div>
        </div>
    </div>
</div>
