/**
 * Progressive enhancement for the inquiry form. The form works as a normal POST
 * without JS; this only adds focus management, a loading state and reCAPTCHA.
 *
 * reCAPTCHA: with data-recaptcha-v3 the submit first asks for an invisible v3 token.
 * If the server finds the score too low it re-renders the form with a v2 checkbox
 * ([data-recaptcha-challenge]), rendered here explicitly.
 */
const SUBMIT_LABEL = 'Изпрати запитването';

/** Resolves with window.grecaptcha once the script is ready, or null after the timeout. */
function recaptchaReady(timeout = 8000) {
    return new Promise((resolve) => {
        const started = Date.now();
        const check = () => {
            if (window.grecaptcha?.ready) {
                window.grecaptcha.ready(() => resolve(window.grecaptcha));
            } else if (Date.now() - started > timeout) {
                resolve(null);
            } else {
                setTimeout(check, 100);
            }
        };
        check();
    });
}

/** Gets an invisible v3 token; an empty string lets the server fall back to the checkbox. */
async function invisibleToken(siteKey) {
    const grecaptcha = await recaptchaReady();
    if (!grecaptcha) return '';
    try {
        return await grecaptcha.execute(siteKey, { action: 'inquiry' });
    } catch {
        return '';
    }
}

function setBusy(form, busy) {
    form.dataset.submitting = busy ? '1' : '0';
    const button = form.querySelector('[data-submit]');
    if (!button) return;
    const label = button.querySelector('[data-submit-label]');
    if (busy) {
        button.setAttribute('aria-busy', 'true');
        button.setAttribute('aria-disabled', 'true');
        if (label) label.textContent = 'Изпращане…';
    } else {
        button.removeAttribute('aria-busy');
        button.removeAttribute('aria-disabled');
        if (label) label.textContent = SUBMIT_LABEL;
    }
}

export function initForms() {
    // After a server-side error focus the first invalid field; after success the
    // confirmation. Runs after "load" because the browser's own #fragment handling
    // would otherwise reset focus to <body>.
    const focusTarget = document.querySelector('[data-inquiry-form] [aria-invalid="true"], #greshka-recaptcha')
        || document.querySelector('[data-form-success]');
    if (focusTarget) {
        const apply = () => setTimeout(() => {
            focusTarget.focus({ preventScroll: true });
            focusTarget.scrollIntoView({ block: 'center', behavior: 'instant' });
        }, 50);
        if (document.readyState === 'complete') apply();
        else window.addEventListener('load', apply, { once: true });
    }

    document.querySelectorAll('[data-recaptcha-challenge]').forEach(async (box) => {
        const grecaptcha = await recaptchaReady(15000);
        if (grecaptcha) grecaptcha.render(box, { sitekey: box.dataset.sitekey });
    });

    document.querySelectorAll('[data-inquiry-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }
            setBusy(form, true);

            const siteKey = form.dataset.recaptchaV3;
            const tokenField = form.querySelector('[data-recaptcha-token]');
            if (!siteKey || !tokenField) return;

            event.preventDefault();
            tokenField.value = await invisibleToken(siteKey);
            // form.submit() does not fire "submit" again, so this runs once.
            form.submit();
        });

        // Re-enable if the page is restored from the back/forward cache.
        window.addEventListener('pageshow', () => setBusy(form, false));
    });
}
