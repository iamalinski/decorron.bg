<?php

namespace Database\Seeders;

use App\Enums\PriceType;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;

/**
 * PLACEHOLDER demo catalogue: categories, products and prices are examples
 * written for the first run. Replace them with the real offer in the admin.
 */
class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Балонна декорация',
                'intro' => 'Органични гирлянди, букети и балонни инсталации в подбрани цветове – за всяко събитие във Велико Търново и региона.',
                'body' => "Балонната декорация е най-бързият начин да промените усещането в една зала. Работим с качествени матови и хромирани балони, които запазват формата си през целия празник.\n\nКомбинираме ги със сухи цветя, евкалиптус и текстил, за да постигнем мек и завършен вид, който стои добре и на снимки.",
                'image' => 'balonna-girlyanda-pudra',
                'meta_description' => 'Балонна декорация във Велико Търново: органични гирлянди, букети и балонни инсталации. Вижте цените в евро и изпратете запитване до Decorron.',
            ],
            [
                'name' => 'Арки и фото кътове',
                'intro' => 'Кръгли и класически арки, фото стени и кътове за снимки, които се превръщат в центъра на празника.',
                'body' => 'Всеки фото кът се проектира според мястото и броя гости. Осигуряваме конструкцията, монтажа и демонтажа, така че вие да мислите само за снимките.',
                'image' => 'foto-kat-s-arka',
                'meta_description' => 'Арки от балони и цветя и фото кътове под наем във Велико Търново. Декорация за сватби, рождени дни и фирмени събития с цени в евро.',
            ],
            [
                'name' => 'Кръщене',
                'intro' => 'Нежна декорация за кръщене в светли тонове – за църквата, ресторанта и сладката маса.',
                'body' => 'Подготвяме декорация за кръщене, която е спокойна и елегантна: пастелни балони, свежи или сухи цветя, табела с името на детето и внимателно подредена маса.',
                'image' => 'tsvetya-i-balony-za-krashtene',
                'meta_description' => 'Декорация за кръщене във Велико Търново: балони, цветя, табела с име и сладка маса. Нежни пастелни цветове и цени в евро.',
            ],
            [
                'name' => 'Рожден ден',
                'intro' => 'Декорация за детски и юбилейни рождени дни – от букет балони до цялостно тематично парти.',
                'body' => 'За детските рождени дни създаваме тематична украса с любимите герои и цветове на детето. За юбилеи и възрастни предлагаме изчистена декорация в златно, бяло и шампанско.',
                'image' => 'balony-za-rozhden-den',
                'meta_description' => 'Декорация за рожден ден във Велико Търново: тематични детски партита, цифри от балони и сладка маса. Вижте цените в евро.',
            ],
            [
                'name' => 'Сватба',
                'intro' => 'Сватбена декорация за ритуал, зала и маса на младоженците, създадена около вашата история.',
                'body' => "Сватбената декорация започва с разговор за стила, цветовете и мястото. След това подготвяме концепция, мостри и точен план за монтажа в деня на сватбата.\n\nРаботим в ресторанти, хотели и на открито във Велико Търново, Арбанаси и околността.",
                'image' => 'arka-za-svatben-ritual',
                'meta_description' => 'Сватбена декорация във Велико Търново и Арбанаси: арки за ритуал, украса на зала и маса на младоженците. Цени в евро.',
            ],
            [
                'name' => 'Корпоративни събития',
                'intro' => 'Брандирана декорация за фирмени партита, откривания, конференции и коледни събития.',
                'body' => 'Съчетаваме фирмените цветове с елегантна украса, за да изглежда събитието ви професионално и запомнящо се. Монтажът се извършва в удобен за вас час.',
                'image' => 'ukrasa-za-korporativno-parti',
                'meta_description' => 'Декорация за корпоративни събития във Велико Търново: брандирани балонни инсталации, фото стени с лого и коледна украса.',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $i => $data) {
            $categoryModels[$data['name']] = Category::query()->updateOrCreate(
                ['name' => $data['name']],
                [
                    'intro' => $data['intro'],
                    'body' => $data['body'],
                    'image' => DemoImages::path($data['image']),
                    'image_alt' => $data['name'].' от Decorron',
                    'meta_description' => $data['meta_description'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ],
            );
        }

        foreach ($this->products() as $i => $data) {
            $images = $data['images'];
            unset($data['images']);
            $category = $categoryModels[$data['category']];
            unset($data['category']);

            Product::query()->updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, [
                    'category_id' => $category->id,
                    'gallery' => DemoImages::gallery($images, $data['name']),
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]),
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function products(): array
    {
        $included = fn (string $size, string $colors, string $setup, string $lead) => [
            ['label' => 'Размер', 'value' => $size],
            ['label' => 'Цветове', 'value' => $colors],
            ['label' => 'Монтаж', 'value' => $setup],
            ['label' => 'Срок за изработка', 'value' => $lead],
        ];

        return [
            [
                'category' => 'Балонна декорация',
                'name' => 'Органична балонна гирлянда',
                'short_description' => 'Гирлянда от балони в различни размери, допълнена със зеленина.',
                'description' => "Органичната гирлянда е създадена от балони в няколко размера, подредени свободно и естествено. Подходяща е за стена, маса или вход на зала.\n\nЦената е за 2 метра гирлянда в до три цвята по ваш избор.",
                'price_type' => PriceType::From, 'price' => 120,
                'included' => $included('от 2 метра', 'до 3 цвята по избор', 'Включен във Велико Търново', '3–5 дни'),
                'is_featured' => true,
                'images' => ['balonna-girlyanda-pudra', 'balonen-klaster-zlato', 'balony-v-zlatno-i-byalo'],
            ],
            [
                'category' => 'Балонна декорация',
                'name' => 'Балонен букет за маса',
                'short_description' => 'Компактен букет от пет балона с тежест и панделка.',
                'description' => 'Балонният букет е лесен начин да подчертаете масата с подаръци или торта. Изработва се с балони с хелий и стабилна декоративна тежест.',
                'price_type' => PriceType::Fixed, 'price' => 35,
                'included' => $included('височина около 1,5 м', 'по избор', 'Взимане от студиото или доставка', '1–2 дни'),
                'images' => ['balonen-buket-za-masa', 'balony-za-rozhden-den'],
            ],
            [
                'category' => 'Балонна декорация',
                'name' => 'Балони с хелий – комплект от 10',
                'short_description' => 'Десет матови балона с хелий и сатенени панделки.',
                'description' => 'Класически комплект балони с хелий, който стои във въздуха поне 12 часа. Подходящ за изненади, фотосесии и малки празници у дома.',
                'price_type' => PriceType::Fixed, 'price' => 29.90,
                'included' => $included('балони 30 см', 'пастелни или металик', 'Взимане от студиото', 'в същия ден при заявка до 12:00'),
                'images' => ['balony-v-zlatno-i-byalo', 'balonen-klaster-zlato'],
            ],
            [
                'category' => 'Арки и фото кътове',
                'name' => 'Кръгла арка с цветя и балони',
                'short_description' => 'Метална кръгла арка, украсена с балони и сухи цветя.',
                'description' => 'Кръглата арка е любим фон за снимки на сватби, кръщенета и рождени дни. Украсата се съобразява с цветовата гама на събитието.',
                'price_type' => PriceType::Range, 'price' => 220, 'price_max' => 380,
                'included' => $included('диаметър 2 м', 'по концепция', 'Включени монтаж и демонтаж', '5–7 дни'),
                'is_featured' => true,
                'images' => ['arka-ot-balony-shampanya', 'arka-s-evkaliptus', 'foto-kat-s-arka'],
            ],
            [
                'category' => 'Арки и фото кътове',
                'name' => 'Фото кът „Пастел“',
                'short_description' => 'Фото стена с балони, цветя и декоративни елементи.',
                'description' => 'Цялостен фото кът с фон, балонна инсталация и декоративни подиуми. Създаден е да изглежда добре както на живо, така и в кадър.',
                'price_type' => PriceType::From, 'price' => 260,
                'is_featured' => true,
                'included' => $included('ширина около 2,5 м', 'пастелна гама', 'Включени монтаж и демонтаж', '5–7 дни'),
                'images' => ['foto-kat-s-arka', 'tsvetna-stena-za-snimki'],
            ],
            [
                'category' => 'Арки и фото кътове',
                'name' => 'Неонов надпис под наем',
                'short_description' => 'Светещ надпис за фото кът – „Happy Birthday“, „Love“ и други.',
                'description' => 'Неоновият надпис добавя топла светлина към фото кътовете. Наемът е за едно събитие, с доставка и монтаж в рамките на града.',
                'price_type' => PriceType::Fixed, 'price' => 60,
                'included' => $included('ширина 60–90 см', 'топло бяло или розово', 'Доставка във Велико Търново', 'при наличност'),
                'images' => ['tsvetna-stena-za-snimki', 'foto-kat-s-arka'],
            ],
            [
                'category' => 'Кръщене',
                'name' => 'Декорация за кръщене „Нежност“',
                'short_description' => 'Пастелни балони, цветя и табела с името на детето.',
                'description' => 'Пакетът включва балонна гирлянда, украса на масата за торта и табела с името на детето. Цветовете се съобразяват с поканите и тортата.',
                'price_type' => PriceType::From, 'price' => 180,
                'included' => $included('гирлянда 2,5 м и маса', 'бяло, крем, пудра или синьо', 'Включени монтаж и демонтаж', '5–7 дни'),
                'is_featured' => true,
                'images' => ['tsvetya-i-balony-za-krashtene', 'ukrasa-s-tsvetya-v-pastel', 'tsvetna-ukrasa-za-masa'],
            ],
            [
                'category' => 'Кръщене',
                'name' => 'Табела с името на бебето',
                'short_description' => 'Табела от дърво или плексиглас с ръчно изработен надпис.',
                'description' => 'Персонализирана табела, която остава за спомен след празника. Изработва се по ваш избор на шрифт и цвят.',
                'price_type' => PriceType::Fixed, 'price' => 45,
                'included' => $included('40 × 60 см', 'по избор', 'Взимане от студиото', '7 дни'),
                'images' => ['ukrasa-s-tsvetya-v-pastel', 'tsvetya-i-balony-za-krashtene'],
            ],
            [
                'category' => 'Кръщене',
                'name' => 'Цялостна украса на зала за кръщене',
                'short_description' => 'Декорация на входа, масите, сладката маса и фото кът.',
                'description' => 'Цялостна концепция за залата – от посрещането на гостите до масата за торта. Цената зависи от размера на залата и броя маси.',
                'price_type' => PriceType::OnRequest, 'price' => null,
                'included' => $included('по проект', 'по концепция', 'Включени монтаж и демонтаж', '2–3 седмици'),
                'images' => ['tsvetna-ukrasa-za-masa', 'tsvetya-i-balony-za-krashtene'],
            ],
            [
                'category' => 'Рожден ден',
                'name' => 'Тематична декорация за детски рожден ден',
                'short_description' => 'Балони, фон и сладка маса в любимата тема на детето.',
                'description' => 'Създаваме тематична украса – горски животни, космос, принцеси или любим анимационен герой – с фон, балони и подредена маса.',
                'price_type' => PriceType::Range, 'price' => 150, 'price_max' => 320,
                'included' => $included('фон 2 м и маса', 'по темата', 'Включени монтаж и демонтаж', '5–7 дни'),
                'is_featured' => true,
                'images' => ['dekoratsia-za-detsko-parti', 'detski-rozhden-den-v-pastel', 'balony-za-rozhden-den'],
            ],
            [
                'category' => 'Рожден ден',
                'name' => 'Цифри от балони',
                'short_description' => 'Голяма цифра от фолио, пълна с хелий.',
                'description' => 'Фолиева цифра с височина 100 см, която стои във въздуха няколко дни. Може да бъде допълнена с букет от балони.',
                'price_type' => PriceType::Fixed, 'price' => 40,
                'included' => $included('височина 100 см', 'златно, сребърно или розово злато', 'Взимане от студиото', '1–2 дни'),
                'images' => ['balony-za-rozhden-den', 'balony-v-zlatno-i-byalo'],
            ],
            [
                'category' => 'Рожден ден',
                'name' => 'Оформление на сладка маса',
                'short_description' => 'Подредена маса за торта и десерти с текстил и стойки.',
                'description' => 'Осигуряваме покривка, стойки, табелки и малка балонна или цветна украса, за да изглежда масата с десерти завършена.',
                'price_type' => PriceType::From, 'price' => 140,
                'included' => $included('маса до 2 м', 'по концепция', 'Включени монтаж и демонтаж', '3–5 дни'),
                'images' => ['oformlenie-na-sladka-masa', 'sladka-masa-v-bezhovo', 'masa-s-torta-i-balonna-arka'],
            ],
            [
                'category' => 'Сватба',
                'name' => 'Сватбена арка за изнесен ритуал',
                'short_description' => 'Арка с цветя и текстил за церемония на открито.',
                'description' => "Арката е изработена от свежи или сухи цветя и лек текстил. Подходяща е за ритуали в градини, хотели и ресторанти с изглед.\n\nВ цената са включени пътеката, декорацията на столовете за младоженците и монтажът.",
                'price_type' => PriceType::Range, 'price' => 450, 'price_max' => 1250,
                'included' => $included('ширина до 2,5 м', 'по концепция', 'Включени монтаж и демонтаж', '3–4 седмици'),
                'is_featured' => true,
                'images' => ['arka-za-svatben-ritual', 'svatbena-arka-na-otkrito', 'arka-s-evkaliptus'],
            ],
            [
                'category' => 'Сватба',
                'name' => 'Украса на маса на младоженците',
                'short_description' => 'Цветна украса, текстил и свещи за главната маса.',
                'description' => 'Главната маса е във всеки кадър от вечерта. Подреждаме я с цветя, свещи и текстил в цветовете на сватбата.',
                'price_type' => PriceType::From, 'price' => 280,
                'included' => $included('маса до 4 м', 'по концепция', 'Включени монтаж и демонтаж', '2–3 седмици'),
                'images' => ['masa-na-mladozhentsite', 'ukrasa-s-tsvetya-v-pastel'],
            ],
            [
                'category' => 'Сватба',
                'name' => 'Пълна сватбена декорация на зала',
                'short_description' => 'Цялостна концепция за ритуал, зала, маси и фото кът.',
                'description' => 'Изготвяме концепция, мостри и план за цялата сватба. Цената се определя след оглед на залата и уточняване на броя гости.',
                'price_type' => PriceType::OnRequest, 'price' => null,
                'included' => $included('по проект', 'по концепция', 'Включени монтаж и демонтаж', '1–2 месеца'),
                'images' => ['masa-na-mladozhentsite', 'arka-za-svatben-ritual'],
            ],
            [
                'category' => 'Корпоративни събития',
                'name' => 'Брандирана балонна инсталация',
                'short_description' => 'Балонна инсталация във фирмените цветове с лого.',
                'description' => 'Инсталация от балони във фирмените цветове, с отпечатано лого или надпис. Подходяща за откривания, конференции и фирмени празници.',
                'price_type' => PriceType::From, 'price' => 350,
                'included' => $included('по проект', 'фирмени цветове', 'Включени монтаж и демонтаж', '7–10 дни'),
                'images' => ['balonna-instalatsia-za-zala', 'ukrasa-za-korporativno-parti'],
            ],
            [
                'category' => 'Корпоративни събития',
                'name' => 'Фото стена с лого',
                'short_description' => 'Брандирана стена за снимки с балонна рамка.',
                'description' => 'Фото стена с печат на логото, рамкирана с балони или зеленина. Стабилна конструкция за закрити и открити пространства.',
                'price_type' => PriceType::Fixed, 'price' => 390,
                'included' => $included('2 × 2,4 м', 'фирмени цветове', 'Включени монтаж и демонтаж', '7–10 дни'),
                'images' => ['tsvetna-stena-za-snimki', 'balonna-instalatsia-za-zala'],
            ],
            [
                'category' => 'Корпоративни събития',
                'name' => 'Декорация за коледно парти',
                'short_description' => 'Зимна украса на зала, маси и вход за фирмено тържество.',
                'description' => 'Коледна декорация с балони, зеленина и светлини. Цената зависи от размера на залата и желаните елементи.',
                'price_type' => PriceType::OnRequest, 'price' => null,
                'included' => $included('по проект', 'златно, бяло, зелено', 'Включени монтаж и демонтаж', '2–3 седмици'),
                'images' => ['ukrasa-za-korporativno-parti', 'balony-v-zlatno-i-byalo'],
            ],
        ];
    }
}
