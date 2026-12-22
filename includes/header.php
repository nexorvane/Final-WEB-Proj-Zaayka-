<?php
require_once __DIR__ . '/functions.php';
$pageTitle   = $pageTitle ?? 'Zaayka Desi Kitchen';
$pageDesc    = $pageDesc ?? 'Zaayka Desi Kitchen – authentic Pakistani karahi, charcoal BBQ and dum biryani. Order online, reserve a table or book catering.';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash       = get_flash();
$bodyClass   = $bodyClass ?? '';
$navLinks = [
    'index.php'     => 'Home',
    'menu.php'      => 'Menu',
    'about.php'     => 'About',
    'catering.php'  => 'Catering',
    'gallery.php'   => 'Gallery',
    'locations.php' => 'Locations',
    'blogs.php'     => 'Blog',
    'contact.php'   => 'Contact',
];
$announcement = setting('announcement');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#140e0a">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:image" content="<?= e(url('assets/images/site/hero.jpg')) ?>">
    <link rel="icon" href="<?= url('assets/images/site/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=3">
    <noscript><style>.reveal,.reveal-left,.reveal-right,.reveal-zoom,.anim-up,.anim-zoom{opacity:1!important;transform:none!important}.preloader{display:none!important}</style></noscript>
</head>
<body class="<?= e($bodyClass) ?>">

<div class="preloader" id="preloader" aria-hidden="true">
    <div class="preloader-inner">
        <span class="preloader-logo">ZAAYKA</span>
        <span class="preloader-bar"><span></span></span>
    </div>
</div>

<?php if ($announcement): ?>
<div class="topbar">
    <div class="container topbar-inner">
        <span class="topbar-msg"><?= icon('flame') ?> <?= e($announcement) ?></span>
        <span class="topbar-contact">
            <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('phone'))) ?>"><?= icon('phone') ?> <?= e(setting('phone')) ?></a>
            <span class="hide-sm"><?= icon('clock') ?> <?= e(setting('opening_hours')) ?></span>
        </span>
    </div>
</div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
    <div class="container nav-wrap">
        <a href="<?= url('index.php') ?>" class="logo" aria-label="Zaayka home">
            <span class="logo-mark">Z</span>
            <span class="logo-text">
                <span class="logo-main">ZAAYKA</span>
                <span class="logo-sub">DESI KITCHEN</span>
            </span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="Main">
            <?php foreach ($navLinks as $file => $label): ?>
                <a href="<?= url($file) ?>" class="<?= $currentPage === $file ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <div class="mobile-only mobile-actions">
                <?php if (is_logged_in()): ?>
                    <a href="<?= url('profile.php') ?>"><?= icon('user') ?> My Account</a>
                    <a href="<?= url('logout.php') ?>"><?= icon('logout') ?> Logout</a>
                <?php else: ?>
                    <a href="<?= url('login.php') ?>"><?= icon('user') ?> Login / Register</a>
                <?php endif; ?>
                <a href="<?= url('reservation.php') ?>" class="btn btn-outline">Reserve a Table</a>
            </div>
        </nav>

        <div class="nav-actions">
            <a href="<?= url(is_logged_in() ? 'profile.php' : 'login.php') ?>" class="icon-btn hide-md" aria-label="<?= is_logged_in() ? 'My account' : 'Login' ?>" title="<?= is_logged_in() ? 'My account' : 'Login' ?>"><?= icon('user') ?></a>
            <a href="<?= url('cart.php') ?>" class="icon-btn cart-btn" aria-label="Cart">
                <?= icon('cart') ?>
                <span class="cart-count <?= cart_count() ? '' : 'is-empty' ?>" id="cartCount"><?= cart_count() ?></span>
            </a>
            <a href="<?= url('menu.php') ?>" class="btn btn-gold btn-order hide-sm">Order Now</a>
            <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<div class="toast-wrap" id="toastWrap" aria-live="polite">
    <?php if ($flash): ?>
        <div class="toast toast-<?= e($flash['type']) ?> show">
            <?= icon($flash['type'] === 'success' ? 'check' : 'x') ?>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?>
</div>

<main>
