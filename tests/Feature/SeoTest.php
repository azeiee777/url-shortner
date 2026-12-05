<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private function document(string $html): \DOMXPath
    {
        $previous = libxml_use_internal_errors(true);
        $document = new \DOMDocument();
        $document->loadHTML($html, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return new \DOMXPath($document);
    }

    public function test_sitemap_pages_have_unique_metadata_valid_schema_and_consistent_navigation(): void
    {
        config(['app.env' => 'production', 'app.url' => 'https://tinyurls.in']);
        $sitemap = simplexml_load_file(public_path('sitemap.xml'));
        $titles = $descriptions = [];
        $this->assertCount(11, $sitemap->url);
        foreach ($sitemap->url as $entry) {
            $canonical = (string) $entry->loc;
            $path = parse_url($canonical, PHP_URL_PATH);
            $response = $this->get($path)->assertOk()->assertDontSee('site-header-home', false);
            $response->assertSee('Zehn Technology')->assertSee('Sector 132')->assertSee('zehntechnology@gmail.com');
            $dom = $this->document($response->getContent());
            $this->assertSame(1, $dom->query('//h1')->length, $path . ' must have one main heading');
            $this->assertSame(1, $dom->query('//link[@rel="canonical"]')->length);
            $this->assertSame($canonical, $dom->evaluate('string(//link[@rel="canonical"]/@href)'));
            $this->assertStringStartsWith('index, follow', $dom->evaluate('string(//meta[@name="robots"]/@content)'));
            $title = $dom->evaluate('string(//title)');
            $description = $dom->evaluate('string(//meta[@name="description"]/@content)');
            $this->assertNotEmpty($description);
            $this->assertNotContains($title, $titles);
            $this->assertNotContains($description, $descriptions);
            $this->assertSame($title, $dom->evaluate('string(//meta[@property="og:title"]/@content)'));
            $this->assertSame($description, $dom->evaluate('string(//meta[@property="og:description"]/@content)'));
            $this->assertSame($canonical, $dom->evaluate('string(//meta[@property="og:url"]/@content)'));
            $schemas = $dom->query('//script[@type="application/ld+json"]');
            $this->assertSame(1, $schemas->length);
            $schema = json_decode($schemas->item(0)->textContent, true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('https://schema.org', $schema['@context']);
            $this->assertSame('Zehn Technology', $schema['@graph'][0]['name']);
            $this->assertSame('Sector 132', $schema['@graph'][0]['address']['streetAddress']);
            $titles[] = $title;
            $descriptions[] = $description;
        }
    }

    public function test_query_variants_share_a_canonical_and_private_pages_are_not_indexable(): void
    {
        config(['app.env' => 'production', 'app.url' => 'https://tinyurls.in']);
        $dom = $this->document($this->get('/pricing?interval=lifetime&utm_source=test')->assertOk()->getContent());
        $this->assertSame('https://tinyurls.in/pricing', $dom->evaluate('string(//link[@rel="canonical"]/@href)'));
        foreach (['/login', '/register', '/forgot-password', '/dashboard', '/billing/manage'] as $path) {
            $this->get($path)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $this->get('/missing-short-link')->assertNotFound()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertDontSee('adsbygoogle.js', false);
        config(['app.env' => 'local']);
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_social_assets_exist_and_old_personal_attribution_is_removed(): void
    {
        $this->assertFileExists(public_path('images/tinyurls-mark.svg'));
        [$width, $height] = getimagesize(public_path('images/tinyurls-social.png'));
        $this->assertSame([1200, 630], [$width, $height]);
        [$width, $height] = getimagesize(public_path('images/apple-touch-icon.png'));
        $this->assertSame([180, 180], [$width, $height]);
        $this->get('/about')->assertDontSee('Abdul Ajij Ansari')->assertDontSee('help@abdulajij.in');
    }

    public function test_metadata_ampersands_are_not_double_encoded(): void
    {
        $dom = $this->document($this->get('/')->assertOk()->getContent());
        $title = 'Free URL Shortener & Custom Short Links | TinyUrls';
        $this->assertSame($title, $dom->evaluate('string(//title)'));
        $this->assertSame($title, $dom->evaluate('string(//meta[@property="og:title"]/@content)'));
        $schema = json_decode($dom->query('//script[@type="application/ld+json"]')->item(0)->textContent, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($title, $schema['@graph'][2]['name']);
    }
}
