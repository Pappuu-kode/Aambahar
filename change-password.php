<?php
require_once __DIR__ . '/includes/header.php';
$user = requireAuth();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        if (!password_verify($currentPassword, $user['password'])) {
            throw new RuntimeException('Current password is incorrect.');
        }
        if (strlen($newPassword) < 8) {
            throw new RuntimeException('New password must be at least 8 characters.');
        }
        if ($newPassword !== $confirmPassword) {
            throw new RuntimeException('New passwords do not match.');
        }
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $user['id']]);
        $_SESSION['success'] = 'Password updated successfully.';
        redirect('/change-password.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Change password</h2>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Current password<input type="password" name="current_password" required></label>
        <label>New password<input type="password" name="new_password" required></label>
        <label>Confirm new password<input type="password" name="confirm_password" required></label>
        <button class="button button-primary" type="submit">Update password</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>