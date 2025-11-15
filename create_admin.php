<?php
// create_admin.php — run once to create default admin
include_once "config.php";

$email = 'admin@hrms.local';
$pass = 'admin123';
$name = 'HR Admin';

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "Admin already exists. Delete create_admin.php for safety.";
    exit;
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?, 'admin')");
$stmt->bind_param("sss", $name, $email, $hash);
if ($stmt->execute()) {
    echo "Admin created successfully.<br>Email: {$email}<br>Password: {$pass}<br>Delete this file now for security.";
} else {
    echo "Error: " . $stmt->error;
}
