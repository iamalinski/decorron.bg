import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
import { CYRILLIC, TEMPLATES, hiddenContent, scrollThrough, watchPage } from './helpers.js';

test.describe('fonts, accessibility and SEO', () => {
    for (const tpl of TEMPLATES) {
        for (const vp of [{ width: 390, height: 844 }, { width: 1440, height: 900 }]) {
            test(`${tpl.name} @ ${vp.width}`, async ({ page }) => {
                await page.setViewportSize(vp);
                const problems = watchPage(page, { allowStatus: tpl.status ? [tpl.status] : [] });
                await page.goto(tpl.path, { waitUntil: 'networkidle' });
                await scrollThrough(page);
                await page.evaluate(() => document.fonts.ready);

                // 4. Brand fonts loaded for every family/weight/style in use, incl. Cyrillic.
                const fontReport = await page.evaluate((alphabet) => {
                    // Collect the text rendered in every family/weight/style combination.
                    const used = new Map();
                    for (const el of document.querySelectorAll('body *')) {
                        const own = [...el.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join('').trim();
                        if (!own) continue;
                        if (el.closest('dialog:not([open]), [hidden], svg, script, style')) continue;
                        const s = getComputedStyle(el);
                        if (s.display === 'none') continue;
                        const family = s.fontFamily.split(',')[0].replace(/["']/g, '').trim();
                        const key = `${s.fontStyle}|${s.fontWeight}|${family}`;
                        used.set(key, (used.get(key) || '') + own);
                    }
                    const missing = [];
                    const shipped = { Manrope: ['400', '500'], 'Cormorant Garamond': ['400', '500'], 'Great Vibes': ['400'] };
                    for (const [key, text] of used) {
                        const [style, weight, family] = key.split('|');
                        if (!shipped[family]) { missing.push(`Unexpected font family: ${family}`); continue; }
                        if (!shipped[family].includes(weight)) missing.push(`Weight ${weight} not shipped for ${family}`);
                        // Every character actually rendered must come from the brand font (no fallback letters).
                        const chars = [...new Set(text.replace(/\s/g, ''))].join('');
                        if (!document.fonts.check(`${style} ${weight} 16px "${family}"`, chars)) missing.push(`Not loaded for rendered text: ${key}`);
                        // If Cyrillic is rendered, the full Bulgarian alphabet must be covered by the loaded face.
                        if (/[Ѐ-ӿ]/.test(text) && !document.fonts.check(`${style} ${weight} 16px "${family}"`, alphabet)) {
                            missing.push(`Bulgarian alphabet not covered: ${key}`);
                        }
                    }
                    const loaded = [...document.fonts].filter((f) => f.status === 'loaded').map((f) => `${f.family} ${f.weight}`);
                    return { missing, loaded };
                }, CYRILLIC);
                expect.soft(fontReport.missing, 'font problems').toEqual([]);
                expect.soft(fontReport.loaded.some((f) => f.includes('Manrope'))).toBe(true);

                // 8. axe-core: no serious or critical violations.
                const axe = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'best-practice']).analyze();
                const serious = axe.violations
                    .filter((v) => ['serious', 'critical'].includes(v.impact))
                    .map((v) => `${v.id}: ${v.help} → ${v.nodes.slice(0, 3).map((n) => n.target.join(' ')).join(' | ')}`);
                expect.soft(serious, 'axe serious/critical violations').toEqual([]);

                // SEO basics in the rendered page.
                const seo = await page.evaluate(() => ({
                    lang: document.documentElement.lang,
                    h1: document.querySelectorAll('h1').length,
                    title: document.title,
                    description: document.querySelector('meta[name="description"]')?.content || '',
                    canonical: document.querySelector('link[rel="canonical"]')?.href || '',
                    og: ['og:title', 'og:description', 'og:image', 'og:url', 'og:type', 'og:site_name'].every((p) => document.querySelector(`meta[property="${p}"]`)),
                    jsonLd: [...document.querySelectorAll('script[type="application/ld+json"]')].map((s) => { try { JSON.parse(s.textContent); return true; } catch { return false; } }),
                    headingOrder: [...document.querySelectorAll('h1, h2, h3, h4, h5, h6')].map((h) => Number(h.tagName[1])),
                }));
                expect(seo.lang).toBe('bg');
                expect(seo.h1).toBe(1);
                expect(seo.title).toMatch(/Decorron$/);
                expect(seo.description.length).toBeGreaterThan(50);
                expect(seo.canonical).toMatch(/^https:\/\/decorron\.bg\//);
                expect(seo.og).toBe(true);
                expect(seo.jsonLd).toEqual([true]);
                for (let i = 1; i < seo.headingOrder.length; i++) {
                    expect.soft(seo.headingOrder[i] - seo.headingOrder[i - 1], `heading jump at ${i}: ${seo.headingOrder.join(',')}`).toBeLessThanOrEqual(1);
                }

                expect.soft(problems, 'console / network problems').toEqual([]);
            });
        }
    }
});

test.describe('motion safety', () => {
    for (const tpl of TEMPLATES.filter((t) => ['home', 'catalogue', 'product-short', 'project'].includes(t.name))) {
        test(`${tpl.name}: reduced motion shows everything immediately`, async ({ browser }) => {
            const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 1280, height: 800 } });
            const page = await context.newPage();
            await page.goto(tpl.path, { waitUntil: 'domcontentloaded' });
            expect(await hiddenContent(page)).toEqual([]);
            await context.close();
        });

        test(`${tpl.name}: without JavaScript everything is visible and navigation works`, async ({ browser }) => {
            const context = await browser.newContext({ javaScriptEnabled: false, viewport: { width: 390, height: 844 } });
            const page = await context.newPage();
            await page.goto(tpl.path);
            expect(await hiddenContent(page)).toEqual([]);
            // The "Меню" fallback link leads to the footer navigation.
            await expect(page.locator('.menu-nojs')).toBeVisible();
            await page.locator('.menu-nojs').click();
            await expect(page).toHaveURL(/#navigatsia-dolu$/);
            await page.locator('#navigatsia-dolu a', { hasText: 'Портфолио' }).click();
            await expect(page).toHaveURL(/\/portfolio$/);
            await context.close();
        });

        test(`${tpl.name}: with motion, content is revealed after scrolling`, async ({ browser }) => {
            const context = await browser.newContext({ reducedMotion: 'no-preference', viewport: { width: 1440, height: 900 } });
            const page = await context.newPage();
            const problems = watchPage(page);
            await page.goto(tpl.path, { waitUntil: 'networkidle' });
            // Above-the-fold content must not wait for scrolling.
            await page.waitForTimeout(3500);
            const firstScreenHidden = await page.evaluate(() => [...document.querySelectorAll('[data-reveal]')]
                .filter((el) => el.getBoundingClientRect().top < window.innerHeight && Number(getComputedStyle(el).opacity) < 0.99).length);
            expect(firstScreenHidden).toBe(0);

            for (let i = 0; i < 40; i++) {
                await page.mouse.wheel(0, 600);
                await page.waitForTimeout(50);
            }
            await page.waitForTimeout(4500);
            expect(await hiddenContent(page)).toEqual([]);
            expect(problems).toEqual([]);
            await context.close();
        });
    }
});

test.describe('screenshots for visual review', () => {
    for (const width of [375, 768, 1440]) {
        for (const tpl of TEMPLATES) {
            test(`${tpl.name} @ ${width}`, async ({ browser }) => {
                const context = await browser.newContext({ reducedMotion: 'reduce', viewport: { width, height: 900 } });
                const page = await context.newPage();
                await page.goto(tpl.path, { waitUntil: 'networkidle' });
                await page.evaluate(() => document.fonts.ready);
                await scrollThrough(page);
                await page.screenshot({ path: `tests/screenshots/${tpl.name}-${width}.png`, fullPage: true });
                await context.close();
            });
        }
    }
});
