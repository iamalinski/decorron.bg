<?php

namespace App\Filament\Pages;

use App\Filament\Support\Fields;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSettings extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Настройки';

    protected static ?string $title = 'Настройки';

    protected static ?string $slug = 'nastroyki';

    protected static string|UnitEnum|null $navigationGroup = 'Система';

    protected static ?int $navigationSort = 1;

    protected static function modelClass(): string
    {
        return SiteSetting::class;
    }

    public function form(Schema $schema): Schema
    {
        $days = [
            'Monday' => 'Понеделник', 'Tuesday' => 'Вторник', 'Wednesday' => 'Сряда', 'Thursday' => 'Четвъртък',
            'Friday' => 'Петък', 'Saturday' => 'Събота', 'Sunday' => 'Неделя',
        ];

        return $schema->components([
            Tabs::make('settings')->columnSpanFull()->persistTabInQueryString()->tabs([
                Tab::make('Контакти')->icon(Heroicon::OutlinedPhone)->columns(2)->schema([
                    TextInput::make('email')->label('Публичен имейл')->email()->required(),
                    TextInput::make('notification_email')->label('Имейл за известия за запитвания')->email()->required()
                        ->helperText('Тук се изпращат новите запитвания от сайта.'),
                    TextInput::make('phone')->label('Телефон')->tel()->helperText('Например +359 888 123 456. Показва се в сайта и в бутона „Обадете се“.'),
                    TextInput::make('city')->label('Град')->required(),
                    TextInput::make('region')->label('Област'),
                    TextInput::make('map_url')->label('Линк към Google Maps')->url(),
                    TextInput::make('working_hours')->label('Работно време (текст)')->placeholder('Понеделник – събота, 10:00 – 19:00')->columnSpanFull(),
                    Repeater::make('opening_hours')
                        ->label('Работно време за Google (структурирани данни)')
                        ->schema([
                            CheckboxList::make('days')->label('Дни')->options($days)->columns(4)->columnSpanFull(),
                            TimePicker::make('opens')->label('От')->seconds(false),
                            TimePicker::make('closes')->label('До')->seconds(false),
                        ])
                        ->columns(2)
                        ->addActionLabel('Добави интервал')
                        ->columnSpanFull(),
                    TextInput::make('price_range')->label('Ценови клас (за Google)')->placeholder('€€')->maxLength(10),
                    TextInput::make('tagline')->label('Кратко мото (footer)')->maxLength(160),
                ]),
                Tab::make('Социални мрежи')->icon(Heroicon::OutlinedShare)->columns(2)->schema([
                    TextInput::make('instagram_url')->label('Instagram')->url(),
                    TextInput::make('facebook_url')->label('Facebook')->url(),
                    TextInput::make('tiktok_url')->label('TikTok')->url(),
                    TextInput::make('youtube_url')->label('YouTube')->url(),
                ]),
                Tab::make('Лого и икони')->icon(Heroicon::OutlinedSparkles)->columns(2)->schema([
                    Fields::image('logo_light', 'Лого – светла версия (за тъмен фон)', 'brand', 'SVG или PNG, височина поне 72 px')
                        ->acceptedFileTypes([...Fields::IMAGE_TYPES, 'image/svg+xml'])->imageEditor(false),
                    Fields::image('logo_dark', 'Лого – тъмна версия (за светъл фон)', 'brand', 'SVG или PNG, височина поне 72 px')
                        ->acceptedFileTypes([...Fields::IMAGE_TYPES, 'image/svg+xml'])->imageEditor(false),
                    Fields::image('favicon', 'Favicon (SVG)', 'brand', 'квадратен SVG')
                        ->acceptedFileTypes(['image/svg+xml'])->imageEditor(false)
                        ->helperText('Ако не е качен, се използва вграденият монограм.'),
                    Fields::image('og_image', 'Изображение за споделяне по подразбиране', 'seo', '1200 × 630 px')
                        ->helperText('Ако не е качено, се използва генерираното брандирано изображение.'),
                ]),
                Tab::make('SEO и анализ')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    TextInput::make('seo_title')->label('Заглавие по подразбиране')->maxLength(70)->live(debounce: 400)
                        ->helperText(fn (?string $state) => Fields::counter($state, 50, 60)),
                    Textarea::make('seo_description')->label('Описание по подразбиране')->rows(3)->maxLength(300)->live(debounce: 400)
                        ->helperText(fn (?string $state) => Fields::counter($state, 140, 160)),
                    TextInput::make('gsc_verification')->label('Google Search Console – код за потвърждение')
                        ->helperText('Само стойността на content от мета тага google-site-verification.'),
                    Section::make('Анализ (зарежда се само след съгласие за бисквитки)')->columns(2)->schema([
                        TextInput::make('gtm_id')->label('Google Tag Manager ID')->placeholder('GTM-XXXXXXX')->regex('/^GTM-[A-Z0-9]+$/'),
                        TextInput::make('ga4_id')->label('Google Analytics 4 ID')->placeholder('G-XXXXXXXXXX')->regex('/^G-[A-Z0-9]+$/'),
                        TextInput::make('meta_pixel_id')->label('Meta Pixel ID')->numeric(),
                    ]),
                ]),
                Tab::make('Политики')->icon(Heroicon::OutlinedDocumentText)->schema([
                    RichEditor::make('privacy_policy')->label('Политика за поверителност')
                        ->toolbarButtons(['h2', 'h3', 'bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo']),
                    RichEditor::make('cookie_policy')->label('Политика за бисквитки')
                        ->toolbarButtons(['h2', 'h3', 'bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo']),
                ]),
            ]),
        ]);
    }
}
