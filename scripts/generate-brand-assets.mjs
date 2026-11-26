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
@font-face{font-family:'Cormorant Garamond';font-weight:400;src:url(${font('cormorant-garamond-latin-400-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF}
@font-face{font-family:'Great Vibes';src:url(${font('great-vibes-cyrillic-400-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Great Vibes';src:url(${font('great-vibes-latin-400-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF}
@font-face{font-family:'Cormorant Garamond';font-weight:500;src:url(${font('cormorant-garamond-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-latin-500-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF,U+2000-206F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}`;

/** Monogram "D" with a fine arch, white on ink. */
const faviconSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
  <rect width="64" height="64" rx="14" fill="#212121"/>
  <path d="M21 16h10.5C42 16 48 22.6 48 32s-6 16-16.5 16H21z" fill="none" stroke="#F7F3EE" stroke-width="4.2" stroke-linejoin="round"/>
  <path d="M27 16v32" stroke="#F7F3EE" stroke-width="2" />
  <circle cx="51" cy="13" r="2.4" fill="#C9A87C"/>
</svg>`;
writeFileSync(`${pub}/favicon.svg`, faviconSvg);

const sprig = `<svg width="180" height="60" viewBox="0 0 180 60" fill="none" stroke="#A6917C" stroke-width="1.2" stroke-linecap="round">
  <path d="M4 30 C60 30 120 30 176 30"/>
  ${[30, 55, 80, 105, 130, 155].map((x, i) => `<ellipse cx="${x}" cy="${i % 2 ? 22 : 38}" rx="9" ry="4" transform="rotate(${i % 2 ? -25 : 25} ${x} ${i % 2 ? 22 : 38})"/>`).join('')}
</svg>`;

const ogHtml = `<!doctype html><html lang="bg"><head><meta charset="utf-8"><style>${fontFaces}
  body{margin:0}
  .og{width:1200px;height:630px;background:#f6f4ef;color:#3d3631;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;box-sizing:border-box;border:18px solid #fffdf9;outline:1px solid #e3dccf;outline-offset:-30px}
  .wordmark{font-family:'Cormorant Garamond';font-weight:400;font-size:118px;letter-spacing:.22em;margin-right:-.22em;line-height:1;text-transform:uppercase}
  .script{font-family:'Great Vibes';font-size:64px;color:#977f66;line-height:1.2}
  .sub{font-family:'Manrope';font-weight:500;font-size:22px;letter-spacing:.3em;text-transform:uppercase;color:#7a6550}
</style></head><body><div class="og">
  <div class="wordmark">Decorron</div><div class="script">моменти, които остават</div>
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
