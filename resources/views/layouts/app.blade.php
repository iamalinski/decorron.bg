@inject('seo', 'App\Services\SeoService')
@inject('schema', 'App\Services\SchemaService')
<!DOCTYPE html>
<html lang="bg" class="no-js" data-smooth="{{ config('decorron.smooth_scroll') ? '1' : '0' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script nonce="{{ Vite::cspNonce() }}">
        (function (d) {
            var h = d.documentElement;
            h.classList.remove('no-js');
            h.classList.add('js');
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { h.classList.add('motion-ok'); }
        })(document);
    </script>

    <title>{{ $seo->getTitle() }}</title>
    <meta name="description" content="{{ $seo->getDescription() }}">
    <meta name="robots" content="{{ $seo->isNoindex() ? 'noindex, follow' : 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ $seo->getCanonical() }}">

    <meta property="og:locale" content="bg_BG">
    <meta property="og:site_name" content="Decorron">
    <meta property="og:type" content="{{ $seo->getType() === 'product' ? 'website' : $seo->getType() }}">
    <meta property="og:title" content="{{ $seo->getTitle() }}">
    <meta property="og:description" content="{{ $seo->getDescription() }}">
    <meta property="og:url" content="{{ $seo->getCanonical() }}">
    <meta property="og:image" content="{{ $seo->getImageUrl() }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $seo->getTitle() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo->getTitle() }}">
    <meta name="twitter:description" content="{{ $seo->getDescription() }}">
    <meta name="twitter:image" content="{{ $seo->getImageUrl() }}">
    @if ($settings->gsc_verification)
        <meta name="google-site-verification" content="{{ $settings->gsc_verification }}">
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48">
    <link rel="icon" href="{{ $settings->favicon ? Storage::disk('public')->url($settings->favicon) : asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="icon" href="{{ asset('favicon-48.png') }}" sizes="48x48" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#ffffff">

    @stack('preload')

    {{-- Faces used above the fold (Bulgarian text plus Latin punctuation and digits). --}}
    <link rel="preload" href="{{ asset('fonts/cormorant-garamond-cyrillic-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/cormorant-garamond-cyrillic-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/cormorant-garamond-latin-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/manrope-cyrillic-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/manrope-latin-500-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! $schema->toJson() !!}</script>
</head>
<body>
    <a class="skip-link" href="#sadarzhanie">Към съдържанието</a>

    <x-header />

    <div id="smooth-wrapper">
        <div id="smooth-content">
            {{-- Pages with a full-screen hero let the transparent header sit over it. --}}
            @hasSection('header_overlay')
            @else
                <div class="header-spacer" aria-hidden="true"></div>
            @endif
            <main id="sadarzhanie" tabindex="-1">
                @yield('content')
            </main>
            <x-footer />
        </div>
    </div>

    @stack('overlays')

    <x-cookie-banner />
</body>
</html>
