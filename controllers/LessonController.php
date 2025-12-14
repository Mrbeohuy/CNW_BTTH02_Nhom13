<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Progress.php';
require_once __DIR__ . '/../models/Material.php';

class LessonController extends Controller {

    // GET: /lesson/detail/{id}
    public function detail($id = null) {
        Auth::requireRole([0]);

        if ($id === null || !is_numeric($id)) {
            die("Lesson ID không hợp lệ");
        }

        $lessonModel = new Lesson();
        $lesson = $lessonModel->getById((int)$id);

        if (!$lesson) {
            die("Không tìm thấy bài học");
        }

        // Kiểm tra học viên đã đăng ký khóa học chứa bài học này
        require_once __DIR__ . '/../models/Enrollment.php';
        $enrollmentModel = new Enrollment();
        if (!$enrollmentModel->isEnrolled((int)$lesson['course_id'], (int)Auth::user()['id'])) {
            die("Bạn chưa đăng ký khóa học này");
        }

        $progressModel = new Progress();
        $isCompleted = $progressModel->isCompleted(
            (int)Auth::user()['id'],
            (int)$lesson['id']
        );

        $materialModel = new Material();
        $materials = $materialModel->getByLessonId((int)$id);

        // ⚠️ GỌI HÀM view() CỦA CONTROLLER CHA
        parent::view('lessons/view', [
            'lesson' => $lesson,
            'isCompleted' => $isCompleted,
            'materials' => $materials
        ]);
    }

    // POST: /lesson/complete/{id}
    public function complete($id = null) {
        Auth::requireRole([0]);

        if ($id === null || !is_numeric($id)) {
            die("Lesson ID không hợp lệ");
        }

        $lessonModel = new Lesson();
        $lesson = $lessonModel->getById((int)$id);

        if (!$lesson) {
            die("Không tìm thấy bài học");
        }

        $studentId = (int)Auth::user()['id'];
        $courseId  = (int)$lesson['course_id'];
        $lessonId  = (int)$lesson['id'];

        $progressModel = new Progress();
        $progressModel->markCompleted($studentId, $courseId, $lessonId);

        $total = $lessonModel->countByCourseId($courseId);
        $done  = $progressModel->countCompletedInCourse($studentId, $courseId);
        $percent = ($total <= 0) ? 0 : (int)floor(($done / $total) * 100);

        $progressModel->updateEnrollmentProgress($studentId, $courseId, $percent);

        $this->redirect("/lesson/detail/$lessonId");
    }
}
