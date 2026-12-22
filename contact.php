<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us | Zaayka Desi Kitchen';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    $old['name']    = clean($_POST['name'] ?? '', 100);
    $old['email']   = clean($_POST['email'] ?? '', 150);
    $old['phone']   = clean($_POST['phone'] ?? '', 20);
    $old['subject'] = clean($_POST['subject'] ?? '', 150);
    $old['message'] = clean($_POST['message'] ?? '', 2000);

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!valid_email($old['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($old['phone'])) $errors[] = 'Please enter a valid phone number.';
    if ($old['subject'] === '') $errors[] = 'Please enter a subject.';
    if (strlen($old['message']) < 10) $errors[] = 'Your message should be at least 10 characters long.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $old['subject'], $old['message']]);
        set_flash('success', 'Thank you for contacting us! We will reply as soon as possible.');
        redirect('contact.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-contact.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Get in Touch</span>
        <h1 class="anim-up d2">Contact Us</h1>
        <p class="anim-up d3">Questions, feedback or bulk orders — we'd love to hear from you.</p>
    </div>
</section>

<section>
    <div class="container grid-2" style="align-items:start">
        <div class="reveal-left">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Visit or Call</span>
                <h2>We're Here to Help</h2>
            </div>
            <ul class="info-list">
                <li><span class="icon-circle"><?= icon('pin') ?></span><div><strong>Main Branch</strong><span><?= e(setting('address')) ?></span></div></li>
                <li><span class="icon-circle"><?= icon('phone') ?></span><div><strong>Phone</strong><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></div></li>
                <li><span class="icon-circle"><?= icon('mail') ?></span><div><strong>Email</strong><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></div></li>
                <li><span class="icon-circle"><?= icon('clock') ?></span><div><strong>Opening Hours</strong><span><?= e(setting('opening_hours')) ?></span></div></li>
            </ul>
            <p style="margin-top:26px" class="muted">See all branches on our <a href="<?= url('locations.php') ?>" class="text-gold">Locations</a> page.</p>
        </div>
        <div class="reveal-right">
            <?= show_errors($errors) ?>
            <form method="post" class="form-card" style="margin:0" novalidate>
                <?= csrf_field() ?>
                <h3>Send Us a Message</h3>
                <div class="form-grid">
                    <div><label for="name">Name</label><input id="name" name="name" value="<?= e($old['name']) ?>" required></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                    <div class="full"><label for="subject">Subject</label><input id="subject" name="subject" value="<?= e($old['subject']) ?>" required></div>
                    <div class="full"><label for="message">Message</label><textarea id="message" name="message" required><?= e($old['message']) ?></textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold">Send Message <?= icon('arrow') ?></button></div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
