<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $summary = cart_summary();
        $freeMin = (float) setting('free_delivery_min', 3000);
        $remaining = max(0, $freeMin - $summary['subtotal']);
        $progress = $freeMin > 0 ? min(100, round($summary['subtotal'] / $freeMin * 100)) : 100;

        return view('pages.cart', compact('summary', 'remaining', 'progress'));
    }

    public function handle(Request $request): JsonResponse|RedirectResponse
    {
        $action = $request->input('action', '');
        $itemId = (int) $request->input('item_id', 0);
        $cart = cart_items();
        $ok = true;
        $message = '';

        switch ($action) {
            case 'add':
                $item = MenuItem::find($itemId);
                if (!$item || !$item->is_available) {
                    $ok = false;
                    $message = 'Sorry, this item is not available right now.';
                    break;
                }
                $qty = max(1, min(20, (int) $request->input('qty', 1)));
                $cart[$itemId] = min(20, ($cart[$itemId] ?? 0) + $qty);
                $message = $item->name . ' added to your cart.';
                break;

            case 'update':
                $qty = (int) $request->input('qty', 0);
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

        session(['cart' => $cart]);

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'count' => cart_count(),
            ]);
        }

        $redirectTarget = $request->input('redirect', 'cart');
        $routeName = match ($redirectTarget) {
            'menu', 'menu.php' => 'menu',
            'index.php', 'home' => 'home',
            default => 'cart',
        };

        return redirect()->route($routeName)->with($ok ? 'success' : 'error', $message);
    }
}
