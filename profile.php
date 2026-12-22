<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'My Account | Zaayka Desi Kitchen';

$uid = (int)$_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    } elseif (($_POST['form'] ?? '') === 'details') {
        $name    = clean($_POST['full_name'] ?? '', 100);
        $phone   = clean($_POST['phone'] ?? '', 20);
        $address = clean($_POST['address'] ?? '', 255);
        if ($name === '') $errors[] = 'Please enter your name.';
        if (!valid_phone($phone)) $errors[] = 'Please enter a valid phone number.';
        if (!$errors) {
            $pdo->prepare('UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?')->execute([$name, $phone, $address ?: null, $uid]);
            $_SESSION['user_name'] = $name;
            set_flash('success', 'Your details have been updated.');
            redirect('profile.php');
        }
    } elseif (($_POST['form'] ?? '') === 'password') {
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->execute([$uid]);
        $hash = $stmt->fetchColumn();
        $new = $_POST['new_password'] ?? '';
        if (!$hash || !password_verify($_POST['current_password'] ?? '', $hash)) $errors[] = 'Your current password is incorrect.';
        if (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
        if ($new !== ($_POST['confirm_password'] ?? '')) $errors[] = 'New passwords do not match.';
        if (!$errors) {
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
            set_flash('success', 'Your password has been changed.');
            redirect('profile.php');
        }
    }
}

$stmt = $pdo->prepare('SELECT full_name, email, phone, address, created_at FROM users WHERE id = ?');
$stmt->execute([$uid]);
$user = $stmt->fetch();
if (!$user) {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
    set_flash('error', 'Your account could not be found. Please log in again.');
    redirect('login.php');
}

$orders = $pdo->prepare('SELECT order_number, total, status, created_at, (SELECT SUM(quantity) FROM order_items WHERE order_id = orders.id) AS items FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$orders->execute([$uid]);
$orders = $orders->fetchAll();
$spent = array_sum(array_map(function ($o) { return $o['status'] !== 'Cancelled' ? $o['total'] : 0; }, $orders));

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-contact.jpg') ?>');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">My Account</span>
        <h1 class="anim-up d2">Hello, <?= e(explode(' ', $user['full_name'])[0]) ?>!</h1>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>
        <div class="profile-grid">
            <aside class="card reveal" style="text-align:center">
                <div class="avatar" style="margin:0 auto 16px"><?= e(mb_strtoupper(mb_substr($user['full_name'], 0, 1))) ?></div>
                <h3><?= e($user['full_name']) ?></h3>
                <p><?= e($user['email']) ?></p>
                <p class="muted">Member since <?= e(date('M Y', strtotime($user['created_at']))) ?></p>
                <div class="stats" style="grid-template-columns:1fr 1fr;margin-top:20px;gap:10px">
                    <div class="stat" style="padding:14px"><strong style="font-size:1.8rem"><?= count($orders) ?></strong><span>Orders</span></div>
                    <div class="stat" style="padding:14px"><strong style="font-size:1.1rem;padding:9px 0"><?= price($spent) ?></strong><span>Spent</span></div>
                </div>
                <a href="<?= url('menu.php') ?>" class="btn btn-gold btn-block" style="margin-top:20px">Order Again</a>
                <a href="<?= url('logout.php') ?>" class="btn btn-outline btn-block" style="margin-top:10px"><?= icon('logout') ?> Logout</a>
            </aside>

            <div>
                <h2 style="font-size:1.8rem;margin-bottom:18px">My Orders</h2>
                <?php if (!$orders): ?>
                    <div class="card empty-state"><p>You have not placed any orders yet.</p><a href="<?= url('menu.php') ?>" class="btn">Browse the Menu</a></div>
                <?php else: ?>
                    <div class="table-wrap reveal">
                        <table>
                            <thead><tr><th>Order No.</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td><strong><?= e($o['order_number']) ?></strong></td>
                                    <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
                                    <td><?= (int)$o['items'] ?></td>
                                    <td><?= price($o['total']) ?></td>
                                    <td><?= status_badge($o['status']) ?></td>
                                    <td><a class="card-link" href="<?= url('track-order.php?order=' . urlencode($o['order_number'])) ?>">Track <?= icon('arrow') ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="grid-2" style="gap:24px;margin-top:40px;align-items:start">
                    <form method="post" class="form-card reveal" style="margin:0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="form" value="details">
                        <h3>My Details</h3>
                        <label for="full_name">Full Name</label><input id="full_name" name="full_name" value="<?= e($user['full_name']) ?>" required>
                        <label for="phone" style="margin-top:14px">Phone</label><input id="phone" name="phone" value="<?= e($user['phone']) ?>" required>
                        <label for="address" style="margin-top:14px">Default Address</label><textarea id="address" name="address" style="min-height:80px"><?= e($user['address']) ?></textarea>
                        <div class="form-actions"><button type="submit" class="btn btn-small">Save Details</button></div>
                    </form>
                    <form method="post" class="form-card reveal" style="margin:0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="form" value="password">
                        <h3>Change Password</h3>
                        <label for="current_password">Current Password</label><input id="current_password" type="password" name="current_password" required>
                        <label for="new_password" style="margin-top:14px">New Password</label><input id="new_password" type="password" name="new_password" minlength="8" required>
                        <label for="confirm_password" style="margin-top:14px">Confirm New Password</label><input id="confirm_password" type="password" name="confirm_password" required>
                        <div class="form-actions"><button type="submit" class="btn btn-small">Update Password</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
