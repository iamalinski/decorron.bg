/**
 * Generates the favicon set and the default branded social sharing image.
 * Output: public/favicon.svg, public/favicon.ico, public/favicon-32.png, public/favicon-48.png,
 *         public/apple-touch-icon.png, public/icon-192.png, public/icon-512.png,
 *         public/images/og-default.jpg
 *
 * Run: node scripts/generate-brand-assets.mjs
 */
import { chromium } from '@playwright/test';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const pub = resolve('public');
mkdirSync(`${pub}/images`, { recursive: true });

const INK = '#212121';
const WHITE = '#ffffff';

const font = (file) => `data:font/woff2;base64,${readFileSync(`${pub}/fonts/${file}`).toString('base64')}`;
const fontFaces = `
@font-face{font-family:'Bad Script';src:url(${font('bad-script-cyrillic-400-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Bad Script';src:url(${font('bad-script-latin-400-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF}
@font-face{font-family:'Cormorant Garamond';font-weight:500;src:url(${font('cormorant-garamond-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}
@font-face{font-family:'Cormorant Garamond';font-weight:500;src:url(${font('cormorant-garamond-latin-500-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF,U+2000-206F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-latin-500-normal.woff2')}) format('woff2');unicode-range:U+0000-00FF,U+2000-206F}
@font-face{font-family:'Manrope';font-weight:500;src:url(${font('manrope-cyrillic-500-normal.woff2')}) format('woff2');unicode-range:U+0400-045F}`;

