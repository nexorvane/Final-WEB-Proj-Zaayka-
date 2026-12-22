@extends('layouts.app', ['pageTitle' => 'Locations | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/gallery/interior.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Find Us</span>
        <h1 class="anim-up d2">Our Branches</h1>
        <p class="anim-up d3">Dine in, take away or order for delivery from a branch near you.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid-3">
            @foreach ($branches as $b)
                <article class="branch-card reveal">
                    <iframe class="branch-map" loading="lazy" title="Map of {{ $b->name }}"
                        src="https://maps.google.com/maps?q={{ urlencode($b->address) }}&output=embed"></iframe>
                    <div class="branch-body">
                        <span class="eyebrow" style="margin-bottom:6px">{{ $b->city }}</span>
                        <h3>{{ $b->name }}</h3>
                        <p>{!! icon('pin') !!} {{ $b->address }}</p>
                        <p>{!! icon('phone') !!} <a href="tel:{{ preg_replace('/[^0-9+]/', '', $b->phone) }}">{{ $b->phone }}</a></p>
                        <p>{!! icon('clock') !!} {{ $b->opening_hours }}</p>
                        <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap">
                            @if ($b->map_url)<a class="btn btn-small btn-outline" href="{{ $b->map_url }}" target="_blank" rel="noopener">{!! icon('navigation') !!} Directions</a>@endif
                            <a class="btn btn-small" href="tel:{{ preg_replace('/[^0-9+]/', '', $b->phone) }}">{!! icon('phone') !!} Call</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($branches->isEmpty())<p class="empty">Branch details coming soon.</p>@endif
    </div>
</section>
@endsection
