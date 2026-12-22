@extends('layouts.admin', ['pageTitle' => 'Messages | Zaayka Admin'])

@section('content')
<div class="panel-head">
    <div><h1>Messages</h1><p class="page-sub" style="margin:0">Messages sent from the Contact page.</p></div>
    <form method="post" action="{{ route('admin.messages.handle') }}">@csrf<button name="action" value="read_all" class="btn btn-small btn-outline">{!! icon('check') !!} Mark all read</button></form>
</div>

@if ($messages->isEmpty())<div class="panel empty">No messages yet.</div>@endif
@foreach ($messages as $m)
    <div class="panel" style="{{ $m->is_read ? 'opacity:.75' : 'border-color:var(--line-strong)' }}">
        <div class="panel-head" style="margin-bottom:10px">
            <div>
                @if (!$m->is_read)<span class="status status-amber">New</span>@endif
                <h2 style="display:inline;margin-left:6px;font-size:1.15rem">{{ $m->subject }}</h2>
                <p class="muted text-sm" style="margin-top:4px">{{ $m->name }} &middot; <a href="mailto:{{ $m->email }}" class="text-gold">{{ $m->email }}</a> &middot; <a href="tel:{{ $m->phone }}">{{ $m->phone }}</a> &middot; {{ time_ago($m->created_at) }}</p>
            </div>
            <form method="post" action="{{ route('admin.messages.handle') }}" class="row-actions">
                @csrf
                <input type="hidden" name="id" value="{{ (int) $m->id }}">
                <a class="act" title="Reply by email" href="mailto:{{ $m->email }}?subject={{ rawurlencode('Re: ' . $m->subject) }}">{!! icon('mail') !!}</a>
                <button name="action" value="{{ $m->is_read ? 'unread' : 'read' }}" class="act ok" title="Mark as {{ $m->is_read ? 'unread' : 'read' }}">{!! icon($m->is_read ? 'eye-off' : 'check') !!}</button>
                <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this message?">{!! icon('trash') !!}</button>
            </form>
        </div>
        <p style="white-space:pre-line;color:var(--text)">{{ $m->message }}</p>
    </div>
@endforeach
@endsection
