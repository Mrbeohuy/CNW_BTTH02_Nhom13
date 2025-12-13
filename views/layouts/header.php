<nav style="padding:10px;border-bottom:1px solid #ccc;">
  <a href="<?= BASE_URL ?>/home/index">Home</a> |
  <a href="<?= BASE_URL ?>/course/index">Courses</a>
  <?php if (Auth::check() && (int)Auth::user()['role'] === 1): ?>
    | <a href="<?= BASE_URL ?>/instructor/dashboard">Instructor</a>
<?php endif; ?>
 |
  <?php if (!Auth::check()): ?>
    <a href="<?= BASE_URL ?>/auth/login">Login</a> |
    <a href="<?= BASE_URL ?>/auth/register">Register</a>
  <?php else: ?>
    <span>Hi, <?= htmlspecialchars(Auth::user()['fullname']) ?></span> |
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
  <?php endif; ?>
</nav>
</nav>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div style="color: red; font-weight: bold; margin: 10px 0;">
        ❌ <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div style="color: green; font-weight: bold; margin: 10px 0;">
        ✅ <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
