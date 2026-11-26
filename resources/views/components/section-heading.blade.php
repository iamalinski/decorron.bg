@props(['eyebrow' => null, 'title', 'level' => 'h2', 'center' => false, 'id' => null])
<div {{ $attributes->class(['section-head', 'section-head--center' => $center]) }}>
    @if ($eyebrow)
        <p class="eyebrow" data-reveal>{{ $eyebrow }}</p>
    @endif
    <{{ $level }} @if ($id) id="{{ $id }}" @endif data-reveal>{{ $title }}</{{ $level }}>
    @if (trim($slot))
        <div class="lead" data-reveal>{{ $slot }}</div>
    @endif
</div>
