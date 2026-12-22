@extends('layouts.admin', ['pageTitle' => 'Reviews | Zaayka Admin'])

@section('content')
<h1>Customer Reviews</h1>
<p class="page-sub">New reviews from the website wait here until you approve them. Average rating: <strong class="text-gold">{{ $avg ?: '—' }} ★</strong></p>

<div class="admin-grid-2">
    <div class="table-wrap panel" style="padding:0">
        <table>
            <thead><tr><th>Customer</th><th>Rating</th><th>Review</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($reviews as $r)
                <tr>
                    <td><strong>{{ $r->customer_name }}</strong><br><span class="muted text-sm">{{ time_ago($r->created_at) }}</span></td>
                    <td class="text-gold" style="white-space:nowrap">{{ str_repeat('★', (int) $r->rating) }}<span style="opacity:.3">{{ str_repeat('★', 5 - (int) $r->rating) }}</span></td>
                    <td class="text-sm">{{ $r->review_text }}</td>
                    <td>{!! $r->is_approved ? status_badge('Approved') : status_badge('Pending') !!}</td>
                    <td>
                        <form method="post" action="{{ route('admin.reviews.handle') }}" class="row-actions">
                            @csrf
                            <input type="hidden" name="id" value="{{ (int) $r->id }}">
                            @if ($r->is_approved)
                                <button name="action" value="hide" class="act" title="Hide">{!! icon('eye-off') !!}</button>
                            @else
                                <button name="action" value="approve" class="act ok" title="Approve">{!! icon('check') !!}</button>
                            @endif
                            <button name="action" value="delete" class="act danger" title="Delete" data-confirm="Delete this review?">{!! icon('trash') !!}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No reviews yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <form method="post" action="{{ route('admin.reviews.handle') }}" class="panel">
        @csrf
        <input type="hidden" name="action" value="add">
        <h2 style="margin-bottom:16px">Add a Review</h2>
        <label for="customer_name">Customer Name</label><input id="customer_name" name="customer_name" required>
        <label for="rating" style="margin-top:14px">Rating</label>
        <select id="rating" name="rating">@for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} Stars</option>@endfor</select>
        <label for="review_text" style="margin-top:14px">Review</label><textarea id="review_text" name="review_text" required style="min-height:110px"></textarea>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('plus') !!} Add Review</button></div>
    </form>
</div>
@endsection
