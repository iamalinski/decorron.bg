@props(['product', 'headingLevel' => 'h3', 'showCategory' => true, 'eager' => false])
@php $image = $product->mainImage(); @endphp
<article class="card">
    <div class="mat">
    <div class="frame frame--4x3" @unless ($eager) data-reveal="image" @endunless>
        @if ($image)
            <x-picture :path="$image['path']" :alt="$image['alt']" :eager="$eager" sizes="(min-width: 80rem) 400px, (min-width: 64rem) 31vw, (min-width: 40rem) 48vw, 100vw" />
        @endif
    </div>
    </div>
    <div class="card__body" data-reveal>
        @if ($showCategory && $product->category)
            <p class="card__meta">{{ $product->category->name }}</p>
        @endif
        <{{ $headingLevel }} class="card__title">
            <a class="card__link" href="{{ $product->url() }}">{{ $product->name }}</a>
        </{{ $headingLevel }}>
        @if ($product->short_description)
            <p class="card__text">{{ $product->short_description }}</p>
        @endif
        <p class="card__price"><x-price :product="$product" /></p>
    </div>
</article>
