@php
    $pageTitle = $pageTitle ?? 'Admin | Zaayka';
    $badge = [
        'orders'       => \App\Models\Order::where('status', 'Pending')->count(),
        'reservations' => \App\Models\Reservation::where('status', 'Pending')->count(),
        'catering'     => \App\Models\CateringInquiry::where('status', 'New')->count(),
        'messages'     => \App\Models\ContactMessage::where('is_read', false)->count(),
        'reviews'      => \App\Models\Review::where('is_approved', false)->count(),
    ];
    $isSuperAdmin = session('admin_role') === 'super_admin';
    $adminNav = [
        'Overview' => [
            'admin.dashboard' => ['Dashboard', 'grid', 0],
        ],
        'Sales' => array_filter([
            'admin.orders'       => ['Orders', 'receipt', $badge['orders']],
            'admin.reservations' => ['Reservations', 'calendar', $badge['reservations']],
            'admin.catering'     => ['Catering', 'party', $badge['catering']],
            'admin.customers'    => $isSuperAdmin ? ['Customers', 'users', 0] : null,
        ]),
        'Content' => array_filter([
            'admin.menu'       => ['Menu Items', 'utensils', 0],
            'admin.categories' => ['Categories', 'file', 0],
            'admin.gallery'    => ['Gallery', 'image', 0],
            'admin.blogs'      => ['Blog Posts', 'file', 0],
            'admin.branches'   => $isSuperAdmin ? ['Branches', 'store', 0] : null,
            'admin.reviews'    => ['Reviews', 'star', $badge['reviews']],
            'admin.messages'   => ['Messages', 'inbox', $badge['messages']],
        ]),
        'System' => [
            'admin.settings' => ['Settings', 'settings', 0],
        ],
    ];
    $flashType = session()->has('success') ? 'success' : (session()->has('error') ? 'error' : null);
    $flashMessage = $flashType ? session($flashType) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="{{ asset('assets/images/site/favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=3">
</head>
<body class="admin-body">
<div class="admin-wrap">
    <aside class="admin-side" id="adminSide">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <span class="logo-mark">Z</span>
            <span class="logo-text"><span class="logo-main">ZAAYKA</span><span class="logo-sub">{{ $isSuperAdmin ? 'ADMIN PANEL' : 'MANAGER PANEL' }}</span></span>
        </a>
        <nav class="admin-nav">
            @foreach ($adminNav as $group => $links)
                <span class="nav-group">{{ $group }}</span>
                @foreach ($links as $routeName => [$label, $ic, $count])
                    @php
                        $isActive = request()->routeIs($routeName) || ($routeName === 'admin.orders' && request()->routeIs('admin.orders.show'));
                    @endphp
                    <a href="{{ route($routeName) }}" class="{{ $isActive ? 'active' : '' }}">
                        {!! icon($ic) !!}<span>{{ $label }}</span>
                        @if ($count > 0)<em class="nav-badge">{{ $count }}</em>@endif
                    </a>
                @endforeach
            @endforeach
        </nav>
        <div class="side-foot">
            <a href="{{ route('home') }}" target="_blank">{!! icon('external') !!}<span>View Website</span></a>
            <a href="{{ route('admin.logout') }}">{!! icon('logout') !!}<span>Logout</span></a>
        </div>
    </aside>
    <div class="admin-backdrop" id="adminBackdrop"></div>

    <div class="admin-main-wrap">
        <header class="admin-top">
            <button class="admin-burger" id="adminBurger" aria-label="Open menu">{!! icon('menu') !!}</button>
            <div class="admin-top-title">{{ preg_replace('/\s*\|.*$/', '', $pageTitle) }}</div>
            <div class="admin-top-right">
                <a href="{{ route('admin.orders', ['status' => 'Pending']) }}" class="icon-btn" title="Pending orders">{!! icon('receipt') !!}@if ($badge['orders'])<span class="cart-count">{{ $badge['orders'] }}</span>@endif</a>
                <div class="admin-user">
                    <span class="avatar sm">{{ mb_strtoupper(mb_substr(session('admin_name', 'A'), 0, 1)) }}</span>
                    <div><strong>{{ session('admin_name', '') }}</strong><small>{{ session('admin_role') === 'super_admin' ? 'Super Admin' : 'Manager' }}</small></div>
                </div>
            </div>
        </header>
        <main class="admin-main">
            <div class="toast-wrap" id="toastWrap">
                @if ($flashMessage)
                    <div class="toast toast-{{ $flashType }} show">{!! icon($flashType === 'success' ? 'check' : 'x') !!}<span>{{ $flashMessage }}</span></div>
                @endif
            </div>
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('assets/js/script.js') }}?v=3"></script>
<script>
(function () {
    var side = document.getElementById('adminSide'), bd = document.getElementById('adminBackdrop'), b = document.getElementById('adminBurger');
    function set(o) { side.classList.toggle('open', o); bd.classList.toggle('show', o); }
    b.addEventListener('click', function () { set(!side.classList.contains('open')); });
    bd.addEventListener('click', function () { set(false); });
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var img = document.getElementById(inp.getAttribute('data-preview'));
            if (img && inp.files && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.style.display = 'block'; }
        });
    });
    document.querySelectorAll('[data-table-search]').forEach(function (inp) {
        var rows = document.querySelectorAll(inp.getAttribute('data-table-search') + ' tbody tr');
        inp.addEventListener('input', function () {
            var q = inp.value.toLowerCase();
            rows.forEach(function (r) { r.style.display = r.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none'; });
        });
    });
})();
</script>
</body>
</html>
