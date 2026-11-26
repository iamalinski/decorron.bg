/**
 * Locks page scroll without a layout jump (compensates for the scrollbar width).
 */
let locks = 0;

export function lockScroll() {
    locks += 1;
    if (locks > 1) return;

    const html = document.documentElement;
    const scrollbar = window.innerWidth - html.clientWidth;
    if (scrollbar > 0) {
        document.body.style.paddingRight = `${scrollbar}px`;
        const header = document.querySelector('[data-header]');
        if (header) header.style.paddingRight = `${scrollbar}px`;
    }
    html.classList.add('is-locked');
    window.dispatchEvent(new CustomEvent('decorron:scroll-lock', { detail: { locked: true } }));
}

export function unlockScroll() {
    locks = Math.max(0, locks - 1);
    if (locks > 0) return;

    document.documentElement.classList.remove('is-locked');
    document.body.style.paddingRight = '';
    const header = document.querySelector('[data-header]');
    if (header) header.style.paddingRight = '';
    window.dispatchEvent(new CustomEvent('decorron:scroll-lock', { detail: { locked: false } }));
}
