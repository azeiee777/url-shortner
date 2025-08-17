<!DOCTYPE html>
<html lang="@yield('lang', 'en')" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title>@yield('title', 'Free URL Shortener - Create Custom Short Links | Tiny Urls')</title>
    <meta name="description" content="@yield('meta_description', 'Free URL shortener service with custom links, analytics, and QR codes. Shorten long URLs instantly and track clicks with our reliable link shortener.')">
    <meta name="keywords" content="@yield('meta_keywords', 'url shortener, link shortener, tinyurl, free short url, custom links, QR code generator, link analytics, short link')">
    <meta name="author" content="@yield('author', 'Tiny Urls')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', request()->url())">
    
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'Free URL Shortener - Create Custom Short Links | Tiny Urls')">
    <meta property="og:description" content="@yield('og_description', 'Free URL shortener service with custom links and analytics. Shorten long URLs instantly.')">
    <meta property="og:url" content="@yield('og_url', request()->url())">
    <meta property="og:image" content="@yield('og_image', asset('images/tiny-urls-og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Tiny Urls - Free URL Shortener')">
    <meta property="og:site_name" content="Tiny Urls">
    <meta property="og:locale" content="@yield('og_locale', 'en_US')">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="@yield('twitter_title', 'Free URL Shortener - Create Custom Short Links | Tiny Urls')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Free URL shortener service with custom links and analytics. Shorten long URLs instantly.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/tiny-urls-twitter-card.jpg'))">
    <meta name="twitter:image:alt" content="@yield('twitter_image_alt', 'Tiny Urls - Free URL Shortener')">
    <meta name="twitter:site" content="@yield('twitter_site', '@tinyurls')">
    <meta name="twitter:creator" content="@yield('twitter_creator', '@tinyurls')">
    
    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/android-chrome-512x512.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#667eea">
    <meta name="msapplication-TileColor" content="#667eea">
    
    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- DNS Prefetch for External Resources -->
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com">
    <link rel="dns-prefetch" href="//www.googletagmanager.com">
    
    <!-- CSS Resources -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
          crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Custom Styles -->
    <style>
        /* Performance Optimizations */
        * {
            box-sizing: border-box;
        }
        
        /* Navbar improvements */
        .navbar-nav .nav-link {
            position: relative;
            z-index: 1000;
        }
        
        /* Accessibility improvements */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        
        /* Focus indicators for accessibility */
        a:focus,
        button:focus,
        input:focus,
        textarea:focus,
        select:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }
        
        /* Skip to main content link */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 6px;
            background: #667eea;
            color: white;
            padding: 8px;
            text-decoration: none;
            border-radius: 4px;
            z-index: 10000;
        }
        
        .skip-link:focus {
            top: 6px;
        }
    </style>
    
    <!-- Additional Styles from Child Templates -->
    @yield('styles')
    
    <!-- Structured Data Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Tiny Urls",
        "description": "Free URL shortener service with custom links and analytics",
        "url": "{{ config('app.url') }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ config('app.url') }}/?q={search_term_string}",
            "query-input": "required name=search_term_string"
        },
        "publisher": {
            "@type": "Organization",
            "name": "Tiny Urls",
            "url": "{{ config('app.url') }}"
        }
    }
    </script>
    
    <!-- Additional Schema from Child Templates -->
    @yield('schema')
    
    <!-- Google AdSense (Async Loading) -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2098203324258204"
            crossorigin="anonymous"></script>
    
    <!-- Google Analytics (if you have it) -->
    @if(config('services.google_analytics.id'))
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('services.google_analytics.id') }}');
        </script>
    @endif
    
    <!-- Additional Head Content from Child Templates -->
    @yield('head')
</head>

<body class="@yield('body_class')">
    <!-- Skip to Main Content for Accessibility -->
    <a href="#main-content" class="skip-link">Skip to main content</a>
    
    <!-- Header -->
    <header role="banner">
        @include('partials.header')
    </header>

    <!-- Main Content -->
    <main id="main-content" class="container-fluid mt-2" style="min-height: 90vh;" role="main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer role="contentinfo">
        @include('partials.footer')
    </footer>

    <!-- JavaScript Resources -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" 
            integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" 
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" 
            crossorigin="anonymous"></script>

    <!-- Additional Scripts from Child Templates -->
    @yield('scripts')
    
    <!-- Service Worker Registration (Optional - for PWA) -->
    @yield('service_worker')
</body>

</html>