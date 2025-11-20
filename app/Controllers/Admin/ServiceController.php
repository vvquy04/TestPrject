<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Service;
use App\Helpers\Session;

/**
 * Service Controller
 * Manages dormitory services (admin)
 */
class ServiceController extends BaseController
{
    private $serviceModel;
    
    public function __construct()
    {
        $this->serviceModel = new Service();
    }
    
    /**
     * Display list of services
     */
    public function index()
    {
        $services = $this->serviceModel->all();
        
        return $this->loadView('admin/services/index', [
            'services' => $services,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Show create service form
     */
    public function create()
    {
        return $this->loadView('admin/services/create', [], 'admin');
    }
    
    /**
     * Store new service
     */
    public function store()
    {
        $data = [
            'tendichvu' => trim($this->input('tendichvu')),
            'mota' => trim($this->input('mota')),
            'giadichvu' => (float)$this->input('giadichvu'),
            'trangthai' => $this->input('trangthai', 'Hoạt động')
        ];
        
        // Validate
        if (empty($data['tendichvu'])) {
            Session::flash('error', 'Tên dịch vụ không được để trống');
            return $this->redirect('/admin/services/create');
        }
        
        if ($data['giadichvu'] < 0) {
            Session::flash('error', 'Đơn giá không được âm');
            return $this->redirect('/admin/services/create');
        }
        
        // Create service
        if ($this->serviceModel->create($data)) {
            Session::flash('success', 'Thêm dịch vụ thành công');
        } else {
            Session::flash('error', 'Lỗi khi thêm dịch vụ');
        }
        
        return $this->redirect('/admin/services');
    }
    
    /**
     * Show edit service form
     */
    public function edit($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            Session::flash('error', 'Không tìm thấy dịch vụ');
            return $this->redirect('/admin/services');
        }
        
        return $this->loadView('admin/services/edit', ['service' => $service], 'admin');
    }
    
    /**
     * Update service
     */
    public function update($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            Session::flash('error', 'Không tìm thấy dịch vụ');
            return $this->redirect('/admin/services');
        }
        
        $data = [
            'tendichvu' => trim($this->input('tendichvu')),
            'mota' => trim($this->input('mota')),
            'giadichvu' => (float)$this->input('giadichvu'),
            'trangthai' => $this->input('trangthai')
        ];
        
        // Validate
        if (empty($data['tendichvu'])) {
            Session::flash('error', 'Tên dịch vụ không được để trống');
            return $this->redirect('/admin/services/' . $id . '/edit');
        }
        
        if ($data['giadichvu'] < 0) {
            Session::flash('error', 'Đơn giá không được âm');
            return $this->redirect('/admin/services/' . $id . '/edit');
        }
        
        // Update service
        if ($this->serviceModel->update($id, $data)) {
            Session::flash('success', 'Cập nhật dịch vụ thành công');
        } else {
            Session::flash('error', 'Lỗi khi cập nhật dịch vụ');
        }
        
        return $this->redirect('/admin/services');
    }
    
    /**
     * Delete service
     */
    public function destroy($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            Session::flash('error', 'Không tìm thấy dịch vụ');
            return $this->redirect('/admin/services');
        }
        
        // Delete service
        if ($this->serviceModel->delete($id)) {
            Session::flash('success', 'Xóa dịch vụ thành công');
        } else {
            Session::flash('error', 'Lỗi khi xóa dịch vụ');
        }
        
        return $this->redirect('/admin/services');
    }
    
    /**
     * Toggle service status
     */
    public function toggleStatus($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            return $this->json(['success' => false, 'message' => 'Không tìm thấy dịch vụ']);
        }
        
        $newStatus = $service['trangthai'] == 'Hoạt động' ? 'Ngừng hoạt động' : 'Hoạt động';
        
        if ($this->serviceModel->update($id, ['trangthai' => $newStatus])) {
            return $this->json(['success' => true, 'status' => $newStatus]);
        }
        
        return $this->json(['success' => false, 'message' => 'Lỗi khi cập nhật']);
    }
}
