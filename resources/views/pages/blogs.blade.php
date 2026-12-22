@extends('layouts.app', ['pageTitle' => 'Blog | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-blog.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Our Blog</span>
        <h1 class="anim-up d2">Kitchen Stories</h1>
        <p class="anim-up d3">Recipes, traditions and stories from the Zaayka kitchen.</p>
    </div>
</section>

<section>
    <div class="container">
        @if ($blogs->isEmpty())<p class="empty">No posts yet. Check back soon!</p>@endif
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
@endsection
