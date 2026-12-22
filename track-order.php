<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Track Your Order | Zaayka Desi Kitchen';

$searchNo = clean($_GET['order'] ?? '', 40);
$order = null;
$items = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchNo = strtoupper(clean($_POST['order_number'] ?? '', 40));
    redirect('track-order.php?order=' . urlencode($searchNo));
}
$searchNo = strtoupper($searchNo);

if ($searchNo !== '') {
    $searched = true;
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ?');
    $stmt->execute([$searchNo]);
    $order = $stmt->fetch();
    if ($order) {
        $itemStmt = $pdo->prepare('SELECT item_name, unit_price, quantity, line_total FROM order_items WHERE order_id = ?');
        $itemStmt->execute([$order['id']]);
        $items = $itemStmt->fetchAll();
    }
}

$steps = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered'];
$currentIndex = $order ? array_search($order['status'], $steps, true) : false;

$stepIcons = ['receipt', 'check', 'chef', 'truck', 'heart'];
$barWidth = ($currentIndex !== false) ? round($currentIndex / (count($steps) - 1) * 80) . '%' : '0%';
$justOrdered = ($_SESSION['just_ordered'] ?? '') === $searchNo;
unset($_SESSION['just_ordered']);

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-cart.jpg') ?>');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Order Tracking</span>
        <h1 class="anim-up d2"><?= $justOrdered ? 'Thank You for Your Order!' : 'Track Your Order' ?></h1>
    </div>
</section>

<section>
    <div class="container" style="max-width:900px">
        <form method="post" class="form-card reveal" style="margin-bottom:40px;max-width:none">
            <?= csrf_field() ?>
            <label for="order_number">Order Number</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <input id="order_number" name="order_number" placeholder="e.g. ZK-261205-A1B2C3" value="<?= e($searchNo) ?>" required style="flex:1;min-width:200px">
                <button type="submit" class="btn"><?= icon('search') ?> Track</button>
            </div>
        </form>

        <?php if ($searched && !$order): ?>
            <div class="alert alert-error">No order found with that number. Please check and try again.</div>
        <?php endif; ?>

        <?php if ($order): ?>
            <div class="form-card reveal" style="max-width:none">
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start">
                    <div>
                        <span class="eyebrow" style="margin-bottom:4px">Order</span>
                        <h2 style="font-size:1.8rem"><?= e($order['order_number']) ?></h2>
                        <p class="muted">Placed on <?= e(date('d M Y, h:i A', strtotime($order['created_at']))) ?></p>
                    </div>
                    <?= status_badge($order['status']) ?>
                </div>

                <?php if ($order['status'] === 'Cancelled'): ?>
                    <div class="alert alert-error" style="margin-top:24px">This order has been cancelled. Please contact us on <?= e(setting('phone')) ?> for help.</div>
                <?php else: ?>
                    <ol class="tracker">
                        <span class="bar" style="width:0" data-width="<?= e($barWidth) ?>"></span>
                        <?php foreach ($steps as $i => $step): ?>
                            <li class="<?= ($currentIndex !== false && $i <= $currentIndex) ? 'done' : '' ?> <?= $currentIndex === $i ? 'current' : '' ?>">
                                <span class="dot"><?= icon($stepIcons[$i]) ?></span><?= e($step) ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <div class="grid-2" style="gap:20px;align-items:start;margin-bottom:20px">
                    <div>
                        <p class="muted">Delivery to</p>
                        <p><?= e($order['customer_name']) ?><br><?= e($order['address']) ?></p>
                    </div>
                    <div>
                        <p class="muted">Payment</p>
                        <p><?= e($order['payment_status']) ?></p>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th style="text-align:right">Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= e($it['item_name']) ?></td>
                                <td><?= price($it['unit_price']) ?></td>
                                <td><?= (int)$it['quantity'] ?></td>
                                <td style="text-align:right"><?= price($it['line_total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr><td colspan="3">Delivery</td><td style="text-align:right"><?= $order['delivery_charge'] > 0 ? price($order['delivery_charge']) : 'Free' ?></td></tr>
                        <tr><td colspan="3"><strong>Total</strong></td><td style="text-align:right" class="price"><?= price($order['total']) ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="field-hint" style="margin-top:16px">Refresh this page to see the latest status. Questions? Call <?= e(setting('phone')) ?>.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
