<?php

use App\Models\Category;
use App\Models\HomeContent;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Services\ImageService;
use App\Services\SitemapService;
use Illuminate\Support\Facades\Artisan;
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

Schedule::command('decorron:sitemap')->daily();
Schedule::command('queue:work --stop-when-empty --tries=3')->everyMinute()->withoutOverlapping();
