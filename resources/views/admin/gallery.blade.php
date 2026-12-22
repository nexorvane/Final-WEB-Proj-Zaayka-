@extends('layouts.admin', ['pageTitle' => 'Gallery | Zaayka Admin'])

@section('content')
<h1>Gallery</h1>
<p class="page-sub">Photos shown on the public Gallery page.</p>

<div class="admin-grid-2">
    <div class="panel">
        <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px">
            @if ($photos->isEmpty())<p class="muted">No photos yet.</p>@endif
            @foreach ($photos as $p)
                <div class="food-card" style="border-radius:12px">
                    <div class="food-img" style="aspect-ratio:1"><img src="{{ img_url($p->image) }}" alt=""></div>
                    <div style="padding:12px;display:flex;justify-content:space-between;gap:8px;align-items:center">
                        <div style="min-width:0"><strong class="text-sm" style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->title }}</strong><span class="muted text-sm">{{ $categories[$p->category] ?? $p->category }}</span></div>
                        <form method="post" action="{{ route('admin.gallery.handle') }}">@csrf<input type="hidden" name="id" value="{{ (int) $p->id }}"><button name="action" value="delete" class="act danger" data-confirm="Remove this photo?">{!! icon('trash') !!}</button></form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <form method="post" action="{{ route('admin.gallery.handle') }}" enctype="multipart/form-data" class="panel">
        @csrf
        <input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add a Photo</h2>
        <img id="galPreview" class="img-preview" style="display:none" alt="">
        <label for="photo" style="margin-top:10px">Upload photo</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-preview="galPreview">
        <label for="photo_link" style="margin-top:12px">…or paste a picture link</label><input id="photo_link" type="url" name="photo_link" placeholder="https://...">
        <label for="title" style="margin-top:14px">Caption</label><input id="title" name="title" maxlength="120" required>
        <label for="category" style="margin-top:14px">Category</label>
        <select id="category" name="category">@foreach ($categories as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('plus') !!} Add Photo</button></div>
    </form>
</div>
@endsection
