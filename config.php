<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'hrms';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

if (!function_exists('is_logged_in')) {
    function is_logged_in() { return isset($_SESSION['user']); }
}
if (!function_exists('is_admin')) {
    function is_admin() { return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'; }
}
if (!function_exists('current_user')) {
    function current_user() { return $_SESSION['user'] ?? null; }
}
?>
