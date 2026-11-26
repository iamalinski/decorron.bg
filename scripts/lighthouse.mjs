/**
 * Lighthouse (mobile) for the key templates.
 *
 *   npm run lighthouse                      # against http://127.0.0.1:8000
 *   LH_BASE_URL=https://decorron.bg npm run lighthouse
 *
 * Reports are written to tests/lighthouse/*.html.
 */
import lighthouse from 'lighthouse';
import { chromium } from '@playwright/test';
import { mkdirSync, writeFileSync } from 'node:fs';

const base = (process.env.LH_BASE_URL || 'http://127.0.0.1:8000').replace(/\/$/, '');
const pages = {
    home: '/',
    catalogue: '/ceni',
    product: '/produkt/organichna-balonna-girlyanda',
};

mkdirSync('tests/lighthouse', { recursive: true });

const port = 9333;
const browser = await chromium.launch({ args: [`--remote-debugging-port=${port}`] });
const chrome = { port, kill: () => browser.close() };

const rows = [];
try {
    for (const [name, path] of Object.entries(pages)) {
        const result = await lighthouse(base + path, {
            port: chrome.port,
            output: 'html',
            logLevel: 'error',
            onlyCategories: ['performance', 'accessibility', 'best-practices', 'seo'],
            formFactor: 'mobile',
        });
        writeFileSync(`tests/lighthouse/${name}.html`, result.report);
        const c = result.lhr.categories;
        const a = result.lhr.audits;
        rows.push({
            page: name,
            performance: Math.round(c.performance.score * 100),
            accessibility: Math.round(c.accessibility.score * 100),
            'best-practices': Math.round(c['best-practices'].score * 100),
            seo: Math.round(c.seo.score * 100),
            LCP: a['largest-contentful-paint'].displayValue,
            CLS: a['cumulative-layout-shift'].displayValue,
            TBT: a['total-blocking-time'].displayValue,
        });
        const failing = Object.values(a)
            .filter((audit) => audit.score !== null && audit.score < 0.9 && audit.scoreDisplayMode !== 'informative' && audit.scoreDisplayMode !== 'notApplicable' && audit.scoreDisplayMode !== 'manual')
            .map((audit) => `  - ${audit.id}: ${audit.title}${audit.displayValue ? ' (' + audit.displayValue + ')' : ''}`);
        if (failing.length) console.log(`${name} – audits below 0.9:\n${failing.join('\n')}`);
    }
} finally {
    await chrome.kill();
}

console.table(rows);
