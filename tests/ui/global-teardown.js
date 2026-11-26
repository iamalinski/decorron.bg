import { execSync } from 'node:child_process';

/**
 * Clears the configuration cache created by global-setup.js so .env edits apply again locally.
 */
export default async function globalTeardown() {
    if (process.env.UI_BASE_URL) {
        execSync('php artisan config:clear', { stdio: 'inherit' });
    }
}
