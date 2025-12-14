<h2>Quản lý Danh mục khóa học</h2>
<a href="<?= BASE_URL ?>/admin/dashboard">← Quay lại Dashboard</a>
<hr>

<form action="<?= BASE_URL ?>/admin/storeCategory" method="POST" style="margin-bottom:20px; padding:15px; border:1px solid #ddd;">
    <h3>Thêm danh mục mới</h3>
    <input type="text" name="name" placeholder="Nhập tên danh mục..." required style="padding:5px; width:300px;">
    <button type="submit" style="padding:5px 10px; background:blue; color:white;">Thêm</button>
</form>

<table border="1" cellpadding="10" cellspacing="0" width="50%">
    <thead>
        <tr style="background:#eee;">
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td>
                <a href="<?= BASE_URL ?>/admin/deleteCategory/<?= $c['id'] ?>" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')"
                   style="color:red;">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>