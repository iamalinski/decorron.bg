import { lockScroll, unlockScroll } from './scroll-lock';
import { trapFocus } from './focus-trap';

/**
 * Accessible lightbox on a native modal <dialog>.
 * Arrow keys and buttons navigate, Esc closes, swipe works on touch,
 * focus returns to the opening link.
 */
export function initLightbox() {
    const dialog = document.querySelector('[data-lightbox]');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const img = dialog.querySelector('[data-lightbox-img]');
    const caption = dialog.querySelector('[data-lightbox-caption]');
    const count = dialog.querySelector('[data-lightbox-count]');
    const prevBtn = dialog.querySelector('[data-lightbox-prev]');
    const nextBtn = dialog.querySelector('[data-lightbox-next]');
    const stage = dialog.querySelector('[data-lightbox-stage]');

    trapFocus(dialog);

    let items = [];
    let index = 0;
    let opener = null;

    const show = (i) => {
        index = (i + items.length) % items.length;
        const item = items[index];
        img.src = item.href;
        img.alt = item.dataset.caption || '';
        img.removeAttribute('width');
        img.removeAttribute('height');
        caption.textContent = item.dataset.caption || '';
        count.textContent = `${index + 1} / ${items.length}`;
        const single = items.length < 2;
        prevBtn.hidden = single;
        nextBtn.hidden = single;
    };

    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const links = [...gallery.querySelectorAll('[data-lightbox-item]')].sort(
            (a, b) => Number(a.dataset.lightboxItem) - Number(b.dataset.lightboxItem),
        );
        links.forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                items = links;
                opener = link;
                show(Number(link.dataset.lightboxItem));
                dialog.showModal();
                lockScroll();
                dialog.querySelector('[data-lightbox-close]').focus();
            });
        });
    });

    prevBtn.addEventListener('click', () => show(index - 1));
    nextBtn.addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-lightbox-close]').addEventListener('click', () => dialog.close());

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') { event.preventDefault(); show(index + 1); }
        if (event.key === 'ArrowLeft') { event.preventDefault(); show(index - 1); }
    });

    dialog.addEventListener('close', () => {
        unlockScroll();
        opener?.focus({ preventScroll: true });
    });

    // Click on the dark area around the image closes.
    stage.addEventListener('click', (event) => {
        if (event.target === stage) dialog.close();
    });

    // Swipe
    let startX = null;
    let startY = null;
    stage.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse') return;
        startX = e.clientX;
        startY = e.clientY;
    });
    stage.addEventListener('pointerup', (e) => {
        if (startX === null) return;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        startX = null;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5 && items.length > 1) {
            show(dx < 0 ? index + 1 : index - 1);
        }
    });
}
