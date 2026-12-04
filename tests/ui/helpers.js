/**
 * Shared constants and in-page audits for the Decorron UI suite.
 */
export const TEMPLATES = [
    { name: 'home', path: '/' },
    { name: 'product-long', path: '/produkt/test-dalag-produkt' },
    { name: 'product-short', path: '/produkt/balonen-buket-za-masa' },
    { name: 'portfolio', path: '/portfolio' },
    { name: 'project', path: '/portfolio/parvi-rozhden-den-na-maria-v-pudreno-rozovo' },
    { name: 'project-long', path: '/portfolio/test-dalag-proekt' },
    { name: 'contacts', path: '/kontakti' },
    { name: 'privacy', path: '/politika-za-poveritelnost' },
    { name: '404', path: '/tazi-stranitsa-ne-sashtestvuva', status: 404 },
];

export const VIEWPORTS = [
    { width: 320, height: 640 },
    { width: 360, height: 740 },
    { width: 375, height: 812 },
    { width: 390, height: 844 },
    { width: 414, height: 896 },
    { width: 768, height: 1024 },
    { width: 1024, height: 768 },
    { width: 1280, height: 800 },
    { width: 1440, height: 900 },
    { width: 1920, height: 1080 },
    { width: 844, height: 390, landscape: true },
];

export const CYRILLIC = 'АБВГДЕЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЬЮЯабвгдежзийклмнопрстуфхцчшщъьюя';

export const PRICE_PATTERN = /^(?:По запитване|(?:от )?\d{1,3}(?: \d{3})*(?:,\d{2})? €|\d{1,3}(?: \d{3})*(?:,\d{2})? – \d{1,3}(?: \d{3})*(?:,\d{2})? €)$/;

/**
 * Collects console messages, failed requests and HTTP errors for a page.
 */
export function watchPage(page, { allowStatus = [] } = {}) {
    const problems = [];
    page.on('console', (msg) => {
        // Chrome logs the intentional 404 document itself as a console error.
        const expected = allowStatus.length && /status of (\d+)/.test(msg.text()) && allowStatus.includes(Number(msg.text().match(/status of (\d+)/)[1])) && msg.location().url === page.url();
        if (['error', 'warning'].includes(msg.type()) && !expected) {
            problems.push(`console.${msg.type()}: ${msg.text()}`);
        }
    });
    page.on('pageerror', (err) => problems.push(`pageerror: ${err.message}`));
    page.on('requestfailed', (req) => {
        const failure = req.failure()?.errorText || '';
        // Aborted lazy images during navigation are not real failures.
        if (!/ERR_ABORTED/.test(failure)) problems.push(`requestfailed: ${req.url()} ${failure}`);
    });
    page.on('response', (res) => {
        const status = res.status();
        if (status >= 400 && !(res.request().isNavigationRequest() && allowStatus.includes(status))) {
            problems.push(`HTTP ${status}: ${res.url()}`);
        }
    });
    return problems;
}

/** Records layout shifts from the very start of the page. */
export async function installClsObserver(page) {
    await page.addInitScript(() => {
        window.__cls = 0;
        window.__shifts = [];
        try {
            new PerformanceObserver((list) => {
                for (const entry of list.getEntries()) {
                    if (!entry.hadRecentInput) {
                        window.__cls += entry.value;
                        window.__shifts.push({
                            value: entry.value,
                            sources: (entry.sources || []).map((s) => s.node && s.node.nodeName + '.' + (s.node.className || '')),
                        });
                    }
                }
            }).observe({ type: 'layout-shift', buffered: true });
        } catch {
            // not supported
        }
    });
}

/** Scrolls through the page so lazy images load, then returns to the top. */
export async function scrollThrough(page) {
    await page.evaluate(async () => {
        const step = Math.max(200, window.innerHeight * 0.8);
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            window.scrollTo({ top: y, behavior: 'instant' });
            await new Promise((r) => setTimeout(r, 40));
        }
        window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' });
        await new Promise((r) => setTimeout(r, 120));
        await Promise.all(
            [...document.images].filter((img) => !img.complete && img.loading !== 'lazy' || (!img.complete && img.getBoundingClientRect().width > 0))
                .map((img) => new Promise((r) => { img.addEventListener('load', r, { once: true }); img.addEventListener('error', r, { once: true }); setTimeout(r, 4000); })),
        );
        window.scrollTo({ top: 0, behavior: 'instant' });
        // Let scroll-driven transitions (header colours, reveals) settle so checks never see mid-fade colours.
        await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
        await Promise.race([
            Promise.all(document.getAnimations().filter((a) => a.effect?.getTiming().iterations !== Infinity).map((a) => a.finished.catch(() => {}))),
            new Promise((r) => setTimeout(r, 3000)),
        ]);
    });
}

/**
 * Runs the layout audits inside the page. Returns a list of human-readable problems.
 */
