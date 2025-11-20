# Hướng dẫn sử dụng Repositories

## 1. Cách sử dụng cơ bản

### Repository cơ bản

```php
<?php
require_once 'app/Repositories/RoomRepository.php';

use App\Repositories\RoomRepository;

// Tạo instance repository
$roomRepo = new RoomRepository();

// Lấy tất cả phòng
$rooms = $roomRepo->all();

// Tìm phòng theo ID
$room = $roomRepo->find('P001');

// Tạo phòng mới
$newRoom = [
    'maphong' => 'P001',
    'sophong' => '101A',
    'loaiphong' => 'Phòng đơn',
    'succhua' => 1,
    'giathue' => 500000,
    'trangthai' => 'Hoạt động'
];
$roomRepo->create($newRoom);

// Cập nhật phòng
$roomRepo->update('P001', ['giathue' => 550000]);

// Xóa phòng
$roomRepo->delete('P001');
```

### Query với điều kiện

```php
// Tìm theo điều kiện
$activeRooms = $roomRepo->where(['trangthai' => 'Hoạt động']);

// Lấy 10 phòng đầu tiên
$rooms = $roomRepo->all([], 'sophong ASC', 10);

// Đếm số lượng
$count = $roomRepo->count(['trangthai' => 'Hoạt động']);

// Kiểm tra tồn tại
$exists = $roomRepo->exists(['sophong' => '101A']);

// Lấy bản ghi đầu tiên
$room = $roomRepo->first(['sophong' => '101A']);
```

## 2. RoomRepository

### Lấy phòng với thông tin công suất

```php
use App\Repositories\RoomRepository;

$roomRepo = new RoomRepository();

// Lấy tất cả phòng kèm số sinh viên đang ở
$rooms = $roomRepo->getAllWithOccupancy();

foreach ($rooms as $room) {
    echo "Phòng {$room['sophong']}: {$room['so_sinhvien']}/{$room['succhua']} - {$room['tinhtrang']}\n";
}
```

### Tìm phòng trống

```php
// Lấy danh sách phòng còn chỗ trống
$availableRooms = $roomRepo->getAvailableRooms();

foreach ($availableRooms as $room) {
    $slotsLeft = $room['succhua'] - $room['so_sinhvien'];
    echo "Phòng {$room['sophong']} còn {$slotsLeft} chỗ\n";
}
```

### Thống kê phòng theo loại

```php
$stats = $roomRepo->getStatisticsByType();

foreach ($stats as $stat) {
    echo "{$stat['loaiphong']}:\n";
    echo "  - Tổng: {$stat['total_rooms']}\n";
    echo "  - Đầy: {$stat['full_rooms']}\n";
    echo "  - Còn trống: {$stat['partial_rooms']}\n";
    echo "  - Trống hoàn toàn: {$stat['empty_rooms']}\n";
}
```

### Kiểm tra số phòng trùng

```php
// Khi thêm mới
if ($roomRepo->roomNumberExists('101A')) {
    echo "Số phòng đã tồn tại!";
}

// Khi cập nhật (loại trừ chính nó)
if ($roomRepo->roomNumberExists('101A', 'P002')) {
    echo "Số phòng đã được phòng khác sử dụng!";
}
```

### Tỷ lệ công suất

```php
$occupancy = $roomRepo->getOccupancyRate();
$rate = ($occupancy['total_occupied'] / $occupancy['total_capacity']) * 100;

echo "Công suất: {$occupancy['total_occupied']}/{$occupancy['total_capacity']} ({$rate}%)";
```

## 3. StudentRepository

### Lấy sinh viên với hợp đồng

```php
use App\Repositories\StudentRepository;

$studentRepo = new StudentRepository();

// Tất cả sinh viên kèm thông tin hợp đồng
$students = $studentRepo->getAllWithContracts();

foreach ($students as $student) {
    if ($student['mahopdong']) {
        echo "{$student['hoten']} - Phòng {$student['sophong']}\n";
    } else {
        echo "{$student['hoten']} - Chưa có phòng\n";
    }
}
```

### Lấy sinh viên theo lớp/khoa

