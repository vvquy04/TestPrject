<?php 
$title = 'Quản lý hợp đồng'; 
$activeMenu = 'contracts';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-file-contract text-primary"></i> Quản lý hợp đồng
    </h1>
    <div>
        <button class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#filterModal">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <button class="btn btn-success btn-sm" onclick="exportExcel()">
            <i class="fas fa-file-excel"></i> Xuất Excel
        </button>
    </div>
</div>

<!-- DataTable -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list"></i> Danh sách hợp đồng
        </h6>
        <span class="badge badge-primary badge-pill" id="totalContracts">0</span>
    </div>
    <div class="card-body">
        <!-- Bulk Actions -->
        <div id="bulkActions" class="mb-3" style="display: none;">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Đã chọn <strong id="selectedCount">0</strong> hợp đồng
                <div class="btn-group ml-3">
                    <button class="btn btn-sm btn-success" onclick="bulkApprove()">
                        <i class="fas fa-check"></i> Duyệt hàng loạt
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="bulkReject()">
                        <i class="fas fa-times"></i> Từ chối hàng loạt
                    </button>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Mã HĐ</th>
                        <th>Sinh viên</th>
                        <th>Lớp</th>
                        <th>Phòng</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Trạng thái</th>
                        <th style="width: 120px;">Thao tác</th>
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
                            <tr class="clickable-row" data-href="/admin/contracts/<?= $contract['mahopdong'] ?>">
                                <td onclick="event.stopPropagation();">
                                    <input type="checkbox" class="row-checkbox" 
                                           value="<?= $contract['mahopdong'] ?>"
                                           <?= $contract['trangthai'] != 'Chờ duyệt' ? 'disabled' : '' ?>>
                                </td>
                                <td>
                                    <i class="fas fa-file-contract text-muted"></i>
                                    <strong><?= htmlspecialchars($contract['mahopdong']) ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-user-graduate text-primary"></i>
                                    <?= htmlspecialchars($contract['hoten']) ?>
                                </td>
                                <td><?= htmlspecialchars($contract['lop'] ?? '') ?></td>
                                <td>
                                    <i class="fas fa-door-open text-info"></i>
                                    <?= htmlspecialchars($contract['sophong']) ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($contract['ngaybatdau'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $statusClass ?> badge-pill">
                                        <i class="fas fa-<?= $statusIcon ?>"></i>
                                        <?= htmlspecialchars($contract['trangthai']) ?>
                                    </span>
                                </td>
                                <td onclick="event.stopPropagation();">
                                    <div class="btn-group" role="group">
                                        <?php if ($contract['trangthai'] == 'Chờ duyệt'): ?>
                                            <button onclick="approveContract('<?= $contract['mahopdong'] ?>', '<?= htmlspecialchars($contract['hoten']) ?>')" 
                                                    class="btn btn-sm btn-success" 
                                                    title="Duyệt">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="rejectContract('<?= $contract['mahopdong'] ?>', '<?= htmlspecialchars($contract['hoten']) ?>')" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Từ chối">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php elseif ($contract['trangthai'] == 'Hiệu lực'): ?>
                                            <button onclick="terminateContract('<?= $contract['mahopdong'] ?>', '<?= htmlspecialchars($contract['hoten']) ?>')" 
                                                    class="btn btn-sm btn-warning" 
                                                    title="Chấm dứt">
                                                <i class="fas fa-stop"></i>
                                            </button>
                                        <?php endif; ?>
                                        <a href="/admin/contracts/<?= $contract['mahopdong'] ?>" 
                                           class="btn btn-sm btn-info" 
                                           title="Chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Không có hợp đồng nào
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-filter"></i> Lọc hợp đồng
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select id="filterStatus" class="form-control">
                        <option value="">Tất cả</option>
                        <option value="Chờ duyệt">Chờ duyệt</option>
                        <option value="Hiệu lực">Hiệu lực</option>
                        <option value="Hết hạn">Hết hạn</option>
                        <option value="Bị từ chối">Bị từ chối</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary" onclick="applyFilter()">Áp dụng</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // DataTable config
    const table = $('#dataTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/vi.json'
        },
        pageLength: 25,
        order: [[1, 'desc']],
        columnDefs: [
            { orderable: false, targets: [0, 8] }
        ],
        stateSave: true,
        drawCallback: function() {
            $('#totalContracts').text(this.api().page.info().recordsDisplay);
        }
    });
    
    $('#totalContracts').text(table.page.info().recordsDisplay);
    
    // Clickable rows
    $('.clickable-row').click(function() {
        window.location = $(this).data('href');
    });
    
    // Select all checkbox
    $('#selectAll').click(function() {
        $('.row-checkbox:not(:disabled)').prop('checked', this.checked);
        updateBulkActions();
    });
    
    $('.row-checkbox').change(updateBulkActions);
    
    function updateBulkActions() {
        const checked = $('.row-checkbox:checked').length;
        $('#selectedCount').text(checked);
        $('#bulkActions').toggle(checked > 0);
    }
});

