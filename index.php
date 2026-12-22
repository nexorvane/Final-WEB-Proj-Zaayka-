<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Zaayka Desi Kitchen | Authentic Karahi, Charcoal BBQ & Biryani in Lahore';

// Customer review form (saved as pending; admin approves it)
$reviewErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'review') {
    $rName = clean($_POST['review_name'] ?? '', 100);
    $rText = clean($_POST['review_text'] ?? '', 500);
    $rRate = (int)($_POST['rating'] ?? 0);
    if (!csrf_valid()) $reviewErrors[] = 'Your form expired. Please try again.';
    if ($rName === '') $reviewErrors[] = 'Please enter your name.';
    if ($rRate < 1 || $rRate > 5) $reviewErrors[] = 'Please choose a star rating.';
    if (mb_strlen($rText) < 10) $reviewErrors[] = 'Your review should be at least 10 characters.';
    if (!$reviewErrors) {
        $pdo->prepare('INSERT INTO reviews (customer_name, rating, review_text, is_approved) VALUES (?,?,?,0)')
            ->execute([$rName, $rRate, $rText]);
        set_flash('success', 'Thank you for your review! It will appear after a quick check.');
        header('Location: ' . url('index.php') . '#reviews');
        exit;
    }
}

$signature = $pdo->query('SELECT * FROM menu_items WHERE is_signature = 1 ORDER BY id LIMIT 6')->fetchAll();
$reviews   = $pdo->query('SELECT customer_name, rating, review_text FROM reviews WHERE is_approved = 1 ORDER BY id DESC LIMIT 6')->fetchAll();
$blogs     = $pdo->query('SELECT title, slug, excerpt, image, published_at FROM blogs ORDER BY published_at DESC LIMIT 3')->fetchAll();
$branchCount = (int)$pdo->query('SELECT COUNT(*) FROM branches WHERE is_active = 1')->fetchColumn();
$dishCount   = (int)$pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
$categories  = $pdo->query('SELECT c.name, c.slug, (SELECT image FROM menu_items m WHERE m.category_id = c.id AND m.image IS NOT NULL ORDER BY m.is_signature DESC, m.id LIMIT 1) AS image FROM categories c ORDER BY c.sort_order')->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- ========== HERO ========== -->
<section class="hero">
    <div class="hero-bg"><img src="<?= url('assets/images/site/hero.jpg') ?>" alt="" fetchpriority="high"></div>
    <div class="container">
        <div class="hero-content">
            <span class="script anim-up d1">Welcome to Zaayka</span>
            <h1 class="anim-up d2">Authentic Desi Taste, <em>Made With Love</em></h1>
            <p class="hero-lead anim-up d3">Slow-cooked karahis, smoky charcoal kababs and fragrant dum biryani, prepared the way our grandmothers taught us.</p>
            <div class="hero-buttons anim-up d4">
                <a href="<?= url('menu.php') ?>" class="btn btn-gold"><?= icon('utensils') ?> Order Online</a>
                <a href="<?= url('reservation.php') ?>" class="btn btn-outline-light"><?= icon('calendar') ?> Book a Table</a>
            </div>
            <div class="hero-badges anim-up d5">
                <div class="hero-badge"><span class="icon-circle"><?= icon('flame') ?></span><div><strong>Charcoal Grill</strong><span>Real coal, real smoke</span></div></div>
                <div class="hero-badge"><span class="icon-circle"><?= icon('truck') ?></span><div><strong>Fast Delivery</strong><span>Hot at your door</span></div></div>
                <div class="hero-badge"><span class="icon-circle"><?= icon('leaf') ?></span><div><strong>Fresh Daily</strong><span>No frozen shortcuts</span></div></div>
            </div>
        </div>
    </div>
    <div class="hero-plate anim-zoom"><img src="<?= url('assets/images/site/plate.jpg') ?>" alt="Signature karahi"></div>
    <a href="#story" class="hero-scroll" aria-label="Scroll down"></a>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        <?php for ($i = 0; $i < 2; $i++): ?>
            <span>Chicken Karahi</span><span>Seekh Kabab</span><span>Mutton Handi</span><span>Dum Biryani</span><span>Malai Boti</span><span>Charcoal Tikka</span><span>Gulab Jamun</span><span>Sweet Lassi</span>
        <?php endfor; ?>
    </div>