```php
// Sinh viên lớp CNTT01
$students = $studentRepo->getByClass('CNTT01');

// Sinh viên khoa Công nghệ thông tin
$students = $studentRepo->getByFaculty('Công nghệ thông tin');
```

### Lấy danh sách sinh viên trong phòng

```php
$studentsInRoom = $studentRepo->getByRoom('P001');

echo "Sinh viên trong phòng:\n";
foreach ($studentsInRoom as $student) {
    echo "- {$student['hoten']} ({$student['masinhvien']})\n";
}
```

### Tìm kiếm sinh viên

```php
// Tìm theo nhiều tiêu chí
$results = $studentRepo->search('Nguyễn');

foreach ($results as $student) {
    echo "{$student['hoten']} - {$student['lop']} - ";
    echo ($student['sophong'] ?? 'Chưa có phòng') . "\n";
}
```

### Kiểm tra email trùng

```php
// Khi đăng ký mới
if ($studentRepo->emailExists('student@example.com')) {
    echo "Email đã tồn tại!";
}

// Khi cập nhật (loại trừ chính nó)
if ($studentRepo->emailExists('student@example.com', 'SV2024001')) {
    echo "Email đã được sinh viên khác sử dụng!";
}
```

### Thống kê sinh viên

```php
$stats = $studentRepo->getStatistics();

echo "Tổng sinh viên: {$stats['total_students']}\n";
echo "Có hợp đồng: {$stats['students_with_contract']}\n";
echo "Số khoa: {$stats['total_faculties']}\n";
echo "Số lớp: {$stats['total_classes']}\n";
```

## 4. ContractRepository

### Lấy hợp đồng đang hiệu lực

```php
use App\Repositories\ContractRepository;

$contractRepo = new ContractRepository();

$activeContracts = $contractRepo->getActiveContracts();

foreach ($activeContracts as $contract) {
    echo "{$contract['ten_sinhvien']} - Phòng {$contract['sophong']}\n";
    echo "  Từ {$contract['ngaybatdau']} đến {$contract['ngayketthuc']}\n";
}
```

### Lấy hợp đồng sắp hết hạn

```php
// Hợp đồng hết hạn trong 30 ngày tới
$expiringContracts = $contractRepo->getExpiringSoon(30);

foreach ($expiringContracts as $contract) {
    echo "{$contract['ten_sinhvien']} - Còn {$contract['ngay_conlai']} ngày\n";
}
```

### Kiểm tra sinh viên có hợp đồng không

```php
if ($contractRepo->hasActiveContract('SV2024001')) {
    echo "Sinh viên đang có hợp đồng hiệu lực";
} else {
    echo "Sinh viên chưa có hợp đồng";
}
```

### Thống kê hợp đồng

```php
$stats = $contractRepo->getStatistics();

echo "Tổng: {$stats['total_contracts']}\n";
echo "Hiệu lực: {$stats['active_contracts']}\n";
echo "Chờ duyệt: {$stats['pending_contracts']}\n";
echo "Hết hạn: {$stats['expired_contracts']}\n";
echo "Đã hủy: {$stats['cancelled_contracts']}\n";
```

### Cập nhật trạng thái

```php
// Duyệt hợp đồng
$contractRepo->updateStatus('HD2024001', 'Hiệu lực');

// Hủy hợp đồng
$contractRepo->updateStatus('HD2024001', 'Đã hủy');
```

## 5. ServiceRepository

### Lấy dịch vụ đang hoạt động

```php
use App\Repositories\ServiceRepository;

$serviceRepo = new ServiceRepository();

$activeServices = $serviceRepo->getActiveServices();

foreach ($activeServices as $service) {
    echo "{$service['tendichvu']} - {$service['dongia']} VNĐ\n";
}
```

### Lấy dịch vụ kèm số lượt đăng ký

```php
$services = $serviceRepo->getAllWithRegistrationCounts();

foreach ($services as $service) {
    echo "{$service['tendichvu']}: {$service['so_dangky']} sinh viên\n";
}
```

### Lấy dịch vụ của sinh viên

