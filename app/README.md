# Hệ thống Validators và Repositories

Hệ thống này cung cấp các lớp Validator để xác thực dữ liệu và Repository để truy vấn cơ sở dữ liệu cho hệ thống quản lý ký túc xá.

## Cấu trúc thư mục

```
app/
├── Validators/
│   ├── Validator.php              # Base validator class
│   ├── RoomValidator.php          # Validator cho phòng
│   ├── StudentValidator.php       # Validator cho sinh viên
│   ├── ContractValidator.php      # Validator cho hợp đồng
│   ├── ServiceValidator.php       # Validator cho dịch vụ
│   ├── InvoiceValidator.php       # Validator cho hóa đơn
│   ├── LoginValidator.php         # Validator cho đăng nhập
│   ├── NotificationValidator.php  # Validator cho thông báo
│   ├── RequestValidator.php       # Validator cho yêu cầu
│   └── USAGE.md                   # Hướng dẫn sử dụng Validators
│
└── Repositories/
    ├── BaseRepository.php         # Base repository class
    ├── RoomRepository.php         # Repository cho phòng
    ├── StudentRepository.php      # Repository cho sinh viên
    ├── ContractRepository.php     # Repository cho hợp đồng
    ├── ServiceRepository.php      # Repository cho dịch vụ
    ├── InvoiceRepository.php      # Repository cho hóa đơn
    ├── NotificationRepository.php # Repository cho thông báo
    ├── RequestRepository.php      # Repository cho yêu cầu
    └── USAGE.md                   # Hướng dẫn sử dụng Repositories
```

## Tính năng chính

### Validators

**Base Validator** cung cấp 20+ phương thức validate:
- `required()` - Kiểm tra không rỗng
- `email()` - Kiểm tra email hợp lệ
- `phone()` - Kiểm tra số điện thoại Việt Nam (0X-XXXXXXXX)
- `numeric()` - Kiểm tra số
- `min()`, `max()` - Kiểm tra giá trị min/max
- `minLength()`, `maxLength()`, `exactLength()` - Kiểm tra độ dài
- `alpha()`, `alphanumeric()` - Kiểm tra ký tự
- `date()`, `after()`, `before()` - Kiểm tra ngày tháng
- `in()` - Kiểm tra giá trị trong danh sách
- `regex()` - Kiểm tra pattern
- `confirmed()` - Kiểm tra xác nhận (password)

**Entity Validators** cung cấp validation cho từng đối tượng:
- **RoomValidator**: Validate phòng (số phòng, loại phòng, sức chứa, giá thuê)
- **StudentValidator**: Validate sinh viên (mã SV, họ tên, email, SĐT, tuổi 16-40)
- **ContractValidator**: Validate hợp đồng (thời hạn ≥1 tháng, ngày hợp lệ)
- **ServiceValidator**: Validate dịch vụ (tên, giá, trạng thái)
- **InvoiceValidator**: Validate hóa đơn (tháng/năm, tổng tiền, không quá 3 tháng trong tương lai)
- **LoginValidator**: Validate đăng nhập, đổi mật khẩu
- **NotificationValidator**: Validate thông báo (tiêu đề 5-200 ký tự, nội dung 10-2000 ký tự)
- **RequestValidator**: Validate yêu cầu (loại yêu cầu, nội dung 10-1000 ký tự)

### Repositories

**BaseRepository** cung cấp các phương thức CRUD cơ bản:
- `find($id)` - Tìm theo ID
- `all($conditions, $orderBy, $limit)` - Lấy tất cả
- `where($conditions)` - Tìm theo điều kiện
- `first($conditions)` - Lấy bản ghi đầu tiên
- `create($data)` - Tạo mới
- `update($id, $data)` - Cập nhật
- `delete($id)` - Xóa
- `count($conditions)` - Đếm
- `exists($conditions)` - Kiểm tra tồn tại
- `beginTransaction()`, `commit()`, `rollback()` - Transaction

**Entity Repositories** cung cấp các truy vấn đặc thù:

**RoomRepository**:
- `getAllWithOccupancy()` - Lấy phòng kèm số sinh viên
- `getAvailableRooms()` - Lấy phòng còn chỗ
- `getStatisticsByType()` - Thống kê theo loại phòng
- `getOccupancyRate()` - Tỷ lệ công suất

**StudentRepository**:
- `getAllWithContracts()` - Lấy sinh viên kèm hợp đồng
- `getByClass($lop)` - Lấy theo lớp
- `getByFaculty($khoa)` - Lấy theo khoa
- `getByRoom($maphong)` - Lấy sinh viên trong phòng
- `search($keyword)` - Tìm kiếm

**ContractRepository**:
- `getActiveContracts()` - Hợp đồng hiệu lực
- `getExpiringSoon($days)` - Hợp đồng sắp hết hạn
- `hasActiveContract($masinhvien)` - Kiểm tra SV có HĐ
- `getStatistics()` - Thống kê hợp đồng

