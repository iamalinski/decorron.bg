@php
    // config('decorron.hero'): "brand" (neutral garland photo), "green" (emerald and gold
    // garland photo) or "balloons" (the centred hero with outline balloons).
    $heroStyle = config('decorron.hero');
    $heroPhoto = in_array($heroStyle, ['brand', 'green'], true);
@endphp
<section @class(['hero', 'hero--photo' => $heroPhoto, "hero--{$heroStyle}" => $heroPhoto]) aria-labelledby="hero-title">
    @if ($heroPhoto)
        <x-photo-bg class="hero__photo" desktop="hero/{{ $heroStyle }}/hero-desktop" mobile="hero/{{ $heroStyle }}/hero-mobile" priority />
    @else
        <x-hero-balloons />
    @endif
    <div class="container-site">
        <div class="hero__content">
            <h1 class="hero__title" id="hero-title" data-split>{{ $home->hero_title ?: 'Декорация, която се превръща в спомен.' }}</h1>
            <p class="lead" data-reveal>{{ $home->hero_text }}</p>
            <div @class(['btn-row', 'btn-row--center' => ! $heroPhoto]) data-reveal>
                <a class="btn" href="#kontakti">{{ $home->hero_primary_label ?: 'Изпрати запитване' }} <x-glyph name="chevron" /></a>
                <a class="link-arrow" href="{{ route('portfolio.index') }}">{{ $home->hero_secondary_label ?: 'Виж портфолиото' }}</a>
            </div>
        </div>
    </div>
</section>