```php
$studentServices = $serviceRepo->getStudentServices('SV2024001');

echo "Dịch vụ đang sử dụng:\n";
foreach ($studentServices as $service) {
    echo "- {$service['tendichvu']} ({$service['trangthai_dangky']})\n";
}
```

### Lấy dịch vụ có thể đăng ký

```php
// Dịch vụ chưa đăng ký
$availableServices = $serviceRepo->getAvailableForStudent('SV2024001');

echo "Có thể đăng ký:\n";
foreach ($availableServices as $service) {
    echo "- {$service['tendichvu']}\n";
}
```

## 6. InvoiceRepository

### Lấy hóa đơn chưa thanh toán

```php
use App\Repositories\InvoiceRepository;

$invoiceRepo = new InvoiceRepository();

$unpaidInvoices = $invoiceRepo->getUnpaidInvoices();

foreach ($unpaidInvoices as $invoice) {
    echo "{$invoice['ten_sinhvien']} - Tháng {$invoice['thang']}/{$invoice['nam']}\n";
    echo "  Số tiền: {$invoice['tongtien']} VNĐ\n";
}
```

### Lấy hóa đơn của sinh viên

```php
$invoices = $invoiceRepo->getStudentInvoices('SV2024001');

foreach ($invoices as $invoice) {
    echo "Tháng {$invoice['thang']}/{$invoice['nam']}: ";
    echo "{$invoice['tongtien']} VNĐ - {$invoice['trangthai']}\n";
}
```

### Lấy hóa đơn theo tháng

```php
$invoices = $invoiceRepo->getByMonthYear(9, 2024);

foreach ($invoices as $invoice) {
    echo "{$invoice['ten_sinhvien']}: {$invoice['tongtien']} VNĐ\n";
}
```

### Lấy hóa đơn với chi tiết

```php
// Thông tin hóa đơn
$invoice = $invoiceRepo->getWithDetails('HoaDon202409001');

echo "Sinh viên: {$invoice['ten_sinhvien']}\n";
echo "Tháng: {$invoice['thang']}/{$invoice['nam']}\n";

// Chi tiết các dịch vụ
$details = $invoiceRepo->getInvoiceDetails('HoaDon202409001');

foreach ($details as $detail) {
    echo "- {$detail['tendichvu']}: {$detail['thanhtien']} VNĐ\n";
}
```

### Đánh dấu đã thanh toán

```php
if ($invoiceRepo->markAsPaid('HoaDon202409001')) {
    echo "Đã thanh toán thành công!";
}
```

### Thống kê doanh thu

```php
// Doanh thu tháng 9/2024
$revenue = $invoiceRepo->getRevenueByMonth(9, 2024);

echo "Tháng 9/2024:\n";
echo "- Tổng hóa đơn: {$revenue['total_invoices']}\n";
echo "- Tổng tiền: {$revenue['total_revenue']} VNĐ\n";
echo "- Đã thu: {$revenue['paid_revenue']} VNĐ\n";
echo "- Chưa thu: {$revenue['unpaid_revenue']} VNĐ\n";
```

### Kiểm tra hóa đơn trùng

```php
if ($invoiceRepo->existsForStudentInMonth('SV2024001', 9, 2024)) {
    echo "Sinh viên đã có hóa đơn tháng này!";
}
```

## 7. NotificationRepository

### Lấy thông báo gần đây

```php
use App\Repositories\NotificationRepository;

$notificationRepo = new NotificationRepository();

// 10 thông báo mới nhất
$notifications = $notificationRepo->getRecentNotifications(10);

foreach ($notifications as $notification) {
    echo "{$notification['tieude']} - {$notification['ngaydang']}\n";
    echo "Người đăng: {$notification['ten_quanly']}\n";
}
```

### Lấy thông báo theo khoảng thời gian

```php
$notifications = $notificationRepo->getInDateRange('2024-09-01', '2024-09-30');

echo "Thông báo tháng 9:\n";
foreach ($notifications as $notification) {
    echo "- {$notification['tieude']}\n";
}
```

## 8. RequestRepository

### Lấy yêu cầu đang chờ xử lý

