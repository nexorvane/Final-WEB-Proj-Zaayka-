@extends('layouts.admin', ['pageTitle' => 'Reservations | Zaayka Admin'])

@section('content')
<h1>Reservations</h1>
<p class="page-sub">Approve or reject table requests. <strong class="text-gold">{{ $today }}</strong> confirmed guests today.</p>

<div class="toolbar">
    <div class="tabs">
        @foreach (['upcoming' => 'Upcoming', 'past' => 'Past', 'all' => 'All'] as $k => $l)
            <a href="{{ route('admin.reservations', ['view' => $k]) }}" class="{{ $view === $k ? 'active' : '' }}">{{ $l }}</a>
        @endforeach
    </div>
    <div class="search-box" style="margin-left:auto">{!! icon('search') !!}<input type="search" placeholder="Search name or phone" data-table-search="#resTable"></div>
</div>

<div class="table-wrap panel" style="padding:0" id="resTable">
    <table>
        <thead><tr><th>Guest</th><th>Date &amp; Time</th><th>Guests</th><th>Requests</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($rows as $r)
            <tr>
                <td><strong>{{ $r->name }}</strong><br><a href="tel:{{ $r->phone }}" class="muted text-sm">{{ $r->phone }}</a><br><span class="muted text-sm">{{ $r->email }}</span></td>
                <td>{{ date('D, d M Y', strtotime($r->reservation_date)) }}<br><span class="text-gold">{{ date('h:i A', strtotime($r->reservation_time)) }}</span></td>
                <td>{{ (int) $r->guests }}</td>
                <td class="text-sm">{{ $r->special_requests ?: '—' }}</td>
                <td>{!! status_badge($r->status) !!}</td>
                <td>
                    <form method="post" action="{{ route('admin.reservations.handle') }}" class="row-actions">
                        @csrf
                        <input type="hidden" name="view" value="{{ $view }}">
                        <input type="hidden" name="reservation_id" value="{{ (int) $r->id }}">
                        @if ($r->status !== 'Approved')<button name="status" value="Approved" class="act ok" title="Approve">{!! icon('check') !!}</button>@endif
                        @if ($r->status !== 'Rejected')<button name="status" value="Rejected" class="act danger" title="Reject">{!! icon('x') !!}</button>@endif
                        <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this reservation?">{!! icon('trash') !!}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">No reservations here.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
