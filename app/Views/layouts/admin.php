<?php
use App\Helpers\Session;
$user = Session::get('user');
$userRole = Session::get('role');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'Quản lý KTX' ?></title>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Custom styles -->
    <link href="/assets/css/dashboard_admin.css" rel="stylesheet">
    <link href="/assets/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="/assets/css/dashboard-enhancements.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin/dashboard">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Quản lý</div>
            </a>
            
            <hr class="sidebar-divider my-0">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Trang chủ</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'dorm_registration' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/dorm-registration">
                    <i class="fa fa-home" aria-hidden="true"></i>
                    <span>Đăng ký nội trú</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'rooms' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/rooms">
                    <i class="fa fa-bed" aria-hidden="true"></i>
                    <span>Phòng</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'invoices' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/invoices">
                    <i class="fa fa-file" aria-hidden="true"></i>
                    <span>Phí ký túc xá</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'contracts' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/contracts">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Hồ sơ nội trú</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'services' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/services">
                    <i class="fa fa-cogs" aria-hidden="true"></i>
                    <span>Dịch vụ</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'notifications' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/notifications">
                    <i class="fas fa-fw fa-bell"></i>
                    <span>Đăng thông báo</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'students' ? 'active' : '' ?>">
                <a class="nav-link" href="/admin/students">
                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                    <span>Xem thông tin sinh viên</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'reports' ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Báo cáo</span>
                </a>
                <div id="collapseReports" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Xem báo cáo:</h6>
                        <a class="collapse-item" href="/admin/reports/revenue">Doanh thu từ hóa đơn</a>
                        <a class="collapse-item" href="/admin/reports/students">Số lượng sinh viên nội trú</a>
                        <a class="collapse-item" href="/admin/reports/rooms">Tình trạng phòng</a>
                    </div>
                </div>
            </li>
            
            <hr class="sidebar-divider d-none d-md-block">
            
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <div class="ktx-title mx-auto">Quản lý ký túc xá Đại học Thủy lợi</div>

                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlspecialchars($user) ?></span>
                                <img class="img-profile rounded-circle" src="/assets/images/userfemale.jpg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" 
                                 aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="/logout" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Đăng xuất
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End Topbar -->

                <!-- Main Content -->
                <div class="container-fluid">
                    <?php echo $content; ?>
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Quản lý KTX <?= date('Y') ?></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scroll to Top -->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận đăng xuất?</h5>
                    <button class="close" type="button" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">Bạn có chắc chắn muốn đăng xuất?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
                    <a class="btn btn-primary" href="/logout">Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/jquery.easing.min.js"></script>
    <script src="/assets/js/dashboard_admin.js"></script>
    <script src="/assets/js/form-enhancements.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <?php if (isset($includeDataTables) && $includeDataTables): ?>
    <script src="/assets/js/jquery.dataTables.min.js"></script>
    <script src="/assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="/assets/js/datatables-demo.js"></script>
    <?php endif; ?>
    
    <!-- Flash Messages with SweetAlert2 -->
    <script>
    <?php 
    if ($success = Session::getFlash('success')): 
    ?>
        Swal.fire({
            icon: 'success',
            title: 'Thành công!',
            text: '<?= addslashes($success) ?>',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    <?php endif; ?>
    
    <?php if ($error = Session::getFlash('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Lỗi!',
            text: '<?= addslashes($error) ?>',
            confirmButtonText: 'Đóng',
            confirmButtonColor: '#e74a3b'
        });
    <?php endif; ?>
    
    <?php if ($warning = Session::getFlash('warning')): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Cảnh báo!',
            text: '<?= addslashes($warning) ?>',
            confirmButtonText: 'Đã hiểu',
            confirmButtonColor: '#f6c23e'
        });
    <?php endif; ?>
    
    <?php if ($info = Session::getFlash('info')): ?>
        Swal.fire({
            icon: 'info',
            title: 'Thông báo',
            text: '<?= addslashes($info) ?>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#36b9cc'
        });
    <?php endif; ?>
    </script>
    
    <!-- Loading Overlay -->
    <div id="loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; padding: 40px; border-radius: 10px; text-align: center;">
            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                <span class="sr-only">Đang tải...</span>
            </div>
            <p class="mt-3 mb-0 font-weight-bold">Đang xử lý...</p>
        </div>
    </div>
    
    <script>
    // Show loading on form submit
    $(document).ready(function() {
        $('form').not('.no-loading').submit(function() {
            $('#loading-overlay').css('display', 'flex').hide().fadeIn(200);
        });
        
        // Show loading on AJAX
        $(document).ajaxStart(function() {
            $('#loading-overlay').css('display', 'flex').hide().fadeIn(200);
        }).ajaxStop(function() {
            $('#loading-overlay').fadeOut(200);
        });
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
    
    <?php if (isset($customScripts)): ?>
        <?= $customScripts ?>
    <?php endif; ?>
</body>
</html>
