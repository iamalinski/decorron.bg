<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * PLACEHOLDER testimonials. Replace with real client reviews (with permission).
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Деница и Иван', 'event_type' => 'Кръщене', 'text' => 'Вероника усети точно какво искаме, още преди да успеем да го обясним. Декорацията беше нежна, подредена и изглеждаше прекрасно на всяка снимка.'],
            ['name' => 'Ива Петрова', 'event_type' => 'Сватба', 'text' => 'Арката за ритуала беше по-красива, отколкото си я представяхме. Всичко беше монтирано навреме и ние не мислихме за нищо в деня на сватбата.'],
            ['name' => 'Мартин Георгиев', 'event_type' => 'Корпоративно събитие', 'text' => 'Професионално отношение от първото запитване до демонтажа. Колегите още говорят за фото стената от коледното парти.'],
            ['name' => 'Силвия Николова', 'event_type' => 'Рожден ден', 'text' => 'Децата бяха във възторг от горската тема, а ние – от вниманието към всеки детайл. Със сигурност ще се обърнем към Decorron отново.'],
            ['name' => 'Елена Стоянова', 'event_type' => 'Бебешко парти', 'text' => 'Бързо, красиво и без излишно напрежение. Получих точно декорацията, която исках, в рамките на бюджета ми.'],
        ];

        foreach ($items as $i => $item) {
            Testimonial::query()->updateOrCreate(['name' => $item['name']], $item + ['is_active' => true, 'sort_order' => $i + 1]);
        }
    }
}
