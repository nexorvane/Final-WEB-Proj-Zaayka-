@extends('layouts.admin', ['pageTitle' => 'Menu Items | Zaayka Admin'])

@section('content')
<div class="panel-head">
    <div><h1>Menu Items</h1><p class="page-sub" style="margin:0">Add dishes, update prices, upload photos or mark items sold out.</p></div>
    @if (!$showForm)<a href="{{ route('admin.menu', ['new' => 1]) }}" class="btn btn-gold">{!! icon('plus') !!} Add Dish</a>@endif
</div>

@if ($showForm)
<form method="post" action="{{ route('admin.menu.handle') }}" enctype="multipart/form-data" class="panel admin-section">
    @csrf
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="item_id" value="{{ (int) ($editItem->id ?? 0) }}">
    <div class="panel-head">
        <h2>{{ $editItem ? 'Edit Dish: ' . $editItem->name : 'Add New Dish' }}</h2>
        <a href="{{ route('admin.menu') }}" class="act" title="Close">{!! icon('x') !!}</a>
    </div>
    <div class="admin-grid-2" style="gap:26px">
        <div class="form-grid">
            <div class="full"><label for="name">Dish Name</label><input id="name" name="name" required value="{{ $editItem->name ?? '' }}"></div>
            <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $c)
                        <option value="{{ (int) $c->id }}" {{ (int) ($editItem->category_id ?? 0) === (int) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label for="price">Price (PKR)</label><input id="price" type="number" step="1" min="1" name="price" required value="{{ $editItem ? (int) $editItem->price : '' }}"></div>
            <div>
                <label for="spice_level">Spice Level</label>
                <select id="spice_level" name="spice_level">
                    @foreach ([0 => 'None', 1 => 'Mild', 2 => 'Medium', 3 => 'Spicy'] as $lv => $lbl)
                        <option value="{{ $lv }}" {{ (int) ($editItem->spice_level ?? 0) === $lv ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="full"><label for="description">Description</label><textarea id="description" name="description" style="min-height:80px">{{ $editItem->description ?? '' }}</textarea></div>
            <div class="full check-row">
                <label><input type="checkbox" name="is_available" {{ (!$editItem || $editItem->is_available) ? 'checked' : '' }}> Available for order</label>
                <label><input type="checkbox" name="is_signature" {{ ($editItem && $editItem->is_signature) ? 'checked' : '' }}> Chef's Special (homepage)</label>
            </div>
        </div>
        <div>
            <img id="dishPreview" class="img-preview" src="{{ img_url($editItem->image ?? '') }}" alt="Dish preview">
            <label for="photo" style="margin-top:12px">Upload Photo (JPG, PNG or WEBP, max 4 MB)</label>
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="dishPreview">
            <label for="photo_link" style="margin-top:12px">…or paste a direct picture link</label>
            <input id="photo_link" type="url" name="photo_link" placeholder="https://...">
            <p class="field-hint">Tip: real photos of your own dishes sell best.</p>
        </div>
    </div>
    <div class="form-actions" style="justify-content:flex-start">
        <button type="submit" class="btn btn-gold">{!! icon('check') !!} {{ $editItem ? 'Save Changes' : 'Add Dish' }}</button>
        <a href="{{ route('admin.menu') }}" class="btn btn-outline">Cancel</a>
    </div>
</form>
@endif

<div class="toolbar">
    <div class="tabs">
        <a href="{{ route('admin.menu') }}" class="{{ $catFilter === 0 ? 'active' : '' }}">All</a>
        @foreach ($categories as $c)
            <a href="{{ route('admin.menu', ['cat' => $c->id]) }}" class="{{ $catFilter === (int) $c->id ? 'active' : '' }}">{{ $c->name }}</a>
        @endforeach
    </div>
    <div class="search-box" style="margin-left:auto">{!! icon('search') !!}<input type="search" placeholder="Filter dishes..." data-table-search="#menuTable"></div>
</div>

<div class="table-wrap panel" style="padding:0" id="menuTable">
    <table>
        <thead><tr><th>Dish</th><th>Category</th><th>Price</th><th>Sold</th><th>Available</th><th>Special</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($items as $it)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px">
                        <img class="thumb" src="{{ img_url($it->image) }}" alt="">
                        <div><strong>{{ $it->name }}</strong><br><span class="muted text-sm clip">{{ $it->description }}</span></div>
                    </div>
                </td>
                <td>{{ $it->category }}</td>
                <td><strong>{{ price($it->price) }}</strong></td>
                <td class="muted">{{ (int) $it->sold }}</td>
                <td>
                    <form method="post" action="{{ route('admin.menu.handle') }}">
                        @csrf
                        <input type="hidden" name="action" value="toggle"><input type="hidden" name="item_id" value="{{ (int) $it->id }}">
                        <button type="submit" class="switch {{ $it->is_available ? 'on' : '' }}" title="Toggle availability" aria-label="Toggle availability for {{ $it->name }}"><span></span></button>
                    </form>
                </td>
                <td>
                    <form method="post" action="{{ route('admin.menu.handle') }}">
                        @csrf
                        <input type="hidden" name="action" value="signature"><input type="hidden" name="item_id" value="{{ (int) $it->id }}">
                        <button type="submit" class="switch {{ $it->is_signature ? 'on' : '' }}" title="Toggle Chef's Special" aria-label="Toggle Chef's Special for {{ $it->name }}"><span></span></button>
                    </form>
                </td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('admin.menu', ['edit' => $it->id]) }}" class="act" title="Edit">{!! icon('edit') !!}</a>
                        <form method="post" action="{{ route('admin.menu.handle') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="item_id" value="{{ (int) $it->id }}">
                            <button type="submit" class="act danger" title="Delete" data-confirm="Delete {{ $it->name }}?">{!! icon('trash') !!}</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No dishes found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
