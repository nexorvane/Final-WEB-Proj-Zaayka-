<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Admin Login | Zaayka';

if (is_admin()) redirect('admin/dashboard.php');

// Simple brute-force protection: 5 wrong tries locks the form for 5 minutes
$_SESSION['admin_fails'] = $_SESSION['admin_fails'] ?? 0;
$lockedUntil = $_SESSION['admin_lock'] ?? 0;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (time() < $lockedUntil) {
        $error = 'Too many failed attempts. Please wait a few minutes and try again.';
    } elseif (!csrf_valid()) {
        $error = 'Your form expired. Please try again.';
    } else {
        $username = clean($_POST['username'] ?? '', 50);
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name, role FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            unset($_SESSION['admin_fails'], $_SESSION['admin_lock']);
            try { $pdo->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$admin['id']]); } catch (PDOException $ex) {}
            set_flash('success', 'Welcome back, ' . $admin['full_name'] . '!');
            redirect('admin/dashboard.php');
        }
        $_SESSION['admin_fails']++;
        if ($_SESSION['admin_fails'] >= 5) {
            $_SESSION['admin_lock'] = time() + 300;
            $_SESSION['admin_fails'] = 0;
        }
        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="<?= url('assets/images/site/favicon.svg') ?>" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=3">
    <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=3">
</head>
<body class="admin-body">
<div class="admin-login">
    <div class="admin-login-art">
        <img src="<?= url('assets/images/site/hero.jpg') ?>" alt="">
        <div class="quote">
            <span class="script">Zaayka Admin</span>
            <h2>Manage orders, menu and bookings in one place.</h2>
        </div>
    </div>
    <div class="admin-login-form">
        <div class="form-card">
            <div style="text-align:center;margin-bottom:26px">
                <span class="logo-mark" style="margin:0 auto 14px;width:58px;height:58px;font-size:1.8rem"><span>Z</span></span>
                <h2 style="font-size:1.7rem">Welcome back</h2>
                <p class="muted">Sign in to the Zaayka dashboard</p>
            </div>
            <?= show_errors($error ? [$error] : []) ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <label for="username">Username</label>
                <input id="username" name="username" autocomplete="username" required autofocus>
                <label for="password" style="margin-top:16px">Password</label>
                <div class="pw-wrap">
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    <button type="button" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Show password"><?= icon('eye') ?></button>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold btn-block"><?= icon('lock') ?> Sign In</button></div>
            </form>
            <p class="form-links"><a href="<?= url('index.php') ?>">&larr; Back to website</a></p>
        </div>
    </div>
</div>
<div class="toast-wrap" id="toastWrap"></div>
<script src="<?= url('assets/js/script.js') ?>?v=3"></script>
</body>
</html>
