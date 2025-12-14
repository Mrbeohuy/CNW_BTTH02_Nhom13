<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Progress.php';

class StudentController extends Controller {
    public function dashboard() {
        Auth::requireRole([0]);
        $this->view('student/dashboard', []);
    }

    public function courseProgress($courseId = null) {
        Auth::requireRole([0]); // Chỉ học viên

        if ($courseId === null || !is_numeric($courseId)) {
            die("Course ID không hợp lệ");
        }

        $courseModel = new Course();
        $course = $courseModel->getById((int)$courseId);

        if (!$course) {
            die("Không tìm thấy khóa học");
        }

        // Kiểm tra học viên đã đăng ký khóa học này chưa
        require_once __DIR__ . '/../models/Enrollment.php';
        $enrollmentModel = new Enrollment();
        if (!$enrollmentModel->isEnrolled((int)$courseId, (int)Auth::user()['id'])) {
            die("Bạn chưa đăng ký khóa học này");
        }

        $lessonModel = new Lesson();
        $lessons = $lessonModel->getByCourseId((int)$courseId);

        $progressModel = new Progress();
        $completedLessons = [];
        foreach ($lessons as $lesson) {
            $completedLessons[$lesson['id']] = $progressModel->isCompleted((int)Auth::user()['id'], (int)$lesson['id']);
        }

        $this->view('student/course_progress', [
            'course' => $course,
            'lessons' => $lessons,
            'completedLessons' => $completedLessons
        ]);
    }
}