export async function auditLayout(page, { mobile }) {
    return page.evaluate(({ mobile, pricePattern }) => {
        const problems = [];
        const vw = window.innerWidth;
        const html = document.documentElement;
        const priceRe = new RegExp(pricePattern);

        const describe = (el) => {
            const id = el.id ? '#' + el.id : '';
            const cls = typeof el.className === 'string' && el.className ? '.' + el.className.trim().split(/\s+/).slice(0, 2).join('.') : '';
            const text = (el.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 40);
            return `<${el.tagName.toLowerCase()}${id}${cls}> "${text}"`;
        };

        const isHidden = (el) => {
            if (el.closest('[hidden], dialog:not([open]), .sr-only, .hp-field, .skip-link, template')) return true;
            const style = getComputedStyle(el);
            if (style.display === 'none' || style.visibility === 'hidden') return true;
            const r = el.getBoundingClientRect();
            return r.width === 0 && r.height === 0;
        };
        const isDecorative = (el) => Boolean(el.closest('[aria-hidden="true"], .ornament'));
        const inScrollArea = (el) => Boolean(el.closest('[data-scroll-area], .lightbox, textarea'));

        // 1. Horizontal overflow
        if (html.scrollWidth > vw) {
            problems.push(`Horizontal overflow: scrollWidth ${html.scrollWidth} > ${vw}`);
        }
        for (const el of document.body.querySelectorAll('*')) {
            if (isHidden(el) || isDecorative(el) || inScrollArea(el)) continue;
            const r = el.getBoundingClientRect();
            if (r.width === 0) continue;
            if (r.right > vw + 1 || r.left < -1) {
                // Ignore elements clipped by an overflow:hidden ancestor that itself fits.
                let clipped = false;
                for (let p = el.parentElement; p && p !== document.body; p = p.parentElement) {
                    const ps = getComputedStyle(p);
                    if (/(hidden|clip)/.test(ps.overflowX)) {
                        const pr = p.getBoundingClientRect();
                        if (pr.right <= vw + 1 && pr.left >= -1) { clipped = true; break; }
                    }
                }
                if (!clipped) problems.push(`Element past viewport edge (${Math.round(r.left)}..${Math.round(r.right)}): ${describe(el)}`);
            }
        }

        // 2. Clipped text
        const textElements = [...document.body.querySelectorAll('*')].filter((el) =>
            [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim().length > 0));
        for (const el of textElements) {
            if (isHidden(el)) continue;
            const s = getComputedStyle(el);
            const clipsX = /(hidden|clip)/.test(s.overflowX);
            const clipsY = /(hidden|clip)/.test(s.overflowY);
            const intentional = s.textOverflow === 'ellipsis' && (el.title || el.getAttribute('aria-label'));
            if (!intentional && ((clipsX && el.scrollWidth > el.clientWidth + 1) || (clipsY && el.scrollHeight > el.clientHeight + 1))) {
                problems.push(`Clipped text: ${describe(el)}`);
            }
            const r = el.getBoundingClientRect();
            for (let p = el.parentElement; p && p !== document.body; p = p.parentElement) {
                const ps = getComputedStyle(p);
                if (/(hidden|clip)/.test(ps.overflowX + ps.overflowY)) {
                    const pr = p.getBoundingClientRect();
                    if (r.left < pr.left - 1 || r.right > pr.right + 1 || r.top < pr.top - 1 || r.bottom > pr.bottom + 1) {
                        if (!p.matches('[data-scroll-area], .filter-nav__scroller')) {
                            problems.push(`Text cut off by ancestor ${describe(p)}: ${describe(el)}`);
                        }
                    }
                    break;
                }
            }
        }

        // 3. Unexpected scrollbars
        for (const el of document.body.querySelectorAll('*')) {
            if (isHidden(el)) continue;
            if (el.matches('textarea, [data-scroll-area], .lightbox, .lightbox *, .mobile-menu')) continue;
            const s = getComputedStyle(el);
            const scrollY = /(auto|scroll)/.test(s.overflowY) && el.scrollHeight > el.clientHeight + 1;
            const scrollX = /(auto|scroll)/.test(s.overflowX) && el.scrollWidth > el.clientWidth + 1;
            if (scrollX || scrollY) problems.push(`Unexpected scroll container: ${describe(el)}`);
        }

        // 5. Overlapping / covered interactive elements
        const interactive = [...document.querySelectorAll('a[href], button, input:not([type="hidden"]), select, textarea, summary')]
            .filter((el) => !isHidden(el) && !el.closest('.hp-field'));
        for (const el of interactive) {
            el.scrollIntoView({ block: 'center', inline: 'nearest', behavior: 'instant' });
            const r = el.getBoundingClientRect();
            if (r.width < 1 || r.height < 1) continue;
            // Pick the centre of the first line box (multi-line inline links).
            const rects = el.getClientRects();
            const box = rects.length ? rects[0] : r;
            const x = box.left + box.width / 2;
            const y = box.top + box.height / 2;
            if (x < 0 || y < 0 || x > vw || y > window.innerHeight) continue;
            const hit = document.elementFromPoint(x, y);
            if (!hit) continue;
            const ok = hit === el || el.contains(hit) || (el.labels && [...el.labels].some((l) => l.contains(hit)));
            if (!ok) problems.push(`Interactive element covered by ${describe(hit)}: ${describe(el)}`);
        }
        window.scrollTo({ top: 0, behavior: 'instant' });

        // Text overflowing its own box, and text overlapping other text.
        // Uses the rendered rectangles of the text itself (not element boxes).
        const runs = [];
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode: (n) => (n.textContent.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT),
        });
        for (let node = walker.nextNode(); node; node = walker.nextNode()) {
            const el = node.parentElement;
            if (!el || isHidden(el) || isDecorative(el) || el.closest('script, style, noscript, [data-scroll-area]')) continue;
            const range = document.createRange();
            range.selectNodeContents(node);
            const rects = [...range.getClientRects()].filter((r) => r.width > 1 && r.height > 1);
            // The nearest block-level box that should contain the text.
            let box = el;
            while (box && getComputedStyle(box).display === 'inline') box = box.parentElement;
            const br = box.getBoundingClientRect();
            const bs = getComputedStyle(box);
            for (const r of rects) {
                if (r.right > br.right + 2 + parseFloat(bs.paddingRight || 0) * 0 || r.left < br.left - 2) {
                    problems.push(`Text overflows its box: ${describe(box)}`);
                    break;
                }
            }
            rects.forEach((r) => runs.push({ el, r }));
        }
        for (let i = 0; i < runs.length; i++) {
            for (let j = i + 1; j < runs.length; j++) {
                const a = runs[i];
                const b = runs[j];
                if (a.el === b.el) continue;
                const ix = Math.min(a.r.right, b.r.right) - Math.max(a.r.left, b.r.left);
                const iy = Math.min(a.r.bottom, b.r.bottom) - Math.max(a.r.top, b.r.top);
                if (ix > 2 && iy > 4) problems.push(`Text overlaps text: ${describe(a.el)} × ${describe(b.el)}`);
            }
        }

        // 6. Tap targets on mobile
        if (mobile) {
            for (const el of interactive) {
                const s = getComputedStyle(el);
                if (s.display === 'inline' && el.closest('p, li, dd, label, blockquote, figcaption')) {
                    // Inline links inside running text are exempt (WCAG 2.5.8).
                    const parent = el.closest('p, li, dd, label, blockquote, figcaption');
                    if ((parent.textContent || '').trim().length > (el.textContent || '').trim().length + 3) continue;
                }
                if (el.matches('input[type="checkbox"]') && el.closest('label') && el.closest('label').getBoundingClientRect().height >= 44) continue;
                // Stretched card links: the whole card is the target.
                const target = el.matches('.card__link') ? el.closest('.card') : el;
                const r = target.getBoundingClientRect();
                if (r.height < 44 - 0.5 || r.width < 44 - 0.5) {
                    problems.push(`Tap target too small (${Math.round(r.width)}×${Math.round(r.height)}): ${describe(el)}`);
                }
            }
        }

        // 7b / 14. Images: alt, dimensions, sizing
        for (const img of document.querySelectorAll('main img, header img, footer img')) {
            if (img.closest('dialog')) continue;
            if (!img.hasAttribute('alt')) problems.push(`Image without alt: ${img.currentSrc || img.src}`);
            const hasDims = img.hasAttribute('width') && img.hasAttribute('height');
            const hasRatio = getComputedStyle(img).aspectRatio !== 'auto';
            if (!hasDims && !hasRatio) problems.push(`Image without width/height: ${img.src}`);
            const rendered = img.getBoundingClientRect().width * window.devicePixelRatio;
            // The blurred backdrop behind a photo uses the smallest variant on purpose; its sharpness does not matter.
            const isBackdrop = img.classList.contains('picture-backdrop');
            if (!isBackdrop && img.complete && img.naturalWidth > 0 && rendered > 0 && img.naturalWidth / rendered > 2.01) {
                problems.push(`Oversized image (${img.naturalWidth}px for ${Math.round(rendered)}px): ${img.currentSrc}`);
            }
        }

        // 15. Prices
        const text = document.body.innerText;
        if (/(^|[^\p{L}])(лв|BGN|лева)([^\p{L}]|$)/u.test(text)) problems.push('Page contains a price in leva');
        for (const el of document.querySelectorAll('.price')) {
            const value = el.textContent.trim();
            if (!priceRe.test(value)) problems.push(`Price not in euro format: "${value}"`);
        }

        return problems;
    }, { mobile, pricePattern: PRICE_PATTERN.source });
}

/** All [data-reveal] content must be fully visible. */
export async function hiddenContent(page) {
    return page.evaluate(() => [...document.querySelectorAll('[data-reveal], [data-split], [data-split] .char, main h1, main h2, main p')]
        .filter((el) => {
            const s = getComputedStyle(el);
            if (el.closest('[hidden], dialog:not([open]), .sr-only')) return false;
            return Number(s.opacity) < 0.99 || (s.transform !== 'none' && s.transform !== 'matrix(1, 0, 0, 1, 0, 0)');
        })
        .map((el) => `<${el.tagName.toLowerCase()}> ${(el.textContent || '').trim().slice(0, 40)}`));
}
