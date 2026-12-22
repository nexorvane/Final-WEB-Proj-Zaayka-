@extends('layouts.admin', ['pageTitle' => 'Orders | Zaayka Admin'])

@section('content')
<h1>Orders</h1>
<p class="page-sub">Confirm new orders, move them through the kitchen and mark them delivered.</p>

<div class="toolbar">
    <div class="tabs">
        <a href="{{ route('admin.orders') }}" class="{{ $filter === '' ? 'active' : '' }}">All<em>{{ $all }}</em></a>
        @foreach ($statuses as $s)
            <a href="{{ route('admin.orders', ['status' => $s]) }}" class="{{ $filter === $s ? 'active' : '' }}">{{ $s }}<em>{{ (int) ($counts[$s] ?? 0) }}</em></a>
        @endforeach
    </div>
    <form method="get" action="{{ route('admin.orders') }}" class="search-box" style="margin-left:auto">
        @if ($filter)<input type="hidden" name="status" value="{{ $filter }}">@endif
        {!! icon('search') !!}
        <input type="search" name="q" value="{{ $search }}" placeholder="Order no., name or phone">
    </form>
</div>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead>
            <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Update</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $o)
            @php
                $itemsText = $o->items->map(fn ($it) => $it->quantity . '× ' . $it->item_name)->implode(', ');
            @endphp
            <tr>
                <td>
                    <a href="{{ route('admin.orders.show', $o->id) }}" class="text-gold"><strong>{{ $o->order_number }}</strong></a><br>
                    <span class="muted text-sm">{{ $o->created_at?->format('d M, h:i A') }}</span>
                </td>
                <td>{{ $o->customer_name }}<br><a href="tel:{{ $o->phone }}" class="muted text-sm">{{ $o->phone }}</a></td>
                <td class="text-sm"><div class="clip" title="{{ $itemsText }}">{{ $itemsText }}</div></td>
                <td><strong>{{ price($o->total) }}</strong></td>
                <td class="text-sm">{{ $o->payment_status }}</td>
                <td>{!! status_badge($o->status) !!}</td>
                <td>
                    <form method="post" action="{{ route('admin.orders.update') }}" class="inline-form">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ (int) $o->id }}">
                        <input type="hidden" name="filter" value="{{ $filter }}">
                        <input type="hidden" name="q" value="{{ $search }}">
                        <select name="status" onchange="this.form.submit()" aria-label="Change status">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" {{ $o->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td><a href="{{ route('admin.orders.show', $o->id) }}" class="act" title="View order">{!! icon('eye') !!}</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No orders found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
