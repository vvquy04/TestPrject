<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Room;
use App\Models\Student;
use App\Models\Contract;
use App\Models\Invoice;
use App\Helpers\Session;

/**
 * Dashboard Controller
 * Admin dashboard with statistics
 */
class DashboardController extends BaseController
{
    private $roomModel;
    private $studentModel;
    private $contractModel;
    private $invoiceModel;
    
    public function __construct()
    {
        $this->roomModel = new Room();
        $this->studentModel = new Student();
        $this->contractModel = new Contract();
        $this->invoiceModel = new Invoice();
    }
    
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Get statistics
        $stats = $this->getStatistics();
        
        // Get recent data
        $recentContracts = $this->contractModel->getRecentContracts(5);
        $expiringContracts = $this->contractModel->getExpiringSoon(30);
        $unpaidInvoices = $this->invoiceModel->getUnpaidInvoices();
        
        return $this->loadView('admin/dashboard', [
            'stats' => $stats,
            'recentContracts' => $recentContracts,
            'expiringContracts' => $expiringContracts,
            'unpaidInvoices' => $unpaidInvoices,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'admin');
    }
    
    /**
     * Get dashboard statistics
     */
    private function getStatistics()
    {
        $roomStats = $this->roomModel->getRoomStats();
        $totalRevenue = $this->invoiceModel->getTotalRevenue();
        $monthlyRevenue = $this->invoiceModel->getMonthlyRevenue();
        
        // Count active students (students with active contracts)
        $activeStudents = $this->contractModel->countActiveStudents();
        
        // Count pending contracts
        $pendingContracts = count($this->contractModel->getContractsByStatus('Chờ duyệt'));
        
        return [
            'total_rooms' => $roomStats['total'] ?? 0,
            'available_rooms' => $roomStats['available'] ?? 0,
            'occupied_rooms' => $roomStats['occupied'] ?? 0,
            'full_rooms' => $roomStats['full'] ?? 0,
            'active_students' => $activeStudents,
            'pending_contracts' => $pendingContracts,
            'total_revenue' => $totalRevenue,
            'monthly_revenue' => $monthlyRevenue,
            'occupancy_rate' => $roomStats['occupancy_rate'] ?? 0
        ];
    }
}
