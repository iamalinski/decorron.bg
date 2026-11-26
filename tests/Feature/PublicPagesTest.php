<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use PHPUnit\Framework\Attributes\Test;

class PublicPagesTest extends SeededTestCase
{
    /**
     * @return array<string, array{url: string, types: list<string>}>
     */
    private function pages(): array
    {
        $product = Product::query()->where('price_type', 'range')->firstOrFail();
        $project = Project::query()->firstOrFail();
        $category = Category::query()->firstOrFail();

        return [
            'home' => ['url' => '/', 'types' => ['Organization', 'WebSite', 'WebPage', 'LocalBusiness']],
            'catalogue' => ['url' => '/ceni', 'types' => ['Organization', 'WebSite', 'CollectionPage', 'ItemList', 'BreadcrumbList']],
            'category' => ['url' => '/ceni/'.$category->slug, 'types' => ['CollectionPage', 'ItemList', 'BreadcrumbList']],
            'product' => ['url' => '/produkt/'.$product->slug, 'types' => ['WebPage', 'Product', 'BreadcrumbList']],
            'portfolio' => ['url' => '/portfolio', 'types' => ['CollectionPage', 'ItemList', 'BreadcrumbList']],
            'project' => ['url' => '/portfolio/'.$project->slug, 'types' => ['WebPage', 'CreativeWork', 'BreadcrumbList']],
            'contact' => ['url' => '/kontakti', 'types' => ['ContactPage', 'BreadcrumbList']],
            'privacy' => ['url' => '/politika-za-poveritelnost', 'types' => ['WebPage', 'BreadcrumbList']],
            'cookies' => ['url' => '/politika-za-biskvitki', 'types' => ['WebPage', 'BreadcrumbList']],
        ];
    }

    #[Test]
    public function every_public_page_has_correct_seo_basics(): void
    {
        $titles = [];
        $descriptions = [];

        foreach ($this->pages() as $name => $page) {
            $response = $this->get($page['url']);
            $response->assertOk();
            $html = $response->getContent();
            $meta = $this->meta($html);

            $this->assertStringContainsString('<html lang="bg"', $html, $name);
            $this->assertSame(1, $meta['h1'], "{$name}: exactly one H1");
            $this->assertNotSame('', $meta['title'], $name);
            $this->assertLessThanOrEqual(70, mb_strlen($meta['title']), "{$name}: title too long: {$meta['title']}");
            $this->assertStringEndsWith('Decorron', $meta['title'], $name);
            $this->assertGreaterThanOrEqual(70, mb_strlen($meta['description']), "{$name}: description too short");
            $this->assertLessThanOrEqual(160, mb_strlen($meta['description']), "{$name}: description too long");
            $this->assertSame('https://decorron.bg'.$page['url'], $meta['canonical'], $name);
            $this->assertStringStartsWith('index', $meta['robots'], $name);

            foreach (['og:title', 'og:description', 'og:image', 'og:url', 'og:type', 'og:site_name'] as $og) {
                $this->assertStringContainsString('property="'.$og.'"', $html, "{$name}: {$og}");
            }
            $this->assertStringContainsString('content="bg_BG"', $html);
            $this->assertStringContainsString('name="twitter:card"', $html);

            $types = $this->schemaTypes($html);
            foreach ($page['types'] as $type) {
                $this->assertContains($type, $types, "{$name}: JSON-LD @type {$type}");
            }

            $this->assertDoesNotMatchRegularExpression('/(?<!\p{L})(лв|BGN|лева)(?!\p{L})/u', strip_tags($html), "{$name}: contains a leva price");

            $titles[] = $meta['title'];
            $descriptions[] = $meta['description'];
        }

        $this->assertSame(count($titles), count(array_unique($titles)), 'Titles must be unique');
        $this->assertSame(count($descriptions), count(array_unique($descriptions)), 'Descriptions must be unique');
    }

    #[Test]
    public function product_offers_follow_the_price_type(): void
    {
        $offerType = function (Product $product): ?string {
            $html = $this->get('/produkt/'.$product->slug)->getContent();
            preg_match('~<script type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $m);
            $graph = json_decode($m[1], true)['@graph'];
            $node = collect($graph)->firstWhere('@type', 'Product');

            return $node['offers']['@type'] ?? null;
        };

        $fixed = Product::query()->where('price_type', 'fixed')->first();
        $range = Product::query()->where('price_type', 'range')->first();
        $request = Product::query()->where('price_type', 'request')->first();

        $this->assertSame('Offer', $offerType($fixed));
        $this->assertSame('AggregateOffer', $offerType($range));
        $this->assertNull($offerType($request));

        $html = $this->get('/produkt/'.$fixed->slug)->getContent();
        $this->assertMatchesRegularExpression('~"price":"\d+\.\d{2}","availability"~', $html);
        $this->assertStringContainsString('"priceCurrency":"EUR"', $html);
    }

    #[Test]
    public function prices_use_bulgarian_euro_format(): void
    {
        $html = $this->get('/ceni/svatba')->getContent();
        $this->assertStringContainsString("450\u{00A0}–\u{00A0}1\u{00A0}250\u{00A0}€", $html);
        $this->assertStringContainsString('По запитване', $html);

        $html = $this->get('/ceni/balonna-dekoratsia')->getContent();
        $this->assertStringContainsString("29,90\u{00A0}€", $html);
        $this->assertStringContainsString("от\u{00A0}120\u{00A0}€", $html);
    }

    #[Test]
    public function filtered_and_paginated_urls_have_correct_canonicals(): void
    {
        $meta = $this->meta($this->get('/portfolio?tip=svatba')->assertOk()->getContent());
        $this->assertSame('https://decorron.bg/portfolio', $meta['canonical']);
        $this->assertSame('noindex, follow', $meta['robots']);

        $meta = $this->meta($this->get('/ceni?page=2')->assertOk()->getContent());
        $this->assertSame('https://decorron.bg/ceni?page=2', $meta['canonical']);
        $this->assertStringStartsWith('index', $meta['robots']);

        $this->get('/ceni?page=50')->assertNotFound();
        $this->get('/portfolio?tip=nyama')->assertNotFound();
    }

    #[Test]
    public function inactive_content_is_not_public(): void
    {
        $product = Product::query()->first();
        $product->update(['is_active' => false]);
        $this->get($product->url())->assertNotFound();

        $category = Category::query()->first();
        $category->update(['is_active' => false]);
        $this->get($category->url())->assertNotFound();
    }

    #[Test]
    public function product_inquiry_button_prefills_contact_form(): void
    {
        $product = Product::query()->first();
        $this->get('/produkt/'.$product->slug)->assertSee('/kontakti?produkt='.$product->slug, false);
        $this->get('/kontakti?produkt='.$product->slug)
            ->assertOk()
            ->assertSee('value="'.e($product->name).'"', false);
    }

    #[Test]
    public function error_pages_are_branded_and_noindex(): void
    {
        $response = $this->get('/nyama-takava-stranitsa');
        $response->assertNotFound();
        $response->assertSee('Тази страница не е намерена');
        $response->assertSee('noindex', false);
        $response->assertSee('/ceni', false);
    }

    #[Test]
    public function security_headers_are_present(): void
    {
        $response = $this->get('/');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("object-src 'none'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringNotContainsString('unsafe-eval', $response->headers->get('Content-Security-Policy'));
    }
}