```php
use App\Repositories\RequestRepository;

$requestRepo = new RequestRepository();

$pendingRequests = $requestRepo->getPendingRequests();

foreach ($pendingRequests as $request) {
    echo "{$request['ten_sinhvien']} ({$request['loaiyeucau']})\n";
    echo "  {$request['noidung']}\n";
}
```

### Lấy yêu cầu theo loại

```php
$repairRequests = $requestRepo->getByType('Sửa chữa');

echo "Yêu cầu sửa chữa:\n";
foreach ($repairRequests as $request) {
    echo "- {$request['ten_sinhvien']}: {$request['noidung']}\n";
}
```

### Xử lý yêu cầu

```php
// Duyệt yêu cầu
$requestRepo->processRequest('YC001', 'Đã xử lý', 'Đã sửa xong quạt trần');

// Từ chối yêu cầu
$requestRepo->processRequest('YC002', 'Từ chối', 'Không thuộc phạm vi hỗ trợ');
```

### Thống kê yêu cầu

```php
$stats = $requestRepo->getStatistics();

echo "Tổng: {$stats['total_requests']}\n";
echo "Chờ xử lý: {$stats['pending_requests']}\n";
echo "Đã xử lý: {$stats['processed_requests']}\n";
echo "Từ chối: {$stats['rejected_requests']}\n";
echo "Yêu cầu sửa chữa: {$stats['repair_requests']}\n";
echo "Yêu cầu đổi phòng: {$stats['room_change_requests']}\n";
```

## 9. Sử dụng Transactions

### Transaction cơ bản

```php
$roomRepo = new RoomRepository();

try {
    $roomRepo->beginTransaction();
    
    // Các thao tác database
    $roomRepo->create($room1);
    $roomRepo->create($room2);
    
    $roomRepo->commit();
    echo "Thành công!";
} catch (Exception $e) {
    $roomRepo->rollback();
    echo "Lỗi: " . $e->getMessage();
}
```

### Transaction phức tạp

```php
$studentRepo = new StudentRepository();
$contractRepo = new ContractRepository();
$invoiceRepo = new InvoiceRepository();

try {
    $studentRepo->beginTransaction();
    
    // Tạo sinh viên mới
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
    
    // Tạo hóa đơn tháng đầu
    $invoiceRepo->create([
        'mahoadon' => 'HoaDon202409001',
        'masinhvien' => 'SV2024001',
        // ...
    ]);
    
    $studentRepo->commit();
    echo "Đăng ký thành công!";
} catch (Exception $e) {
    $studentRepo->rollback();
    echo "Lỗi đăng ký: " . $e->getMessage();
}
```

## 10. Kết hợp Validator và Repository

```php
<?php
require_once 'app/Validators/StudentValidator.php';
require_once 'app/Repositories/StudentRepository.php';

use App\Validators\StudentValidator;
use App\Repositories\StudentRepository;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new StudentValidator();
    $studentRepo = new StudentRepository();
    
    // Validate dữ liệu
    if ($validator->validateCreate($_POST)->fails()) {
        $errors = $validator->errors();
        // Hiển thị lỗi
    } else {
        // Kiểm tra email trùng
        if ($studentRepo->emailExists($_POST['email'])) {
            $errors = ['email' => 'Email đã tồn tại'];
        } else {
            // Lưu vào database
            $data = $validator->getData();
            
            try {
                $studentRepo->create($data);
                header('Location: index.php?success=1');
                exit;
            } catch (Exception $e) {
                $errors = ['database' => 'Lỗi khi lưu dữ liệu'];
            }
        }
    }
}
?>
```

## 11. Custom Queries

```php
// Query tùy chỉnh với BaseRepository
$roomRepo = new RoomRepository();

$query = "
    SELECT p.*, COUNT(hd.masinhvien) as so_sv
    FROM phong p
    LEFT JOIN hopdong hd ON p.maphong = hd.maphong
    WHERE p.trangthai = 'Hoạt động'
    GROUP BY p.maphong
    HAVING so_sv > 0
";

$result = $roomRepo->query($query);
$rooms = $roomRepo->fetchAll($result);

foreach ($rooms as $room) {
    echo "{$room['sophong']}: {$room['so_sv']} sinh viên\n";
}
```
