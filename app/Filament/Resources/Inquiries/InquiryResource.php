<?php

namespace App\Filament\Resources\Inquiries;

use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\Pages\EditInquiry;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms\Components\DatePicker;
use UnitEnum;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $modelLabel = 'запитване';

    protected static ?string $pluralModelLabel = 'Запитвания';

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        $count = Inquiry::query()->where('status', InquiryStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Нови запитвания';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Запитване')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Text::make(fn (Inquiry $record) => 'Име: '.$record->name),
                    Text::make(fn (Inquiry $record) => 'Получено: '.$record->created_at?->format('d.m.Y H:i')),
                    Text::make(fn (Inquiry $record) => 'Телефон: '.$record->phone),
                    Text::make(fn (Inquiry $record) => 'Имейл: '.$record->email),
                    Text::make(fn (Inquiry $record) => 'Вид на събитието: '.($record->event_type ?: '—')),
                    Text::make(fn (Inquiry $record) => 'Дата на събитието: '.($record->event_date?->format('d.m.Y') ?: '—')),
                    Text::make(fn (Inquiry $record) => 'Град / място: '.($record->place ?: '—')),
                    Text::make(fn (Inquiry $record) => 'Продукт: '.($record->product_name ?: '—')),
                    Text::make(fn (Inquiry $record) => 'Съобщение: '.$record->message)->columnSpanFull(),
                    Text::make(fn (Inquiry $record) => 'Съгласие с политиката: '.($record->consent_at?->format('d.m.Y H:i') ?: '—'))->columnSpanFull(),
                ]),
            Section::make('Обработка')
                ->columnSpanFull()
                ->schema([
                    Select::make('status')->label('Статус')->options(InquiryStatus::class)->required(),
                    Textarea::make('notes')->label('Вътрешни бележки')->rows(4)->helperText('Виждат се само в администрацията.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Получено')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('name')->label('Име')->searchable(),
                TextColumn::make('phone')->label('Телефон')->searchable(),
                TextColumn::make('email')->label('Имейл')->searchable()->toggleable(),
                TextColumn::make('event_type')->label('Събитие')->toggleable(),
                TextColumn::make('event_date')->label('Дата')->date('d.m.Y')->sortable()->toggleable(),
                TextColumn::make('product_name')->label('Продукт')->limit(30)->toggleable(),
                TextColumn::make('status')->label('Статус')->badge()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Статус')->options(InquiryStatus::class),
                SelectFilter::make('event_type')->label('Вид събитие')
                    ->options(array_combine(config('decorron.inquiry_event_types'), config('decorron.inquiry_event_types'))),
                Filter::make('received')
                    ->label('Период')
                    ->schema([
                        DatePicker::make('from')->label('От'),
                        DatePicker::make('until')->label('До'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->recordActions([EditAction::make()->label('Отвори')])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markInProgress')
                        ->label('Отбележи „В процес“')
                        ->action(fn (Collection $records) => $records->each->update(['status' => InquiryStatus::InProgress])),
                    BulkAction::make('markDone')
                        ->label('Отбележи „Приключено“')
                        ->action(fn (Collection $records) => $records->each->update(['status' => InquiryStatus::Done])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInquiries::route('/'),
            'edit' => EditInquiry::route('/{record}/edit'),
        ];
    }
}
