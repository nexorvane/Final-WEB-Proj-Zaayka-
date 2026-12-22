@extends('layouts.app', [
    'pageTitle' => 'Menu | Zaayka Desi Kitchen',
    'pageDesc'  => 'Full menu of Zaayka Desi Kitchen: BBQ, karahi, handi, biryani, appetizers, drinks and desserts. Prices in PKR.',
])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-menu.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Our Menu</span>
        <h1 class="anim-up d2">Taste the Tradition</h1>
        <p class="anim-up d3">Freshly cooked after you order &middot; All prices in PKR</p>
        <div class="breadcrumb anim-up d4"><a href="{{ route('home') }}">Home</a> / <span>Menu</span></div>
    </div>
</section>

<div class="menu-toolbar">
    <div class="container">
        <div class="filter-bar" data-filter-group=".menu-section">
            <button class="filter-btn active" data-filter="all">All</button>
            @foreach ($categories as $cat)
                @continue(empty($grouped[$cat->id]))
                <button class="filter-btn" data-filter="{{ $cat->slug }}">{{ $cat->name }}</button>
            @endforeach
        </div>
        <div class="search-box">
            {!! icon('search') !!}
            <input type="search" id="menuSearch" placeholder="Search dishes..." aria-label="Search dishes">
        </div>
    </div>
</div>

<section style="padding-top:20px">
    <div class="container">
        @foreach ($categories as $cat)
            @continue(empty($grouped[$cat->id]))
            <div class="menu-section" id="{{ $cat->slug }}" data-category="{{ $cat->slug }}">
                <div class="menu-category-title reveal">
                    <h2>{{ $cat->name }}</h2>
                    <span class="count">{{ $grouped[$cat->id]->count() }} dishes</span>
                </div>
                <div class="grid">
                    @foreach ($grouped[$cat->id] as $item)
                        @include('partials.food-card', ['item' => $item, 'redirectRoute' => 'menu'])
                    @endforeach
                </div>
            </div>
        @endforeach
        <p class="no-results" id="noResults">No dishes match your search. Try “karahi” or “kabab”.</p>
    </div>
</section>
@endsection
