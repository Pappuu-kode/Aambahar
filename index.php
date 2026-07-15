<?php
require_once __DIR__ . '/includes/header.php';

try {
    $stmt = $pdo->query('SELECT * FROM products WHERE status = "active" ORDER BY created_at DESC LIMIT 8');
    $products = $stmt->fetchAll();
} catch (Throwable $e) {
    $products = [];
}
?>
<section class="hero">
    <div>
        <div class="badge">Organic mangoes • Chittagong • Bangladesh</div>
        <h1>Fresh mangoes from our farm, delivered with care.</h1>
        <p>Aam Bahar brings premium organic mangoes to your table with secure online ordering, fast delivery, and a smooth customer experience.</p>
        <div class="hero-actions">
            <a class="button button-primary" href="#shop">Shop Mangoes</a>
            <a class="button button-secondary" href="/register.php">Create Account</a>
        </div>
    </div>
    <div class="hero-card">
        <h3>Why customers love Aam Bahar</h3>
        <ul>
            <li>✓ 100% organic, farm-fresh mangoes</li>
            <li>✓ Secure checkout and fast delivery</li>
            <li>✓ Personal dashboard and order history</li>
            <li>✓ Admin tools for stock and orders</li>
        </ul>
    </div>
</section>
<section class="card" id="shop">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
        <h2>Featured Mangoes</h2>
        <a class="button button-secondary" href="/cart.php">View cart</a>
    </div>
    <?php if ($products): ?>
        <div class="grid grid-3">
            <?php foreach ($products as $product): ?>
                <div class="product-card card">
                    <div class="product-thumb">🥭</div>
                    <div>
                        <h3><?= e($product['name']) ?></h3>
                        <div class="product-meta"><?= e($product['category']) ?> • Stock: <?= (int) $product['stock'] ?></div>
                        <p><?= e($product['description']) ?></p>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span class="price"><?= formatCurrency((float) $product['price']) ?></span>
                        <form action="/cart.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button class="button button-primary" type="submit">Add to cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="muted">No products are available right now. Please check back soon.</p>
    <?php endif; ?>
</section>
<section class="card" style="margin-top:1rem;">
    <h2>Contact Aam Bahar</h2>
    <p class="muted">Need help placing an order or learning more about our mango collection? Send a message and our team will get back to you.</p>
    <form action="/contact.php" method="post" style="max-width:700px;">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="inline-grid">
            <label>Name<input type="text" name="full_name" required></label>
            <label>Email<input type="email" name="email" required></label>
        </div>
        <label>Phone<input type="text" name="phone"></label>
        <label>Message<textarea name="message" rows="4" required></textarea></label>
        <button class="button button-primary" type="submit">Send message</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
