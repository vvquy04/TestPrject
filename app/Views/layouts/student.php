<?php
use App\Helpers\Session;
$user = Session::get('user');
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
    <link href="/assets/css/dashboard-enhancements.css" rel="stylesheet">
    <link href="/assets/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-info sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/student/dashboard">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fa fa-user-graduate" aria-hidden="true"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Sinh viên</div>
            </a>
            
            <hr class="sidebar-divider my-0">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'dashboard' ? 'active' : '' ?>">
                <a class="nav-link" href="/student/dashboard">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Trang chủ</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'profile' ? 'active' : '' ?>">
                <a class="nav-link" href="/student/profile">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <span>Thông tin cá nhân</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'contracts' ? 'active' : '' ?>">
                <a class="nav-link" href="/student/contracts">
                    <i class="fa fa-file-contract" aria-hidden="true"></i>
                    <span>Hợp đồng của tôi</span>
                </a>
            </li>
            
            <hr class="sidebar-divider">
            
            <li class="nav-item <?= isset($activeMenu) && $activeMenu == 'invoices' ? 'active' : '' ?>">
                <a class="nav-link" href="/student/invoices">
                    <i class="fa fa-receipt" aria-hidden="true"></i>
                    <span>Hóa đơn của tôi</span>
                </a>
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
                                <img class="img-profile rounded-circle" src="/assets/images/userstudent.png">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" 
                                 aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="/student/profile">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Thông tin cá nhân
                                </a>
                                <div class="dropdown-divider"></div>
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
    <?php endif; ?>
    
    <script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Flash messages with SweetAlert2
        <?php 
        $successMsg = Session::getFlash('success');
        if ($successMsg): 
        ?>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '<?= $successMsg ?>',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        <?php endif; ?>
        
        <?php 
        $errorMsg = Session::getFlash('error');
        if ($errorMsg): 
        ?>
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: '<?= $errorMsg ?>'
            });
        <?php endif; ?>
        
        <?php 
        $warningMsg = Session::getFlash('warning');
        if ($warningMsg): 
        ?>
            Swal.fire({
                icon: 'warning',
                title: 'Cảnh báo!',
                text: '<?= $warningMsg ?>'
            });
        <?php endif; ?>
        
        <?php 
        $infoMsg = Session::getFlash('info');
        if ($infoMsg): 
        ?>
            Swal.fire({
                icon: 'info',
                title: 'Thông báo',
                text: '<?= $infoMsg ?>'
            });
        <?php endif; ?>
        
        // Loading overlay
        const loadingHtml = `
            <div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                 background:rgba(0,0,0,0.7); z-index:9999; justify-content:center; align-items:center;">
                <div class="spinner-border text-light" style="width:3rem; height:3rem;" role="status">
                    <span class="sr-only">Đang tải...</span>
                </div>
            </div>
        `;
        $('body').append(loadingHtml);
        
        // Show loading on form submit
        $('form:not(.no-loading)').on('submit', function() {
            $('#loadingOverlay').fadeIn(200);
        });
        
        // Show loading on AJAX
        $(document).ajaxStart(function() {
            $('#loadingOverlay').fadeIn(200);
        }).ajaxStop(function() {
            $('#loadingOverlay').fadeOut(200);
        });
    });
    </script>
</body>
</html>
