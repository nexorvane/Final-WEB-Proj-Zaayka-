@extends('layouts.admin', ['pageTitle' => 'Branches | Zaayka Admin'])

@section('content')
<div class="panel-head">
    <div><h1>Branches</h1><p class="page-sub" style="margin:0">Locations shown on the public Locations page, with a live map.</p></div>
    @if (!$showForm)<a href="{{ route('admin.branches', ['new' => 1]) }}" class="btn btn-gold">{!! icon('plus') !!} Add Branch</a>@endif
</div>

@if ($showForm)
<form method="post" action="{{ route('admin.branches.handle') }}" class="panel admin-section">
    @csrf
    <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="{{ (int) ($edit->id ?? 0) }}">
    <div class="panel-head"><h2>{{ $edit ? 'Edit Branch' : 'New Branch' }}</h2><a href="{{ route('admin.branches') }}" class="act">{!! icon('x') !!}</a></div>
    <div class="form-grid">
        <div><label for="name">Branch Name</label><input id="name" name="name" required value="{{ $edit->name ?? '' }}" placeholder="e.g. Gulberg Branch"></div>
        <div><label for="city">City</label><input id="city" name="city" required value="{{ $edit->city ?? 'Lahore' }}"></div>
        <div class="full"><label for="address">Full Address</label><input id="address" name="address" required value="{{ $edit->address ?? '' }}"></div>
        <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ $edit->phone ?? '' }}"></div>
        <div><label for="opening_hours">Opening Hours</label><input id="opening_hours" name="opening_hours" value="{{ $edit->opening_hours ?? '12:00 PM - 11:00 PM' }}"></div>
        <div class="full"><label for="map_url">Google Maps Link <span class="muted">(optional)</span></label><input id="map_url" type="url" name="map_url" value="{{ $edit->map_url ?? '' }}" placeholder="Leave empty to create one from the address"></div>
        <div class="full check-row"><label><input type="checkbox" name="is_active" {{ (!$edit || $edit->is_active) ? 'checked' : '' }}> Show on website</label></div>
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('check') !!} Save Branch</button></div>
</form>
@endif

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Branch</th><th>City</th><th>Phone</th><th>Hours</th><th>Visible</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($branches as $b)
            <tr>
                <td><strong>{{ $b->name }}</strong><br><span class="muted text-sm">{{ $b->address }}</span></td>
                <td>{{ $b->city }}</td>
                <td>{{ $b->phone }}</td>
                <td class="text-sm">{{ $b->opening_hours }}</td>
                <td>{!! $b->is_active ? status_badge('Approved') : status_badge('Closed') !!}</td>
                <td><div class="row-actions">
                    <a href="{{ route('admin.branches', ['edit' => $b->id]) }}" class="act" title="Edit">{!! icon('edit') !!}</a>
                    <form method="post" action="{{ route('admin.branches.handle') }}" style="display:inline">@csrf<input type="hidden" name="id" value="{{ (int) $b->id }}"><button name="action" value="delete" class="act danger" data-confirm="Delete this branch?">{!! icon('trash') !!}</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">No branches yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
