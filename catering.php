<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Catering | Zaayka Desi Kitchen';

$errors = [];
$old = ['name' => '', 'phone' => '', 'email' => '', 'event_type' => '', 'event_date' => '', 'guests' => '', 'event_location' => '', 'requirements' => ''];
$eventTypes = ['Wedding', 'Corporate Event', 'Birthday Party', 'Family Gathering', 'Private Party', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    foreach ($old as $key => $value) {
        $old[$key] = clean($_POST[$key] ?? '', 1000);
    }

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!valid_phone($old['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (!valid_email($old['email'])) $errors[] = 'Please enter a valid email address.';
    if (!in_array($old['event_type'], $eventTypes, true)) $errors[] = 'Please choose an event type.';

    $date = DateTime::createFromFormat('Y-m-d', $old['event_date']);
    if (!$date || $date->format('Y-m-d') !== $old['event_date']) {
        $errors[] = 'Please choose a valid event date.';
    } elseif ($old['event_date'] < date('Y-m-d')) {
        $errors[] = 'The event date cannot be in the past.';
    }

    $guests = (int)$old['guests'];
    if ($guests < 10 || $guests > 5000) $errors[] = 'Catering is available for 10 to 5000 guests.';
    if ($old['event_location'] === '') $errors[] = 'Please enter the event location.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO catering_inquiries (name, phone, email, event_type, event_date, guests, event_location, requirements) VALUES (?,?,?,?,?,?,?,?)');
        $stmt->execute([$old['name'], $old['phone'], $old['email'], $old['event_type'], $old['event_date'], $guests, $old['event_location'], $old['requirements']]);
        set_flash('success', 'Thank you! Your catering enquiry has been sent. Our team will contact you soon.');
        redirect('catering.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/gallery/catering.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Catering Services</span>
        <h1 class="anim-up d2">Celebrate With Zaayka</h1>
        <p class="anim-up d3">Weddings, corporate events, birthdays and family gatherings — from 10 to 5,000 guests.</p>
        <div class="breadcrumb anim-up d4"><a href="<?= url('index.php') ?>">Home</a> / <span>Catering</span></div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What We Offer</span>
            <h2>Catering for Every Occasion</h2>
        </div>
        <div class="grid-4">
            <div class="service-card reveal"><img src="<?= url('assets/images/gallery/catering.jpg') ?>" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle"><?= icon('heart') ?></span><h3>Weddings</h3><p>Full buffet setup with live BBQ counters and dedicated service staff.</p></div></div>
            <div class="service-card reveal"><img src="<?= url('assets/images/food/chicken-biryani.jpg') ?>" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle"><?= icon('briefcase') ?></span><h3>Corporate</h3><p>Lunch boxes and buffets for offices, seminars and product launches.</p></div></div>
            <div class="service-card reveal"><img src="<?= url('assets/images/food/bbq-platter.jpg') ?>" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle"><?= icon('party') ?></span><h3>Birthdays</h3><p>Platters, desserts and custom menus for every age.</p></div></div>
            <div class="service-card reveal"><img src="<?= url('assets/images/food/chicken-karahi.jpg') ?>" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle"><?= icon('users') ?></span><h3>Family Gatherings</h3><p>Home-style meals for big family occasions, delivered and served hot.</p></div></div>
        </div>
    </div>
</section>

<section class="section-dark">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">How It Works</span><h2>Planning Made Easy</h2></div>
        <div class="steps">
            <div class="step reveal"><h3>Send an Enquiry</h3><p>Tell us the date, guest count and type of event.</p></div>
            <div class="step reveal"><h3>Plan the Menu</h3><p>Our team calls you to design a menu and quote.</p></div>
            <div class="step reveal"><h3>We Set Up</h3><p>Staff, crockery and live stations arrive on time.</p></div>
            <div class="step reveal"><h3>Enjoy the Day</h3><p>You enjoy your guests. We handle the food.</p></div>
        </div>
    </div>
</section>

<section id="enquiry">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Get a Quote</span><h2>Send a Catering Enquiry</h2></div>
        <?= show_errors($errors) ?>
        <form method="post" action="<?= url('catering.php') ?>#enquiry" class="form-card reveal" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="name">Name</label><input id="name" name="name" value="<?= e($old['name']) ?>" required></div>
                <div><label for="phone">Contact Number</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="03XX-XXXXXXX" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                <div>
                    <label for="event_type">Event Type</label>
                    <select id="event_type" name="event_type" required>
                        <option value="">Select event type</option>
                        <?php foreach ($eventTypes as $type): ?>
                            <option value="<?= e($type) ?>" <?= $old['event_type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label for="event_date">Event Date</label><input id="event_date" type="date" name="event_date" min="<?= date('Y-m-d') ?>" value="<?= e($old['event_date']) ?>" required></div>
                <div><label for="guests">Number of Guests</label><input id="guests" type="number" name="guests" min="10" max="5000" value="<?= e($old['guests']) ?>" required></div>
                <div class="full"><label for="event_location">Event Location</label><input id="event_location" name="event_location" value="<?= e($old['event_location']) ?>" placeholder="Venue name and area" required></div>
                <div class="full"><label for="requirements">Additional Requirements</label><textarea id="requirements" name="requirements" placeholder="Menu preferences, live stations, dietary needs, service style..."><?= e($old['requirements']) ?></textarea></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn btn-gold">Send Enquiry <?= icon('arrow') ?></button></div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
