<?php include_once "config.php"; if(!isset($_SESSION['user'])) header("Location: index.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>My Profile - HRMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include "nav.php"; ?>

<main class="content glass">
  <h2>My Profile</h2>
  <form id="profileForm">
    <input type="hidden" name="id" value="<?=$_SESSION['user']['id']?>">
    <input name="name" placeholder="Name">
    <input name="email" placeholder="Email">
    <input name="department" placeholder="Department">
    <input name="phone" placeholder="Phone">
    <input name="password" type="password" placeholder="New Password (optional)">
    <button class="btn-primary">Save</button>
  </form>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
