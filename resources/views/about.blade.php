@extends('layouts.master')

@section('title', 'About TinyUrls.in — Free URL Shortener Service India')
@section('meta_description', 'Learn about TinyUrls.in — India\'s free, fast, and secure URL shortener. Our mission is to make link sharing simple, safe, and accessible to everyone at no cost.')
@section('meta_keywords', 'about tinyurls, url shortener india, free link shortener, about tiny urls, url shortener service, best url shortener india, free bitly alternative india, tinyurl alternative india, url shortener no signup india, free custom url shortener, url shortener made in india, indian url shortener, url shortener for indian users, tinyurls.in about, url shortener without account, free url shortener 2024, free url shortener 2025')
@section('og_title', 'About TinyUrls.in — Free URL Shortener Made in India')
@section('og_description', 'TinyUrls.in is a free URL shortener built for everyone. Learn about our mission to make link sharing fast, secure, and completely free.')
@section('canonical', 'https://tinyurls.in/about')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "AboutPage",
    "name": "About TinyUrls.in",
    "description": "Learn about TinyUrls.in, India's free URL shortener service.",
    "url": "https://tinyurls.in/about",
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tinyurls.in/" },
            { "@type": "ListItem", "position": 2, "name": "About", "item": "https://tinyurls.in/about" }
        ]
    }
}
</script>
@endsection

