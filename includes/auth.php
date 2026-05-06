<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login() {
    if (!isset($_SESSION['user'])) { header('Location: /complaint_project/login.php'); exit; }
}
function require_role($role) {
    require_login();
    if ($_SESSION['user']['role'] !== $role) { die('Access denied'); }
}
function redirect_dashboard($role) {
    if ($role === 'admin') header('Location: admin/dashboard.php');
    elseif ($role === 'staff') header('Location: staff/dashboard.php');
    else header('Location: user/dashboard.php');
    exit;
}
?>
