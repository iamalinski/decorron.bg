<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Copies the locally stored placeholder photos (database/seeders/images) to the
 * public disk under descriptive names. PLACEHOLDER images — replace in the admin.
 */
class DemoImages
{
    /** @var array<string, string> descriptive name => source file */
    public const MAP = [
        'balonna-girlyanda-pudra' => 'placeholder-01',
        'masa-s-torta-i-balonna-arka' => 'placeholder-02',
        'portretna-balonna-dekoratsia' => 'placeholder-03',
        'tsvetna-ukrasa-za-masa' => 'placeholder-04',
        'arka-ot-balony-shampanya' => 'placeholder-05',
        'balonen-klaster-zlato' => 'placeholder-06',
        'sladka-masa-v-bezhovo' => 'placeholder-07',
        'tsvetya-i-balony-za-krashtene' => 'placeholder-08',
        'arka-za-svatben-ritual' => 'placeholder-09',
        'balonna-instalatsia-za-zala' => 'placeholder-10',
        'masa-na-mladozhentsite' => 'placeholder-11',
        'ukrasa-s-tsvetya-v-pastel' => 'placeholder-12',
        'foto-kat-s-arka' => 'placeholder-13',
        'balony-za-rozhden-den' => 'placeholder-14',
        'dekoratsia-za-detsko-parti' => 'placeholder-15',
        'tsvetna-stena-za-snimki' => 'placeholder-16',
        'arka-s-evkaliptus' => 'placeholder-17',
        'balony-v-zlatno-i-byalo' => 'placeholder-18',
        'oformlenie-na-sladka-masa' => 'placeholder-19',
        'ukrasa-za-korporativno-parti' => 'placeholder-20',
        'svatbena-arka-na-otkrito' => 'placeholder-21',
        'balonen-buket-za-masa' => 'placeholder-22',
        'detski-rozhden-den-v-pastel' => 'placeholder-23',
        'tsvetna-dekoratsia-za-bal' => 'placeholder-24',
        'veronika-alinska-decorron' => 'manager-veronika-alinska',
    ];

    /** @var array<string, string> */
    private static array $copied = [];

    public static function path(string $name): string
    {
        if (isset(self::$copied[$name])) {
            return self::$copied[$name];
        }

        $source = database_path('seeders/images/'.self::MAP[$name].'.jpg');
        $target = 'demo/'.$name.'.jpg';

        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return self::$copied[$name] = $target;
    }

    /**
     * @param  list<string>  $names
     * @return list<array{path: string, alt: string}>
     */
    public static function gallery(array $names, string $altPrefix): array
    {
        return array_values(array_map(
            fn (string $name, int $i) => ['path' => self::path($name), 'alt' => $altPrefix.' – снимка '.($i + 1)],
            $names,
            array_keys($names),
        ));
    }
}
