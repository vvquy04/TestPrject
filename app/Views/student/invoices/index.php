<?php 
$title = 'Hóa đơn của tôi'; 
$activeMenu = 'invoices';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-file-invoice-dollar text-info"></i> Hóa đơn của tôi
    </h1>
</div>

<!-- Invoices Table -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 bg-gradient-info">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-list"></i> Danh sách hóa đơn
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Mã hóa đơn</th>
                        <th>Kỳ thanh toán</th>
                        <th>Tổng tiền (VNĐ)</th>
                        <th>Ngày tạo</th>
                        <th>Ngày thanh toán</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($invoices)): ?>
                        <?php foreach ($invoices as $invoice): ?>
                            <?php
                                $statusClass = $invoice['trangthai'] == 'Đã thanh toán' ? 'success' : 'danger';
                                $statusIcon = $invoice['trangthai'] == 'Đã thanh toán' ? 'check-circle' : 'exclamation-circle';
                            ?>
                            <tr>
                                <td>
                                    <i class="fas fa-receipt text-muted"></i>
                                    <strong><?= htmlspecialchars($invoice['mahoadon']) ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-calendar text-info"></i>
                                    Tháng <?= $invoice['thang'] ?>/<?= $invoice['nam'] ?>
                                </td>
                                <td class="text-right">
                                    <strong class="<?= $invoice['trangthai'] == 'Đã thanh toán' ? 'text-success' : 'text-danger' ?>">
                                        <?= number_format($invoice['tongtien'], 0, ',', '.') ?> ₫
                                    </strong>
                                </td>
                                <td><?= date('d/m/Y', strtotime($invoice['ngaytao'])) ?></td>
                                <td>
                                    <?php if ($invoice['ngaythanhtoan']): ?>
                                        <i class="fas fa-clock text-success"></i>
                                        <?= date('d/m/Y H:i', strtotime($invoice['ngaythanhtoan'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $statusClass ?> badge-pill">
                                        <i class="fas fa-<?= $statusIcon ?>"></i>
                                        <?= htmlspecialchars($invoice['trangthai']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Bạn chưa có hóa đơn nào
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Payment Info -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 bg-gradient-info">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-info-circle"></i> Hướng dẫn thanh toán
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-info">
                    <i class="fas fa-money-bill-wave"></i> Phương thức thanh toán
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Thanh toán trực tiếp tại văn phòng ban quản lý KTX
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Chuyển khoản ngân hàng (liên hệ ban quản lý để biết thông tin)
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success"></i>
                        Mang theo mã hóa đơn khi thanh toán
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <h5 class="text-warning">
                    <i class="fas fa-exclamation-triangle"></i> Lưu ý quan trọng
                </h5>
                <div class="alert alert-warning mb-0">
                    <p class="mb-2">
                        <i class="fas fa-clock"></i> 
                        <strong>Hạn thanh toán:</strong> Cuối tháng
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-ban"></i> 
                        Vui lòng thanh toán đúng hạn để tránh bị gián đoạn dịch vụ
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/vi.json'
        },
        pageLength: 10,
        order: [[3, 'desc']]
    });
});
</script>
