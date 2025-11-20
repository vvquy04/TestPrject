<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa fa-home" aria-hidden="true"></i> Quản lý đăng ký nội trú
        </h1>
        <a href="/admin/dorm-registration/open" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Mở đợt đăng ký mới
        </a>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Đơn đăng ký chờ duyệt
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($pendingContracts) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Phòng còn trống
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($availableRooms) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-door-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Contracts Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Danh sách đơn đăng ký chờ duyệt
            </h6>
        </div>
        <div class="card-body">
            <?php if (empty($pendingContracts)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Không có đơn đăng ký nào đang chờ duyệt</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                            <tr>
                                <th>Mã hợp đồng</th>
                                <th>Sinh viên</th>
                                <th>Mã SV</th>
                                <th>Phòng</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingContracts as $contract): ?>
                                <tr>
                                    <td><?= htmlspecialchars($contract['mahopdong']) ?></td>
                                    <td><?= htmlspecialchars($contract['hoten'] ?? 'N/A') ?></td>
                                    <td><?= htmlspecialchars($contract['masinhvien']) ?></td>
                                    <td><?= htmlspecialchars($contract['sophong'] ?? 'Chưa phân phòng') ?></td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($contract['ngaybatdau'])) ?> 
                                        - 
                                        <?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-warning">
                                            <?= htmlspecialchars($contract['trangthai']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="/admin/contracts/<?= $contract['mahopdong'] ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Xem chi tiết">
                                            <i class="fas fa-eye"></i> Xem
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
