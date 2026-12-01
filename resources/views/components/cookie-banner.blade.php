{{-- Shown by JS only when no choice is stored. Analytics load only after "Приемам". --}}
<div class="cookie-banner" role="region" aria-label="Бисквитки" hidden data-consent
     data-gtm="{{ $settings->gtm_id }}" data-ga4="{{ $settings->ga4_id }}" data-pixel="{{ $settings->meta_pixel_id }}">
    <p>
        Използваме бисквитки за анализ на посещенията, само ако се съгласите.
        <a href="{{ route('policy.cookies') }}">Научете повече</a>
    </p>
    <div class="btn-row">
        <button type="button" class="btn" data-consent-accept>Приемам</button>
        <button type="button" class="btn btn--outline" data-consent-reject>Отказвам</button>
    </div>
</div>