/** Brand logo (resources/brand/decorron-logo.svg): its paths, recoloured per use. */
const logoPaths = [...readFileSync(resolve('resources/brand/decorron-logo.svg'), 'utf8').matchAll(/<path[^>]*\/>/g)]
    .map(([path]) => path.replace(/ (id|class)="[^"]*"/g, ''));

/** The full logo, optionally thickened with a stroke so it stays legible when small. */
const logoGroup = (color, stroke = 0) =>
    `<g fill="${color}"${stroke ? ` stroke="${color}" stroke-width="${stroke}" stroke-linejoin="round"` : ''}>${logoPaths.join('')}</g>`;
const logoSvg = (color, width) =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1177 624" width="${width}">${logoGroup(color)}</svg>`;

/**
 * Favicon: the full logo in white on a charcoal rounded tile. The logo is 1177 × 624,
 * so the square tile is 1237 wide and the logo sits on its vertical centre.
 * Smaller renders get a heavier stroke so the hairline letters survive downscaling.
 */
const TILE = 1237;
const faviconSvg = (stroke) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="-30 ${312 - TILE / 2} ${TILE} ${TILE}">
  <rect x="-30" y="${312 - TILE / 2}" width="${TILE}" height="${TILE}" rx="260" fill="${INK}"/>
  ${logoGroup(WHITE, stroke)}
</svg>`;
writeFileSync(`${pub}/favicon.svg`, faviconSvg(14));

/** Outline balloon taken from the logo (arc, highlight, knot and string), used as decoration. */
const balloon = [logoPaths[5], logoPaths[6], logoPaths[10], logoPaths[11]].join('');
const balloonSvg = (color, size, stroke = 6) =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="340 -20 500 660" width="${size}"><g fill="${color}" stroke="${color}" stroke-width="${stroke}" stroke-linejoin="round">${balloon}</g></svg>`;

/** The same light marble and speckle texture as the home page hero. */
const texture = {
    speckle: `url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240'%3E%3Cfilter id='s'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 .45 0 0 0 0 .44 0 0 0 0 .42 0 0 0 .05 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23s)'/%3E%3C/svg%3E")`,
    marble: `url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1600' height='1000' preserveAspectRatio='xMidYMid slice'%3E%3Cfilter id='m' x='0' y='0' width='100%25' height='100%25'%3E%3CfeTurbulence type='turbulence' baseFrequency='.0022 .0055' numOctaves='6' seed='7'/%3E%3CfeColorMatrix values='0 0 0 0 .56 0 0 0 0 .55 0 0 0 0 .53 -3.2 0 0 0 .36'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23m)'/%3E%3C/svg%3E")`,
};

const services = ['Рождени дни', 'Кръщенета', 'Сватби', 'Корпоративни събития'];

const ogHtml = `<!doctype html><html lang="bg"><head><meta charset="utf-8"><style>${fontFaces}
  *{box-sizing:border-box}
  body{margin:0}
  .og{position:relative;width:1200px;height:630px;overflow:hidden;background:${WHITE};color:${INK};font-family:'Manrope'}
  .og::before{content:'';position:absolute;inset:0;background-image:${texture.speckle},${texture.marble};background-size:240px 240px,cover;
    -webkit-mask-image:radial-gradient(ellipse 58% 60% at 50% 42%,rgba(0,0,0,.25) 0%,#000 78%)}
  .frame{position:absolute;inset:26px 26px 124px;border:1px solid rgba(33,33,33,.14);border-radius:4px}
  .b{position:absolute;opacity:.55}
  .b1{left:58px;top:70px;transform:rotate(-14deg)}
  .b2{left:150px;top:228px;transform:rotate(8deg);opacity:.35}
  .b3{right:64px;top:52px;transform:rotate(12deg)}
  .b4{right:170px;top:250px;transform:rotate(-6deg);opacity:.35}
  .main{position:absolute;inset:0 0 98px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding-top:6px}
  .logo svg{display:block}
  .script{font-family:'Bad Script';font-size:42px;color:#5f5b55;line-height:1.15;margin-top:-4px}
  .kicker{display:flex;align-items:center;gap:18px;margin-top:12px;font-size:17px;letter-spacing:.32em;text-transform:uppercase;color:#4a4743}
  .kicker::before,.kicker::after{content:'';width:46px;height:1px;background:rgba(33,33,33,.35)}
  .band{position:absolute;left:0;right:0;bottom:0;height:98px;background:${INK};color:${WHITE};display:flex;align-items:center;justify-content:center;padding:0 56px}
  .services{display:flex;align-items:center;gap:22px;white-space:nowrap;font-size:17px;letter-spacing:.2em;text-transform:uppercase}
  .services i{width:5px;height:5px;border-radius:50%;background:#cfcac2;display:block}
</style></head><body><div class="og">
  <div class="frame"></div>
  <div class="b b1">${balloonSvg('#b9b3aa', 92)}</div>
  <div class="b b2">${balloonSvg('#b9b3aa', 58, 8)}</div>
  <div class="b b3">${balloonSvg('#b9b3aa', 104)}</div>
  <div class="b b4">${balloonSvg('#b9b3aa', 62, 8)}</div>
  <div class="main">
    <div class="logo">${logoSvg(INK, 560)}</div>
    <div class="script">моменти, които остават</div>
    <div class="kicker">Декорация за събития</div>
  </div>
  <div class="band">
    <div class="services">${services.join('<i></i>')}</div>
  </div>
</div></body></html>`;

const browser = await chromium.launch();
const page = await browser.newPage();

await page.setViewportSize({ width: 1200, height: 630 });
await page.setContent(ogHtml);
await page.evaluate(() => document.fonts.ready);
await page.screenshot({ path: `${pub}/images/og-default.jpg`, type: 'jpeg', quality: 90 });

/** Renders the favicon at a size; small sizes get a heavier stroke and are transparent outside the tile. */
const renderIcon = async (size) => {
    const stroke = size <= 16 ? 46 : size <= 32 ? 34 : size <= 48 ? 26 : 10;
    await page.setViewportSize({ width: size, height: size });
    await page.setContent(`<html><body style="margin:0;background:transparent">${faviconSvg(stroke).replace('<svg ', `<svg width="${size}" height="${size}" style="display:block" `)}</body></html>`);
    return page.screenshot({ omitBackground: true });
};

/** Apple touch icons are shown without transparency, so that one fills the whole square. */
const renderTouchIcon = async (size) => {
    await page.setViewportSize({ width: size, height: size });
    await page.setContent(`<html><body style="margin:0;background:${INK}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="-130 -${(1437 - 624) / 2} 1437 1437" width="${size}" height="${size}" style="display:block">${logoGroup(WHITE, 10)}</svg></body></html>`);
    return page.screenshot();
};

const icoImages = [];
for (const size of [16, 32, 48]) {
    const png = await renderIcon(size);
    icoImages.push({ size, png });
    if (size !== 16) writeFileSync(`${pub}/favicon-${size}.png`, png);
}
writeFileSync(`${pub}/icon-192.png`, await renderIcon(192));
writeFileSync(`${pub}/icon-512.png`, await renderIcon(512));
writeFileSync(`${pub}/apple-touch-icon.png`, await renderTouchIcon(180));

/** favicon.ico with PNG-encoded 16, 32 and 48 px images. */
const header = Buffer.alloc(6 + 16 * icoImages.length);
header.writeUInt16LE(0, 0);
header.writeUInt16LE(1, 2);
header.writeUInt16LE(icoImages.length, 4);
let offset = header.length;
icoImages.forEach(({ size, png }, i) => {
    const entry = 6 + 16 * i;
    header.writeUInt8(size, entry);
    header.writeUInt8(size, entry + 1);
    header.writeUInt16LE(1, entry + 4);
    header.writeUInt16LE(32, entry + 6);
    header.writeUInt32LE(png.length, entry + 8);
    header.writeUInt32LE(offset, entry + 12);
    offset += png.length;
});
writeFileSync(`${pub}/favicon.ico`, Buffer.concat([header, ...icoImages.map(({ png }) => png)]));

/** Email header logo: white on charcoal, 3× the 160 px it is shown at (email clients do not render SVG). */
await page.setViewportSize({ width: 480, height: 255 });
await page.setContent(`<html><body style="margin:0;background:${INK}">${logoSvg(WHITE, 480).replace("<svg ", "<svg style=\"display:block\" ")}</body></html>`);
await page.screenshot({ path: `${pub}/images/email-logo.png`, type: "png" });

await browser.close();
console.log('Brand assets generated.');
