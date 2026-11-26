<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use HasFactory, HasResponsiveImages, HasSlug;

    protected $fillable = [
        'name', 'slug', 'intro', 'body', 'image', 'image_alt', 'sort_order', 'is_active',
        'meta_title', 'meta_description', 'og_image',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('decorron.footer-categories'));
        static::deleted(fn () => Cache::forget('decorron.footer-categories'));
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function url(): string
    {
        return route('catalogue.category', $this->slug);
    }

    public function imageColumns(): array
    {
        return ['image', 'og_image'];
    }
}
