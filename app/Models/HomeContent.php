<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveImages;
use Illuminate\Database\Eloquent\Model;

/**
 * Single-row model with the editable texts and images of the home page.
 */
class HomeContent extends Model
{
    use HasResponsiveImages;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'hero_images' => 'array',
            'facts' => 'array',
            'process' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static;
    }

    public function imageColumns(): array
    {
        return ['manager_photo'];
    }

    public function galleryColumns(): array
    {
        return ['hero_images'];
    }
}
