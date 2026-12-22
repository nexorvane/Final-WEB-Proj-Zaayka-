<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Customers | Zaayka Admin';

$rows = $pdo->query("SELECT u.id, u.full_name, u.email, u.phone, u.address, u.created_at,
        COUNT(o.id) AS orders, COALESCE(SUM(CASE WHEN o.status <> 'Cancelled' THEN o.total END), 0) AS spent, MAX(o.created_at) AS last_order
        FROM users u LEFT JOIN orders o ON o.user_id = u.id
        GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Customers</h1>
<p class="page-sub"><?= count($rows) ?> registered customers.</p>

<div class="toolbar">
    <div class="search-box"><?= icon('search') ?><input type="search" placeholder="Search name, email or phone" data-table-search="#custTable"></div>
</div>
<div class="table-wrap panel" style="padding:0" id="custTable">
    <table>
        <thead><tr><th>Customer</th><th>Contact</th><th>Address</th><th>Orders</th><th>Total Spent</th><th>Last Order</th><th>Joined</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?><tr><td colspan="7" class="empty">No customers have registered yet.</td></tr><?php endif; ?>
        <?php foreach ($rows as $u): ?>
            <tr>
                <td style="display:flex;align-items:center;gap:10px"><span class="avatar sm"><?= e(mb_strtoupper(mb_substr($u['full_name'], 0, 1))) ?></span><strong><?= e($u['full_name']) ?></strong></td>
                <td><a href="tel:<?= e($u['phone']) ?>"><?= e($u['phone']) ?></a><br><span class="muted text-sm"><?= e($u['email']) ?></span></td>
                <td class="text-sm"><div class="clip"><?= e($u['address'] ?: '—') ?></div></td>
                <td><?= (int)$u['orders'] ?></td>
                <td class="text-gold"><?= price($u['spent']) ?></td>
                <td class="muted text-sm"><?= $u['last_order'] ? e(time_ago($u['last_order'])) : '—' ?></td>
                <td class="muted text-sm"><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
