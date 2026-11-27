<section class="hero" aria-labelledby="hero-title">
    <div class="container-site">
        <div class="hero__content">
            <p class="eyebrow" data-reveal>{{ $home->hero_tag ?: 'Велико Търново · България' }}</p>
            <h1 class="hero__title" id="hero-title" data-split>{{ $home->hero_title ?: 'Декорация, която се превръща в спомен.' }}</h1>
            <p class="script" aria-hidden="true" data-reveal>моменти, които остават</p>
            <p class="lead" data-reveal>{{ $home->hero_text }}</p>
            <div class="btn-row btn-row--center" data-reveal>
                <a class="btn" href="#kontakti">{{ $home->hero_primary_label ?: 'Изпрати запитване' }} <x-glyph name="chevron" /></a>
                <a class="link-arrow" href="{{ route('portfolio.index') }}">{{ $home->hero_secondary_label ?: 'Виж портфолиото' }}</a>
            </div>
        </div>
    </div>
</section>
