import { test, expect } from '@playwright/test';
import { execSync } from 'node:child_process';
import { TEMPLATES } from './helpers.js';

function artisanCount(table) {
    return Number(execSync(`php artisan decorron:count ${table}`).toString().trim());
}

test.describe('keyboard UX', () => {
    for (const tpl of TEMPLATES.filter((t) => ['home', 'portfolio', 'product-short', 'contacts', 'project'].includes(t.name))) {
        test(`${tpl.name}: skip link, visible focus and logical order`, async ({ page }) => {
            await page.setViewportSize({ width: 1280, height: 800 });
            await page.goto(tpl.path, { waitUntil: 'networkidle' });

            await page.keyboard.press('Tab');
            const skip = page.locator('.skip-link');
            await expect(skip).toBeFocused();
            await expect(skip).toHaveText('Към съдържанието');
            const box = await skip.boundingBox();
            expect(box.y).toBeGreaterThanOrEqual(0);
            await page.keyboard.press('Enter');
            await expect(page.locator('main')).toBeFocused();

            let previous = null;
            for (let i = 0; i < 35; i++) {
                await page.keyboard.press('Tab');
                // Native smooth scrolling brings the focused element into view within ~0.5 s.
                await page.waitForFunction(() => {
                    const el = document.activeElement;
                    if (!el || el === document.body) return true;
                    const r = el.getBoundingClientRect();
                    return r.bottom > 0 && r.top < window.innerHeight;
                }, null, { timeout: 3000 }).catch(() => {});
                const info = await page.evaluate(() => {
                    const el = document.activeElement;
                    if (!el || el === document.body) return null;
                    const s = getComputedStyle(el);
                    const r = el.getBoundingClientRect();
                    const card = el.closest('.card');
                    const cardOutline = card ? getComputedStyle(card).outlineStyle : 'none';
                    return {
                        tag: el.tagName,
                        text: (el.textContent || el.getAttribute('aria-label') || '').trim().slice(0, 30),
                        visibleFocus: s.outlineStyle !== 'none' || s.boxShadow !== 'none' || cardOutline !== 'none',
                        inViewport: r.bottom > 0 && r.top < window.innerHeight && r.width > 0,
                        index: [...document.querySelectorAll('*')].indexOf(el),
                    };
                });
                if (!info) break;
                expect.soft(info.visibleFocus, `focus not visible on ${info.tag} "${info.text}"`).toBe(true);
                expect.soft(info.inViewport, `focused element off-screen: ${info.tag} "${info.text}"`).toBe(true);
                if (previous !== null) {
                    // ">=": a native date input keeps focus while moving through its day/month/year parts.
                    expect.soft(info.index, `focus order jumped backwards at "${info.tag} ${info.text}"`).toBeGreaterThanOrEqual(previous);
                }
                previous = info.index;
            }
        });
    }

    test('mobile menu traps focus, closes with Esc and restores focus', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });
        await page.goto('/kontakti', { waitUntil: 'networkidle' });
        const toggle = page.locator('[data-menu-open]');
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await toggle.focus();
        await page.keyboard.press('Enter');
        const menu = page.locator('#mobilno-menyu');
        await expect(menu).toBeVisible();
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');

        const htmlOverflow = await page.evaluate(() => getComputedStyle(document.body).overflow);
        expect(htmlOverflow).toBe('hidden');

        for (let i = 0; i < 25; i++) {
            await page.keyboard.press('Tab');
            const inside = await page.evaluate(() => document.querySelector('#mobilno-menyu').contains(document.activeElement));
            expect(inside).toBe(true);
        }
        await page.keyboard.press('Escape');
        await expect(menu).toBeHidden();
        await expect(toggle).toBeFocused();
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');

        // Tapping a link closes the menu and navigates.
        await toggle.click();
        await page.locator('#mobilno-menyu a', { hasText: 'Портфолио' }).click();
        await expect(page).toHaveURL(/\/portfolio$/);
    });

    test('lightbox: keyboard, focus trap, Esc and focus restore', async ({ page }) => {
        await page.setViewportSize({ width: 1280, height: 800 });
        await page.goto('/portfolio/parvi-rozhden-den-na-maria-v-pudreno-rozovo', { waitUntil: 'networkidle' });
        const opener = page.locator('[data-lightbox-item="1"]').first();
        await opener.focus();
        await page.keyboard.press('Enter');
        const box = page.locator('[data-lightbox]');
        await expect(box).toBeVisible();
        await expect(page.locator('[data-lightbox-count]')).toHaveText(/^2 \/ \d+$/);
        await page.keyboard.press('ArrowRight');
        await expect(page.locator('[data-lightbox-count]')).toHaveText(/^3 \/ \d+$/);
        await page.keyboard.press('ArrowLeft');
        await expect(page.locator('[data-lightbox-count]')).toHaveText(/^2 \/ \d+$/);
        for (let i = 0; i < 8; i++) {
            await page.keyboard.press('Tab');
            expect(await page.evaluate(() => document.querySelector('[data-lightbox]').contains(document.activeElement))).toBe(true);
        }
        const img = await page.locator('[data-lightbox-img]').evaluate((el) => ({ w: el.naturalWidth, alt: el.alt }));
        expect(img.w).toBeGreaterThan(100);
        expect(img.alt.length).toBeGreaterThan(3);
        // The photo fits the screen whatever its resolution, and no caption is shown.
        const rect = await page.locator('[data-lightbox-img]').boundingBox();
        expect(rect.y).toBeGreaterThanOrEqual(0);
        expect(rect.y + rect.height).toBeLessThanOrEqual(800);
        expect(rect.x + rect.width).toBeLessThanOrEqual(1280);
        await expect(page.locator('.lightbox__caption')).toHaveCount(0);
        await page.keyboard.press('Escape');
        await expect(box).toBeHidden();
        await expect(opener).toBeFocused();
    });

    test('lightbox: swipe on touch devices', async ({ browser }) => {
        const context = await browser.newContext({ viewport: { width: 390, height: 844 }, hasTouch: true, isMobile: true });
        const page = await context.newPage();
        await page.goto('/produkt/organichna-balonna-girlyanda', { waitUntil: 'networkidle' });
        await page.locator('.gallery__main').tap();
        await expect(page.locator('[data-lightbox]')).toBeVisible();
        await expect(page.locator('[data-lightbox-count]')).toHaveText(/^1 \/ 3$/);
        const stage = await page.locator('[data-lightbox-stage]').boundingBox();
        const cdp = await context.newCDPSession(page);
        const y = stage.y + stage.height / 2;
        await cdp.send('Input.dispatchTouchEvent', { type: 'touchStart', touchPoints: [{ x: stage.x + stage.width - 40, y }] });
        await cdp.send('Input.dispatchTouchEvent', { type: 'touchMove', touchPoints: [{ x: stage.x + 150, y }] });
        await cdp.send('Input.dispatchTouchEvent', { type: 'touchMove', touchPoints: [{ x: stage.x + 40, y }] });
        await cdp.send('Input.dispatchTouchEvent', { type: 'touchEnd', touchPoints: [] });
        await expect(page.locator('[data-lightbox-count]')).toHaveText(/^2 \/ 3$/);
        await context.close();
    });
});

