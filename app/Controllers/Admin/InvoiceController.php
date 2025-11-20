<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Invoice;
use App\Models\Contract;
use App\Helpers\Session;

/**
 * Invoice Controller
 * Manages invoices and payments (admin)
 */
class InvoiceController extends BaseController
{
    private $invoiceModel;
    private $contractModel;
    
    public function __construct()
    {
        $this->invoiceModel = new Invoice();
        $this->contractModel = new Contract();
    }
    
    /**
     * Display list of invoices
     */
    public function index()
    {
        $status = $this->input('status', 'all');
        
        if ($status == 'all') {
            $invoices = $this->invoiceModel->getAllWithDetails();
        } elseif ($status == 'unpaid') {
            $invoices = $this->invoiceModel->getUnpaidInvoices();
        } else {
            $invoices = $this->invoiceModel->getInvoicesByStatus($status);
        }
        
        return $this->loadView('admin/invoices/index', [
            'invoices' => $invoices,
            'currentStatus' => $status,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Show create invoice form
     */
    public function create()
    {
        $activeContracts = $this->contractModel->getContractsByStatus('Hiệu lực');
        
        return $this->loadView('admin/invoices/create', [
            'contracts' => $activeContracts
        ], 'admin');
    }
    
    /**
     * Store new invoice
     */
    public function store()
    {
        $mahopdong = $this->input('mahopdong');
        $thang = (int)$this->input('thang');
        $nam = (int)$this->input('nam');
        
        // Get contract
        $contract = $this->contractModel->getContractWithDetails($mahopdong);
        
        if (!$contract) {
            Session::flash('error', 'Không tìm thấy hợp đồng');
            return $this->redirect('/admin/invoices/create');
        }
        
        if ($contract['trangthai'] != 'Hiệu lực') {
            Session::flash('error', 'Hợp đồng không còn hiệu lực');
            return $this->redirect('/admin/invoices/create');
        }
        
        // Check if invoice already exists for this student in this month
        if ($this->invoiceModel->checkInvoiceExists($contract['masinhvien'], $thang, $nam)) {
            Session::flash('error', 'Hóa đơn tháng này đã tồn tại');
            return $this->redirect('/admin/invoices/create');
        }
        
        // Generate invoice ID
        $mahoadon = $this->invoiceModel->generateInvoiceId();
        
        // Calculate payment deadline (end of month)
        $hanthanhtoan = date('Y-m-t', strtotime("$nam-$thang-01"));
        
        $data = [
            'mahoadon' => $mahoadon,
            'masinhvien' => $contract['masinhvien'],
            'maquanly' => Session::get('mataikhoan'),
            'tongtien' => $contract['giathue'],
            'ngaytao' => date('Y-m-d'),
            'hanthanhtoan' => $hanthanhtoan,
            'trangthaithanhtoan' => 'Chưa thanh toán'
        ];
        
        if ($this->invoiceModel->create($data)) {
            Session::flash('success', 'Tạo hóa đơn thành công');
        } else {
            Session::flash('error', 'Lỗi khi tạo hóa đơn');
        }
        
        return $this->redirect('/admin/invoices');
    }
    
    /**
     * Mark invoice as paid
     */
    public function markPaid($id)
    {
        $invoice = $this->invoiceModel->find($id);
        
        if (!$invoice) {
            Session::flash('error', 'Không tìm thấy hóa đơn');
            return $this->redirect('/admin/invoices');
        }
        
        if ($invoice['trangthaithanhtoan'] == 'Đã thanh toán') {
            Session::flash('error', 'Hóa đơn đã được thanh toán');
            return $this->redirect('/admin/invoices');
        }
        
        if ($this->invoiceModel->markAsPaid($id)) {
            Session::flash('success', 'Đã xác nhận thanh toán hóa đơn');
        } else {
            Session::flash('error', 'Lỗi khi cập nhật hóa đơn');
        }
        
        return $this->redirect('/admin/invoices');
    }
    
    /**
     * Delete invoice
     */
    public function destroy($id)
    {
        $invoice = $this->invoiceModel->find($id);
        
        if (!$invoice) {
            Session::flash('error', 'Không tìm thấy hóa đơn');
            return $this->redirect('/admin/invoices');
        }
        
        if ($invoice['trangthaithanhtoan'] == 'Đã thanh toán') {
            Session::flash('error', 'Không thể xóa hóa đơn đã thanh toán');
            return $this->redirect('/admin/invoices');
        }
        
        if ($this->invoiceModel->delete($id)) {
            Session::flash('success', 'Xóa hóa đơn thành công');
        } else {
            Session::flash('error', 'Lỗi khi xóa hóa đơn');
        }
        
        return $this->redirect('/admin/invoices');
    }
}
