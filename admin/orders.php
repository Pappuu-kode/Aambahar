<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status = trim($_POST['status'] ?? 'pending');
        $stmt = $pdo->prepare('UPDATE orders SET order_status = ? WHERE id = ?');
        $stmt->execute([$status, $orderId]);
        $_SESSION['success'] = 'Order status updated.';
        redirect('/admin/orders.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

$orders = $pdo->query('SELECT o.*, u.full_name FROM orders o LEFT JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC')->fetchAll();
?>
<section class="card">
    <h2>Manage orders</h2>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
</section>
<section class="card" style="margin-top:1rem;">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= e($order['order_number']) ?></td>
                        <td><?= e($order['full_name'] ?? 'N/A') ?></td>
                        <td><?= e($order['order_status']) ?></td>
                        <td><?= formatCurrency((float) $order['total_price']) ?></td>
                        <td>
                            <form method="post" style="display:flex; gap:.5rem; align-items:center;">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                                <select name="status">
                                    <option value="pending" <?= $order['order_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $order['order_status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="shipped" <?= $order['order_status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="delivered" <?= $order['order_status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                    <option value="cancelled" <?= $order['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                                <button class="button button-secondary" type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>