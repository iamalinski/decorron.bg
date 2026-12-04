<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use PHPUnit\Framework\Attributes\Test;

class PublicPagesTest extends SeededTestCase
{
    /**
     * @return array<string, array{url: string, types: list<string>}>
     */
    private function pages(): array
    {
        $project = Project::query()->firstOrFail();

        return [
            'home' => ['url' => '/', 'types' => ['Organization', 'WebSite', 'WebPage', 'LocalBusiness']],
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
    public function the_price_list_is_not_part_of_the_public_site(): void
    {
        $this->get('/ceni')->assertNotFound();
        $this->get('/ceni/svatba')->assertNotFound();

        foreach (['/', '/portfolio', '/portfolio/'.Project::query()->firstOrFail()->slug, '/kontakti', '/nyama-takava-stranitsa'] as $url) {
            $html = $this->get($url)->getContent();
            $this->assertStringNotContainsString('/ceni', $html, $url);
            $this->assertStringNotContainsString('/produkt/', $html, $url);
            $this->assertDoesNotMatchRegularExpression('/(?<!\p{L})цени(?!\p{L})/u', mb_strtolower(strip_tags($html)), $url);
        }

        $this->get('/kontakti')->assertDontSee('id="f-product"', false);
    }

    #[Test]
    public function product_pages_stay_reachable_by_url_but_are_not_indexed(): void
    {
        $product = Product::query()->where('price_type', 'range')->firstOrFail();

        $html = $this->get('/produkt/'.$product->slug)->assertOk()->getContent();
        $meta = $this->meta($html);

        $this->assertSame(1, $meta['h1']);
        $this->assertSame('noindex, follow', $meta['robots']);
        $this->assertSame('https://decorron.bg/produkt/'.$product->slug, $meta['canonical']);
        $this->assertContains('Product', $this->schemaTypes($html));
        $this->assertStringNotContainsString('/ceni', $html);
    }

    #[Test]
    public function prices_use_bulgarian_euro_format(): void
    {
        $label = fn (string $slug) => $this->get('/produkt/'.$slug)->getContent();

        $this->assertStringContainsString("450\u{00A0}–\u{00A0}1\u{00A0}250\u{00A0}€", $label('svatbena-arka-za-iznesen-ritual'));
        $this->assertStringContainsString('По запитване', $label('palna-svatbena-dekoratsia-na-zala'));
        $this->assertStringContainsString("29,90\u{00A0}€", $label('baloni-s-heliy-komplekt-ot-10'));
        $this->assertStringContainsString("от\u{00A0}120\u{00A0}€", $label('organichna-balonna-girlyanda'));
    }

    #[Test]
    public function filtered_and_paginated_urls_have_correct_canonicals(): void
    {
        $meta = $this->meta($this->get('/portfolio?tip=svatba')->assertOk()->getContent());
        $this->assertSame('https://decorron.bg/portfolio', $meta['canonical']);
        $this->assertSame('noindex, follow', $meta['robots']);

        $this->get('/portfolio?tip=nyama')->assertNotFound();
    }

    #[Test]
    public function inactive_content_is_not_public(): void
    {
        $product = Product::query()->first();
        $product->update(['is_active' => false]);
        $this->get($product->url())->assertNotFound();

        $other = Product::query()->whereKeyNot($product->getKey())->first();
        $other->category->update(['is_active' => false]);
        $this->get($other->url())->assertNotFound();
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
        $response->assertSee('/portfolio', false);
        $response->assertDontSee('/ceni', false);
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

    #[Test]
    public function settings_fall_back_to_defaults_when_the_database_is_unreachable(): void
    {
        $default = config('database.default');
        config([
            'database.connections.unreachable' => ['driver' => 'sqlite', 'database' => base_path('storage/does-not-exist/none.sqlite'), 'prefix' => ''],
            'database.default' => 'unreachable',
        ]);
        SiteSetting::flushCache();

        try {
            $settings = SiteSetting::current();
        } finally {
            config(['database.default' => $default]);
            SiteSetting::flushCache();
        }

        $this->assertSame('office@decorron.bg', $settings->email);
        $this->assertSame('+359 897 868 360', $settings->phone);
    }

    #[Test]
    public function google_tag_manager_waits_for_consent_and_is_allowed_by_the_policy(): void
    {
        SiteSetting::query()->firstOrFail()->update(['gtm_id' => 'GTM-TEST123']);
        SiteSetting::flushCache();

        $response = $this->get('/');

        $response->assertSee('data-gtm="GTM-TEST123"', false);
        $response->assertDontSee('googletagmanager.com/gtm.js', false);
        $this->assertStringContainsString('https://www.googletagmanager.com', $response->headers->get('Content-Security-Policy'));
    }

    #[Test]
    public function the_policies_name_the_company_and_list_the_cookies_without_the_sample_note(): void
    {
        $privacy = $this->get(route('policy.privacy'));
        $privacy->assertOk();
        $privacy->assertSee('Декорон ЕООД, ЕИК 208923550');
        $privacy->assertSee('Комисията за защита на личните данни');
        $privacy->assertDontSee('Текстът е примерен');

        $cookies = $this->get(route('policy.cookies'));
        $cookies->assertSee('decorron-session');
        $cookies->assertSee('_GRECAPTCHA');
        $cookies->assertSee('Настройки за бисквитки');
        $cookies->assertDontSee('Текстът е примерен');
    }

    #[Test]
    public function the_footer_offers_cookie_settings_only_when_analytics_are_configured(): void
    {
        SiteSetting::current()->update(['gtm_id' => 'GTM-TEST123', 'ga4_id' => null, 'meta_pixel_id' => null]);
        $this->get('/')->assertSee('data-consent-open', false);

        SiteSetting::current()->update(['gtm_id' => null]);
        $this->get('/')->assertDontSee('data-consent-open', false);
    }

    #[Test]
    public function the_hero_and_decor_photos_can_be_switched(): void
    {
        config(['decorron.hero' => 'brand', 'decorron.decor_photos' => true]);
        $brand = $this->get('/');
        $brand->assertSee('class="hero hero--photo hero--brand"', false);
        $brand->assertSee('images/hero/brand/hero-mobile-864.avif 864w', false);
        $brand->assertDontSee('hero__balloons', false);
        $this->get('/portfolio')
            ->assertSee('images/decor/intro-light-1536.avif', false)
            ->assertSee('images/decor/band-dark-1536.avif', false);

        config(['decorron.hero' => 'green']);
        $this->get('/')->assertSee('images/hero/green/hero-desktop-1536.jpg', false);

        config(['decorron.hero' => 'balloons', 'decorron.decor_photos' => false]);
        $balloons = $this->get('/');
        $balloons->assertDontSee('hero--photo', false);
        $balloons->assertSee('hero__balloons', false);
        $balloons->assertSee('btn-row btn-row--center', false);
        $this->get('/portfolio')->assertDontSee('images/decor/', false);
    }
}
