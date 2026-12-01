<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Replaces the placeholder phone number and the old Gmail address with the real contact details.
     * Values already changed in the admin are left alone.
     */
    public function up(): void
    {
        DB::table('site_settings')->where('phone', '+359 888 000 000')->update(['phone' => '+359 897 868 360']);
        DB::table('site_settings')->where('email', 'office.decorron@gmail.com')->update(['email' => 'office@decorron.bg']);
        DB::table('site_settings')->where('notification_email', 'office.decorron@gmail.com')->update(['notification_email' => 'office@decorron.bg']);

        foreach (DB::table('site_settings')->get(['id', 'privacy_policy', 'cookie_policy']) as $row) {
            DB::table('site_settings')->where('id', $row->id)->update([
                'privacy_policy' => str_replace('office.decorron@gmail.com', 'office@decorron.bg', (string) $row->privacy_policy),
                'cookie_policy' => str_replace('office.decorron@gmail.com', 'office@decorron.bg', (string) $row->cookie_policy),
            ]);
        }
    }

    /**
     * The old values were placeholders, so there is nothing to restore.
     */
    public function down(): void
    {
        //
    }
};
