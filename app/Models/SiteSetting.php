<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Single-row model holding global site settings.
 */
class SiteSetting extends Model
{
    use HasResponsiveImages;

    public const CACHE_KEY = 'decorron.settings';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['opening_hours' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    private static ?self $memo = null;

    /**
     * The settings row, cached as a plain attribute array (the cache never stores objects).
     */
    public static function current(): self
    {
        if (static::$memo) {
            return static::$memo;
        }

        try {
            $attributes = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->first()?->getAttributes() ?? []);
        } catch (Throwable) {
            $attributes = [];
        }

        // forceFill: the guarded check would ask the database for the column list,
        // which fails again when the database is the reason we are falling back.
        return static::$memo = is_array($attributes) && $attributes !== []
            ? (new static)->newFromBuilder($attributes)
            : (new static)->forceFill(static::defaults());
    }

    public static function flushCache(): void
    {
        static::$memo = null;

        try {
            Cache::forget(self::CACHE_KEY);
        } catch (Throwable) {
            // Cache store unavailable; nothing to clear.
        }
    }

    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        return [
            'email' => 'office@decorron.bg',
            'notification_email' => 'office@decorron.bg',
            'phone' => '+359 897 868 360',
            'city' => 'Велико Търново',
            'region' => 'Велико Търново',
            'working_hours' => 'Понеделник – събота, 10:00 – 19:00',
            'opening_hours' => [
                ['days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '10:00', 'closes' => '19:00'],
            ],
            'facebook_url' => 'https://www.facebook.com/decorron',
            'instagram_url' => 'https://www.instagram.com/decorron/',
            'youtube_url' => 'https://www.youtube.com/@decorron',
            'tiktok_url' => 'https://www.tiktok.com/@decorron',
            'price_range' => '€€',
            'tagline' => 'Декорация за събития, създадена с внимание към всеки детайл.',
        ];
    }

    public function imageColumns(): array
    {
        return ['og_image'];
    }

    /** @return array<string, string> label => url */
    public function socialLinks(): array
    {
        return array_filter([
            'Instagram' => $this->instagram_url,
            'Facebook' => $this->facebook_url,
            'TikTok' => $this->tiktok_url,
            'YouTube' => $this->youtube_url,
        ]);
    }

    public function phoneHref(): ?string
    {
        return $this->phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $this->phone) : null;
    }
}
