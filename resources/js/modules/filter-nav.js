/**
 * Hides the edge fade of a horizontally scrollable filter row once its end is reached,
 * and keeps the active item in view.
 */
export function initFilterNav() {
    document.querySelectorAll('[data-filter-nav]').forEach((nav) => {
        const area = nav.querySelector('[data-scroll-area]');
        if (!area) return;

        const update = () => {
            const atEnd = area.scrollLeft + area.clientWidth >= area.scrollWidth - 4;
            nav.classList.toggle('is-end', atEnd);
        };

        const active = area.querySelector('[aria-current="page"]');
        if (active && area.scrollWidth > area.clientWidth) {
            area.scrollLeft = Math.max(0, active.offsetLeft - 24);
        }

        area.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update, { passive: true });
        update();
    });
}
