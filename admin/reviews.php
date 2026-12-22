<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Reviews | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/reviews.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'approve' || $action === 'hide') {
        $pdo->prepare('UPDATE reviews SET is_approved = ? WHERE id = ?')->execute([$action === 'approve' ? 1 : 0, $id]);
        set_flash('success', $action === 'approve' ? 'Review is now visible on the homepage.' : 'Review hidden.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM reviews WHERE id = ?')->execute([$id]);
        set_flash('success', 'Review deleted.');
    } elseif ($action === 'add') {
        $name = clean($_POST['customer_name'] ?? '', 100);
        $text = clean($_POST['review_text'] ?? '', 500);
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        if ($name !== '' && $text !== '') {
            $pdo->prepare('INSERT INTO reviews (customer_name, rating, review_text, is_approved) VALUES (?,?,?,1)')->execute([$name, $rating, $text]);
            set_flash('success', 'Review added.');
        } else {
            set_flash('error', 'Name and review text are required.');
        }
    }
    redirect('admin/reviews.php');
}

$reviews = $pdo->query('SELECT * FROM reviews ORDER BY is_approved, created_at DESC')->fetchAll();
$avg = $pdo->query('SELECT ROUND(AVG(rating),1) FROM reviews WHERE is_approved = 1')->fetchColumn();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Customer Reviews</h1>
<p class="page-sub">New reviews from the website wait here until you approve them. Average rating: <strong class="text-gold"><?= e($avg ?: '—') ?> ★</strong></p>

<div class="admin-grid-2">
    <div class="table-wrap panel" style="padding:0">
        <table>
            <thead><tr><th>Customer</th><th>Rating</th><th>Review</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!$reviews): ?><tr><td colspan="5" class="empty">No reviews yet.</td></tr><?php endif; ?>
            <?php foreach ($reviews as $r): ?>
                <tr>
                    <td><strong><?= e($r['customer_name']) ?></strong><br><span class="muted text-sm"><?= e(time_ago($r['created_at'])) ?></span></td>
                    <td class="text-gold" style="white-space:nowrap"><?= str_repeat('★', (int)$r['rating']) ?><span style="opacity:.3"><?= str_repeat('★', 5 - (int)$r['rating']) ?></span></td>
                    <td class="text-sm"><?= e($r['review_text']) ?></td>
                    <td><?= $r['is_approved'] ? status_badge('Approved') : status_badge('Pending') ?></td>
                    <td>
                        <form method="post" class="row-actions">
                            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <?php if ($r['is_approved']): ?>
                                <button name="action" value="hide" class="act" title="Hide"><?= icon('eye-off') ?></button>
                            <?php else: ?>
                                <button name="action" value="approve" class="act ok" title="Approve"><?= icon('check') ?></button>
                            <?php endif; ?>
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this review?"><?= icon('trash') ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form method="post" class="panel">
        <?= csrf_field() ?><input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add a Review</h2>
        <p class="field-hint" style="margin-bottom:14px">For reviews received on WhatsApp, Google or Facebook.</p>
        <label for="customer_name">Customer Name</label><input id="customer_name" name="customer_name" required>
        <label for="rating" style="margin-top:14px">Rating</label>
        <select id="rating" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= str_repeat('★', $i) ?></option><?php endfor; ?></select>
        <label for="review_text" style="margin-top:14px">Review</label><textarea id="review_text" name="review_text" maxlength="500" required></textarea>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('plus') ?> Add Review</button></div>
    </form>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
