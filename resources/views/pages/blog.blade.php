@extends('layouts.app', [
    'pageTitle' => $post ? $post->title . ' | Zaayka Blog' : 'Post Not Found | Zaayka Desi Kitchen',
    'pageDesc'  => $post?->excerpt,
])

@section('content')
<section class="page-hero" style="background-image:url('{{ $post ? img_url($post->image) : asset('assets/images/site/page-blog.jpg') }}')">
    <div class="container">
        @if ($post)
            <span class="eyebrow anim-up d1">{{ $post->published_at?->format('d F Y') }}</span>
            <h1 class="anim-up d2" style="max-width:860px;margin:0 auto">{{ $post->title }}</h1>
            <div class="breadcrumb anim-up d3"><a href="{{ route('blogs') }}">Blog</a> / <span>Article</span></div>
        @else
            <h1>Post Not Found</h1>
        @endif
    </div>
</section>

<section>
    <div class="container">
        <article class="article reveal">
            @if ($post)
                @foreach (preg_split('/\R{2,}|\\\\n\\\\n/', $post->content) as $para)
                    <p>{!! nl2br(e(trim(str_replace('\n', "\n", $para)))) !!}</p>
                @endforeach
            @else
                <p class="empty">Sorry, this post does not exist.</p>
            @endif
            <p style="margin-top:30px"><a class="card-link" href="{{ route('blogs') }}">&larr; Back to all posts</a></p>
        </article>
    </div>
</section>

@if ($more->isNotEmpty())
<section class="section-dark">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Keep Reading</span><h2>More Stories</h2></div>
        <div class="grid-3">
            @foreach ($more as $b)
                <article class="blog-card reveal">
                    <a href="{{ route('blog', $b->slug) }}" class="blog-img">
                        <img src="{{ img_url($b->image) }}" alt="{{ $b->title }}" loading="lazy">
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
