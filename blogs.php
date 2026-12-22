<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Blog | Zaayka Desi Kitchen';
$blogs = $pdo->query('SELECT title, slug, excerpt, image, published_at FROM blogs WHERE published_at <= NOW() ORDER BY published_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-blog.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Our Blog</span>
        <h1 class="anim-up d2">Kitchen Stories</h1>
        <p class="anim-up d3">Recipes, traditions and stories from the Zaayka kitchen.</p>
    </div>
</section>

<section>
    <div class="container">
        <?php if (!$blogs): ?><p class="empty">No posts yet. Check back soon!</p><?php endif; ?>
        <div class="grid-3">
            <?php foreach ($blogs as $b): ?>
                <article class="blog-card reveal">
                    <a href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>" class="blog-img">
                        <img src="<?= e(img_url($b['image'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy">
                        <span class="blog-date"><?= e(date('d M Y', strtotime($b['published_at']))) ?></span>
                    </a>
                    <div class="blog-body">
                        <h3><a href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>"><?= e($b['title']) ?></a></h3>
                        <p><?= e($b['excerpt']) ?></p>
                        <a class="card-link" href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>">Read More <?= icon('arrow') ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