test.describe('sticky header and anchors', () => {
    for (const reducedMotion of ['reduce', 'no-preference']) {
        test(`anchor targets are not hidden behind the header (${reducedMotion})`, async ({ browser }) => {
            const context = await browser.newContext({ reducedMotion, viewport: { width: 1440, height: 900 } });
            const page = await context.newPage();
            await page.goto('/', { waitUntil: 'networkidle' });

            for (const [label, id] of [['За нас', 'za-nas'], ['Контакти', 'kontakti']]) {
                await page.locator('.main-nav a', { hasText: label }).click();
                await page.waitForTimeout(1800);
                const pos = await page.evaluate((id) => {
                    const header = document.querySelector('[data-header]').getBoundingClientRect();
                    const target = document.getElementById(id).getBoundingClientRect();
                    return { headerBottom: header.bottom, targetTop: target.top };
                }, id);
                expect(pos.targetTop, `${id} below header`).toBeGreaterThanOrEqual(pos.headerBottom - 1);
                expect(pos.targetTop, `${id} near top`).toBeLessThan(250);
            }

            // Arriving on a URL with a hash.
            await page.goto('/kontakti#forma', { waitUntil: 'networkidle' });
            await page.waitForTimeout(800);
            const top = await page.evaluate(() => ({
                header: document.querySelector('[data-header]').getBoundingClientRect().bottom,
                target: document.getElementById('forma').getBoundingClientRect().top,
            }));
            expect(top.target).toBeGreaterThanOrEqual(top.header - 1);
            await context.close();
        });
    }

    test('keyboard scrolling works with smooth scrolling enabled', async ({ browser }) => {
        const context = await browser.newContext({ reducedMotion: 'no-preference', viewport: { width: 1440, height: 900 } });
        const page = await context.newPage();
        await page.goto('/', { waitUntil: 'networkidle' });
        // The home hero starts under the fixed (transparent) header, so click an empty spot below it.
        await page.locator('main').click({ position: { x: 5, y: 200 } });
        await page.keyboard.press('PageDown');
        await page.waitForTimeout(1200);
        const afterPageDown = await page.evaluate(() => window.scrollY);
        expect(afterPageDown).toBeGreaterThan(300);
        await page.keyboard.press('End');
        await page.waitForTimeout(1500);
        const footerVisible = await page.evaluate(() => document.querySelector('.site-footer').getBoundingClientRect().top < window.innerHeight);
        expect(footerVisible).toBe(true);
        await page.keyboard.press('Home');
        await page.waitForTimeout(1500);
        expect(await page.evaluate(() => window.scrollY)).toBeLessThan(5);
        await context.close();
    });
});