</div>

<!-- ========== STORY ========== -->
<section id="story" class="section-texture">
    <div class="container grid-2">
        <div class="img-stack reveal-left">
            <div class="img-main"><img src="<?= url('assets/images/site/about-1.jpg') ?>" alt="Chef grilling kababs" loading="lazy"></div>
            <div class="img-small"><img src="<?= url('assets/images/site/about-2.jpg') ?>" alt="Fresh karahi" loading="lazy"></div>
            <div class="exp-badge"><strong data-count="12">12</strong><span>Years of<br>Taste</span></div>
        </div>
        <div class="reveal-right">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Our Story</span>
                <h2>A Family Kitchen With <span class="text-gold">Old-School</span> Recipes</h2>
            </div>
            <p class="lead">Zaayka began with one family's recipes and one charcoal grill. Today we cook the same dishes with the same care, for every table we serve — no shortcuts, no frozen meat, no ready-made masala.</p>
            <ul class="check-list">
                <li><?= icon('check') ?> Hand-ground spices</li>
                <li><?= icon('check') ?> Fresh, halal meat daily</li>
                <li><?= icon('check') ?> Real charcoal grill</li>
                <li><?= icon('check') ?> Cooked to order</li>
            </ul>
            <a href="<?= url('about.php') ?>" class="btn btn-outline">Discover Our Story <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<!-- ========== CATEGORIES ========== -->
<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Browse the Menu</span>
            <h2>What Are You Craving?</h2>
        </div>
        <div class="grid-4">
            <?php foreach (array_slice($categories, 0, 8) as $c): ?>
                <a href="<?= url('menu.php#' . $c['slug']) ?>" class="service-card reveal-zoom" style="aspect-ratio:1">
                    <img src="<?= e(img_url($c['image'])) ?>" alt="<?= e($c['name']) ?>" loading="lazy">
                    <div class="sc-body">
                        <h3><?= e($c['name']) ?></h3>
                        <span class="card-link">View dishes <?= icon('arrow') ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== SIGNATURE DISHES ========== -->
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Chef's Specials</span>
            <h2>Our Most-Loved Plates</h2>
            <p>Every dish is cooked fresh after you order. Add to your cart and check out in under a minute.</p>
            <div class="divider-ornament"><span></span><span></span><span></span></div>
        </div>
        <div class="grid">
            <?php foreach ($signature as $item): ?>
                <?= food_card($item, 'index.php') ?>
            <?php endforeach; ?>
        </div>
        <div class="form-actions reveal"><a href="<?= url('menu.php') ?>" class="btn btn-outline">View Full Menu <?= icon('arrow') ?></a></div>
    </div>
</section>

<!-- ========== WHY US ========== -->
<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Why Zaayka</span>
            <h2>Made Properly, Every Time</h2>
        </div>
        <div class="grid-4">
            <div class="card feature reveal"><span class="icon-circle"><?= icon('chef') ?></span><h3>Expert Chefs</h3><p>Years spent mastering the grill, the karahi and the tandoor.</p></div>
            <div class="card feature reveal"><span class="icon-circle"><?= icon('leaf') ?></span><h3>Fresh Ingredients</h3><p>Tomatoes, ginger, herbs and meat bought fresh every morning.</p></div>
            <div class="card feature reveal"><span class="icon-circle"><?= icon('shield') ?></span><h3>Hygienic Kitchen</h3><p>Clean kitchen, careful handling and sealed packaging.</p></div>
            <div class="card feature reveal"><span class="icon-circle"><?= icon('truck') ?></span><h3>On-Time Delivery</h3><p>Order online, pay on delivery and track your order live.</p></div>
        </div>
    </div>
