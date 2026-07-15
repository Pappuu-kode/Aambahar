<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $siteName = trim($_POST['site_name'] ?? '');
        $siteEmail = trim($_POST['site_email'] ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $deliveryFee = (float) ($_POST['delivery_fee'] ?? 60);
        $maintenanceMode = (int) ($_POST['maintenance_mode'] ?? 0);
        if ($siteName === '' || $siteEmail === '') {
            throw new RuntimeException('Site name and email are required.');
        }
        $stmt = $pdo->prepare('INSERT INTO site_settings (site_name, site_email, whatsapp, delivery_fee, maintenance_mode) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$siteName, $siteEmail, $whatsapp, $deliveryFee, $maintenanceMode]);
        $_SESSION['success'] = 'Settings updated.';
        redirect('/admin/settings.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}

$settings = getSiteSettings($pdo);
?>
<section class="card form-card">
    <h2>Site settings</h2>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Site name<input name="site_name" value="<?= e($settings['site_name'] ?? '') ?>" required></label>
        <label>Site email<input name="site_email" value="<?= e($settings['site_email'] ?? '') ?>" required></label>
        <label>WhatsApp<input name="whatsapp" value="<?= e($settings['whatsapp'] ?? '') ?>"></label>
        <label>Delivery fee<input type="number" step="0.01" name="delivery_fee" value="<?= e((string) ($settings['delivery_fee'] ?? 60)) ?>"></label>
        <label><input type="checkbox" name="maintenance_mode" value="1" <?= !empty($settings['maintenance_mode']) ? 'checked' : '' ?>> Maintenance mode</label>
        <button class="button button-primary" type="submit">Save settings</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>