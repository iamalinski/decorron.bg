<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveImages;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory, HasResponsiveImages, HasSlug;

    protected $fillable = [
        'event_type_id', 'title', 'slug', 'event_date', 'place', 'excerpt', 'description', 'cover',
        'cover_alt', 'gallery', 'youtube_url', 'is_featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'og_image',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function slugSourceColumn(): string
    {
        return 'title';
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('projects.is_active', true)
            ->orderBy('projects.sort_order')
            ->orderByDesc('projects.event_date')
            ->orderBy('projects.id');
    }

    public function url(): string
    {
        return route('portfolio.show', $this->slug);
    }

    public function imageColumns(): array
    {
        return ['cover', 'og_image'];
    }

    public function galleryColumns(): array
    {
        return ['gallery'];
    }

    public function youtubeId(): ?string
    {
        if (! $this->youtube_url) {
            return null;
        }

        preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $this->youtube_url, $matches);

        return $matches[1] ?? null;
    }
}
