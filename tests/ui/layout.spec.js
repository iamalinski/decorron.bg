import { test, expect } from '@playwright/test';
import { TEMPLATES, VIEWPORTS, auditLayout, installClsObserver, scrollThrough, watchPage } from './helpers.js';

/**
 * Checks 1, 2, 3, 5, 6, 7, 13, 14 and 15 for every template at every viewport,
 * plus the mobile menu in its open state.
 */
for (const vp of VIEWPORTS) {
    const label = `${vp.width}×${vp.height}${vp.landscape ? ' landscape' : ''}`;
    const mobile = vp.width < 768;

    test.describe(`layout @ ${label}`, () => {
        test.use({ viewport: { width: vp.width, height: vp.height }, reducedMotion: 'reduce', hasTouch: mobile, isMobile: mobile && !vp.landscape });

        for (const tpl of TEMPLATES) {
            test(`${tpl.name}`, async ({ page }) => {
                const problems = watchPage(page, { allowStatus: tpl.status ? [tpl.status] : [] });
                await installClsObserver(page);

                const response = await page.goto(tpl.path, { waitUntil: 'networkidle' });
                expect(response.status()).toBe(tpl.status || 200);
                await page.evaluate(() => document.fonts.ready);
                await scrollThrough(page);

                const cls = await page.evaluate(() => window.__cls);
                expect.soft(cls, `CLS ${cls.toFixed(3)}: ${JSON.stringify(await page.evaluate(() => window.__shifts))}`).toBeLessThan(0.1);

                const layout = await auditLayout(page, { mobile });
                expect.soft(layout, 'layout problems').toEqual([]);

                // Mobile menu open state
                const toggle = page.locator('[data-menu-open]');
                if (await toggle.isVisible()) {
                    await toggle.click();
                    await expect(page.locator('#mobilno-menyu')).toBeVisible();
                    const menuProblems = await page.evaluate((vw) => {
                        const out = [];
                        if (document.documentElement.scrollWidth > vw) out.push('Horizontal overflow with menu open');
                        const dialog = document.querySelector('#mobilno-menyu');
                        for (const el of dialog.querySelectorAll('a, button')) {
                            const r = el.getBoundingClientRect();
                            if (r.right > vw + 1) out.push(`Menu item past edge: ${el.textContent.trim()}`);
                            if (r.height < 44) out.push(`Menu tap target too small: ${el.textContent.trim()}`);
                        }
                        return out;
                    }, vp.width);
                    expect.soft(menuProblems).toEqual([]);
                    await page.keyboard.press('Escape');
                    await expect(page.locator('#mobilno-menyu')).toBeHidden();
                }

                expect.soft(problems, 'console / network problems').toEqual([]);
            });
        }
    });
}
