<?php
require_once __DIR__ . '/includes/header.php';
$user = requireAuth();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
?>
<section class="card">
    <h2>My orders</h2>
    <?php if ($orders): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order number</th><th>Status</th><th>Payment</th><th>Total</th><th>Placed</th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= e($order['order_number']) ?></td>
                            <td><span class="badge"><?= e($order['order_status']) ?></span></td>
                            <td><?= e($order['payment_method']) ?></td>
                            <td><?= formatCurrency((float) $order['total_price']) ?></td>
                            <td><?= e($order['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">You do not have any orders yet.</p>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>