<?php
require_once __DIR__ . '/../core/Model.php';

class Category extends Model {

    public function getAll() {
        $sql = "SELECT * FROM categories";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
