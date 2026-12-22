@extends('layouts.app', ['pageTitle' => 'Zaayka Desi Kitchen | Authentic Karahi, Charcoal BBQ & Biryani in Lahore'])

@section('content')
<!-- ========== HERO ========== -->
<section class="hero">
    <div class="hero-bg"><img src="{{ asset('assets/images/site/hero.jpg') }}" alt="" fetchpriority="high"></div>
    <div class="container">
        <div class="hero-content">
            <span class="script anim-up d1">Welcome to Zaayka</span>
            <h1 class="anim-up d2">Authentic Desi Taste, <em>Made With Love</em></h1>
            <p class="hero-lead anim-up d3">Slow-cooked karahis, smoky charcoal kababs and fragrant dum biryani, prepared the way our grandmothers taught us.</p>
            <div class="hero-buttons anim-up d4">
                <a href="{{ route('menu') }}" class="btn btn-gold">{!! icon('utensils') !!} Order Online</a>
                <a href="{{ route('reservation') }}" class="btn btn-outline-light">{!! icon('calendar') !!} Book a Table</a>
            </div>
            <div class="hero-badges anim-up d5">
                <div class="hero-badge"><span class="icon-circle">{!! icon('flame') !!}</span><div><strong>Charcoal Grill</strong><span>Real coal, real smoke</span></div></div>
                <div class="hero-badge"><span class="icon-circle">{!! icon('truck') !!}</span><div><strong>Fast Delivery</strong><span>Hot at your door</span></div></div>
                <div class="hero-badge"><span class="icon-circle">{!! icon('leaf') !!}</span><div><strong>Fresh Daily</strong><span>No frozen shortcuts</span></div></div>
            </div>
        </div>
    </div>
    <div class="hero-plate anim-zoom"><img src="{{ asset('assets/images/site/plate.jpg') }}" alt="Signature karahi"></div>
    <a href="#story" class="hero-scroll" aria-label="Scroll down"></a>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        @for ($i = 0; $i < 2; $i++)
            <span>Chicken Karahi</span><span>Seekh Kabab</span><span>Mutton Handi</span><span>Dum Biryani</span><span>Malai Boti</span><span>Charcoal Tikka</span><span>Gulab Jamun</span><span>Sweet Lassi</span>
        @endfor
    </div>
</div>

<!-- ========== STORY ========== -->
<section id="story" class="section-texture">
    <div class="container grid-2">
        <div class="img-stack reveal-left">
            <div class="img-main"><img src="{{ asset('assets/images/site/about-1.jpg') }}" alt="Chef grilling kababs" loading="lazy" decoding="async"></div>
            <div class="img-small"><img src="{{ asset('assets/images/site/about-2.jpg') }}" alt="Fresh karahi" loading="lazy" decoding="async"></div>
            <div class="exp-badge"><strong data-count="12">12</strong><span>Years of<br>Taste</span></div>
        </div>
        <div class="reveal-right">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Our Story</span>
                <h2>A Family Kitchen With <span class="text-gold">Old-School</span> Recipes</h2>
            </div>
            <p class="lead">Zaayka began with one family's recipes and one charcoal grill. Today we cook the same dishes with the same care, for every table we serve — no shortcuts, no frozen meat, no ready-made masala.</p>
            <ul class="check-list">
                <li>{!! icon('check') !!} Hand-ground spices</li>
                <li>{!! icon('check') !!} Fresh halal meat daily</li>
                <li>{!! icon('check') !!} Real charcoal BBQ</li>
                <li>{!! icon('check') !!} Cooked to order</li>
            </ul>
            <a href="{{ route('about') }}" class="btn btn-outline">Read Our Story {!! icon('arrow') !!}</a>
        </div>
    </div>
</section>

