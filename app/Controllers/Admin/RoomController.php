<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Room;
use App\Helpers\Session;

/**
 * Room Controller
 * Manages dormitory rooms (admin)
 */
class RoomController extends BaseController
{
    private $roomModel;
    
    public function __construct()
    {
        $this->roomModel = new Room();
    }
    
    /**
     * Display list of rooms
     */
    public function index()
    {
        $rooms = $this->roomModel->all();
        
        return $this->loadView('admin/rooms/index', [
            'rooms' => $rooms,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Show create room form
     */
    public function create()
    {
        return $this->loadView('admin/rooms/create', [], 'admin');
    }
    
    /**
     * Store new room
     */
    public function store()
    {
        $data = [
            'maphong' => $this->roomModel->generateRoomId(),
            'sophong' => trim($this->input('sophong')),
            'succhua' => (int)$this->input('succhua'),
            'loaiphong' => trim($this->input('loaiphong')),
            'giathue' => (float)$this->input('giathue'),
            'sothanhvienhientai' => 0
        ];
        
        // Validate
        if (empty($data['sophong'])) {
            Session::flash('error', 'Số phòng không được để trống');
            return $this->redirect('/admin/rooms/create');
        }
        
        if ($data['succhua'] <= 0) {
            Session::flash('error', 'Sức chứa phải lớn hơn 0');
            return $this->redirect('/admin/rooms/create');
        }
        
        if ($data['giathue'] < 0) {
            Session::flash('error', 'Giá thuê không được âm');
            return $this->redirect('/admin/rooms/create');
        }
        
        // Check if room number exists
        if ($this->roomModel->findBy('sophong', $data['sophong'])) {
            Session::flash('error', 'Số phòng đã tồn tại');
            return $this->redirect('/admin/rooms/create');
        }
        
        // Create room
        if ($this->roomModel->create($data)) {
            Session::flash('success', 'Thêm phòng thành công');
        } else {
            Session::flash('error', 'Lỗi khi thêm phòng');
        }
        
        return $this->redirect('/admin/rooms');
    }
    
    /**
     * Show edit room form
     */
    public function edit($id)
    {
        $room = $this->roomModel->find($id);
        
        if (!$room) {
            Session::flash('error', 'Không tìm thấy phòng');
            return $this->redirect('/admin/rooms');
        }
        
        return $this->loadView('admin/rooms/edit', ['room' => $room], 'admin');
    }
    
    /**
     * Update room
     */
    public function update($id)
    {
        $room = $this->roomModel->find($id);
        
        if (!$room) {
            Session::flash('error', 'Không tìm thấy phòng');
            return $this->redirect('/admin/rooms');
        }
        
        $data = [
            'sophong' => trim($this->input('sophong')),
            'succhua' => (int)$this->input('succhua'),
            'loaiphong' => trim($this->input('loaiphong')),
            'giathue' => (float)$this->input('giathue')
        ];
        
        // Validate
        if (empty($data['sophong'])) {
            Session::flash('error', 'Số phòng không được để trống');
            return $this->redirect('/admin/rooms/' . $id . '/edit');
        }
        
        if ($data['succhua'] <= 0) {
            Session::flash('error', 'Sức chứa phải lớn hơn 0');
            return $this->redirect('/admin/rooms/' . $id . '/edit');
        }
        
        // Check if new capacity is less than current occupancy
        if ($data['succhua'] < $room['sothanhvienhientai']) {
            Session::flash('error', 'Sức chứa không được nhỏ hơn số thành viên hiện tại (' . $room['sothanhvienhientai'] . ')');
            return $this->redirect('/admin/rooms/' . $id . '/edit');
        }
        
        // Update room
        if ($this->roomModel->update($id, $data)) {
            Session::flash('success', 'Cập nhật phòng thành công');
        } else {
            Session::flash('error', 'Lỗi khi cập nhật phòng');
        }
        
        return $this->redirect('/admin/rooms');
    }
    
    /**
     * Delete room
     */
    public function destroy($id)
    {
        $room = $this->roomModel->find($id);
        
        if (!$room) {
            Session::flash('error', 'Không tìm thấy phòng');
            return $this->redirect('/admin/rooms');
        }
        
        // Check if room has students
        if ($room['sothanhvienhientai'] > 0) {
            Session::flash('error', 'Không thể xóa phòng đang có sinh viên');
            return $this->redirect('/admin/rooms');
        }
        
        // Delete room
        if ($this->roomModel->delete($id)) {
            Session::flash('success', 'Xóa phòng thành công');
        } else {
            Session::flash('error', 'Lỗi khi xóa phòng');
        }
        
        return $this->redirect('/admin/rooms');
    }
}
