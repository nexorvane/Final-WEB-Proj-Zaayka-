<?php
require_once __DIR__ . '/includes/functions.php';

// Only accept POST requests with a valid CSRF token
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    if (is_ajax()) json_out(['ok' => false, 'message' => 'Your session expired. Please refresh the page.'], 400);
    set_flash('error', 'Your request could not be verified. Please try again.');
    redirect('menu.php');
}

$action  = $_POST['action'] ?? '';
$itemId  = (int)($_POST['item_id'] ?? 0);
$cart    = cart_items();
$ok      = true;
$message = '';

switch ($action) {
    case 'add':
        $stmt = $pdo->prepare('SELECT id, name, is_available FROM menu_items WHERE id = ?');
        $stmt->execute([$itemId]);
        $item = $stmt->fetch();
        if (!$item || !$item['is_available']) {
            $ok = false;
            $message = 'Sorry, this item is not available right now.';
            break;
        }
        $qty = max(1, min(20, (int)($_POST['qty'] ?? 1)));
        $cart[$itemId] = min(20, ($cart[$itemId] ?? 0) + $qty);
        $message = $item['name'] . ' added to your cart.';
        break;

    case 'update':
        $qty = (int)($_POST['qty'] ?? 0);
        if ($qty <= 0) {
            unset($cart[$itemId]);
            $message = 'Item removed from your cart.';
        } else {
            $cart[$itemId] = min(20, $qty);
            $message = 'Cart updated.';
        }
        break;

    case 'remove':
        unset($cart[$itemId]);
        $message = 'Item removed from your cart.';
        break;

    case 'clear':
        $cart = [];
        $message = 'Your cart has been cleared.';
        break;

    default:
        $ok = false;
        $message = 'Unknown action.';
}

$_SESSION['cart'] = $cart;

if (is_ajax()) {
    json_out(['ok' => $ok, 'message' => $message, 'count' => cart_count()]);
}

set_flash($ok ? 'success' : 'error', $message);
$allowed = ['menu.php', 'cart.php', 'index.php'];
$target  = in_array($_POST['redirect'] ?? '', $allowed, true) ? $_POST['redirect'] : 'cart.php';
redirect($target);
