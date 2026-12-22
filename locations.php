<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Locations | Zaayka Desi Kitchen';
$branches = $pdo->query('SELECT * FROM branches WHERE is_active = 1 ORDER BY city, name')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/gallery/interior.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Find Us</span>
        <h1 class="anim-up d2">Our Branches</h1>
        <p class="anim-up d3">Dine in, take away or order for delivery from a branch near you.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid-3">
            <?php foreach ($branches as $b): ?>
                <article class="branch-card reveal">
                    <iframe class="branch-map" loading="lazy" title="Map of <?= e($b['name']) ?>"
                        src="https://maps.google.com/maps?q=<?= urlencode($b['address']) ?>&output=embed"></iframe>
                    <div class="branch-body">
                        <span class="eyebrow" style="margin-bottom:6px"><?= e($b['city']) ?></span>
                        <h3><?= e($b['name']) ?></h3>
                        <p><?= icon('pin') ?> <?= e($b['address']) ?></p>
                        <p><?= icon('phone') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $b['phone'])) ?>"><?= e($b['phone']) ?></a></p>
                        <p><?= icon('clock') ?> <?= e($b['opening_hours']) ?></p>
                        <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                            <?php if ($b['map_url']): ?><a class="btn btn-small btn-outline" href="<?= e($b['map_url']) ?>" target="_blank" rel="noopener"><?= icon('navigation') ?> Directions</a><?php endif; ?>
                            <a class="btn btn-small" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $b['phone'])) ?>"><?= icon('phone') ?> Call</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (!$branches): ?><p class="empty">Branch details coming soon.</p><?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
