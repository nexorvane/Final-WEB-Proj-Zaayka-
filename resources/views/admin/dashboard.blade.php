@extends('layouts.admin', ['pageTitle' => ($isSuperAdmin ? 'Dashboard' : 'Operations Dashboard') . ' | Zaayka Admin'])

@section('content')
<h1>Good {{ (int) date('H') < 12 ? 'morning' : ((int) date('H') < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', session('admin_name', 'Admin'))[0] }}</h1>
<p class="page-sub">
    @if ($isSuperAdmin)
        Here's what's happening at Zaayka today, {{ date('l, d F Y') }}.
    @else
        Kitchen &amp; Floor Operations for {{ date('l, d F Y') }} &mdash; manage live orders, table bookings, and dish availability.
    @endif
</p>

@if ($isSuperAdmin)
<div class="kpis">
    <div class="kpi"><span class="icon-circle">{!! icon('wallet') !!}</span><div><span>Today's Revenue</span><strong>{{ price($todayRevenue) }}</strong><small>{{ plural($todayOrders, 'order') }} today</small></div></div>
    <div class="kpi red"><span class="icon-circle">{!! icon('flame') !!}</span><div><span>Active Orders</span><strong>{{ $activeOrders }}</strong><small><a href="{{ route('admin.orders', ['status' => 'Pending']) }}" class="text-gold">{{ $pendingOrders }} waiting for confirmation</a></small></div></div>
    <div class="kpi green"><span class="icon-circle">{!! icon('chart') !!}</span><div><span>This Month</span><strong>{{ price($monthRevenue) }}</strong><small>Avg. order {{ price($avgOrder) }}</small></div></div>
    <div class="kpi blue"><span class="icon-circle">{!! icon('users') !!}</span><div><span>Customers</span><strong>{{ $customers }}</strong><small>+{{ $newCustomers }} this week</small></div></div>
</div>

<div class="admin-grid-2 admin-section">
    <div class="panel">
        <div class="panel-head">
            <h2>Revenue – Last 7 Days</h2>
            <span class="price">{{ price($weekTotal) }}</span>
        </div>
        <div class="chart">
            @foreach ($days as $i => $d)
                <div class="chart-col">
                    <div class="chart-bar" style="height:{{ max(1.5, round($d['total'] / $maxDay * 100, 1)) }}%;animation-delay:{{ $i * 0.08 }}s">
                        <span class="tip">{{ $d['date'] }}: {{ price($d['total']) }} ({{ $d['count'] }})</span>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="chart-labels">@foreach ($days as $d)<span>{{ $d['label'] }}</span>@endforeach</div>
        <p class="field-hint" style="margin-top:14px">All-time revenue: <strong class="text-gold">{{ price($totalRevenue) }}</strong> from {{ plural($totalOrders, 'order') }} (cancelled orders excluded).</p>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Orders by Status</h2></div>
        <div class="breakdown">
            @foreach ($statuses as $s)
                @php $c = (int) ($statusRows[$s] ?? 0); @endphp
                <div class="breakdown-row">
                    <span>{{ $s }}</span>
                    <div class="progress"><span style="width:0;background:{{ $statusColors[$s] }}" data-width="{{ $totalOrders ? round($c / $totalOrders * 100) : 0 }}%"></span></div>
                    <b>{{ $c }}</b>
                </div>
            @endforeach
        </div>
    </div>
</div>
@else
<div class="kpis">
    <div class="kpi red"><span class="icon-circle">{!! icon('flame') !!}</span><div><span>Pending Confirmation</span><strong>{{ $pendingOrders }}</strong><small><a href="{{ route('admin.orders', ['status' => 'Pending']) }}" class="text-gold">Review new orders</a></small></div></div>
    <div class="kpi"><span class="icon-circle">{!! icon('chef') !!}</span><div><span>In Kitchen (Preparing)</span><strong>{{ $preparingOrders }}</strong><small>{{ $activeOrders }} total active orders</small></div></div>
    <div class="kpi blue"><span class="icon-circle">{!! icon('truck') !!}</span><div><span>Out for Delivery</span><strong>{{ $outForDelivery }}</strong><small>{{ plural($todayOrders, 'order') }} placed today</small></div></div>
    <div class="kpi green"><span class="icon-circle">{!! icon('calendar') !!}</span><div><span>Confirmed Guests Today</span><strong>{{ $todayGuests }}</strong><small><a href="{{ route('admin.reservations') }}" class="text-gold">View reservations</a></small></div></div>
</div>

<div class="admin-grid-2 admin-section">
    <div class="panel">
        <div class="panel-head"><h2>Live Order Queue</h2><a href="{{ route('admin.orders') }}" class="card-link">Manage queue {!! icon('arrow') !!}</a></div>
        <div class="breakdown">
            @foreach ($statuses as $s)
                @php $c = (int) ($statusRows[$s] ?? 0); @endphp
                <div class="breakdown-row">
                    <span>{{ $s }}</span>
                    <div class="progress"><span style="width:0;background:{{ $statusColors[$s] }}" data-width="{{ $totalOrders ? round($c / $totalOrders * 100) : 0 }}%"></span></div>
                    <b>{{ $c }}</b>
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Manager Quick Actions</h2></div>
        <div class="breakdown">
            <a href="{{ route('admin.orders', ['status' => 'Pending']) }}" class="btn btn-small btn-gold" style="justify-content:flex-start">{!! icon('receipt') !!} Confirm Pending Orders ({{ $pendingOrders }})</a>
            <a href="{{ route('admin.menu') }}" class="btn btn-small btn-outline" style="justify-content:flex-start">{!! icon('utensils') !!} Update Dish Availability</a>
            <a href="{{ route('admin.reservations') }}" class="btn btn-small btn-outline" style="justify-content:flex-start">{!! icon('calendar') !!} Review Table Reservations</a>
            <a href="{{ route('admin.catering') }}" class="btn btn-small btn-outline" style="justify-content:flex-start">{!! icon('party') !!} Follow Up Catering Enquiries</a>
            <a href="{{ route('admin.messages') }}" class="btn btn-small btn-outline" style="justify-content:flex-start">{!! icon('inbox') !!} Reply to Customer Messages</a>
        </div>
    </div>
</div>
@endif

<div class="admin-grid-2 admin-section">
    <div class="panel">
        <div class="panel-head"><h2>Recent Orders</h2><a href="{{ route('admin.orders') }}" class="card-link">View all {!! icon('arrow') !!}</a></div>
        <div class="table-wrap" style="border:0">
            <table>
                <thead><tr><th>Order</th><th>Customer</th>@if ($isSuperAdmin)<th>Total</th>@endif<th>Status</th><th>Time</th></tr></thead>
                <tbody>
                @forelse ($recent as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o->id) }}" class="text-gold"><strong>{{ $o->order_number }}</strong></a></td>
                        <td>{{ $o->customer_name }}</td>
                        @if ($isSuperAdmin)<td>{{ price($o->total) }}</td>@endif
                        <td>{!! status_badge($o->status) !!}</td>
                        <td class="muted text-sm">{{ time_ago($o->created_at) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $isSuperAdmin ? 5 : 4 }}" class="empty">No orders yet. They will appear here as soon as customers order.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        @if ($isSuperAdmin)
        <div class="panel admin-section">
            <div class="panel-head"><h2>Best Selling Dishes</h2><a href="{{ route('admin.menu') }}" class="card-link">Menu {!! icon('arrow') !!}</a></div>
            @if ($topDishes->isEmpty())
                <p class="muted">No dish sales yet.</p>
            @else
                <ul class="mini-list">
                    @foreach ($topDishes as $d)
                        <li>
                            <img src="{{ img_url($d->image) }}" alt="">
                            <div class="grow"><strong>{{ $d->item_name }}</strong><small>{{ (int) $d->qty }} sold</small></div>
                            <span>{{ price($d->revenue) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        @endif

        <div class="panel">
            <div class="panel-head"><h2>Upcoming Reservations</h2><a href="{{ route('admin.reservations') }}" class="card-link">Manage {!! icon('arrow') !!}</a></div>
            @if ($upcoming->isEmpty())
                <p class="muted">No upcoming bookings.</p>
            @else
                <ul class="mini-list">
                    @foreach ($upcoming as $r)
                        <li>
                            <div class="grow">
                                <strong>{{ $r->name }} ({{ (int) $r->guests }} guests)</strong>
                                <small>{{ date('D, d M', strtotime($r->reservation_date)) }} at {{ date('h:i A', strtotime($r->reservation_time)) }}</small>
                            </div>
                            {!! status_badge($r->status) !!}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
