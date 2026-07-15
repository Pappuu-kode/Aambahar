<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$todayOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()')->fetchColumn();
$revenue = (float) $pdo->query('SELECT COALESCE(SUM(total_price),0) FROM orders')->fetchColumn();
$totalProducts = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$pendingOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders WHERE order_status = "pending"')->fetchColumn();
$completedOrders = (int) $pdo->query('SELECT COUNT(*) FROM orders WHERE order_status = "delivered"')->fetchColumn();
$recentUsers = $pdo->query('SELECT id, full_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentOrders = $pdo->query('SELECT o.id, o.order_number, o.order_status, o.total_price, u.full_name FROM orders o LEFT JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT 5')->fetchAll();
?>
<section class="card">
    <h2>Admin dashboard</h2>
    <p class="muted">Modern tools for products, users, orders, reviews, and site settings.</p>
</section>
<section class="stats-grid" style="margin-top:1rem;">
    <div class="stat"><span class="muted">Total users</span><strong><?= $totalUsers ?></strong></div>
    <div class="stat"><span class="muted">Total orders</span><strong><?= $totalOrders ?></strong></div>
    <div class="stat"><span class="muted">Today’s orders</span><strong><?= $todayOrders ?></strong></div>
    <div class="stat"><span class="muted">Revenue</span><strong><?= formatCurrency($revenue) ?></strong></div>
    <div class="stat"><span class="muted">Products</span><strong><?= $totalProducts ?></strong></div>
    <div class="stat"><span class="muted">Pending orders</span><strong><?= $pendingOrders ?></strong></div>
    <div class="stat"><span class="muted">Completed orders</span><strong><?= $completedOrders ?></strong></div>
</section>
<section class="grid grid-2">
    <div class="card">
        <h3>Recent users</h3>
        <div class="table-wrap">
            <table><thead><tr><th>Name</th><th>Email</th></tr></thead><tbody>
            <?php foreach ($recentUsers as $user): ?><tr><td><?= e($user['full_name']) ?></td><td><?= e($user['email']) ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
    <div class="card">
        <h3>Recent orders</h3>
        <div class="table-wrap">
            <table><thead><tr><th>Order</th><th>Customer</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($recentOrders as $order): ?><tr><td><?= e($order['order_number']) ?></td><td><?= e($order['full_name'] ?? 'N/A') ?></td><td><?= e($order['order_status']) ?></td></tr><?php endforeach; ?></tbody></table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>