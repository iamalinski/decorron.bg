<?php

use App\Models\HomeContent;
use App\Services\ImageService;
use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Migrations\Migration;

/**
 * Home page "About" updates: facts, manager role, service area and the new manager photo.
 * Only values that still match the old texts are changed, so edits made in the admin stay.
 */
return new class extends Migration
{
    public function up(): void
    {
        $home = HomeContent::query()->first();
        if (! $home) {
            return;
        }

        $home->facts = array_map(function (array $fact): array {
            if (($fact['label'] ?? '') === 'подредени събития') {
                $fact['label'] = 'събития';
            }
            if (($fact['label'] ?? '') === 'години опит' && ($fact['value'] ?? '') === '7') {
                $fact['value'] = '5+';
            }

            return $fact;
        }, (array) $home->facts);

        if ($home->manager_role === 'Управител и дизайнер') {
            $home->manager_role = 'Управител и декоратор';
        }

        $home->about_text = str_replace('празници в цяла Северна България', 'празници във Велико Търново и региона', (string) $home->about_text);

        if (in_array($home->manager_photo, [null, '', 'demo/veronika-alinska.jpg'], true)) {
            $home->manager_photo = DemoImages::path('veronika-alinska-decorron');
        }

        // Saving generates the WebP/AVIF variants of the new photo.
        $home->save();
        app(ImageService::class)->generate($home->manager_photo);
    }

    public function down(): void
    {
        //
    }
};
