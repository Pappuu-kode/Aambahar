<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        if ($productId <= 0) {
            throw new RuntimeException('Invalid product.');
        }
        $stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = ? AND status = "active" LIMIT 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        if (!$product) {
            throw new RuntimeException('Product not available.');
        }
        if ($quantity > (int) $product['stock']) {
            throw new RuntimeException('Not enough stock.');
        }
        $cart = $_SESSION['cart'] ?? [];
        $cart[$productId] = ['id' => (int) $product['id'], 'name' => $product['name'], 'price' => (float) $product['price'], 'quantity' => ($cart[$productId]['quantity'] ?? 0) + $quantity];
        $_SESSION['cart'] = $cart;
        $_SESSION['success'] = 'Product added to cart.';
        redirect('/cart.php');
    } catch (Throwable $e) {
        $_SESSION['error'] = $e->getMessage();
        redirect('/cart.php');
    }
}

$cart = $_SESSION['cart'] ?? [];
$grandTotal = 0;
foreach ($cart as $item) {
    $grandTotal += (float) $item['price'] * (int) $item['quantity'];
}
?>
<section class="card">
    <h2>Your cart</h2>
    <?php if ($cart): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Product</th><th>Quantity</th><th>Price</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?= e($item['name']) ?></td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td><?= formatCurrency((float) $item['price']) ?></td>
                            <td><?= formatCurrency((float) $item['price'] * (int) $item['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; margin-top:1rem;">
            <strong>Total: <?= formatCurrency($grandTotal) ?></strong>
            <?php if (isLoggedIn()): ?>
                <a class="button button-primary" href="/checkout.php">Checkout</a>
            <?php else: ?>
                <a class="button button-secondary" href="/login.php">Login to checkout</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p class="muted">Your cart is empty. Add products from the home page to continue.</p>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>