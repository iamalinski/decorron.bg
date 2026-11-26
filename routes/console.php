<?php

use App\Models\Category;
use App\Models\HomeContent;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Services\ImageService;
use App\Services\SitemapService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('decorron:sitemap', function (SitemapService $sitemap) {
    SitemapService::flush();
    $sitemap->xml();
    $this->info('Sitemap regenerated.');
})->purpose('Rebuild the cached XML sitemap');

Artisan::command('decorron:images {--force : Regenerate existing variants}', function (ImageService $images) {
    $count = 0;
    foreach ([Category::class, Product::class, Project::class, Testimonial::class, HomeContent::class, SiteSetting::class] as $model) {
        foreach ($model::query()->get() as $record) {
            foreach ($record->allImagePaths() as $path) {
                $images->generate($path, (bool) $this->option('force'));
                $count++;
            }
        }
    }
    $this->info("Processed {$count} images.");
})->purpose('Generate responsive WebP/AVIF variants for all images');

Artisan::command('decorron:remove-test-inquiries {email=test@example.com}', function (string $email) {
    $ids = Inquiry::query()->where('email', $email)->pluck('id');
    $jobs = DB::table('jobs')->get(['id', 'payload'])
        ->filter(fn ($job) => $ids->contains(fn ($id) => str_contains($job->payload, 'App\\\\Models\\\\Inquiry') && preg_match('/s:2:\\\\"id\\\\";i:'.$id.';/', $job->payload)))
        ->pluck('id');
    DB::table('jobs')->whereIn('id', $jobs)->delete();
    Inquiry::query()->whereIn('id', $ids)->delete();
    $this->info("Removed {$ids->count()} inquiries and {$jobs->count()} queued mails.");
})->purpose('Remove inquiries (and their queued mails) created by the UI tests');

Artisan::command('decorron:count {table}', function (string $table) {
    $this->line((string) DB::table($table)->count());
})->purpose('Print the row count of a table (used by the UI tests)');

Schedule::command('decorron:sitemap')->daily();
Schedule::command('queue:work --stop-when-empty --tries=3')->everyMinute()->withoutOverlapping();
