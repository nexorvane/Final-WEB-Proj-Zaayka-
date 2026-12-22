@extends('layouts.app', ['pageTitle' => 'Create Account | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-contact.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Join Us</span>
        <h1 class="anim-up d2">Create Your Account</h1>
        <p class="anim-up d3">Faster checkout, saved address and full order history.</p>
    </div>
</section>

<section>
    <div class="container">
        <form method="post" action="{{ route('register.post') }}" class="form-card reveal" style="max-width:560px" novalidate>
            @csrf
            @if ($errors->any())
                <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            <div class="form-grid">
                <div class="full"><label for="name">Full Name</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" placeholder="03XX-XXXXXXX" autocomplete="tel" required></div>
                <div><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
                <div><label for="confirm">Confirm Password</label><input id="confirm" type="password" name="confirm" autocomplete="new-password" required></div>
            </div>
            <p class="field-hint">At least 8 characters.</p>
            <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Create Account</button></div>
            <p class="form-links">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </form>
    </div>
</section>
@endsection
