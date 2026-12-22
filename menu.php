<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Menu | Zaayka Desi Kitchen';
$pageDesc  = 'Full menu of Zaayka Desi Kitchen: BBQ, karahi, handi, biryani, appetizers, drinks and desserts. Prices in PKR.';

$categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY sort_order, name')->fetchAll();
$rows = $pdo->query('SELECT * FROM menu_items ORDER BY is_available DESC, is_signature DESC, name')->fetchAll();
$grouped = [];
foreach ($rows as $row) {
    $grouped[$row['category_id']][] = $row;
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-menu.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Our Menu</span>
        <h1 class="anim-up d2">Taste the Tradition</h1>
        <p class="anim-up d3">Freshly cooked after you order &middot; All prices in PKR</p>
        <div class="breadcrumb anim-up d4"><a href="<?= url('index.php') ?>">Home</a> / <span>Menu</span></div>
    </div>
</section>

<div class="menu-toolbar">
    <div class="container">
        <div class="filter-bar" data-filter-group=".menu-section">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): if (empty($grouped[$cat['id']])) continue; ?>
                <button class="filter-btn" data-filter="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="search-box">
            <?= icon('search') ?>
            <input type="search" id="menuSearch" placeholder="Search dishes..." aria-label="Search dishes">
        </div>
    </div>
</div>

<section style="padding-top:20px">
    <div class="container">
        <?php foreach ($categories as $cat): if (empty($grouped[$cat['id']])) continue; ?>
            <div class="menu-section" id="<?= e($cat['slug']) ?>" data-category="<?= e($cat['slug']) ?>">
                <div class="menu-category-title reveal">
                    <h2><?= e($cat['name']) ?></h2>
                    <span class="count"><?= count($grouped[$cat['id']]) ?> dishes</span>
                </div>
                <div class="grid">
                    <?php foreach ($grouped[$cat['id']] as $item): ?>
                        <?= food_card($item, 'menu.php') ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="no-results" id="noResults">No dishes match your search. Try “karahi” or “kabab”.</p>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
