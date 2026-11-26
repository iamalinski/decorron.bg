{{-- Single source of price formatting on the site (euro only). --}}
@props(['product', 'large' => false])
<span {{ $attributes->class(['price', 'price--lg' => $large]) }}>{{ $product->priceLabel() }}</span>