test.describe('inquiry form', () => {
    test.describe.configure({ mode: 'serial' });

    for (const javaScriptEnabled of [true, false]) {
        const mode = javaScriptEnabled ? 'with JS' : 'without JS';

        test(`empty submit shows Bulgarian errors and focuses the first field (${mode})`, async ({ browser }) => {
            const context = await browser.newContext({ javaScriptEnabled, viewport: { width: 390, height: 844 } });
            const page = await context.newPage();
            await page.goto('/kontakti');
            await page.locator('[data-inquiry-form] [type="submit"]').click();
            await page.waitForLoadState('networkidle');

            await expect(page.locator('#greshka-name')).toContainText('Моля, въведете вашето име.');
            await expect(page.locator('#greshka-phone')).toContainText('Моля, въведете телефон за връзка.');
            await expect(page.locator('#greshka-email')).toBeVisible();
            await expect(page.locator('#greshka-message')).toBeVisible();
            await expect(page.locator('#greshka-consent')).toContainText('политиката за поверителност');
            await expect(page.locator('#f-name')).toHaveAttribute('aria-describedby', /greshka-name/);
            if (javaScriptEnabled) {
                await expect(page.locator('#f-name')).toBeFocused();
            }
            await context.close();
        });

        test(`valid submission is stored (${mode})`, async ({ browser }) => {
            const inquiriesBefore = artisanCount('inquiries');

            const context = await browser.newContext({ javaScriptEnabled, viewport: { width: 1280, height: 900 } });
            const page = await context.newPage();
            await page.goto('/kontakti?produkt=organichna-balonna-girlyanda');
            await expect(page.locator('#f-product')).toHaveValue('Органична балонна гирлянда');

            await page.fill('#f-name', 'Тестово Запитване');
            await page.fill('#f-phone', '+359 888 111 222');
            await page.fill('#f-email', 'test@example.com');
            await page.selectOption('#f-event-type', 'Кръщене');
            await page.fill('#f-place', 'Велико Търново');
            await page.fill('#f-message', 'Автоматичен тест на формата за запитване. Моля, игнорирайте.');
            await page.locator('label[for="f-consent"]').click();
            await page.waitForTimeout(3500); // minimum time to submit
            await page.locator('[data-inquiry-form] [type="submit"]').click();
            await page.waitForLoadState('networkidle');

            await expect(page.locator('[data-form-success]')).toContainText('Благодарим ви, запитването е изпратено.');
            if (javaScriptEnabled) await expect(page.locator('[data-form-success]')).toBeFocused();

            // PRG: reloading must not submit again.
            await page.reload();
            expect(artisanCount('inquiries')).toBe(inquiriesBefore + 1);
            await context.close();
        });
    }

    test.afterAll(() => {
        // Remove the test inquiries and their queued mails so nothing is sent later.
        execSync('php artisan decorron:remove-test-inquiries test@example.com', { stdio: 'inherit' });
    });
});

test.describe('cookie consent', () => {
    // A first-time visitor: no stored choice.
    test.use({ storageState: { cookies: [], origins: [] } });

    test('Google Tag Manager loads only after the visitor accepts', async ({ page }) => {
        // Never send real hits from the test run.
        await page.route(/googletagmanager\.com|google-analytics\.com/, (route) => route.abort());
        await page.goto('/');

        const banner = page.locator('[data-consent]');
        await expect(banner).toBeVisible();
        await expect(page.locator('script[src*="googletagmanager.com/gtm.js"]')).toHaveCount(0);

        await banner.getByRole('button', { name: 'Приемам' }).click();
        await expect(banner).toBeHidden();
        await expect(page.locator('script[src*="googletagmanager.com/gtm.js"]')).toHaveCount(1);
        expect(await page.evaluate(() => window.dataLayer.some((entry) => entry.event === 'gtm.js'))).toBe(true);

        await page.reload();
        await expect(banner).toBeHidden();
    });

    test('rejecting keeps trackers off on later visits', async ({ page }) => {
        await page.route(/googletagmanager\.com|google-analytics\.com/, (route) => route.abort());
        await page.goto('/');
        await page.locator('[data-consent]').getByRole('button', { name: 'Отказвам' }).click();
        await page.reload();

        await expect(page.locator('[data-consent]')).toBeHidden();
        await expect(page.locator('script[src*="googletagmanager.com"]')).toHaveCount(0);
    });

    test('consent can be withdrawn from the footer and analytics cookies are removed', async ({ page, context }) => {
        await page.route(/googletagmanager\.com|google-analytics\.com/, (route) => route.abort());
        await page.goto('/');
        const banner = page.locator('[data-consent]');
        await banner.getByRole('button', { name: 'Приемам' }).click();
        // Stand-in for the cookie Google Analytics would set.
        await page.evaluate(() => { document.cookie = '_ga=GA1.1.123.456; path=/'; });

        await page.getByRole('button', { name: 'Настройки за бисквитки' }).click();
        await expect(banner).toBeVisible();
        await expect(banner.getByRole('button', { name: 'Приемам' })).toBeFocused();
        await Promise.all([page.waitForEvent('load'), banner.getByRole('button', { name: 'Отказвам' }).click()]);

        await expect(banner).toBeHidden();
        await expect(page.locator('script[src*="googletagmanager.com"]')).toHaveCount(0);
        expect((await context.cookies()).map((cookie) => cookie.name)).not.toContain('_ga');
    });
});
