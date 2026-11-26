@props(['title', 'eyebrow' => null, 'script' => null, 'lead' => null, 'ornament' => null])
<header class="page-intro">
    @if ($ornament)
        <x-ornament :name="$ornament" class="ornament--corner ornament--hide-sm" style="right: 4%; top: 8px;" />
    @endif
    <div class="container-site page-intro__inner">
        @if ($script)
            <p class="script" aria-hidden="true" data-reveal>{{ $script }}</p>
        @endif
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
