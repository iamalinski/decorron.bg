import { execSync } from 'node:child_process';
import { mkdirSync } from 'node:fs';

/**
 * Makes sure the long-string stress records exist and the screenshot folder is ready.
 *
 * When the suite runs against Apache (UI_BASE_URL, e.g. Laragon), the configuration is
 * cached for the duration of the run: thread-safe mod_php on Windows reads .env through
 * putenv/getenv, which is not thread-safe under parallel requests. The cache is cleared
 * again in global-teardown.js.
 */
export default async function globalSetup() {
    execSync('php artisan db:seed --class=StressTestSeeder --no-interaction', { stdio: 'inherit' });
    mkdirSync('tests/screenshots', { recursive: true });

    if (process.env.UI_BASE_URL) {
        execSync('php artisan config:cache', { stdio: 'inherit' });
    }
}
