<?php
require_once __DIR__ . '/functions.php';
$pageTitle   = $pageTitle ?? 'Admin | Zaayka';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash       = get_flash();

// Counters for the sidebar badges
$badge = [
    'orders'       => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn(),
    'reservations' => (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'Pending'")->fetchColumn(),
    'catering'     => (int)$pdo->query("SELECT COUNT(*) FROM catering_inquiries WHERE status = 'New'")->fetchColumn(),
    'messages'     => (int)$pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn(),
    'reviews'      => (int)$pdo->query('SELECT COUNT(*) FROM reviews WHERE is_approved = 0')->fetchColumn(),
];

$adminNav = [
    'Overview' => [
        'dashboard.php' => ['Dashboard', 'grid', 0],
    ],
    'Sales' => [
        'orders.php'       => ['Orders', 'receipt', $badge['orders']],
        'reservations.php' => ['Reservations', 'calendar', $badge['reservations']],
        'catering.php'     => ['Catering', 'party', $badge['catering']],
        'customers.php'    => ['Customers', 'users', 0],
    ],
    'Content' => [
        'menu.php'       => ['Menu Items', 'utensils', 0],
        'categories.php' => ['Categories', 'file', 0],
        'gallery.php'    => ['Gallery', 'image', 0],
        'blogs.php'      => ['Blog Posts', 'file', 0],
        'branches.php'   => ['Branches', 'store', 0],
        'reviews.php'    => ['Reviews', 'star', $badge['reviews']],
        'messages.php'   => ['Messages', 'inbox', $badge['messages']],
    ],
    'System' => [
        'settings.php' => ['Settings', 'settings', 0],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="<?= url('assets/images/site/favicon.svg') ?>" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=3">
    <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=3">
</head>
<body class="admin-body">
<div class="admin-wrap">
    <aside class="admin-side" id="adminSide">
        <a href="<?= url('admin/dashboard.php') ?>" class="logo">
            <span class="logo-mark">Z</span>
            <span class="logo-text"><span class="logo-main">ZAAYKA</span><span class="logo-sub">ADMIN PANEL</span></span>
        </a>
        <nav class="admin-nav">
            <?php foreach ($adminNav as $group => $links): ?>
                <span class="nav-group"><?= e($group) ?></span>
                <?php foreach ($links as $file => [$label, $ic, $count]): ?>
                    <a href="<?= url('admin/' . $file) ?>" class="<?= $currentPage === $file || ($currentPage === 'order-view.php' && $file === 'orders.php') ? 'active' : '' ?>">
                        <?= icon($ic) ?><span><?= e($label) ?></span>
                        <?php if ($count > 0): ?><em class="nav-badge"><?= $count ?></em><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </nav>
        <div class="side-foot">
            <a href="<?= url('index.php') ?>" target="_blank"><?= icon('external') ?><span>View Website</span></a>
            <a href="<?= url('admin/logout.php') ?>"><?= icon('logout') ?><span>Logout</span></a>
        </div>
    </aside>
    <div class="admin-backdrop" id="adminBackdrop"></div>

    <div class="admin-main-wrap">
        <header class="admin-top">
            <button class="admin-burger" id="adminBurger" aria-label="Open menu"><?= icon('menu') ?></button>
            <div class="admin-top-title"><?= e(preg_replace('/\s*\|.*$/', '', $pageTitle)) ?></div>
            <div class="admin-top-right">
                <a href="<?= url('admin/orders.php?status=Pending') ?>" class="icon-btn" title="Pending orders"><?= icon('receipt') ?><?php if ($badge['orders']): ?><span class="cart-count"><?= $badge['orders'] ?></span><?php endif; ?></a>
                <div class="admin-user">
                    <span class="avatar sm"><?= e(mb_strtoupper(mb_substr($_SESSION['admin_name'] ?? 'A', 0, 1))) ?></span>
                    <div><strong><?= e($_SESSION['admin_name'] ?? '') ?></strong><small><?= is_super_admin() ? 'Super Admin' : 'Manager' ?></small></div>
                </div>
            </div>
        </header>
        <main class="admin-main">
            <div class="toast-wrap" id="toastWrap">
                <?php if ($flash): ?>
                    <div class="toast toast-<?= e($flash['type']) ?> show"><?= icon($flash['type'] === 'success' ? 'check' : 'x') ?><span><?= e($flash['message']) ?></span></div>
                <?php endif; ?>
            </div>
