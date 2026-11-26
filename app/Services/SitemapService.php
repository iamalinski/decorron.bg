<?php

namespace App\Services;

use App\Models\Category;
use App\Models\HomeContent;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Builds the XML sitemap (with image entries) on the public host. The result is
 * cached and flushed whenever content changes.
 */
class SitemapService
{
    public const CACHE_KEY = 'decorron.sitemap';

    public function __construct(private ImageService $images) {}

    public function xml(): string
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => $this->build()->render());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function build(): Sitemap
    {
        $sitemap = Sitemap::create();

        $products = Product::query()->active()->with('category')->get();
        $categories = Category::query()->active()->get();
        $projects = Project::query()->active()->get();

        $latest = fn (...$dates) => collect($dates)->flatten()->filter()->max() ?? Carbon::now();

        $home = HomeContent::current();
        $homeUrl = $this->url(route('home'), $latest($home->updated_at, $products->max('updated_at'), $projects->max('updated_at')));
        foreach ($home->galleryItems('hero_images') as $image) {
            $this->addImage($homeUrl, $image['path'], $image['alt'] ?? '');
        }
        $sitemap->add($homeUrl->setPriority(1.0));

        $sitemap->add($this->url(route('catalogue.index'), $latest($products->max('updated_at'), $categories->max('updated_at')))->setPriority(0.9));

        foreach ($categories as $category) {
            $url = $this->url($category->url(), $latest($category->updated_at, $products->where('category_id', $category->id)->max('updated_at')));
            if ($category->image) {
                $this->addImage($url, $category->image, $category->image_alt ?: $category->name);
            }
            $sitemap->add($url->setPriority(0.8));
        }

        foreach ($products as $product) {
            $url = $this->url($product->url(), $product->updated_at);
            foreach ($product->galleryItems() as $image) {
                $this->addImage($url, $image['path'], $image['alt'] ?? $product->name);
            }
            $sitemap->add($url->setPriority(0.7));
        }

        $sitemap->add($this->url(route('portfolio.index'), $latest($projects->max('updated_at')))->setPriority(0.8));

        foreach ($projects as $project) {
            $url = $this->url($project->url(), $project->updated_at);
            if ($project->cover) {
                $this->addImage($url, $project->cover, $project->cover_alt ?: $project->title);
            }
            foreach ($project->galleryItems() as $image) {
                $this->addImage($url, $image['path'], $image['alt'] ?? $project->title);
            }
            $sitemap->add($url->setPriority(0.6));
        }

        $settingsUpdated = SiteSetting::query()->value('updated_at');
        $sitemap->add($this->url(route('contact'), $settingsUpdated ? Carbon::parse($settingsUpdated) : null)->setPriority(0.7));
        $sitemap->add($this->url(route('policy.privacy'), $settingsUpdated ? Carbon::parse($settingsUpdated) : null)->setPriority(0.2));
        $sitemap->add($this->url(route('policy.cookies'), $settingsUpdated ? Carbon::parse($settingsUpdated) : null)->setPriority(0.2));

        return $sitemap;
    }

    private function url(string $localUrl, mixed $lastModified): Url
    {
        $url = Url::create(SeoService::toPublicUrl($localUrl));
        if ($lastModified) {
            $url->setLastModificationDate(Carbon::parse($lastModified));
        }

        return $url;
    }

    private function addImage(Url $url, string $path, string $caption): void
    {
        $url->addImage(SeoService::toPublicUrl($this->images->fallbackUrl($path, 1920)), $caption);
    }
}
