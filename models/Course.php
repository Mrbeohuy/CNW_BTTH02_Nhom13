<?php
require_once __DIR__ . '/../core/Model.php';

class Course extends Model
{
    // (Code cũ) Xóa khóa học và bài học
    public function deleteCourseAndLessons(int $courseId): bool {
        try {
            $this->conn->beginTransaction();
            $stmt1 = $this->conn->prepare("DELETE FROM lessons WHERE course_id = ?");
            $stmt1->execute([$courseId]);
            $stmt2 = $this->conn->prepare("DELETE FROM courses WHERE id = ?");
            $stmt2->execute([$courseId]);
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // (Code cũ) Tạo khóa học (Mặc định status là pending)
    public function create($data)
    {
        $sql = "INSERT INTO courses 
                (category_id, instructor_id, title, description, price, level, duration_weeks, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            (int)$data['category_id'],
            (int)$data['instructor_id'],
            $data['title'],
            $data['description'],
            (int)$data['price'],
            $data['level'],
            (int)$data['duration_weeks'],
        ]);
    }

    // (Code cũ) Cập nhật khóa học
    public function update($id, $data)
    {
        $sql = "UPDATE courses
                SET category_id = ?, title = ?, description = ?, price = ?, level = ?, duration_weeks = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            (int)$data['category_id'],
            $data['title'],
            $data['description'],
            (int)$data['price'],
            $data['level'],
            (int)$data['duration_weeks'],
            (int)$id
        ]);
    }

    // (Code cũ) Lấy danh sách khóa của giảng viên
    public function getByInstructorId($instructorId)
    {
        $sql = "SELECT c.*, cat.name AS category_name
                FROM courses c
                LEFT JOIN categories cat ON cat.id = c.category_id
                WHERE c.instructor_id = ?
                ORDER BY c.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([(int)$instructorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- [CẬP NHẬT] Lấy danh sách khóa học hiển thị cho Học viên (Chỉ lấy approved) ---
    public function getAll($keyword = '', $categoryId = null)
    {
        $sql = "
            SELECT c.*, ca.name AS category_name, u.fullname AS instructor_name
            FROM courses c
            JOIN categories ca ON c.category_id = ca.id
            JOIN users u ON c.instructor_id = u.id
            WHERE c.status = 'approved' 
        ";

        $params = [];
        if ($keyword !== '') {
            $sql .= " AND c.title LIKE :kw ";
            $params['kw'] = '%' . $keyword . '%';
        }
        if (!empty($categoryId)) {
            $sql .= " AND c.category_id = :cat ";
            $params['cat'] = (int)$categoryId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id)
    {
        $sql = "
            SELECT c.*, ca.name AS category_name, u.fullname AS instructor_name
            FROM courses c
            JOIN categories ca ON c.category_id = ca.id
            JOIN users u ON c.instructor_id = u.id
            WHERE c.id = :id LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- [MỚI] CHO ADMIN: Lấy danh sách chờ duyệt ---
    public function getPendingCourses() {
        $sql = "SELECT c.*, u.fullname as instructor_name 
                FROM courses c 
                JOIN users u ON c.instructor_id = u.id 
                WHERE c.status = 'pending'";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- [MỚI] CHO ADMIN: Duyệt khóa học ---
    public function approve($id) {
        $stmt = $this->conn->prepare("UPDATE courses SET status = 'approved' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // --- [MỚI] CHO ADMIN: Đếm tổng số khóa ---
    public function countAll() {
        return $this->conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    }
}