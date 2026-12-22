@extends('layouts.app', ['pageTitle' => 'Catering | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/gallery/catering.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Catering Services</span>
        <h1 class="anim-up d2">Celebrate With Zaayka</h1>
        <p class="anim-up d3">Weddings, corporate events, birthdays and family gatherings — from 10 to 5,000 guests.</p>
        <div class="breadcrumb anim-up d4"><a href="{{ route('home') }}">Home</a> / <span>Catering</span></div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What We Offer</span>
            <h2>Catering for Every Occasion</h2>
        </div>
        <div class="grid-4">
            <div class="service-card reveal"><img src="{{ asset('assets/images/gallery/catering.jpg') }}" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle">{!! icon('heart') !!}</span><h3>Weddings</h3><p>Full buffet setup with live BBQ counters and dedicated service staff.</p></div></div>
            <div class="service-card reveal"><img src="{{ asset('assets/images/food/chicken-biryani.jpg') }}" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle">{!! icon('briefcase') !!}</span><h3>Corporate</h3><p>Lunch boxes and buffets for offices, seminars and product launches.</p></div></div>
            <div class="service-card reveal"><img src="{{ asset('assets/images/food/bbq-platter.jpg') }}" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle">{!! icon('party') !!}</span><h3>Birthdays</h3><p>Platters, desserts and custom menus for every age.</p></div></div>
            <div class="service-card reveal"><img src="{{ asset('assets/images/food/chicken-karahi.jpg') }}" alt="" loading="lazy"><div class="sc-body"><span class="icon-circle">{!! icon('users') !!}</span><h3>Family Gatherings</h3><p>Home-style meals for big family occasions, delivered and served hot.</p></div></div>
        </div>
    </div>
</section>

<section class="section-dark">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">How It Works</span><h2>Planning Made Easy</h2></div>
        <div class="steps">
            <div class="step reveal"><h3>Send an Enquiry</h3><p>Tell us the date, guest count and type of event.</p></div>
            <div class="step reveal"><h3>Plan the Menu</h3><p>Our team calls you to design a menu and quote.</p></div>
            <div class="step reveal"><h3>We Set Up</h3><p>Staff, crockery and live stations arrive on time.</p></div>
            <div class="step reveal"><h3>Enjoy the Day</h3><p>You enjoy your guests. We handle the food.</p></div>
        </div>
    </div>
</section>

<section id="enquiry">
    <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Get a Quote</span><h2>Send a Catering Enquiry</h2></div>
        @if ($errors->any())
            <div class="alert alert-error" style="max-width:760px;margin:0 auto 24px"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif
        <form method="post" action="{{ route('catering.store') }}" class="form-card reveal" style="max-width:760px" novalidate>
            @csrf
            <div class="form-grid">
                <div><label for="name">Your Name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                <div>
                    <label for="event_type">Event Type</label>
                    <select id="event_type" name="event_type" required>
                        <option value="">Select event type</option>
                        @foreach ($eventTypes as $et)
                            <option value="{{ $et }}" {{ old('event_type') === $et ? 'selected' : '' }}>{{ $et }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label for="event_date">Event Date</label><input id="event_date" type="date" name="event_date" min="{{ date('Y-m-d') }}" value="{{ old('event_date') }}" required></div>
                <div><label for="guests">Estimated Guests</label><input id="guests" type="number" min="10" max="5000" name="guests" value="{{ old('guests') }}" required></div>
                <div class="full"><label for="event_location">Event Venue / Location</label><input id="event_location" name="event_location" value="{{ old('event_location') }}" required></div>
                <div class="full"><label for="requirements">Menu &amp; Requirements</label><textarea id="requirements" name="requirements" placeholder="Dishes you'd like, live stations, serving style...">{{ old('requirements') }}</textarea></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn btn-gold">Send Enquiry {!! icon('arrow') !!}</button></div>
        </form>
    </div>
</section>
@endsection
