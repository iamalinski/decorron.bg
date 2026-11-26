<section class="section section--linen" id="tseni" aria-labelledby="tseni-zaglavie">
    <x-ornament name="olive" class="ornament--corner ornament--hide-sm" style="right: 3%; top: 64px;" />
    <div class="container-site">
        <x-section-heading script="с любов към детайла" eyebrow="Цени" :title="$home->pricing_title ?: 'Декорации с ясни цени'" id="tseni-zaglavie">
            {{ $home->pricing_intro }}
        </x-section-heading>

        @if ($products->isNotEmpty())
            <div class="grid-cards">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif

        <div class="btn-row btn-row--center" style="margin-top: clamp(64px, 8vw, 104px)" data-reveal>
            <a class="round-link" href="{{ route('catalogue.index') }}">
                <span class="round-link__circle" aria-hidden="true"><x-glyph name="arrow-up-right" /></span>
                <span class="round-link__label">Виж всички цени</span>
            </a>
        </div>
    </div>
</section>
