@props(['title', 'eyebrow' => null, 'lead' => null, 'ornament' => null])
<header @class(['page-intro', 'page-intro--photo' => config('decorron.decor_photos')])>
    @if (config('decorron.decor_photos'))
        <x-photo-bg class="page-intro__photo" desktop="decor/intro-light" priority />
    @elseif ($ornament)
        <x-ornament :name="$ornament" class="ornament--corner ornament--hide-sm" style="right: 4%; top: 8px;" />
    @endif
    <div class="container-site page-intro__inner">
        @if ($eyebrow)
            <p class="eyebrow" data-reveal>{{ $eyebrow }}</p>
        @endif
        <h1 class="break-anywhere" data-split>{{ $title }}</h1>
        <div class="divider" aria-hidden="true" data-reveal><x-glyph name="sparkle" /></div>
        @if ($lead)
            <p class="lead" data-reveal>{{ $lead }}</p>
        @endif
        {{ $slot }}
    </div>
</header>
