<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
    } elseif (($_POST['action'] ?? '') === 'delete' && is_super_admin()) {
        $pdo->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
        set_flash('success', 'Order deleted.');
        redirect('admin/orders.php');
    } elseif (in_array($_POST['status'] ?? '', $statuses, true)) {
        $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
        set_flash('success', 'Status updated to "' . $_POST['status'] . '".');
    }
    redirect('admin/order-view.php?id=' . $id);
}

$stmt = $pdo->prepare('SELECT o.*, u.email AS account_email FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('admin/orders.php');
}
$items = $pdo->prepare('SELECT oi.*, m.image FROM order_items oi LEFT JOIN menu_items m ON m.id = oi.menu_item_id WHERE oi.order_id = ?');
$items->execute([$id]);
$items = $items->fetchAll();

$pageTitle = 'Order ' . $order['order_number'] . ' | Zaayka Admin';
$hasGps = $order['latitude'] !== null && $order['longitude'] !== null;
$mapQuery = $hasGps ? $order['latitude'] . ',' . $order['longitude'] : $order['address'];

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="panel-head no-print">
    <div>
        <a href="<?= url('admin/orders.php') ?>" class="card-link">&larr; All orders</a>
        <h1 style="margin-top:6px"><?= e($order['order_number']) ?></h1>
        <p class="muted">Placed <?= e(date('l, d M Y \a\t h:i A', strtotime($order['created_at']))) ?> · <?= e(time_ago($order['created_at'])) ?></p>
    </div>
    <div class="row-actions">
        <?= status_badge($order['status']) ?>
        <button onclick="window.print()" class="btn btn-small btn-outline"><?= icon('print') ?> Print Receipt</button>
    </div>
</div>

<div class="admin-grid-2">
    <div>
        <div class="panel">
            <div class="panel-head"><h2>Items</h2></div>
            <ul class="mini-list">
                <?php foreach ($items as $it): ?>
                    <li>
                        <img src="<?= e(img_url($it['image'])) ?>" alt="">
                        <div class="grow"><strong><?= e($it['item_name']) ?></strong><small><?= (int)$it['quantity'] ?> × <?= price($it['unit_price']) ?></small></div>
                        <span><?= price($it['line_total']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="summary-row" style="margin-top:14px"><span>Subtotal</span><span><?= price($order['subtotal']) ?></span></div>
            <div class="summary-row"><span>Delivery</span><span><?= $order['delivery_charge'] > 0 ? price($order['delivery_charge']) : 'Free' ?></span></div>
            <div class="summary-row total"><span>Total</span><span><?= price($order['total']) ?></span></div>
            <?php if (!empty($order['order_notes'])): ?>
                <div class="alert alert-info" style="margin-top:16px"><strong>Customer note:</strong> <?= e($order['order_notes']) ?></div>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-head"><h2>Delivery Location</h2>
                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($mapQuery) ?>" target="_blank" rel="noopener" class="btn btn-small btn-outline"><?= icon('navigation') ?> Open in Google Maps</a>
            </div>
            <dl class="detail-list" style="margin-bottom:16px">
                <dt>Address</dt><dd><?= e($order['address']) ?></dd>
                <dt>Landmark</dt><dd><?= e($order['location_note'] ?: '—') ?></dd>
                <dt>GPS</dt><dd><?= $hasGps ? e($order['latitude'] . ', ' . $order['longitude']) : 'Not shared' ?></dd>
            </dl>
            <iframe class="branch-map no-print" style="height:260px;border-radius:10px" loading="lazy" title="Delivery map"
                src="https://maps.google.com/maps?q=<?= urlencode($mapQuery) ?>&z=15&output=embed"></iframe>
        </div>
    </div>

    <div>
        <div class="panel no-print">
            <div class="panel-head"><h2>Update Status</h2></div>
            <form method="post">
                <?= csrf_field() ?>
                <div class="breakdown">
                    <?php foreach ($statuses as $s): ?>
                        <button type="submit" name="status" value="<?= e($s) ?>" class="btn btn-small <?= $order['status'] === $s ? 'btn-gold' : 'btn-outline' ?>" style="justify-content:flex-start"><?= $order['status'] === $s ? icon('check') : '' ?> <?= e($s) ?></button>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Customer</h2></div>
            <dl class="detail-list">
                <dt>Name</dt><dd><?= e($order['customer_name']) ?></dd>
                <dt>Phone</dt><dd><a href="tel:<?= e($order['phone']) ?>" class="text-gold"><?= e($order['phone']) ?></a></dd>
                <dt>Email</dt><dd><?= e($order['email']) ?></dd>
                <dt>Account</dt><dd><?= $order['user_id'] ? 'Registered customer' : 'Guest' ?></dd>
                <dt>Payment</dt><dd><?= e(strtoupper($order['payment_method'])) ?> · <?= e($order['payment_status']) ?></dd>
            </dl>
            <a href="https://wa.me/<?= e(preg_replace('/^0/', '92', preg_replace('/\D/', '', $order['phone']))) ?>?text=<?= urlencode('Assalam o Alaikum ' . $order['customer_name'] . ', your Zaayka order ' . $order['order_number'] . ' is now: ' . $order['status']) ?>" target="_blank" rel="noopener" class="btn btn-small btn-block no-print" style="margin-top:18px;background:#25d366;border-color:#25d366"><?= icon('whatsapp') ?> Message on WhatsApp</a>
        </div>
        <?php if (is_super_admin()): ?>
        <form method="post" class="no-print" style="margin-top:16px;text-align:right">
            <?= csrf_field() ?>
            <button type="submit" name="action" value="delete" class="remove-btn" data-confirm="Permanently delete this order?"><?= icon('trash') ?> Delete order</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
