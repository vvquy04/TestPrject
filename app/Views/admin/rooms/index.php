<?php 
$title = 'Quản lý phòng'; 
$activeMenu = 'rooms';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Quản lý phòng</h1>
    <a href="/admin/rooms/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Thêm phòng mới
    </a>
</div>

<!-- Alert Messages -->
<?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
<?php endif; ?>

<!-- DataTable -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table"></i> Danh sách phòng
        </h6>
        <div class="card-tools">
            <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#filterModal">
                <i class="fas fa-filter"></i> Lọc
            </button>
            <button class="btn btn-sm btn-outline-success" onclick="exportToExcel()">
                <i class="fas fa-file-excel"></i> Xuất Excel
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Bulk Actions -->
        <div class="mb-3" id="bulkActions" style="display: none;">
            <button class="btn btn-sm btn-danger" onclick="bulkDelete()">
                <i class="fas fa-trash"></i> Xóa đã chọn (<span id="selectedCount">0</span>)
            </button>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="30">
                            <input type="checkbox" id="selectAll" title="Chọn tất cả">
                        </th>
                        <th>Mã phòng</th>
                        <th>Số phòng</th>
                        <th>Loại phòng</th>
                        <th>Sức chứa</th>
                        <th>Trạng thái</th>
                        <th>Giá thuê</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rooms)): ?>
                        <?php foreach ($rooms as $room): ?>
                            <?php 
                                $occupied = $room['sothanhvienhientai'];
                                $capacity = $room['succhua'];
                                $available = $capacity - $occupied;
                                $percent = $capacity > 0 ? round(($occupied / $capacity) * 100) : 0;
                                $colorClass = $percent >= 100 ? 'bg-danger' : 
                                             ($percent >= 80 ? 'bg-warning' : 'bg-success');
                            ?>
                            <tr class="clickable-row" data-href="/admin/rooms/<?= $room['maphong'] ?>/edit">
                                <td onclick="event.stopPropagation()">
                                    <?php if ($occupied == 0): ?>
                                        <input type="checkbox" class="row-checkbox" value="<?= $room['maphong'] ?>">
                                    <?php else: ?>
                                        <i class="fas fa-lock text-muted" title="Phòng đang có sinh viên"></i>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">
                                        <?= htmlspecialchars($room['maphong']) ?>
                                    </span>
                                </td>
                                <td class="font-weight-bold">
                                    <i class="fas fa-door-open text-primary"></i>
                                    <?= htmlspecialchars($room['sophong']) ?>
                                </td>
                                <td>
                                    <i class="fas fa-bed text-info"></i>
                                    <?= htmlspecialchars($room['loaiphong']) ?>
                                </td>
                                <td>
                                    <div class="progress" style="height: 25px; min-width: 120px;">
                                        <div class="progress-bar <?= $colorClass ?>" 
                                             role="progressbar" 
                                             style="width: <?= $percent ?>%"
                                             aria-valuenow="<?= $percent ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            <?= $occupied ?>/<?= $capacity ?> (<?= $percent ?>%)
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($available > 0): ?>
                                        <span class="badge badge-success badge-pill">
                                            <i class="fas fa-check-circle"></i> Còn <?= $available ?> chỗ
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger badge-pill">
                                            <i class="fas fa-times-circle"></i> Đã đầy
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right font-weight-bold text-success">
                                    <?= number_format($room['giathue'], 0, ',', '.') ?> ₫
                                </td>
                                <td onclick="event.stopPropagation()">
                                    <div class="btn-group" role="group">
                                        <a href="/admin/rooms/<?= $room['maphong'] ?>/edit" 
                                           class="btn btn-sm btn-info"
                                           data-toggle="tooltip"
                                           title="Chỉnh sửa">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <?php if ($occupied == 0): ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger"
                                                    onclick="deleteRoom('<?= $room['maphong'] ?>', '<?= htmlspecialchars($room['sophong']) ?>')"
                                                    data-toggle="tooltip"
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" 
                                                    disabled
                                                    data-toggle="tooltip"
                                                    title="Không thể xóa phòng đang có sinh viên">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Chưa có phòng nào</p>
                                <a href="/admin/rooms/create" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Thêm phòng đầu tiên
                                </a>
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
                    <i class="fas fa-filter"></i> Lọc phòng
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Loại phòng</label>
                    <select class="form-control" id="filterLoaiphong">
                        <option value="">Tất cả</option>
                        <option value="Phòng đơn">Phòng đơn</option>
                        <option value="Phòng đôi">Phòng đôi</option>
                        <option value="Phòng 4 người">Phòng 4 người</option>
                        <option value="Phòng 6 người">Phòng 6 người</option>
                        <option value="Phòng 8 người">Phòng 8 người</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select class="form-control" id="filterStatus">
                        <option value="">Tất cả</option>
                        <option value="available">Còn chỗ</option>
                        <option value="full">Đã đầy</option>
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
    // DataTable Vietnamese configuration
    var table = $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json"
        },
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tất cả"]],
        "order": [[2, "asc"]], // Sort by room number
        "columnDefs": [
            { "orderable": false, "targets": [0, 7] }, // Disable sort for checkbox and actions
            { "searchable": false, "targets": [0] }
        ],
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
        "responsive": true,
        "stateSave": true,
        "drawCallback": function() {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });
    
    // Clickable rows
    $('.clickable-row').click(function() {
        window.location = $(this).data('href');
    });
    
    // Select all checkboxes
    $('#selectAll').click(function() {
        $('.row-checkbox').prop('checked', this.checked);
        updateBulkActions();
    });
    
    // Update bulk actions on checkbox change
    $('.row-checkbox').change(function() {
        updateBulkActions();
    });
    
    function updateBulkActions() {
        var selectedCount = $('.row-checkbox:checked').length;
        $('#selectedCount').text(selectedCount);
        if (selectedCount > 0) {
            $('#bulkActions').slideDown();
        } else {
            $('#bulkActions').slideUp();
            $('#selectAll').prop('checked', false);
        }
    }
    
    // Delete room with SweetAlert2
    window.deleteRoom = function(id, roomNumber) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            html: `Bạn có chắc chắn muốn xóa phòng <strong>${roomNumber}</strong>?<br><small class="text-danger">Hành động này không thể hoàn tác!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fas fa-trash"></i> Xóa',
            cancelButtonText: '<i class="fas fa-times"></i> Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Đang xóa...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit delete request
                $.post('/admin/rooms/' + id + '/delete', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Đã xóa!',
                        text: 'Phòng ' + roomNumber + ' đã được xóa thành công.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                }).fail(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Không thể xóa phòng. Vui lòng thử lại.'
                    });
                });
            }
        });
    };
    
    // Bulk delete
    window.bulkDelete = function() {
        var selected = [];
        $('.row-checkbox:checked').each(function() {
            selected.push($(this).val());
        });
        
        if (selected.length === 0) return;
        
        Swal.fire({
            title: 'Xác nhận xóa?',
            html: `Bạn có chắc chắn muốn xóa <strong>${selected.length}</strong> phòng đã chọn?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Xóa tất cả',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Thông báo', 'Tính năng đang được phát triển', 'info');
            }
        });
    };
    
    // Export to Excel
    window.exportToExcel = function() {
        Swal.fire({
            title: 'Xuất Excel',
            text: 'Tính năng đang được phát triển',
            icon: 'info'
        });
    };
    
    // Apply filter
    window.applyFilter = function() {
        var loaiphong = $('#filterLoaiphong').val();
        var status = $('#filterStatus').val();
        
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                var roomType = data[3];
                var roomStatus = data[5];
                
                var typeMatch = !loaiphong || roomType.indexOf(loaiphong) !== -1;
                var statusMatch = !status || 
                    (status === 'available' && roomStatus.indexOf('Còn') !== -1) ||
                    (status === 'full' && roomStatus.indexOf('Đã đầy') !== -1);
                
                return typeMatch && statusMatch;
            }
        );
        
        table.draw();
        $('#filterModal').modal('hide');
    };
});
</script>

<style>
.clickable-row {
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.clickable-row:hover {
    background-color: #f8f9fc !important;
}

.table thead th {
    position: sticky;
    top: 0;
    background: #f8f9fc;
    z-index: 10;
}
</style>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select class="form-control" id="filterStatus">
                        <option value="">Tất cả</option>
                        <option value="available">Còn chỗ</option>
                        <option value="full">Đã đầy</option>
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
