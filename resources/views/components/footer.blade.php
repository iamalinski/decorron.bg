<footer class="site-footer surface-dark" id="dolu">
    <div class="container-site">
        <div class="site-footer__brand">
            <x-logo variant="light" :tagline="false" />
            <p class="script" aria-hidden="true">моменти, които остават</p>
            {{-- The last two words stay together, so no word is left alone on the last line. --}}
            <p class="text-soft site-footer__tagline">{{ preg_replace('/\s+(\S+)\s*$/u', "\u{00A0}$1", $settings->tagline ?: 'Декорация за събития, създадена с внимание към всеки детайл.') }}</p>
        </div>

        <div class="site-footer__grid">
            <nav aria-label="Навигация в долната част" id="navigatsia-dolu">
                <h2 class="site-footer__title">Навигация</h2>
                <ul class="site-footer__list">
                    <li><a href="{{ route('home') }}">Начало</a></li>
                    <li><a href="{{ route('portfolio.index') }}">Портфолио</a></li>
                    <li><a href="{{ route('home') }}#za-nas">За нас</a></li>
                    <li><a href="{{ route('contact') }}">Контакти</a></li>
                </ul>
            </nav>

            <div>
                <h2 class="site-footer__title">Контакти</h2>
                <ul class="site-footer__list site-footer__list--contact">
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
            <p>© {{ now()->year }} {{ config('decorron.company.name') }} · ЕИК {{ config('decorron.company.eik') }}. Всички права запазени.</p>
            <ul>
                <li><a href="{{ route('policy.privacy') }}">Политика за поверителност</a></li>
                <li><a href="{{ route('policy.cookies') }}">Политика за бисквитки</a></li>
                @if ($settings->gtm_id || $settings->ga4_id || $settings->meta_pixel_id)
                    <li><button type="button" class="site-footer__consent" data-consent-open>Настройки за бисквитки</button></li>
                @endif
            </ul>
        </div>
    </div>
</footer>
