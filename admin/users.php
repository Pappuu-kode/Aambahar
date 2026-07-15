<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$query = trim($_GET['q'] ?? '');
if ($query !== '') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE full_name LIKE ? OR email LIKE ? ORDER BY created_at DESC');
    $stmt->execute(['%' . $query . '%', '%' . $query . '%']);
    $users = $stmt->fetchAll();
} else {
    $users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
}
?>
<section class="card">
    <h2>Manage users</h2>
    <form method="get" style="display:flex; gap:1rem; align-items:center; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= e($query) ?>" placeholder="Search by name or email">
        <button class="button button-primary" type="submit">Search</button>
    </form>
</section>
<section class="card" style="margin-top:1rem;">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr><td><?= e($user['full_name']) ?></td><td><?= e($user['email']) ?></td><td><?= e($user['role']) ?></td><td><span class="badge <?= $user['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= e($user['status']) ?></span></td><td><?= e($user['created_at']) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>