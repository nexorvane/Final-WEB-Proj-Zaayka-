</main>

<footer class="site-footer">
    <div class="footer-cta">
        <div class="container footer-cta-inner reveal">
            <div>
                <span class="script">Hungry already?</span>
                <h3>Fresh off the grill, delivered hot to your door.</h3>
            </div>
            <div class="footer-cta-btns">
                <a href="<?= url('menu.php') ?>" class="btn btn-gold">Order Online</a>
                <a href="<?= url('reservation.php') ?>" class="btn btn-outline-light">Book a Table</a>
            </div>
        </div>
    </div>

    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="<?= url('index.php') ?>" class="logo">
                <span class="logo-mark">Z</span>
                <span class="logo-text">
                    <span class="logo-main">ZAAYKA</span>
                    <span class="logo-sub">DESI KITCHEN</span>
                </span>
            </a>
            <p>Authentic Pakistani flavours, slow-cooked karahis and charcoal BBQ, made with love since day one.</p>
            <div class="socials">
                <a href="<?= e(setting('facebook', '#')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a>
                <a href="<?= e(setting('instagram', '#')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a>
                <a href="https://wa.me/<?= e(setting('whatsapp')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
            </div>
        </div>
        <div>
            <h4>Explore</h4>
            <a href="<?= url('menu.php') ?>">Our Menu</a>
            <a href="<?= url('about.php') ?>">About Us</a>
            <a href="<?= url('catering.php') ?>">Catering</a>
            <a href="<?= url('gallery.php') ?>">Gallery</a>
            <a href="<?= url('blogs.php') ?>">Blog</a>
        </div>
        <div>
            <h4>Customers</h4>
            <a href="<?= url('track-order.php') ?>">Track Your Order</a>
            <a href="<?= url('reservation.php') ?>">Reserve a Table</a>
            <a href="<?= url(is_logged_in() ? 'profile.php' : 'login.php') ?>">My Account</a>
            <a href="<?= url('locations.php') ?>">Our Branches</a>
            <a href="<?= url('contact.php') ?>">Contact Us</a>
        </div>
        <div>
            <h4>Get in Touch</h4>
            <p><?= icon('pin') ?> <?= e(setting('address')) ?></p>
            <p><?= icon('phone') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
            <p><?= icon('mail') ?> <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
            <p><?= icon('clock') ?> <?= e(setting('opening_hours')) ?></p>
        </div>
    </div>
    <div class="copyright">
        <div class="container copyright-inner">
            <span>&copy; <?= date('Y') ?> Zaayka Desi Kitchen. All rights reserved.</span>
            <span><a href="<?= url('credits.php') ?>">Photo credits</a></span>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?= e(setting('whatsapp')) ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a>
<button class="back-top" id="backTop" aria-label="Back to top"><?= icon('arrow-up') ?></button>

<script>window.ZAAYKA = { cartUrl: <?= json_encode(url('cart.php')) ?> };</script>
<script src="<?= url('assets/js/script.js') ?>?v=3"></script>
</body>
</html>
