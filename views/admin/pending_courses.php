<h2>Duyệt khóa học mới</h2>
<a href="<?= BASE_URL ?>/admin/dashboard">← Quay lại Dashboard</a>

<?php if (empty($courses)): ?>
    <p>Không có khóa học nào đang chờ duyệt.</p>
<?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Khóa học</th>
                <th>Giảng viên</th>
                <th>Giá</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $c): ?>
            <tr>
                <td>
                    <b><?= htmlspecialchars($c['title']) ?></b><br>
                    <i style="font-size:small"><?= htmlspecialchars($c['description']) ?></i>
                </td>
                <td><?= htmlspecialchars($c['instructor_name']) ?></td>
                <td><?= number_format($c['price']) ?> đ</td>
                <td>
                    <a href="<?= BASE_URL ?>/course/detail/<?= $c['id'] ?>" target="_blank">Xem nội dung</a> | 
                    <a href="<?= BASE_URL ?>/admin/approveCourse/<?= $c['id'] ?>">
                        <button style="background:green; color:white; cursor:pointer;">✔ DUYỆT</button>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>