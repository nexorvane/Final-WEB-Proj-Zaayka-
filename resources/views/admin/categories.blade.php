@extends('layouts.admin', ['pageTitle' => 'Categories | Zaayka Admin'])

@section('content')
<h1>Menu Categories</h1>
<p class="page-sub">Categories appear as filter buttons on the menu page, in the order below.</p>

<div class="admin-grid-2">
    <div class="table-wrap panel" style="padding:0">
        <table>
            <thead><tr><th>Order</th><th>Name</th><th>Dishes</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($cats as $c)
                <tr>
                    <form method="post" action="{{ route('admin.categories.handle') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ (int) $c->id }}">
                        <td style="width:90px"><input type="number" name="sort_order" value="{{ (int) $c->sort_order }}" style="padding:8px"></td>
                        <td><input name="name" value="{{ $c->name }}" style="padding:8px" required></td>
                        <td><a href="{{ route('admin.menu', ['cat' => $c->id]) }}" class="text-gold">{{ (int) $c->dishes }}</a></td>
                        <td><div class="row-actions">
                            <button name="action" value="update" class="act ok" title="Save">{!! icon('check') !!}</button>
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this category?">{!! icon('trash') !!}</button>
                        </div></td>
                    </form>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <form method="post" action="{{ route('admin.categories.handle') }}" class="panel">
        @csrf
        <input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add New Category</h2>
        <label for="name">Category Name</label><input id="name" name="name" required placeholder="e.g. Tandoor">
        <label for="sort_order" style="margin-top:14px">Display Order</label><input id="sort_order" type="number" name="sort_order" value="{{ $cats->count() + 1 }}">
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('plus') !!} Add Category</button></div>
    </form>
</div>
@endsection
