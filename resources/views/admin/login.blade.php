<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Admin Login | Zaayka</title>
    <link rel="icon" href="{{ asset('assets/images/site/favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=3">
</head>
<body class="admin-body">
<div class="admin-login">
    <div class="admin-login-art">
        <img src="{{ asset('assets/images/site/hero.jpg') }}" alt="">
        <div class="quote">
            <span class="script">Zaayka Admin</span>
            <h2>Manage orders, menu and bookings in one place.</h2>
        </div>
    </div>
    <div class="admin-login-form">
        <div class="form-card">
            <div style="text-align:center;margin-bottom:26px">
                <span class="logo-mark" style="margin:0 auto 14px;width:58px;height:58px;font-size:1.8rem"><span>Z</span></span>
                <h2 style="font-size:1.7rem">Welcome back</h2>
                <p class="muted">Sign in to the Zaayka dashboard</p>
            </div>
            @if ($errors->any())
                <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('admin.login.post') }}" novalidate>
                @csrf
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                <label for="password" style="margin-top:16px">Password</label>
                <div class="pw-wrap">
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                    <button type="button" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Show password">{!! icon('eye') !!}</button>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Sign In</button></div>
            </form>
            <p class="form-links"><a href="{{ route('home') }}">&larr; Back to website</a></p>
        </div>
    </div>
</div>
</body>
</html>
