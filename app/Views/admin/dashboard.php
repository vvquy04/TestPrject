<?php 
$title = 'Dashboard'; 
$activeMenu = 'dashboard';
?>

<style>
/* Dashboard Enhancements */
.ktx-title {
    font-size: 30px;
    font-weight: bold;
    color: #4e73df;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Hover Card Effects */
.hover-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
}

/* Icon Animations */
.icon-bounce {
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.icon-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Counter Animation */
.counter {
    animation: fadeInUp 1s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Progress Bar in Cards */
.card-progress {
    height: 4px;
    margin-top: 1rem;
    background: #e3e6f0;
    border-radius: 2px;
    overflow: hidden;
}

.card-progress-bar {
    height: 100%;
    transition: width 1s ease-out;
}

/* Fade In Animation */
.animate-fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Chart Container */
.chart-container {
    position: relative;
    height: 300px;
    padding: 15px;
}
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 animate-fade-in">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-tachometer-alt text-primary"></i> Dashboard
    </h1>
    <div class="text-muted">
        <i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i') ?>
    </div>
</div>

<!-- Statistics Row -->
<div class="row">
    <!-- Total Rooms Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow hover-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 animate-fade-in">
                            Tổng số phòng
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['total_rooms'] ?? 0 ?>">
                            0
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-door-open fa-3x text-gray-300 icon-bounce"></i>
                    </div>
                </div>
                <div class="card-progress">
                    <div class="card-progress-bar bg-primary" style="width: 0%" data-width="100%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Rooms Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow hover-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1 animate-fade-in">
                            Phòng còn chỗ
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['available_rooms'] ?? 0 ?>">
                            0
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed fa-3x text-gray-300 icon-pulse"></i>
                    </div>
                </div>
                <?php 
                $availablePercent = $stats['total_rooms'] > 0 
                    ? round(($stats['available_rooms'] / $stats['total_rooms']) * 100) 
                    : 0;
                ?>
                <div class="card-progress">
                    <div class="card-progress-bar bg-success" style="width: 0%" data-width="<?= $availablePercent ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Students Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow hover-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1 animate-fade-in">
                            Sinh viên nội trú
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['active_students'] ?? 0 ?>">
                            0
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-3x text-gray-300 icon-bounce"></i>
                    </div>
                </div>
                <div class="card-progress">
                    <div class="card-progress-bar bg-info" style="width: 0%" data-width="85%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Contracts Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow hover-card h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1 animate-fade-in">
                            Hợp đồng chờ duyệt
                        </div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['pending_contracts'] ?? 0 ?>">
                            0
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-contract fa-3x text-gray-300 icon-pulse"></i>
                    </div>
                </div>
                <div class="card-progress">
                    <div class="card-progress-bar bg-warning" style="width: 0%" data-width="<?= min(100, ($stats['pending_contracts'] ?? 0) * 10) ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue & Charts Row -->
<div class="row">
    <!-- Revenue Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line"></i> Doanh thu 6 tháng gần đây
                </h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow">
                        <a class="dropdown-item" href="/admin/reports/revenue">Xem chi tiết</a>
                        <a class="dropdown-item" href="#" onclick="exportChart()">Xuất báo cáo</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Cards & Room Status -->
    <div class="col-xl-4 col-lg-5">
        <!-- Monthly Revenue -->
        <div class="card shadow mb-4 border-left-success">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Doanh thu tháng này
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['monthly_revenue'] ?? 0 ?>" data-format="currency">
                            0 ₫
                        </div>
                        <div class="mt-2">
                            <span class="text-success mr-2">
                                <i class="fas fa-arrow-up"></i> 12%
                            </span>
                            <span class="text-muted">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Tổng doanh thu
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 counter" data-count="<?= $stats['total_revenue'] ?? 0 ?>" data-format="currency">
                            0 ₫
                        </div>
                        <div class="mt-2">
                            <span class="text-muted">
                                <i class="fas fa-calendar-alt"></i> Từ đầu năm
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Room Status Donut Chart -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie"></i> Tình trạng phòng
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="height: 200px;">
                    <canvas id="roomStatusChart"></canvas>
                </div>
                <div class="mt-3 text-center small">
                    <span class="mr-3">
                        <i class="fas fa-circle text-success"></i> Còn chỗ
                    </span>
                    <span class="mr-3">
                        <i class="fas fa-circle text-warning"></i> Một phần
                    </span>
                    <span>
                        <i class="fas fa-circle text-danger"></i> Đầy
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Expiring Contracts -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clock text-warning"></i> Hợp đồng sắp hết hạn (30 ngày)
                </h6>
                <span class="badge badge-warning badge-pill">
                    <?= count($expiringContracts ?? []) ?>
                </span>
            </div>
            <div class="card-body">
                <?php if (!empty($expiringContracts)): ?>
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Phòng</th>
                                    <th>Ngày hết hạn</th>
                                    <th>Còn lại</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expiringContracts as $contract): ?>
                                    <?php
                                        $daysLeft = ceil((strtotime($contract['ngayketthuc']) - time()) / 86400);
                                        $urgencyClass = $daysLeft <= 7 ? 'danger' : ($daysLeft <= 15 ? 'warning' : 'info');
                                    ?>
                                    <tr class="clickable-row" onclick="window.location='/admin/contracts/<?= $contract['mahopdong'] ?>'">
                                        <td>
                                            <i class="fas fa-user-circle text-muted"></i>
                                            <?= htmlspecialchars($contract['hoten']) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                <?= htmlspecialchars($contract['sophong']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($contract['ngayketthuc'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $urgencyClass ?> countdown-badge" data-days="<?= $daysLeft ?>">
                                                <i class="fas fa-hourglass-half"></i> <?= $daysLeft ?> ngày
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p class="text-muted mb-0">Không có hợp đồng nào sắp hết hạn</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Contracts -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-file-signature"></i> Hợp đồng mới nhất
                </h6>
                <a href="/admin/contracts" class="btn btn-sm btn-primary">
                    <i class="fas fa-arrow-right"></i> Xem tất cả
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentContracts)): ?>
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Phòng</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày tạo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentContracts as $contract): ?>
                                    <?php
                                        $statusIcons = [
                                            'Hiệu lực' => 'check-circle',
                                            'Chờ duyệt' => 'clock',
                                            'Bị từ chối' => 'times-circle',
                                            'Hết hạn' => 'ban'
                                        ];
                                        $statusClass = [
                                            'Hiệu lực' => 'success',
                                            'Chờ duyệt' => 'warning',
                                            'Bị từ chối' => 'danger',
                                            'Hết hạn' => 'secondary'
                                        ][$contract['trangthai']] ?? 'info';
                                        $icon = $statusIcons[$contract['trangthai']] ?? 'info-circle';
                                    ?>
                                    <tr class="clickable-row" onclick="window.location='/admin/contracts/<?= $contract['mahopdong'] ?>'">
                                        <td>
                                            <i class="fas fa-user-circle text-muted"></i>
                                            <?= htmlspecialchars($contract['hoten']) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                <?= htmlspecialchars($contract['sophong']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $statusClass ?>">
                                                <i class="fas fa-<?= $icon ?>"></i>
                                                <?= htmlspecialchars($contract['trangthai']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y', strtotime($contract['ngaybatdau'])) ?>
                                            </small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Chưa có hợp đồng nào</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Invoices -->
<?php if (!empty($unpaidInvoices)): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-danger text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-exclamation-triangle"></i> Hóa đơn chưa thanh toán
                </h6>
                <a href="/admin/invoices?status=unpaid" class="btn btn-sm btn-light">
                    <i class="fas fa-eye"></i> Xem chi tiết
                </a>
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-0">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <i class="fas fa-exclamation-circle fa-3x"></i>
                        </div>
                        <div class="col">
                            <h5 class="alert-heading mb-1">Cần xử lý!</h5>
                            <p class="mb-0">
                                Hiện có <strong class="text-danger"><?= count($unpaidInvoices) ?> hóa đơn</strong> 
                                chưa được thanh toán. Vui lòng kiểm tra và nhắc nhở sinh viên.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    // Animate counters
    document.querySelectorAll('.counter').forEach(counter => {
        const target = parseInt(counter.dataset.count);
        const isCurrency = counter.dataset.format === 'currency';
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            if (isCurrency) {
                counter.textContent = new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(Math.floor(current));
            } else {
                counter.textContent = Math.floor(current);
            }
        }, 20);
    });
    
    // Animate progress bars
    setTimeout(() => {
        document.querySelectorAll('.card-progress-bar').forEach(bar => {
            bar.style.width = bar.dataset.width;
        });
    }, 300);
    
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11'],
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: [12000000, 15000000, 18000000, 14000000, 20000000, <?= $stats['monthly_revenue'] ?? 0 ?>],
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN', {
                                    style: 'currency',
                                    currency: 'VND'
                                }).format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return (value / 1000000) + 'M';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Room Status Donut Chart
    const roomStatusCtx = document.getElementById('roomStatusChart');
    if (roomStatusCtx) {
        const totalRooms = <?= $stats['total_rooms'] ?? 0 ?>;
        const availableRooms = <?= $stats['available_rooms'] ?? 0 ?>;
        const fullRooms = totalRooms - availableRooms;
        const partialRooms = Math.floor(totalRooms * 0.3); // Mock data
        const emptyRooms = availableRooms - partialRooms;
        
        new Chart(roomStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Còn chỗ', 'Một phần', 'Đầy'],
                datasets: [{
                    data: [emptyRooms, partialRooms, fullRooms],
                    backgroundColor: [
                        'rgba(28, 200, 138, 0.8)',
                        'rgba(246, 194, 62, 0.8)',
                        'rgba(231, 74, 59, 0.8)'
                    ],
                    borderColor: [
                        'rgba(28, 200, 138, 1)',
                        'rgba(246, 194, 62, 1)',
                        'rgba(231, 74, 59, 1)'
                    ],
                    borderWidth: 2,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' phòng (' + percentage + '%)';
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }
    
    // Clickable rows style
    const style = document.createElement('style');
    style.textContent = `
        .clickable-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .clickable-row:hover {
            background-color: #f8f9fc;
        }
        .countdown-badge {
            animation: pulse 2s infinite;
        }
    `;
    document.head.appendChild(style);
});

// Export chart function
function exportChart() {
    alert('Tính năng xuất báo cáo đang được phát triển');
}
</script>

<style>
/* Additional table styles */
.table-hover tbody tr:hover {
    background-color: #f8f9fc;
}

.thead-light th {
    position: sticky;
    top: 0;
    background-color: #f8f9fc !important;
    z-index: 10;
}
</style>
