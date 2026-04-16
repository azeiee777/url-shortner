<!DOCTYPE html>
<html lang="@yield('lang', 'en')" prefix="og: http://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Primary SEO Meta Tags -->
    <title>@yield('title', 'Free URL Shortener — Create Custom Short Links | TinyUrls.in')</title>
    <meta name="description" content="@yield('meta_description', 'TinyUrls.in is a free, fast, and secure URL shortener. Create custom short links, track click analytics, and share clean URLs anywhere — no sign-up required.')">
    <meta name="keywords" content="@yield('meta_keywords', 'url shortener, free url shortener, link shortener, short link, custom url, tinyurl, shorten url, url shortener india, tiny urls, link shortener free')">
    <meta name="author" content="TinyUrls.in">
    <meta name="robots" content="@yield('robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'Free URL Shortener — Create Custom Short Links | TinyUrls.in')">
    <meta property="og:description" content="@yield('og_description', 'Shorten long URLs instantly. Create custom branded short links, share anywhere, and track clicks — 100% free at TinyUrls.in')">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/tiny-urls-og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="TinyUrls.in — Free URL Shortener">
    <meta property="og:site_name" content="TinyUrls.in">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Free URL Shortener — TinyUrls.in')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Shorten long URLs instantly. Create custom short links, free and secure.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/tiny-urls-twitter-card.jpg'))">
    <meta name="twitter:image:alt" content="TinyUrls.in">
    <meta name="twitter:site" content="@tinyurlsin">
    <meta name="twitter:creator" content="@tinyurlsin">

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/android-chrome-512x512.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#4F46E5">
    <meta name="msapplication-TileColor" content="#4F46E5">

    <!-- Performance: Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com">
    <link rel="dns-prefetch" href="//www.googletagmanager.com">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Global Styles -->
    <style>
        :root {
            /* Brand */
            --primary:        #4F46E5;
            --primary-dark:   #4338CA;
            --primary-light:  #818CF8;
            --violet:         #7C3AED;
            --violet-light:   #C084FC;
            --pink-soft:      #F9A8D4;

            /* Semantic accents */
            --accent-emerald: #059669;
            --accent-sky:     #0284C7;
            --accent-amber:   #D97706;
            --accent-rose:    #E11D48;

            /* Surfaces */
            --hero-bg:        #07070F;
            --bg-light:       #F9F7F2;
            --bg-card:        #FFFFFF;
            --bg-section:     #F4F4F8;

            /* Typography */
            --text-dark:      #09090B;
            --text-body:      #52525B;
            --text-muted:     #A1A1AA;

            /* Borders & shadows */
            --border-light:   rgba(79,70,229,0.1);
            --border-card:    rgba(0,0,0,0.06);
            --shadow-sm:  0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(79,70,229,0.06);
            --shadow-md:  0 1px 3px rgba(0,0,0,0.06), 0 12px 40px rgba(79,70,229,0.12);
            --shadow-lg:  0 4px 6px rgba(0,0,0,0.05), 0 24px 64px rgba(79,70,229,0.18);

            /* Radii */
            --radius-sm:  10px;
            --radius-md:  16px;
            --radius-lg:  24px;
            --radius-xl:  32px;

            /* Gradients */
            --gradient-brand:   linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            --gradient-aurora:  linear-gradient(90deg, #818CF8 0%, #C084FC 50%, #F9A8D4 100%);
            --gradient-card:    linear-gradient(135deg, rgba(79,70,229,0.04) 0%, rgba(124,58,237,0.04) 100%);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--text-body);
            background-color: #F9F7F2;
            background-image: radial-gradient(rgba(79,70,229,0.055) 1px, transparent 1px);
            background-size: 22px 22px;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
        }

        /* Accessibility */
        .sr-only {
            position: absolute; width: 1px; height: 1px;
            padding: 0; margin: -1px; overflow: hidden;
            clip: rect(0,0,0,0); white-space: nowrap; border: 0;
        }
        .skip-link {
            position: absolute; top: -40px; left: 6px;
            background: var(--primary); color: white;
            padding: 8px 16px; text-decoration: none;
            border-radius: 6px; z-index: 10000;
            font-weight: 600; font-size: 0.9rem;
        }
        .skip-link:focus { top: 6px; }

        /* Focus ring */
        a:focus-visible, button:focus-visible, input:focus-visible,
        textarea:focus-visible, select:focus-visible {
            outline: 3px solid var(--primary);
            outline-offset: 2px;
        }

        /* Headings */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.3;
        }

        /* Gradient text utilities */
        .text-gradient {
            background: var(--gradient-brand);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .text-aurora {
            background: var(--gradient-aurora);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 5s linear infinite;
        }

        /* Section label pill */
        .section-label {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(79,70,229,0.08);
            color: #4F46E5;
            border: 1px solid rgba(79,70,229,0.18);
            border-radius: 50px;
            padding: 5px 14px;
            font-size: 0.78rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        /* Section padding */
        .section-pad { padding: 80px 0; }

        /* Card base */
        .card-premium {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(79,70,229,0.4); }
            70% { box-shadow: 0 0 0 12px rgba(79,70,229,0); }
            100% { box-shadow: 0 0 0 0 rgba(79,70,229,0); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }

        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-fadeup { animation: fadeInUp 0.6s ease forwards; }

        /* Buttons */
        .btn-brand {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--gradient-brand);
            color: white; border: none;
            border-radius: 50px;
            padding: 14px 34px;
            font-weight: 700; font-size: 1rem;
            box-shadow: 0 4px 20px rgba(79,70,229,0.35);
            transition: all 0.3s ease;
            text-decoration: none; cursor: pointer;
        }
        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(79,70,229,0.5);
            color: white;
        }
        .btn-brand:active { transform: translateY(0); }

        .btn-outline-brand {
            display: inline-flex; align-items: center; gap: 8px;
            background: transparent;
            color: var(--primary); border: 2px solid var(--primary);
            border-radius: 50px; padding: 12px 30px;
            font-weight: 700; font-size: 1rem;
            transition: all 0.3s ease; text-decoration: none; cursor: pointer;
        }
        .btn-outline-brand:hover {
            background: var(--primary); color: white; transform: translateY(-2px);
        }

        /* Icon wrappers */
        .icon-circle {
            width: 64px; height: 64px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: var(--gradient-brand); color: white;
            box-shadow: 0 6px 20px rgba(79,70,229,0.3); flex-shrink: 0;
        }

        /* Divider */
        .section-divider {
            width: 48px; height: 3px;
            background: var(--gradient-brand);
            border-radius: 2px; margin: 14px auto 0;
        }

        main { min-height: calc(100vh - 160px); }
    </style>

    @yield('styles')

    <!-- WebSite + Organization Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "WebSite",
                "@id": "https://tinyurls.in/#website",
                "name": "TinyUrls.in",
                "description": "Free URL shortener service — create custom short links, track clicks, share anywhere.",
                "url": "https://tinyurls.in/",
                "inLanguage": "en-IN",
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": {
                        "@type": "EntryPoint",
                        "urlTemplate": "https://tinyurls.in/?q={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "Organization",
                "@id": "https://tinyurls.in/#organization",
                "name": "TinyUrls.in",
                "url": "https://tinyurls.in/",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://tinyurls.in/images/logo.png"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "email": "help@abdulajij.in",
                    "contactType": "customer support",
                    "areaServed": "IN",
                    "availableLanguage": "English"
                },
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Noida",
                    "addressRegion": "Uttar Pradesh",
                    "addressCountry": "IN"
                }
            }
        ]
    }
    </script>

    @yield('schema')

    <!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2098203324258204"
            crossorigin="anonymous"></script>

    @if(config('services.google_analytics.id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ config('services.google_analytics.id') }}');
    </script>
    @endif

    @yield('head')
</head>

<body class="@yield('body_class')">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header role="banner">
        @include('partials.header')
    </header>

    <main id="main-content" role="main">
        @yield('content')
    </main>

    <footer role="contentinfo">
        @include('partials.footer')
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"
            integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g="
            crossorigin="anonymous"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
            crossorigin="anonymous"></script>

    @yield('scripts')
</body>

</html>
