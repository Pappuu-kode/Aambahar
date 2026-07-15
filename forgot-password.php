<?php
require_once __DIR__ . '/includes/header.php';

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $email = trim(strtolower($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please provide a valid email.');
        }
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $success = 'If that email exists, a reset link has been prepared. Please use the placeholder flow for now.';
        } else {
            $success = 'If that email exists, a reset link has been prepared. Please use the placeholder flow for now.';
        }
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Reset password</h2>
    <p class="muted">This placeholder flow shows how the application would initiate a password reset. In production, email delivery should be wired up securely.</p>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
    <?php if ($success): ?><div class="card" style="background:#e6f6e8;border-color:#cfe9d3;"><p style="margin:0; color:#256b2d;"><?= e($success) ?></p></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Email<input type="email" name="email" required></label>
        <button class="button button-primary" type="submit">Send reset instructions</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
