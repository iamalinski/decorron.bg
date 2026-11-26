import { execSync } from 'node:child_process';
import { mkdirSync } from 'node:fs';

/**
 * Makes sure the long-string stress records exist and the screenshot folder is ready.
 */
export default async function globalSetup() {
    execSync('php artisan db:seed --class=StressTestSeeder --no-interaction', { stdio: 'inherit' });
    mkdirSync('tests/screenshots', { recursive: true });
}
