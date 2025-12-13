<?php
require_once __DIR__ . '/../core/Model.php';

class Lesson extends Model {

    public function getByCourseId(int $courseId) {
        $sql = "SELECT * FROM lessons WHERE course_id = ? ORDER BY `order` ASC, id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id) {
        $sql = "SELECT * FROM lessons WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $sql = "INSERT INTO lessons (course_id, title, content, video_url, `order`, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            (int)$data['course_id'],
            $data['title'],
            $data['content'],
            $data['video_url'],
            (int)$data['order'],
        ]);
    }

    public function update(int $id, array $data) {
        $sql = "UPDATE lessons
                SET title = ?, content = ?, video_url = ?, `order` = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['content'],
            $data['video_url'],
            (int)$data['order'],
            $id
        ]);
    }

    public function delete($lessonId) {
    $this->conn->beginTransaction();
    try {
        // xóa progress của bài học
        $stmt = $this->conn->prepare("DELETE FROM lesson_progress WHERE lesson_id = ?");
        $stmt->execute([$lessonId]);

        // nếu có bảng materials liên kết lesson_id thì xóa thêm
        // $stmt = $this->conn->prepare("DELETE FROM materials WHERE lesson_id = ?");
        // $stmt->execute([$lessonId]);

        // xóa bài học
        $stmt = $this->conn->prepare("DELETE FROM lessons WHERE id = ?");
        $stmt->execute([$lessonId]);

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollBack();
        throw $e;
    }
}
public function countByCourseId(int $courseId): int {
    $stmt = $this->conn->prepare("SELECT COUNT(*) FROM lessons WHERE course_id = ?");
    $stmt->execute([$courseId]);
    return (int)$stmt->fetchColumn();
}


}
