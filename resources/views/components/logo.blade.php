@props(['variant' => 'dark', 'link' => true, 'tagline' => false])
@php
    // "dark" = charcoal logo for light backgrounds, "light" = white logo for dark backgrounds.
    // An uploaded logo in the admin settings replaces the built-in brand mark.
    $file = $variant === 'light' ? $settings->logo_light : $settings->logo_dark;
    $tag = $link ? 'a' : 'span';
@endphp
<{{ $tag }} @if ($link) href="{{ route('home') }}" @endif {{ $attributes->class(['logo', 'logo--light' => $variant === 'light']) }}>
    @if ($file)
        <img src="{{ Storage::disk('public')->url($file) }}" alt="Decorron – начална страница" width="180" height="40" @if (! $link) loading="lazy" @endif>
    @else
        <x-brand-mark class="logo__mark" />
        <span class="sr-only">Decorron – начална страница</span>
        @if ($tagline)
            <span class="logo__tagline" aria-hidden="true">Декорация за събития</span>
        @endif
    @endif
</{{ $tag }}>
