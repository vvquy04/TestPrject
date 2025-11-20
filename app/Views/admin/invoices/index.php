<?php 
$title = 'Quản lý hóa đơn'; 
$activeMenu = 'invoices';
$includeDataTables = true;
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animated fadeIn">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-file-invoice-dollar text-primary"></i> Quản lý hóa đơn
    </h1>
    <div>
        <button class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#filterModal">
            <i class="fas fa-filter"></i> Lọc
        </button>
        <button class="btn btn-success btn-sm mr-2" onclick="exportExcel()">
            <i class="fas fa-file-excel"></i> Xuất Excel
        </button>
        <a href="/admin/invoices/create" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus"></i> Tạo hóa đơn mới
        </a>
    </div>
</div>

<!-- DataTable -->
<div class="card shadow mb-4 animated fadeInUp">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list"></i> Danh sách hóa đơn
        </h6>
        <div>
            <span class="badge badge-success mr-2">Đã TT: <strong id="paidCount">0</strong></span>
            <span class="badge badge-danger">Chưa TT: <strong id="unpaidCount">0</strong></span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Sinh viên</th>
                        <th>Kỳ</th>
                        <th>Tổng tiền (VNĐ)</th>
                        <th>Ngày tạo</th>
                        <th>Ngày thanh toán</th>
                        <th>Trạng thái</th>
                        <th style="width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($invoices)): ?>
                        <?php foreach ($invoices as $invoice): ?>
                            <?php
                                $statusClass = $invoice['trangthaithanhtoan'] == 'Đã thanh toán' ? 'success' : 'danger';
                                $statusIcon = $invoice['trangthaithanhtoan'] == 'Đã thanh toán' ? 'check-circle' : 'exclamation-circle';
                            ?>
                            <tr>
                                <td>
                                    <i class="fas fa-receipt text-muted"></i>
                                    <strong><?= htmlspecialchars($invoice['mahoadon']) ?></strong>
                                </td>
                                <td>
                                    <i class="fas fa-user-graduate text-primary"></i>
                                    <?= htmlspecialchars($invoice['hoten']) ?>
                                </td>
                                <td>
                                    <i class="fas fa-calendar text-info"></i>
                                    Tháng <?= $invoice['thang'] ?>/<?= $invoice['nam'] ?>
                                </td>
                                <td class="text-right">
                                    <strong class="<?= $invoice['trangthaithanhtoan'] == 'Đã thanh toán' ? 'text-success' : 'text-danger' ?>">
                                        <?= number_format($invoice['tongtien'], 0, ',', '.') ?> ₫
                                    </strong>
                                </td>
                                <td><?= date('d/m/Y', strtotime($invoice['ngaytao'])) ?></td>
                                <td>
                                    <?php if ($invoice['trangthaithanhtoan'] == 'Đã thanh toán'): ?>
                                        <i class="fas fa-check-circle text-success"></i>
                                        <?= date('d/m/Y', strtotime($invoice['ngaytao'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa thanh toán</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $statusClass ?> badge-pill">
                                        <i class="fas fa-<?= $statusIcon ?>"></i>
                                        <?= htmlspecialchars($invoice['trangthaithanhtoan']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <?php if ($invoice['trangthaithanhtoan'] == 'Chưa thanh toán'): ?>
                                            <button onclick="markPaid('<?= $invoice['mahoadon'] ?>', '<?= htmlspecialchars($invoice['hoten']) ?>', <?= $invoice['tongtien'] ?>)" 
                                                    class="btn btn-sm btn-success" 
                                                    title="Xác nhận thanh toán">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="deleteInvoice('<?= $invoice['mahoadon'] ?>')" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="/admin/invoices/<?= $invoice['mahoadon'] ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Không có hóa đơn nào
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
                    <i class="fas fa-filter"></i> Lọc hóa đơn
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
                        <option value="Chưa thanh toán">Chưa thanh toán</option>
                        <option value="Đã thanh toán">Đã thanh toán</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tháng</label>
                    <select id="filterMonth" class="form-control">
                        <option value="">Tất cả</option>
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>"><?= $m ?></option>
                        <?php endfor; ?>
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
        order: [[4, 'desc']], // Sort by date created
        columnDefs: [
            { orderable: false, targets: [7] }
        ],
        drawCallback: function() {
            updateStats();
        }
    });
    
    updateStats();
    
    function updateStats() {
        const data = table.rows({ search: 'applied' }).data();
        let paid = 0, unpaid = 0;
        
        data.each(function(row) {
            if ($(row[6]).text().includes('Đã thanh toán')) {
                paid++;
            } else {
                unpaid++;
            }
        });
        
        $('#paidCount').text(paid);
        $('#unpaidCount').text(unpaid);
    }
});

function applyFilter() {
    const status = $('#filterStatus').val();
    const month = $('#filterMonth').val();
    const table = $('#dataTable').DataTable();
    
    table.column(6).search(status);
    
    if (month) {
        table.column(2).search(month + '/');
    } else {
        table.column(2).search('');
    }
    
    table.draw();
    $('#filterModal').modal('hide');
}

function markPaid(id, name, amount) {
    Swal.fire({
        title: 'Xác nhận thanh toán',
        html: `
            <div class="text-left">
                <p><strong>Sinh viên:</strong> ${name}</p>
                <p><strong>Số tiền:</strong> <span class="text-success">${new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'}).format(amount)}</span></p>
                <hr>
                <p class="text-muted small">Xác nhận hóa đơn này đã được thanh toán?</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#858796',
        confirmButtonText: '<i class="fas fa-check"></i> Xác nhận',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Đang xử lý...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            $.post(`/admin/invoices/${id}/mark-paid`, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xác nhận!',
                    text: 'Hóa đơn đã được đánh dấu thanh toán',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            }).fail(function() {
                Swal.fire('Lỗi!', 'Không thể xác nhận thanh toán', 'error');
            });
        }
    });
}

function deleteInvoice(id) {
    Swal.fire({
        title: 'Xóa hóa đơn',
        text: 'Bạn có chắc chắn muốn xóa hóa đơn này?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#858796',
        confirmButtonText: '<i class="fas fa-trash"></i> Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.showLoading();
            $.post(`/admin/invoices/${id}/delete`, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã xóa!',
                    timer: 2000
                }).then(() => location.reload());
            }).fail(function() {
                Swal.fire('Lỗi!', 'Không thể xóa hóa đơn', 'error');
            });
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
