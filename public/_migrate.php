<?php

/* ONE-OFF, UNPROTECTED: runs the pending migrations, regenerates the image variants
 * (so vertical phone photos stop showing sideways) and clears the caches.
 * Open https://decorron.bg/_migrate.php once, then DELETE THIS FILE from the server.
 * It does not seed (the settings seeder would overwrite the live settings). */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');

// Re-encoding every image as WebP and AVIF can take a few minutes.
set_time_limit(0);
ignore_user_abort(true);

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$commands = [
    ['migrate', ['--force' => true]],
    ['decorron:images', ['--force' => true]],
    ['optimize:clear', []],
];

foreach ($commands as [$command, $arguments]) {
    echo "> php artisan {$command}\n";
    flush();

    try {
        Artisan::call($command, $arguments);
        echo Artisan::output()."\n";
    } catch (Throwable $exception) {
        echo 'ERROR: '.$exception->getMessage()."\n\n";
    }

    flush();
}

echo "Done. Delete public/_migrate.php from the server now.\n";
