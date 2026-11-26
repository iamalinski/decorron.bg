<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListInquiries extends ListRecords
{
    protected static string $resource = InquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Експорт в CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => $this->exportCsv()),
        ];
    }

    /**
     * Exports the inquiries matching the current table filters and search.
     */
    public function exportCsv(): StreamedResponse
    {
        $query = $this->getFilteredSortedTableQuery() ?? Inquiry::query();

        return response()->streamDownload(function () use ($query): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['№', 'Получено', 'Име', 'Телефон', 'Имейл', 'Вид събитие', 'Дата на събитието', 'Място', 'Продукт', 'Съобщение', 'Статус', 'Бележки'], ';');

            $query->clone()->chunk(200, function ($inquiries) use ($out): void {
                foreach ($inquiries as $inquiry) {
                    fputcsv($out, [
                        $inquiry->id,
                        $inquiry->created_at?->format('d.m.Y H:i'),
                        $inquiry->name,
                        $inquiry->phone,
                        $inquiry->email,
                        $inquiry->event_type,
                        $inquiry->event_date?->format('d.m.Y'),
                        $inquiry->place,
                        $inquiry->product_name,
                        $inquiry->message,
                        $inquiry->status?->getLabel(),
                        $inquiry->notes,
                    ], ';');
                }
            });

            fclose($out);
        }, 'zapitvania-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
