<?php
require_once __DIR__ . '/../core/Model.php';

class Material extends Model {
    public function getByLessonId(int $lessonId): array {
        $sql = "SELECT * FROM materials WHERE lesson_id = ? ORDER BY uploaded_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$lessonId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}