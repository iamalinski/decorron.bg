/**
 * Progressive enhancement for the inquiry form. The form works as a normal POST
 * without JS; this only adds focus management and a loading state.
 */
export function initForms() {
    // After a server-side error, focus the first invalid field.
    const invalid = document.querySelector('[data-inquiry-form] [aria-invalid="true"]');
    if (invalid) {
        invalid.focus({ preventScroll: true });
        invalid.scrollIntoView({ block: 'center' });
    }

    // After success, move focus to the confirmation message.
    const success = document.querySelector('[data-form-success]');
    if (success) {
        success.focus({ preventScroll: true });
        success.scrollIntoView({ block: 'center' });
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
