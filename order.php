<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Checkout | Zaayka Desi Kitchen';
require_login(); // Customers must log in so the order appears in their history

// Returns a valid coordinate or null
function coord_or_null($value, $limit) {
    if ($value === '' || !is_numeric($value)) return null;
    $f = (float)$value;
    return abs($f) <= $limit ? round($f, 7) : null;
}

$summary = cart_summary($pdo);
if (!$summary['items']) {
    set_flash('error', 'Your cart is empty. Add some dishes first.');
    redirect('menu.php');
}

// Pre-fill the form (and saved location) for logged-in customers
$form = [
    'name' => '', 'phone' => '', 'email' => '', 'address' => '',
    'location_note' => '', 'latitude' => '', 'longitude' => '',
    'payment' => 'cod', 'wallet' => '', 'notes' => '',
];
$hasSavedLocation = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT full_name, phone, email, address, location_note, latitude, longitude FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    if ($u = $stmt->fetch()) {
        $form['name'] = $u['full_name'];
        $form['phone'] = $u['phone'];
        $form['email'] = $u['email'];
        $form['address'] = (string)$u['address'];
        $form['location_note'] = (string)$u['location_note'];
        $form['latitude'] = (string)$u['latitude'];
        $form['longitude'] = (string)$u['longitude'];
        $hasSavedLocation = $form['location_note'] !== '';
    }
}

