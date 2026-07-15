<?php
require_once __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim(strtolower($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || $email === '' || $password === '') {
            throw new RuntimeException('Full name, email, and password are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please provide a valid email address.');
        }
        if (strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters.');
        }
        if ($password !== $confirmPassword) {
            throw new RuntimeException('Passwords do not match.');
        }

        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            throw new RuntimeException('An account with this email already exists.');
        }

        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password, role, status, email_verified_at) VALUES (?, ?, ?, ?, "customer", "active", NOW())');
        $stmt->execute([$fullName, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);

        $_SESSION['success'] = 'Account created successfully. Please sign in.';
        redirect('/login.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Create your account</h2>
    <p class="muted">Register to place orders, track purchases, and manage your profile.</p>
    <?php if ($errors): ?>
        <div class="card" style="background:#fdeaea;border-color:#f4c7c7;">
            <?php foreach ($errors as $error): ?><p style="margin:.25rem 0; color:#8e2d1f;">• <?= e($error) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Full name<input name="full_name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Phone<input name="phone"></label>
        <div class="inline-grid">
            <label>Password<input type="password" name="password" required></label>
            <label>Confirm password<input type="password" name="confirm_password" required></label>
        </div>
        <button class="button button-primary" type="submit">Register</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
