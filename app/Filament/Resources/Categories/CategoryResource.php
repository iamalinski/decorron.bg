<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Support\Fields;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $modelLabel = 'категория';

    protected static ?string $pluralModelLabel = 'Категории';

    protected static string|UnitEnum|null $navigationGroup = 'Каталог';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Категория')
                ->columnSpanFull()
                ->schema([
                    Fields::titleWithSlug('name', 'Име на категорията'),
                    Textarea::make('intro')
                        ->label('Въведение')
                        ->helperText('Показва се под заглавието на страницата на категорията. 1–2 изречения, уникални за категорията.')
                        ->rows(3)
                        ->maxLength(500),
                    Textarea::make('body')
                        ->label('Допълнителен текст (SEO)')
                        ->helperText('Показва се под продуктите. Празен ред между абзаците.')
                        ->rows(6),
                    Grid::make(2)->schema(Fields::imageWithAlt('image', 'image_alt', 'Изображение', 'kategorii', '1600 × 1200 px (4:3)')),
                    Grid::make(2)->schema([
                        TextInput::make('sort_order')->label('Подредба')->numeric()->default(0),
                        Toggle::make('is_active')->label('Активна')->default(true)->inline(false),
                    ]),
                ]),
            Fields::seoSection(url('/ceni').'/')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square()->imageSize(48),
                TextColumn::make('name')->label('Име')->searchable()->sortable(),
                TextColumn::make('products_count')->label('Продукти')->counts('products')->sortable(),
                IconColumn::make('is_active')->label('Активна')->boolean(),
                TextColumn::make('updated_at')->label('Обновена')->dateTime('d.m.Y H:i')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('view')->label('Виж')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->url(fn (Category $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
