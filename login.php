<?php
require_once __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $email = trim(strtolower($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $remember = !empty($_POST['remember']);

        if ($email === '' || $password === '') {
            throw new RuntimeException('Please enter both email and password.');
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            throw new RuntimeException('Invalid credentials.');
        }
        if (($user['status'] ?? 'active') !== 'active') {
            throw new RuntimeException('This account is not active.');
        }

        $_SESSION['user'] = $user;
        if ($remember) {
            $token = bin2hex(random_bytes(24));
            $pdo->prepare('UPDATE users SET remember_token = ? WHERE id = ?')->execute([$token, $user['id']]);
            setcookie('remember_me', $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
        } else {
            $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = ?')->execute([$user['id']]);
            setcookie('remember_me', '', time() - 3600, '/', '', false, true);
        }

        $_SESSION['success'] = 'Welcome back!';
        redirect('/dashboard.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Sign in</h2>
    <p class="muted">Access your dashboard, orders, and saved profile.</p>
    <?php if ($errors): ?>
        <div class="card" style="background:#fdeaea;border-color:#f4c7c7;">
            <?php foreach ($errors as $error): ?><p style="margin:.25rem 0; color:#8e2d1f;">• <?= e($error) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="button button-primary" type="submit">Login</button>
    </form>
    <p class="muted"><a href="/forgot-password.php">Forgot password?</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
