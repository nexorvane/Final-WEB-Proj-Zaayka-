@extends('layouts.app', ['pageTitle' => 'Photo Credits | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="padding:100px 0 60px">
    <div class="container">
        <span class="eyebrow anim-up d1">Thank You</span>
        <h1 class="anim-up d2">Photo Credits</h1>
        <p class="anim-up d3">Sample food photos come from Wikimedia Commons under free licences. Replace them with your own photos any time from the admin panel.</p>
    </div>
</section>
<section>
    <div class="container" style="max-width:900px">
        <ul class="credits-list">
            @foreach ($credits as $file => $c)
                <li>
                    <img src="{{ asset($file) }}" alt="" loading="lazy">
                    <div>
                        <strong style="color:var(--cream)">{{ $c['title'] }}</strong><br>
                        by {{ $c['artist'] ?: 'Unknown' }} &middot; <a href="{{ $c['licurl'] ?: $c['page'] }}" target="_blank" rel="noopener">{{ $c['lic'] }}</a> &middot;
                        <a href="{{ $c['page'] }}" target="_blank" rel="noopener">source</a>{{ !empty($c['note']) ? ' · ' . $c['note'] : '' }}
                    </div>
                </li>
            @endforeach
        </ul>
        @if (!$credits)<p class="empty">All photos on this website belong to Zaayka Desi Kitchen.</p>@endif
    </div>
</section>
@endsection
