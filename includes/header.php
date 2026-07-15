<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getDbConnection();
$settings = getSiteSettings($pdo);
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = getCartCount($_SESSION['cart']);
}

$siteName = e($settings['site_name'] ?? 'Aam Bahar');
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteName ?> | Premium Organic Mangoes</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="/index.php">🥭 <?= $siteName ?></a>
        <nav class="main-nav">
            <a href="/index.php">Home</a>
            <a href="/index.php#shop">Shop</a>
            <a href="/dashboard.php">Dashboard</a>
            <?php if ($user && ($user['role'] ?? 'customer') === 'admin'): ?>
                <a href="/admin/dashboard.php">Admin</a>
            <?php endif; ?>
            <?php if ($user): ?>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>
        </nav>
        <div class="nav-actions">
            <a class="button button-secondary" href="/cart.php">Cart (<?= $cartCount ?>)</a>
        </div>
    </div>
</header>
<main class="page-shell">
