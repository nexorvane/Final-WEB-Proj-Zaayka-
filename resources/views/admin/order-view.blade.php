@extends('layouts.admin', ['pageTitle' => 'Order ' . $order->order_number . ' | Zaayka Admin'])

@section('content')
<div class="panel-head no-print">
    <div>
        <a href="{{ route('admin.orders') }}" class="card-link">&larr; All orders</a>
        <h1 style="margin-top:6px">{{ $order->order_number }}</h1>
        <p class="muted">Placed {{ $order->created_at?->format('l, d M Y \a\t h:i A') }} &middot; {{ time_ago($order->created_at) }}</p>
    </div>
    <div class="row-actions">
        {!! status_badge($order->status) !!}
        <button onclick="window.print()" class="btn btn-small btn-outline">{!! icon('print') !!} Print Receipt</button>
    </div>
</div>

<div class="admin-grid-2">
    <div>
        <div class="panel">
            <div class="panel-head"><h2>Items</h2></div>
            <ul class="mini-list">
                @foreach ($order->items as $it)
                    <li>
                        <img src="{{ img_url($it->menuItem?->image) }}" alt="">
                        <div class="grow"><strong>{{ $it->item_name }}</strong><small>{{ (int) $it->quantity }} &times; {{ price($it->unit_price) }}</small></div>
                        <span>{{ price($it->line_total) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="summary-row" style="margin-top:14px"><span>Subtotal</span><span>{{ price($order->subtotal) }}</span></div>
            <div class="summary-row"><span>Delivery</span><span>{{ $order->delivery_charge > 0 ? price($order->delivery_charge) : 'Free' }}</span></div>
            <div class="summary-row total"><span>Total</span><span>{{ price($order->total) }}</span></div>
            @if (!empty($order->order_notes))
                <div class="alert alert-info" style="margin-top:16px"><strong>Customer note:</strong> {{ $order->order_notes }}</div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head"><h2>Delivery Location</h2>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener" class="btn btn-small btn-outline">{!! icon('navigation') !!} Open in Google Maps</a>
            </div>
            <dl class="detail-list" style="margin-bottom:16px">
                <dt>Address</dt><dd>{{ $order->address }}</dd>
                <dt>Landmark</dt><dd>{{ $order->location_note ?: '—' }}</dd>
                <dt>GPS</dt><dd>{{ $hasGps ? $order->latitude . ', ' . $order->longitude : 'Not shared' }}</dd>
            </dl>
            <iframe class="branch-map no-print" style="height:260px;border-radius:10px" loading="lazy" title="Delivery map"
                src="https://maps.google.com/maps?q={{ urlencode($mapQuery) }}&z=15&output=embed"></iframe>
        </div>
    </div>

    <div>
        <div class="panel no-print">
            <div class="panel-head"><h2>Update Status</h2></div>
            <form method="post" action="{{ route('admin.orders.updateSingle', $order->id) }}">
                @csrf
                <div class="breakdown">
                    @foreach ($statuses as $s)
                        <button type="submit" name="status" value="{{ $s }}" class="btn btn-small {{ $order->status === $s ? 'btn-gold' : 'btn-outline' }}" style="justify-content:flex-start">{!! $order->status === $s ? icon('check') : '' !!} {{ $s }}</button>
                    @endforeach
                </div>
            </form>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Customer</h2></div>
            <dl class="detail-list">
                <dt>Name</dt><dd>{{ $order->customer_name }}</dd>
                <dt>Phone</dt><dd><a href="tel:{{ $order->phone }}" class="text-gold">{{ $order->phone }}</a></dd>
                <dt>Email</dt><dd><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd>
                <dt>Payment</dt><dd>{{ $order->payment_status }}</dd>
            </dl>
            <div class="row-actions no-print" style="margin-top:16px">
                <a class="btn btn-small btn-outline" target="_blank" rel="noopener"
                    href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->phone) }}?text={{ urlencode('Assalam-o-Alaikum ' . $order->customer_name . ', your Zaayka order ' . $order->order_number . ' is currently: ' . $order->status . '.') }}">{!! icon('whatsapp') !!} WhatsApp Customer</a>
                @if (session('admin_role') === 'super_admin')
                    <form method="post" action="{{ route('admin.orders.updateSingle', $order->id) }}" style="margin-left:auto">
                        @csrf
                        <button type="submit" name="action" value="delete" class="btn btn-small btn-outline" style="color:var(--red);border-color:var(--red)" data-confirm="Delete this order permanently?">{!! icon('trash') !!} Delete</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
