<section class="section section--linen" id="tseni" aria-labelledby="tseni-zaglavie">
    <x-ornament name="olive" class="ornament--corner ornament--hide-sm" style="right: 2%; top: 48px;" />
    <div class="container-site">
        <x-section-heading eyebrow="Цени" :title="$home->pricing_title ?: 'Декорации с ясни цени'" id="tseni-zaglavie">
            {{ $home->pricing_intro }}
        </x-section-heading>

        @if ($products->isNotEmpty())
            <div class="grid-cards">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif

        <div class="btn-row" style="margin-top: clamp(40px, 5vw, 56px)">
            <a class="btn btn--outline" href="{{ route('catalogue.index') }}">Виж всички цени</a>
        </div>
    </div>
</section>
