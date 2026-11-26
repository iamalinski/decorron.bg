<?php

namespace Database\Seeders;

use App\Models\EventType;
use App\Models\Product;
use App\Models\Project;
use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;

/**
 * PLACEHOLDER demo portfolio. Replace with real projects and photos in the admin.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $types = [];
        foreach (['Рожден ден', 'Кръщене', 'Сватба', 'Абитуриентски бал', 'Корпоративно събитие', 'Бебешко парти'] as $i => $name) {
            $types[$name] = EventType::query()->updateOrCreate(['name' => $name], ['sort_order' => $i + 1]);
        }

        $projects = [
            [
                'title' => 'Първи рожден ден на Мария в пудрено розово',
                'type' => 'Рожден ден', 'date' => '2026-05-16', 'place' => 'Ресторант в центъра на Велико Търново',
                'excerpt' => 'Нежна декорация в пудрено розово и крем за първия рожден ден на Мария.',
                'description' => "Родителите на Мария искаха празник, който е нежен, но не прекалено „бебешки“. Избрахме пудрено розово, крем и малко шампанско злато.\n\nОрганичната гирлянда обгърна масата за торта, а до нея поставихме табела с името и голяма цифра 1. Фото кътът остана любимото място за снимки до края на вечерта.",
                'cover' => 'detski-rozhden-den-v-pastel',
                'gallery' => ['balonna-girlyanda-pudra', 'oformlenie-na-sladka-masa', 'balony-za-rozhden-den', 'masa-s-torta-i-balonna-arka'],
                'products' => ['Органична балонна гирлянда', 'Цифри от балони', 'Оформление на сладка маса'],
                'featured' => true,
            ],
            [
                'title' => 'Кръщене на Александър в бяло и маслинено',
                'type' => 'Кръщене', 'date' => '2026-04-25', 'place' => 'Арбанаси',
                'excerpt' => 'Спокойна декорация в бяло, крем и маслинено зелено с много евкалиптус.',
                'description' => "За кръщенето на Александър подготвихме декорация в бяло и маслинено зелено, вдъхновена от каменните къщи в Арбанаси.\n\nКръглата арка с евкалиптус и бели балони беше фон за семейните снимки, а дървената табела с името остана за спомен.",
                'cover' => 'tsvetya-i-balony-za-krashtene',
                'gallery' => ['arka-s-evkaliptus', 'ukrasa-s-tsvetya-v-pastel', 'tsvetna-ukrasa-za-masa', 'sladka-masa-v-bezhovo'],
                'products' => ['Декорация за кръщене „Нежност“', 'Табела с името на бебето', 'Кръгла арка с цветя и балони'],
                'featured' => true,
            ],
            [
                'title' => 'Сватба на Ива и Петър в Арбанаси',
                'type' => 'Сватба', 'date' => '2026-06-20', 'place' => 'Хотел в Арбанаси',
                'excerpt' => 'Изнесен ритуал с арка от цветя и вечеря на открито в топли пясъчни тонове.',
                'description' => "Ива и Петър мечтаеха за ритуал на открито с изглед към Царевец. Арката беше изработена от сухи цветя в пясъчни и кремави тонове, а пътеката – обрамчена с фенери.\n\nЗа вечерята подредихме дълга маса с ленени покривки, свещи и ниски цветни аранжировки, които не пречат на разговора.",
                'cover' => 'svatbena-arka-na-otkrito',
                'gallery' => ['arka-za-svatben-ritual', 'masa-na-mladozhentsite', 'ukrasa-s-tsvetya-v-pastel', 'arka-s-evkaliptus'],
                'products' => ['Сватбена арка за изнесен ритуал', 'Украса на маса на младоженците'],
                'featured' => true,
            ],
            [
                'title' => 'Абитуриентски бал на випуск 2026',
                'type' => 'Абитуриентски бал', 'date' => '2026-05-23', 'place' => 'Зала във Велико Търново',
                'excerpt' => 'Елегантна декорация в черно, бяло и златно за бала на випуска.',
                'description' => 'Класът избра елегантна визия в черно, бяло и златно. Изградихме голям фото кът с надпис на випуска и балонна инсталация над сцената.',
                'cover' => 'tsvetna-dekoratsia-za-bal',
                'gallery' => ['balony-v-zlatno-i-byalo', 'foto-kat-s-arka', 'balonen-klaster-zlato'],
                'products' => ['Фото кът „Пастел“', 'Неонов надпис под наем'],
                'featured' => true,
            ],
            [
                'title' => 'Коледно парти на ИТ компания',
                'type' => 'Корпоративно събитие', 'date' => '2025-12-12', 'place' => 'Хотел във Велико Търново',
                'excerpt' => 'Зимна декорация във фирмените цветове с брандирана фото стена.',
                'description' => 'Създадохме зимна атмосфера с балони в бяло и сребристо, зеленина и топли светлини. Брандираната фото стена с логото беше най-снимането място на вечерта.',
                'cover' => 'ukrasa-za-korporativno-parti',
                'gallery' => ['balonna-instalatsia-za-zala', 'tsvetna-stena-za-snimki', 'balony-v-zlatno-i-byalo'],
                'products' => ['Декорация за коледно парти', 'Фото стена с лого', 'Брандирана балонна инсталация'],
                'featured' => true,
            ],
            [
                'title' => 'Бебешко парти „Чакаме момиченце“',
                'type' => 'Бебешко парти', 'date' => '2026-03-08', 'place' => 'Частен дом, Велико Търново',
                'excerpt' => 'Малко и уютно парти с балони в пудра и крем и цветна маса.',
                'description' => 'Бъдещата майка искаше изненада за приятелките си. Подготвихме компактна декорация, която се побира в хола и се монтира за по-малко от час.',
                'cover' => 'ukrasa-s-tsvetya-v-pastel',
                'gallery' => ['balonen-buket-za-masa', 'tsvetna-ukrasa-za-masa', 'balonna-girlyanda-pudra'],
                'products' => ['Балонен букет за маса', 'Органична балонна гирлянда'],
                'featured' => true,
            ],
            [
                'title' => 'Детски рожден ден „Горски приятели“',
                'type' => 'Рожден ден', 'date' => '2026-02-14', 'place' => 'Детски център, Велико Търново',
                'excerpt' => 'Тематична декорация с горски животни, зеленина и естествени цветове.',
                'description' => 'За петия рожден ден на Никола създадохме гора от балони в зелено и бежово, с животни от картон и сладка маса с дървени елементи.',
                'cover' => 'dekoratsia-za-detsko-parti',
                'gallery' => ['balony-za-rozhden-den', 'oformlenie-na-sladka-masa', 'masa-s-torta-i-balonna-arka'],
                'products' => ['Тематична декорация за детски рожден ден', 'Оформление на сладка маса'],
                'featured' => false,
            ],
            [
                'title' => 'Сватбен ритуал на открито край Янтра',
                'type' => 'Сватба', 'date' => '2025-09-13', 'place' => 'Градина край река Янтра',
                'excerpt' => 'Лек и естествен ритуал с бели цветя, текстил и много зеленина.',
                'description' => 'Ритуалът се проведе в градина край реката. Използвахме бял текстил, зеленина и бели цветя, за да остане природата главният акцент.',
                'cover' => 'arka-za-svatben-ritual',
                'gallery' => ['svatbena-arka-na-otkrito', 'arka-s-evkaliptus', 'masa-na-mladozhentsite'],
                'products' => ['Сватбена арка за изнесен ритуал'],
                'featured' => false,
            ],
        ];

        foreach ($projects as $i => $data) {
            $project = Project::query()->updateOrCreate(
                ['title' => $data['title']],
                [
                    'event_type_id' => $types[$data['type']]->id,
                    'event_date' => $data['date'],
                    'place' => $data['place'],
                    'excerpt' => $data['excerpt'],
                    'description' => $data['description'],
                    'cover' => DemoImages::path($data['cover']),
                    'cover_alt' => $data['title'].' – декорация от Decorron',
                    'gallery' => DemoImages::gallery($data['gallery'], $data['title']),
                    'is_featured' => $data['featured'],
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ],
            );

            $project->products()->sync(Product::query()->whereIn('name', $data['products'])->pluck('id'));
        }
    }
}
