<?php

namespace App\Services;

use App\Enums\PriceType;
use App\Models\Category;
use App\Models\HomeContent;
use App\Models\Product;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Support\Price;
use Illuminate\Support\Collection;

/**
 * Builds a single linked JSON-LD @graph for the current page from the database.
 */
class SchemaService
{
    private string $webPageType = 'WebPage';

    /** @var list<array<string, mixed>> */
    private array $nodes = [];

    /** @var array<string, mixed> */
    private array $webPageExtra = [];

    public function __construct(private SeoService $seo, private ImageService $images) {}

    public function base(): string
    {
        return config('decorron.public_url');
    }

    public function id(string $fragment): string
    {
        return $this->base().'/#'.$fragment;
    }

    public function pageType(string $type): self
    {
        $this->webPageType = $type;

        return $this;
    }

    /** @param array<string, mixed> $node */
    public function add(array $node): self
    {
        $this->nodes[] = $node;

        return $this;
    }

    /** @param array<string, mixed> $extra */
    public function webPage(array $extra): self
    {
        $this->webPageExtra = array_merge($this->webPageExtra, $extra);

        return $this;
    }

    public function imageUrl(?string $path): ?string
    {
        return $path ? SeoService::toPublicUrl($this->images->fallbackUrl($path)) : null;
    }

    public function publicUrl(string $url): string
    {
        return SeoService::toPublicUrl($url);
    }

    public function localBusiness(): self
    {
        $settings = SiteSetting::current();
        $home = HomeContent::current();
        $heroImage = $home->galleryItems('hero_images')[0]['path'] ?? null;

        $node = [
            '@type' => 'LocalBusiness',
            '@id' => $this->id('localbusiness'),
            'name' => 'Decorron',
            'description' => $this->seo->getDescription(),
            'url' => $this->base().'/',
            'parentOrganization' => ['@id' => $this->id('organization')],
            'email' => $settings->email,
            'telephone' => $settings->phone,
            'priceRange' => $settings->price_range ?: '€€',
            'currenciesAccepted' => 'EUR',
            'image' => $this->imageUrl($heroImage) ?? $this->seo->getImageUrl(),
            'logo' => $this->publicUrl(asset('icon-512.png')),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $settings->city ?: 'Велико Търново',
                'addressRegion' => $settings->region ?: 'Велико Търново',
                'addressCountry' => 'BG',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Велико Търново'],
                ['@type' => 'AdministrativeArea', 'name' => 'Област Велико Търново'],
                ['@type' => 'Country', 'name' => 'България'],
            ],
            'sameAs' => array_values($settings->socialLinks()),
        ];

