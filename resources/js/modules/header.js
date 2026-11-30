/**
 * Header state:
 * - transparent at the very top of the page, white glass once the visitor scrolls (.is-scrolled);
 * - dark glass with light text while it is over a dark band (.surface-dark), so it never turns gray (.is-on-dark).
 * Smooth scrolling moves the page for a moment after the last scroll event, so the check keeps
 * running on animation frames for a short while.
 */
export function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    const darkBands = [...document.querySelectorAll('main .surface-dark, .site-footer.surface-dark')];

    const update = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 8);

        const probe = header.offsetHeight / 2;
        const onDark = darkBands.some((band) => {
            const rect = band.getBoundingClientRect();
            return rect.top <= probe && rect.bottom >= probe;
        });
        header.classList.toggle('is-on-dark', onDark);
    };

    let runUntil = 0;
    let running = false;
    const loop = () => {
        update();
        if (performance.now() < runUntil) requestAnimationFrame(loop);
        else running = false;
    };

    const onScroll = () => {
        runUntil = performance.now() + 1500;
        if (!running) {
            running = true;
            requestAnimationFrame(loop);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();
}
