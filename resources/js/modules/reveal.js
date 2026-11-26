/**
 * One-time reveal of [data-reveal] elements (fade + small rise, or a soft clip for
 * images) and a single draw of ornament lines, using CSS transitions triggered by an
 * IntersectionObserver. Content already on screen starts immediately.
 * Only opacity, transform and clip-path change. Without JS or with reduced motion
 * nothing is hidden in the first place.
 */
export function initReveal() {
    const html = document.documentElement;
    if (!html.classList.contains('motion-ok')) return;

    const elements = [...document.querySelectorAll('[data-reveal]')];
    const revealAll = () => elements.forEach((el) => el.classList.add('is-revealed'));

    if (!('IntersectionObserver' in window)) {
        revealAll();
        return;
    }

    let batch = [];
    let scheduled = false;
    const flush = () => {
        batch.forEach((el, i) => {
            el.style.transitionDelay = `${Math.min(i, 6) * 70}ms`;
            el.classList.add('is-revealed');
            el.addEventListener('transitionend', () => { el.style.transitionDelay = ''; }, { once: true });
        });
        batch = [];
        scheduled = false;
    };

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                batch.push(entry.target);
            }
        }
        if (batch.length && !scheduled) {
            scheduled = true;
            requestAnimationFrame(flush);
        }
    }, { rootMargin: '0px 0px -6% 0px' });

    elements.forEach((el) => observer.observe(el));

    // Never leave anything hidden for printing.
    window.addEventListener('beforeprint', revealAll);

    initDrawLines();
}

function initDrawLines() {
    const svgs = [...document.querySelectorAll('.ornament')].filter((svg) => svg.querySelector('[data-draw]') && svg.getBoundingClientRect().width > 0);
    if (!svgs.length) return;

    svgs.forEach((svg) => {
        svg.querySelectorAll('[data-draw]').forEach((path) => {
            const length = Math.ceil(path.getTotalLength());
            path.style.strokeDasharray = `${length}`;
            path.style.strokeDashoffset = `${length}`;
        });
    });

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            observer.unobserve(entry.target);
            entry.target.querySelectorAll('[data-draw]').forEach((path, i) => {
                path.style.transition = `stroke-dashoffset 1.6s cubic-bezier(0.33, 1, 0.68, 1) ${i * 150}ms`;
                requestAnimationFrame(() => { path.style.strokeDashoffset = '0'; });
            });
        }
    });
    svgs.forEach((svg) => observer.observe(svg));
}
