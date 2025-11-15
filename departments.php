<?php
include_once "config.php";
if(!is_logged_in()) header("Location: index.php");
if(!is_admin()) { echo "<h2>Access Denied</h2>"; exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Departments - HRMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include_once "nav.php"; ?>

<main class="content glass">
  <h2>🏢 Department Management</h2>
  <button class="btn-primary" id="openDeptCreate">➕ Add Department</button>

  <table id="deptTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Department Name</th>
        <th>Description</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</main>

<!-- Department Modal -->
<div class="modal" id="deptModal">
  <div class="modal-content glass">
    <h3 id="deptModalTitle">Add Department</h3>
    <form id="deptForm">
      <input type="hidden" name="id">
      <label>Department Name</label>
      <input name="name" placeholder="Department Name" required>

      <label>Description</label>
      <textarea name="description" placeholder="Short description"></textarea>

      <div class="form-actions">
        <button class="btn-primary" type="submit">💾 Save</button>
        <button type="button" class="btn-secondary" onclick="closeDeptModal()">✖ Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/departments.js"></script>
</body>
</html>