**ServiceRepository**:
- `getActiveServices()` - Dịch vụ đang hoạt động
- `getAllWithRegistrationCounts()` - Dịch vụ kèm số lượt ĐK
- `getStudentServices($masinhvien)` - DV của sinh viên
- `getAvailableForStudent($masinhvien)` - DV có thể đăng ký

**InvoiceRepository**:
- `getUnpaidInvoices()` - Hóa đơn chưa thanh toán
- `getStudentInvoices($masinhvien)` - HĐ của sinh viên
- `getByMonthYear($thang, $nam)` - HĐ theo tháng
- `getInvoiceDetails($mahoadon)` - Chi tiết hóa đơn
- `markAsPaid($mahoadon)` - Đánh dấu đã TT
- `getRevenueByMonth($thang, $nam)` - Thống kê doanh thu

**NotificationRepository**:
- `getRecentNotifications($limit)` - Thông báo gần đây
- `getByManager($maquanly)` - TB của quản lý
- `getInDateRange($start, $end)` - TB trong khoảng

**RequestRepository**:
- `getPendingRequests()` - Yêu cầu chờ xử lý
- `getByStatus($trangthai)` - Theo trạng thái
- `getByType($loaiyeucau)` - Theo loại
- `processRequest($id, $status, $response)` - Xử lý YC
- `getStatistics()` - Thống kê

## Cài đặt

Không cần cài đặt, chỉ cần include các file cần thiết:

```php
require_once 'app/Validators/StudentValidator.php';
require_once 'app/Repositories/StudentRepository.php';

use App\Validators\StudentValidator;
use App\Repositories\StudentRepository;
```

## Sử dụng nhanh

### Ví dụ 1: Validate và lưu sinh viên

```php
<?php
require_once 'app/Validators/StudentValidator.php';
require_once 'app/Repositories/StudentRepository.php';

use App\Validators\StudentValidator;
use App\Repositories\StudentRepository;

// Validate dữ liệu
$validator = new StudentValidator();
if ($validator->validateCreate($_POST)->fails()) {
    $errors = $validator->errors();
    print_r($errors);
    exit;
}

// Kiểm tra email trùng
$studentRepo = new StudentRepository();
if ($studentRepo->emailExists($_POST['email'])) {
    echo "Email đã tồn tại!";
    exit;
}

// Lưu vào database
try {
    $data = $validator->getData();
    $studentRepo->create($data);
    echo "Đăng ký thành công!";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
```

### Ví dụ 2: Lấy danh sách phòng còn trống

```php
<?php
require_once 'app/Repositories/RoomRepository.php';

use App\Repositories\RoomRepository;

$roomRepo = new RoomRepository();
$availableRooms = $roomRepo->getAvailableRooms();

foreach ($availableRooms as $room) {
    $slotsLeft = $room['succhua'] - $room['so_sinhvien'];
    echo "Phòng {$room['sophong']}: Còn {$slotsLeft}/{$room['succhua']} chỗ<br>";
}
```

### Ví dụ 3: Xử lý hóa đơn

```php
<?php
require_once 'app/Validators/InvoiceValidator.php';
require_once 'app/Repositories/InvoiceRepository.php';

use App\Validators\InvoiceValidator;
use App\Repositories\InvoiceRepository;

$invoiceRepo = new InvoiceRepository();

// Lấy hóa đơn chưa thanh toán
$unpaidInvoices = $invoiceRepo->getUnpaidInvoices();

// Thanh toán hóa đơn
$validator = new InvoiceValidator();
if ($validator->validateMarkPaid($_POST)->passes()) {
    $invoiceRepo->markAsPaid($_POST['mahoadon']);
    echo "Đã thanh toán!";
}
```

### Ví dụ 4: Transaction

```php
<?php
require_once 'app/Repositories/StudentRepository.php';
require_once 'app/Repositories/ContractRepository.php';

use App\Repositories\StudentRepository;
use App\Repositories\ContractRepository;

$studentRepo = new StudentRepository();
$contractRepo = new ContractRepository();

try {
    $studentRepo->beginTransaction();
    
    // Tạo sinh viên
    $studentRepo->create([
        'masinhvien' => 'SV2024001',
        'hoten' => 'Nguyễn Văn An',
        // ...
    ]);
    
    // Tạo hợp đồng
    $contractRepo->create([
        'mahopdong' => 'HD2024001',
        'masinhvien' => 'SV2024001',
        // ...
    ]);
    
    $studentRepo->commit();
    echo "Thành công!";
} catch (Exception $e) {
    $studentRepo->rollback();
    echo "Lỗi: " . $e->getMessage();
}
```

## Quy tắc validation

