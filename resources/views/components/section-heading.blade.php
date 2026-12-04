{{--
    Section heading: small tracked label, large serif capitals
    (revealed letter by letter), thin gold divider and an optional intro.
--}}
@props(['eyebrow' => null, 'title', 'level' => 'h2', 'center' => true, 'id' => null, 'divider' => true])
<div {{ $attributes->class(['section-head', 'section-head--center' => $center]) }}>
    @if ($eyebrow)
        <p class="eyebrow" data-reveal>{{ $eyebrow }}</p>
    @endif
    <{{ $level }} @if ($id) id="{{ $id }}" @endif data-split>{{ $title }}</{{ $level }}>
    @if ($divider)
        <div class="divider" aria-hidden="true" data-reveal><x-glyph name="sparkle" /></div>
    @endif
    @if (trim($slot))
        <div class="lead" data-reveal>{{ $slot }}</div>
    @endif
</div>
