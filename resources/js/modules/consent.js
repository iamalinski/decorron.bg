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

/** Removes analytics cookies (Google Analytics, Meta) for this host and its parent domain. */
function clearAnalyticsCookies() {
    const host = window.location.hostname;
    const domains = ['', host, `.${host}`, `.${host.split('.').slice(-2).join('.')}`];
    document.cookie.split('; ')
        .map((pair) => pair.split('=')[0])
        .filter((name) => /^(_ga|_gid|_gat|_gcl|_fbp)/.test(name))
        .forEach((name) => domains.forEach((domain) => {
            document.cookie = `${name}=; max-age=0; path=/${domain ? `; domain=${domain}` : ''}`;
        }));
}

export function initConsent() {
    const banner = document.querySelector('[data-consent]');
    if (!banner) return;

    const hasTrackers = Boolean(banner.dataset.gtm || banner.dataset.ga4 || banner.dataset.pixel);
    let loaded = false;
    const load = () => {
        if (!loaded) loadAnalytics(banner);
        loaded = true;
    };

    banner.querySelector('[data-consent-accept]')?.addEventListener('click', () => {
        write('accepted');
        banner.hidden = true;
        load();
    });
    banner.querySelector('[data-consent-reject]')?.addEventListener('click', () => {
        write('rejected');
        banner.hidden = true;
        clearAnalyticsCookies();
        // Scripts that already run cannot be unloaded; a reload stops them.
        if (loaded) window.location.reload();
    });

    // "Настройки за бисквитки" in the footer: withdrawing consent is as easy as giving it.
    document.querySelectorAll('[data-consent-open]').forEach((button) => button.addEventListener('click', () => {
        banner.hidden = false;
        banner.querySelector('[data-consent-accept]')?.focus();
    }));

    const choice = read();
    if (choice === 'accepted') {
        load();
    } else if (choice !== 'rejected' && hasTrackers) {
        // Without analytics configured there is nothing to consent to.
        banner.hidden = false;
    }
}