function applyFilter() {
    const status = $('#filterStatus').val();
    const table = $('#dataTable').DataTable();
    
    table.column(7).search(status).draw();
    $('#filterModal').modal('hide');
}

function approveContract(id, name) {
    Swal.fire({
        title: 'Duyệt hợp đồng',
        html: `Xác nhận duyệt hợp đồng của sinh viên <strong>${name}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#858796',
        confirmButtonText: '<i class="fas fa-check"></i> Duyệt',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Đang xử lý...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            $.post(`/admin/contracts/${id}/approve`, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã duyệt!',
                    text: 'Hợp đồng đã được duyệt thành công',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            }).fail(function() {
                Swal.fire('Lỗi!', 'Không thể duyệt hợp đồng', 'error');
            });
        }
    });
}

function rejectContract(id, name) {
    Swal.fire({
        title: 'Từ chối hợp đồng',
        html: `Xác nhận từ chối hợp đồng của sinh viên <strong>${name}</strong>?`,
        icon: 'warning',
        input: 'textarea',
        inputPlaceholder: 'Lý do từ chối (tùy chọn)',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#858796',
        confirmButtonText: '<i class="fas fa-times"></i> Từ chối',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            $.post(`/admin/contracts/${id}/reject`, { reason: result.value }, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã từ chối!',
                    timer: 2000
                }).then(() => location.reload());
            });
        }
    });
}

function terminateContract(id, name) {
    Swal.fire({
        title: 'Chấm dứt hợp đồng',
        html: `Xác nhận chấm dứt hợp đồng của sinh viên <strong>${name}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f6c23e',
        confirmButtonText: '<i class="fas fa-stop"></i> Chấm dứt'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            $.post(`/admin/contracts/${id}/terminate`, function() {
                Swal.fire('Thành công!', 'Hợp đồng đã được chấm dứt', 'success')
                    .then(() => location.reload());
            });
        }
    });
}

function bulkApprove() {
    const ids = $('.row-checkbox:checked').map(function() { return this.value; }).get();
    Swal.fire({
        title: 'Duyệt hàng loạt',
        text: `Duyệt ${ids.length} hợp đồng?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        confirmButtonText: 'Duyệt tất cả'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            // TODO: Implement bulk approve API
            console.log('Bulk approve:', ids);
        }
    });
}

function bulkReject() {
    const ids = $('.row-checkbox:checked').map(function() { return this.value; }).get();
    Swal.fire({
        title: 'Từ chối hàng loạt',
        text: `Từ chối ${ids.length} hợp đồng?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        confirmButtonText: 'Từ chối tất cả'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            // TODO: Implement bulk reject API
            console.log('Bulk reject:', ids);
        }
    });
}

function exportExcel() {
    Swal.fire({
        icon: 'info',
        title: 'Đang xuất Excel...',
        text: 'Chức năng đang phát triển',
        timer: 2000
    });
}
</script>
