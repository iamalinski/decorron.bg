@props(['variant' => 'light', 'link' => true])
@php
    // "light" = white logo for dark backgrounds, "dark" = dark logo for light backgrounds.
    $file = $variant === 'light' ? $settings->logo_light : $settings->logo_dark;
    $tag = $link ? 'a' : 'span';
@endphp
<{{ $tag }} @if ($link) href="{{ route('home') }}" aria-label="Decorron – начална страница" @endif {{ $attributes->class('logo') }}>
    @if ($file)
        <img src="{{ Storage::disk('public')->url($file) }}" alt="Decorron" width="160" height="36" @if (! $link) loading="lazy" @endif>
    @else
        <span class="logo__wordmark">Decorron</span>
    @endif
</{{ $tag }}>
