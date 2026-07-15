<?php
require_once __DIR__ . '/../config/auth.php';
if (empty($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}
$user = $_SESSION['user'];
if (($user['role'] ?? 'customer') !== 'admin') {
    header('Location: /index.php');
    exit;
}
header('Location: /admin/dashboard.php');
