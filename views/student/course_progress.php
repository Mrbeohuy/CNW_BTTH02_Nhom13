<h2>Tiến độ khóa học: <?= htmlspecialchars($course['title']) ?></h2>

<p><strong>Danh mục:</strong> <?= htmlspecialchars($course['category_name']) ?></p>
<p><strong>Giảng viên:</strong> <?= htmlspecialchars($course['instructor_name']) ?></p>
<p><strong>Tiến độ tổng:</strong> <?= htmlspecialchars($course['progress'] ?? 0) ?>%</p>

<hr>

<h3>Danh sách bài học</h3>
<?php if (empty($lessons)): ?>
    <p>Chưa có bài học nào.</p>
<?php else: ?>
    <ul>
        <?php foreach ($lessons as $lesson): ?>
            <li>
                <strong><?= htmlspecialchars($lesson['title']) ?></strong>
                <?php if ($completedLessons[$lesson['id']]): ?>
                    <span style="color:green;">✔ Hoàn thành</span>
                <?php else: ?>
                    <span style="color:red;">✗ Chưa hoàn thành</span>
                <?php endif; ?>
                <br>
                <a href="<?= BASE_URL ?>/lesson/detail/<?= $lesson['id'] ?>">Xem bài học</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<br>
<a href="<?= BASE_URL ?>/enrollment/myCourses">← Quay lại khóa học của tôi</a>