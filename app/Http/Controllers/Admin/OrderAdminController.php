<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderAdminController extends Controller
{
    private array $statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];

    public function index(Request $request): View
    {
        $filter = in_array($request->query('status'), $this->statuses, true) ? $request->query('status') : '';
        $search = trim((string) $request->query('q', ''));

        $counts = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status')->all();
        $all = array_sum($counts);

        $query = Order::with('items')->orderByDesc('created_at');
        if ($filter !== '') {
            $query->where('status', $filter);
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('order_number', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            });
        }
        $orders = $query->limit(300)->get();

        return view('admin.orders', [
            'statuses' => $this->statuses,
            'filter' => $filter,
            'search' => $search,
            'counts' => $counts,
            'all' => $all,
            'orders' => $orders,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $orderId = (int) $request->input('order_id', 0);
        $filter = $request->input('filter', '');
        $q = $request->input('q', '');
        $backParams = array_filter(['status' => $filter, 'q' => $q]);

        if ($request->input('action') === 'delete' && session('admin_role') === 'super_admin') {
            Order::where('id', $orderId)->delete();

            return redirect()->route('admin.orders', $backParams)->with('success', 'Order deleted.');
        }

        $newStatus = (string) $request->input('status', '');
        if (in_array($newStatus, $this->statuses, true)) {
            Order::where('id', $orderId)->update(['status' => $newStatus]);

            return redirect()->route('admin.orders', $backParams)->with('success', 'Order status updated to "' . $newStatus . '".');
        }

        return redirect()->route('admin.orders', $backParams);
    }

    public function show(int $id): View|RedirectResponse
    {
        $order = Order::with(['user', 'items.menuItem'])->find($id);
        if (!$order) {
            return redirect()->route('admin.orders')->with('error', 'Order not found.');
        }

        $hasGps = $order->latitude !== null && $order->longitude !== null;
        $mapQuery = $hasGps ? $order->latitude . ',' . $order->longitude : $order->address;

        return view('admin.order-view', [
            'order' => $order,
            'statuses' => $this->statuses,
            'hasGps' => $hasGps,
            'mapQuery' => $mapQuery,
        ]);
    }

    public function updateSingle(Request $request, int $id): RedirectResponse
    {
        if ($request->input('action') === 'delete' && session('admin_role') === 'super_admin') {
            Order::where('id', $id)->delete();

            return redirect()->route('admin.orders')->with('success', 'Order deleted.');
        }

        $newStatus = (string) $request->input('status', '');
        if (in_array($newStatus, $this->statuses, true)) {
            Order::where('id', $id)->update(['status' => $newStatus]);

            return redirect()->route('admin.orders.show', $id)->with('success', 'Status updated to "' . $newStatus . '".');
        }

        return redirect()->route('admin.orders.show', $id);
    }
}
