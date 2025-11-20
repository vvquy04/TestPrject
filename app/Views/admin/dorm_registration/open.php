<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-plus"></i> Mở đợt đăng ký nội trú mới
        </h1>
        <a href="/admin/dorm-registration" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
        </a>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle"></i> Thông tin đợt đăng ký
                    </h6>
                </div>
                <div class="card-body">
                    <form action="/admin/dorm-registration/store" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <div class="form-group">
                            <label for="tendot">
                                Tên đợt đăng ký <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="tendot" 
                                   name="tendot" 
                                   placeholder="Ví dụ: Đợt đăng ký học kỳ 1 năm 2025-2026"
                                   required>
                            <small class="form-text text-muted">
                                Tên mô tả cho đợt đăng ký
                            </small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ngaybatdau">
                                        Ngày bắt đầu đăng ký <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="ngaybatdau" 
                                           name="ngaybatdau" 
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ngayketthuc">
                                        Ngày kết thúc đăng ký <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="ngayketthuc" 
                                           name="ngayketthuc" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ngaynhanphong">
                                        Ngày bắt đầu nhận phòng <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="ngaynhanphong" 
                                           name="ngaynhanphong" 
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ngaytraphong">
                                        Ngày dự kiến trả phòng <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="ngaytraphong" 
                                           name="ngaytraphong" 
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="mota">Mô tả</label>
                            <textarea class="form-control" 
                                      id="mota" 
                                      name="mota" 
                                      rows="4" 
                                      placeholder="Nhập mô tả chi tiết về đợt đăng ký..."></textarea>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="trangthai" 
                                       name="trangthai" 
                                       value="1" 
                                       checked>
                                <label class="custom-control-label" for="trangthai">
                                    Mở đăng ký ngay
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Sinh viên có thể đăng ký ngay sau khi tạo đợt
                            </small>
                        </div>

                        <hr>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Tạo đợt đăng ký
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Đặt lại
                            </button>
                            <a href="/admin/dorm-registration" class="btn btn-light">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-lightbulb"></i> Hướng dẫn
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold">Lưu ý khi tạo đợt đăng ký:</h6>
                    <ul class="mb-3">
                        <li>Chọn thời gian đăng ký phù hợp</li>
                        <li>Đảm bảo có đủ phòng trống</li>
                        <li>Thông báo rõ ràng cho sinh viên</li>
                        <li>Kiểm tra lại thông tin trước khi lưu</li>
                    </ul>

                    <h6 class="font-weight-bold">Quy trình:</h6>
                    <ol>
                        <li>Tạo đợt đăng ký mới</li>
                        <li>Sinh viên nộp đơn đăng ký</li>
                        <li>Admin duyệt và phân phòng</li>
                        <li>Tạo hợp đồng và hóa đơn</li>
                    </ol>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-bar"></i> Thống kê hiện tại
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Tổng số phòng</small>
                        <h4 class="mb-0">--</h4>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Phòng còn trống</small>
                        <h4 class="mb-0 text-success">--</h4>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Phòng đã đầy</small>
                        <h4 class="mb-0 text-danger">--</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('ngaybatdau').min = today;
    document.getElementById('ngayketthuc').min = today;
    document.getElementById('ngaynhanphong').min = today;
    document.getElementById('ngaytraphong').min = today;

    // Validate dates
    document.getElementById('ngayketthuc').addEventListener('change', function() {
        const start = document.getElementById('ngaybatdau').value;
        const end = this.value;
        
        if (start && end && new Date(end) <= new Date(start)) {
            alert('Ngày kết thúc phải sau ngày bắt đầu!');
            this.value = '';
        }
    });

    document.getElementById('ngaytraphong').addEventListener('change', function() {
        const receive = document.getElementById('ngaynhanphong').value;
        const return_date = this.value;
        
        if (receive && return_date && new Date(return_date) <= new Date(receive)) {
            alert('Ngày trả phòng phải sau ngày nhận phòng!');
            this.value = '';
        }
    });
});
</script>
