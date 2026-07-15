<?php
require_once __DIR__ . '/includes/header.php';
$user = requireAuth();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verifyCsrf();
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $profileImage = $user['profile_image'];

        if ($_FILES['profile_image']['tmp_name'] ?? false) {
            $profileImage = uploadFile($_FILES['profile_image'], __DIR__ . '/uploads', $profileImage);
        }

        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, phone = ?, address = ?, profile_image = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$fullName, $phone, $address, $profileImage, $user['id']]);
        $user['full_name'] = $fullName;
        $user['phone'] = $phone;
        $user['address'] = $address;
        $user['profile_image'] = $profileImage;
        $_SESSION['user'] = $user;
        $_SESSION['success'] = 'Profile updated successfully.';
        redirect('/profile.php');
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<section class="card form-card">
    <h2>Profile</h2>
    <p class="muted">Update your personal details and upload a profile photo.</p>
    <?php if ($errors): ?><div class="card" style="background:#fdeaea;border-color:#f4c7c7;">...</div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <label>Full name<input name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required></label>
        <label>Phone<input name="phone" value="<?= e($user['phone'] ?? '') ?>"></label>
        <label>Address<textarea name="address" rows="4"><?= e($user['address'] ?? '') ?></textarea></label>
        <label>Profile picture<input type="file" name="profile_image"></label>
        <button class="button button-primary" type="submit">Save profile</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>