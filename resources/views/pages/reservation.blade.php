@extends('layouts.app', ['pageTitle' => 'Reserve a Table | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/gallery/interior.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Book a Table</span>
        <h1 class="anim-up d2">Reserve Your Table</h1>
        <p class="anim-up d3">Family dinners, date nights and team lunches — we'll keep a table ready.</p>
    </div>
</section>

<section>
    <div class="container grid-2" style="align-items:start">
        <div class="reveal-left">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Dine With Us</span>
                <h2>An Evening to Remember</h2>
            </div>
            <p class="lead">Reserve online in under a minute. We'll confirm your booking by phone. For groups larger than 50, please use our <a href="{{ route('catering') }}" class="text-gold">catering</a> form.</p>
            <ul class="info-list">
                <li><span class="icon-circle">{!! icon('clock') !!}</span><div><strong>Opening Hours</strong><span>{{ setting('opening_hours') }}</span></div></li>
                <li><span class="icon-circle">{!! icon('phone') !!}</span><div><strong>Prefer to call?</strong><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></div></li>
                <li><span class="icon-circle">{!! icon('users') !!}</span><div><strong>Family Hall</strong><span>Private family seating available on request</span></div></li>
            </ul>
        </div>
        <div class="reveal-right">
            @if ($errors->any())
                <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('reservation.store') }}" class="form-card" style="margin:0" novalidate>
                @csrf
                <h3>Reservation Details</h3>
                <div class="form-grid">
                    <div><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                    <div><label for="guests">Guests</label><input id="guests" type="number" min="1" max="50" name="guests" value="{{ old('guests', 2) }}" required></div>
                    <div><label for="reservation_date">Date</label><input id="reservation_date" type="date" name="reservation_date" min="{{ date('Y-m-d') }}" value="{{ old('reservation_date') }}" required></div>
                    <div class="full"><label for="reservation_time">Time</label><input id="reservation_time" type="time" name="reservation_time" min="12:00" max="23:00" value="{{ old('reservation_time') }}" required></div>
                    <div class="full"><label for="special_requests">Special Requests</label><textarea id="special_requests" name="special_requests" placeholder="Birthday celebration, family hall, high chair...">{{ old('special_requests') }}</textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold">{!! icon('calendar') !!} Request Reservation</button></div>
            </form>
        </div>
    </div>
</section>
@endsection
