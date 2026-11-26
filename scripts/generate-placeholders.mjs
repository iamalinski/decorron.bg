/**
 * Generates neutral, on-brand placeholder photos for the demo content.
 * Output: database/seeders/images/*.jpg (committed, copied to storage by the seeder).
 *
 * PLACEHOLDER: replace these with real Decorron photography in the admin.
 *
 * Run: node scripts/generate-placeholders.mjs
 */
import { chromium } from '@playwright/test';
import { mkdirSync } from 'node:fs';
import { resolve } from 'node:path';

const out = resolve('database/seeders/images');
mkdirSync(out, { recursive: true });

function rng(seed) {
    return () => {
        seed |= 0;
        seed = (seed + 0x6d2b79f5) | 0;
        let t = Math.imul(seed ^ (seed >>> 15), 1 | seed);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

const palettes = [
    { bg: ['#efe6dc', '#e2d3c3'], tones: ['#d8b4a6', '#e9cfc4', '#f5ece4', '#c9a27a', '#fffaf4'] },
    { bg: ['#ece7df', '#d9d0c3'], tones: ['#cdbba5', '#f3ede5', '#b89b74', '#e7dccd', '#a8865a'] },
    { bg: ['#f1e9e4', '#e3d2cb'], tones: ['#e3b9b0', '#d79c92', '#f6e7e1', '#ffffff', '#c7a48a'] },
    { bg: ['#e8e6df', '#d3d4c8'], tones: ['#b9bfa8', '#e9eadf', '#d8c8b2', '#fbf8f1', '#9fa98b'] },
    { bg: ['#2b2927', '#3a3633'], tones: ['#d9c8b4', '#a8865a', '#f2e9dd', '#c69c6d', '#e6d3bd'] },
];

function balloon(r, x, y, size, color) {
    return `<div style="position:absolute;left:${x}%;top:${y}%;width:${size}px;height:${size * 1.05}px;border-radius:50%;
        background:radial-gradient(circle at 32% 28%, rgba(255,255,255,.75) 0, rgba(255,255,255,0) ${18 + r() * 10}%),
        radial-gradient(circle at 60% 65%, ${color} 0, ${color} 55%, rgba(0,0,0,.12) 100%);
        box-shadow: 0 ${size * 0.08}px ${size * 0.2}px rgba(60,40,30,.18);transform:translate(-50%,-50%)"></div>`;
}

function garland(r, cx, cy, radius, count, tones, startAngle, endAngle, minSize, maxSize) {
    let html = '';
    for (let i = 0; i < count; i++) {
        const t = startAngle + (endAngle - startAngle) * (i / (count - 1)) + (r() - 0.5) * 0.12;
        const jitter = (r() - 0.5) * radius * 0.18;
        const x = cx + Math.cos(t) * (radius + jitter) * 0.75;
        const y = cy - Math.sin(t) * (radius + jitter);
        const size = minSize + r() * (maxSize - minSize);
        html += balloon(r, x, y, size, tones[Math.floor(r() * tones.length)]);
    }
    return html;
}

function leaves(r, x, y, n, color) {
    let html = '';
    for (let i = 0; i < n; i++) {
        const rot = -60 + r() * 120;
        html += `<div style="position:absolute;left:${x + (r() - 0.5) * 12}%;top:${y + (r() - 0.5) * 10}%;width:${30 + r() * 30}px;height:${12 + r() * 8}px;
            border-radius:50%;background:${color};opacity:.55;transform:rotate(${rot}deg)"></div>`;
    }
    return html;
}

function scene(kind, seed, w, h) {
    const r = rng(seed);
    const p = palettes[seed % palettes.length];
    const s = Math.min(w, h) / 1200;
    let body = '';
    const floor = `<div style="position:absolute;left:0;right:0;bottom:0;height:22%;background:linear-gradient(180deg, rgba(0,0,0,.06), rgba(0,0,0,.12))"></div>`;

    if (kind === 'arch') {
        body += `<div style="position:absolute;left:50%;bottom:12%;width:${46 * (h / w) * 1.0}%;height:72%;transform:translateX(-50%);
            border-radius:999px 999px 0 0;background:linear-gradient(180deg, ${p.tones[2]}, ${p.tones[1]});box-shadow:inset 0 0 80px rgba(0,0,0,.06)"></div>`;
        body += garland(r, 50, 52, 34, 34, p.tones, Math.PI * 0.05, Math.PI * 0.62, 70 * s, 170 * s);
        body += leaves(r, 34, 38, 10, '#8f9a7a');
        body += floor;
    } else if (kind === 'table') {
        body += `<div style="position:absolute;left:12%;right:12%;bottom:16%;height:9%;background:${p.tones[2]};border-radius:10px;box-shadow:0 20px 40px rgba(0,0,0,.12)"></div>`;
        body += `<div style="position:absolute;left:43%;bottom:25%;width:14%;height:22%;background:linear-gradient(180deg,#fffaf4,${p.tones[1]});border-radius:12px 12px 4px 4px;box-shadow:0 10px 30px rgba(0,0,0,.12)"></div>`;
        body += `<div style="position:absolute;left:45.5%;bottom:47%;width:9%;height:12%;background:linear-gradient(180deg,#fffaf4,${p.tones[0]});border-radius:10px 10px 2px 2px"></div>`;
        for (let i = 0; i < 4; i++) {
            body += `<div style="position:absolute;left:${20 + i * 18 + (i > 1 ? 10 : 0)}%;bottom:25%;width:2.2%;height:${10 + r() * 8}%;background:${p.tones[4]};border-radius:6px;opacity:.85"></div>`;
        }
        body += garland(r, 50, 30, 30, 22, p.tones, Math.PI * 0.1, Math.PI * 0.9, 60 * s, 130 * s);
        body += floor;
    } else if (kind === 'cluster') {
        const cx = 30 + r() * 40;
        for (let i = 0; i < 26; i++) {
            body += balloon(r, cx + (r() - 0.5) * 50, 30 + (r() - 0.5) * 40, (80 + r() * 160) * s, p.tones[Math.floor(r() * p.tones.length)]);
        }
        body += leaves(r, cx - 10, 50, 12, '#8f9a7a');
        body += floor;
    } else if (kind === 'florals') {
        for (let i = 0; i < 9; i++) {
            const x = 15 + r() * 70;
            const y = 25 + r() * 50;
            const size = (120 + r() * 160) * s;
            const c = p.tones[Math.floor(r() * p.tones.length)];
            body += `<div style="position:absolute;left:${x}%;top:${y}%;width:${size}px;height:${size}px;transform:translate(-50%,-50%);border-radius:50%;
                background:repeating-conic-gradient(from ${r() * 90}deg, ${c} 0 18deg, rgba(255,255,255,.35) 18deg 22deg);
                box-shadow:0 12px 30px rgba(60,40,30,.15);filter:saturate(.9)"></div>`;
            body += leaves(r, x, y + 6, 4, '#8f9a7a');
        }
        body += `<div style="position:absolute;left:0;right:0;bottom:0;height:12%;background:${p.tones[2]};opacity:.7"></div>`;
    } else if (kind === 'portrait') {
        body += `<div style="position:absolute;left:50%;bottom:0;width:78%;height:80%;transform:translateX(-50%);border-radius:999px 999px 0 0;background:linear-gradient(180deg,${p.tones[2]},${p.tones[1]})"></div>`;
        body += `<div style="position:absolute;left:50%;bottom:-6%;width:62%;height:48%;transform:translateX(-50%);border-radius:48% 48% 0 0;background:#3a3633"></div>`;
        body += `<div style="position:absolute;left:50%;top:26%;width:30%;height:30%;transform:translateX(-50%);border-radius:50%;background:#e2c9b8"></div>`;
        body += `<div style="position:absolute;left:50%;top:21%;width:36%;height:30%;transform:translateX(-50%);border-radius:50% 50% 40% 40%;background:#4a3a30;clip-path:inset(0 0 52% 0)"></div>`;
        body += leaves(r, 22, 78, 8, '#8f9a7a');
        body += leaves(r, 78, 74, 8, '#8f9a7a');
    }

    return `<!doctype html><html><body style="margin:0">
      <div style="position:relative;width:${w}px;height:${h}px;overflow:hidden;background:
        radial-gradient(ellipse at ${30 + r() * 40}% 20%, rgba(255,255,255,.55), rgba(255,255,255,0) 55%),
        linear-gradient(160deg, ${p.bg[0]}, ${p.bg[1]})">${body}
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse at center, rgba(0,0,0,0) 55%, rgba(0,0,0,.12) 100%)"></div>
      </div></body></html>`;
}

const jobs = [];
const kinds = ['arch', 'cluster', 'table', 'florals'];
for (let i = 1; i <= 24; i++) {
    const kind = kinds[i % kinds.length];
    const portrait = i % 3 === 0;
    jobs.push({ name: `placeholder-${String(i).padStart(2, '0')}`, kind, seed: i * 7 + 3, w: portrait ? 1200 : 1600, h: portrait ? 1500 : 1200 });
}
jobs.push({ name: 'placeholder-manager', kind: 'portrait', seed: 2, w: 1000, h: 1250 });

const browser = await chromium.launch();
const page = await browser.newPage({ deviceScaleFactor: 1 });
for (const job of jobs) {
    await page.setViewportSize({ width: job.w, height: job.h });
    await page.setContent(scene(job.kind, job.seed, job.w, job.h));
    await page.screenshot({ path: `${out}/${job.name}.jpg`, type: 'jpeg', quality: 84 });
    console.log('✓', job.name);
}
await browser.close();
