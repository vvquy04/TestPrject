# Hướng dẫn sử dụng Validators

## 1. Cách sử dụng cơ bản

### Validator cơ bản

```php
<?php
require_once 'app/Validators/RoomValidator.php';

use App\Validators\RoomValidator;

// Tạo instance validator
$validator = new RoomValidator();

// Dữ liệu cần validate
$data = [
    'sophong' => '101A',
    'loaiphong' => 'Phòng đơn',
    'succhua' => 1,
    'giathue' => 500000,
    'trangthai' => 'Hoạt động'
];

// Validate tạo mới phòng
if ($validator->validateCreate($data)->fails()) {
    // Có lỗi
    $errors = $validator->errors();
    print_r($errors);
} else {
    // Validate thành công
    $cleanData = $validator->getData();
    // Lưu vào database...
}
```

### Lấy lỗi cụ thể

```php
// Lấy tất cả lỗi
$allErrors = $validator->errors();

// Lấy lỗi đầu tiên
$firstError = $validator->firstError();

// Lấy lỗi của field cụ thể
if (isset($allErrors['sophong'])) {
    echo $allErrors['sophong']; // "Số phòng không được để trống"
}

// Kiểm tra có lỗi không
if ($validator->fails()) {
    // Có lỗi
}

if ($validator->passes()) {
    // Không có lỗi
}
```

## 2. Các Validators cụ thể

### RoomValidator

```php
use App\Validators\RoomValidator;

$validator = new RoomValidator();

// Validate tạo phòng mới
$createData = [
    'sophong' => '101A',
    'loaiphong' => 'Phòng đơn',
    'succhua' => 1,
    'giathue' => 500000,
    'trangthai' => 'Hoạt động'
];

if ($validator->validateCreate($createData)->passes()) {
    // OK
}

// Validate cập nhật phòng
$updateData = [
    'loaiphong' => 'Phòng đôi',
    'succhua' => 2,
    'giathue' => 800000
];

if ($validator->validateUpdate($updateData)->passes()) {
    // OK
}
```

### StudentValidator

```php
use App\Validators\StudentValidator;

$validator = new StudentValidator();

// Validate đăng ký sinh viên mới
$data = [
    'masinhvien' => 'SV2024001',
    'hoten' => 'Nguyễn Văn An',
    'email' => 'nva@example.com',
    'sdt' => '0901234567',
    'lop' => 'CNTT01',
    'khoa' => 'Công nghệ thông tin',
    'gioitinh' => 'Nam',
    'ngaysinh' => '2003-05-15',
    'diachi' => 'Hà Nội'
];

if ($validator->validateCreate($data)->passes()) {
    // OK - sinh viên hợp lệ
}

// Validate cập nhật thông tin
$updateData = [
    'email' => 'newemail@example.com',
    'sdt' => '0987654321'
];

if ($validator->validateUpdate($updateData)->passes()) {
    // OK
}
```

### ContractValidator

```php
use App\Validators\ContractValidator;

$validator = new ContractValidator();

// Validate tạo hợp đồng mới
$data = [
    'mahopdong' => 'HD2024001',
    'masinhvien' => 'SV2024001',
    'maphong' => 'P001',
    'madot' => 'D2024_1',
    'ngaybatdau' => '2024-09-01',
    'ngayketthuc' => '2025-06-30',
    'trangthai' => 'Chờ duyệt'
];

if ($validator->validateCreate($data)->passes()) {
    // OK - hợp đồng hợp lệ (ít nhất 1 tháng)
}

// Validate duyệt hợp đồng
$approvalData = [
    'mahopdong' => 'HD2024001',
    'trangthai' => 'Hiệu lực'
];

if ($validator->validateApproval($approvalData)->passes()) {
    // OK
}

// Validate gia hạn
$renewalData = [
    'ngayketthuc' => '2025-12-31'
];

if ($validator->validateRenewal($renewalData)->passes()) {
    // OK
}

// Validate hủy hợp đồng
$terminationData = [
    'trangthai' => 'Đã hủy',
    'lydo' => 'Sinh viên chuyển trường'
];

if ($validator->validateTermination($terminationData)->passes()) {
    // OK
}
```

