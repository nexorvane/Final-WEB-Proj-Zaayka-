<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Catering Enquiries | Zaayka Admin';
$statuses = ['New', 'Contacted', 'Closed'];
$filter = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/catering.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM catering_inquiries WHERE id = ?')->execute([$id]);
        set_flash('success', 'Enquiry deleted.');
    } elseif (in_array($_POST['status'] ?? '', $statuses, true)) {
        $pdo->prepare('UPDATE catering_inquiries SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
        set_flash('success', 'Enquiry marked as ' . $_POST['status'] . '.');
    }
    redirect('admin/catering.php' . ($filter ? '?status=' . urlencode($filter) : ''));
}

$stmt = $pdo->prepare('SELECT * FROM catering_inquiries' . ($filter ? ' WHERE status = ?' : '') . ' ORDER BY created_at DESC LIMIT 200');
$stmt->execute($filter ? [$filter] : []);
$rows = $stmt->fetchAll();
$counts = $pdo->query('SELECT status, COUNT(*) FROM catering_inquiries GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Catering Enquiries</h1>
<p class="page-sub">Event requests from the catering page. Call the customer, then mark the enquiry as contacted or closed.</p>

<div class="toolbar">
    <div class="tabs">
        <a href="<?= url('admin/catering.php') ?>" class="<?= !$filter ? 'active' : '' ?>">All<em><?= array_sum($counts) ?></em></a>
        <?php foreach ($statuses as $s): ?>
            <a href="<?= url('admin/catering.php?status=' . $s) ?>" class="<?= $filter === $s ? 'active' : '' ?>"><?= $s ?><em><?= (int)($counts[$s] ?? 0) ?></em></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Customer</th><th>Event</th><th>Date</th><th>Guests</th><th>Location & Requirements</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td colspan="7" class="empty">No catering enquiries yet.</td></tr><?php endif; ?>
        <?php foreach ($rows as $c): ?>
            <tr>
                <td><strong><?= e($c['name']) ?></strong><br><a href="tel:<?= e($c['phone']) ?>" class="muted text-sm"><?= e($c['phone']) ?></a><br><span class="muted text-sm"><?= e($c['email']) ?></span></td>
                <td><?= e($c['event_type']) ?><br><span class="muted text-sm">received <?= e(time_ago($c['created_at'])) ?></span></td>
                <td><?= e(date('d M Y', strtotime($c['event_date']))) ?></td>
                <td><?= (int)$c['guests'] ?></td>
                <td class="text-sm"><?= e($c['event_location']) ?><br><span class="muted"><?= nl2br(e($c['requirements'])) ?></span></td>
                <td><?= status_badge($c['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <select name="status" onchange="this.form.submit()" aria-label="Status">
                            <?php foreach ($statuses as $s): ?><option <?= $c['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                        </select>
                        <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this enquiry?"><?= icon('trash') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
