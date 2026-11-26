<?php

namespace App\Services;

use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Generates and resolves responsive WebP/AVIF variants for images stored on the public disk.
 *
 * Variants are written next to a "_v" mirror of the original path:
 * "products/arka.jpg" → "_v/products/arka-768.webp", "_v/products/arka-768.avif".
 */
class ImageService
{
    /** @var list<int> */
    public const WIDTHS = [480, 768, 1080, 1440, 1920];

    public const FORMATS = ['avif', 'webp'];

    private function disk(): Filesystem
    {
        return Storage::disk('public');
    }

    /**
     * @return array{width: int, height: int}|null
     */
    public function dimensions(?string $path): ?array
    {
        if (! $path || ! $this->disk()->exists($path)) {
            return null;
        }

        $absolute = $this->disk()->path($path);
        $key = 'img-dim:'.md5($path.'|'.@filemtime($absolute));

        return Cache::rememberForever($key, function () use ($absolute) {
            $size = @getimagesize($absolute);

            return $size ? ['width' => (int) $size[0], 'height' => (int) $size[1]] : null;
        });
    }

    /**
     * @return list<int>
     */
    public function widthsFor(int $originalWidth): array
    {
        $widths = array_values(array_filter(self::WIDTHS, fn (int $w) => $w < $originalWidth));
        $widths[] = min($originalWidth, 1920);

        return array_values(array_unique($widths));
    }

    public function variantPath(string $path, int $width, string $format): string
    {
        $info = pathinfo($path);
        $dir = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';

        return '_v/'.$dir.$info['filename'].'-'.$width.'.'.$format;
    }

    /**
     * Builds srcset strings for every format whose variants exist.
     *
     * @return array<string, string> format => srcset
     */
    public function srcsets(string $path): array
    {
        $dims = $this->dimensions($path);
        if (! $dims) {
            return [];
        }

        $sets = [];
        foreach (self::FORMATS as $format) {
            $parts = [];
            foreach ($this->widthsFor($dims['width']) as $width) {
                $variant = $this->variantPath($path, $width, $format);
                if ($this->disk()->exists($variant)) {
                    $parts[] = $this->disk()->url($variant).' '.$width.'w';
                }
            }
            if ($parts) {
                $sets[$format] = implode(', ', $parts);
            }
        }

        return $sets;
    }

    /** Best single fallback URL (largest WebP variant up to 1440px, else the original). */
    public function fallbackUrl(string $path, int $maxWidth = 1440): string
    {
        $dims = $this->dimensions($path);
        if ($dims) {
            $candidates = array_reverse($this->widthsFor($dims['width']));
            foreach ($candidates as $width) {
                if ($width > $maxWidth) {
                    continue;
                }
                $variant = $this->variantPath($path, $width, 'webp');
                if ($this->disk()->exists($variant)) {
                    return $this->disk()->url($variant);
                }
            }
        }

        return $this->disk()->url($path);
    }

    public function url(?string $path): ?string
    {
        return $path ? $this->disk()->url($path) : null;
    }

    /**
     * Creates all missing variants for the given image.
     */
    public function generate(?string $path, bool $force = false): void
    {
        if (! config('decorron.image_variants') || ! $path || ! $this->disk()->exists($path)) {
            return;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'], true)) {
            return;
        }

        $dims = $this->dimensions($path);
        if (! $dims) {
            return;
        }

        $source = null;

        foreach ($this->widthsFor($dims['width']) as $width) {
            foreach (self::FORMATS as $format) {
                $variant = $this->variantPath($path, $width, $format);
                if (! $force && $this->disk()->exists($variant)) {
                    continue;
                }

                $source ??= $this->load($this->disk()->path($path), $extension);
                if (! $source) {
                    return;
                }

                $height = (int) round($dims['height'] * $width / $dims['width']);
                $resized = imagecreatetruecolor($width, $height);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $width, $height, $dims['width'], $dims['height']);

                $absolute = $this->disk()->path($variant);
                @mkdir(dirname($absolute), 0775, true);

                if ($format === 'avif' && function_exists('imageavif')) {
                    imageavif($resized, $absolute, 52, 8);
                } elseif ($format === 'webp') {
                    imagewebp($resized, $absolute, 80);
                }

                imagedestroy($resized);
            }
        }

        if ($source) {
            imagedestroy($source);
        }
    }

    public function deleteVariants(?string $path): void
    {
        if (! $path) {
            return;
        }

        foreach (self::WIDTHS as $width) {
            foreach (self::FORMATS as $format) {
                $this->disk()->delete($this->variantPath($path, $width, $format));
            }
        }
    }

    private function load(string $absolute, string $extension): ?GdImage
    {
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($absolute),
            'png' => @imagecreatefrompng($absolute),
            'webp' => @imagecreatefromwebp($absolute),
            'avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($absolute) : false,
            'gif' => @imagecreatefromgif($absolute),
            default => false,
        };

        return $image ?: null;
    }
}
