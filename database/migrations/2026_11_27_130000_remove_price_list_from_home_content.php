<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The price list is no longer part of the public site (product pages are reached only via the
 * QR codes in the printed catalogue), so the home page loses its price section texts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_contents', function (Blueprint $table) {
            $table->dropColumn(['pricing_title', 'pricing_intro']);
        });

        DB::table('home_contents')
            ->where('hero_secondary_label', 'Виж цените')
            ->update(['hero_secondary_label' => 'Виж портфолиото']);

        DB::table('home_contents')->update([
            'meta_description' => DB::raw("REPLACE(meta_description, 'Ясни цени в евро.', 'Вижте нашите проекти.')"),
        ]);
        DB::table('site_settings')->update([
            'seo_description' => DB::raw("REPLACE(seo_description, 'украса с цени в евро.', 'украса, създадени с внимание към всеки детайл.')"),
        ]);
    }

    public function down(): void
    {
        Schema::table('home_contents', function (Blueprint $table) {
            $table->string('pricing_title')->nullable()->after('hero_images');
            $table->text('pricing_intro')->nullable()->after('pricing_title');
        });
    }
};
