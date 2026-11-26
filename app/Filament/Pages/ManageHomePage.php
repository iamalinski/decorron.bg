<?php

namespace App\Filament\Pages;

use App\Filament\Support\Fields;
use App\Models\HomeContent;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageHomePage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Начална страница';

    protected static ?string $title = 'Начална страница';

    protected static ?string $slug = 'nachalna-stranitsa';

    protected static string|UnitEnum|null $navigationGroup = 'Съдържание';

    protected static ?int $navigationSort = 0;

    protected static function modelClass(): string
    {
        return HomeContent::class;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('home')->columnSpanFull()->persistTabInQueryString()->tabs([
                Tab::make('Начало (hero)')->schema([
                    TextInput::make('hero_tag')->label('Малък надпис')->placeholder('Велико Търново · България')->maxLength(80),
                    TextInput::make('hero_title')->label('Заглавие (H1)')->required()->maxLength(90),
                    Textarea::make('hero_text')->label('Подзаглавие')->rows(3)->maxLength(240),
                    Grid::make(2)->schema([
                        TextInput::make('hero_primary_label')->label('Текст на основния бутон')->maxLength(40),
                        TextInput::make('hero_secondary_label')->label('Текст на втория линк')->maxLength(40),
                    ]),
                    Fields::gallery('hero_images', 'nachalo', 'първата 1200 × 1600 px (3:4), другите 1200 × 1200 px', 'Снимки (до 3)')
                        ->maxItems(3)
                        ->helperText('Първата снимка е най-голямата и се зарежда приоритетно.'),
                ]),
                Tab::make('Секции')->schema([
                    TextInput::make('pricing_title')->label('Цени – заглавие')->maxLength(90),
                    Textarea::make('pricing_intro')->label('Цени – въведение')->rows(2),
                    TextInput::make('work_title')->label('Нашата работа – заглавие')->maxLength(90),
                    Textarea::make('work_intro')->label('Нашата работа – въведение')->rows(2),
                    TextInput::make('testimonials_title')->label('Отзиви – заглавие')->maxLength(90),
                    TextInput::make('contact_title')->label('Контакти – заглавие')->maxLength(90),
                    Textarea::make('contact_intro')->label('Контакти – въведение')->rows(2),
                ]),
                Tab::make('За нас')->schema([
                    TextInput::make('about_title')->label('Заглавие')->maxLength(90),
                    Textarea::make('about_text')->label('Текст')->rows(8)->helperText('Оставете празен ред между абзаците.'),
                    Grid::make(2)->schema([
                        TextInput::make('manager_name')->label('Име на управителя'),
                        TextInput::make('manager_role')->label('Длъжност'),
                    ]),
                    Textarea::make('manager_quote')->label('Цитат')->rows(2)->maxLength(240),
                    Grid::make(2)->schema(Fields::imageWithAlt('manager_photo', 'manager_photo_alt', 'Снимка на управителя', 'nachalo', '1000 × 1250 px (4:5)')),
                    Repeater::make('facts')->label('Факти (до 3)')
                        ->schema([
                            TextInput::make('value')->label('Стойност')->placeholder('200+')->required()->maxLength(12),
                            TextInput::make('label')->label('Описание')->placeholder('подредени събития')->required()->maxLength(40),
                        ])
                        ->columns(2)->maxItems(3)->reorderableWithDragAndDrop()->addActionLabel('Добави факт'),
                    TextInput::make('process_title')->label('Процес – заглавие')->maxLength(90),
                    Repeater::make('process')->label('Стъпки на процеса')
                        ->schema([
                            TextInput::make('title')->label('Стъпка')->required()->maxLength(40),
                            Textarea::make('text')->label('Описание')->rows(2)->maxLength(200),
                        ])
                        ->maxItems(6)->reorderableWithDragAndDrop()->addActionLabel('Добави стъпка'),
                ]),
                Tab::make('SEO')->schema([
                    TextInput::make('meta_title')->label('Мета заглавие')->maxLength(70)->live(debounce: 400)
                        ->helperText(fn (?string $state) => Fields::counter($state, 50, 60)),
                    Textarea::make('meta_description')->label('Мета описание')->rows(3)->maxLength(300)->live(debounce: 400)
                        ->helperText(fn (?string $state) => Fields::counter($state, 140, 160)),
                ]),
            ]),
        ]);
    }
}
