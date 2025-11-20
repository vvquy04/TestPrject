<?php 
$title = 'Trang chủ sinh viên'; 
$activeMenu = 'dashboard';
?>

<style>
.ktx-title {
    font-size: 30px;
    font-weight: bold;
    color: #4e73df;
    text-transform: uppercase;
    letter-spacing: 1px;
}
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-home text-info"></i> Xin chào, <?= htmlspecialchars($student['hoten'] ?? 'Sinh viên') ?>!
    </h1>
    <div class="text-muted">
        <i class="fas fa-calendar-alt"></i> <?= date('d/m/Y') ?>
    </div>
</div>

<!-- Info Cards -->
<div class="row">
    <!-- Student Info Card -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4 animated fadeInUp hover-card">
            <div class="card-header py-3 bg-gradient-info">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-user-graduate"></i> Thông tin cá nhân
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="40%">
                            <i class="fas fa-id-card text-info"></i> Mã sinh viên:
                        </th>
                        <td><strong><?= htmlspecialchars($student['masinhvien']) ?></strong></td>
                    </tr>
                    <tr>
                        <th>
                            <i class="fas fa-user text-info"></i> Họ tên:
                        </th>
                        <td><strong><?= htmlspecialchars($student['hoten']) ?></strong></td>
                    </tr>
                    <tr>
                        <th>
                            <i class="fas fa-users text-info"></i> Lớp:
                        </th>
                        <td><?= htmlspecialchars($student['lop'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>
                            <i class="fas fa-university text-info"></i> Khoa:
                        </th>
                        <td><?= htmlspecialchars($student['khoa'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>
                            <i class="fas fa-phone text-info"></i> Số điện thoại:
                        </th>
                        <td><?= htmlspecialchars($student['sdt'] ?? '-') ?></td>
                    </tr>
                </table>
                <div class="text-center mt-3">
                    <a href="/student/profile" class="btn btn-info">
                        <i class="fas fa-edit"></i> Cập nhật thông tin
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contract Info Card -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Hợp đồng hiện tại</h6>
            </div>
            <div class="card-body">
                <?php if ($contract): ?>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Phòng:</th>
                            <td><?= htmlspecialchars($contract['sophong']) ?></td>
                        </tr>
                        <tr>
                            <th>Loại phòng:</th>
                            <td><?= htmlspecialchars($contract['loaiphong']) ?></td>
                        </tr>
                        <tr>
                            <th>Giá thuê:</th>
                            <td><?= number_format($contract['giathue'], 0, ',', '.') ?> VNĐ/tháng</td>
                        </tr>
                        <tr>
                            <th>Ngày hết hạn:</th>
                            <td><?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?></td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                <span class="badge badge-success">
                                    <?= htmlspecialchars($contract['trangthai']) ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Bạn chưa có hợp đồng nào đang hiệu lực
                    </div>
                    <a href="/student/contracts/register" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Đăng ký nội trú
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Invoices Warning -->
<?php if (!empty($unpaidInvoices)): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-danger">Hóa đơn chưa thanh toán</h6>
                <a href="/student/invoices" class="btn btn-sm btn-danger">Xem chi tiết</a>
            </div>
            <div class="card-body">
                <div class="alert alert-danger mb-0">
                    <i class="fas fa-exclamation-triangle"></i>
                    Bạn có <strong><?= count($unpaidInvoices) ?></strong> hóa đơn chưa thanh toán.
                    Vui lòng thanh toán để tránh ảnh hưởng đến việc ở nội trú.
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Recent Invoices -->
<?php if (!empty($recentInvoices)): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-info">Hóa đơn gần đây</h6>
                <a href="/student/invoices" class="btn btn-sm btn-info">Xem tất cả</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Mã hóa đơn</th>
                                <th>Kỳ</th>
                                <th>Tổng tiền</th>
                                <th>Ngày tạo</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentInvoices as $invoice): ?>
                                <?php
                                    $statusClass = $invoice['trangthai'] == 'Đã thanh toán' ? 'success' : 'danger';
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($invoice['mahoadon']) ?></td>
                                    <td><?= $invoice['thang'] ?>/<?= $invoice['nam'] ?></td>
                                    <td><?= number_format($invoice['tongtien'], 0, ',', '.') ?> VNĐ</td>
                                    <td><?= date('d/m/Y', strtotime($invoice['ngaytao'])) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $statusClass ?>">
                                            <?= htmlspecialchars($invoice['trangthai']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
