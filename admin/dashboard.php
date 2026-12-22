<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Dashboard | Zaayka Admin';

$q = function ($sql) use ($pdo) { return $pdo->query($sql)->fetchColumn(); };

$todayRevenue  = (float)$q("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled' AND DATE(created_at) = CURDATE()");
$todayOrders   = (int)$q("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
$monthRevenue  = (float)$q("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled' AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')");
$totalRevenue  = (float)$q("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled'");
$totalOrders   = (int)$q('SELECT COUNT(*) FROM orders');
$activeOrders  = (int)$q("SELECT COUNT(*) FROM orders WHERE status IN ('Pending','Confirmed','Preparing','Out for Delivery')");
$pendingOrders = (int)$q("SELECT COUNT(*) FROM orders WHERE status = 'Pending'");
$customers     = (int)$q('SELECT COUNT(*) FROM users');
$newCustomers  = (int)$q('SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)');
$avgOrder      = (float)$q("SELECT COALESCE(AVG(total),0) FROM orders WHERE status <> 'Cancelled'");

// Revenue for the last 7 days
$rows = $pdo->query("SELECT DATE(created_at) d, SUM(total) t, COUNT(*) c FROM orders
                     WHERE status <> 'Cancelled' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                     GROUP BY DATE(created_at)")->fetchAll();
$byDay = [];
foreach ($rows as $r) $byDay[$r['d']] = $r;
$days = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $days[] = ['label' => date('D', strtotime($d)), 'date' => date('d M', strtotime($d)), 'total' => (float)($byDay[$d]['t'] ?? 0), 'count' => (int)($byDay[$d]['c'] ?? 0)];
}
$maxDay = max(1, max(array_column($days, 'total')));
$weekTotal = array_sum(array_column($days, 'total'));

// Status breakdown
$statusRows = $pdo->query('SELECT status, COUNT(*) c FROM orders GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
$statusColors = ['Pending' => '#f0ad4e', 'Confirmed' => '#7fb3e6', 'Preparing' => '#b693e8', 'Out for Delivery' => '#5fd3cd', 'Delivered' => '#5fc987', 'Cancelled' => '#ef7d77'];

$topDishes = $pdo->query("SELECT oi.item_name, SUM(oi.quantity) qty, SUM(oi.line_total) revenue, MAX(m.image) image
                          FROM order_items oi JOIN orders o ON o.id = oi.order_id
                          LEFT JOIN menu_items m ON m.id = oi.menu_item_id
                          WHERE o.status <> 'Cancelled'
                          GROUP BY oi.item_name ORDER BY qty DESC LIMIT 5")->fetchAll();
$recent = $pdo->query('SELECT id, order_number, customer_name, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 8')->fetchAll();
$upcoming = $pdo->query("SELECT name, guests, reservation_date, reservation_time, status FROM reservations
                         WHERE reservation_date >= CURDATE() AND status <> 'Rejected'
                         ORDER BY reservation_date, reservation_time LIMIT 5")->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Good <?= (int)date('H') < 12 ? 'morning' : ((int)date('H') < 17 ? 'afternoon' : 'evening') ?>, <?= e(explode(' ', $_SESSION['admin_name'])[0]) ?></h1>
<p class="page-sub">Here's what's happening at Zaayka today, <?= date('l, d F Y') ?>.</p>

<div class="kpis">
    <div class="kpi"><span class="icon-circle"><?= icon('wallet') ?></span><div><span>Today's Revenue</span><strong><?= price($todayRevenue) ?></strong><small><?= plural($todayOrders, 'order') ?> today</small></div></div>
    <div class="kpi red"><span class="icon-circle"><?= icon('flame') ?></span><div><span>Active Orders</span><strong><?= $activeOrders ?></strong><small><a href="<?= url('admin/orders.php?status=Pending') ?>" class="text-gold"><?= $pendingOrders ?> waiting for confirmation</a></small></div></div>
    <div class="kpi green"><span class="icon-circle"><?= icon('chart') ?></span><div><span>This Month</span><strong><?= price($monthRevenue) ?></strong><small>Avg. order <?= price($avgOrder) ?></small></div></div>
    <div class="kpi blue"><span class="icon-circle"><?= icon('users') ?></span><div><span>Customers</span><strong><?= $customers ?></strong><small>+<?= $newCustomers ?> this week</small></div></div>
</div>

<div class="admin-grid-2 admin-section">
    <div class="panel">
        <div class="panel-head">
            <h2>Revenue – Last 7 Days</h2>
            <span class="price"><?= price($weekTotal) ?></span>
        </div>
        <div class="chart">
            <?php foreach ($days as $i => $d): ?>
                <div class="chart-col">
                    <div class="chart-bar" style="height:<?= max(1.5, round($d['total'] / $maxDay * 100, 1)) ?>%;animation-delay:<?= $i * 0.08 ?>s">
                        <span class="tip"><?= e($d['date']) ?>: <?= price($d['total']) ?> (<?= $d['count'] ?>)</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="chart-labels"><?php foreach ($days as $d): ?><span><?= e($d['label']) ?></span><?php endforeach; ?></div>
        <p class="field-hint" style="margin-top:14px">All-time revenue: <strong class="text-gold"><?= price($totalRevenue) ?></strong> from <?= plural($totalOrders, 'order') ?> (cancelled orders excluded).</p>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Orders by Status</h2></div>
        <div class="breakdown">
            <?php foreach ($statuses as $s): $c = (int)($statusRows[$s] ?? 0); ?>
                <div class="breakdown-row">
                    <span><?= e($s) ?></span>
                    <div class="progress"><span style="width:0;background:<?= $statusColors[$s] ?>" data-width="<?= $totalOrders ? round($c / $totalOrders * 100) : 0 ?>%"></span></div>
                    <b><?= $c ?></b>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="admin-grid-2 admin-section">
    <div class="panel">
        <div class="panel-head"><h2>Recent Orders</h2><a href="<?= url('admin/orders.php') ?>" class="card-link">View all <?= icon('arrow') ?></a></div>
        <div class="table-wrap" style="border:0">
            <table>
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Time</th></tr></thead>
                <tbody>
                <?php if (!$recent): ?><tr><td colspan="5" class="empty">No orders yet. They will appear here as soon as customers order.</td></tr><?php endif; ?>
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><a href="<?= url('admin/order-view.php?id=' . (int)$r['id']) ?>" class="text-gold"><?= e($r['order_number']) ?></a></td>
                        <td><?= e($r['customer_name']) ?></td>
                        <td><?= price($r['total']) ?></td>
                        <td><?= status_badge($r['status']) ?></td>
                        <td class="muted"><?= e(time_ago($r['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="panel">
            <div class="panel-head"><h2>Best Sellers</h2></div>
            <?php if (!$topDishes): ?><p class="muted">No sales yet.</p><?php endif; ?>
            <ul class="mini-list">
                <?php foreach ($topDishes as $t): ?>
                    <li>
                        <img src="<?= e(img_url($t['image'])) ?>" alt="">
                        <div class="grow"><strong><?= e($t['item_name']) ?></strong><small><?= (int)$t['qty'] ?> sold</small></div>
                        <span class="price" style="font-size:.95rem"><?= price($t['revenue']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Upcoming Reservations</h2><a href="<?= url('admin/reservations.php') ?>" class="card-link">All <?= icon('arrow') ?></a></div>
            <?php if (!$upcoming): ?><p class="muted">No upcoming reservations.</p><?php endif; ?>
            <ul class="mini-list">
                <?php foreach ($upcoming as $u): ?>
                    <li>
                        <span class="icon-circle" style="width:42px;height:42px"><?= icon('calendar') ?></span>
                        <div class="grow"><strong><?= e($u['name']) ?> · <?= (int)$u['guests'] ?> guests</strong><small><?= e(date('D d M', strtotime($u['reservation_date']))) ?> at <?= e(date('h:i A', strtotime($u['reservation_time']))) ?></small></div>
                        <?= status_badge($u['status']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
