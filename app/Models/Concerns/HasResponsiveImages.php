<?php

namespace App\Models\Concerns;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Model;

/**
 * Generates WebP/AVIF variants for all image attributes after the model is saved.
 *
 * Models declare single image columns in imageColumns() and JSON gallery
 * columns (lists of {path, alt}) in galleryColumns().
 *
 * @mixin Model
 */
trait HasResponsiveImages
{
    public static function bootHasResponsiveImages(): void
    {
        static::saved(function (Model $model): void {
            $service = app(ImageService::class);
            foreach ($model->allImagePaths() as $path) {
                $service->generate($path);
            }
        });
    }

    /** @return list<string> */
    public function imageColumns(): array
    {
        return [];
    }

    /** @return list<string> */
    public function galleryColumns(): array
    {
        return [];
    }

    /** @return list<string> */
    public function allImagePaths(): array
    {
        $paths = [];
        foreach ($this->imageColumns() as $column) {
            if ($this->getAttribute($column)) {
                $paths[] = $this->getAttribute($column);
            }
        }
        foreach ($this->galleryColumns() as $column) {
            foreach ((array) $this->getAttribute($column) as $item) {
                if (! empty($item['path'])) {
                    $paths[] = $item['path'];
                }
            }
        }

        return $paths;
    }

    /** @return list<array{path: string, alt: string}> */
    public function galleryItems(string $column = 'gallery'): array
    {
        return array_values(array_filter(
            (array) $this->getAttribute($column),
            fn ($item) => ! empty($item['path']),
        ));
    }
}
