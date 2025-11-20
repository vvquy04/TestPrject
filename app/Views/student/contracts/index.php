<?php 
$title = 'Hợp đồng của tôi'; 
$activeMenu = 'contracts';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-file-contract text-info"></i> Hợp đồng của tôi
    </h1>
    <a href="/student/contracts/register" class="btn btn-info btn-sm shadow-sm">
        <i class="fas fa-plus"></i> Đăng ký nội trú
    </a>
</div>

<!-- Contracts Table -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 bg-gradient-info">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-list"></i> Danh sách hợp đồng
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Mã hợp đồng</th>
                        <th>Phòng</th>
                        <th>Loại phòng</th>
                        <th>Giá thuê (VNĐ)</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($contracts)): ?>
                        <?php foreach ($contracts as $contract): ?>
                            <?php
                                $statusClass = [
                                    'Hiệu lực' => 'success',
                                    'Chờ duyệt' => 'warning',
                                    'Bị từ chối' => 'danger',
                                    'Hết hạn' => 'secondary'
                                ][$contract['trangthai']] ?? 'info';
                                $statusIcon = [
                                    'Hiệu lực' => 'check-circle',
                                    'Chờ duyệt' => 'clock',
                                    'Bị từ chối' => 'times-circle',
                                    'Hết hạn' => 'calendar-times'
                                ][$contract['trangthai']] ?? 'info-circle';
                            ?>
                            <tr>
                                <td>
                                    <i class="fas fa-file-contract text-muted"></i>
                                    <strong><?= htmlspecialchars($contract['mahopdong']) ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-door-open text-info"></i>
                                    <?= htmlspecialchars($contract['sophong']) ?>
                                </td>
                                <td><?= htmlspecialchars($contract['loaiphong']) ?></td>
                                <td class="text-right">
                                    <strong class="text-success">
                                        <?= number_format($contract['giathue'], 0, ',', '.') ?> ₫
                                    </strong>
                                </td>
                                <td><?= date('d/m/Y', strtotime($contract['ngaybatdau'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $statusClass ?> badge-pill">
                                        <i class="fas fa-<?= $statusIcon ?>"></i>
                                        <?= htmlspecialchars($contract['trangthai']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Bạn chưa có hợp đồng nào. 
                                <a href="/student/contracts/register" class="btn btn-info btn-sm mt-2">
                                    <i class="fas fa-plus"></i> Đăng ký ngay
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
        order: [[4, 'desc']]
    });
});
</script>
