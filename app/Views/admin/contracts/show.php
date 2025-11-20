<?php 
$title = 'Chi tiết hợp đồng'; 
$activeMenu = 'contracts';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chi tiết hợp đồng</h1>
    <a href="/admin/contracts" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Contract Details -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin hợp đồng: <?= htmlspecialchars($contract['mahopdong']) ?></h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Mã hợp đồng</th>
                        <td><?= htmlspecialchars($contract['mahopdong']) ?></td>
                    </tr>
                    <tr>
                        <th>Sinh viên</th>
                        <td><?= htmlspecialchars($contract['hoten']) ?></td>
                    </tr>
                    <tr>
                        <th>Mã sinh viên</th>
                        <td><?= htmlspecialchars($contract['masinhvien']) ?></td>
                    </tr>
                    <tr>
                        <th>Lớp</th>
                        <td><?= htmlspecialchars($contract['lop'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Khoa</th>
                        <td><?= htmlspecialchars($contract['khoa'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td><?= htmlspecialchars($contract['sdt'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($contract['email'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <th>Phòng</th>
                        <td><?= htmlspecialchars($contract['sophong']) ?> - <?= htmlspecialchars($contract['loaiphong']) ?></td>
                    </tr>
                    <tr>
                        <th>Giá thuê</th>
                        <td><?= number_format($contract['giathue'], 0, ',', '.') ?> VNĐ/tháng</td>
                    </tr>
                    <tr>
                        <th>Ngày bắt đầu</th>
                        <td><?= date('d/m/Y', strtotime($contract['ngaybatdau'])) ?></td>
                    </tr>
                    <tr>
                        <th>Ngày kết thúc</th>
                        <td><?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?></td>
                    </tr>
                    <tr>
                        <th>Trạng thái</th>
                        <td>
                            <?php
                                $statusClass = [
                                    'Hiệu lực' => 'success',
                                    'Chờ duyệt' => 'warning',
                                    'Bị từ chối' => 'danger',
                                    'Hết hạn' => 'secondary'
                                ][$contract['trangthai']] ?? 'info';
                            ?>
                            <span class="badge badge-<?= $statusClass ?> badge-lg">
                                <?= htmlspecialchars($contract['trangthai']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php if (!empty($contract['ghichu'])): ?>
                    <tr>
                        <th>Ghi chú</th>
                        <td><?= htmlspecialchars($contract['ghichu']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thao tác</h6>
            </div>
            <div class="card-body">
                <?php if ($contract['trangthai'] == 'Chờ duyệt'): ?>
                    <form method="POST" action="/admin/contracts/<?= $contract['mahopdong'] ?>/approve" 
                          onsubmit="return confirm('Xác nhận duyệt hợp đồng này?');">
                        <button type="submit" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-check"></i> Duyệt hợp đồng
                        </button>
                    </form>
                    
                    <form method="POST" action="/admin/contracts/<?= $contract['mahopdong'] ?>/reject" 
                          onsubmit="return confirm('Xác nhận từ chối hợp đồng này?');">
                        <div class="form-group">
                            <label>Lý do từ chối:</label>
                            <textarea name="lydotuchoi" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-times"></i> Từ chối hợp đồng
                        </button>
                    </form>
                <?php elseif ($contract['trangthai'] == 'Hiệu lực'): ?>
                    <form method="POST" action="/admin/contracts/<?= $contract['mahopdong'] ?>/terminate" 
                          onsubmit="return confirm('Xác nhận chấm dứt hợp đồng này?');">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-stop"></i> Chấm dứt hợp đồng
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
