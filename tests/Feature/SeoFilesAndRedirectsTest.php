<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;

class SeoFilesAndRedirectsTest extends SeededTestCase
{
    #[Test]
    public function sitemap_lists_active_items_with_images_only(): void
    {
        $inactive = Project::query()->first();
        $inactive->update(['is_active' => false]);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();

        $this->assertNotFalse(simplexml_load_string($xml), 'sitemap is valid XML');
        $this->assertStringContainsString('<loc>https://decorron.bg/</loc>', $xml);
        $this->assertStringContainsString('<loc>https://decorron.bg/portfolio</loc>', $xml);
        $this->assertStringContainsString('<loc>https://decorron.bg/kontakti</loc>', $xml);
        $this->assertStringContainsString('<image:image>', $xml);
        $this->assertStringContainsString('<lastmod>', $xml);

        foreach (Project::query()->active()->get() as $project) {
            $this->assertStringContainsString('https://decorron.bg/portfolio/'.$project->slug.'</loc>', $xml);
        }
        $this->assertStringNotContainsString('/portfolio/'.$inactive->slug.'</loc>', $xml);

        // The price list is reached only through the printed catalogue's QR codes.
        $this->assertStringNotContainsString('/ceni', $xml);
        $this->assertStringNotContainsString('/produkt/', $xml);
    }

    #[Test]
    public function robots_txt_is_correct(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /livewire')
            ->assertSee('Sitemap: https://decorron.bg/sitemap.xml');
    }

    #[Test]
    public function unknown_urls_return_404(): void
    {
        $this->get('/produkt/nyama-takav')->assertNotFound();
        $this->get('/portfolio/nyama-takav')->assertNotFound();
    }

    #[Test]
    public function changed_slug_redirects_with_301(): void
    {
        $product = Product::query()->first();
        $old = $product->slug;
        $product->update(['slug' => 'nov-adres-na-produkta']);

        $this->get('/produkt/'.$old)->assertStatus(301)->assertRedirect('http://decorron.bg.test/produkt/nov-adres-na-produkta');
        $this->get('/produkt/nov-adres-na-produkta')->assertOk();

        $project = Project::query()->first();
        $oldProject = $project->slug;
        $project->update(['slug' => 'nov-proekt']);
        $this->get('/portfolio/'.$oldProject)->assertStatus(301);
    }

    #[Test]
    public function trailing_slash_and_uppercase_redirect_to_canonical_form(): void
    {
        // The test client strips trailing slashes, so the kernel is called directly.
        $kernel = $this->app->make(Kernel::class);

        $response = $kernel->handle(Request::create('http://decorron.bg.test/portfolio/', 'GET'));
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('http://decorron.bg.test/portfolio', $response->headers->get('Location'));

        $response = $kernel->handle(Request::create('http://decorron.bg.test/PORTFOLIO/Proekt', 'GET'));
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('http://decorron.bg.test/portfolio/proekt', $response->headers->get('Location'));
    }

    #[Test]
    public function www_and_http_redirect_to_canonical_host_in_production_mode(): void
    {
        config(['decorron.force_canonical' => true]);

        $this->get('http://www.decorron.bg/portfolio?page=2')
            ->assertStatus(301)
            ->assertRedirect('https://decorron.bg/portfolio?page=2');

        $this->get('http://decorron.bg/portfolio')
            ->assertStatus(301)
            ->assertRedirect('https://decorron.bg/portfolio');
    }

    #[Test]
    public function slugs_are_transliterated_with_official_bulgarian_rules(): void
    {
        $category = Category::query()->create(['name' => 'Рожден ден за юбиляри']);
        $this->assertSame('rozhden-den-za-yubilyari', $category->slug);

        $this->assertSame('svatba', Category::query()->where('name', 'Сватба')->value('slug'));
        $this->assertSame('krashtene', Category::query()->where('name', 'Кръщене')->value('slug'));
    }
}
