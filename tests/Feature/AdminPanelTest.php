<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;

class AdminPanelTest extends SeededTestCase
{
    #[Test]
    public function guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    #[Test]
    public function seeded_admin_can_open_every_admin_page(): void
    {
        $admin = User::query()->where('email', 'admin@decorron.bg')->firstOrFail();
        Inquiry::query()->create([
            'name' => 'Тест', 'phone' => '0888', 'email' => 't@example.com', 'message' => 'Съобщение за тест.', 'consent_at' => now(),
        ]);

        $this->actingAs($admin);

        $urls = [
            '/admin',
            '/admin/products', '/admin/products/create', '/admin/products/'.Product::query()->first()->id.'/edit',
            '/admin/categories', '/admin/categories/create', '/admin/categories/'.Category::query()->first()->id.'/edit',
            '/admin/projects', '/admin/projects/create', '/admin/projects/'.Project::query()->first()->id.'/edit',
            '/admin/testimonials', '/admin/event-types', '/admin/users',
            '/admin/inquiries', '/admin/inquiries/'.Inquiry::query()->first()->id.'/edit',
            '/admin/nastroyki', '/admin/nachalna-stranitsa',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/admin/inquiries')->assertSee('Запитвания');
    }

    #[Test]
    public function settings_survive_a_serializing_cache_store(): void
    {
        // Laravel 13 refuses to unserialize objects from the cache; settings must be cached as arrays.
        config(['cache.default' => 'file']);
        SiteSetting::query()->firstOrFail()->update(['phone' => '+359 877 555 444']);

        SiteSetting::current();
        $memo = new \ReflectionProperty(SiteSetting::class, 'memo');
        $memo->setValue(null, null);

        $this->assertSame('+359 877 555 444', SiteSetting::current()->phone);
        $this->assertTrue(SiteSetting::current()->exists);
        SiteSetting::flushCache();
    }

    #[Test]
    public function saving_settings_clears_the_cached_settings(): void
    {
        $this->actingAs(User::query()->firstOrFail());
        $this->assertSame('+359 897 868 360', SiteSetting::current()->phone);

        Livewire::test(ManageSettings::class)
            ->set('data.phone', '+359 899 111 222')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('+359 899 111 222', SiteSetting::current()->phone);
        $this->get('/')->assertSee('+359 899 111 222');
    }
}