        $hours = collect($settings->opening_hours ?? SiteSetting::defaults()['opening_hours'])
            ->filter(fn ($row) => ! empty($row['opens']) && ! empty($row['closes']))
            ->map(fn ($row) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => array_map(fn ($d) => 'https://schema.org/'.$d, (array) ($row['days'] ?? [])),
                'opens' => $row['opens'],
                'closes' => $row['closes'],
            ])->values()->all();
        if ($hours) {
            $node['openingHoursSpecification'] = $hours;
        }
        if ($settings->map_url) {
            $node['hasMap'] = $settings->map_url;
        }

        return $this->add(array_filter($node, fn ($v) => $v !== null && $v !== ''));
    }

    /** @param Collection<int, Product> $products */
    public function productList(Collection $products, string $name): self
    {
        $this->pageType('CollectionPage');

        return $this->add([
            '@type' => 'ItemList',
            '@id' => $this->seo->getCanonical().'#itemlist',
            'name' => $name,
            'numberOfItems' => $products->count(),
            'itemListElement' => $products->values()->map(fn (Product $product, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $this->publicUrl($product->url()),
                'name' => $product->name,
            ])->all(),
        ])->webPage(['mainEntity' => ['@id' => $this->seo->getCanonical().'#itemlist']]);
    }

    /** @param Collection<int, Project> $projects */
    public function projectList(Collection $projects): self
    {
        $this->pageType('CollectionPage');

        return $this->add([
            '@type' => 'ItemList',
            '@id' => $this->seo->getCanonical().'#itemlist',
            'name' => 'Портфолио',
            'numberOfItems' => $projects->count(),
            'itemListElement' => $projects->values()->map(fn (Project $project, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $this->publicUrl($project->url()),
                'name' => $project->title,
            ])->all(),
        ])->webPage(['mainEntity' => ['@id' => $this->seo->getCanonical().'#itemlist']]);
    }

    public function product(Product $product): self
    {
        $url = $this->publicUrl($product->url());
        $images = collect($product->galleryItems())->map(fn ($item) => $this->imageUrl($item['path']))->filter()->values()->all();

        $node = [
            '@type' => 'Product',
            '@id' => $url.'#product',
            'name' => $product->name,
            'description' => SeoService::trimDescription($product->short_description ?: strip_tags((string) $product->description), 500),
            'url' => $url,
            'category' => $product->category?->name,
            'brand' => ['@type' => 'Brand', 'name' => 'Decorron'],
            'sku' => 'DEC-'.str_pad((string) $product->id, 4, '0', STR_PAD_LEFT),
        ];
        if ($images) {
            $node['image'] = $images;
        }

        $seller = ['@id' => $this->id('organization')];
        if ($product->hasPrice()) {
            if ($product->price_type === PriceType::Range && $product->price_max) {
                $node['offers'] = [
                    '@type' => 'AggregateOffer',
                    'priceCurrency' => 'EUR',
                    'lowPrice' => Price::machine($product->price),
                    'highPrice' => Price::machine($product->price_max),
                    'offerCount' => 1,
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url,
                    'seller' => $seller,
                ];
            } else {
                $offer = [
                    '@type' => 'Offer',
                    'priceCurrency' => 'EUR',
                    'price' => Price::machine($product->price),
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url,
                    'seller' => $seller,
                ];
                if ($product->price_type === PriceType::From) {
                    $offer['priceSpecification'] = [
                        '@type' => 'UnitPriceSpecification',
                        'priceCurrency' => 'EUR',
                        'price' => Price::machine($product->price),
                        'minPrice' => Price::machine($product->price),
                    ];
                }
                $node['offers'] = $offer;
            }
        }

        $this->webPage(['mainEntity' => ['@id' => $url.'#product']]);

        return $this->add(array_filter($node, fn ($v) => $v !== null));
    }

    public function project(Project $project): self
    {
        $url = $this->publicUrl($project->url());
        $paths = array_filter(array_merge([$project->cover], array_column($project->galleryItems(), 'path')));
        $alts = array_merge([$project->cover_alt], array_column($project->galleryItems(), 'alt'));

        $images = [];
        foreach (array_values(array_unique($paths)) as $i => $path) {
            $dims = $this->images->dimensions($path);
            $images[] = array_filter([
                '@type' => 'ImageObject',
                'url' => $this->imageUrl($path),
                'contentUrl' => $this->imageUrl($path),
                'caption' => $alts[$i] ?? $project->title,
                'width' => $dims['width'] ?? null,
                'height' => $dims['height'] ?? null,
            ]);
        }

        $node = array_filter([
            '@type' => 'CreativeWork',
            '@id' => $url.'#work',
            'name' => $project->title,
            'headline' => $project->title,
            'description' => SeoService::trimDescription($project->excerpt ?: strip_tags((string) $project->description), 500),
            'url' => $url,
            'dateCreated' => $project->event_date?->toDateString(),
            'genre' => $project->eventType?->name,
            'locationCreated' => $project->place ? ['@type' => 'Place', 'name' => $project->place] : null,
            'creator' => ['@id' => $this->id('organization')],
            'inLanguage' => 'bg',
            'image' => $images ?: null,
        ]);

        if ($videoId = $project->youtubeId()) {
            $node['video'] = ['@id' => $url.'#video'];
            $this->add([
                '@type' => 'VideoObject',
                '@id' => $url.'#video',
                'name' => $project->title,
                'description' => $node['description'] ?? $project->title,
                'thumbnailUrl' => 'https://i.ytimg.com/vi/'.$videoId.'/hqdefault.jpg',
                'uploadDate' => ($project->event_date ?? $project->created_at)->toIso8601String(),
                'embedUrl' => 'https://www.youtube-nocookie.com/embed/'.$videoId,
                'contentUrl' => 'https://www.youtube.com/watch?v='.$videoId,
            ]);
        }

        $this->webPage(['mainEntity' => ['@id' => $url.'#work']]);

        return $this->add($node);
    }

    /** @return array<string, mixed> */
    public function graph(): array
    {
        $settings = SiteSetting::current();
        $canonical = $this->seo->getCanonical();
        $breadcrumbs = $this->seo->getBreadcrumbs();

        $graph = [
            array_filter([
                '@type' => 'Organization',
                '@id' => $this->id('organization'),
                'name' => 'Decorron',
                'url' => $this->base().'/',
                'logo' => [
                    '@type' => 'ImageObject',
                    '@id' => $this->id('logo'),
                    'url' => $this->publicUrl(asset('icon-512.png')),
                    'width' => 512,
                    'height' => 512,
                ],
                'email' => $settings->email,
                'telephone' => $settings->phone,
                'founder' => ['@type' => 'Person', 'name' => 'Вероника Алинска', 'jobTitle' => 'Управител'],
                'sameAs' => array_values($settings->socialLinks()),
            ]),
            [
                '@type' => 'WebSite',
                '@id' => $this->id('website'),
                'url' => $this->base().'/',
                'name' => 'Decorron',
                'inLanguage' => 'bg',
                'publisher' => ['@id' => $this->id('organization')],
            ],
        ];

        $webPage = array_merge([
            '@type' => $this->webPageType,
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $this->seo->getTitle(),
            'description' => $this->seo->getDescription(),
            'inLanguage' => 'bg',
            'isPartOf' => ['@id' => $this->id('website')],
            'about' => ['@id' => $this->id('organization')],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $this->seo->getImageUrl()],
        ], $this->webPageExtra);

        if (count($breadcrumbs) > 1) {
            $webPage['breadcrumb'] = ['@id' => $canonical.'#breadcrumb'];
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical.'#breadcrumb',
                'itemListElement' => collect($breadcrumbs)->values()->map(fn ($crumb, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $this->publicUrl($crumb['url']),
                ])->all(),
            ];
        }

        $graph[] = $webPage;

        return ['@context' => 'https://schema.org', '@graph' => array_merge($graph, $this->nodes)];
    }

    public function toJson(): string
    {
        return json_encode($this->graph(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