</section>

<!-- ========== COUNTERS (parallax) ========== -->
<section class="parallax" style="background-image:url('<?= url('assets/images/site/parallax.jpg') ?>')">
    <div class="container">
        <div class="stats">
            <div class="stat reveal"><strong data-count="12" data-suffix="+">0</strong><span>Years of Tradition</span></div>
            <div class="stat reveal"><strong data-count="25000" data-suffix="+">0</strong><span>Happy Guests</span></div>
            <div class="stat reveal"><strong data-count="<?= $branchCount ?>">0</strong><span>Branches</span></div>
            <div class="stat reveal"><strong data-count="<?= $dishCount ?>" data-suffix="+">0</strong><span>Signature Dishes</span></div>
        </div>
    </div>
</section>

<!-- ========== CATERING ========== -->
<section class="section-texture">
    <div class="container grid-2">
        <div class="reveal-left">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Catering & Events</span>
                <h2>Weddings, Corporate Events & Private Parties</h2>
            </div>
            <p class="lead">Let us bring the Zaayka kitchen to your event. Live BBQ counters, custom menus, professional staff and full buffet setup for 10 to 5,000 guests.</p>
            <ul class="check-list">
                <li><?= icon('check') ?> Live BBQ & karahi stations</li>
                <li><?= icon('check') ?> Custom menu planning</li>
                <li><?= icon('check') ?> Uniformed service staff</li>
                <li><?= icon('check') ?> Crockery & setup included</li>
            </ul>
            <a href="<?= url('catering.php') ?>" class="btn btn-gold">Plan Your Event <?= icon('arrow') ?></a>
        </div>
        <div class="img-stack reveal-right">
            <div class="img-main" style="aspect-ratio:5/4"><img src="<?= url('assets/images/gallery/catering.jpg') ?>" alt="Catering buffet" loading="lazy"></div>
        </div>
    </div>
</section>

<!-- ========== REVIEWS ========== -->
<section id="reviews">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Testimonials</span>
            <h2>What Our Guests Say</h2>
        </div>
        <?php if ($reviews): ?>
        <div class="testimonials reveal" data-slider>
            <div class="t-track">
                <?php foreach ($reviews as $i => $r): ?>
                    <div class="t-slide <?= $i === 0 ? 'active' : '' ?>">
                        <?= icon('quote', 't-quote') ?>
                        <p>“<?= e($r['review_text']) ?>”</p>
                        <div class="t-stars"><?= str_repeat(icon('star'), (int)$r['rating']) ?></div>
                        <div class="t-name"><?= e($r['customer_name']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="t-dots">
                <?php foreach ($reviews as $i => $r): ?>
                    <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Review <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-card reveal" style="margin-top:60px;max-width:640px">
            <h3 style="text-align:center">Share Your Experience</h3>
            <?= show_errors($reviewErrors) ?>
            <form method="post" action="<?= url('index.php') ?>#reviews" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form" value="review">
                <div class="form-grid">
                    <div><label for="review_name">Your Name</label><input id="review_name" name="review_name" maxlength="100" value="<?= e($_POST['review_name'] ?? '') ?>" required></div>
                    <div>
                        <label>Rating</label>
                        <div class="star-input">
                            <?php for ($s = 5; $s >= 1; $s--): ?>
                                <input type="radio" id="star<?= $s ?>" name="rating" value="<?= $s ?>" <?= (int)($_POST['rating'] ?? 5) === $s ? 'checked' : '' ?>>
                                <label for="star<?= $s ?>" title="<?= $s ?> stars">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="full"><label for="review_text">Your Review</label><textarea id="review_text" name="review_text" maxlength="500" required><?= e($_POST['review_text'] ?? '') ?></textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn">Submit Review</button></div>
            </form>
        </div>
    </div>
</section>

<!-- ========== BLOG ========== -->
<?php if ($blogs): ?>
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">From the Blog</span>
            <h2>Kitchen Stories</h2>
        </div>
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
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
