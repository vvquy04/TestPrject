<?php
namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Contract;
use App\Models\Room;
use App\Helpers\Session;

/**
 * Student Contract Controller
 */
class ContractController extends BaseController
{
    private $contractModel;
    private $roomModel;
    
    public function __construct()
    {
        $this->contractModel = new Contract();
        $this->roomModel = new Room();
    }
    
    /**
     * Display student contracts
     */
    public function index()
    {
        $masinhvien = Session::get('user_id');
        
        $sql = "SELECT hd.*, p.sophong, p.loaiphong, p.giathue
                FROM hopdong hd
                INNER JOIN phong p ON hd.maphong = p.maphong
                WHERE hd.masinhvien = ?
                ORDER BY hd.ngaybatdau DESC";
        
        $contracts = $this->contractModel->fetchAll($sql, [$masinhvien]);
        
        return $this->loadView('student/contracts/index', [
            'contracts' => $contracts,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'student');
    }
    
    /**
     * Show register dorm form
     */
    public function registerForm()
    {
        $masinhvien = Session::get('user_id');
        
        // Check if already has active contract
        $activeContract = $this->contractModel->getActiveContract($masinhvien);
        if ($activeContract) {
            Session::flash('error', 'Bạn đã có hợp đồng đang hiệu lực');
            return $this->redirect('/student/contracts');
        }
        
        // Get available rooms
        $availableRooms = $this->roomModel->getAvailableRooms();
        
        return $this->loadView('student/contracts/register', [
            'rooms' => $availableRooms
        ], 'student');
    }
    
    /**
     * Register dorm
     */
    public function register()
    {
        $masinhvien = Session::get('user_id');
        
        // Check if already has active contract
        if ($this->contractModel->getActiveContract($masinhvien)) {
            Session::flash('error', 'Bạn đã có hợp đồng đang hiệu lực');
            return $this->redirect('/student/contracts');
        }
        
        $maphong = $this->input('maphong');
        $ngaybatdau = $this->input('ngaybatdau');
        $ngayketthuc = $this->input('ngayketthuc');
        
        // Validate
        if (empty($maphong) || empty($ngaybatdau) || empty($ngayketthuc)) {
            Session::flash('error', 'Vui lòng điền đầy đủ thông tin');
            return $this->redirect('/student/contracts/register');
        }
        
        // Check room availability
        if (!$this->contractModel->checkRoomAvailability($maphong)) {
            Session::flash('error', 'Phòng đã đầy');
            return $this->redirect('/student/contracts/register');
        }
        
        $data = [
            'mahopdong' => $this->contractModel->generateContractId(),
            'masinhvien' => $masinhvien,
            'maphong' => $maphong,
            'ngaybatdau' => $ngaybatdau,
            'ngayketthuc' => $ngayketthuc,
            'trangthai' => 'Chờ duyệt',
            'ngaytao' => date('Y-m-d')
        ];
        
        if ($this->contractModel->create($data)) {
            Session::flash('success', 'Đăng ký thành công! Vui lòng chờ ban quản lý duyệt');
        } else {
            Session::flash('error', 'Lỗi khi đăng ký');
        }
        
        return $this->redirect('/student/contracts');
    }
}
