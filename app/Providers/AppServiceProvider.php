<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\EventType;
use App\Models\HomeContent;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Observers\ContentObserver;
use App\Services\ImageService;
use App\Services\SchemaService;
use App\Services\SeoService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ImageService::class);
        $this->app->scoped(SeoService::class);
        $this->app->scoped(SchemaService::class);
    }

    public function boot(): void
    {
        Paginator::defaultView('components.pagination');

        foreach ([Category::class, Product::class, Project::class, HomeContent::class, SiteSetting::class, EventType::class] as $model) {
            $model::observe(ContentObserver::class);
        }

        RateLimiter::for('inquiries', function (Request $request) {
            return [
                Limit::perMinute(3)->by('inq-min:'.$request->ip()),
                Limit::perHour(10)->by('inq-hour:'.$request->ip()),
            ];
        });

        View::composer(['layouts.*', 'components.*', 'sections.*', 'pages.*', 'errors.*', 'errors::*', 'emails.*'], function ($view): void {
            if (! array_key_exists('settings', $view->getData())) {
                $view->with('settings', SiteSetting::current());
            }
        });

        View::composer(['components.footer', 'components.header'], function ($view): void {
            $view->with('footerCategories', $this->footerCategories());
        });
    }

    /** @return \Illuminate\Support\Collection<int, Category> */
    private function footerCategories(): \Illuminate\Support\Collection
    {
        try {
            return Cache::remember('decorron.footer-categories', 600, fn () => Category::query()->active()->get(['id', 'name', 'slug']));
        } catch (Throwable) {
            return collect();
        }
    }
}
