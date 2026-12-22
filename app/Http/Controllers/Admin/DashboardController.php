<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayRevenue = (float) Order::where('status', '!=', 'Cancelled')->whereDate('created_at', today())->sum('total');
        $todayOrders = Order::whereDate('created_at', today())->count();
        $monthRevenue = (float) Order::where('status', '!=', 'Cancelled')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('total');
        $totalRevenue = (float) Order::where('status', '!=', 'Cancelled')->sum('total');
        $totalOrders = Order::count();
        $activeOrders = Order::whereIn('status', ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery'])->count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $customers = User::count();
        $newCustomers = User::where('created_at', '>=', now()->subDays(7))->count();
        $avgOrder = (float) (Order::where('status', '!=', 'Cancelled')->avg('total') ?? 0);

        $rows = Order::selectRaw('DATE(created_at) as d, SUM(total) as t, COUNT(*) as c')
            ->where('status', '!=', 'Cancelled')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('d');

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->format('Y-m-d');
            $days[] = [
                'label' => date('D', strtotime($d)),
                'date' => date('d M', strtotime($d)),
                'total' => (float) ($rows[$d]->t ?? 0),
                'count' => (int) ($rows[$d]->c ?? 0),
            ];
        }
        $maxDay = max(1, max(array_column($days, 'total')));
        $weekTotal = array_sum(array_column($days, 'total'));

        $statusRows = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status')->all();
        $statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
        $statusColors = [
            'Pending' => '#f0ad4e',
            'Confirmed' => '#7fb3e6',
            'Preparing' => '#b693e8',
            'Out for Delivery' => '#5fd3cd',
            'Delivered' => '#5fc987',
            'Cancelled' => '#ef7d77',
        ];

        $topDishes = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin('menu_items as m', 'm.id', '=', 'oi.menu_item_id')
            ->where('o.status', '!=', 'Cancelled')
            ->groupBy('oi.item_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get([
                'oi.item_name',
                DB::raw('SUM(oi.quantity) as qty'),
                DB::raw('SUM(oi.line_total) as revenue'),
                DB::raw('MAX(m.image) as image'),
            ]);

        $recent = Order::orderByDesc('created_at')->limit(8)->get(['id', 'order_number', 'customer_name', 'total', 'status', 'created_at']);
        $upcoming = Reservation::whereDate('reservation_date', '>=', today())
            ->where('status', '!=', 'Rejected')
            ->orderBy('reservation_date')
            ->orderBy('reservation_time')
            ->limit(5)
            ->get(['name', 'guests', 'reservation_date', 'reservation_time', 'status']);

        $isSuperAdmin = session('admin_role') === 'super_admin';
        $todayGuests = (int) Reservation::whereDate('reservation_date', today())
            ->where('status', 'Approved')
            ->sum('guests');
        $outForDelivery = (int) ($statusRows['Out for Delivery'] ?? 0);
        $preparingOrders = (int) ($statusRows['Preparing'] ?? 0);

        return view('admin.dashboard', compact(
            'isSuperAdmin', 'todayGuests', 'outForDelivery', 'preparingOrders',
            'todayRevenue', 'todayOrders', 'monthRevenue', 'totalRevenue', 'totalOrders',
            'activeOrders', 'pendingOrders', 'customers', 'newCustomers', 'avgOrder',
            'days', 'maxDay', 'weekTotal', 'statusRows', 'statuses', 'statusColors',
            'topDishes', 'recent', 'upcoming'
        ));
    }
}
