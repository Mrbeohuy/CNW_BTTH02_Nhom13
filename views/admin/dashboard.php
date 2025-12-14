<h2>Admin Dashboard</h2>
<p>Chào mừng quản trị viên: <b><?= htmlspecialchars(Auth::user()['fullname']) ?></b></p>

<div style="display:flex; gap:20px; margin-bottom:30px;">
    <div style="border:1px solid #ccc; padding:20px; background:#f9f9f9; min-width:150px; text-align:center;">
        <h3>Người dùng</h3>
        <p style="font-size:24px; font-weight:bold;"><?= $stats['users_count'] ?></p>
        <a href="<?= BASE_URL ?>/admin/users">Quản lý User</a>
    </div>

    <div style="border:1px solid #ccc; padding:20px; background:#f9f9f9; min-width:150px; text-align:center;">
        <h3>Danh mục</h3>
        <p style="font-size:24px; font-weight:bold;">Example</p>
        <a href="<?= BASE_URL ?>/admin/categories">Quản lý Danh mục</a>
    </div>

    <div style="border:1px solid #ccc; padding:20px; background:#fff3cd; min-width:150px; text-align:center;">
        <h3>Chờ duyệt</h3>
        <p style="font-size:24px; font-weight:bold; color:red;"><?= $stats['pending_count'] ?></p>
        <a href="<?= BASE_URL ?>/admin/pendingCourses">Duyệt khóa học</a>
    </div>
</div>

<a href="<?= BASE_URL ?>/auth/logout" style="color:red;">Đăng xuất</a>