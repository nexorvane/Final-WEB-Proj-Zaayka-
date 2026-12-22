<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us | Zaayka Desi Kitchen';
$pageDesc  = 'The story of Zaayka Desi Kitchen: family recipes, charcoal BBQ and slow-cooked karahi in Lahore.';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-about.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">About Us</span>
        <h1 class="anim-up d2">Our Story</h1>
        <p class="anim-up d3">Bringing the taste of tradition to your table.</p>
        <div class="breadcrumb anim-up d4"><a href="<?= url('index.php') ?>">Home</a> / <span>About</span></div>
    </div>
</section>

<section class="section-texture">
    <div class="container grid-2">
        <div class="img-stack reveal-left">
            <div class="img-main"><img src="<?= url('assets/images/site/about-1.jpg') ?>" alt="Our kitchen" loading="lazy"></div>
            <div class="img-small"><img src="<?= url('assets/images/site/about-2.jpg') ?>" alt="Fresh dish" loading="lazy"></div>
            <div class="exp-badge"><strong>12+</strong><span>Years of<br>Taste</span></div>
        </div>
        <div class="reveal-right">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Since Day One</span>
                <h2>Rooted in Family Recipes</h2>
            </div>
            <p class="lead">Zaayka Desi Kitchen started with a simple idea: serve the food we grew up with, made with patience and honest ingredients. Our recipes come from home kitchens and have been refined over many years of service.</p>
            <p class="lead">Every karahi, kabab and biryani is cooked to order. We believe good food brings people together, whether it is a weeknight dinner or a wedding celebration.</p>
            <p style="margin-top:24px"><span class="script" style="font-size:2.4rem">The Zaayka Family</span></p>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid-3">
            <div class="card feature reveal"><span class="icon-circle"><?= icon('heart') ?></span><h3>Our Mission</h3><p>Serve authentic desi food that feels like home, at fair prices, with warm and respectful service.</p></div>
            <div class="card feature reveal"><span class="icon-circle"><?= icon('star') ?></span><h3>Our Vision</h3><p>Become the most trusted name in traditional Pakistani dining in every city we serve.</p></div>
            <div class="card feature reveal"><span class="icon-circle"><?= icon('shield') ?></span><h3>Our Promise</h3><p>Fresh halal meat, hand-ground spices and a clean kitchen — every single day.</p></div>
        </div>
    </div>
</section>

<section class="parallax" style="background-image:url('<?= url('assets/images/site/parallax.jpg') ?>')">
    <div class="container reveal">
        <span class="script">Our food philosophy</span>
        <h2>“We don't rush the masala.”</h2>
        <p>We cook with fresh ingredients, the right amount of spice, and enough time for the flavours to develop. No shortcuts, no ready-made pastes, no frozen meat.</p>
        <a href="<?= url('menu.php') ?>" class="btn btn-gold">Taste the Difference</a>
    </div>
</section>

<section class="section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">How We Cook</span>
            <h2>From Market to Your Plate</h2>
        </div>
        <div class="steps">
            <div class="step reveal"><h3>Fresh Sourcing</h3><p>Meat and vegetables are bought fresh every morning from trusted suppliers.</p></div>
            <div class="step reveal"><h3>Hand-Ground Spices</h3><p>Our masalas are roasted and ground in-house for a deeper aroma.</p></div>
            <div class="step reveal"><h3>Cooked to Order</h3><p>Your karahi starts cooking only after you place your order.</p></div>
            <div class="step reveal"><h3>Served Hot</h3><p>Packed carefully and delivered fast, so it reaches you steaming.</p></div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
