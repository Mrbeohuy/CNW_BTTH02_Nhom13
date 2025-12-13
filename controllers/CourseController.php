<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Lesson.php';

class CourseController extends Controller {

    public function index() {
        $keyword = $_GET['keyword'] ?? '';
        $categoryId = $_GET['category_id'] ?? null;

        $courseModel = new Course();
        $categoryModel = new Category();

        $courses = $courseModel->getAll($keyword, $categoryId);
        $categories = $categoryModel->getAll();

        $this->view('courses/index', [
            'courses' => $courses,
            'categories' => $categories,
            'keyword' => $keyword,
            'categoryId' => $categoryId
        ]);
    }

    public function detail($id = null) {
        // 1) kiểm tra id hợp lệ
        if ($id === null || !is_numeric($id)) {
            die("ID khóa học không hợp lệ");
        }

        // 2) lấy dữ liệu theo id
        $courseModel = new Course();
        $course = $courseModel->getById((int)$id);

        // 3) nếu không có course thì báo
        if (!$course) {
            die("Không tìm thấy khóa học");
        }

        // ===== CHẶNG 4: lấy danh sách bài học theo course_id =====
        $lessonModel = new Lesson();
        $lessons = $lessonModel->getByCourseId((int)$id);

        // ===== CHẶNG 3: kiểm tra đã đăng ký chưa (chỉ áp dụng cho học viên đăng nhập) =====
        $isEnrolled = false;
        if (Auth::check() && (int)Auth::user()['role'] === 0) {
            $enrollmentModel = new Enrollment();
            $isEnrolled = $enrollmentModel->isEnrolled((int)$id, (int)Auth::user()['id']);
        }

        // 4) render view chi tiết
        $this->view('courses/detail', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'lessons' => $lessons
        ]);
    }
}
