<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {

    public function login() {
        // Nếu đã login rồi thì đá về dashboard theo role
        if (Auth::check()) {
            $this->redirect($this->dashboardUrlByRole(Auth::user()['role']));
        }
        $this->view('auth/login', ['error' => null]);
    }

    public function doLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->view('auth/login', ['error' => 'Vui lòng nhập email và mật khẩu.']);
            return;
        }

        $userModel = new User();
        $u = $userModel->findByEmail($email);

        if (!$u || empty($u['PASSWORD']) || !password_verify($password, $u['PASSWORD'])) {
            $this->view('auth/login', ['error' => 'Sai email hoặc mật khẩu.']);
            return;
        }

        if (($u['status'] ?? 'active') !== 'active') {
            $this->view('auth/login', ['error' => 'Tài khoản đang bị vô hiệu hóa.']);
            return;
        }

        // Lưu session (chỉ lưu thông tin cần thiết)
        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'username' => $u['username'],
            'email' => $u['email'],
            'fullname' => $u['fullname'],
            'role' => (int)$u['role'],
        ];

        $this->redirect($this->dashboardUrlByRole((int)$u['role']));
    }

    public function register() {
        $this->view('auth/register', ['error' => null]);
    }

    public function doRegister() {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = (int)($_POST['role'] ?? 0);

        if ($username === '' || $email === '' || $fullname === '' || $password === '') {
            $this->view('auth/register', ['error' => 'Vui lòng nhập đầy đủ thông tin.']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/register', ['error' => 'Email không hợp lệ.']);
            return;
        }
        if (!in_array($role, [0,1,2], true)) $role = 0;

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Email đã tồn tại.']);
            return;
        }
        if ($userModel->findByUsername($username)) {
            $this->view('auth/register', ['error' => 'Username đã tồn tại.']);
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $userModel->create([
            'username' => $username,
            'email' => $email,
            'password' => $hash,
            'fullname' => $fullname,
            'role' => $role,
        ]);

        $this->redirect('/auth/login');
    }

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "/auth/login");
        exit;
    }

    private function dashboardUrlByRole(int $role): string {
        return match ($role) {
            2 => '/admin/dashboard',
            1 => '/instructor/dashboard',
            default => '/student/dashboard',
        };
    }
}
