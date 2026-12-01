<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds the Google Tag Manager container ID and sets the site's container.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('gtm_id')->nullable()->after('ga4_id');
        });

        DB::table('site_settings')->whereNull('gtm_id')->update(['gtm_id' => 'GTM-NN5S6NJV']);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('gtm_id');
        });
    }
};
