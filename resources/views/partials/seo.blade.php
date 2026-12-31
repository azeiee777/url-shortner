@php
    $seoTitle = trim(strip_tags(html_entity_decode($__env->yieldContent('title', 'Free URL Shortener & Custom Short Links | TinyUrls'), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $seoDescription = trim(strip_tags(html_entity_decode($__env->yieldContent('meta_description', 'Free URL shortener with custom links, QR codes and click analytics. Every link shows where it leads before it opens.'), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    $seoCanonical = \App\Support\Seo::canonical();
    $seoBase = \App\Support\Seo::baseUrl();
    $seoImage = trim($__env->yieldContent('social_image')) ?: $seoBase . '/images/tinyurls-social.png';
    $seoImageAlt = trim(html_entity_decode($__env->yieldContent('social_image_alt'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: 'TinyUrls: free short links and QR codes';
    $seoUrl = trim($__env->yieldContent('social_url')) ?: (\App\Support\Seo::publicPage() ? $seoCanonical : $seoBase . '/');
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
@if(config('services.search_console.verification'))<meta name="google-site-verification" content="{{ config('services.search_console.verification') }}">@endif
<meta name="author" content="{{ config('brand.company') }}">
<meta name="robots" content="{{ \App\Support\Seo::indexable() ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
@if(\App\Support\Seo::publicPage())<link rel="canonical" href="{{ $seoCanonical }}">@endif
<meta property="og:type" content="{{ request()->routeIs('guides.show') ? 'article' : 'website' }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:site_name" content="{{ config('brand.product') }}">
<meta property="og:locale" content="en_IN">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $seoImageAlt }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/tinyurls-mark.svg') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
<meta name="theme-color" content="#f7f7f9">
@if(\App\Support\Seo::publicPage())
@php
    $organizationId = $seoBase . '/#organization';
    $websiteId = $seoBase . '/#website';
    $schemaNodes = [
        ['@type' => 'Organization', '@id' => $organizationId, 'name' => config('brand.company'),
            'email' => config('brand.support_email'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('brand.street'), 'addressLocality' => config('brand.city'), 'addressRegion' => config('brand.region'), 'addressCountry' => config('brand.country')],
            'contactPoint' => ['@type' => 'ContactPoint', 'email' => config('brand.support_email'), 'contactType' => 'customer support', 'availableLanguage' => 'English']],
        ['@type' => 'WebSite', '@id' => $websiteId, 'name' => 'TinyUrls', 'url' => $seoBase . '/', 'publisher' => ['@id' => $organizationId], 'inLanguage' => 'en'],
        ['@type' => request()->routeIs('about') ? 'AboutPage' : (request()->routeIs('contact') ? 'ContactPage' : 'WebPage'),
            '@id' => $seoCanonical . '#webpage', 'url' => $seoCanonical, 'name' => $seoTitle, 'description' => $seoDescription,
            'isPartOf' => ['@id' => $websiteId], 'publisher' => ['@id' => $organizationId], 'inLanguage' => 'en'],
    ];
    if (request()->routeIs('home')) {
        $schemaNodes[] = ['@type' => 'WebApplication', '@id' => $seoBase . '/#application', 'name' => 'TinyUrls',
            'url' => $seoBase . '/', 'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Any with a web browser',
            'description' => $seoDescription, 'publisher' => ['@id' => $organizationId],
            'offers' => ['@type' => 'Offer', 'name' => 'Free plan', 'price' => '0', 'priceCurrency' => 'USD', 'url' => $seoBase . '/pricing']];
    }
    $schemaContextKey = '@' . 'context';
@endphp
<script type="application/ld+json">{!! json_encode([$schemaContextKey => 'https://schema.org', '@graph' => $schemaNodes], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endif
