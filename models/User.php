<?php
require_once __DIR__ . '/../core/Model.php';

class User extends Model {

    // (Code cũ) Tìm user để login
    public function findByEmail(string $email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // (Code cũ) Kiểm tra username tồn tại
    public function findByUsername(string $username) {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // (Code cũ) Tạo user mới
    public function create(array $data) {
        $sql = "INSERT INTO users (username, email, password, fullname, role, status)
                VALUES (:username, :email, :password, :fullname, :role, 'active')";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'fullname' => $data['fullname'],
            'role' => $data['role'],
        ]);
    }

    // --- [MỚI] CHO ADMIN: Lấy danh sách user (trừ admin) ---
    public function getAllUsers() {
        $sql = "SELECT * FROM users WHERE role != 2 ORDER BY created_at DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- [MỚI] CHO ADMIN: Đổi trạng thái active/banned ---
    public function toggleStatus($id) {
        // Lấy trạng thái hiện tại
        $stmt = $this->conn->prepare("SELECT status FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $newStatus = ($user['status'] == 'active') ? 'banned' : 'active';
            $update = $this->conn->prepare("UPDATE users SET status = ? WHERE id = ?");
            return $update->execute([$newStatus, $id]);
        }
        return false;
    }
}