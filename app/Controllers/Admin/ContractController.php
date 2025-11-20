<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Contract;
use App\Models\Room;
use App\Models\Invoice;
use App\Helpers\Session;

/**
 * Contract Controller
 * Manages student contracts (admin)
 */
class ContractController extends BaseController
{
    private $contractModel;
    private $roomModel;
    private $invoiceModel;
    
    public function __construct()
    {
        $this->contractModel = new Contract();
        $this->roomModel = new Room();
        $this->invoiceModel = new Invoice();
    }
    
    /**
     * Display list of contracts
     */
    public function index()
    {
        $status = $this->input('status', 'all');
        
        if ($status == 'all') {
            $contracts = $this->contractModel->getAllWithDetails();
        } else {
            $contracts = $this->contractModel->getContractsByStatus($status);
        }
        
        return $this->loadView('admin/contracts/index', [
            'contracts' => $contracts,
            'currentStatus' => $status,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Show contract details
     */
    public function show($id)
    {
        $contract = $this->contractModel->getContractWithDetails($id);
        
        if (!$contract) {
            Session::flash('error', 'Không tìm thấy hợp đồng');
            return $this->redirect('/admin/contracts');
        }
        
        return $this->loadView('admin/contracts/show', ['contract' => $contract], 'admin');
    }
    
    /**
     * Approve contract
     */
    public function approve($id)
    {
        $contract = $this->contractModel->find($id);
        
        if (!$contract) {
            Session::flash('error', 'Không tìm thấy hợp đồng');
            return $this->redirect('/admin/contracts');
        }
        
        if ($contract['trangthai'] != 'Chờ duyệt') {
            Session::flash('error', 'Hợp đồng không ở trạng thái chờ duyệt');
            return $this->redirect('/admin/contracts');
        }
        
        // Check room availability
        if (!$this->contractModel->checkRoomAvailability($contract['maphong'])) {
            Session::flash('error', 'Phòng đã đầy, không thể duyệt hợp đồng');
            return $this->redirect('/admin/contracts');
        }
        
        // Begin transaction
        $this->contractModel->beginTransaction();
        
        try {
            // Update contract status
            $this->contractModel->update($id, ['trangthai' => 'Hiệu lực']);
            
            // Update room occupancy
            $this->roomModel->updateOccupancy($contract['maphong'], 1);
            
            // Create invoice for first month
            $room = $this->roomModel->find($contract['maphong']);
            $this->invoiceModel->create([
                'masinhvien' => $contract['masinhvien'],
                'mahopdong' => $id,
                'thang' => date('n'),
                'nam' => date('Y'),
                'tongtien' => $room['giathue'],
                'ngaytao' => date('Y-m-d'),
                'trangthai' => 'Chưa thanh toán'
            ]);
            
            $this->contractModel->commit();
            Session::flash('success', 'Duyệt hợp đồng thành công');
            
        } catch (\Exception $e) {
            $this->contractModel->rollback();
            Session::flash('error', 'Lỗi khi duyệt hợp đồng: ' . $e->getMessage());
        }
        
        return $this->redirect('/admin/contracts');
    }
    
    /**
     * Reject contract
     */
    public function reject($id)
    {
        $contract = $this->contractModel->find($id);
        
        if (!$contract) {
            Session::flash('error', 'Không tìm thấy hợp đồng');
            return $this->redirect('/admin/contracts');
        }
        
        if ($contract['trangthai'] != 'Chờ duyệt') {
            Session::flash('error', 'Hợp đồng không ở trạng thái chờ duyệt');
            return $this->redirect('/admin/contracts');
        }
        
        $lydotuchoi = $this->input('lydotuchoi', 'Không đủ điều kiện');
        
        if ($this->contractModel->update($id, [
            'trangthai' => 'Bị từ chối',
            'ghichu' => $lydotuchoi
        ])) {
            Session::flash('success', 'Từ chối hợp đồng thành công');
        } else {
            Session::flash('error', 'Lỗi khi từ chối hợp đồng');
        }
        
        return $this->redirect('/admin/contracts');
    }
    
    /**
     * Terminate contract
     */
    public function terminate($id)
    {
        $contract = $this->contractModel->find($id);
        
        if (!$contract) {
            Session::flash('error', 'Không tìm thấy hợp đồng');
            return $this->redirect('/admin/contracts');
        }
        
        if ($contract['trangthai'] != 'Hiệu lực') {
            Session::flash('error', 'Chỉ có thể chấm dứt hợp đồng đang hiệu lực');
            return $this->redirect('/admin/contracts');
        }
        
        // Begin transaction
        $this->contractModel->beginTransaction();
        
        try {
            // Update contract status
            $this->contractModel->update($id, [
                'trangthai' => 'Hết hạn',
                'ngayketthuc' => date('Y-m-d')
            ]);
            
            // Update room occupancy (decrease by 1)
            $this->roomModel->updateOccupancy($contract['maphong'], -1);
            
            $this->contractModel->commit();
            Session::flash('success', 'Chấm dứt hợp đồng thành công');
            
        } catch (\Exception $e) {
            $this->contractModel->rollback();
            Session::flash('error', 'Lỗi khi chấm dứt hợp đồng: ' . $e->getMessage());
        }
        
        return $this->redirect('/admin/contracts');
    }
}
