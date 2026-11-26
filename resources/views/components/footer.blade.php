<footer class="site-footer" id="dolu">
    <div class="container-site">
        <div class="site-footer__brand">
            <x-logo :tagline="false" />
            <p class="script" aria-hidden="true">моменти, които остават</p>
            <p class="text-soft" style="max-width: 34rem">{{ $settings->tagline ?: 'Декорация за събития, създадена с внимание към всеки детайл.' }}</p>
        </div>

        <div class="site-footer__grid">
            <nav aria-label="Навигация в долната част" id="navigatsia-dolu">
                <h2 class="site-footer__title">Навигация</h2>
                <ul class="site-footer__list">
                    <li><a href="{{ route('home') }}">Начало</a></li>
                    <li><a href="{{ route('catalogue.index') }}">Цени</a></li>
                    <li><a href="{{ route('portfolio.index') }}">Портфолио</a></li>
                    <li><a href="{{ route('home') }}#za-nas">За нас</a></li>
                    <li><a href="{{ route('contact') }}">Контакти</a></li>
                </ul>
            </nav>

            @if ($footerCategories->isNotEmpty())
                <nav aria-label="Категории декорации">
                    <h2 class="site-footer__title">Декорации</h2>
                    <ul class="site-footer__list">
                        @foreach ($footerCategories as $footerCategory)
                            <li><a href="{{ $footerCategory->url() }}">{{ $footerCategory->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div>
                <h2 class="site-footer__title">Контакти</h2>
                <ul class="site-footer__list">
                    @if ($settings->email)
                        <li><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>
                    @endif
                    @if ($settings->phone)
                        <li><a href="{{ $settings->phoneHref() }}">{{ $settings->phone }}</a></li>
                    @endif
                    <li><span>{{ $settings->city ?: 'Велико Търново' }}, България</span></li>
                    @if ($settings->working_hours)
                        <li><span>{{ $settings->working_hours }}</span></li>
                    @endif
                </ul>
            </div>

            <div>
                <h2 class="site-footer__title">Последвайте ни</h2>
                <x-social-links style="flex-direction: column; align-items: center" />
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>© {{ now()->year }} Decorron. Всички права запазени.</p>
            <ul>
                <li><a href="{{ route('policy.privacy') }}">Политика за поверителност</a></li>
                <li><a href="{{ route('policy.cookies') }}">Политика за бисквитки</a></li>
            </ul>
        </div>
    </div>
</footer>
