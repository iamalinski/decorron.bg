<?php

namespace App\Filament\Support;

use App\Support\Transliterator;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Reusable admin form fields: slugs, SEO with character counters,
 * image uploads with mandatory Bulgarian alt text.
 */
class Fields
{
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];

    /**
     * Name/title input that fills the slug automatically on create.
     */
    public static function titleWithSlug(string $name = 'name', string $label = 'Име', int $max = 190): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength($max)
            ->live(onBlur: true)
            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                if ($operation === 'create' || blank($get('slug'))) {
                    $set('slug', Transliterator::slug((string) $state));
                }
            });
    }

    public static function slug(string $prefix): TextInput
    {
        return TextInput::make('slug')
            ->label('Адрес (slug)')
            ->prefix($prefix)
            ->maxLength(190)
            ->helperText('Генерира се автоматично от името (латиница). Ако го промените, старият адрес ще пренасочва към новия с 301.')
            ->dehydrateStateUsing(fn (?string $state) => $state ? Transliterator::slug($state) : null)
            ->unique(ignoreRecord: true);
    }

    /**
     * Unique, descriptive file name based on the record slug or name.
     */
    public static function fileNamer(string $fallback = 'decorron'): \Closure
    {
        return function (TemporaryUploadedFile $file, Get $get) use ($fallback): string {
            $base = $get('slug') ?: $get('../../slug') ?: Transliterator::slug((string) ($get('name') ?? $get('title') ?? $get('../../name') ?? $get('../../title') ?? '')) ?: $fallback;
            $extension = match ($file->getMimeType()) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/avif' => 'avif',
                'image/svg+xml' => 'svg',
                default => 'jpg',
            };

            return Str::limit($base, 80, '').'-'.Str::lower(Str::random(6)).'.'.$extension;
        };
    }

    public static function image(string $name, string $label, string $directory, string $dimensions, bool $required = false): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->acceptedFileTypes(self::IMAGE_TYPES)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->maxSize(12 * 1024)
            ->imageEditor()
            ->getUploadedFileNameForStorageUsing(self::fileNamer($directory))
            ->helperText('Препоръчителен размер: '.$dimensions.'. JPG, PNG, WebP или AVIF до 12 MB. Автоматично се създават WebP/AVIF версии.')
            ->required($required);
    }

    public static function alt(string $name, string $imageField): TextInput
    {
        return TextInput::make($name)
            ->label('Алтернативен текст (alt)')
            ->helperText('Кратко описание на снимката на български, например „Арка от балони в пудра и шампанско“.')
            ->maxLength(190)
            ->requiredWith($imageField);
    }

    /**
     * Single image with its alt text side by side.
     *
     * @return array<int, mixed>
     */
    public static function imageWithAlt(string $name, string $altName, string $label, string $directory, string $dimensions, bool $required = false): array
    {
        return [
            self::image($name, $label, $directory, $dimensions, $required)->columnSpan(1),
            self::alt($altName, $name)->columnSpan(1),
        ];
    }

    /**
     * Gallery stored as JSON: [{path, alt}], drag to reorder, alt text required.
     */
    public static function gallery(string $name, string $directory, string $dimensions, string $label = 'Галерия'): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema([
                self::image('path', 'Снимка', $directory, $dimensions, true),
                TextInput::make('alt')
                    ->label('Алтернативен текст (alt)')
                    ->helperText('Задължително. Опишете какво се вижда на снимката.')
                    ->required()
                    ->maxLength(190),
            ])
            ->columns(2)
            ->reorderable()
            ->reorderableWithDragAndDrop()
            ->collapsible()
            ->itemLabel(fn (array $state): ?string => $state['alt'] ?? null)
            ->addActionLabel('Добави снимка')
            ->defaultItems(0);
    }

    public static function seoSection(string $urlPrefix): Section
    {
        return Section::make('SEO и споделяне')
            ->description('Ако оставите полетата празни, сайтът ги генерира автоматично от съдържанието.')
            ->collapsible()
            ->schema([
                self::slug($urlPrefix),
                TextInput::make('meta_title')
                    ->label('Мета заглавие')
                    ->maxLength(70)
                    ->live(debounce: 400)
                    ->helperText(fn (?string $state) => self::counter($state, 50, 60).' Към заглавието автоматично се добавя „| Decorron“.'),
                Textarea::make('meta_description')
                    ->label('Мета описание')
                    ->rows(3)
                    ->maxLength(300)
                    ->live(debounce: 400)
                    ->helperText(fn (?string $state) => self::counter($state, 140, 160)),
                self::image('og_image', 'Изображение за споделяне', 'seo', '1200 × 630 px'),
            ]);
    }

    public static function counter(?string $state, int $min, int $max): string
    {
        $length = mb_strlen((string) $state);
        $hint = match (true) {
            $length === 0 => 'ще се генерира автоматично',
            $length < $min => 'малко е кратко',
            $length > $max => 'твърде дълго',
            default => 'добра дължина',
        };

        return "{$length} символа (препоръчително {$min}–{$max}) – {$hint}.";
    }

    public static function grid(array $schema, int $columns = 2): Grid
    {
        return Grid::make($columns)->schema($schema);
    }
}
