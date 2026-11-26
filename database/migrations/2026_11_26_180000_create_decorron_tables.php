<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('intro')->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $this->seoColumns($table);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('price_type', 20)->default('fixed');
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('price_max', 10, 2)->nullable();
            $table->json('gallery')->nullable();
            $table->json('included')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $this->seoColumns($table);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('event_date')->nullable();
            $table->string('place')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('description')->nullable();
            $table->string('cover')->nullable();
            $table->string('cover_alt')->nullable();
            $table->json('gallery')->nullable();
            $table->string('youtube_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $this->seoColumns($table);
            $table->timestamps();
        });

        Schema::create('product_project', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'project_id']);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('event_type')->nullable();
            $table->text('text');
            $table->string('photo')->nullable();
            $table->string('photo_alt')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 50);
            $table->string('email');
            $table->string('event_type')->nullable();
            $table->date('event_date')->nullable();
            $table->string('place')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name')->nullable();
            $table->text('message');
            $table->timestamp('consent_at')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('notes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('favicon')->nullable();
            $table->string('og_image')->nullable();
            $table->string('email')->nullable();
            $table->string('notification_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('working_hours')->nullable();
            $table->json('opening_hours')->nullable();
            $table->string('map_url')->nullable();
            $table->string('price_range')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('tagline')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->string('gsc_verification')->nullable();
            $table->string('ga4_id')->nullable();
            $table->string('meta_pixel_id')->nullable();
            $table->longText('privacy_policy')->nullable();
            $table->longText('cookie_policy')->nullable();
            $table->timestamps();
        });

        Schema::create('home_contents', function (Blueprint $table) {
            $table->id();
            $table->string('hero_tag')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_text')->nullable();
            $table->string('hero_primary_label')->nullable();
            $table->string('hero_secondary_label')->nullable();
            $table->json('hero_images')->nullable();
            $table->string('pricing_title')->nullable();
            $table->text('pricing_intro')->nullable();
            $table->string('work_title')->nullable();
            $table->text('work_intro')->nullable();
            $table->string('about_title')->nullable();
            $table->longText('about_text')->nullable();
            $table->string('manager_name')->nullable();
            $table->string('manager_role')->nullable();
            $table->text('manager_quote')->nullable();
            $table->string('manager_photo')->nullable();
            $table->string('manager_photo_alt')->nullable();
            $table->json('facts')->nullable();
            $table->string('process_title')->nullable();
            $table->json('process')->nullable();
            $table->string('testimonials_title')->nullable();
            $table->string('contact_title')->nullable();
            $table->text('contact_intro')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->string('old_slug');
            $table->timestamps();
            $table->unique(['model_type', 'old_slug']);
            $table->index(['model_type', 'model_id']);
        });
    }

    private function seoColumns(Blueprint $table): void
    {
        $table->string('meta_title')->nullable();
        $table->string('meta_description', 500)->nullable();
        $table->string('og_image')->nullable();
    }

    public function down(): void
    {
        foreach (['slug_redirects', 'home_contents', 'site_settings', 'inquiries', 'testimonials', 'product_project', 'projects', 'products', 'categories', 'event_types'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
