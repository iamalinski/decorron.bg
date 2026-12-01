/**
 * Minimal cookie consent. Analytics (GTM / GA4 / Meta Pixel) load only after "Приемам".
 */
const KEY = 'decorron-consent';

function read() {
    try {
        return window.localStorage.getItem(KEY);
    } catch {
        const match = document.cookie.match(/(?:^|; )decorron_consent=([^;]+)/);
        return match ? match[1] : null;
    }
}

function write(value) {
    try {
        window.localStorage.setItem(KEY, value);
    } catch {
        // ignore
    }
    document.cookie = `decorron_consent=${value}; max-age=${60 * 60 * 24 * 180}; path=/; SameSite=Lax`;
}

function loadScript(src) {
    const nonce = document.querySelector('script[nonce]')?.nonce;
    const script = document.createElement('script');
    script.src = src;
    script.async = true;
    if (nonce) {
        script.nonce = nonce;
        // GTM reads this to pass the nonce on to Custom HTML tags.
        script.setAttribute('data-nonce', nonce);
    }
    document.head.appendChild(script);
}

function loadAnalytics(banner) {
    const gtm = banner.dataset.gtm;
    const ga4 = banner.dataset.ga4;
    const pixel = banner.dataset.pixel;

    if (gtm) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
        loadScript(`https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtm)}`);
    }

    if (ga4) {
        window.dataLayer = window.dataLayer || [];
        window.gtag = function gtag() { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', ga4, { anonymize_ip: true });
        loadScript(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(ga4)}`);
    }

    if (pixel) {
        const fbq = function () {
            fbq.callMethod ? fbq.callMethod.apply(fbq, arguments) : fbq.queue.push(arguments);
        };
        fbq.queue = [];
        fbq.loaded = true;
        fbq.version = '2.0';
        window.fbq = window.fbq || fbq;
        window._fbq = window.fbq;
        loadScript('https://connect.facebook.net/en_US/fbevents.js');
        window.fbq('init', pixel);
        window.fbq('track', 'PageView');
    }
}

export function initConsent() {
    const banner = document.querySelector('[data-consent]');
    if (!banner) return;

    const hasTrackers = Boolean(banner.dataset.gtm || banner.dataset.ga4 || banner.dataset.pixel);
    const choice = read();

    if (choice === 'accepted') {
        loadAnalytics(banner);
        return;
    }
    if (choice === 'rejected' || !hasTrackers) {
        // Without analytics configured there is nothing to consent to.
        return;
    }

    banner.hidden = false;

    banner.querySelector('[data-consent-accept]')?.addEventListener('click', () => {
        write('accepted');
        banner.hidden = true;
        loadAnalytics(banner);
    });
    banner.querySelector('[data-consent-reject]')?.addEventListener('click', () => {
        write('rejected');
        banner.hidden = true;
    });
}
