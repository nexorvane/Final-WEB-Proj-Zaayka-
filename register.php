<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Create Account | Zaayka Desi Kitchen';

if (is_logged_in()) redirect('profile.php');

$errors = [];
$form = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    $form['name']  = clean($_POST['name'] ?? '', 100);
    $form['email'] = clean($_POST['email'] ?? '', 150);
    $form['phone'] = clean($_POST['phone'] ?? '', 20);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($form['name'] === '') $errors[] = 'Please enter your full name.';
    if (!valid_email($form['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($form['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$form['email']]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists. Please log in.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (?,?,?,?)');
        $stmt->execute([$form['name'], $form['email'], $form['phone'], $hash]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$pdo->lastInsertId();
        $_SESSION['user_name'] = $form['name'];
        set_flash('success', 'Welcome to Zaayka, ' . $form['name'] . '!');
        $next = $_SESSION['after_login'] ?? '';
        unset($_SESSION['after_login']);
        redirect(in_array($next, ['order.php', 'cart.php'], true) ? $next : 'profile.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-contact.jpg') ?>');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Join Us</span>
        <h1 class="anim-up d2">Create Your Account</h1>
        <p class="anim-up d3">Faster checkout, saved address and full order history.</p>
    </div>
</section>

<section>
    <div class="container">
        <form method="post" class="form-card reveal" style="max-width:560px" novalidate>
            <?= csrf_field() ?>
            <?= show_errors($errors) ?>
            <div class="form-grid">
                <div class="full"><label for="name">Full Name</label><input id="name" name="name" value="<?= e($form['name']) ?>" autocomplete="name" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($form['email']) ?>" autocomplete="email" required></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($form['phone']) ?>" placeholder="03XX-XXXXXXX" autocomplete="tel" required></div>
                <div><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
                <div><label for="confirm">Confirm Password</label><input id="confirm" type="password" name="confirm" autocomplete="new-password" required></div>
            </div>
            <p class="field-hint">At least 8 characters.</p>
            <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Create Account</button></div>
            <p class="form-links">Already have an account? <a href="<?= url('login.php') ?>">Login here</a></p>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
