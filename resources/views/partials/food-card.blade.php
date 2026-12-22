@php $redirectRoute = $redirectRoute ?? 'menu'; @endphp
<article class="food-card reveal" data-name="{{ strtolower($item->name) }}">
    <div class="food-img">
        <img src="{{ img_url($item->image) }}" alt="{{ $item->name }}" loading="lazy" decoding="async">
        @if ($item->is_signature)
            <span class="badge-sig">{!! icon('star') !!} Chef's Special</span>
        @endif
        @if (!$item->is_available)
            <span class="badge-soldout">Sold out today</span>
        @endif
    </div>
    <div class="food-body">
        <div class="food-title">
            <h3>{{ $item->name }}</h3>
            {!! spice_icons((int) ($item->spice_level ?? 0)) !!}
        </div>
        <p>{{ $item->description }}</p>
        <div class="food-foot">
            <span class="price">{{ price($item->price) }}</span>
            @if ($item->is_available)
                <form method="post" action="{{ route('cart.handle') }}" class="add-cart-form">
                    @csrf
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="item_id" value="{{ (int) $item->id }}">
                    <input type="hidden" name="qty" value="1">
                    <input type="hidden" name="redirect" value="{{ $redirectRoute }}">
                    <button type="submit" class="btn btn-add" aria-label="Add {{ $item->name }} to cart">{!! icon('plus') !!}<span>Add</span></button>
                </form>
            @endif
        </div>
    </div>
</article>
