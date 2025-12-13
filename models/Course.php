<?php
require_once __DIR__ . '/../core/Model.php';

class Course extends Model
{
    public function deleteCourseAndLessons(int $courseId): bool {
    try {
        $this->conn->beginTransaction();

        // xoá lessons trước (vì lessons FK -> courses)
        $stmt1 = $this->conn->prepare("DELETE FROM lessons WHERE course_id = ?");
        $stmt1->execute([$courseId]);

        // rồi xoá course
        $stmt2 = $this->conn->prepare("DELETE FROM courses WHERE id = ?");
        $stmt2->execute([$courseId]);

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollBack();
        throw $e;
    }
}

    public function create($data)
    {
        $sql = "INSERT INTO courses 
                (category_id, instructor_id, title, description, price, level, duration_weeks, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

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

   public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = ?");
    return $stmt->execute([$id]);
}



    // CHẶNG 6: GIẢNG VIÊN XEM KHÓA CỦA MÌNH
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

    public function getAll($keyword = '', $categoryId = null)
    {
        $sql = "
            SELECT c.*, ca.name AS category_name, u.fullname AS instructor_name
            FROM courses c
            JOIN categories ca ON c.category_id = ca.id
            JOIN users u ON c.instructor_id = u.id
            WHERE 1=1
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
            WHERE c.id = :id
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
