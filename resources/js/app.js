import { initMenu } from './modules/menu';
import { initLightbox } from './modules/lightbox';
import { initForms } from './modules/form';
import { initConsent } from './modules/consent';
import { initFilterNav } from './modules/filter-nav';
import { initVideos } from './modules/video';

initMenu();
initLightbox();
initForms();
initConsent();
initFilterNav();
initVideos();

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reducedMotion && document.querySelector('[data-reveal], [data-draw]')) {
    import('./modules/motion')
        .then(({ initMotion }) => initMotion())
        .catch(() => {
            // If animations fail to load, never leave content hidden.
            document.documentElement.classList.remove('motion-ok');
        });
} else {
    document.documentElement.classList.remove('motion-ok');
}
