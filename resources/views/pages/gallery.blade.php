@extends('layouts.app', ['pageTitle' => 'Gallery | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-gallery.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Gallery</span>
        <h1 class="anim-up d2">Moments at Zaayka</h1>
        <p class="anim-up d3">A taste of our food, our kitchen and the celebrations we've been part of.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="filter-bar center" data-filter-group=".gallery-item">
            <button class="filter-btn active" data-filter="all">All</button>
            @foreach ($categories as $key => $label)
                @continue(!in_array($key, $used, true))
                <button class="filter-btn" data-filter="{{ $key }}">{{ $label }}</button>
            @endforeach
        </div>
        @if ($photos->isEmpty())<p class="empty">Photos coming soon.</p>@endif
        <div class="gallery-grid">
            @foreach ($photos as $p)
                <a href="{{ img_url($p->image) }}" class="gallery-item reveal" data-category="{{ $p->category }}" data-title="{{ $p->title }}">
                    <img src="{{ img_url($p->image) }}" alt="{{ $p->title }}" loading="lazy" decoding="async">
                    <div class="g-cap"><span>{{ $categories[$p->category] ?? $p->category }}</span><strong>{{ $p->title }}</strong></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
