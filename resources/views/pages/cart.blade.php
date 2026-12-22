@extends('layouts.app', ['pageTitle' => 'Your Cart | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-cart.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Shopping Cart</span>
        <h1 class="anim-up d2">Your Order</h1>
    </div>
</section>

<section>
    <div class="container">
        @if (!$summary['items'])
            <div class="empty-state reveal">
                <span class="icon-circle">{!! icon('cart') !!}</span>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything yet. Our karahi is waiting!</p>
                <a href="{{ route('menu') }}" class="btn btn-gold">Browse the Menu</a>
            </div>
        @else
            <div class="cart-layout">
                <div>
                    @foreach ($summary['items'] as $item)
                        <div class="cart-item reveal">
                            <img src="{{ img_url($item['image']) }}" alt="{{ $item['name'] }}">
                            <div>
                                <h4>{{ $item['name'] }}</h4>
                                <span class="muted">{{ price($item['price']) }} each</span>
                                @if (!$item['is_available'])<br><span class="status status-red">Unavailable – please remove</span>@endif
                            </div>
                            <div class="cart-item-right">
                                <form method="post" action="{{ route('cart.handle') }}" data-qty-form>
                                    @csrf
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="item_id" value="{{ (int) $item['id'] }}">
                                    <input type="hidden" name="redirect" value="cart">
                                    <input type="hidden" name="qty" value="{{ (int) $item['qty'] }}">
                                    <div class="qty-control">
                                        <button type="button" data-step="-1" aria-label="Decrease">{!! icon('minus') !!}</button>
                                        <span>{{ (int) $item['qty'] }}</span>
                                        <button type="button" data-step="1" aria-label="Increase">{!! icon('plus') !!}</button>
                                    </div>
                                </form>
                                <strong class="price">{{ price($item['line_total']) }}</strong>
                                <form method="post" action="{{ route('cart.handle') }}">
                                    @csrf
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="item_id" value="{{ (int) $item['id'] }}">
                                    <input type="hidden" name="redirect" value="cart">
                                    <button type="submit" name="remove" value="1" class="remove-btn">{!! icon('trash') !!} Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:10px">
                        <a href="{{ route('menu') }}" class="card-link">&larr; Continue shopping</a>
                        <form method="post" action="{{ route('cart.handle') }}">
                            @csrf
                            <input type="hidden" name="action" value="clear">
                            <input type="hidden" name="redirect" value="cart">
                            <button type="submit" name="clear" value="1" class="remove-btn" data-confirm="Remove all items from your cart?">{!! icon('trash') !!} Clear cart</button>
                        </form>
                    </div>
                </div>

                <aside class="summary-card reveal">
                    <h3>Order Summary</h3>
                    @if ($remaining > 0)
                        <p class="muted">Add <strong class="text-gold">{{ price($remaining) }}</strong> more for <strong>free delivery</strong>.</p>
                    @else
                        <p class="muted" style="color:var(--green)">{!! icon('check') !!} You've unlocked free delivery!</p>
                    @endif
                    <div class="progress"><span style="width:0" data-width="{{ $progress }}%"></span></div>
                    <div class="summary-row"><span>Subtotal</span><span>{{ price($summary['subtotal']) }}</span></div>
                    <div class="summary-row"><span>Delivery</span><span>{{ $summary['delivery'] > 0 ? price($summary['delivery']) : 'Free' }}</span></div>
                    <div class="summary-row total"><span>Total</span><span>{{ price($summary['total']) }}</span></div>
                    <a href="{{ route('order.create') }}" class="btn btn-gold btn-block" style="margin-top:18px">Proceed to Checkout {!! icon('arrow') !!}</a>
                    <p class="field-hint" style="text-align:center;margin-top:12px">{!! icon('lock') !!} Cash on delivery, JazzCash &amp; EasyPaisa</p>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection
