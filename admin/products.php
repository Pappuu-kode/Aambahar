<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $status = trim($_POST['status'] ?? 'active');
        if ($name === '' || $description === '' || $price <= 0 || $category === '') {
            throw new RuntimeException('Please provide valid product details.');
        }

        $imagePath = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $imagePath = uploadFile($_FILES['image'], __DIR__ . '/../uploads');
        }

        $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock, image, category, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $description, $price, $stock, $imagePath, $category, $status]);
        $_SESSION['success'] = 'Product added successfully.';
        redirect('/admin/products.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

$products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
?>
<section class="card">
    <h2>Manage products</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="inline-grid">
            <label>Name<input name="name" required></label>
            <label>Category<input name="category" required></label>
        </div>
        <label>Description<textarea name="description" rows="4" required></textarea></label>
        <div class="inline-grid">
            <label>Price<input type="number" step="0.01" name="price" required></label>
            <label>Stock<input type="number" name="stock" value="10" required></label>
        </div>
        <div class="inline-grid">
            <label>Image<input type="file" name="image"></label>
            <label>Status<select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></label>
        </div>
        <button class="button button-primary" type="submit">Add product</button>
    </form>
    <?php if ($errors): ?><div class="card" style="margin-top:1rem;background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
</section>
<section class="card" style="margin-top:1rem;">
    <h3>Existing products</h3>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr><td><?= e($product['name']) ?></td><td><?= e($product['category']) ?></td><td><?= formatCurrency((float) $product['price']) ?></td><td><?= (int) $product['stock'] ?></td><td><span class="badge <?= $product['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= e($product['status']) ?></span></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>