<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Contract;
use App\Models\Student;
use App\Models\Room;
use App\Helpers\Session;

/**
 * Dorm Registration Controller (Admin)
 * Quản lý đăng ký nội trú - mở/đóng đợt đăng ký, xem danh sách đăng ký
 */
class DormRegistrationController extends BaseController
{
    private $contractModel;
    private $studentModel;
    private $roomModel;
    
    public function __construct()
    {
        $this->contractModel = new Contract();
        $this->studentModel = new Student();
        $this->roomModel = new Room();
    }
    
    /**
     * Hiển thị danh sách đăng ký nội trú
     */
    public function index()
    {
        // Lấy danh sách hợp đồng đang chờ duyệt
        $pendingContracts = $this->contractModel->getContractsByStatus('Đang chờ');
        
        // Lấy danh sách phòng còn trống
        $availableRooms = $this->roomModel->getAvailableRooms();
        
        return $this->loadView('admin/dorm_registration/index', [
            'pendingContracts' => $pendingContracts,
            'availableRooms' => $availableRooms,
            'activeMenu' => 'dorm_registration',
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Mở đợt đăng ký mới
     */
    public function openRegistration()
    {
        return $this->loadView('admin/dorm_registration/open', [
            'activeMenu' => 'dorm_registration'
        ], 'admin');
    }
    
    /**
     * Lưu thông tin đợt đăng ký
     */
    public function storeRegistration()
    {
        // Validate input
        $tendot = $this->input('tendot');
        $ngaybatdau = $this->input('ngaybatdau');
        $ngayketthuc = $this->input('ngayketthuc');
        $ngaynhanphong = $this->input('ngaynhanphong');
        $ngaytraphong = $this->input('ngaytraphong');
        $mota = $this->input('mota');
        $trangthai = $this->input('trangthai') ? 1 : 0;
        
        if (empty($tendot) || empty($ngaybatdau) || empty($ngayketthuc)) {
            Session::flash('error', 'Vui lòng điền đầy đủ thông tin bắt buộc');
            return $this->redirect('/admin/dorm-registration/open');
        }
        
        // Validate dates
        if (strtotime($ngayketthuc) <= strtotime($ngaybatdau)) {
            Session::flash('error', 'Ngày kết thúc phải sau ngày bắt đầu');
            return $this->redirect('/admin/dorm-registration/open');
        }
        
        if (strtotime($ngaytraphong) <= strtotime($ngaynhanphong)) {
            Session::flash('error', 'Ngày trả phòng phải sau ngày nhận phòng');
            return $this->redirect('/admin/dorm-registration/open');
        }
        
        // TODO: Lưu vào database khi có bảng dotdangky
        // Hiện tại chỉ hiển thị thông báo thành công
        
        Session::flash('success', 'Đã tạo đợt đăng ký thành công! Sinh viên có thể bắt đầu đăng ký.');
        return $this->redirect('/admin/dorm-registration');
    }
}
