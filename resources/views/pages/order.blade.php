@extends('layouts.app', ['pageTitle' => 'Checkout | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-cart.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Checkout</span>
        <h1 class="anim-up d2">Confirm Your Order</h1>
        <div class="breadcrumb anim-up d3"><a href="{{ route('cart') }}">Cart</a> / <span>Checkout</span></div>
    </div>
</section>

<section>
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-error"><ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif

        <form method="post" action="{{ route('order.store') }}" class="checkout-layout" novalidate>
            @csrf
            <div class="form-card reveal" style="max-width:none;margin:0">
                <h3>Delivery Details</h3>
                <div class="form-grid">
                    <div><label for="name">Full Name</label><input id="name" name="name" value="{{ old('name', $form['name']) }}" required></div>
                    <div><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone', $form['phone']) }}" placeholder="03XX-XXXXXXX" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $form['email']) }}" required></div>
                    <div class="full"><label for="address">Full Delivery Address</label><textarea id="address" name="address" required placeholder="House/Flat no., Street, Block, Sector...">{{ old('address', $form['address']) }}</textarea></div>
                    <div class="full">
                        <label for="location_note">Area / Nearest Landmark</label>
                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            <input id="location_note" name="location_note" value="{{ old('location_note', $form['location_note']) }}" placeholder="e.g. Gulberg III, near Liberty Market" required style="flex:1;min-width:200px">
                            <button type="button" class="btn btn-small btn-outline" id="gpsBtn">{!! icon('navigation') !!} Use GPS</button>
                        </div>
                        <p class="field-hint" id="gpsStatus">
                            @if ($hasSavedLocation && old('latitude', $form['latitude']) !== '')
                                Saved GPS location loaded ({{ old('latitude', $form['latitude']) }}, {{ old('longitude', $form['longitude']) }}).
                            @else
                                Optional: share your GPS pin for faster delivery.
                            @endif
                        </p>
                        <input type="hidden" name="latitude" id="latInput" value="{{ old('latitude', $form['latitude']) }}">
                        <input type="hidden" name="longitude" id="lngInput" value="{{ old('longitude', $form['longitude']) }}">
                    </div>
                    <div class="full"><label for="notes">Order Notes (optional)</label><input id="notes" name="notes" value="{{ old('notes', $form['notes']) }}" placeholder="Less spicy, extra raita, ring bell..."></div>
                </div>

                <h3 style="margin-top:32px">Payment Method</h3>
                <div class="pay-options">
                    <label class="pay-option">
                        <input type="radio" name="payment" value="cod" {{ old('payment', $form['payment']) === 'cod' ? 'checked' : '' }}>
                        <span><strong>Cash on Delivery</strong><small>Pay the rider when your order arrives</small></span>
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment" value="jazzcash" {{ old('payment', $form['payment']) === 'jazzcash' ? 'checked' : '' }}>
                        <span><strong>JazzCash</strong><small>Mobile wallet (simulated)</small></span>
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payment" value="easypaisa" {{ old('payment', $form['payment']) === 'easypaisa' ? 'checked' : '' }}>
                        <span><strong>EasyPaisa</strong><small>Mobile wallet (simulated)</small></span>
                    </label>
                </div>

                <div id="walletBox" style="margin-top:16px;{{ in_array(old('payment', $form['payment']), ['jazzcash', 'easypaisa'], true) ? '' : 'display:none' }}">
                    <label for="wallet">Wallet Mobile Number</label>
                    <input id="wallet" name="wallet" value="{{ old('wallet', $form['wallet']) }}" placeholder="03XX-XXXXXXX">
                </div>

                <div class="form-actions"><button type="submit" class="btn btn-gold btn-block">Place Order &middot; {{ price($summary['total']) }}</button></div>
            </div>

            <aside class="summary-card reveal">
                <h3>Your Order</h3>
                @foreach ($summary['items'] as $it)
                    <div class="summary-row">
                        <span>{{ (int) $it['qty'] }} &times; {{ $it['name'] }}</span>
                        <span>{{ price($it['line_total']) }}</span>
                    </div>
                @endforeach
                <div class="summary-row" style="margin-top:12px"><span>Subtotal</span><span>{{ price($summary['subtotal']) }}</span></div>
                <div class="summary-row"><span>Delivery</span><span>{{ $summary['delivery'] > 0 ? price($summary['delivery']) : 'Free' }}</span></div>
                <div class="summary-row total"><span>Total</span><span>{{ price($summary['total']) }}</span></div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('input[name="payment"]').forEach(function (r) {
    r.addEventListener('change', function () {
        document.getElementById('walletBox').style.display = (this.value === 'jazzcash' || this.value === 'easypaisa') ? '' : 'none';
    });
});
var gpsBtn = document.getElementById('gpsBtn');
if (gpsBtn && navigator.geolocation) {
    gpsBtn.addEventListener('click', function () {
        var st = document.getElementById('gpsStatus');
        st.textContent = 'Getting your location...';
        navigator.geolocation.getCurrentPosition(function (pos) {
            document.getElementById('latInput').value = pos.coords.latitude.toFixed(7);
            document.getElementById('lngInput').value = pos.coords.longitude.toFixed(7);
            st.textContent = 'GPS location attached (' + pos.coords.latitude.toFixed(5) + ', ' + pos.coords.longitude.toFixed(5) + ').';
        }, function () {
            st.textContent = 'Could not get GPS location. Please type your area above.';
        });
    });
}
</script>
@endpush
