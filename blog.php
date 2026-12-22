<?php
require_once __DIR__ . '/includes/functions.php';

$slug = clean($_GET['slug'] ?? '', 160);
$stmt = $pdo->prepare('SELECT title, slug, excerpt, content, image, published_at FROM blogs WHERE slug = ?');
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) http_response_code(404);

$more = [];
if ($post) {
    $m = $pdo->prepare('SELECT title, slug, excerpt, image, published_at FROM blogs WHERE slug <> ? ORDER BY published_at DESC LIMIT 3');
    $m->execute([$slug]);
    $more = $m->fetchAll();
}

$pageTitle = $post ? $post['title'] . ' | Zaayka Blog' : 'Post Not Found | Zaayka Desi Kitchen';
$pageDesc  = $post['excerpt'] ?? null;
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= e($post ? img_url($post['image']) : url('assets/images/site/page-blog.jpg')) ?>')">
    <div class="container">
        <?php if ($post): ?>
            <span class="eyebrow anim-up d1"><?= e(date('d F Y', strtotime($post['published_at']))) ?></span>
            <h1 class="anim-up d2" style="max-width:860px;margin:0 auto"><?= e($post['title']) ?></h1>
            <div class="breadcrumb anim-up d3"><a href="<?= url('blogs.php') ?>">Blog</a> / <span>Article</span></div>
        <?php else: ?>
            <h1>Post Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section>
    <div class="container">
        <article class="article reveal">
            <?php if ($post): ?>
                <?php foreach (preg_split('/\R{2,}|\\\\n\\\\n/', $post['content']) as $para): ?>
                    <p><?= nl2br(e(trim(str_replace('\n', "\n", $para)))) ?></p>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty">Sorry, this post does not exist.</p>
            <?php endif; ?>
            <p style="margin-top:30px"><a class="card-link" href="<?= url('blogs.php') ?>">&larr; Back to all posts</a></p>
        </article>
    </div>
</section>

<?php if ($more): ?>
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Keep Reading</span><h2>More Stories</h2></div>
        <div class="grid-3">
            <?php foreach ($more as $b): ?>
                <article class="blog-card reveal">
                    <a href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>" class="blog-img">
                        <img src="<?= e(img_url($b['image'])) ?>" alt="<?= e($b['title']) ?>" loading="lazy">
                        <span class="blog-date"><?= e(date('d M Y', strtotime($b['published_at']))) ?></span>
                    </a>
                    <div class="blog-body">
                        <h3><a href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>"><?= e($b['title']) ?></a></h3>
                        <p><?= e($b['excerpt']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
