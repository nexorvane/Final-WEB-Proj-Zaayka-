<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Reservations | Zaayka Admin';

$view = in_array($_GET['view'] ?? '', ['upcoming', 'past', 'all'], true) ? $_GET['view'] : 'upcoming';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/reservations.php');
    }
    $id = (int)($_POST['reservation_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM reservations WHERE id = ?')->execute([$id]);
        set_flash('success', 'Reservation deleted.');
    } elseif (in_array($status, ['Approved', 'Rejected', 'Pending'], true)) {
        $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?')->execute([$status, $id]);
        set_flash('success', 'Reservation marked as ' . $status . '.');
    }
    redirect('admin/reservations.php?view=' . $view);
}

$where = ['upcoming' => 'WHERE reservation_date >= CURDATE()', 'past' => 'WHERE reservation_date < CURDATE()', 'all' => ''][$view];
$order = $view === 'upcoming' ? 'ASC' : 'DESC';
$rows = $pdo->query("SELECT * FROM reservations $where ORDER BY reservation_date $order, reservation_time $order LIMIT 300")->fetchAll();
$today = (int)$pdo->query("SELECT COALESCE(SUM(guests),0) FROM reservations WHERE reservation_date = CURDATE() AND status = 'Approved'")->fetchColumn();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Reservations</h1>
<p class="page-sub">Approve or reject table requests. <strong class="text-gold"><?= $today ?></strong> confirmed guests today.</p>

<div class="toolbar">
    <div class="tabs">
        <?php foreach (['upcoming' => 'Upcoming', 'past' => 'Past', 'all' => 'All'] as $k => $l): ?>
            <a href="<?= url('admin/reservations.php?view=' . $k) ?>" class="<?= $view === $k ? 'active' : '' ?>"><?= $l ?></a>
        <?php endforeach; ?>
    </div>
    <div class="search-box" style="margin-left:auto"><?= icon('search') ?><input type="search" placeholder="Search name or phone" data-table-search="#resTable"></div>
</div>

<div class="table-wrap panel" style="padding:0" id="resTable">
    <table>
        <thead><tr><th>Guest</th><th>Date & Time</th><th>Guests</th><th>Requests</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td colspan="6" class="empty">No reservations here.</td></tr><?php endif; ?>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><strong><?= e($r['name']) ?></strong><br><a href="tel:<?= e($r['phone']) ?>" class="muted text-sm"><?= e($r['phone']) ?></a><br><span class="muted text-sm"><?= e($r['email']) ?></span></td>
                <td><?= e(date('D, d M Y', strtotime($r['reservation_date']))) ?><br><span class="text-gold"><?= e(date('h:i A', strtotime($r['reservation_time']))) ?></span></td>
                <td><?= (int)$r['guests'] ?></td>
                <td class="text-sm"><?= e($r['special_requests'] ?: '—') ?></td>
                <td><?= status_badge($r['status']) ?></td>
                <td>
                    <form method="post" class="row-actions">
                        <?= csrf_field() ?>
                        <input type="hidden" name="reservation_id" value="<?= (int)$r['id'] ?>">
                        <?php if ($r['status'] !== 'Approved'): ?><button name="status" value="Approved" class="act ok" title="Approve"><?= icon('check') ?></button><?php endif; ?>
                        <?php if ($r['status'] !== 'Rejected'): ?><button name="status" value="Rejected" class="act danger" title="Reject"><?= icon('x') ?></button><?php endif; ?>
                        <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this reservation?"><?= icon('trash') ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
