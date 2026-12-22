@extends('layouts.admin', ['pageTitle' => 'Catering Enquiries | Zaayka Admin'])

@section('content')
<h1>Catering Enquiries</h1>
<p class="page-sub">Event requests from the catering page. Call the customer, then mark the enquiry as contacted or closed.</p>

<div class="toolbar">
    <div class="tabs">
        <a href="{{ route('admin.catering') }}" class="{{ !$filter ? 'active' : '' }}">All<em>{{ array_sum($counts) }}</em></a>
        @foreach ($statuses as $s)
            <a href="{{ route('admin.catering', ['status' => $s]) }}" class="{{ $filter === $s ? 'active' : '' }}">{{ $s }}<em>{{ (int) ($counts[$s] ?? 0) }}</em></a>
        @endforeach
    </div>
</div>

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Customer</th><th>Event</th><th>Date</th><th>Guests</th><th>Location &amp; Requirements</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($rows as $c)
            <tr>
                <td><strong>{{ $c->name }}</strong><br><a href="tel:{{ $c->phone }}" class="muted text-sm">{{ $c->phone }}</a><br><span class="muted text-sm">{{ $c->email }}</span></td>
                <td>{{ $c->event_type }}<br><span class="muted text-sm">received {{ time_ago($c->created_at) }}</span></td>
                <td>{{ date('d M Y', strtotime($c->event_date)) }}</td>
                <td>{{ (int) $c->guests }}</td>
                <td class="text-sm">{{ $c->event_location }}<br><span class="muted">{!! nl2br(e($c->requirements)) !!}</span></td>
                <td>{!! status_badge($c->status) !!}</td>
                <td>
                    <div class="row-actions">
                        <form method="post" action="{{ route('admin.catering.handle') }}" class="inline-form">
                            @csrf
                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="id" value="{{ (int) $c->id }}">
                            <select name="status" onchange="this.form.submit()" aria-label="Status">
                                @foreach ($statuses as $s)
                                    <option value="{{ $s }}" {{ $c->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="post" action="{{ route('admin.catering.handle') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="id" value="{{ (int) $c->id }}">
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this enquiry?">{!! icon('trash') !!}</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No catering enquiries yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
