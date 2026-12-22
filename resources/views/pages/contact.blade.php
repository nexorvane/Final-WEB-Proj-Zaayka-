@extends('layouts.app', ['pageTitle' => 'Contact Us | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-contact.jpg') }}')">
    <div class="container">
        <span class="eyebrow anim-up d1">Get in Touch</span>
        <h1 class="anim-up d2">Contact Us</h1>
        <p class="anim-up d3">Questions, feedback or bulk orders — we'd love to hear from you.</p>
    </div>
</section>

<section>
    <div class="container grid-2" style="align-items:start">
        <div class="reveal-left">
            <div class="section-head left" style="margin-bottom:0">
                <span class="eyebrow">Visit or Call</span>
                <h2>We're Here to Help</h2>
            </div>
            <ul class="info-list">
                <li><span class="icon-circle">{!! icon('pin') !!}</span><div><strong>Main Branch</strong><span>{{ setting('address') }}</span></div></li>
                <li><span class="icon-circle">{!! icon('phone') !!}</span><div><strong>Phone</strong><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></div></li>
                <li><span class="icon-circle">{!! icon('mail') !!}</span><div><strong>Email</strong><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></div></li>
                <li><span class="icon-circle">{!! icon('clock') !!}</span><div><strong>Opening Hours</strong><span>{{ setting('opening_hours') }}</span></div></li>
            </ul>
            <p style="margin-top:26px" class="muted">See all branches on our <a href="{{ route('locations') }}" class="text-gold">Locations</a> page.</p>
        </div>
        <div class="reveal-right">
            @if ($errors->any())
                <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('contact.store') }}" class="form-card" style="margin:0" novalidate>
                @csrf
                <h3>Send Us a Message</h3>
                <div class="form-grid">
                    <div><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
                    <div class="full"><label for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject') }}" required></div>
                    <div class="full"><label for="message">Message</label><textarea id="message" name="message" required>{{ old('message') }}</textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold">Send Message {!! icon('arrow') !!}</button></div>
            </form>
        </div>
    </div>
</section>
@endsection
