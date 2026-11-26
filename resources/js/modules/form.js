/**
 * Progressive enhancement for the inquiry form. The form works as a normal POST
 * without JS; this only adds focus management and a loading state.
 */
export function initForms() {
    // After a server-side error focus the first invalid field; after success the
    // confirmation. Runs after "load" because the browser's own #fragment handling
    // would otherwise reset focus to <body>.
    const focusTarget = document.querySelector('[data-inquiry-form] [aria-invalid="true"]')
        || document.querySelector('[data-form-success]');
    if (focusTarget) {
        const apply = () => setTimeout(() => {
            focusTarget.focus({ preventScroll: true });
            focusTarget.scrollIntoView({ block: 'center', behavior: 'instant' });
        }, 50);
        if (document.readyState === 'complete') apply();
        else window.addEventListener('load', apply, { once: true });
    }

    document.querySelectorAll('[data-inquiry-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const button = form.querySelector('[data-submit]');
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            if (button) {
                button.setAttribute('aria-busy', 'true');
                button.setAttribute('aria-disabled', 'true');
                const label = button.querySelector('[data-submit-label]');
                if (label) label.textContent = 'Изпращане…';
            }
        });

        // Re-enable if the page is restored from the back/forward cache.
        window.addEventListener('pageshow', () => {
            form.dataset.submitting = '0';
            const button = form.querySelector('[data-submit]');
            if (button) {
                button.removeAttribute('aria-busy');
                button.removeAttribute('aria-disabled');
                const label = button.querySelector('[data-submit-label]');
                if (label) label.textContent = 'Изпрати запитването';
            }
        });
    });
}
