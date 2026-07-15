<?php
require_once __DIR__ . '/includes/header.php';
$user = requireAuth();

if (!isset($_SESSION['cart']) || !$_SESSION['cart']) {
    redirect('/cart.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $address = trim($_POST['delivery_address'] ?? '');
        $paymentMethod = trim($_POST['payment_method'] ?? 'Cash on delivery');
        if ($address === '') {
            throw new RuntimeException('Please enter a delivery address.');
        }

        $orderNumber = generateOrderNumber();
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, order_number, total_price, delivery_address, payment_method, order_status) VALUES (?, ?, ?, ?, ?, "pending")');
        $stmt->execute([$user['id'], $orderNumber, $total, $address, $paymentMethod]);
        $orderId = (int) $pdo->lastInsertId();

        foreach ($_SESSION['cart'] as $item) {
            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $itemStmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        $_SESSION['success'] = 'Order placed successfully. Your order number is ' . $orderNumber;
        redirect('/orders.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Checkout</h2>
    <p class="muted">Confirm your delivery details and payment method.</p>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Delivery address<textarea name="delivery_address" rows="4" required></textarea></label>
        <label>Payment method<select name="payment_method">
            <option>Cash on delivery</option>
            <option>Online transfer</option>
            <option>Card payment</option>
        </select></label>
        <button class="button button-primary" type="submit">Place order</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>