@section('styles')
<style>
    /* body bg inherited from master — cream + dot grid */

    /* Hero */
    .about-hero {
        background: linear-gradient(135deg, #07070F 0%, #17103D 58%, #301561 100%);
        padding: 96px 0 88px;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        width: 520px; height: 520px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(124,58,237,.6) 0%, transparent 68%);
        top: -150px; right: -100px;
        pointer-events: none;
    }
    .about-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.07); color: #C4B5FD;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50px; padding: 6px 16px;
        font-size: 0.82rem; font-weight: 600;
        margin-bottom: 20px;
    }
    .about-hero-title {
        font-size: clamp(2.2rem, 4vw, 3.35rem);
        font-weight: 800; color: white;
        line-height: 1.2; margin-bottom: 18px;
    }
    .about-hero-subtitle {
        font-size: 1.08rem; color: rgba(255,255,255,0.64);
        line-height: 1.75; max-width: 600px;
    }

    /* Breadcrumb */
    .breadcrumb-nav {
        padding: 14px 0;
        background: white;
        border-bottom: 1px solid rgba(108,99,255,0.08);
    }
    .breadcrumb-nav ol {
        display: flex; align-items: center; gap: 8px;
        list-style: none; margin: 0; padding: 0;
        font-size: 0.85rem;
    }
    .breadcrumb-nav li a { color: #4F46E5; text-decoration: none; font-weight: 600; }
    .breadcrumb-nav li a:hover { text-decoration: underline; }
    .breadcrumb-nav .sep { color: #ccc; }
    .breadcrumb-nav .current { color: #8888aa; }

    /* Sections */
    .about-section { padding: 80px 0; }
    .about-section-alt { padding: 80px 0; background-color: #FFFFFF; background-image: radial-gradient(rgba(79,70,229,0.04) 1px, transparent 1px); background-size: 22px 22px; }

    .section-label {
        display: inline-block;
        background: rgba(79,70,229, 0.1); color: #4F46E5;
        border: 1px solid rgba(79,70,229, 0.2);
        border-radius: 50px; padding: 6px 16px;
        font-size: 0.8rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px;
        margin-bottom: 14px;
    }
    .section-title {
        font-size: clamp(1.6rem, 3vw, 2.3rem);
        font-weight: 800; color: #09090B; margin-bottom: 14px;
    }
    .section-subtitle {
        font-size: 1rem; color: #8888aa;
        max-width: 540px; line-height: 1.7;
    }
    .section-divider {
        width: 60px; height: 4px;
        background: linear-gradient(90deg, #4F46E5, #7C3AED, #A855F7);
        border-radius: 2px; margin: 16px 0 0;
    }

    /* Stats row */
    .stats-row {
        background: linear-gradient(90deg, #4F46E5, #7C3AED, #A855F7);
        padding: 48px 0;
    }
    .stat-item-about {
        text-align: center; padding: 12px;
    }
    .stat-num {
        display: block; font-size: 2.4rem;
        font-weight: 800; color: white; line-height: 1;
    }
    .stat-lbl {
        display: block; font-size: 0.82rem; font-weight: 600;
        color: rgba(255,255,255,0.7);
        text-transform: uppercase; letter-spacing: 0.5px; margin-top: 6px;
    }

    /* Why cards */
    .why-card {
        display: flex; align-items: flex-start; gap: 18px;
        padding: 24px;
        background: white;
        border: 1px solid #ededfc;
        border-radius: 16px;
        height: 100%;
        transition: all 0.3s ease;
    }
    .why-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(79,70,229, 0.1);
        border-color: rgba(79,70,229, 0.2);
    }
    .why-icon {
        width: 52px; height: 52px; flex-shrink: 0;
        background: rgba(79,70,229, 0.1);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; color: #4F46E5;
    }
    .why-title { font-size: 1rem; font-weight: 700; color: #09090B; margin-bottom: 6px; }
    .why-desc { font-size: 0.87rem; color: #8888aa; line-height: 1.65; margin: 0; }

    /* Steps / How it works */
    .step-timeline {
        position: relative;
        padding-left: 0;
    }
    .step-timeline-item {
        display: flex; gap: 24px; margin-bottom: 40px;
    }
    .step-timeline-item:last-child { margin-bottom: 0; }
    .step-timeline-left {
        display: flex; flex-direction: column; align-items: center; flex-shrink: 0;
    }
    .step-num-badge {
        width: 52px; height: 52px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 50%; color: white;
        font-size: 1.1rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 15px rgba(79,70,229, 0.3);
        flex-shrink: 0;
    }
    .step-timeline-line {
        width: 2px; flex: 1; min-height: 32px;
        background: linear-gradient(to bottom, rgba(108,99,255,0.3), transparent);
        margin: 8px 0;
    }
    .step-timeline-body {
        padding-top: 6px;
    }
    .step-t-title { font-size: 1.05rem; font-weight: 700; color: #09090B; margin-bottom: 6px; }
    .step-t-desc { font-size: 0.88rem; color: #8888aa; line-height: 1.65; margin: 0; }

    /* Future features */
    .future-item {
        display: flex; align-items: center; gap: 14px;
        padding: 18px 20px;
        background: rgba(79,70,229, 0.04);
        border: 1px solid rgba(79,70,229, 0.1);
        border-radius: 12px;
        transition: all 0.25s ease;
    }
    .future-item:hover {
        background: rgba(79,70,229, 0.08);
        border-color: rgba(79,70,229, 0.2);
    }
    .future-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.95rem; flex-shrink: 0;
    }
    .future-text { font-size: 0.9rem; font-weight: 600; color: #09090B; margin: 0; }
    .future-sub { font-size: 0.8rem; color: #8888aa; margin: 2px 0 0; }

    /* Mission card */
    .mission-card {
        background: linear-gradient(135deg, #f8f8ff, #f0edff);
        border: 1px solid rgba(79,70,229, 0.15);
        border-radius: 20px;
        padding: 40px;
    }
    .mission-quote {
        font-size: 1.15rem; color: #4a4a6a;
        line-height: 1.75; font-style: italic;
        border-left: 4px solid #4F46E5;
        padding-left: 20px; margin: 0;
    }

    /* CTA */
    .about-cta {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 24px;
        padding: 50px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .about-cta::before {
        content: '';
        position: absolute;
        width: 300px; height: 300px; border-radius: 50%;
        background: radial-gradient(circle, rgba(108,99,255,0.2), transparent 70%);
        top: 50%; left: 50%; transform: translate(-50%, -50%);
    }
    .about-cta-title { font-size: 1.8rem; font-weight: 800; color: white; margin-bottom: 12px; position: relative; }
    .about-cta-sub { color: rgba(255,255,255,0.65); font-size: 1rem; margin-bottom: 28px; position: relative; }
    .btn-about-cta {
        display: inline-flex; align-items: center; gap: 8px;
        background: #fff;
        color: #4F46E5; border: none; border-radius: 50px;
        padding: 14px 32px; font-size: 1rem; font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none; cursor: pointer;
        box-shadow: 0 8px 24px rgba(0,0,0,.2);
        transition: all 0.3s ease; position: relative;
    }
    .btn-about-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(0,0,0,.28);
        color: #4338CA;
    }
</style>
@endsection

@section('content')

    {{-- Breadcrumb --}}
    <nav class="breadcrumb-nav" aria-label="Breadcrumb">
        <div class="container">
            <ol>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><span class="sep" aria-hidden="true">›</span></li>
                <li><span class="current" aria-current="page">About</span></li>
            </ol>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="about-hero" aria-label="About page hero">
        <div class="container" style="position:relative; z-index:1;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="about-hero-badge" aria-hidden="true">
                        <i class="fas fa-info-circle"></i> About Us
                    </div>
                    <h1 class="about-hero-title">
                        We're on a Mission to Make
                        <span style="background: linear-gradient(90deg, #a78bfa, #f472b6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">
                            Link Sharing Simple
                        </span>
                    </h1>
                    <p class="about-hero-subtitle mx-auto">
                        TinyUrls.in is a free URL shortener built for everyone — students, creators, marketers, and developers. We believe clean, safe links shouldn't cost a thing.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <div class="stats-row" role="region" aria-label="Key statistics">
        <div class="container">
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="stat-item-about">
                        <span class="stat-num">{{ number_format($totalUserVisited ?? 1000) }}+</span>
                        <span class="stat-lbl">Unique Users</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item-about">
                        <span class="stat-num">99.9%</span>
                        <span class="stat-lbl">Uptime</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item-about">
                        <span class="stat-num">0₹</span>
                        <span class="stat-lbl">Cost Forever</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item-about">
                        <span class="stat-num">24/7</span>
                        <span class="stat-lbl">Availability</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mission --}}
    <section class="about-section-alt" aria-labelledby="mission-title">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="section-label">Our Mission</div>
                    <h2 class="section-title" id="mission-title">Making Every Link Shorter, Safer, and Smarter</h2>
                    <div class="section-divider mb-4"></div>
                    <p style="color:#4a4a6a; line-height:1.8; margin-bottom:18px;">
                        In today's digital world, long and complicated URLs hurt user experience, break in emails, and look unprofessional on social media. <strong>TinyUrls.in</strong> was built to solve that — a simple, powerful tool that transforms any long link into a clean, shareable short URL.
                    </p>
                    <p style="color:#4a4a6a; line-height:1.8; margin-bottom:0;">
                        We believe powerful tools should be accessible to everyone. Whether you're a student sharing notes, a business running campaigns, or a developer managing links programmatically — TinyUrls.in is free for everyone, always.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="mission-card">
                        <blockquote class="mission-quote">
                            "Our goal is to give everyone — individuals and businesses alike — the power to create clean, memorable, and secure short links without paying a rupee."
                        </blockquote>
                        <div class="mt-4 d-flex align-items-center gap-3">
                            <div style="width:48px; height:48px; background: linear-gradient(135deg, #4F46E5, #7C3AED); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.2rem;" aria-hidden="true">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p style="font-weight:700; color:#09090B; margin:0; font-size:0.95rem;">Abdul Ajij Ansari</p>
                                <p style="color:#8888aa; margin:0; font-size:0.82rem;">Founder, TinyUrls.in · Noida, India</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="about-section" aria-labelledby="why-title">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Why TinyUrls.in</div>
                <h2 class="section-title" id="why-title">What Makes Us Different</h2>
                <p class="section-subtitle mx-auto">We've built TinyUrls.in with one goal: give you the best URL shortener experience without any of the friction.</p>
                <div class="section-divider mx-auto mt-3"></div>
            </div>
            <div class="row g-4">
                @php
                $whys = [
                    ['icon'=>'fa-bolt', 'title'=>'Instant Shortening', 'desc'=>'Paste your URL and get a short link in under a second. No delays, no processing queues — just instant results.'],
                    ['icon'=>'fa-edit', 'title'=>'Custom Branded Aliases', 'desc'=>'Replace random codes with memorable aliases like tinyurls.in/my-brand. Perfect for social media, email, and print.'],
                    ['icon'=>'fa-shield-alt', 'title'=>'Google Safe Browsing', 'desc'=>'Every link is scanned for malware, phishing, and malicious content before it\'s shortened — protecting you and your audience.'],
                    ['icon'=>'fa-gift', 'title'=>'Zero Cost, Zero Limits', 'desc'=>'No subscription. No credit card. No sign-up. Unlimited URL shortening completely free for every user, forever.'],
                    ['icon'=>'fa-mobile-alt', 'title'=>'Works on All Devices', 'desc'=>'TinyUrls.in is fully responsive — works flawlessly on smartphones, tablets, laptops, and desktops.'],
                    ['icon'=>'fa-chart-line', 'title'=>'Growing Analytics', 'desc'=>'Track unique visitor counts and link performance. More detailed analytics features are coming soon.'],
                ];
                @endphp
                @foreach($whys as $why)
                <div class="col-lg-4 col-md-6">
                    <div class="why-card">
                        <div class="why-icon" aria-hidden="true">
                            <i class="fas {{ $why['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="why-title">{{ $why['title'] }}</h3>
                            <p class="why-desc">{{ $why['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="about-section-alt" aria-labelledby="howitworks-title">
        <div class="container">
            <div class="row align-items-start g-5">
                <div class="col-lg-5">
                    <div class="section-label">How It Works</div>
                    <h2 class="section-title" id="howitworks-title">From Long URL to Short Link in 3 Steps</h2>
                    <div class="section-divider mb-4"></div>
                    <p style="color:#8888aa; line-height:1.75; margin-bottom:28px;">
                        TinyUrls.in is designed to be effortless. Here's exactly what happens when you shorten a URL.
                    </p>
                    <a href="{{ route('home') }}" class="btn-about-cta">
                        <i class="fas fa-magic" aria-hidden="true"></i> Try It Now
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="step-timeline" role="list">
                        @php
                        $steps = [
                            ['n'=>'1', 'title'=>'Paste Your Long URL', 'desc'=>'Copy any URL from your browser — could be a Google Doc, product page, blog post, or anything — and paste it into the shortener box.'],
                            ['n'=>'2', 'title'=>'Add a Custom Alias (Optional)', 'desc'=>'Click "Custom Alias" to personalize your short link. Leave it blank for a randomly generated 6-character code.'],
                            ['n'=>'3', 'title'=>'Safety Check & Shorten', 'desc'=>'We validate the URL format and run it through Google\'s Safe Browsing API. If it passes, your short link is created instantly.'],
                            ['n'=>'4', 'title'=>'Copy & Share Anywhere', 'desc'=>'Your TinyUrls.in link is permanent. Copy it and share via WhatsApp, Instagram, email, SMS, or anywhere you communicate.'],
                        ];
                        @endphp
                        @foreach($steps as $i => $step)
                        <div class="step-timeline-item" role="listitem">
                            <div class="step-timeline-left" aria-hidden="true">
                                <div class="step-num-badge">{{ $step['n'] }}</div>
                                @if(!$loop->last)
                                <div class="step-timeline-line"></div>
                                @endif
                            </div>
                            <div class="step-timeline-body">
                                <h3 class="step-t-title">{{ $step['title'] }}</h3>
                                <p class="step-t-desc">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Benefits --}}
    <section class="about-section" aria-labelledby="benefits-title">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Use Cases</div>
                <h2 class="section-title" id="benefits-title">Who Benefits from Shorter Links?</h2>
                <p class="section-subtitle mx-auto">Shortened URLs add value in dozens of everyday scenarios.</p>
                <div class="section-divider mx-auto mt-3"></div>
            </div>
            <div class="row g-4">
                @php
                $benefits = [
                    ['icon'=>'fa-share-alt', 'color'=>'purple', 'title'=>'Social Media Creators', 'desc'=>'Platforms like Twitter and Instagram limit characters. Short, clean links look better, get more clicks, and are easier to remember.'],
                    ['icon'=>'fa-envelope-open', 'color'=>'blue', 'title'=>'Email Marketers', 'desc'=>'Long URLs break across lines in emails. Short links improve deliverability, look professional, and are easier to click on mobile.'],
                    ['icon'=>'fa-print', 'color'=>'green', 'title'=>'Print & Offline Media', 'desc'=>'Business cards, flyers, and banners need short, typeable URLs. Custom aliases like tinyurls.in/offer make print-to-digital seamless.'],
                    ['icon'=>'fa-code', 'color'=>'orange', 'title'=>'Developers & APIs', 'desc'=>'Integrate link shortening into your apps. Clean, short URLs improve UX in applications and make database storage more efficient.'],
                    ['icon'=>'fa-briefcase', 'color'=>'pink', 'title'=>'Businesses & Brands', 'desc'=>'Use branded short links in campaigns to build trust and recognition. Custom aliases signal professionalism to your audience.'],
                    ['icon'=>'fa-graduation-cap', 'color'=>'indigo', 'title'=>'Students & Teachers', 'desc'=>'Share long Google Doc, Drive, or resource links easily via WhatsApp or class groups using short, clean links.'],
                ];
                @endphp
                @foreach($benefits as $b)
                <div class="col-lg-4 col-md-6">
                    <div style="background:white; border:1px solid #ededfc; border-radius:16px; padding:28px; height:100%; transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(108,99,255,0.1)'" onmouseout="this.style.transform=''; this.style.boxShadow=''">
                        <div style="width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; margin-bottom:18px; background:rgba(108,99,255,0.1); color:#4F46E5;" aria-hidden="true">
                            <i class="fas {{ $b['icon'] }}"></i>
                        </div>
                        <h3 style="font-size:1rem; font-weight:700; color:#09090B; margin-bottom:8px;">{{ $b['title'] }}</h3>
                        <p style="font-size:0.87rem; color:#8888aa; line-height:1.65; margin:0;">{{ $b['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Future Vision --}}
    <section class="about-section-alt" aria-labelledby="future-title">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="section-label">What's Coming</div>
                    <h2 class="section-title" id="future-title">Our Roadmap for the Future</h2>
                    <div class="section-divider mb-4"></div>
                    <p style="color:#4a4a6a; line-height:1.8;">
                        TinyUrls.in is actively evolving. We're constantly building new features to give you more control, more insights, and more ways to manage your links.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-column gap-3">
                        @php
                        $futures = [
                            ['icon'=>'fa-clock', 'title'=>'Link Expiry Dates', 'sub'=>'Set custom expiration for time-sensitive campaigns'],
                            ['icon'=>'fa-tachometer-alt', 'title'=>'Analytics Dashboard', 'sub'=>'Detailed click graphs, geographic data, and device stats'],
                            ['icon'=>'fa-code', 'title'=>'REST API', 'sub'=>'Programmatic URL shortening for developers and apps'],
                            ['icon'=>'fa-lock', 'title'=>'Password-Protected Links', 'sub'=>'Share private links with an extra layer of security'],
                            ['icon'=>'fa-qrcode', 'title'=>'QR Code Generator', 'sub'=>'Instant QR codes for every short link you create'],
                        ];
                        @endphp
                        @foreach($futures as $f)
                        <div class="future-item">
                            <div class="future-icon" aria-hidden="true">
                                <i class="fas {{ $f['icon'] }}"></i>
                            </div>
                            <div>
                                <p class="future-text">{{ $f['title'] }}</p>
                                <p class="future-sub">{{ $f['sub'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="about-section" aria-label="Call to action">
        <div class="container">
            <div class="about-cta">
                <h2 class="about-cta-title">Start Shortening for Free Today</h2>
                <p class="about-cta-sub">No account needed. No credit card. Just paste your URL and go.</p>
                <a href="{{ route('home') }}" class="btn-about-cta">
                    <i class="fas fa-magic" aria-hidden="true"></i>
                    Shorten a URL Now
                </a>
                <div style="margin-top:24px; display:flex; justify-content:center; gap:24px; flex-wrap:wrap; position:relative;">
                    <span style="color:rgba(255,255,255,0.5); font-size:0.82rem; display:flex; align-items:center; gap:5px;">
                        <i class="fas fa-check-circle" style="color:#10b981;" aria-hidden="true"></i> No sign-up required
                    </span>
                    <span style="color:rgba(255,255,255,0.5); font-size:0.82rem; display:flex; align-items:center; gap:5px;">
                        <i class="fas fa-check-circle" style="color:#10b981;" aria-hidden="true"></i> Free forever
                    </span>
                    <span style="color:rgba(255,255,255,0.5); font-size:0.82rem; display:flex; align-items:center; gap:5px;">
                        <i class="fas fa-check-circle" style="color:#10b981;" aria-hidden="true"></i> Safe & secure
                    </span>
                </div>
            </div>
        </div>
    </section>

@endsection
