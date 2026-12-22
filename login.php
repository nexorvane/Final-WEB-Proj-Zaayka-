<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Login | Zaayka Desi Kitchen';

if (is_logged_in()) redirect('profile.php');

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }
    $email = clean($_POST['email'] ?? '', 150);
    $password = $_POST['password'] ?? '';

    if (!valid_email($email) || $password === '') {
        $errors[] = 'Please enter your email and password.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            $next = $_SESSION['after_login'] ?? '';
            unset($_SESSION['after_login']);
            redirect(in_array($next, ['order.php', 'cart.php'], true) ? $next : 'profile.php');
        } else {
            $errors[] = 'Incorrect email or password.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="background-image:url('<?= url('assets/images/site/page-contact.jpg') ?>');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Welcome Back</span>
        <h1 class="anim-up d2">Login to Your Account</h1>
    </div>
</section>

<section>
    <div class="container">
        <form method="post" class="form-card narrow reveal" novalidate>
            <?= csrf_field() ?>
            <?= show_errors($errors) ?>
            <div class="form-grid">
                <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></div>
                <div class="full"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Login</button></div>
            <p class="form-links">New to Zaayka? <a href="<?= url('register.php') ?>">Create an account</a></p>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
