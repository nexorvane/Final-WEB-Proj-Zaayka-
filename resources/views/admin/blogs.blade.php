@extends('layouts.admin', ['pageTitle' => 'Blog Posts | Zaayka Admin'])

@section('content')
<div class="panel-head">
    <div><h1>Blog Posts</h1><p class="page-sub" style="margin:0">Share recipes, news and stories from the Zaayka kitchen.</p></div>
    @if (!$showForm)<a href="{{ route('admin.blogs', ['new' => 1]) }}" class="btn btn-gold">{!! icon('plus') !!} Write Post</a>@endif
</div>

@if ($showForm)
<form method="post" action="{{ route('admin.blogs.handle') }}" enctype="multipart/form-data" class="panel admin-section">
    @csrf
    <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="{{ (int) ($edit->id ?? 0) }}">
    <div class="panel-head"><h2>{{ $edit ? 'Edit Post' : 'New Post' }}</h2><a href="{{ route('admin.blogs') }}" class="act">{!! icon('x') !!}</a></div>
    <div class="form-grid">
        <div class="full"><label for="title">Title</label><input id="title" name="title" required value="{{ $edit->title ?? '' }}"></div>
        <div class="full"><label for="excerpt">Short Summary</label><input id="excerpt" name="excerpt" required maxlength="300" value="{{ $edit->excerpt ?? '' }}"></div>
        <div class="full"><label for="content">Content</label><textarea id="content" name="content" required style="min-height:200px">{{ $edit->content ?? '' }}</textarea></div>
        <div><label for="published_at">Publish Date</label><input id="published_at" type="datetime-local" name="published_at" value="{{ $edit?->published_at ? $edit->published_at->format('Y-m-d\TH:i') : date('Y-m-d\TH:i') }}"></div>
        <div><label for="photo">Cover Image</label><input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"><label for="photo_link" style="margin-top:8px">…or link</label><input id="photo_link" type="url" name="photo_link" placeholder="https://..."></div>
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('check') !!} {{ $edit ? 'Save Post' : 'Publish Post' }}</button></div>
</form>
@endif

<div class="table-wrap panel" style="padding:0">
    <table>
        <thead><tr><th>Post</th><th>Published</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($posts as $p)
            <tr>
                <td style="display:flex;align-items:center;gap:12px"><img class="thumb" src="{{ img_url($p->image) }}" alt=""><div><strong>{{ $p->title }}</strong><br><span class="muted text-sm clip">{{ $p->excerpt }}</span></div></td>
                <td class="muted text-sm">{{ $p->published_at?->format('d M Y') }}</td>
                <td><div class="row-actions">
                    <a href="{{ route('blog', $p->slug) }}" target="_blank" class="act" title="View">{!! icon('external') !!}</a>
                    <a href="{{ route('admin.blogs', ['edit' => $p->id]) }}" class="act" title="Edit">{!! icon('edit') !!}</a>
                    <form method="post" action="{{ route('admin.blogs.handle') }}" style="display:inline">@csrf<input type="hidden" name="id" value="{{ (int) $p->id }}"><button name="action" value="delete" class="act danger" data-confirm="Delete this post?">{!! icon('trash') !!}</button></form>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="3" class="empty">No posts yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
