@props(['title' => 'Търсите нещо специално?', 'text' => 'Всяка декорация може да бъде създадена по ваша идея – цветове, размери и тема. Разкажете ни за събитието и ще ви изпратим предложение.', 'url' => null, 'label' => 'Изпрати запитване'])
<div class="cta-band" data-reveal>
    <x-ornament name="olive" class="cta-band__ornament" />
    <h2>{{ $title }}</h2>
    <p>{{ $text }}</p>
    <a class="btn btn--light" href="{{ $url ?? route('contact').'#forma' }}">{{ $label }}</a>
</div>
