<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Str;

/**
 * Collects the meta data of the current page and renders it in the layout.
 */
class SeoService
{
    public const TITLE_SUFFIX = ' | Decorron';

    private ?string $title = null;

    private ?string $description = null;

    private ?string $canonical = null;

    private ?string $image = null;

    private string $type = 'website';

    private bool $noindex = false;

    /** @var list<array{name: string, url: string}> */
    private array $breadcrumbs = [];

    public function __construct(private ImageService $images) {}

    public function title(?string $title, bool $raw = false): self
    {
        if ($title) {
            $this->title = $raw ? $title : Str::limit(trim($title), 60 - mb_strlen(self::TITLE_SUFFIX), '').self::TITLE_SUFFIX;
        }

        return $this;
    }

    public function description(?string $description): self
    {
        if ($description) {
            $this->description = self::trimDescription($description);
        }

        return $this;
    }

    public function canonical(?string $url): self
    {
        $this->canonical = $url;

        return $this;
    }

    /** Accepts a public-disk path or an absolute URL. */
    public function image(?string $pathOrUrl): self
    {
        if ($pathOrUrl) {
            $this->image = $pathOrUrl;
        }

        return $this;
    }

    public function type(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function noindex(bool $noindex = true): self
    {
        $this->noindex = $noindex;

        return $this;
    }

    /**
     * @param  list<array{name: string, url: string}>  $items  Without the "Начало" item.
     */
    public function breadcrumbs(array $items): self
    {
        $this->breadcrumbs = array_merge([['name' => 'Начало', 'url' => route('home')]], $items);

        return $this;
    }

    /** @return list<array{name: string, url: string}> */
    public function getBreadcrumbs(): array
    {
        return $this->breadcrumbs;
    }

    public function getTitle(): string
    {
        $settings = SiteSetting::current();

        return $this->title ?? ($settings->seo_title ?: 'Декорация за събития във Велико Търново | Decorron');
    }

    public function getDescription(): string
    {
        $settings = SiteSetting::current();

        return $this->description ?? self::trimDescription($settings->seo_description
            ?: 'Decorron създава декорация за рождени дни, кръщенета, сватби и корпоративни събития във Велико Търново и региона.');
    }

    /** Canonical URL on the public host (self-referencing, keeps ?page=N). */
    public function getCanonical(): string
    {
        return self::toPublicUrl($this->canonical ?? self::currentCleanUrl());
    }

    public function getImageUrl(): string
    {
        $image = $this->image ?? SiteSetting::current()->og_image;

        if (! $image) {
            return self::toPublicUrl(asset('images/og-default.jpg'));
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return self::toPublicUrl($image);
        }

        return self::toPublicUrl($this->images->fallbackUrl($image, 1440));
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function isNoindex(): bool
    {
        if ($this->noindex) {
            return true;
        }

        // Filtered or sorted URLs (any query parameter except "page") are noindex, follow.
        $query = array_diff_key(request()->query(), ['page' => true]);

        return $query !== [];
    }

    public static function trimDescription(string $text, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($text)));
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit - 1);
        $cut = preg_replace('/\s+\S*$/u', '', $cut);

        return rtrim($cut, ' ,.;:–-').'…';
    }

    /** The current URL without query parameters other than a page > 1. */
    public static function currentCleanUrl(): string
    {
        $url = url()->current();
        $page = (int) request()->query('page', 1);

        return $page > 1 ? $url.'?page='.$page : $url;
    }

    /** Rewrites a local URL (http://decorron.bg.test/…) to the public canonical host. */
    public static function toPublicUrl(string $url): string
    {
        $converted = self::convertToPublic($url);
        $public = config('decorron.public_url');

        // The home page is always "https://decorron.bg/" (with a trailing slash).
        return $converted === $public ? $public.'/' : (str_starts_with($converted, $public.'?') ? $public.'/'.substr($converted, strlen($public)) : $converted);
    }

    private static function convertToPublic(string $url): string
    {
        $public = config('decorron.public_url');
        $local = rtrim(url('/'), '/');

        if ($public && Str::startsWith($url, '/') && ! Str::startsWith($url, '//')) {
            return $public.$url;
        }

        if ($public && Str::startsWith($url, $local)) {
            return $public.Str::after($url, $local);
        }

        return $url;
    }
}
