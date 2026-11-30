import { initMenu } from './modules/menu';
import { initLightbox } from './modules/lightbox';
import { initForms } from './modules/form';
import { initConsent } from './modules/consent';
import { initFilterNav } from './modules/filter-nav';
import { initVideos } from './modules/video';
import { initReveal } from './modules/reveal';
import { initHeader } from './modules/header';

initHeader();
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

if (wantsSmoother) {
    const start = () => import('./modules/motion').then(({ initMotion }) => initMotion()).catch(() => {});
    if (document.readyState === 'complete') start();
    else window.addEventListener('load', start, { once: true });
}
