{{--
    Decorative background photo (public/images/{name}-{width}.{avif|webp|jpg}), covering its
    positioned parent. An optional vertical variant is used on portrait screens.
--}}
@props(['desktop', 'mobile' => null, 'priority' => false])
@php
    $srcset = fn (string $name, array $widths, string $format) => collect($widths)
        ->map(fn (int $width) => asset("images/{$name}-{$width}.{$format}")." {$width}w")
        ->implode(', ');
@endphp
<picture {{ $attributes->class('photo-bg') }} aria-hidden="true">
    @if ($mobile)
        @foreach (['avif', 'webp', 'jpg'] as $format)
            <source media="(max-aspect-ratio: 1/1)" @if ($format !== 'jpg') type="image/{{ $format }}" @endif
                    srcset="{{ $srcset($mobile, [540, 864], $format) }}" sizes="100vw" width="864" height="1536">
        @endforeach
    @endif
    @foreach (['avif', 'webp'] as $format)
        <source type="image/{{ $format }}" srcset="{{ $srcset($desktop, [960, 1536], $format) }}" sizes="100vw">
    @endforeach
    <img src="{{ asset("images/{$desktop}-1536.jpg") }}" srcset="{{ $srcset($desktop, [960, 1536], 'jpg') }}" sizes="100vw"
         width="1536" height="864" alt="" decoding="async" @if ($priority) fetchpriority="high" @else loading="lazy" @endif>
</picture>
