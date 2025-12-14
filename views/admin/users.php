<h2>Quản lý người dùng</h2>
<a href="<?= BASE_URL ?>/admin/dashboard">← Quay lại Dashboard</a>
<hr>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr style="background:#eee;">
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Họ tên</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['fullname']) ?></td>
            <td>
                <?= ($u['role'] == 1) ? 'Giảng viên' : 'Học viên' ?>
            </td>
            <td>
                <?php if ($u['status'] == 'active'): ?>
                    <span style="color:green; font-weight:bold;">Hoạt động</span>
                <?php else: ?>
                    <span style="color:red; font-weight:bold;">Bị khóa</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= BASE_URL ?>/admin/toggleUser/<?= $u['id'] ?>">
                    <button style="cursor:pointer;">
                        <?= ($u['status'] == 'active') ? 'Khóa tài khoản' : 'Mở khóa' ?>
                    </button>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>