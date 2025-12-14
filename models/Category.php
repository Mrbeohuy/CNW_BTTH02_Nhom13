<?php
require_once __DIR__ . '/../core/Model.php';

class Category extends Model {

    public function getAll() {
        $sql = "SELECT * FROM categories";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- [MỚI] Thêm danh mục ---
    public function create($name) {
        $stmt = $this->conn->prepare("INSERT INTO categories (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    // --- [MỚI] Xóa danh mục ---
    public function delete($id) {
        // Chỉ xóa được nếu chưa có khóa học nào dùng danh mục này
        // Để đơn giản, ta dùng try-catch, nếu lỗi FK thì báo về controller
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = ?");
        try {
            return $stmt->execute([$id]);
        } catch(Exception $e) {
            return false; 
        }
    }
}