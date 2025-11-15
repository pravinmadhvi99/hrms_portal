<?php
include_once "config.php";
$user = current_user();
?>
<nav class="navbar glass">
  <div class="logo">💼 HRMS</div>
  <div class="nav-links">
    <?php if (is_admin()): ?>
      <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">Dashboard</a>
      <a href="employees.php" class="<?= basename($_SERVER['PHP_SELF'])=='employees.php'?'active':'' ?>">Employees</a>
      <a href="departments.php" class="<?= basename($_SERVER['PHP_SELF'])=='departments.php'?'active':'' ?>">Departments</a>
      <a href="users.php" class="<?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>">Manage Users</a>
    <?php else: ?>
      <a href="employees.php" class="<?= basename($_SERVER['PHP_SELF'])=='employees.php'?'active':'' ?>">Employees</a>
    <?php endif; ?>
    <a href="logout.php" class="logout">Logout</a>
    <span class="nav-user"> <?= htmlspecialchars($user['name'] ?? 'Guest') ?> </span>
  </div>
</nav>
