<?php
include_once "config.php";
if (!is_logged_in()) { header('Location: index.php'); exit; }

// fetch departments for dropdown
$dep_res = $conn->query("SELECT id,name FROM departments ORDER BY name ASC");
$departments = $dep_res ? $dep_res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Employees — HRMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include_once "nav.php"; ?>
<main class="content glass">
  <h2>Employees</h2>
  <?php if (is_admin()): ?>
    <button id="openEmployeeCreate" class="btn-primary">➕ Add Employee</button>
  <?php endif; ?>

  <table id="employeeTable"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Position</th><th>Action</th></tr></thead><tbody></tbody></table>
</main>

<div class="modal" id="employeeModal"><div class="modal-content glass">
  <h3 id="employeeModalTitle">Add Employee</h3>
  <form id="employeeForm">
    <input type="hidden" name="id">
    <label>Name</label><input name="name" required>
    <label>Email</label><input name="email" type="email" required>
    <label>Department</label>
      <select name="department_id">
        <option value="">-- None --</option>
        <?php foreach($departments as $d): ?>
          <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    <label>Position</label><input name="position">
    <div class="form-actions">
      <button type="submit" class="btn-primary">Save</button>
      <button type="button" class="btn-secondary" onclick="closeEmployeeModal()">Cancel</button>
    </div>
  </form>
</div></div>

<script src="assets/js/script.js"></script>
</body>
</html>
