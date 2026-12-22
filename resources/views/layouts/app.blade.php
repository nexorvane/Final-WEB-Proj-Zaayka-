@php
    $pageTitle = $pageTitle ?? 'Zaayka Desi Kitchen';
    $pageDesc  = $pageDesc ?? 'Zaayka Desi Kitchen – authentic Pakistani karahi, charcoal BBQ and dum biryani. Order online, reserve a table or book catering.';
    $bodyClass = $bodyClass ?? '';
    $navLinks = [
        'home'      => 'Home',
        'menu'      => 'Menu',
        'about'     => 'About',
        'catering'  => 'Catering',
        'gallery'   => 'Gallery',
        'locations' => 'Locations',
        'blogs'     => 'Blog',
        'contact'   => 'Contact',
    ];
    $announcement = setting('announcement');
    $flashType = session()->has('success') ? 'success' : (session()->has('error') ? 'error' : null);
    $flashMessage = $flashType ? session($flashType) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="theme-color" content="#140e0a">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:image" content="{{ asset('assets/images/site/hero.jpg') }}">
    <link rel="icon" href="{{ asset('assets/images/site/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=3">
    <noscript><style>.reveal,.reveal-left,.reveal-right,.reveal-zoom,.anim-up,.anim-zoom{opacity:1!important;transform:none!important}.preloader{display:none!important}</style></noscript>
</head>
<body class="{{ $bodyClass }}">

<div class="preloader" id="preloader" aria-hidden="true">
    <div class="preloader-inner">
        <span class="preloader-logo">ZAAYKA</span>
        <span class="preloader-bar"><span></span></span>
    </div>
</div>

@if ($announcement)
<div class="topbar">
    <div class="container topbar-inner">
        <span class="topbar-msg">{!! icon('flame') !!} {{ $announcement }}</span>
        <span class="topbar-contact">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{!! icon('phone') !!} {{ setting('phone') }}</a>
            <span class="hide-sm">{!! icon('clock') !!} {{ setting('opening_hours') }}</span>
        </span>
    </div>
</div>
@endif

<header class="site-header" id="siteHeader">
    <div class="container nav-wrap">
        <a href="{{ route('home') }}" class="logo" aria-label="Zaayka home">
            <span class="logo-mark">Z</span>
            <span class="logo-text">
                <span class="logo-main">ZAAYKA</span>
                <span class="logo-sub">DESI KITCHEN</span>
            </span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="Main">
            @foreach ($navLinks as $routeName => $label)
                <a href="{{ route($routeName) }}" class="{{ request()->routeIs($routeName) || ($routeName === 'blogs' && request()->routeIs('blog')) ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
            <div class="mobile-only mobile-actions">
                @if (session()->has('user_id'))
                    <a href="{{ route('profile') }}">{!! icon('user') !!} My Account</a>
                    <a href="{{ route('logout') }}">{!! icon('logout') !!} Logout</a>
                @else
                    <a href="{{ route('login') }}">{!! icon('user') !!} Login / Register</a>
                @endif
                <a href="{{ route('reservation') }}" class="btn btn-outline">Reserve a Table</a>
            </div>
        </nav>

        <div class="nav-actions">
            <a href="{{ session()->has('user_id') ? route('profile') : route('login') }}" class="icon-btn hide-md" aria-label="{{ session()->has('user_id') ? 'My account' : 'Login' }}" title="{{ session()->has('user_id') ? 'My account' : 'Login' }}">{!! icon('user') !!}</a>
            <a href="{{ route('cart') }}" class="icon-btn cart-btn" aria-label="Cart">
                {!! icon('cart') !!}
                <span class="cart-count {{ cart_count() ? '' : 'is-empty' }}" id="cartCount">{{ cart_count() }}</span>
            </a>
            <a href="{{ route('menu') }}" class="btn btn-gold btn-order hide-sm">Order Now</a>
            <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<div class="toast-wrap" id="toastWrap" aria-live="polite">
    @if ($flashMessage)
        <div class="toast toast-{{ $flashType }} show">
            {!! icon($flashType === 'success' ? 'check' : 'x') !!}
            <span>{{ $flashMessage }}</span>
        </div>
    @endif
</div>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="footer-cta">
        <div class="container footer-cta-inner reveal">
            <div>
                <span class="script">Hungry already?</span>
                <h3>Fresh off the grill, delivered hot to your door.</h3>
            </div>
            <div class="footer-cta-btns">
                <a href="{{ route('menu') }}" class="btn btn-gold">Order Online</a>
                <a href="{{ route('reservation') }}" class="btn btn-outline-light">Book a Table</a>
            </div>
        </div>
    </div>

    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-mark">Z</span>
                <span class="logo-text">
                    <span class="logo-main">ZAAYKA</span>
                    <span class="logo-sub">DESI KITCHEN</span>
                </span>
            </a>
            <p>Authentic Pakistani flavours, slow-cooked karahis and charcoal BBQ, made with love since day one.</p>
            <div class="socials">
                <a href="{{ setting('facebook', '#') }}" target="_blank" rel="noopener" aria-label="Facebook">{!! icon('facebook') !!}</a>
                <a href="{{ setting('instagram', '#') }}" target="_blank" rel="noopener" aria-label="Instagram">{!! icon('instagram') !!}</a>
                <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">{!! icon('whatsapp') !!}</a>
            </div>
        </div>
        <div>
            <h4>Explore</h4>
            <a href="{{ route('menu') }}">Our Menu</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('catering') }}">Catering</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('blogs') }}">Blog</a>
        </div>
        <div>
            <h4>Customers</h4>
            <a href="{{ route('track-order') }}">Track Your Order</a>
            <a href="{{ route('reservation') }}">Reserve a Table</a>
            <a href="{{ session()->has('user_id') ? route('profile') : route('login') }}">My Account</a>
            <a href="{{ route('locations') }}">Our Branches</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        <div>
            <h4>Get in Touch</h4>
            <p>{!! icon('pin') !!} {{ setting('address') }}</p>
            <p>{!! icon('phone') !!} <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></p>
            <p>{!! icon('mail') !!} <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
            <p>{!! icon('clock') !!} {{ setting('opening_hours') }}</p>
        </div>
    </div>
    <div class="copyright">
        <div class="container copyright-inner">
            <span>&copy; {{ date('Y') }} Zaayka Desi Kitchen. All rights reserved.</span>
            <span><a href="{{ route('credits') }}">Photo credits</a></span>
        </div>
    </div>
</footer>

<a href="https://wa.me/{{ setting('whatsapp') }}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">{!! icon('whatsapp') !!}</a>
<button class="back-top" id="backTop" aria-label="Back to top">{!! icon('arrow-up') !!}</button>

<script>window.ZAAYKA = { cartUrl: @json(route('cart')) };</script>
<script src="{{ asset('assets/js/script.js') }}?v=3"></script>
@stack('scripts')
</body>
</html>
