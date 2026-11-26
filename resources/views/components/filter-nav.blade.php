{{-- Row of normal links (crawlable, works without JS). Scrolls inside itself on small screens. --}}
@props(['items', 'label'])
<nav {{ $attributes->class('filter-nav') }} aria-label="{{ $label }}" data-filter-nav>
    <div class="filter-nav__scroller" data-scroll-area>
        <ul class="filter-nav__list">
            @foreach ($items as $item)
                <li><a class="filter-nav__link" href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>
