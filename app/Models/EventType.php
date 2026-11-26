<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventType extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = ['name', 'slug', 'sort_order'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function url(): string
    {
        return route('portfolio.index', ['tip' => $this->slug]);
    }
}
