<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $summary = cart_summary();
        if (!$summary['items']) {
            return redirect()->route('menu')->with('error', 'Your cart is empty. Add some dishes first.');
        }

        $form = [
            'name' => '', 'phone' => '', 'email' => '', 'address' => '',
            'location_note' => '', 'latitude' => '', 'longitude' => '',
            'payment' => 'cod', 'wallet' => '', 'notes' => '',
        ];
        $hasSavedLocation = false;

        if ($uid = session('user_id')) {
            $u = User::find($uid);
            if ($u) {
                $form['name'] = $u->full_name;
                $form['phone'] = $u->phone;
                $form['email'] = $u->email;
                $form['address'] = (string) $u->address;
                $form['location_note'] = (string) $u->location_note;
                $form['latitude'] = (string) $u->latitude;
                $form['longitude'] = (string) $u->longitude;
                $hasSavedLocation = $form['location_note'] !== '';
            }
        }

        return view('pages.order', compact('summary', 'form', 'hasSavedLocation'));
    }

    public function store(Request $request): RedirectResponse
    {
        $summary = cart_summary();
        if (!$summary['items']) {
            return redirect()->route('menu')->with('error', 'Your cart is empty. Add some dishes first.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'location_note' => ['required', 'string', 'min:3', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'payment' => ['required', 'in:cod,jazzcash,easypaisa'],
            'wallet' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Please enter your full name.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.email' => 'Please enter a valid email address.',
            'address.min' => 'Please enter your full delivery address.',
            'location_note.min' => 'Please enter your delivery location (area or nearest landmark).',
            'payment.in' => 'Please choose a payment method.',
        ]);

        if (in_array($validated['payment'], ['jazzcash', 'easypaisa'], true)
            && !preg_match('/^[0-9+\-\s]{7,20}$/', (string) ($validated['wallet'] ?? ''))) {
            return back()->withInput()->withErrors(['wallet' => 'Please enter the mobile number for your wallet payment.']);
        }

        foreach ($summary['items'] as $item) {
            if (!$item['is_available']) {
                return back()->withInput()->withErrors(['cart' => $item['name'] . ' is no longer available. Please remove it from your cart.']);
            }
        }

        $lat = isset($validated['latitude']) && $validated['latitude'] !== '' ? round((float) $validated['latitude'], 7) : null;
        $lng = isset($validated['longitude']) && $validated['longitude'] !== '' ? round((float) $validated['longitude'], 7) : null;

        try {
            $orderNumber = DB::transaction(function () use ($validated, $summary, $lat, $lng) {
                $orderNumber = 'ZK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $paymentStatus = $validated['payment'] === 'cod'
                    ? 'Pay on delivery'
                    : 'Paid (simulated) via ' . ($validated['payment'] === 'jazzcash' ? 'JazzCash' : 'EasyPaisa');

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => session('user_id'),
                    'customer_name' => trim($validated['name']),
                    'phone' => trim($validated['phone']),
                    'email' => trim($validated['email']),
                    'address' => trim($validated['address']),
                    'location_note' => trim($validated['location_note']),
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'order_notes' => ($validated['notes'] ?? '') !== '' ? trim($validated['notes']) : null,
                    'payment_method' => $validated['payment'],
                    'payment_status' => $paymentStatus,
                    'subtotal' => $summary['subtotal'],
                    'delivery_charge' => $summary['delivery'],
                    'total' => $summary['total'],
                    'status' => 'Pending',
                ]);

                foreach ($summary['items'] as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_item_id' => $item['id'],
                        'item_name' => $item['name'],
                        'unit_price' => $item['price'],
                        'quantity' => $item['qty'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                if ($uid = session('user_id')) {
                    User::where('id', $uid)->update([
                        'address' => trim($validated['address']),
                        'location_note' => trim($validated['location_note']),
                        'latitude' => $lat,
                        'longitude' => $lng,
                    ]);
                }

                return $orderNumber;
            });

            session()->forget('cart');
            session(['just_ordered' => $orderNumber]);

            return redirect()->route('track-order', ['order' => $orderNumber])
                ->with('success', 'Thank you! Your order ' . $orderNumber . ' has been placed.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['order' => 'We could not place your order. Please try again.']);
        }
    }

    public function track(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $no = strtoupper(trim((string) $request->input('order_number', '')));

            return redirect()->route('track-order', ['order' => $no]);
        }

        $searchNo = strtoupper(trim((string) $request->query('order', '')));
        $searched = $searchNo !== '';
        $order = $searched ? Order::with('items')->where('order_number', $searchNo)->first() : null;
        $items = $order ? $order->items : collect();

        $steps = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered'];
        $currentIndex = $order ? array_search($order->status, $steps, true) : false;
        $stepIcons = ['receipt', 'check', 'chef', 'truck', 'heart'];
        $barWidth = ($currentIndex !== false) ? round($currentIndex / (count($steps) - 1) * 80) . '%' : '0%';
        $justOrdered = session('just_ordered') === $searchNo;
        session()->forget('just_ordered');

        return view('pages.track-order', compact('searchNo', 'searched', 'order', 'items', 'steps', 'currentIndex', 'stepIcons', 'barWidth', 'justOrdered'));
    }
}
