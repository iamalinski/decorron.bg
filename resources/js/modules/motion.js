import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { ScrollSmoother } from 'gsap/ScrollSmoother';
import { initHeroOverlap } from './hero-overlap';

gsap.registerPlugin(ScrollTrigger, ScrollSmoother);

/**
 * Light smooth scrolling (GSAP ScrollSmoother) for desktop devices with a fine pointer,
 * followed by the scroll effects that need it to exist first (the home hero overlap).
 * Loaded on demand from app.js; reveal animations live in reveal.js (CSS transitions).
 */
export function initMotion() {
    initSmoother();
    initHeroOverlap();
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
        smooth: 1.2,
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
        window.setTimeout(() => focusTarget(target), 1400);
    });

    // Position of an element in the document, independent of the current smoothing state.
    // Layout position (ignores transforms such as reveal animations still in progress).
    const documentTop = (el) => {
        let y = 0;
        for (let node = el; node; node = node.offsetParent) y += node.offsetTop;
        return y;
    };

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
        initHeroOverlap();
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
