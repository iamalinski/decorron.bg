@props(['title' => 'Търсите нещо специално?', 'text' => 'Всяка декорация може да бъде създадена по ваша идея – цветове, размери и тема. Разкажете ни за събитието и ще ви изпратим предложение.', 'url' => null, 'label' => 'Изпрати запитване', 'script' => 'нека го създадем заедно'])
<div class="cta-band surface-dark">
    <x-ornament name="olive" class="cta-band__ornament" />
    <p class="script" aria-hidden="true" data-reveal>{{ $script }}</p>
    <h2 data-split>{{ $title }}</h2>
    <div class="divider" aria-hidden="true" data-reveal><x-glyph name="sparkle" /></div>
    <p data-reveal>{{ $text }}</p>
    <div data-reveal>
        <a class="btn" href="{{ $url ?? route('contact').'#forma' }}">{{ $label }} <x-glyph name="chevron" /></a>
    </div>
</div>
