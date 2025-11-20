<?php 
$title = 'Tạo hóa đơn mới'; 
$activeMenu = 'invoices';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tạo hóa đơn mới</h1>
    <a href="/admin/invoices" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin hóa đơn</h6>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/admin/invoices/store">
                    <div class="form-group">
                        <label for="mahopdong">Hợp đồng <span class="text-danger">*</span></label>
                        <select class="form-control" id="mahopdong" name="mahopdong" required>
                            <option value="">-- Chọn hợp đồng --</option>
                            <?php if (!empty($contracts)): ?>
                                <?php foreach ($contracts as $contract): ?>
                                    <option value="<?= htmlspecialchars($contract['mahopdong']) ?>">
                                        <?= htmlspecialchars($contract['mahopdong']) ?> - 
                                        <?= htmlspecialchars($contract['hoten']) ?> - 
                                        Phòng <?= htmlspecialchars($contract['sophong']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="form-text text-muted">Chọn hợp đồng đang hiệu lực</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="thang">Tháng <span class="text-danger">*</span></label>
                                <select class="form-control" id="thang" name="thang" required>
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= $i ?>" <?= $i == date('n') ? 'selected' : '' ?>>
                                            Tháng <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nam">Năm <span class="text-danger">*</span></label>
                                <select class="form-control" id="nam" name="nam" required>
                                    <?php 
                                    $currentYear = date('Y');
                                    for ($i = $currentYear - 1; $i <= $currentYear + 1; $i++): 
                                    ?>
                                        <option value="<?= $i ?>" <?= $i == $currentYear ? 'selected' : '' ?>>
                                            <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Tổng tiền sẽ tự động lấy từ giá thuê phòng trong hợp đồng
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Tạo hóa đơn
                        </button>
                        <a href="/admin/invoices" class="btn btn-secondary">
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
                <p><strong>Lưu ý:</strong></p>
                <ul>
                    <li>Chỉ tạo hóa đơn cho hợp đồng đang hiệu lực</li>
                    <li>Không tạo trùng hóa đơn cho cùng tháng/năm</li>
                    <li>Hóa đơn sẽ có trạng thái "Chưa thanh toán"</li>
                </ul>
            </div>
        </div>
    </div>
</div>