### ServiceValidator

```php
use App\Validators\ServiceValidator;

$validator = new ServiceValidator();

// Validate tạo dịch vụ mới
$data = [
    'madichvu' => 'DV001',
    'tendichvu' => 'Điện',
    'dongia' => 3500,
    'mota' => 'Dịch vụ điện, tính theo kWh',
    'trangthai' => 'Hoạt động'
];

if ($validator->validateCreate($data)->passes()) {
    // OK
}

// Validate đăng ký dịch vụ
$registrationData = [
    'madangky' => 'DK001',
    'masinhvien' => 'SV2024001',
    'madichvu' => 'DV001',
    'ngaydangky' => '2024-09-01',
    'trangthai' => 'Đang sử dụng'
];

if ($validator->validateRegistration($registrationData)->passes()) {
    // OK
}

// Validate hủy dịch vụ
$cancellationData = [
    'madangky' => 'DK001',
    'trangthai' => 'Đã hủy',
    'lydo' => 'Không còn nhu cầu'
];

if ($validator->validateCancellation($cancellationData)->passes()) {
    // OK
}
```

### InvoiceValidator

```php
use App\Validators\InvoiceValidator;

$validator = new InvoiceValidator();

// Validate tạo hóa đơn mới
$data = [
    'mahoadon' => 'HoaDon202409001',
    'masinhvien' => 'SV2024001',
    'thang' => 9,
    'nam' => 2024,
    'tongtien' => 1500000,
    'ngaytao' => '2024-09-01',
    'trangthai' => 'Chưa thanh toán'
];

if ($validator->validateCreate($data)->passes()) {
    // OK
}

// Validate chi tiết hóa đơn
$detailData = [
    'mact' => 'CT001',
    'mahoadon' => 'HoaDon202409001',
    'madichvu' => 'DV001',
    'soluong' => 100,
    'dongia' => 3500,
    'thanhtien' => 350000
];

if ($validator->validateDetailItem($detailData)->passes()) {
    // OK
}

// Validate thanh toán
$paymentData = [
    'mahoadon' => 'HoaDon202409001',
    'trangthai' => 'Đã thanh toán',
    'ngaythanhtoan' => '2024-09-15'
];

if ($validator->validateMarkPaid($paymentData)->passes()) {
    // OK
}
```

### LoginValidator

```php
use App\Validators\LoginValidator;

$validator = new LoginValidator();

// Validate đăng nhập
$loginData = [
    'username' => 'admin01',
    'password' => 'password123'
];

if ($validator->validateLogin($loginData)->passes()) {
    // OK - kiểm tra database
}

// Validate đổi mật khẩu
$changePasswordData = [
    'current_password' => 'oldpass123',
    'new_password' => 'newpass456',
    'new_password_confirmation' => 'newpass456'
];

if ($validator->validatePasswordChange($changePasswordData)->passes()) {
    // OK
}

// Validate yêu cầu reset mật khẩu
$resetRequestData = [
    'email' => 'user@example.com'
];

if ($validator->validatePasswordResetRequest($resetRequestData)->passes()) {
    // OK - gửi email reset
}
```

### NotificationValidator

```php
use App\Validators\NotificationValidator;

$validator = new NotificationValidator();

// Validate tạo thông báo
$data = [
    'mathongbao' => 'TB001',
    'tieude' => 'Thông báo về đợt đăng ký ký túc xá',
    'noidung' => 'Đợt đăng ký ký túc xá học kỳ 1 năm học 2024-2025 sẽ diễn ra từ ngày 1/9 đến 15/9...',
    'maquanly' => 'QL001',
    'ngaydang' => '2024-08-25'
];

if ($validator->validateCreate($data)->passes()) {
    // OK
}

// Validate cập nhật
$updateData = [
    'tieude' => 'Thông báo về đợt đăng ký ký túc xá (Cập nhật)',
    'noidung' => 'Đợt đăng ký đã được gia hạn đến 20/9...'
];

if ($validator->validateUpdate($updateData)->passes()) {
    // OK
}
```

