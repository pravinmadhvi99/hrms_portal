<?php
include_once "config.php";
if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'dashboard.php' : 'employees.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id,name,email,password,role,department_id FROM users WHERE email = ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: ' . ($user['role'] === 'admin' ? 'dashboard.php' : 'employees.php'));
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>HRMS — Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="center">
  <div class="login-card glass">
    <h2>HRMS Portal</h2>
    <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post">
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button class="btn-primary" type="submit">Sign in</button>
    </form>
    <p class="muted">Use the create_admin.php script to create an admin user if none exists.</p>
  </div>
</body>
</html>
