<?php
namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Student;
use App\Helpers\Session;

/**
 * Student Profile Controller
 */
class ProfileController extends BaseController
{
    private $studentModel;
    
    public function __construct()
    {
        $this->studentModel = new Student();
    }
    
    /**
     * Display student profile
     */
    public function index()
    {
        $masinhvien = Session::get('user_id');
        $student = $this->studentModel->getStudentInfo($masinhvien);
        
        if (!$student) {
            Session::flash('error', 'Không tìm thấy thông tin sinh viên');
            return $this->redirect('/student/dashboard');
        }
        
        return $this->loadView('student/profile', [
            'student' => $student,
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error')
        ], 'student');
    }
    
    /**
     * Update student profile
     */
    public function update()
    {
        $masinhvien = Session::get('user_id');
        
        $data = [
            'sdt' => trim($this->input('sdt')),
            'email' => trim($this->input('email')),
            'diachi' => trim($this->input('diachi'))
        ];
        
        if ($this->studentModel->update($masinhvien, $data)) {
            Session::flash('success', 'Cập nhật thông tin thành công');
        } else {
            Session::flash('error', 'Lỗi khi cập nhật thông tin');
        }
        
        return $this->redirect('/student/profile');
    }
}
