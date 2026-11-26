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
@endphp
@if ($path && $dims)
    <picture>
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
