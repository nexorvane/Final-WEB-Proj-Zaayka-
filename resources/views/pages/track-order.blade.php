@extends('layouts.app', ['pageTitle' => 'Track Your Order | Zaayka Desi Kitchen'])

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/images/site/page-cart.jpg') }}');padding:100px 0 70px">
    <div class="container">
        <span class="eyebrow anim-up d1">Order Tracking</span>
        <h1 class="anim-up d2">{{ $justOrdered ? 'Thank You for Your Order!' : 'Track Your Order' }}</h1>
    </div>
</section>

<section>
    <div class="container" style="max-width:900px">
        <form method="post" action="{{ route('track-order') }}" class="form-card reveal" style="margin-bottom:40px;max-width:none">
            @csrf
            <label for="order_number">Order Number</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <input id="order_number" name="order_number" placeholder="e.g. ZK-261205-A1B2C3" value="{{ $searchNo }}" required style="flex:1;min-width:200px">
                <button type="submit" class="btn">{!! icon('search') !!} Track</button>
            </div>
        </form>

        @if ($searched && !$order)
            <div class="alert alert-error">No order found with that number. Please check and try again.</div>
        @endif

        @if ($order)
            <div class="form-card reveal" style="max-width:none">
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:flex-start">
                    <div>
                        <span class="eyebrow" style="margin-bottom:4px">Order</span>
                        <h2 style="font-size:1.8rem">{{ $order->order_number }}</h2>
                        <p class="muted">Placed on {{ $order->created_at?->format('d M Y, h:i A') }}</p>
                    </div>
                    {!! status_badge($order->status) !!}
                </div>

                @if ($order->status === 'Cancelled')
                    <div class="alert alert-error" style="margin-top:24px">This order has been cancelled. Please contact us on {{ setting('phone') }} for help.</div>
                @else
                    <ol class="tracker">
                        <span class="bar" style="width:0" data-width="{{ $barWidth }}"></span>
                        @foreach ($steps as $i => $step)
                            <li class="{{ ($currentIndex !== false && $i <= $currentIndex) ? 'done' : '' }} {{ $currentIndex === $i ? 'current' : '' }}">
                                <span class="dot">{!! icon($stepIcons[$i]) !!}</span>{{ $step }}
                            </li>
                        @endforeach
                    </ol>
                @endif

                <div class="grid-2" style="gap:20px;align-items:start;margin-bottom:20px">
                    <div>
                        <p class="muted">Delivery to</p>
                        <p>{{ $order->customer_name }}<br>{{ $order->address }}</p>
                    </div>
                    <div>
                        <p class="muted">Payment</p>
                        <p>{{ $order->payment_status }}</p>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th style="text-align:right">Total</th></tr></thead>
                        <tbody>
                        @foreach ($items as $it)
                            <tr>
                                <td>{{ $it->item_name }}</td>
                                <td>{{ price($it->unit_price) }}</td>
                                <td>{{ (int) $it->quantity }}</td>
                                <td style="text-align:right">{{ price($it->line_total) }}</td>
                            </tr>
                        @endforeach
                        <tr><td colspan="3">Delivery</td><td style="text-align:right">{{ $order->delivery_charge > 0 ? price($order->delivery_charge) : 'Free' }}</td></tr>
                        <tr><td colspan="3"><strong>Total</strong></td><td style="text-align:right" class="price">{{ price($order->total) }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="field-hint" style="margin-top:16px">Refresh this page to see the latest status. Questions? Call {{ setting('phone') }}.</p>
            </div>
        @endif
    </div>
</section>
@endsection
