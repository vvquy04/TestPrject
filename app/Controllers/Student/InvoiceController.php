<?php
namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Invoice;
use App\Helpers\Session;

/**
 * Student Invoice Controller
 */
class InvoiceController extends BaseController
{
    private $invoiceModel;
    
    public function __construct()
    {
        $this->invoiceModel = new Invoice();
    }
    
    /**
     * Display student invoices
     */
    public function index()
    {
        $masinhvien = Session::get('user_id');
        $invoices = $this->invoiceModel->getInvoicesByStudent($masinhvien);
        
        return $this->loadView('student/invoices/index', [
            'invoices' => $invoices,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'student');
    }
}
