<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Orders | Zaayka Admin';

$statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
$filter = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';
$search = clean($_GET['q'] ?? '', 60);
$back = 'admin/orders.php?' . http_build_query(array_filter(['status' => $filter, 'q' => $search]));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect($back);
    }
    $orderId = (int)($_POST['order_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete' && is_super_admin()) {
        $pdo->prepare('DELETE FROM orders WHERE id = ?')->execute([$orderId]);
        set_flash('success', 'Order deleted.');
    } else {
        $newStatus = $_POST['status'] ?? '';
        if (in_array($newStatus, $statuses, true)) {
            $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$newStatus, $orderId]);
            set_flash('success', 'Order status updated to "' . $newStatus . '".');
        }
    }
    redirect($back);
}

$counts = $pdo->query('SELECT status, COUNT(*) FROM orders GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$all = array_sum($counts);

$sql = "SELECT o.*, (SELECT GROUP_CONCAT(CONCAT(quantity, '× ', item_name) SEPARATOR ', ') FROM order_items WHERE order_id = o.id) AS items
        FROM orders o WHERE 1";
$params = [];
if ($filter) { $sql .= ' AND o.status = ?'; $params[] = $filter; }
if ($search !== '') {
    $sql .= ' AND (o.order_number LIKE ? OR o.customer_name LIKE ? OR o.phone LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY o.created_at DESC LIMIT 300';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Orders</h1>
<p class="page-sub">Confirm new orders, move them through the kitchen and mark them delivered.</p>

<div class="toolbar">
    <div class="tabs">
        <a href="<?= url('admin/orders.php') ?>" class="<?= $filter === '' ? 'active' : '' ?>">All<em><?= $all ?></em></a>
        <?php foreach ($statuses as $s): ?>
            <a href="<?= url('admin/orders.php?status=' . urlencode($s)) ?>" class="<?= $filter === $s ? 'active' : '' ?>"><?= e($s) ?><em><?= (int)($counts[$s] ?? 0) ?></em></a>
        <?php endforeach; ?>
    </div>
    <form method="get" class="search-box" style="margin-left:auto">
        <?php if ($filter): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
        <?= icon('search') ?>
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Order no., name or phone">
    </form>
</div>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead>
            <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Update</th><th></th></tr>
        </thead>
        <tbody>
        <?php if (!$orders): ?>
            <tr><td colspan="8" class="empty">No orders found.</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>
                    <a href="<?= url('admin/order-view.php?id=' . (int)$o['id']) ?>" class="text-gold"><strong><?= e($o['order_number']) ?></strong></a><br>
                    <span class="muted text-sm"><?= e(date('d M, h:i A', strtotime($o['created_at']))) ?></span>
                </td>
                <td><?= e($o['customer_name']) ?><br><a href="tel:<?= e($o['phone']) ?>" class="muted text-sm"><?= e($o['phone']) ?></a></td>
                <td class="text-sm"><div class="clip" title="<?= e($o['items']) ?>"><?= e($o['items']) ?></div></td>
                <td><strong><?= price($o['total']) ?></strong></td>
                <td class="text-sm"><?= e($o['payment_status']) ?></td>
                <td><?= status_badge($o['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                        <select name="status" onchange="this.form.submit()" aria-label="Change status">
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= e($s) ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td><a href="<?= url('admin/order-view.php?id=' . (int)$o['id']) ?>" class="act" title="View order"><?= icon('eye') ?></a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
