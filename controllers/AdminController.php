<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Category.php';

class AdminController extends Controller {

    public function __construct() {
        // Bảo vệ: Chỉ Admin (role=2) mới vào được các hàm này
        // Nếu Auth::requireRole chưa gọi trong constructor cha, ta gọi ở đây
        // Nhưng tốt nhất nên gọi trong từng action hoặc đảm bảo Router xử lý
    }

    // 1. DASHBOARD & THỐNG KÊ
    public function dashboard() {
        Auth::requireRole([2]);
        
        $userModel = new User();
        $courseModel = new Course();
        
        $stats = [
            'users_count' => count($userModel->getAllUsers()),
            'courses_count' => $courseModel->countAll(),
            'pending_count' => count($courseModel->getPendingCourses())
        ];

        $this->view('admin/dashboard', ['stats' => $stats]);
    }

    // 2. QUẢN LÝ NGƯỜI DÙNG
    public function users() {
        Auth::requireRole([2]);
        $userModel = new User();
        $users = $userModel->getAllUsers();
        $this->view('admin/users', ['users' => $users]);
    }

    public function toggleUser($id = null) {
        Auth::requireRole([2]);
        if ($id) {
            $userModel = new User();
            $userModel->toggleStatus((int)$id);
        }
        $this->redirect('/admin/users');
    }

    // 3. QUẢN LÝ DANH MỤC
    public function categories() {
        Auth::requireRole([2]);
        $catModel = new Category();
        $cats = $catModel->getAll();
        $this->view('admin/categories', ['categories' => $cats]);
    }

    public function storeCategory() {
        Auth::requireRole([2]);
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $catModel = new Category();
            $catModel->create($name);
        }
        $this->redirect('/admin/categories');
    }

    public function deleteCategory($id = null) {
        Auth::requireRole([2]);
        if ($id) {
            $catModel = new Category();
            if (!$catModel->delete((int)$id)) {
                // Có thể set flash message lỗi ở đây nếu muốn
                // $_SESSION['flash_error'] = "Không thể xóa danh mục đang có khóa học!";
            }
        }
        $this->redirect('/admin/categories');
    }

    // 4. DUYỆT KHÓA HỌC
    public function pendingCourses() {
        Auth::requireRole([2]);
        $courseModel = new Course();
        $courses = $courseModel->getPendingCourses();
        $this->view('admin/pending_courses', ['courses' => $courses]);
    }

    public function approveCourse($id = null) {
        Auth::requireRole([2]);
        if ($id) {
            $courseModel = new Course();
            $courseModel->approve((int)$id);
        }
        $this->redirect('/admin/dashboard');
    }
}