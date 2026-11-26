{{-- Lazy YouTube: shows the thumbnail and loads the player only after a click. --}}
@props(['id', 'title'])
<div class="video" data-video="{{ $id }}" data-video-title="{{ $title }}">
    <a class="video-facade" href="https://www.youtube.com/watch?v={{ $id }}" target="_blank" rel="noopener" data-video-trigger>
        <img src="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">
        <span class="video-facade__play">
            <x-glyph name="play" />
            <span>Пусни видеото: {{ $title }}</span>
        </span>
    </a>
</div>
