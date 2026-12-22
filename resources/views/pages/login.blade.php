@extends('layouts.app', ['pageTitle' => 'Login | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-contact.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Welcome Back</span>
        <h1 class="anim-up d2">Login to Your Account</h1>
    </div>
</section>

<section>
    <div class="container">
        <form method="post" action="{{ route('login.post') }}" class="form-card narrow reveal" novalidate>
            @csrf
            @if ($errors->any())
                <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            <div class="form-grid">
                <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
                <div class="full"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Login</button></div>
            <p class="form-links">New to Zaayka? <a href="{{ route('register') }}">Create an account</a></p>
        </form>
    </div>
</section>
@endsection
