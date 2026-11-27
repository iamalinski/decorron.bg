import { initMenu } from './modules/menu';
import { initLightbox } from './modules/lightbox';
import { initForms } from './modules/form';
import { initConsent } from './modules/consent';
import { initFilterNav } from './modules/filter-nav';
import { initVideos } from './modules/video';
import { initReveal } from './modules/reveal';

initReveal();
initMenu();
initLightbox();
initForms();
initConsent();
initFilterNav();
initVideos();

// Light smooth scrolling (GSAP ScrollSmoother) only on desktop with a fine pointer,
// when enabled and motion is allowed. GSAP is not loaded at all elsewhere.
const html = document.documentElement;
const wantsSmoother = html.dataset.smooth === '1'
    && html.classList.contains('motion-ok')
    && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

// Home page hero overlap (GSAP ScrollTrigger) also runs on touch devices when motion is allowed.
const wantsHeroOverlap = html.classList.contains('motion-ok') && document.querySelector('.section--over-hero');

const onLoad = (callback) => {
    if (document.readyState === 'complete') callback();
    else window.addEventListener('load', callback, { once: true });
};

if (wantsSmoother) {
    onLoad(() => import('./modules/motion').then(({ initMotion }) => initMotion()).catch(() => {}));
} else if (wantsHeroOverlap) {
    onLoad(() => import('./modules/hero-overlap').then(({ initHeroOverlap }) => initHeroOverlap()).catch(() => {}));
}
