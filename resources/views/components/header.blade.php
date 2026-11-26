@php
    $isHome = request()->routeIs('home');
    $items = [
        ['label' => 'Начало', 'url' => route('home'), 'active' => $isHome],
        ['label' => 'Цени', 'url' => route('catalogue.index'), 'active' => request()->routeIs('catalogue.*', 'product.*')],
        ['label' => 'Портфолио', 'url' => route('portfolio.index'), 'active' => request()->routeIs('portfolio.*')],
        ['label' => 'За нас', 'url' => $isHome ? '#za-nas' : route('home').'#za-nas', 'active' => false],
        ['label' => 'Контакти', 'url' => $isHome ? '#kontakti' : route('contact'), 'active' => request()->routeIs('contact')],
    ];
    $inquiryUrl = $isHome ? '#kontakti' : route('contact').'#forma';
@endphp
<header class="site-header" data-header>
    <div class="container-site site-header__inner">
        <x-logo variant="light" />

        <div class="site-header__actions">
            <nav class="main-nav" aria-label="Основна навигация">
                <ul class="main-nav__list">
                    @foreach ($items as $item)
                        <li><a class="main-nav__link" href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <a class="btn btn--light header-cta" href="{{ $inquiryUrl }}">Запитване</a>

            <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="mobilno-menyu" data-menu-open>
                <span>Меню</span>
                <x-glyph name="menu" />
            </button>
            <a class="menu-nojs" href="#navigatsia-dolu">
                <span>Меню</span>
                <x-glyph name="menu" />
            </a>
        </div>
    </div>

    <dialog class="mobile-menu" id="mobilno-menyu" aria-label="Меню" data-menu>
        <div class="container-site">
            <div class="mobile-menu__top">
                <x-logo variant="light" />
                <button type="button" class="menu-toggle" data-menu-close aria-label="Затвори менюто">
                    <span>Затвори</span>
                    <x-glyph name="close" />
                </button>
            </div>
            <div class="mobile-menu__body">
                <nav aria-label="Мобилна навигация">
                    <ul class="mobile-menu__list">
                        @foreach ($items as $item)
                            <li><a class="mobile-menu__link" href="{{ $item['url'] }}" data-menu-link @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                <a class="btn btn--light" href="{{ $inquiryUrl }}" data-menu-link>Изпрати запитване</a>
                <div class="mobile-menu__meta">
                    @if ($settings->phone)
                        <a href="{{ $settings->phoneHref() }}" class="link-arrow"><x-glyph name="phone" /> {{ $settings->phone }}</a>
                    @endif
                    @if ($settings->email)
                        <a href="mailto:{{ $settings->email }}" class="link-arrow break-anywhere"><x-glyph name="mail" /> {{ $settings->email }}</a>
                    @endif
                    <x-social-links />
                </div>
            </div>
        </div>
    </dialog>
</header>
