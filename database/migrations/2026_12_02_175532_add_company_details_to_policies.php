<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Names the registered company (Декорон ЕООД, ЕИК 208923550) as the data controller and
 * describes Google reCAPTCHA in the policies already stored on the live site. Only the
 * original seeded sentences are replaced, so texts edited in the admin stay untouched.
 */
return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const PRIVACY_REPLACEMENTS = [
        '<p>Тази политика описва как Decorron („ние“)' => '<p>Тази политика описва как Декорон ЕООД (Decorron, „ние“)',
        '<p>Decorron, гр. Велико Търново, България. Имейл за връзка: <a href="mailto:office@decorron.bg">office@decorron.bg</a>.</p>' => '<p>Декорон ЕООД, ЕИК 208923550, със седалище и адрес на управление: гр. Велико Търново 5000, ул. „Димитър Благоев“ № 10, вх. Д, ет. 6, ап. 20. Имейл за връзка: <a href="mailto:office@decorron.bg">office@decorron.bg</a>, телефон: +359 897 868 360.</p>',
        '<h2>Колко дълго ги пазим</h2>' => '<h2>Защита от спам (Google reCAPTCHA)</h2>
<p>Формата за запитване е защитена с Google reCAPTCHA. Услугата анализира взаимодействието с формата – IP адрес, данни за браузъра и устройството, движения на курсора – за да различи хора от автоматизирани програми. Данните се обработват от Google Ireland Limited съгласно <a href="https://policies.google.com/privacy">Политиката за поверителност</a> и <a href="https://policies.google.com/terms">Общите условия</a> на Google. Правното основание е законният ни интерес да предпазим сайта от злоупотреби.</p>
<h2>Колко дълго ги пазим</h2>',
    ];

    /**
     * @var array<string, string>
     */
    private const COOKIE_REPLACEMENTS = [
        '<p>Сайтът на Decorron използва' => '<p>Сайтът на Декорон ЕООД (Decorron) използва',
        '(сесия и защита от фалшиви заявки). Те не могат да бъдат изключени.</p>' => '(сесия и защита от фалшиви заявки). Формата за запитване използва и Google reCAPTCHA, която може да постави бисквитки, за да разпознае автоматизиран трафик. Тези бисквитки не могат да бъдат изключени.</p>',
    ];

    public function up(): void
    {
        DB::table('site_settings')->get(['id', 'privacy_policy', 'cookie_policy'])->each(function (object $row): void {
            $privacy = (string) $row->privacy_policy;
            if (! str_contains($privacy, 'reCAPTCHA')) {
                $privacy = strtr($privacy, self::PRIVACY_REPLACEMENTS);
            }

            $cookies = (string) $row->cookie_policy;
            if (! str_contains($cookies, 'reCAPTCHA')) {
                $cookies = strtr($cookies, self::COOKIE_REPLACEMENTS);
            }

            DB::table('site_settings')->where('id', $row->id)->update([
                'privacy_policy' => $privacy,
                'cookie_policy' => $cookies,
            ]);
        });

        SiteSetting::flushCache();
    }

    public function down(): void
    {
        //
    }
};