$errors = [];
$allowedPayments = ['cod', 'jazzcash', 'easypaisa'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }

    $form['name']          = clean($_POST['name'] ?? '', 100);
    $form['phone']         = clean($_POST['phone'] ?? '', 20);
    $form['email']         = clean($_POST['email'] ?? '', 150);
    $form['address']       = clean($_POST['address'] ?? '', 255);
    $form['location_note'] = clean($_POST['location_note'] ?? '', 255);
    $form['latitude']      = clean($_POST['latitude'] ?? '', 20);
    $form['longitude']     = clean($_POST['longitude'] ?? '', 20);
    $form['payment']       = $_POST['payment'] ?? '';
    $form['wallet']        = clean($_POST['wallet'] ?? '', 20);
    $form['notes']         = clean($_POST['notes'] ?? '', 500);

    if ($form['name'] === '') $errors[] = 'Please enter your full name.';
    if (!valid_phone($form['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (!valid_email($form['email'])) $errors[] = 'Please enter a valid email address.';
    if (strlen($form['address']) < 10) $errors[] = 'Please enter your full delivery address.';
    if (strlen($form['location_note']) < 3) $errors[] = 'Please enter your delivery location (area or nearest landmark).';
    if (!in_array($form['payment'], $allowedPayments, true)) $errors[] = 'Please choose a payment method.';
    if (in_array($form['payment'], ['jazzcash', 'easypaisa'], true) && !valid_phone($form['wallet'])) {
        $errors[] = 'Please enter the mobile number for your wallet payment.';
    }

    $lat = coord_or_null($form['latitude'], 90);
    $lng = coord_or_null($form['longitude'], 180);

    foreach ($summary['items'] as $item) {
        if (!$item['is_available']) {
            $errors[] = $item['name'] . ' is no longer available. Please remove it from your cart.';
        }
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $orderNumber = 'ZK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $paymentStatus = $form['payment'] === 'cod'
                ? 'Pay on delivery'
                : 'Paid (simulated) via ' . ($form['payment'] === 'jazzcash' ? 'JazzCash' : 'EasyPaisa');

            $stmt = $pdo->prepare('INSERT INTO orders (order_number, user_id, customer_name, phone, email, address, location_note, latitude, longitude, order_notes, payment_method, payment_status, subtotal, delivery_charge, total, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $orderNumber,
                $_SESSION['user_id'] ?? null,
                $form['name'],
                $form['phone'],
                $form['email'],
                $form['address'],
                $form['location_note'],
                $lat,
                $lng,
                $form['notes'] !== '' ? $form['notes'] : null,
                $form['payment'],
                $paymentStatus,
                $summary['subtotal'],
                $summary['delivery'],
                $summary['total'],
                'Pending',
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price, quantity, line_total) VALUES (?,?,?,?,?,?)');
            foreach ($summary['items'] as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['qty'], $item['line_total']]);
            }

            // Save the location to the customer's account for next time
            if (is_logged_in()) {
                $pdo->prepare('UPDATE users SET address = ?, location_note = ?, latitude = ?, longitude = ? WHERE id = ?')
                    ->execute([$form['address'], $form['location_note'], $lat, $lng, $_SESSION['user_id']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            set_flash('success', 'Thank you! Your order ' . $orderNumber . ' has been placed.');
            $_SESSION['just_ordered'] = $orderNumber;
            redirect('track-order.php?order=' . urlencode($orderNumber));
        } catch (Exception $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'We could not place your order. Please try again.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-cart.jpg') ?>');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Checkout</span>
        <h1 class="anim-up d2">Confirm Your Order</h1>
        <div class="breadcrumb anim-up d3"><a href="<?= url('cart.php') ?>">Cart</a> / <span>Checkout</span></div>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="cart-layout">
                <div class="form-card reveal" style="max-width:none;margin:0">
                    <?php if ($hasSavedLocation): ?>
                        <div class="alert alert-info"><?= icon('pin') ?> Your saved delivery address has been filled in. Change it if this order goes somewhere else.</div>
                    <?php endif; ?>

                    <h3><?= icon('user') ?> Your Details</h3>
                    <div class="form-grid">
                        <div><label for="name">Full Name</label><input id="name" name="name" value="<?= e($form['name']) ?>" autocomplete="name" required></div>
                        <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($form['phone']) ?>" placeholder="03XX-XXXXXXX" autocomplete="tel" required></div>
                        <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($form['email']) ?>" autocomplete="email" required></div>
                    </div>

                    <h3 style="margin-top:34px"><?= icon('pin') ?> Delivery Location</h3>
                    <div class="location-box">
                        <div class="form-grid">
                            <div class="full">
                                <label for="location_note">Area / Nearest Landmark</label>
                                <input id="location_note" name="location_note" value="<?= e($form['location_note']) ?>" placeholder="e.g. Near Liberty Market, Gulberg III" required>
                            </div>
                            <div class="full">
                                <label for="address">Full Delivery Address</label>
                                <textarea id="address" name="address" style="min-height:90px" placeholder="House no., street, block, city" required><?= e($form['address']) ?></textarea>
                            </div>
                            <div class="full">
                                <button type="button" id="detectLocation" class="btn btn-small btn-outline"><?= icon('navigation') ?> Use my current location</button>
                                <p id="locationStatus" class="field-hint"><?= $form['latitude'] !== '' ? '✓ GPS location saved from your last order.' : '' ?></p>
                                <input type="hidden" id="latitude" name="latitude" value="<?= e($form['latitude']) ?>">
                                <input type="hidden" id="longitude" name="longitude" value="<?= e($form['longitude']) ?>">
                            </div>
                        </div>
                    </div>

                    <h3 style="margin-top:34px"><?= icon('wallet') ?> Payment Method</h3>
                    <div class="pay-options">
                        <label class="pay-option"><input type="radio" name="payment" value="cod" <?= $form['payment'] === 'cod' ? 'checked' : '' ?>><span><?= icon('wallet') ?> Cash on Delivery</span></label>
                        <label class="pay-option"><input type="radio" name="payment" value="jazzcash" <?= $form['payment'] === 'jazzcash' ? 'checked' : '' ?>><span><?= icon('phone') ?> JazzCash</span></label>
                        <label class="pay-option"><input type="radio" name="payment" value="easypaisa" <?= $form['payment'] === 'easypaisa' ? 'checked' : '' ?>><span><?= icon('phone') ?> EasyPaisa</span></label>
                    </div>
                    <div id="walletRow" style="margin-top:16px">
                        <label for="wallet">Wallet Mobile Number</label>
                        <input id="wallet" name="wallet" value="<?= e($form['wallet']) ?>" placeholder="03XX-XXXXXXX">
                        <p class="field-hint">Wallet payments are simulated in this version. No real money is charged.</p>
                    </div>

                    <div style="margin-top:24px">
                        <label for="notes">Order Notes <span class="muted">(optional)</span></label>
                        <textarea id="notes" name="notes" style="min-height:80px" placeholder="e.g. less spicy, extra raita, ring the bell twice"><?= e($form['notes']) ?></textarea>
                    </div>
                </div>

                <aside class="summary-card reveal">
                    <h3>Your Order</h3>
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="summary-row" style="align-items:center;gap:12px">
                            <span style="display:flex;align-items:center;gap:10px">
                                <img src="<?= e(img_url($item['image'])) ?>" alt="" style="width:44px;height:44px;border-radius:8px;object-fit:cover">
                                <span><?= (int)$item['qty'] ?> &times; <?= e($item['name']) ?></span>
                            </span>
                            <span><?= price($item['line_total']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-row" style="border-top:1px solid var(--line);padding-top:12px;margin-top:6px"><span>Subtotal</span><span><?= price($summary['subtotal']) ?></span></div>
                    <div class="summary-row"><span>Delivery</span><span><?= $summary['delivery'] > 0 ? price($summary['delivery']) : 'Free' ?></span></div>
                    <div class="summary-row total"><span>Total</span><span><?= price($summary['total']) ?></span></div>
                    <button type="submit" class="btn btn-gold btn-block" style="margin-top:18px"><?= icon('check') ?> Place Order</button>
                    <p class="field-hint" style="text-align:center;margin-top:12px">Estimated delivery: 35–50 minutes</p>
                </aside>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
