@extends('layouts.admin', ['pageTitle' => 'Customers | Zaayka Admin'])

@section('content')
<h1>Customers</h1>
<p class="page-sub">{{ $rows->count() }} registered customers.</p>

<div class="toolbar">
    <div class="search-box">{!! icon('search') !!}<input type="search" placeholder="Search name, email or phone" data-table-search="#custTable"></div>
</div>
<div class="table-wrap panel" style="padding:0" id="custTable">
    <table>
        <thead><tr><th>Customer</th><th>Contact</th><th>Address</th><th>Orders</th><th>Total Spent</th><th>Last Order</th><th>Joined</th></tr></thead>
        <tbody>
        @forelse ($rows as $u)
            <tr>
                <td style="display:flex;align-items:center;gap:10px"><span class="avatar sm">{{ mb_strtoupper(mb_substr($u->full_name, 0, 1)) }}</span><strong>{{ $u->full_name }}</strong></td>
                <td><a href="tel:{{ $u->phone }}">{{ $u->phone }}</a><br><span class="muted text-sm">{{ $u->email }}</span></td>
                <td class="text-sm"><div class="clip">{{ $u->address ?: '—' }}</div></td>
                <td>{{ (int) $u->orders }}</td>
                <td class="text-gold">{{ price($u->spent) }}</td>
                <td class="muted text-sm">{{ $u->last_order ? time_ago($u->last_order) : '—' }}</td>
                <td class="muted text-sm">{{ date('d M Y', strtotime($u->created_at)) }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No customers have registered yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
