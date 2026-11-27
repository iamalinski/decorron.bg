@php
    $heroImages = array_slice($home->galleryItems('hero_images'), 0, 3);
    $leadSizes = '(min-width: 48rem) 260px, 220px';
@endphp
@if ($heroImages)
    @push('preload')
        @inject('images', 'App\Services\ImageService')
        @php $lcpSets = $images->srcsets($heroImages[0]['path']); @endphp
        @isset($lcpSets['avif'])
            <link rel="preload" as="image" type="image/avif" imagesrcset="{{ $lcpSets['avif'] }}" imagesizes="{{ $leadSizes }}" fetchpriority="high">
        @endisset
    @endpush
@endif
<section @class(['hero', 'hero--fit' => $heroImages]) aria-labelledby="hero-title">
    <div class="container-site hero__inner">
        <div class="hero__content">
            <h1 class="hero__title" id="hero-title" data-split>{{ $home->hero_title ?: 'Декорация, която се превръща в спомен.' }}</h1>
            <div class="btn-row hero__actions" data-reveal>
                <a class="btn" href="#kontakti">{{ $home->hero_primary_label ?: 'Изпрати запитване' }} <x-glyph name="chevron" /></a>
                <a class="link-arrow" href="{{ route('portfolio.index') }}">{{ $home->hero_secondary_label ?: 'Виж портфолиото' }}</a>
            </div>
        </div>

        @if ($heroImages)
            <div class="hero__media">
                <x-ornament name="arch" class="hero__arch" />
                <div class="hero__composition">
                    @foreach ($heroImages as $i => $image)
                        <div @class(['mat', 'mat--tilt-left' => $i === 1, 'mat--tilt-right' => $i === 2])>
                            <div @class(['frame', 'frame--3x4 frame--arch' => $i === 0, 'frame--4x5' => $i > 0]) @if ($i > 0) data-reveal="image" @endif>
                                <x-picture
                                    :path="$image['path']"
                                    :alt="$image['alt'] ?? ''"
                                    :eager="$i === 0"
                                    :sizes="$i === 0 ? $leadSizes : '(min-width: 48rem) 190px, 24vw'"
                                />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
