<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Reserve a Table | Zaayka Desi Kitchen';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'guests' => '2', 'reservation_date' => '', 'reservation_time' => '', 'special_requests' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    foreach ($old as $key => $value) {
        $old[$key] = clean($_POST[$key] ?? '', 500);
    }

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!valid_email($old['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($old['phone'])) $errors[] = 'Please enter a valid phone number.';

    $guests = (int)$old['guests'];
    if ($guests < 1 || $guests > 50) $errors[] = 'Number of guests must be between 1 and 50.';

    $date = DateTime::createFromFormat('Y-m-d', $old['reservation_date']);
    if (!$date || $date->format('Y-m-d') !== $old['reservation_date']) {
        $errors[] = 'Please choose a valid date.';
    } elseif ($old['reservation_date'] < date('Y-m-d')) {
        $errors[] = 'The reservation date cannot be in the past.';
    }

    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $old['reservation_time'])) {
        $errors[] = 'Please choose a valid time.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reservations (name, email, phone, guests, reservation_date, reservation_time, special_requests) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $guests, $old['reservation_date'], $old['reservation_time'], $old['special_requests']]);
        set_flash('success', 'Thank you, ' . $old['name'] . '! Your table request for ' . $guests . ' guest(s) on ' . $old['reservation_date'] . ' at ' . $old['reservation_time'] . ' has been received. We will confirm it shortly.');
        redirect('reservation.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/gallery/interior.jpg') ?>')">
    <div class="container">
        <span class="eyebrow anim-up d1">Book a Table</span>
        <h1 class="anim-up d2">Reserve Your Table</h1>
        <p class="anim-up d3">Family dinners, date nights and team lunches — we'll keep a table ready.</p>
    </div>
</section>

<section>
    <div class="container grid-2" style="align-items:start">
        <div class="reveal-left">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Dine With Us</span>
                <h2>An Evening to Remember</h2>
            </div>
            <p class="lead">Reserve online in under a minute. We'll confirm your booking by phone. For groups larger than 50, please use our <a href="<?= url('catering.php') ?>" class="text-gold">catering</a> form.</p>
            <ul class="info-list">
                <li><span class="icon-circle"><?= icon('clock') ?></span><div><strong>Opening Hours</strong><span><?= e(setting('opening_hours')) ?></span></div></li>
                <li><span class="icon-circle"><?= icon('phone') ?></span><div><strong>Prefer to call?</strong><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></div></li>
                <li><span class="icon-circle"><?= icon('users') ?></span><div><strong>Family Hall</strong><span>Private family seating available on request</span></div></li>
            </ul>
        </div>
        <div class="reveal-right">
            <?= show_errors($errors) ?>
            <form method="post" class="form-card" style="margin:0" novalidate>
                <?= csrf_field() ?>
                <h3>Reservation Details</h3>
                <div class="form-grid">
                    <div><label for="name">Name</label><input id="name" name="name" value="<?= e($old['name']) ?>" required></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                    <div><label for="guests">Guests</label><input id="guests" type="number" min="1" max="50" name="guests" value="<?= e($old['guests']) ?>" required></div>
                    <div><label for="reservation_date">Date</label><input id="reservation_date" type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" value="<?= e($old['reservation_date']) ?>" required></div>
                    <div class="full"><label for="reservation_time">Time</label><input id="reservation_time" type="time" name="reservation_time" min="12:00" max="23:00" value="<?= e($old['reservation_time']) ?>" required></div>
                    <div class="full"><label for="special_requests">Special Requests</label><textarea id="special_requests" name="special_requests" placeholder="Birthday celebration, family hall, high chair..."><?= e($old['special_requests']) ?></textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold"><?= icon('calendar') ?> Request Reservation</button></div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
