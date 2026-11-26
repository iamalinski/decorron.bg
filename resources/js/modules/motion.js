import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { ScrollSmoother } from 'gsap/ScrollSmoother';

gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

const EASE = 'power2.out';

/**
 * Calm, one-time reveal animations plus optional light smooth scrolling on desktop.
 * Only opacity, transform and clip-path are animated.
 */
export function initMotion() {
    const html = document.documentElement;
    if (!html.classList.contains('motion-ok')) return;

    initSmoother();
    initReveals();
    initDrawLines();
}

function initReveals() {
    const elements = gsap.utils.toArray('[data-reveal]');
    const viewportBottom = window.innerHeight;

    // Content already on screen appears right away with a short stagger.
    const inView = elements.filter((el) => el.getBoundingClientRect().top < viewportBottom);
    const later = elements.filter((el) => !inView.includes(el));

    reveal(inView, 0.06);

    ScrollTrigger.batch(later, {
        start: 'top 92%',
        once: true,
        onEnter: (batch) => reveal(batch, 0.08),
    });

    // Safety net: never leave anything hidden (e.g. print, anchor jumps, find-in-page).
    window.addEventListener('beforeprint', () => reveal(elements, 0));
    window.setTimeout(() => ScrollTrigger.refresh(), 400);
}

function reveal(batch, stagger) {
    if (!batch.length) return;
    batch.forEach((el) => {
        el.style.willChange = 'opacity, transform';
    });
    const images = batch.filter((el) => el.dataset.reveal === 'image');
    const texts = batch.filter((el) => el.dataset.reveal !== 'image');

    if (texts.length) {
        gsap.fromTo(texts, { opacity: 0, y: 16 }, {
            opacity: 1, y: 0, duration: 0.6, ease: EASE, stagger,
            onComplete: () => done(texts),
        });
    }
    if (images.length) {
        gsap.fromTo(images, { opacity: 0, clipPath: 'inset(0% 0% 8% 0%)' }, {
            opacity: 1, clipPath: 'inset(0% 0% 0% 0%)', duration: 0.8, ease: EASE, stagger,
            onComplete: () => done(images),
        });
    }
}

function done(elements) {
    elements.forEach((el) => {
        el.classList.add('is-revealed');
        gsap.set(el, { clearProps: 'opacity,transform,clipPath,willChange' });
    });
}

function initDrawLines() {
    gsap.utils.toArray('.ornament').forEach((svg) => {
        if (svg.getBoundingClientRect().width === 0) return;
        const paths = svg.querySelectorAll('[data-draw]');
        if (!paths.length) return;

        paths.forEach((path) => {
            const length = path.getTotalLength();
            gsap.set(path, { strokeDasharray: length, strokeDashoffset: length });
        });

        ScrollTrigger.create({
            trigger: svg,
            start: 'top 95%',
            once: true,
            onEnter: () => gsap.to(paths, { strokeDashoffset: 0, duration: 1.6, ease: 'power1.out', stagger: 0.15 }),
        });
    });
}

function initSmoother() {
    const html = document.documentElement;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (html.dataset.smooth !== '1' || !finePointer) return;

    const wrapper = document.getElementById('smooth-wrapper');
    const content = document.getElementById('smooth-content');
    if (!wrapper || !content) return;

    const smoother = ScrollSmoother.create({
        wrapper,
        content,
        smooth: 0.8,
        effects: false,
        smoothTouch: false,
        normalizeScroll: false,
    });
    html.classList.add('has-smoother');
    html.style.scrollBehavior = 'auto';

    const offset = () => {
        const header = document.querySelector('[data-header]');
        return (header ? header.offsetHeight : 72) + 16;
    };

    // Anchor links on the same page.
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href*="#"]');
        if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey) return;
        const url = new URL(link.href, window.location.href);
        if (url.pathname !== window.location.pathname || url.search !== window.location.search || !url.hash) return;
        const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
        if (!target || !active) return;
        event.preventDefault();
        history.pushState(null, '', url.hash);
        smoother.scrollTo(documentTop(target) - offset(), true);
        // Move focus once the smooth scroll has settled: ScrollSmoother re-centres
        // any focused element that is not yet in view, which would overshoot tall sections.
        window.setTimeout(() => focusTarget(target), 1000);
    });

    // Position of an element in the document, independent of the current smoothing state.
    const documentTop = (el) => el.getBoundingClientRect().top - Number(gsap.getProperty(content, 'y') || 0);

    // Initial hash (e.g. /#kontakti or after a form redirect).
    if (window.location.hash) {
        const target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
        if (target) {
            requestAnimationFrame(() => smoother.scrollTo(documentTop(target) - offset(), false));
        }
    }

    /**
     * Hands scrolling back to the browser. Used as soon as the visitor navigates
     * with the keyboard (Tab) or the browser needs a native scroll (find-in-page,
     * focus, scrollIntoView), so these never lag behind or misalign.
     */
    let active = true;
    const disable = (targetY) => {
        if (!active) return;
        active = false;
        const y = targetY ?? smoother.scrollTop();
        smoother.kill();
        html.classList.remove('has-smoother');
        html.style.scrollBehavior = 'auto';
        window.scrollTo({ top: y, behavior: 'instant' });
        html.style.scrollBehavior = '';
        ScrollTrigger.refresh();
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Tab') disable();
    }, true);

    wrapper.addEventListener('scroll', () => {
        if (!active || wrapper.scrollTop === 0) return;
        const y = smoother.scrollTop() + wrapper.scrollTop;
        wrapper.scrollTop = 0;
        disable(y);
    }, { passive: true });

    window.addEventListener('decorron:scroll-lock', (e) => active && smoother.paused(e.detail.locked));

    // Respect a later switch to reduced motion.
    window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', (e) => {
        if (e.matches) disable();
    });
}

function focusTarget(target) {
    if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
    target.focus({ preventScroll: true });
}
