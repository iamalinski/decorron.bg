<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Support\Fields;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $modelLabel = 'проект';

    protected static ?string $pluralModelLabel = 'Портфолио';

    protected static ?string $navigationLabel = 'Портфолио';

    protected static string|UnitEnum|null $navigationGroup = 'Съдържание';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Проект')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Fields::titleWithSlug('title', 'Заглавие')->columnSpanFull(),
                    Select::make('event_type_id')
                        ->label('Вид събитие')
                        ->relationship('eventType', 'name')
                        ->searchable()
                        ->preload()
                        ->createOptionForm([TextInput::make('name')->label('Име')->required()]),
                    DatePicker::make('event_date')->label('Дата')->native(false)->displayFormat('d.m.Y'),
                    TextInput::make('place')->label('Място')->maxLength(190),
                    TextInput::make('youtube_url')
                        ->label('YouTube видео (по избор)')
                        ->url()
                        ->placeholder('https://www.youtube.com/watch?v=…')
                        ->regex('~(youtu\.be/|youtube\.com/)~'),
                    Textarea::make('excerpt')->label('Кратко описание')->rows(2)->maxLength(300)->columnSpanFull(),
                    RichEditor::make('description')
                        ->label('История на проекта')
                        ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'h2', 'h3', 'undo', 'redo'])
                        ->columnSpanFull(),
                    Select::make('products')
                        ->label('Използвани продукти')
                        ->helperText('Показват се на страницата на проекта като вътрешни връзки към каталога.')
                        ->relationship('products', 'name')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->columnSpanFull(),
                    Grid::make(3)->columnSpanFull()->schema([
                        Toggle::make('is_featured')->label('Показвай на началната страница')->inline(false),
                        Toggle::make('is_active')->label('Активен')->default(true)->inline(false),
                        TextInput::make('sort_order')->label('Подредба')->numeric()->default(0),
                    ]),
                ]),
            Section::make('Снимки')
                ->columnSpanFull()
                ->schema([
                    Grid::make(2)->schema(Fields::imageWithAlt('cover', 'cover_alt', 'Корица', 'portfolio', '1920 × 1080 px (16:9) или 1600 × 1200 px', true)),
                    Fields::gallery('gallery', 'portfolio', 'минимум 1600 px по дългата страна'),
                ]),
            Fields::seoSection(url('/portfolio').'/')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('cover')->label('')->disk('public')->square()->imageSize(48),
                TextColumn::make('title')->label('Заглавие')->searchable()->sortable()->wrap(),
                TextColumn::make('eventType.name')->label('Вид')->sortable(),
                TextColumn::make('event_date')->label('Дата')->date('d.m.Y')->sortable(),
                IconColumn::make('is_featured')->label('Начална')->boolean(),
                IconColumn::make('is_active')->label('Активен')->boolean(),
            ])
            ->filters([
                SelectFilter::make('event_type_id')->label('Вид събитие')->relationship('eventType', 'name'),
            ])
            ->recordActions([
                Action::make('view')->label('Виж')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->url(fn (Project $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
