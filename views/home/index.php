<h1>Chào mừng đến với Website Quản Lý Khóa Học Online</h1>
<p>Học tập mọi lúc mọi nơi!</p>

<h2>Danh Sách Khóa Học Nổi Bật</h2>
<a href="<?= BASE_URL ?>/course/index">Xem tất cả khóa học</a>

<?php if (Auth::check() && (int)Auth::user()['role'] === 0): ?>
    <br><br>
    <a href="<?= BASE_URL ?>/enrollment/myCourses">Khóa học của tôi</a>
<?php endif; ?>

<?php if (Auth::check() && (int)Auth::user()['role'] === 1): ?>
    <br><br>
    <a href="<?= BASE_URL ?>/instructor/dashboard">Dashboard Giảng Viên</a>
<?php endif; ?>

<?php if (Auth::check() && (int)Auth::user()['role'] === 2): ?>
    <br><br>
    <a href="<?= BASE_URL ?>/admin/dashboard">Dashboard Admin</a>
<?php endif; ?>