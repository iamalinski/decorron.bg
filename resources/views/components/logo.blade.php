@props(['variant' => 'dark', 'link' => true, 'tagline' => true])
@php
    // "dark" = dark logo for the light header/footer, "light" = white logo for dark backgrounds.
    $file = $variant === 'light' ? $settings->logo_light : $settings->logo_dark;
    $tag = $link ? 'a' : 'span';
@endphp
<{{ $tag }} @if ($link) href="{{ route('home') }}" @endif {{ $attributes->class('logo') }}>
    @if ($file)
        <img src="{{ Storage::disk('public')->url($file) }}" alt="Decorron – начална страница" width="180" height="40" @if (! $link) loading="lazy" @endif>
    @else
        <span class="logo__wordmark">Decorron<span class="sr-only"> – начална страница</span></span>
        @if ($tagline)
            <span class="logo__tagline" aria-hidden="true">Декорация за събития</span>
        @endif
    @endif
</{{ $tag }}>