### Định dạng số điện thoại
- Pattern: `0[3|5|7|8|9]-XXXXXXXX`
- Ví dụ hợp lệ: `0901234567`, `0387654321`

### Độ tuổi sinh viên
- Min: 16 tuổi
- Max: 40 tuổi

### Thời hạn hợp đồng
- Tối thiểu: 1 tháng

### Hóa đơn
- Không cho phép tạo hóa đơn quá 3 tháng trong tương lai
- Tháng: 1-12
- Năm: 2020-2050

### Password
- Độ dài tối thiểu: 6 ký tự
- Khi đổi mật khẩu, mật khẩu mới phải khác mật khẩu cũ

## Kết nối Database

Repositories tự động kết nối đến database với cấu hình:
- Host: `localhost`
- User: `root`
- Password: `` (rỗng)
- Database: `qlktx`
- Charset: `utf8mb4`

Để thay đổi cấu hình, sửa file `app/Repositories/BaseRepository.php`:

```php
private function getConnection(): mysqli
{
    if ($this->db === null) {
        $this->db = mysqli_connect(
            'localhost',  // Host
            'root',       // Username
            '',           // Password
            'qlktx'       // Database
        );
        // ...
    }
    return $this->db;
}
```

## Xử lý lỗi

### Lỗi Validation

```php
$validator = new StudentValidator();

if ($validator->validateCreate($data)->fails()) {
    // Lấy tất cả lỗi
    $allErrors = $validator->errors();
    
    // Lấy lỗi đầu tiên
    $firstError = $validator->firstError();
    
    // Lấy lỗi của field cụ thể
    if (isset($allErrors['email'])) {
        echo $allErrors['email'];
    }
}
```

### Lỗi Database

```php
$roomRepo = new RoomRepository();

try {
    $roomRepo->create($data);
} catch (Exception $e) {
    // Xử lý lỗi
    error_log($e->getMessage());
    
    // Lấy lỗi MySQL chi tiết
    $error = $roomRepo->getLastError();
    echo "Database error: " . $error;
}
```

## Testing

### Unit Testing Validators

```php
// Test validation thành công
$validator = new RoomValidator();
$data = [
    'sophong' => '101A',
    'loaiphong' => 'Phòng đơn',
    'succhua' => 1,
    'giathue' => 500000,
    'trangthai' => 'Hoạt động'
];

assert($validator->validateCreate($data)->passes());

// Test validation thất bại
$invalidData = ['sophong' => ''];
assert($validator->validateCreate($invalidData)->fails());
assert($validator->firstError() === 'Số phòng không được để trống');
```

### Integration Testing Repositories

```php
// Setup
$studentRepo = new StudentRepository();

// Test create
$data = [
    'masinhvien' => 'TEST001',
    'hoten' => 'Test User',
    // ...
];
$studentRepo->create($data);

// Test find
$student = $studentRepo->find('TEST001');
assert($student['hoten'] === 'Test User');

// Test update
$studentRepo->update('TEST001', ['hoten' => 'Updated Name']);
$updated = $studentRepo->find('TEST001');
assert($updated['hoten'] === 'Updated Name');

// Test delete
$studentRepo->delete('TEST001');
assert(!$studentRepo->exists(['masinhvien' => 'TEST001']));
```

## Best Practices

1. **Luôn validate trước khi lưu database**
   ```php
   if ($validator->validateCreate($data)->passes()) {
       $repository->create($validator->getData());
   }
   ```

2. **Sử dụng transactions cho operations phức tạp**
   ```php
   try {
       $repo->beginTransaction();
       // Multiple operations
       $repo->commit();
   } catch (Exception $e) {
       $repo->rollback();
   }
   ```

3. **Sanitize dữ liệu từ user input**
   ```php
   $data = $validator->getData(); // Đã được sanitize
   ```

4. **Kiểm tra tồn tại trước khi tạo mới**
   ```php
   if ($studentRepo->emailExists($email)) {
       // Handle duplicate
   }
   ```

5. **Sử dụng specific methods thay vì raw queries**
   ```php
   // Good
   $students = $studentRepo->getByClass('CNTT01');
   
   // Avoid (trừ khi cần query phức tạp)
   $result = $studentRepo->query("SELECT * FROM sinhvien...");
   ```

## Tài liệu chi tiết

- [Hướng dẫn Validators](app/Validators/USAGE.md)
- [Hướng dẫn Repositories](app/Repositories/USAGE.md)

## Changelog

### Version 1.0.0 (2024-09-XX)
- Tạo hệ thống Validators với 8 entity validators
- Tạo hệ thống Repositories với 7 entity repositories
- Hỗ trợ 20+ validation methods
- Hỗ trợ transactions
- Hỗ trợ query builder cơ bản
- Tài liệu sử dụng đầy đủ

## License

Dự án nội bộ - Hệ thống quản lý ký túc xá
