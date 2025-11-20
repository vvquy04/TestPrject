<?php
/**
 * Routes Configuration
 * Define all application routes here
 */

// Home route
$router->get('/', [App\Controllers\HomeController::class, 'index']);

// Authentication routes
$router->get('/login', [App\Controllers\AuthController::class, 'showLoginForm'], ['guest']);
$router->post('/login', [App\Controllers\AuthController::class, 'login'], ['guest', 'csrf']);
$router->get('/logout', [App\Controllers\AuthController::class, 'logout'], ['auth']);

// Admin routes - Require auth + role:quanly
$router->get('/admin/dashboard', [App\Controllers\Admin\DashboardController::class, 'index'], ['auth', 'role:quanly']);

// Admin - Room management
$router->get('/admin/rooms', [App\Controllers\Admin\RoomController::class, 'index'], ['auth', 'role:quanly']);
$router->get('/admin/rooms/create', [App\Controllers\Admin\RoomController::class, 'create'], ['auth', 'role:quanly']);
$router->post('/admin/rooms/store', [App\Controllers\Admin\RoomController::class, 'store'], ['auth', 'role:quanly', 'csrf']);
$router->get('/admin/rooms/{id}/edit', [App\Controllers\Admin\RoomController::class, 'edit'], ['auth', 'role:quanly']);
$router->post('/admin/rooms/{id}/update', [App\Controllers\Admin\RoomController::class, 'update'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/rooms/{id}/delete', [App\Controllers\Admin\RoomController::class, 'destroy'], ['auth', 'role:quanly', 'csrf']);

// Admin - Services
$router->get('/admin/services', [App\Controllers\Admin\ServiceController::class, 'index'], ['auth', 'role:quanly']);
$router->get('/admin/services/create', [App\Controllers\Admin\ServiceController::class, 'create'], ['auth', 'role:quanly']);
$router->post('/admin/services/store', [App\Controllers\Admin\ServiceController::class, 'store'], ['auth', 'role:quanly', 'csrf']);
$router->get('/admin/services/{id}/edit', [App\Controllers\Admin\ServiceController::class, 'edit'], ['auth', 'role:quanly']);
$router->post('/admin/services/{id}/update', [App\Controllers\Admin\ServiceController::class, 'update'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/services/{id}/delete', [App\Controllers\Admin\ServiceController::class, 'destroy'], ['auth', 'role:quanly', 'csrf']);

// Admin - Dorm Registration (Đăng ký nội trú)
$router->get('/admin/dorm-registration', [App\Controllers\Admin\DormRegistrationController::class, 'index'], ['auth', 'role:quanly']);
$router->get('/admin/dorm-registration/open', [App\Controllers\Admin\DormRegistrationController::class, 'openRegistration'], ['auth', 'role:quanly']);
$router->post('/admin/dorm-registration/store', [App\Controllers\Admin\DormRegistrationController::class, 'storeRegistration'], ['auth', 'role:quanly', 'csrf']);

// Admin - Contracts
$router->get('/admin/contracts', [App\Controllers\Admin\ContractController::class, 'index'], ['auth', 'role:quanly']);
$router->get('/admin/contracts/{id}', [App\Controllers\Admin\ContractController::class, 'show'], ['auth', 'role:quanly']);
$router->post('/admin/contracts/{id}/approve', [App\Controllers\Admin\ContractController::class, 'approve'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/contracts/{id}/reject', [App\Controllers\Admin\ContractController::class, 'reject'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/contracts/{id}/terminate', [App\Controllers\Admin\ContractController::class, 'terminate'], ['auth', 'role:quanly', 'csrf']);

// Admin - Invoices
$router->get('/admin/invoices', [App\Controllers\Admin\InvoiceController::class, 'index'], ['auth', 'role:quanly']);
$router->get('/admin/invoices/create', [App\Controllers\Admin\InvoiceController::class, 'create'], ['auth', 'role:quanly']);
$router->post('/admin/invoices/store', [App\Controllers\Admin\InvoiceController::class, 'store'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/invoices/{id}/mark-paid', [App\Controllers\Admin\InvoiceController::class, 'markPaid'], ['auth', 'role:quanly', 'csrf']);
$router->post('/admin/invoices/{id}/delete', [App\Controllers\Admin\InvoiceController::class, 'destroy'], ['auth', 'role:quanly', 'csrf']);

// Student routes - Require auth + role:sinhvien
$router->get('/student/dashboard', [App\Controllers\Student\DashboardController::class, 'index'], ['auth', 'role:sinhvien']);

// Student - Profile
$router->get('/student/profile', [App\Controllers\Student\ProfileController::class, 'index'], ['auth', 'role:sinhvien']);
$router->post('/student/profile/update', [App\Controllers\Student\ProfileController::class, 'update'], ['auth', 'role:sinhvien', 'csrf']);

// Student - Contracts
$router->get('/student/contracts', [App\Controllers\Student\ContractController::class, 'index'], ['auth', 'role:sinhvien']);
$router->get('/student/contracts/register', [App\Controllers\Student\ContractController::class, 'registerForm'], ['auth', 'role:sinhvien']);
$router->post('/student/contracts/register', [App\Controllers\Student\ContractController::class, 'register'], ['auth', 'role:sinhvien', 'csrf']);

// Student - Invoices
$router->get('/student/invoices', [App\Controllers\Student\InvoiceController::class, 'index'], ['auth', 'role:sinhvien']);
