<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->delete();

        SiteSetting::query()->create(array_merge(SiteSetting::defaults(), [
            'phone' => '+359 897 868 360',
            'gtm_id' => 'GTM-NN5S6NJV',
            'seo_title' => 'Декорация за събития във Велико Търново | Decorron',
            'seo_description' => 'Decorron създава декорация за рождени дни, кръщенета, сватби и корпоративни събития във Велико Търново. Балонни арки, фото кътове и украса, създадени с внимание към всеки детайл.',
            'privacy_policy' => $this->privacyPolicy(),
            'cookie_policy' => $this->cookiePolicy(),
        ]));
    }

    /**
     * Legal texts shared with the migration that updates live sites (resources/legal).
     */
    private function privacyPolicy(): string
    {
        return file_get_contents(resource_path('legal/privacy-policy.html'));
    }

    private function cookiePolicy(): string
    {
        return file_get_contents(resource_path('legal/cookie-policy.html'));
    }
}
