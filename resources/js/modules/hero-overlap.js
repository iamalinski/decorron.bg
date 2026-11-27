import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Home page: the hero stays in place while the next section (.section--over-hero) slides up over it.
 * As it is covered, the hero text shrinks and fades almost completely.
 * Loaded on demand from app.js, and only when motion is allowed.
 * When ScrollSmoother is used it must be created first (motion.js calls this afterwards),
 * and this is called again once ScrollSmoother is turned off, to pin against the window instead.
 */
let timeline = null;

export function initHeroOverlap() {
    const hero = document.querySelector('.hero');
    const content = hero?.querySelector('.hero__content');
    if (!hero || !content || !document.querySelector('.section--over-hero')) return;

    // Undo a previous set-up (its pin and the styles it left on the content).
    if (timeline) {
        timeline.scrollTrigger?.kill(true);
        timeline.kill();
        gsap.set(content, { clearProps: 'transform,opacity' });
    }

    // Mobile browsers resize the viewport when the address bar shows or hides; don't recalculate on that.
    ScrollTrigger.config({ ignoreMobileResize: true });

    timeline = gsap.timeline({
        scrollTrigger: {
            trigger: hero,
            // The hero starts right below the fixed header, so pin it from the very first pixel of scrolling.
            start: 0,
            // Covered once the visitor has scrolled one hero height.
            end: () => `+=${hero.offsetHeight}`,
            pin: true,
            pinSpacing: false,
            scrub: true,
            invalidateOnRefresh: true,
        },
    }).to(content, { scale: 0.84, opacity: 0.05, ease: 'none' });
}