### RequestValidator

```php
use App\Validators\RequestValidator;

$validator = new RequestValidator();

// Validate tạo yêu cầu
$data = [
    'mayeucau' => 'YC001',
    'masinhvien' => 'SV2024001',
    'loaiyeucau' => 'Sửa chữa',
    'noidung' => 'Quạt trần trong phòng bị hỏng, xin được sửa chữa',
    'ngayyeucau' => '2024-09-10',
    'trangthai' => 'Chờ xử lý'
];

if ($validator->validateCreate($data)->passes()) {
    // OK
}

// Validate xử lý yêu cầu
$processData = [
    'mayeucau' => 'YC001',
    'trangthai' => 'Đã xử lý',
    'phanhoi' => 'Đã sửa xong quạt trần',
    'ngayxuly' => '2024-09-12'
];

if ($validator->validateProcess($processData)->passes()) {
    // OK
}
```

## 3. Kết hợp với Controllers

```php
<?php
// admin/rooms/add_room.php

require_once '../../app/Validators/RoomValidator.php';

use App\Validators\RoomValidator;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new RoomValidator();
    
    if ($validator->validateCreate($_POST)->passes()) {
        // Dữ liệu hợp lệ
        $data = $validator->getData();
        
        // Lưu vào database
        $query = "INSERT INTO phong (sophong, loaiphong, succhua, giathue, trangthai) 
                  VALUES (?, ?, ?, ?, ?)";
        // ... execute query
        
        header('Location: index.php?success=1');
        exit;
    } else {
        // Có lỗi validate
        $errors = $validator->errors();
        // Hiển thị lỗi cho user
    }
}
?>

<!-- Form hiển thị lỗi -->
<?php if (isset($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
```

## 4. Các validation methods có sẵn

### required()
```php
$validator->required('email'); // Email không được để trống
```

### email()
```php
$validator->email('email'); // Email không đúng định dạng
```

### phone()
```php
$validator->phone('sdt'); // Số điện thoại không hợp lệ (0X-XXXXXXXX)
```

### numeric()
```php
$validator->numeric('giathue'); // Giá thuê phải là số
```

### min() / max()
```php
$validator->min('succhua', 1); // Sức chứa phải ≥ 1
$validator->max('succhua', 10); // Sức chứa phải ≤ 10
```

### minLength() / maxLength()
```php
$validator->minLength('hoten', 3); // Họ tên ít nhất 3 ký tự
$validator->maxLength('sophong', 10); // Số phòng tối đa 10 ký tự
```

### in()
```php
$validator->in('gioitinh', ['Nam', 'Nữ']); // Giới tính phải là Nam hoặc Nữ
```

### date()
```php
$validator->date('ngaysinh'); // Ngày sinh không hợp lệ
```

### after() / before()
```php
$validator->after('ngayketthuc', 'ngaybatdau'); // Ngày kết thúc phải sau ngày bắt đầu
$validator->before('ngaysinh', '2006-01-01'); // Ngày sinh phải trước 1/1/2006
```

### alpha() / alphanumeric()
```php
$validator->alpha('hoten'); // Họ tên chỉ chứa chữ cái
$validator->alphanumeric('masinhvien'); // Mã SV chỉ chứa chữ và số
```

### regex()
```php
$validator->regex('sophong', '/^[A-Z0-9]+$/'); // Số phòng phải là chữ in hoa và số
```

### confirmed()
```php
$validator->confirmed('password'); // Yêu cầu có password_confirmation khớp
```

## 5. Chain validation

```php
$validator
    ->required('email')
    ->email('email')
    ->required('hoten')
    ->alpha('hoten')
    ->minLength('hoten', 3)
    ->required('sdt')
    ->phone('sdt');

if ($validator->passes()) {
    // Tất cả validation đều pass
}
```
