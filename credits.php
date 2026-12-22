<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Photo Credits | Zaayka Desi Kitchen';
$credits = is_file(__DIR__ . '/includes/photo_credits.php') ? include __DIR__ . '/includes/photo_credits.php' : [];
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="padding:100px 0 60px">
    <div class="container">
        <span class="eyebrow anim-up d1">Thank You</span>
        <h1 class="anim-up d2">Photo Credits</h1>
        <p class="anim-up d3">Sample food photos come from Wikimedia Commons under free licences. Replace them with your own photos any time from the admin panel.</p>
    </div>
</section>
<section>
    <div class="container" style="max-width:900px">
        <ul class="credits-list">
            <?php foreach ($credits as $file => $c): ?>
                <li>
                    <img src="<?= e(url($file)) ?>" alt="" loading="lazy">
                    <div>
                        <strong style="color:var(--cream)"><?= e($c['title']) ?></strong><br>
                        by <?= e($c['artist'] ?: 'Unknown') ?> · <a href="<?= e($c['licurl'] ?: $c['page']) ?>" target="_blank" rel="noopener"><?= e($c['lic']) ?></a> ·
                        <a href="<?= e($c['page']) ?>" target="_blank" rel="noopener">source</a><?= !empty($c['note']) ? ' · ' . e($c['note']) : '' ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$credits): ?><p class="empty">All photos on this website belong to Zaayka Desi Kitchen.</p><?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
