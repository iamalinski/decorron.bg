/**
 * Slow, one-time reveals:
 *  - [data-reveal]        fade + gentle rise (or a soft wipe for images)
 *  - [data-split]         headings appear letter by letter
 *  - .ornament [data-draw] fine lines draw themselves once
 *
 * Driven by an IntersectionObserver and CSS transitions. Content already on screen
 * starts immediately. Without JS or with reduced motion nothing is hidden at all.
 */
const MAX_WORD_LENGTH = 16;
const MAX_STAGGER_INDEX = 42;

export function initReveal() {
    const html = document.documentElement;
    if (!html.classList.contains('motion-ok')) return;

    splitHeadings();

    const elements = [...document.querySelectorAll('[data-reveal], [data-split]')];
    const revealAll = () => elements.forEach((el) => el.classList.add('is-revealed'));

    if (!('IntersectionObserver' in window)) {
        revealAll();
        return;
    }

    let batch = [];
    let scheduled = false;
    const flush = () => {
        batch.forEach((el, i) => {
            el.style.transitionDelay = `${Math.min(i, 6) * 140}ms`;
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
    }, { rootMargin: '0px 0px -8% 0px' });

    elements.forEach((el) => observer.observe(el));

    // Never leave anything hidden for printing.
    window.addEventListener('beforeprint', revealAll);

    initDrawLines();
}

/**
 * Wraps each letter of plain-text headings in a span. The visible letters are
 * aria-hidden; an sr-only copy keeps the heading text intact for assistive tech.
 * Headings with very long words (which must be allowed to break) simply fade in.
 */
function splitHeadings() {
    const escape = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    document.querySelectorAll('[data-split]').forEach((heading) => {
        const text = heading.textContent.trim().replace(/\s+/g, ' ');
        const words = text.split(' ');

        if (!text || heading.children.length || words.some((w) => [...w].length > MAX_WORD_LENGTH)) {
            heading.removeAttribute('data-split');
            heading.setAttribute('data-reveal', '');
            return;
        }

        let index = 0;
        const letters = words
            .map((word) => `<span class="split-word">${[...word]
                .map((char) => `<span class="char" style="--i:${Math.min(index++, MAX_STAGGER_INDEX)}">${escape(char)}</span>`)
                .join('')}</span>`)
            .join(' ');

        heading.innerHTML = `<span class="sr-only">${escape(text)}</span><span aria-hidden="true">${letters}</span>`;
    });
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
                path.style.transition = `stroke-dashoffset 3.2s cubic-bezier(0.33, 1, 0.68, 1) ${i * 260}ms`;
                requestAnimationFrame(() => { path.style.strokeDashoffset = '0'; });
            });
        }
    });
    svgs.forEach((svg) => observer.observe(svg));
}
