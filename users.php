<?php
include_once "config.php";
if (!is_logged_in() || !is_admin()) { header('Location: index.php'); exit; }

// fetch departments for dropdown
$dep_res = $conn->query("SELECT id,name FROM departments ORDER BY name ASC");
$departments = $dep_res ? $dep_res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Users — HRMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include_once "nav.php"; ?>
<main class="content glass">
  <h2>Manage Users</h2>
  <button id="openUserCreate" class="btn-primary">➕ Add User</button>
  <table id="userTable"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Action</th></tr></thead><tbody></tbody></table>
</main>

<div class="modal" id="userModal"><div class="modal-content glass">
  <h3 id="userModalTitle">Add User</h3>
  <form id="userForm">
    <input type="hidden" name="id">
    <label>Name</label><input name="name" required>
    <label>Email</label><input name="email" type="email" required>
    <label>Password</label><input name="password" type="password" required>
    <label>Role</label>
      <select name="role" required>
        <option value="admin">admin</option>
        <option value="employee">employee</option>
      </select>
    <label>Department</label>
      <select name="department_id">
        <option value="">-- None --</option>
        <?php foreach($departments as $d): ?>
          <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
      </select>

    <div class="form-actions">
      <button type="submit" class="btn-primary">Save</button>
      <button type="button" class="btn-secondary" onclick="closeUserModal()">Cancel</button>
    </div>
  </form>
</div></div>

<script src="assets/js/users.js"></script>
</body>
</html>
