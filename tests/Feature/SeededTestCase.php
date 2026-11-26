<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Feature tests that run against the full demo content.
 */
abstract class SeededTestCase extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    protected function beforeRefreshingDatabase(): void
    {
        Storage::fake('public');
    }

    /**
     * @return array{title: string, description: string, canonical: string, robots: string, h1: int, html: string}
     */
    protected function meta(string $html): array
    {
        preg_match('~<title>(.*?)</title>~s', $html, $title);
        preg_match('~<meta name="description" content="([^"]*)"~', $html, $description);
        preg_match('~<link rel="canonical" href="([^"]*)"~', $html, $canonical);
        preg_match('~<meta name="robots" content="([^"]*)"~', $html, $robots);

        return [
            'title' => html_entity_decode($title[1] ?? '', ENT_QUOTES),
            'description' => html_entity_decode($description[1] ?? '', ENT_QUOTES),
            'canonical' => $canonical[1] ?? '',
            'robots' => $robots[1] ?? '',
            'h1' => preg_match_all('~<h1[\s>]~', $html),
            'html' => $html,
        ];
    }

    /** @return list<string> */
    protected function schemaTypes(string $html): array
    {
        preg_match('~<script type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $m);
        $this->assertNotEmpty($m, 'JSON-LD missing');
        $data = json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('https://schema.org', $data['@context']);

        return array_values(array_map(fn ($node) => $node['@type'], $data['@graph']));
    }
}
