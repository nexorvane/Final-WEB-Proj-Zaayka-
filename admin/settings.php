<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Settings | Zaayka Admin';

$fields = [
    'phone'             => ['Phone Number', 'text', 'Shown in the header, footer and contact page'],
    'whatsapp'          => ['WhatsApp Number', 'text', 'International format without + (e.g. 923001234567)'],
    'email'             => ['Email Address', 'email', ''],
    'address'           => ['Main Address', 'text', ''],
    'opening_hours'     => ['Opening Hours', 'text', ''],
    'delivery_charge'   => ['Delivery Charge (PKR)', 'number', ''],
    'free_delivery_min' => ['Free Delivery Above (PKR)', 'number', 'Set 0 to always charge delivery'],
    'facebook'          => ['Facebook Page Link', 'url', ''],
    'instagram'         => ['Instagram Link', 'url', ''],
    'announcement'      => ['Top Announcement Bar', 'text', 'Leave empty to hide the bar'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/settings.php');
    }
    $form = $_POST['form'] ?? '';

    if ($form === 'site') {
        $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($fields as $key => $f) {
            $val = clean($_POST[$key] ?? '', 500);
            if ($f[1] === 'number') $val = (string)max(0, (int)$val);
            $stmt->execute([$key, $val]);
        }
        set_flash('success', 'Website settings saved.');

    } elseif ($form === 'password') {
        $s = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $s->execute([$_SESSION['admin_id']]);
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($_POST['current_password'] ?? '', (string)$s->fetchColumn())) {
            set_flash('error', 'Current password is incorrect.');
        } elseif (strlen($new) < 8) {
            set_flash('error', 'New password must be at least 8 characters.');
        } elseif ($new !== ($_POST['confirm_password'] ?? '')) {
            set_flash('error', 'New passwords do not match.');
        } else {
            $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            set_flash('success', 'Your password has been changed.');
        }

    } elseif ($form === 'add_admin' && is_super_admin()) {
        $u = clean($_POST['username'] ?? '', 50);
        $n = clean($_POST['full_name'] ?? '', 100);
        $p = $_POST['password'] ?? '';
        $r = ($_POST['role'] ?? '') === 'super_admin' ? 'super_admin' : 'manager';
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $u) || $n === '' || strlen($p) < 8) {
            set_flash('error', 'Username (3+ letters/numbers), name and an 8+ character password are required.');
        } else {
            try {
                $pdo->prepare('INSERT INTO admins (username, password_hash, full_name, role) VALUES (?,?,?,?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT), $n, $r]);
                set_flash('success', 'Staff account "' . $u . '" created.');
            } catch (PDOException $ex) {
                set_flash('error', 'That username is already taken.');
            }
        }

    } elseif ($form === 'delete_admin' && is_super_admin()) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['admin_id']) {
            set_flash('error', 'You cannot delete your own account.');
        } else {
            $pdo->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]);
            set_flash('success', 'Staff account removed.');
        }
    }
    redirect('admin/settings.php');
}

$admins = $pdo->query('SELECT id, username, full_name, role, last_login FROM admins ORDER BY id')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Settings</h1>
<p class="page-sub">Business details used across the website, your password and staff accounts.</p>

<form method="post" class="panel admin-section">
    <?= csrf_field() ?><input type="hidden" name="form" value="site">
    <div class="panel-head"><h2>Website Details</h2></div>
    <div class="form-grid">
        <?php foreach ($fields as $key => [$label, $type, $hint]): ?>
            <div class="<?= in_array($key, ['address', 'announcement'], true) ? 'full' : '' ?>">
                <label for="<?= $key ?>"><?= e($label) ?></label>
                <input id="<?= $key ?>" type="<?= $type ?>" name="<?= $key ?>" value="<?= e(setting($key)) ?>" <?= $type === 'number' ? 'min="0"' : '' ?>>
                <?php if ($hint): ?><p class="field-hint"><?= e($hint) ?></p><?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold"><?= icon('check') ?> Save Settings</button></div>
</form>

<div class="admin-grid-even">
    <form method="post" class="panel">
        <?= csrf_field() ?><input type="hidden" name="form" value="password">
        <h2 style="margin-bottom:16px">Change My Password</h2>
        <label for="current_password">Current Password</label><input id="current_password" type="password" name="current_password" required>
        <label for="new_password" style="margin-top:14px">New Password</label><input id="new_password" type="password" name="new_password" minlength="8" required>
        <label for="confirm_password" style="margin-top:14px">Confirm New Password</label><input id="confirm_password" type="password" name="confirm_password" required>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn"><?= icon('lock') ?> Update Password</button></div>
    </form>

    <div class="panel">
        <h2 style="margin-bottom:16px">Staff Accounts</h2>
        <ul class="mini-list">
            <?php foreach ($admins as $a): ?>
                <li>
                    <span class="avatar sm"><?= e(mb_strtoupper(mb_substr($a['full_name'], 0, 1))) ?></span>
                    <div class="grow"><strong><?= e($a['full_name']) ?> <span class="muted">@<?= e($a['username']) ?></span></strong><small><?= $a['role'] === 'super_admin' ? 'Super Admin' : 'Manager' ?> · last login <?= $a['last_login'] ? e(time_ago($a['last_login'])) : 'never' ?></small></div>
                    <?php if (is_super_admin() && (int)$a['id'] !== (int)$_SESSION['admin_id']): ?>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="delete_admin"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="act danger" data-confirm="Remove this staff account?"><?= icon('trash') ?></button></form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (is_super_admin()): ?>
            <form method="post" style="margin-top:20px;border-top:1px solid var(--line);padding-top:18px">
                <?= csrf_field() ?><input type="hidden" name="form" value="add_admin">
                <h3 style="font-size:1.05rem;margin-bottom:12px">Add Staff Member</h3>
                <div class="form-grid">
                    <div><label for="full_name">Full Name</label><input id="full_name" name="full_name" required></div>
                    <div><label for="username">Username</label><input id="username" name="username" required></div>
                    <div><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" required></div>
                    <div><label for="role">Role</label><select id="role" name="role"><option value="manager">Manager</option><option value="super_admin">Super Admin</option></select></div>
                </div>
                <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-small"><?= icon('plus') ?> Create Account</button></div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
