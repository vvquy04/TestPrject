<?php 
$title = 'Quản lý dịch vụ'; 
$activeMenu = 'services';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-concierge-bell text-primary"></i> Quản lý dịch vụ
    </h1>
    <div>
        <button class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#filterModal">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <a href="/admin/services/create" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus"></i> Thêm dịch vụ mới
        </a>
    </div>
</div>

<!-- DataTable -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list"></i> Danh sách dịch vụ
        </h6>
        <span class="badge badge-primary badge-pill" id="totalServices">0</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Mã DV</th>
                        <th>Tên dịch vụ</th>
                        <th>Mô tả</th>
                        <th>Đơn giá (VNĐ)</th>
                        <th>Trạng thái</th>
                        <th style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $service): ?>
                            <?php
                                $statusClass = $service['trangthai'] == 'Hoạt động' ? 'success' : 'secondary';
                                $statusIcon = $service['trangthai'] == 'Hoạt động' ? 'check-circle' : 'pause-circle';
                            ?>
                            <tr class="clickable-row" data-href="/admin/services/<?= $service['madichvu'] ?>/edit">
                                <td>
                                    <i class="fas fa-tag text-muted"></i>
                                    <strong><?= htmlspecialchars($service['madichvu']) ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-concierge-bell text-primary"></i>
                                    <?= htmlspecialchars($service['tendichvu']) ?>
                                </td>
                                <td class="text-truncate" style="max-width: 200px;" 
                                    title="<?= htmlspecialchars($service['mota'] ?? '') ?>">
                                    <?= htmlspecialchars($service['mota'] ?? '-') ?>
                                </td>
                                <td class="text-right">
                                    <strong class="text-success">
                                        <?= number_format($service['giadichvu'], 0, ',', '.') ?> ₫
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $statusClass ?> badge-pill">
                                        <i class="fas fa-<?= $statusIcon ?>"></i>
                                        <?= htmlspecialchars($service['trangthai']) ?>
                                    </span>
                                </td>
                                <td onclick="event.stopPropagation();">
                                    <div class="btn-group" role="group">
                                        <a href="/admin/services/<?= $service['madichvu'] ?>/edit" 
                                           class="btn btn-sm btn-info" 
                                           title="Sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteService('<?= $service['madichvu'] ?>', '<?= htmlspecialchars($service['tendichvu']) ?>')" 
                                                class="btn btn-sm btn-danger" 
                                                title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Chưa có dịch vụ nào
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
                    <i class="fas fa-filter"></i> Lọc dịch vụ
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
                        <option value="Hoạt động">Hoạt động</option>
                        <option value="Ngừng hoạt động">Ngừng hoạt động</option>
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
    const table = $('#dataTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/vi.json'
        },
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, targets: [5] }
        ],
        drawCallback: function() {
            $('#totalServices').text(this.api().page.info().recordsDisplay);
        }
    });
    
    $('#totalServices').text(table.page.info().recordsDisplay);
    
    $('.clickable-row').click(function() {
        window.location = $(this).data('href');
    });
});

function applyFilter() {
    const status = $('#filterStatus').val();
    $('#dataTable').DataTable().column(4).search(status).draw();
    $('#filterModal').modal('hide');
}

function deleteService(id, name) {
    Swal.fire({
        title: 'Xóa dịch vụ',
        html: `Bạn có chắc chắn muốn xóa dịch vụ <strong>${name}</strong>?<br><small class="text-danger">Hành động này không thể hoàn tác!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#858796',
        confirmButtonText: '<i class="fas fa-trash"></i> Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Đang xóa...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            $.post(`/admin/services/${id}/delete`, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xóa!',
                    text: 'Dịch vụ đã được xóa thành công',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            }).fail(function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: xhr.responseJSON?.message || 'Không thể xóa dịch vụ'
                });
            });
        }
    });
}
</script>
