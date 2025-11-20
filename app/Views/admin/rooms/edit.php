<?php 
$title = 'Sửa thông tin phòng'; 
$activeMenu = 'rooms';
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Sửa thông tin phòng</h1>
    <a href="/admin/rooms" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
</div>

<!-- Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin phòng: <?= htmlspecialchars($room['sophong']) ?></h6>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/admin/rooms/<?= $room['maphong'] ?>/update">
                    <div class="form-group">
                        <label>Mã phòng</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($room['maphong']) ?>" disabled>
                        <small class="form-text text-muted">Mã phòng không thể thay đổi</small>
                    </div>

                    <div class="form-group">
                        <label for="sophong">Số phòng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="sophong" name="sophong" 
                               value="<?= htmlspecialchars($room['sophong']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="loaiphong">Loại phòng <span class="text-danger">*</span></label>
                        <select class="form-control" id="loaiphong" name="loaiphong" required>
                            <option value="">-- Chọn loại phòng --</option>
                            <option value="Phòng đơn" <?= $room['loaiphong'] == 'Phòng đơn' ? 'selected' : '' ?>>Phòng đơn</option>
                            <option value="Phòng đôi" <?= $room['loaiphong'] == 'Phòng đôi' ? 'selected' : '' ?>>Phòng đôi</option>
                            <option value="Phòng 4 người" <?= $room['loaiphong'] == 'Phòng 4 người' ? 'selected' : '' ?>>Phòng 4 người</option>
                            <option value="Phòng 6 người" <?= $room['loaiphong'] == 'Phòng 6 người' ? 'selected' : '' ?>>Phòng 6 người</option>
                            <option value="Phòng 8 người" <?= $room['loaiphong'] == 'Phòng 8 người' ? 'selected' : '' ?>>Phòng 8 người</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="succhua">Sức chứa <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="succhua" name="succhua" 
                               min="<?= $room['sothanhvienhientai'] ?>" max="20" 
                               value="<?= htmlspecialchars($room['succhua']) ?>" required>
                        <small class="form-text text-muted">
                            Sức chứa tối thiểu: <?= $room['sothanhvienhientai'] ?> 
                            (số sinh viên hiện tại trong phòng)
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="giathue">Giá thuê (VNĐ/tháng) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="giathue" name="giathue" 
                               min="0" step="10000" value="<?= htmlspecialchars($room['giathue']) ?>" required>
                    </div>

                    <hr>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                        <a href="/admin/rooms" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin hiện tại</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Số thành viên hiện tại:</strong></td>
                        <td><?= $room['sothanhvienhientai'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Sức chứa hiện tại:</strong></td>
                        <td><?= $room['succhua'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Số chỗ trống:</strong></td>
                        <td><?= $room['succhua'] - $room['sothanhvienhientai'] ?></td>
                    </tr>
                    <tr>
                        <td><strong>Trạng thái:</strong></td>
                        <td>
                            <?php if ($room['succhua'] > $room['sothanhvienhientai']): ?>
                                <span class="badge badge-success">Còn chỗ</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Đã đầy</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <hr>

                <p><strong>Lưu ý:</strong></p>
                <ul class="small">
                    <li>Sức chứa không được nhỏ hơn số thành viên hiện tại</li>
                    <li>Mã phòng không thể thay đổi</li>
                </ul>
            </div>
        </div>
    </div>
</div>
