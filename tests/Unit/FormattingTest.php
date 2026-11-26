<?php

namespace Tests\Unit;

use App\Support\Price;
use App\Support\Transliterator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class FormattingTest extends TestCase
{
    #[Test]
    public function euro_prices_follow_bulgarian_conventions(): void
    {
        $nbsp = "\u{00A0}";
        $this->assertSame("150{$nbsp}€", Price::euro(150));
        $this->assertSame("1{$nbsp}250{$nbsp}€", Price::euro(1250));
        $this->assertSame("49,90{$nbsp}€", Price::euro(49.9));
        $this->assertSame("12{$nbsp}500,50{$nbsp}€", Price::euro('12500.50'));
        $this->assertSame('150.00', Price::machine(150));
        $this->assertSame('49.90', Price::machine(49.9));
    }

    #[Test]
    public function transliteration_follows_the_official_bulgarian_system(): void
    {
        $this->assertSame('rozhden-den', Transliterator::slug('Рожден ден'));
        $this->assertSame('krashtene', Transliterator::slug('Кръщене'));
        $this->assertSame('sofia', Transliterator::slug('София'));
        $this->assertSame('shtastie', Transliterator::slug('Щастие'));
        $this->assertSame('balonna-dekoratsia', Transliterator::slug('Балонна декорация'));
        $this->assertSame('foto-kat-pastel', Transliterator::slug('Фото кът „Пастел“'));
        $this->assertSame('yuli-tsvetya', Transliterator::slug('Юли цветя'));
    }
}
