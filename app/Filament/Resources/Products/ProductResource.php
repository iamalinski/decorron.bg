<?php

namespace App\Filament\Resources\Products;

use App\Enums\PriceType;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Support\Fields;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $modelLabel = 'продукт';

    protected static ?string $pluralModelLabel = 'Продукти';

    protected static string|UnitEnum|null $navigationGroup = 'Каталог';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Основна информация')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Fields::titleWithSlug('name', 'Име на продукта')->columnSpanFull(),
                    Select::make('category_id')
                        ->label('Категория')
                        ->relationship('category', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Grid::make(2)->schema([
                        Toggle::make('is_featured')->label('Показвай на началната страница')->inline(false),
                        Toggle::make('is_active')->label('Активен')->default(true)->inline(false),
                    ]),
                    Textarea::make('short_description')
                        ->label('Кратко описание')
                        ->helperText('1 изречение за картата в каталога (до 160 символа).')
                        ->rows(2)
                        ->maxLength(200)
                        ->columnSpanFull(),
                    RichEditor::make('description')
                        ->label('Подробно описание')
                        ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'h2', 'h3', 'undo', 'redo'])
                        ->columnSpanFull(),
                ]),
            Section::make('Цена')
                ->description('Всички цени се въвеждат само в евро (€).')
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    Select::make('price_type')
                        ->label('Вид цена')
                        ->options(PriceType::class)
                        ->default(PriceType::Fixed)
                        ->required()
                        ->live(),
                    TextInput::make('price')
                        ->label(fn (Get $get) => self::priceType($get) === PriceType::Range ? 'Цена от (€)' : 'Цена (€)')
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->suffix('€')
                        ->required(fn (Get $get) => self::priceType($get) !== PriceType::OnRequest)
                        ->hidden(fn (Get $get) => self::priceType($get) === PriceType::OnRequest),
                    TextInput::make('price_max')
                        ->label('Цена до (€)')
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->suffix('€')
                        ->gt('price')
                        ->required(fn (Get $get) => self::priceType($get) === PriceType::Range)
                        ->visible(fn (Get $get) => self::priceType($get) === PriceType::Range),
                ]),
            Section::make('Снимки')
                ->columnSpanFull()
                ->schema([
                    Fields::gallery('gallery', 'produkti', '1600 × 1200 px (4:3), минимум 1200 px ширина')
                        ->helperText('Първата снимка е основна. Подредете чрез влачене.')
                        ->minItems(1),
                ]),
            Section::make('Какво включва')
                ->columnSpanFull()
                ->collapsible()
                ->schema([
                    Repeater::make('included')
                        ->label('')
                        ->schema([
                            TextInput::make('label')->label('Параметър')->placeholder('Размер')->required()->maxLength(80),
                            TextInput::make('value')->label('Стойност')->placeholder('2 × 2 м')->required()->maxLength(190),
                        ])
                        ->columns(2)
                        ->reorderableWithDragAndDrop()
                        ->addActionLabel('Добави ред')
                        ->defaultItems(0),
                ]),
            Grid::make(1)->columnSpanFull()->schema([
                TextInput::make('sort_order')->label('Подредба')->numeric()->default(0),
            ]),
            Fields::seoSection(url('/produkt').'/')->columnSpanFull(),
        ]);
    }

    private static function priceType(Get $get): ?PriceType
    {
        $value = $get('price_type');

        return $value instanceof PriceType ? $value : PriceType::tryFrom((string) $value);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('thumb')->label('')->disk('public')->square()->imageSize(48)
                    ->state(fn (Product $record) => $record->mainImage()['path'] ?? null),
                TextColumn::make('name')->label('Име')->searchable()->sortable()->wrap(),
                TextColumn::make('category.name')->label('Категория')->sortable(),
                TextColumn::make('price_label')->label('Цена')->state(fn (Product $record) => $record->priceLabel()),
                IconColumn::make('is_featured')->label('Начална')->boolean(),
                IconColumn::make('is_active')->label('Активен')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Категория')->relationship('category', 'name'),
                SelectFilter::make('price_type')->label('Вид цена')->options(PriceType::class),
                TernaryFilter::make('is_featured')->label('На началната страница'),
                TernaryFilter::make('is_active')->label('Активен'),
            ])
            ->recordActions([
                Action::make('view')->label('Виж')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->url(fn (Product $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
