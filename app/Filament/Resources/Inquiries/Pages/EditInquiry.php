<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Enums\InquiryStatus;
use App\Filament\Resources\Inquiries\InquiryResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditInquiry extends EditRecord
{
    protected static string $resource = InquiryResource::class;

    public function getTitle(): string
    {
        return 'Запитване от '.$this->getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reply')
                ->label('Отговори по имейл')
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(fn () => 'mailto:'.$this->getRecord()->email.'?subject='.rawurlencode('Вашето запитване към Decorron')),
            Action::make('call')
                ->label('Обади се')
                ->icon(Heroicon::OutlinedPhone)
                ->url(fn () => 'tel:'.preg_replace('/[^0-9+]/', '', $this->getRecord()->phone)),
            DeleteAction::make(),
        ];
    }

    /**
     * Opening a new inquiry moves it to "В процес" automatically.
     */
    protected function afterFill(): void
    {
        $record = $this->getRecord();
        if ($record->status === InquiryStatus::New) {
            $record->update(['status' => InquiryStatus::InProgress]);
            $this->data['status'] = InquiryStatus::InProgress;
        }
    }
}
