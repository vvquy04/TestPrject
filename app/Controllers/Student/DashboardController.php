<?php
namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Models\Contract;
use App\Models\Invoice;
use App\Helpers\Session;

/**
 * Student Dashboard Controller
 */
class DashboardController extends BaseController
{
    private $studentModel;
    private $contractModel;
    private $invoiceModel;
    
    public function __construct()
    {
        $this->studentModel = new Student();
        $this->contractModel = new Contract();
        $this->invoiceModel = new Invoice();
    }
    
    /**
     * Display student dashboard
     */
    public function index()
    {
        $masinhvien = Session::get('user_id');
        
        // Get student info
        $student = $this->studentModel->getStudentInfo($masinhvien);
        
        // Get active contract
        $contract = $this->contractModel->getActiveContract($masinhvien);
        
        // Get unpaid invoices
        $unpaidInvoices = $this->invoiceModel->getUnpaidInvoices($masinhvien);
        
        // Get recent invoices
        $recentInvoices = array_slice(
            $this->invoiceModel->getInvoicesByStudent($masinhvien), 
            0, 5
        );
        
        return $this->loadView('student/dashboard', [
            'student' => $student,
            'contract' => $contract,
            'unpaidInvoices' => $unpaidInvoices,
            'recentInvoices' => $recentInvoices,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'student');
    }
}
