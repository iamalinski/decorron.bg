{{--
    Image gallery. Each image is a normal link to the full-size file (works without JS);
    with JS the links open the shared lightbox.
    layout="product": main image + thumbnails; layout="grid": even grid.
    ratio="3x4" for vertical photos (portfolio), "4x3" by default.
--}}
@props(['items', 'layout' => 'grid', 'ratio' => '4x3', 'label' => 'Галерия', 'eagerFirst' => false])
@inject('images', 'App\Services\ImageService')
@php $items = array_values($items); @endphp
@if (count($items))
    <x-lightbox />
    <div {{ $attributes->class('gallery') }} data-gallery role="group" aria-label="{{ $label }}">
        @if ($layout === 'product')
            <div class="mat">
            <a class="gallery__main frame frame--4x3 frame--contain" href="{{ $images->fallbackUrl($items[0]['path'], 1920) }}"
               data-lightbox-item="0" data-caption="{{ $items[0]['alt'] ?? '' }}" aria-label="Увеличи снимка 1 от {{ count($items) }}">
                <x-picture :path="$items[0]['path']" :alt="$items[0]['alt'] ?? ''" sizes="(min-width: 80rem) 690px, (min-width: 64rem) 55vw, 100vw" :eager="$eagerFirst" />
            </a>
            </div>
            @if (count($items) > 1)
                <div class="gallery__thumbs">
                    @foreach ($items as $i => $item)
                        @continue($i === 0)
                        <a class="gallery__thumb frame frame--1x1" href="{{ $images->fallbackUrl($item['path'], 1920) }}"
                           data-lightbox-item="{{ $i }}" data-caption="{{ $item['alt'] ?? '' }}" aria-label="Увеличи снимка {{ $i + 1 }} от {{ count($items) }}">
                            <x-picture :path="$item['path']" :alt="$item['alt'] ?? ''" sizes="120px" />
                        </a>
                    @endforeach
                </div>
            @endif
        @else
            <div @class(["gallery__grid", "gallery__grid--portrait" => $ratio === '3x4', "gallery__grid--pairs" => in_array(count($items), [2, 4], true)])>
                @foreach ($items as $i => $item)
                    <a class="mat gallery__item" href="{{ $images->fallbackUrl($item['path'], 1920) }}"
                       data-lightbox-item="{{ $i }}" data-caption="{{ $item['alt'] ?? '' }}" aria-label="Увеличи снимка {{ $i + 1 }} от {{ count($items) }}" data-reveal="image">
                        <span class="frame frame--{{ $ratio }}"><x-picture :path="$item['path']" :alt="$item['alt'] ?? ''" sizes="{{ $ratio === '3x4' ? '(min-width: 64rem) 300px, (min-width: 48rem) 33vw, 50vw' : '(min-width: 64rem) 400px, 50vw' }}" /></span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endif
