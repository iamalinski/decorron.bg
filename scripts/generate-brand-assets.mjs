/**
 * Generates the favicon set and the default branded social sharing image.
 * Output: public/favicon.svg, public/favicon-32.png, public/apple-touch-icon.png,
 *         public/icon-192.png, public/icon-512.png, public/images/og-default.jpg
 *
 * Run: node scripts/generate-brand-assets.mjs
 */
import { chromium } from '@playwright/test';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const pub = resolve('public');
mkdirSync(`${pub}/images`, { recursive: true });

const font = (file) => `data:font/woff2;base64,${readFileSync(`${pub}/fonts/${file}`).toString('base64')}`;
const fontFaces = `
@font-face{font-family:'Great Vibes';src:url(${font('great-vibes-cyrillic-400-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Great Vibes';src:url(${font('great-vibes-latin-400-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF}
@font-face{font-family:'Cormorant Garamond';font-weight:500;src:url(${font('cormorant-garamond-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-latin-500-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF,U+2000-206F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}`;

/** Brand logo (resources/brand/decorron-logo.svg): its paths, recoloured per use. */
const logoPaths = [...readFileSync(resolve('resources/brand/decorron-logo.svg'), 'utf8').matchAll(/<path[^>]*\/>/g)]
    .map(([path]) => path.replace(/ (id|class)="[^"]*"/g, ''));
const logoSvg = (color, width) =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1177 624" width="${width}" fill="${color}">${logoPaths.join('')}</svg>`;

/** Favicon: the logo's balloon (arc, knot and string) in white on the card's charcoal. */
const balloon = [logoPaths[5], logoPaths[6], logoPaths[10], logoPaths[11]].join('');
const faviconSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="261 -30 660 660">
  <rect x="261" y="-30" width="660" height="660" rx="140" fill="#212121"/>
  <g fill="#ffffff" stroke="#ffffff" stroke-width="16" stroke-linejoin="round">${balloon}</g>
</svg>`;
writeFileSync(`${pub}/favicon.svg`, faviconSvg);

const ogHtml = `<!doctype html><html lang="bg"><head><meta charset="utf-8"><style>${fontFaces}
  body{margin:0}
  .og{width:1200px;height:630px;background:#f6f5f2;color:#212121;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;box-sizing:border-box;border:18px solid #ffffff;outline:1px solid #e2dfd9;outline-offset:-30px}
  .logo svg{display:block}
  .script{font-family:'Great Vibes';font-size:52px;color:#66625c;line-height:1.2;margin-top:-6px}
  .sub{font-family:'Manrope';font-weight:500;font-size:20px;letter-spacing:.3em;text-transform:uppercase;color:#5b5752}
</style></head><body><div class="og">
  <div class="logo">${logoSvg('#212121', 600)}</div><div class="script">моменти, които остават</div>
  <div class="sub">Декорация за събития · Велико Търново</div>
</div></body></html>`;

const browser = await chromium.launch();
const page = await browser.newPage();

await page.setViewportSize({ width: 1200, height: 630 });
await page.setContent(ogHtml);
await page.evaluate(() => document.fonts.ready);
await page.screenshot({ path: `${pub}/images/og-default.jpg`, type: 'jpeg', quality: 88 });

for (const [name, size] of [['favicon-32.png', 32], ['apple-touch-icon.png', 180], ['icon-192.png', 192], ['icon-512.png', 512]]) {
    await page.setViewportSize({ width: size, height: size });
    await page.setContent(`<html><body style="margin:0;background:#212121">${faviconSvg.replace('<svg ', `<svg width="${size}" height="${size}" `)}</body></html>`);
    await page.screenshot({ path: `${pub}/${name}`, omitBackground: false });
}

await browser.close();
console.log('Brand assets generated.');
