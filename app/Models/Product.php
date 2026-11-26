<?php

namespace App\Models;

use App\Enums\PriceType;
use App\Models\Concerns\HasResponsiveImages;
use App\Models\Concerns\HasSlug;
use App\Support\Price;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory, HasResponsiveImages, HasSlug;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description', 'price_type', 'price',
        'price_max', 'gallery', 'included', 'is_featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'price_type' => PriceType::class,
            'price' => 'decimal:2',
            'price_max' => 'decimal:2',
            'gallery' => 'array',
            'included' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('products.is_active', true)
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true))
            ->orderBy('products.sort_order')->orderBy('products.name');
    }

    public function url(): string
    {
        return route('product.show', $this->slug);
    }

    public function imageColumns(): array
    {
        return ['og_image'];
    }

    public function galleryColumns(): array
    {
        return ['gallery'];
    }

    /** @return array{path: string, alt: string}|null */
    public function mainImage(): ?array
    {
        $first = $this->galleryItems()[0] ?? null;

        return $first ? ['path' => $first['path'], 'alt' => $first['alt'] ?? $this->name] : null;
    }

    public function hasPrice(): bool
    {
        return $this->price_type !== PriceType::OnRequest && $this->price !== null;
    }

    public function priceLabel(): string
    {
        if (! $this->hasPrice()) {
            return 'По запитване';
        }

        return match ($this->price_type) {
            PriceType::Fixed => Price::euro($this->price),
            PriceType::From => 'от'.Price::NBSP.Price::euro($this->price),
            PriceType::Range => $this->price_max
                ? Price::amount($this->price).Price::NBSP.'–'.Price::NBSP.Price::euro($this->price_max)
                : 'от'.Price::NBSP.Price::euro($this->price),
            default => 'По запитване',
        };
    }
}
