<?php

namespace App\Models\Concerns;

use App\Models\SlugRedirect;
use App\Support\Transliterator;
use Illuminate\Database\Eloquent\Model;

/**
 * Generates a transliterated slug from the slug source column and remembers
 * old slugs so that renamed URLs answer with a 301 redirect.
 *
 * @mixin Model
 */
trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function (Model $model): void {
            $source = (string) $model->getAttribute($model->slugSourceColumn());
            $slug = Transliterator::slug((string) ($model->slug ?: $source));
            $model->slug = $model->uniqueSlug($slug !== '' ? $slug : 'item');
        });

        static::updated(function (Model $model): void {
            if ($model->wasChanged('slug') && $model->getOriginal('slug')) {
                SlugRedirect::query()->updateOrCreate(
                    ['model_type' => $model->getMorphClass(), 'old_slug' => $model->getOriginal('slug')],
                    ['model_id' => $model->getKey()],
                );
            }

            SlugRedirect::query()
                ->where('model_type', $model->getMorphClass())
                ->where('old_slug', $model->slug)
                ->delete();
        });
    }

    public function slugSourceColumn(): string
    {
        return 'name';
    }

    protected function uniqueSlug(string $slug): string
    {
        $candidate = $slug;
        $i = 2;
        while (static::query()->where('slug', $candidate)->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))->exists()) {
            $candidate = $slug.'-'.$i++;
        }

        return $candidate;
    }

    /**
     * Returns the model for the slug, or the URL to redirect to when the slug is an old one.
     */
    public static function findBySlugOrRedirect(string $slug): static|string
    {
        $model = static::query()->where('slug', $slug)->first();
        if ($model) {
            return $model;
        }

        $redirect = SlugRedirect::query()
            ->where('model_type', (new static)->getMorphClass())
            ->where('old_slug', $slug)
            ->first();

        if ($redirect && ($target = static::query()->find($redirect->model_id))) {
            return $target->url();
        }

        abort(404);
    }
}
