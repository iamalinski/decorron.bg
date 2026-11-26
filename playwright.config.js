import { defineConfig } from '@playwright/test';

/**
 * UI / UX quality suite. Runs against a dedicated local server on port 8010
 * using the seeded demo content (plus StressTestSeeder for long strings).
 *
 *   npm run test:ui
 */
const port = Number(process.env.UI_PORT || 8010);

export default defineConfig({
    testDir: './tests/ui',
    timeout: 120_000,
    expect: { timeout: 10_000 },
    fullyParallel: true,
    workers: Number(process.env.UI_WORKERS || 3),
    retries: 0,
    reporter: [['list'], ['html', { outputFolder: 'tests/ui-report', open: 'never' }]],
    globalSetup: './tests/ui/global-setup.js',
    globalTeardown: './tests/ui/global-teardown.js',
    use: {
        baseURL: process.env.UI_BASE_URL || `http://127.0.0.1:${port}`,
        locale: 'bg-BG',
        trace: 'retain-on-failure',
    },
    webServer: process.env.UI_BASE_URL
        ? undefined
        : {
              command: `php artisan serve --host=127.0.0.1 --port=${port} --no-reload`,
              url: `http://127.0.0.1:${port}/up`,
              reuseExistingServer: true,
              timeout: 60_000,
              env: {
                  DECORRON_INQUIRY_RATE: '500',
                  PHP_CLI_SERVER_WORKERS: '4',
              },
          },
});