<!-- ========== CATEGORIES ========== -->
@if ($categories->isNotEmpty())
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Explore</span>
            <h2>Browse by Category</h2>
        </div>
        <div class="cat-grid">
            @foreach ($categories as $c)
                <a href="{{ route('menu') }}#{{ $c->slug }}" class="cat-card reveal">
                    <img src="{{ img_url($c->image) }}" alt="{{ $c->name }}" loading="lazy" decoding="async">
                    <span>{{ $c->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ========== SIGNATURE DISHES ========== -->
<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Chef's Recommendations</span>
            <h2>Our Signature Dishes</h2>
            <p>The dishes our guests order again and again — freshly prepared and delivered hot.</p>
        </div>
        <div class="grid">
            @foreach ($signature as $item)
                @include('partials.food-card', ['item' => $item, 'redirectRoute' => 'home'])
            @endforeach
        </div>
        <div class="section-foot reveal">
            <a href="{{ route('menu') }}" class="btn btn-gold">View Full Menu {!! icon('arrow') !!}</a>
        </div>
    </div>
</section>

<!-- ========== STATS ========== -->
<section class="section-dark">
    <div class="container">
        <div class="stats">
            <div class="stat reveal"><strong data-count="12" data-suffix="+">12+</strong><span>Years Cooking</span></div>
            <div class="stat reveal"><strong data-count="{{ $dishCount }}" data-suffix="+">{{ $dishCount }}+</strong><span>Fresh Dishes</span></div>
            <div class="stat reveal"><strong data-count="{{ max(1, $branchCount) }}">{{ max(1, $branchCount) }}</strong><span>Branches</span></div>
            <div class="stat reveal"><strong data-count="50000" data-suffix="+">50,000+</strong><span>Happy Guests</span></div>
        </div>
    </div>
</section>

<!-- ========== PARALLAX CATERING ========== -->
<section class="parallax" style="background-image:url('{{ asset('assets/images/site/parallax.jpg') }}')">
    <div class="container reveal">
        <span class="script">Weddings &amp; Events</span>
        <h2>Let Zaayka Cater Your Next Celebration</h2>
        <p>Live charcoal BBQ stations, traditional buffets and full service for 10 to 5,000 guests.</p>
        <a href="{{ route('catering') }}" class="btn btn-gold">Plan Your Event {!! icon('arrow') !!}</a>
    </div>
</section>

<!-- ========== REVIEWS ========== -->
<section id="reviews" class="section-texture">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Guest Love</span>
            <h2>What Our Customers Say</h2>
        </div>

        @if ($reviews->isNotEmpty())
        <div class="grid-3">
            @foreach ($reviews as $r)
                <article class="review-card reveal">
                    <div class="stars" aria-label="{{ (int) $r->rating }} out of 5 stars">{{ str_repeat('★', (int) $r->rating) }}</div>
                    <p>“{{ $r->review_text }}”</p>
                    <div class="review-author">
                        <span class="avatar sm">{{ mb_strtoupper(mb_substr($r->customer_name, 0, 1)) }}</span>
                        <strong>{{ $r->customer_name }}</strong>
                    </div>
                </article>
            @endforeach
        </div>
        @endif

        <div class="review-form-wrap reveal" style="margin-top:50px">
            <form method="post" action="{{ route('reviews.store') }}" class="form-card" novalidate>
                @csrf
                <h3>Leave a Review</h3>
                <p class="muted" style="margin-bottom:18px">Dined with us or ordered online? Share your experience.</p>
                @if ($errors->any())
                    <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
                @endif
                <div class="form-grid">
                    <div><label for="review_name">Your Name</label><input id="review_name" name="review_name" value="{{ old('review_name') }}" required></div>
                    <div>
                        <label for="rating">Rating</label>
                        <select id="rating" name="rating" required>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ (int) old('rating', 5) === $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="full"><label for="review_text">Your Review</label><textarea id="review_text" name="review_text" required placeholder="Tell us what you loved...">{{ old('review_text') }}</textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold">Submit Review</button></div>
            </form>
        </div>
    </div>
</section>

<!-- ========== BLOGS ========== -->
@if ($blogs->isNotEmpty())
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">From Our Kitchen</span>
            <h2>Latest Stories</h2>
        </div>
        <div class="grid-3">
            @foreach ($blogs as $b)
                <article class="blog-card reveal">
                    <a href="{{ route('blog', $b->slug) }}" class="blog-img">
                        <img src="{{ img_url($b->image) }}" alt="{{ $b->title }}" loading="lazy" decoding="async">
                        <span class="blog-date">{{ $b->published_at?->format('d M Y') }}</span>
                    </a>
                    <div class="blog-body">
                        <h3><a href="{{ route('blog', $b->slug) }}">{{ $b->title }}</a></h3>
                        <p>{{ $b->excerpt }}</p>
                        <a class="card-link" href="{{ route('blog', $b->slug) }}">Read More {!! icon('arrow') !!}</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
