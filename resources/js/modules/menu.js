import { lockScroll, unlockScroll } from './scroll-lock';
import { trapFocus } from './focus-trap';

/**
 * Mobile menu as a native modal <dialog>: focus is trapped by the browser,
 * Esc closes it and focus returns to the "Меню" button.
 */
export function initMenu() {
    const dialog = document.querySelector('[data-menu]');
    const opener = document.querySelector('[data-menu-open]');
    if (!dialog || !opener || typeof dialog.showModal !== 'function') return;

    trapFocus(dialog);

    const open = () => {
        dialog.showModal();
        opener.setAttribute('aria-expanded', 'true');
        lockScroll();
    };

    const close = () => {
        if (dialog.open) dialog.close();
    };

    dialog.addEventListener('close', () => {
        opener.setAttribute('aria-expanded', 'false');
        unlockScroll();
        opener.focus({ preventScroll: true });
    });

    opener.addEventListener('click', open);
    dialog.querySelector('[data-menu-close]')?.addEventListener('click', close);

    dialog.querySelectorAll('[data-menu-link]').forEach((link) => {
        link.addEventListener('click', () => {
            // Same-page anchors: close first so the page can scroll to the target.
            close();
        });
    });

    // Close if the viewport grows to desktop while open.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => {
        if (e.matches) close();
    });
}
