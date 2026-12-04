{{--
    Responsive image with AVIF/WebP sources, intrinsic width/height and lazy loading.
    Usage: <x-picture :path="$path" alt="…" sizes="(min-width: 64rem) 33vw, 100vw" />
--}}
@props([
    'path' => null,
    'alt' => '',
    'sizes' => '100vw',
    'eager' => false,
])
@inject('images', 'App\Services\ImageService')
@php
    $dims = $images->dimensions($path);
    $sets = $path ? $images->srcsets($path) : [];
    $orientation = match (true) {
        ! $dims => null,
        $dims['height'] > $dims['width'] * 1.05 => 'portrait',
        $dims['width'] > $dims['height'] * 1.05 => 'landscape',
        default => null,
    };
@endphp
@if ($path && $dims)
    @if ($orientation)
        {{-- When the photo and its frame differ in orientation, the photo is shown whole over a blurred copy of itself (CSS decides). --}}
        <img class="picture-backdrop" src="{{ $images->smallestUrl($path) }}" alt="" aria-hidden="true" width="{{ $dims['width'] }}" height="{{ $dims['height'] }}" loading="lazy" decoding="async">
    @endif
    <picture @class(['picture--'.$orientation => $orientation])>
        @isset($sets['avif'])
            <source type="image/avif" srcset="{{ $sets['avif'] }}" sizes="{{ $sizes }}">
        @endisset
        @isset($sets['webp'])
            <source type="image/webp" srcset="{{ $sets['webp'] }}" sizes="{{ $sizes }}">
        @endisset
        <img
            src="{{ $images->fallbackUrl($path) }}"
            alt="{{ $alt }}"
            width="{{ $dims['width'] }}"
            height="{{ $dims['height'] }}"
            @if ($eager) loading="eager" fetchpriority="high" @else loading="lazy" @endif
            decoding="async"
            {{ $attributes }}
        >
    </picture>
@endif
