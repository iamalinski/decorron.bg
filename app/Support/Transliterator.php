<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Official Bulgarian transliteration (Закон за транслитерацията, 2009).
 */
class Transliterator
{
    /** @var array<string, string> */
    private const MAP = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ж' => 'zh',
        'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f',
        'х' => 'h', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sht', 'ъ' => 'a', 'ь' => 'y',
        'ю' => 'yu', 'я' => 'ya',
    ];

    public static function transliterate(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        // "ия" at the end of a word is transliterated as "ia" (e.g. "София" → "sofia").
        $text = preg_replace('/ия(?=$|[^\p{L}])/u', 'ia', $text);

        return strtr($text, self::MAP);
    }

    public static function slug(string $text): string
    {
        return Str::slug(self::transliterate($text), '-', 'en');
    }
}
