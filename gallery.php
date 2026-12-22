<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Gallery | Zaayka Desi Kitchen';
$photos = $pdo->query('SELECT category, title, image FROM gallery ORDER BY id DESC')->fetchAll();
$categories = ['food' => 'Food', 'bbq' => 'BBQ', 'interior' => 'Restaurant', 'events' => 'Events', 'catering' => 'Catering'];
$used = array_unique(array_column($photos, 'category'));
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-gallery.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Gallery</span>
        <h1 class="anim-up d2">Moments at Zaayka</h1>
        <p class="anim-up d3">A taste of our food, our kitchen and the celebrations we've been part of.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="filter-bar center" data-filter-group=".gallery-item">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $key => $label): if (!in_array($key, $used, true)) continue; ?>
                <button class="filter-btn" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
        <?php if (!$photos): ?><p class="empty">Photos coming soon.</p><?php endif; ?>
        <div class="gallery-grid">
            <?php foreach ($photos as $p): ?>
                <a href="<?= e(img_url($p['image'])) ?>" class="gallery-item reveal" data-category="<?= e($p['category']) ?>" data-title="<?= e($p['title']) ?>">
                    <img src="<?= e(img_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                    <div class="g-cap"><span><?= e($categories[$p['category']] ?? $p['category']) ?></span><strong><?= e($p['title']) ?></strong></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
