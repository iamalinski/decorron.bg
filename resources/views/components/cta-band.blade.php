@props(['title' => 'Търсите нещо специално?', 'text' => 'Всяка декорация може да бъде създадена по ваша идея – цветове, размери и тема. Разкажете ни за събитието и ще ви изпратим предложение.', 'url' => null, 'label' => 'Изпрати запитване'])
<div @class(['cta-band', 'surface-dark', 'cta-band--photo' => config('decorron.decor_photos')])>
    @if (config('decorron.decor_photos'))
        <x-photo-bg class="cta-band__photo" desktop="decor/band-dark" />
    @else
        <x-ornament name="olive" class="cta-band__ornament" />
    @endif
    <h2 data-split>{{ $title }}</h2>
    <div class="divider" aria-hidden="true" data-reveal><x-glyph name="sparkle" /></div>
    <p data-reveal>{{ $text }}</p>
    <div data-reveal>
        <a class="btn" href="{{ $url ?? route('contact').'#forma' }}">{{ $label }} <x-glyph name="chevron" /></a>
    </div>
</div>
