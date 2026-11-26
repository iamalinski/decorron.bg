<?php

namespace Database\Seeders;

use App\Enums\PriceType;
use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;

/**
 * TEST DATA ONLY: long Bulgarian strings used by the Playwright layout tests.
 * Run with: php artisan db:seed --class=StressTestSeeder
 * Remove these records before launch (Admin → Продукти / Портфолио, names start with „Тест:“).
 */
class StressTestSeeder extends Seeder
{
    public const LONG_PRODUCT = 'Тест: Абитуриентскодекоративнаинсталация с балони, цветя и светлини за големи зали';

    public const LONG_PROJECT = 'Тест: Абитуриентскодекоративнаинсталация за випуск с много дълго заглавие на проекта';

    public function run(): void
    {
        $category = Category::query()->where('name', 'Балонна декорация')->firstOrFail();

        Product::query()->updateOrCreate(
            ['slug' => 'test-dalag-produkt'],
            [
                'category_id' => $category->id,
                'name' => self::LONG_PRODUCT,
                'short_description' => 'Абитуриентскодекоративнаинсталация – описание с много дълга дума, което проверява пренасянето на текста в картите.',
                'description' => 'Абитуриентскодекоративнаинсталация. Този продукт съществува само за автоматичните тестове на оформлението.',
                'price_type' => PriceType::Range,
                'price' => 1250,
                'price_max' => 12500,
                'gallery' => DemoImages::gallery(['portretna-balonna-dekoratsia', 'balonen-klaster-zlato'], 'Тестов продукт'),
                'included' => [
                    ['label' => 'Размер на абитуриентскодекоративнаинсталацията', 'value' => 'Абитуриентскодекоративнаинсталация'],
                ],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 999,
            ],
        );

        Project::query()->updateOrCreate(
            ['slug' => 'test-dalag-proekt'],
            [
                'title' => self::LONG_PROJECT,
                'event_type_id' => null,
                'place' => 'Абитуриентскодекоративнаинсталация',
                'excerpt' => 'Тестов проект с дълги думи.',
                'description' => 'Абитуриентскодекоративнаинсталация.',
                'cover' => DemoImages::path('portretna-balonna-dekoratsia'),
                'cover_alt' => 'Тестов проект',
                'gallery' => DemoImages::gallery(['portretna-balonna-dekoratsia', 'balonen-klaster-zlato', 'arka-s-evkaliptus', 'balony-v-zlatno-i-byalo'], 'Тестов проект'),
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 999,
            ],
        );
    }
}
