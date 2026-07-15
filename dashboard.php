<?php
require_once __DIR__ . '/includes/header.php';
$user = requireAuth();

$orders = [];
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
?>
<section class="card">
    <h2>Welcome, <?= e($user['full_name'] ?? 'Customer') ?> 👋</h2>
    <p class="muted">Manage your profile, browse orders, and continue shopping from your personal dashboard.</p>
</section>
<section class="stats-grid" style="margin-top:1rem;">
    <div class="stat"><span class="muted">Profile</span><strong><a href="/profile.php">Update</a></strong></div>
    <div class="stat"><span class="muted">Orders</span><strong><?= count($orders) ?></strong></div>
    <div class="stat"><span class="muted">Cart</span><strong><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></strong></div>
    <div class="stat"><span class="muted">Account</span><strong><?= e($user['role']) ?></strong></div>
</section>
<section class="grid grid-2">
    <div class="card">
        <h3>Customer navigation</h3>
        <ul>
            <li>• <a href="/profile.php">Profile</a></li>
            <li>• <a href="/orders.php">My Orders</a></li>
            <li>• <a href="/change-password.php">Change Password</a></li>
            <li>• <a href="/cart.php">Cart</a></li>
            <li>• <a href="/logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="card">
        <h3>Recent orders</h3>
        <?php if ($orders): ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Order</th><th>Status</th><th>Total</th></tr></thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr><td><?= e($order['order_number']) ?></td><td><span class="badge"><?= e($order['order_status']) ?></span></td><td><?= formatCurrency((float) $order['total_price']) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?><p class="muted">No orders yet. Place your first order from the shop.</p><?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>