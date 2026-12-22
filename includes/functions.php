<?php
require_once __DIR__ . '/../config/db.php';

// ==========================================================
// Site settings (editable from Admin > Settings)
// ==========================================================
function setting($key, $default = '') {
    static $cache = null;
    global $pdo;
    if ($cache === null) {
        $cache = [];
        try {
            foreach ($pdo->query('SELECT setting_key, setting_value FROM settings') as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $ex) {
            // settings table missing (old database): fall back to defaults
        }
    }
    return (isset($cache[$key]) && $cache[$key] !== '') ? $cache[$key] : $default;
}

define('DELIVERY_CHARGE', (float)setting('delivery_charge', 150));
define('FREE_DELIVERY_MIN', (float)setting('free_delivery_min', 3000));

// ==========================================================
// Small helpers
// ==========================================================
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

// Image path stored in the database -> usable URL (local file or full link)
function img_url($path, $fallback = 'assets/images/site/placeholder.jpg') {
    $path = trim((string)$path);
    if ($path === '') return url($fallback);
    if (preg_match('#^https?://#i', $path)) return $path;
    // Local file that no longer exists -> show the placeholder instead of a broken image
    if (!is_file(__DIR__ . '/../' . ltrim($path, '/'))) return url($fallback);
    return url($path);
}

function plural($n, $word) {
    return $n . ' ' . $word . ((int)$n === 1 ? '' : 's');
}

function price($amount) {
    return 'Rs. ' . number_format((float)$amount, 0);
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

function is_ajax() {
    return (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') || isset($_POST['ajax']);
}

function json_out($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function slugify($text) {
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
    return $text !== '' ? $text : 'item-' . time();
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', strtotime($datetime));
}

// ==========================================================
// Flash messages and CSRF
// ==========================================================
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid() {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// ==========================================================
// Customer and admin sessions
// ==========================================================
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        $_SESSION['after_login'] = basename($_SERVER['PHP_SELF']);
        set_flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function is_admin() {
    return isset($_SESSION['admin_id']);
}

function is_super_admin() {
    return ($_SESSION['admin_role'] ?? '') === 'super_admin';
}

function require_admin($role = null) {
    if (!is_admin()) {
        redirect('admin/login.php');
    }
    if ($role !== null && ($_SESSION['admin_role'] ?? '') !== $role) {
        set_flash('error', 'Only the main administrator can open that page.');
        redirect('admin/dashboard.php');
    }
}

// ==========================================================
// Validation
// ==========================================================
function clean($value, $max = 255) {
    return mb_substr(trim((string)$value), 0, $max);
}

function valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function valid_phone($phone) {
    return (bool)preg_match('/^[0-9+\-\s]{7,20}$/', $phone);
}

function show_errors($errors) {
    if (!$errors) return '';
    $html = '<div class="alert alert-error"><ul>';
    foreach ($errors as $err) {
        $html .= '<li>' . e($err) . '</li>';
    }
    return $html . '</ul></div>';
}

// ==========================================================
// Image upload (file from PC or direct picture link)
// Saves into assets/uploads/ and returns the relative path.
// ==========================================================
function save_image_input($fileField = 'photo', $linkField = 'photo_link', $prefix = 'img') {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $maxBytes = 4 * 1024 * 1024;
    $dir = __DIR__ . '/../assets/uploads';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    $data = null;
    $mime = null;

    if (isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES[$fileField];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['path' => null, 'error' => 'The picture could not be uploaded. Please try a smaller file.'];
        }
        if ($file['size'] > $maxBytes) {
            return ['path' => null, 'error' => 'The picture is too large. Maximum size is 4 MB.'];
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $data = file_get_contents($file['tmp_name']);
    } else {
        $link = trim($_POST[$linkField] ?? '');
        if ($link === '') {
            return ['path' => null, 'error' => null]; // nothing given
        }
        if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $link)) {
            return ['path' => null, 'error' => 'Please enter a valid picture link starting with http:// or https://'];
        }
        if (!function_exists('curl_init')) {
            return ['path' => null, 'error' => 'Picture links need the PHP cURL extension. Please upload the file instead.'];
        }
        $ch = curl_init($link);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Zaayka admin)',
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        ]);
        $data = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($data === false || $code !== 200) {
            return ['path' => null, 'error' => 'Could not download the picture from that link.'];
        }
        if (strlen($data) > $maxBytes) {
            return ['path' => null, 'error' => 'The picture at that link is larger than 4 MB.'];
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($data);
    }

    if (!isset($allowed[$mime])) {
        return ['path' => null, 'error' => 'Only JPG, PNG or WEBP pictures are allowed (use the direct image address, not a web page).'];
    }

    $name = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
    if (file_put_contents($dir . '/' . $name, $data) === false) {
        return ['path' => null, 'error' => 'Could not save the picture. Check that assets/uploads is writable.'];
    }
    return ['path' => 'assets/uploads/' . $name, 'error' => null];
}

// Deletes an uploaded file (only files inside assets/uploads)
function delete_upload($path) {
    if ($path && strpos($path, 'assets/uploads/') === 0) {
        $full = __DIR__ . '/../' . $path;
        if (is_file($full)) @unlink($full);
    }
}

// ==========================================================
// Cart (session: product_id => quantity)
// ==========================================================
function cart_items() {
    return $_SESSION['cart'] ?? [];
}

function cart_count() {
    return array_sum(cart_items());
}

function cart_summary($pdo) {
    $cart = cart_items();
    $items = [];
    $subtotal = 0;

    if ($cart) {
        $ids = array_map('intval', array_keys($cart));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, name, price, image, is_available FROM menu_items WHERE id IN ($marks)");
        $stmt->execute($ids);
        foreach ($stmt->fetchAll() as $row) {
            $row['qty'] = (int)$cart[$row['id']];
            $row['line_total'] = $row['qty'] * $row['price'];
            $subtotal += $row['line_total'];
            $items[] = $row;
        }
    }

    $delivery = ($subtotal > 0 && $subtotal < FREE_DELIVERY_MIN) ? DELIVERY_CHARGE : 0;

    return [
        'items'    => $items,
        'subtotal' => $subtotal,
        'delivery' => $delivery,
        'total'    => $subtotal + $delivery,
    ];
}

// ==========================================================
// Food card (homepage + menu)
// ==========================================================
function spice_icons($level) {
    $level = (int)$level;
    if ($level <= 0) return '';
    $labels = [1 => 'Mild', 2 => 'Medium', 3 => 'Spicy'];
    return '<span class="spice" title="' . e($labels[min(3, $level)]) . '">' . str_repeat(icon('flame'), min(3, $level)) . '</span>';
}

function food_card($item, $redirect = 'menu.php') {
    ob_start(); ?>
    <article class="food-card reveal" data-name="<?= e(strtolower($item['name'])) ?>">
        <div class="food-img">
            <img src="<?= e(img_url($item['image'] ?? '')) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
            <?php if (!empty($item['is_signature'])): ?><span class="badge-sig"><?= icon('star') ?> Chef's Special</span><?php endif; ?>
            <?php if (!$item['is_available']): ?><span class="badge-soldout">Sold out today</span><?php endif; ?>
        </div>
        <div class="food-body">
            <div class="food-title">
                <h3><?= e($item['name']) ?></h3>
                <?= spice_icons($item['spice_level'] ?? 0) ?>
            </div>
            <p><?= e($item['description']) ?></p>
            <div class="food-foot">
                <span class="price"><?= price($item['price']) ?></span>
                <?php if ($item['is_available']): ?>
                    <form method="post" action="<?= url('cart_handler.php') ?>" class="add-cart-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
                        <button type="submit" class="btn btn-add" aria-label="Add <?= e($item['name']) ?> to cart"><?= icon('plus') ?><span>Add</span></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php return ob_get_clean();
}

// ==========================================================
// Status badge colours
// ==========================================================
function status_badge($status) {
    $map = [
        'Pending' => 'amber', 'New' => 'amber',
        'Confirmed' => 'blue', 'Contacted' => 'blue', 'Preparing' => 'purple',
        'Out for Delivery' => 'cyan',
        'Delivered' => 'green', 'Approved' => 'green', 'Closed' => 'grey',
        'Cancelled' => 'red', 'Rejected' => 'red',
    ];
    return '<span class="status status-' . ($map[$status] ?? 'grey') . '">' . e($status) . '</span>';
}

// ==========================================================
// Inline SVG icons (no external icon library needed)
// ==========================================================
function icon($name, $class = 'icon') {
    static $paths = [
        'cart'     => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',
        'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'phone'    => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'pin'      => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
        'star'     => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'flame'    => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>',
        'leaf'     => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'chef'     => '<path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/>',
        'truck'    => '<rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
        'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'arrow'    => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
        'arrow-up' => '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
        'plus'     => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'minus'    => '<line x1="5" y1="12" x2="19" y2="12"/>',
        'x'        => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'check'    => '<polyline points="20 6 9 17 4 12"/>',
        'search'   => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'trash'    => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'edit'     => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'  => '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>',
        'grid'     => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'receipt'  => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6M16 12H8M13 16H8"/>',
        'utensils' => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'inbox'    => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
        'file'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        'store'    => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2 2.7 2.7 0 0 1-2-1 2.7 2.7 0 0 1-4 0 2.7 2.7 0 0 1-4 0 2.7 2.7 0 0 1-4 0 2.7 2.7 0 0 1-2 1 2 2 0 0 1-2-2V7"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'chat'     => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'chart'    => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        'wallet'   => '<path d="M20 12V8H6a2 2 0 0 1-2-2c0-1.1.9-2 2-2h12v4"/><path d="M4 6v12c0 1.1.9 2 2 2h14v-4"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
        'menu'     => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'quote'    => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2H4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .01-1 1.03V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.76-2.02-2-2h-4c-1.25 0-2 .75-2 1.97V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram'=> '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'whatsapp' => '<path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/>',
        'party'    => '<path d="M5.8 11.3 2 22l10.7-3.79"/><path d="M4 3h.01M22 8h.01M15 2h.01M22 20h.01"/><path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12v0c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10"/><path d="m22 13-.82-.33c-.86-.34-1.82.2-1.98 1.11v0c-.11.7-.72 1.22-1.43 1.22H17"/><path d="m11 2 .33.82c.34.86-.2 1.82-1.11 1.98v0C9.52 4.9 9 5.52 9 6.23V7"/><path d="M11 13c1.93 1.93 2.83 4.17 2 5-.83.83-3.07-.07-5-2-1.93-1.93-2.83-4.17-2-5 .83-.83 3.07.07 5 2Z"/>',
        'briefcase'=> '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
        'heart'    => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'navigation'=> '<polygon points="3 11 22 2 13 21 11 13 3 11"/>',
        'print'    => '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
        'lock'     => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
