<?php
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$reviews = $pdo->query('SELECT r.*, u.full_name FROM reviews r LEFT JOIN users u ON u.id = r.user_id ORDER BY r.created_at DESC')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $reviewId = (int) ($_POST['review_id'] ?? 0);
    $action = $_POST['action'] ?? 'delete';
    if ($action === 'approve') {
        $pdo->prepare('UPDATE reviews SET approved = 1 WHERE id = ?')->execute([$reviewId]);
    } else {
        $pdo->prepare('DELETE FROM reviews WHERE id = ?')->execute([$reviewId]);
    }
    redirect('/admin/reviews.php');
}
?>
<section class="card">
    <h2>Manage reviews</h2>
</section>
<section class="card" style="margin-top:1rem;">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Customer</th><th>Rating</th><th>Review</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?= e($review['full_name'] ?? 'Anonymous') ?></td>
                        <td><?= (int) $review['rating'] ?></td>
                        <td><?= e($review['review']) ?></td>
                        <td><?= (int) $review['approved'] ? 'Approved' : 'Pending' ?></td>
                        <td>
                            <form method="post" style="display:flex; gap:.5rem;">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">
                                <button class="button button-secondary" name="action" value="approve" type="submit">Approve</button>
                                <button class="button button-danger" name="action" value="delete" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>