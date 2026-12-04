<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Replaces the sample privacy and cookie policies with the final texts from resources/legal.
 * Only texts that still carry the sample note are replaced, so a policy already rewritten
 * in the admin stays untouched.
 */
return new class extends Migration
{
    private const SAMPLE_NOTE = 'Текстът е примерен';

    public function up(): void
    {
        $texts = [
            'privacy_policy' => file_get_contents(resource_path('legal/privacy-policy.html')),
            'cookie_policy' => file_get_contents(resource_path('legal/cookie-policy.html')),
        ];

        DB::table('site_settings')->get(['id', 'privacy_policy', 'cookie_policy'])->each(function (object $row) use ($texts): void {
            $changes = collect($texts)
                ->filter(fn (string $text, string $column) => blank($row->{$column}) || str_contains((string) $row->{$column}, self::SAMPLE_NOTE))
                ->all();

            if ($changes !== []) {
                DB::table('site_settings')->where('id', $row->id)->update($changes);
            }
        });

        SiteSetting::flushCache();
    }

    public function down(): void
    {
        //
    }
};
