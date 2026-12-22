@extends('layouts.app', ['pageTitle' => 'My Account | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-contact.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">My Account</span>
        <h1 class="anim-up d2">Hello, {{ explode(' ', $user->full_name)[0] }}!</h1>
    </div>
</section>

<section>
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif
        <div class="profile-grid">
            <aside class="card reveal" style="text-align:center">
                <div class="avatar" style="margin:0 auto 16px">{{ mb_strtoupper(mb_substr($user->full_name, 0, 1)) }}</div>
                <h3>{{ $user->full_name }}</h3>
                <p>{{ $user->email }}</p>
                <p class="muted">Member since {{ $user->created_at?->format('M Y') }}</p>
                <div class="stats" style="grid-template-columns:1fr 1fr;margin-top:20px;gap:10px">
                    <div class="stat" style="padding:14px"><strong style="font-size:1.8rem">{{ $orders->count() }}</strong><span>Orders</span></div>
                    <div class="stat" style="padding:14px"><strong style="font-size:1.1rem;padding:9px 0">{{ price($spent) }}</strong><span>Spent</span></div>
                </div>
                <a href="{{ route('menu') }}" class="btn btn-gold btn-block" style="margin-top:20px">Order Again</a>
                <a href="{{ route('logout') }}" class="btn btn-outline btn-block" style="margin-top:10px">{!! icon('logout') !!} Logout</a>
            </aside>

            <div>
                <h2 style="font-size:1.8rem;margin-bottom:18px">My Orders</h2>
                @if ($orders->isEmpty())
                    <div class="card empty-state"><p>You have not placed any orders yet.</p><a href="{{ route('menu') }}" class="btn">Browse the Menu</a></div>
                @else
                    <div class="table-wrap reveal">
                        <table>
                            <thead><tr><th>Order No.</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                            @foreach ($orders as $o)
                                <tr>
                                    <td><strong>{{ $o->order_number }}</strong></td>
                                    <td>{{ $o->created_at?->format('d M Y') }}</td>
                                    <td>{{ (int) ($o->items_count ?? 0) }}</td>
                                    <td>{{ price($o->total) }}</td>
                                    <td>{!! status_badge($o->status) !!}</td>
                                    <td><a class="card-link" href="{{ route('track-order', ['order' => $o->order_number]) }}">Track {!! icon('arrow') !!}</a></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="grid-2" style="gap:24px;margin-top:40px;align-items:start">
                    <form method="post" action="{{ route('profile.update') }}" class="form-card reveal" style="margin:0">
                        @csrf
                        <input type="hidden" name="form" value="details">
                        <h3>My Details</h3>
                        <label for="full_name">Full Name</label><input id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>
                        <label for="phone" style="margin-top:14px">Phone</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        <label for="address" style="margin-top:14px">Default Address</label><textarea id="address" name="address" style="min-height:80px">{{ old('address', $user->address) }}</textarea>
                        <div class="form-actions"><button type="submit" class="btn btn-small">Save Details</button></div>
                    </form>
                    <form method="post" action="{{ route('profile.update') }}" class="form-card reveal" style="margin:0">
                        @csrf
                        <input type="hidden" name="form" value="password">
                        <h3>Change Password</h3>
                        <label for="current_password">Current Password</label><input id="current_password" type="password" name="current_password" required>
                        <label for="new_password" style="margin-top:14px">New Password</label><input id="new_password" type="password" name="new_password" minlength="8" required>
                        <label for="confirm_password" style="margin-top:14px">Confirm New Password</label><input id="confirm_password" type="password" name="confirm_password" required>
                        <div class="form-actions"><button type="submit" class="btn btn-small">Update Password</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
