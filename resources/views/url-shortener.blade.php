@extends('layouts.master')

@section('title', 'Free URL Shortener — Create Short Links Instantly | TinyUrls.in')
@section('meta_description', 'TinyUrls.in is India\'s fastest free URL shortener. Paste any long URL, create a custom short link, and share it in seconds. No sign-up required. 100% free forever.')
@section('meta_keywords', 'free url shortener, url shortener india, shorten url online, custom short link, tiny urls, link shortener, short url, tinyurls.in')
@section('og_title', 'Free URL Shortener — Create Short Links Instantly | TinyUrls.in')
@section('og_description', 'Shorten any URL in one click. Custom aliases, fast redirects, safe link scanning — 100% free at TinyUrls.in')
@section('canonical', 'https://tinyurls.in/')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "Is TinyUrls.in completely free?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, TinyUrls.in is 100% free forever. No sign-up, no premium plans, no hidden charges — unlimited URL shortening at no cost."
            }
        },
        {
            "@type": "Question",
            "name": "How do I create a short URL?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Simply paste your long URL into the box on our homepage, optionally add a custom alias, and click 'Shorten URL'. Your short link is ready instantly."
            }
        },
        {
            "@type": "Question",
            "name": "Can I create a custom short link?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Absolutely! Click 'Custom Alias' before shortening to set a memorable branded alias for your link, like tinyurls.in/my-brand."
            }
        },
        {
            "@type": "Question",
            "name": "Are the shortened URLs safe?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Every URL is scanned against Google's Safe Browsing database before shortening. Malicious and phishing links are automatically blocked."
            }
        },
        {
            "@type": "Question",
            "name": "How long do shortened URLs last?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "All shortened URLs on TinyUrls.in are permanent by default. They remain active unless flagged for abuse."
            }
        }
    ]
}
</script>
@endsection

@section('styles')
<style>
    /* ============================
       HOME PAGE STYLES
    ============================ */
    body { background: #f8f8ff; }

    /* ----- HERO ----- */
    .hero-section {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        padding: 90px 0 140px;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(108,99,255,0.25) 0%, transparent 70%);
        top: -200px; right: -150px;
        pointer-events: none;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(168,85,247,0.2) 0%, transparent 70%);
        bottom: -100px; left: -100px;
        pointer-events: none;
    }
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        pointer-events: none;
        animation: float 8s ease-in-out infinite;
    }
    .hero-orb-1 {
        width: 300px; height: 300px;
        background: rgba(108,99,255,0.15);
        top: 10%; right: 5%;
    }
    .hero-orb-2 {
        width: 200px; height: 200px;
        background: rgba(255,101,132,0.1);
        bottom: 20%; left: 10%;
        animation-delay: -3s;
    }

    .hero-badge { margin-bottom: 24px; }
    .hero-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        color: white;
        line-height: 1.2;
        margin-bottom: 22px;
    }
    .hero-title .highlight {
        background: linear-gradient(90deg, #a78bfa, #f472b6, #38bdf8);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 4s linear infinite;
    }
    .hero-subtitle {
        font-size: 1.15rem;
        color: rgba(255,255,255,0.7);
        max-width: 550px;
        line-height: 1.75;
        margin-bottom: 36px;
    }
    .hero-stats {
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
    }
    .hero-stat-item {
        text-align: left;
    }
    .hero-stat-num {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: white;
    }
    .hero-stat-lbl {
        display: block;
        font-size: 0.78rem;
        color: rgba(255,255,255,0.5);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ----- SHORTENER CARD ----- */
    .shortener-wrapper {
        position: relative;
        z-index: 10;
        margin-top: -80px;
    }
    .shortener-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 80px rgba(108, 99, 255, 0.18);
        overflow: hidden;
        border: 1px solid rgba(108, 99, 255, 0.08);
    }
    .shortener-card-header {
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        padding: 24px 32px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .shortener-card-header .header-icon {
        width: 44px; height: 44px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1.2rem;
    }
    .shortener-card-header h2 {
        color: white;
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0;
    }
    .shortener-card-header p {
        color: rgba(255,255,255,0.75);
        font-size: 0.85rem;
        margin: 2px 0 0;
    }
    .shortener-card-body { padding: 32px; }

    /* Form inputs */
    .input-group-custom {
        position: relative;
        margin-bottom: 16px;
    }
    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #a78bfa;
        font-size: 1rem;
        z-index: 2;
        pointer-events: none;
    }
    .input-field {
        width: 100%;
        border: 2px solid #e8e8f0;
        border-radius: 14px;
        padding: 15px 18px 15px 48px;
        font-size: 1rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1a1a2e;
        background: #fafafa;
        transition: all 0.25s ease;
        outline: none;
    }
    .input-field:focus {
        border-color: #6C63FF;
        background: white;
        box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.1);
    }
    .input-field::placeholder { color: #aaa; }

    .input-hint {
        font-size: 0.8rem;
        color: #8888aa;
        margin-top: 6px;
        padding-left: 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Action buttons */
    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }
    .btn-shorten {
        flex: 1;
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 14px 24px;
        font-size: 1rem;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 18px rgba(108, 99, 255, 0.3);
    }
    .btn-shorten:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108, 99, 255, 0.45);
    }
    .btn-custom {
        background: transparent;
        border: 2px solid #e8e8f0;
        border-radius: 14px;
        padding: 14px 20px;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #6C63FF;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }
    .btn-custom:hover {
        border-color: #6C63FF;
        background: rgba(108, 99, 255, 0.06);
    }
    .btn-custom.active {
        background: rgba(108, 99, 255, 0.08);
        border-color: #6C63FF;
        color: #6C63FF;
    }

    /* Alert messages */
    .alert-success-custom {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border: 1px solid #6ee7b7;
        border-left: 4px solid #10b981;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .alert-danger-custom {
        background: linear-gradient(135deg, #fff1f2, #ffe4e6);
        border: 1px solid #fda4af;
        border-left: 4px solid #f43f5e;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .alert-title {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 4px;
    }
    .alert-success-custom .alert-title { color: #065f46; }
    .alert-danger-custom .alert-title { color: #9f1239; }
    .alert-body { font-size: 0.9rem; }
    .alert-success-custom .alert-body { color: #047857; }
    .alert-danger-custom .alert-body { color: #be123c; }

    .url-result {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 10px;
        background: white;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 10px 14px;
    }
    .url-result a {
        color: #6C63FF;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        word-break: break-all;
        flex: 1;
    }
    .url-result a:hover { text-decoration: underline; }
    .btn-copy {
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .btn-copy:hover { opacity: 0.9; transform: scale(1.02); }
    .btn-copy.copied { background: linear-gradient(135deg, #10b981, #059669); }

    /* Trust badges under form */
    .form-trust {
        display: flex;
        gap: 16px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .form-trust-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: #8888aa;
        font-weight: 500;
    }
    .form-trust-item i { color: #10b981; }

    /* ----- HOW IT WORKS ----- */
    .how-section { padding: 90px 0; background: white; }
    .section-label {
        display: inline-block;
        background: rgba(108, 99, 255, 0.1);
        color: #6C63FF;
        border: 1px solid rgba(108, 99, 255, 0.2);
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 14px;
    }
    .section-title {
        font-size: clamp(1.6rem, 3vw, 2.4rem);
        font-weight: 800;
        color: #1a1a2e;
        margin-bottom: 14px;
    }
    .section-subtitle {
        font-size: 1.05rem;
        color: #8888aa;
        max-width: 520px;
        margin: 0 auto;
        line-height: 1.7;
    }

    .step-card {
        position: relative;
        padding: 32px 28px;
        background: white;
        border: 1px solid #ededfc;
        border-radius: 20px;
        transition: all 0.3s ease;
        height: 100%;
    }
    .step-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(108, 99, 255, 0.12);
        border-color: rgba(108, 99, 255, 0.25);
    }
    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px; height: 48px;
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        color: white;
        border-radius: 14px;
        font-size: 1.2rem;
        font-weight: 800;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
    }
    .step-icon {
        font-size: 1.8rem;
        margin-bottom: 16px;
        display: block;
    }
    .step-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 10px;
    }
    .step-desc {
        font-size: 0.9rem;
        color: #8888aa;
        line-height: 1.65;
        margin: 0;
    }
    .step-connector {
        position: absolute;
        top: 50px;
        right: -30px;
        color: #ddd;
        font-size: 1.5rem;
        z-index: 1;
    }

    /* ----- FEATURES ----- */
    .features-section {
        padding: 90px 0;
        background: #f8f8ff;
    }
    .feature-card {
        background: white;
        border: 1px solid #ededfc;
        border-radius: 20px;
        padding: 32px 28px;
        height: 100%;
        transition: all 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6C63FF, #a855f7);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: left;
    }
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 50px rgba(108, 99, 255, 0.14);
        border-color: rgba(108, 99, 255, 0.2);
    }
    .feature-card:hover::before { transform: scaleX(1); }

    .feature-icon-wrap {
        width: 60px; height: 60px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
    .feature-icon-wrap.purple { background: rgba(108, 99, 255, 0.1); color: #6C63FF; }
    .feature-icon-wrap.pink   { background: rgba(244, 114, 182, 0.1); color: #ec4899; }
    .feature-icon-wrap.green  { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .feature-icon-wrap.blue   { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
    .feature-icon-wrap.orange { background: rgba(249, 115, 22, 0.1); color: #f97316; }
    .feature-icon-wrap.indigo { background: rgba(99, 102, 241, 0.1); color: #6366f1; }

    .feature-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 10px;
    }
    .feature-desc {
        font-size: 0.88rem;
        color: #8888aa;
        line-height: 1.65;
        margin: 0;
    }

    /* ----- TRUST / SOCIAL PROOF ----- */
    .trust-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #6C63FF 0%, #a855f7 100%);
        position: relative;
        overflow: hidden;
    }
    .trust-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .trust-title {
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 800;
        color: white;
        margin-bottom: 12px;
    }
    .trust-subtitle {
        color: rgba(255,255,255,0.75);
        font-size: 1.05rem;
        max-width: 500px;
        margin: 0 auto 40px;
    }
    .trust-feature {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
    }
    .trust-feature:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-4px);
    }
    .trust-feature-icon {
        width: 44px; height: 44px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .trust-feature-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: white;
        margin-bottom: 4px;
    }
    .trust-feature-desc {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.7);
        margin: 0;
        line-height: 1.6;
    }

    /* ----- FAQ ----- */
    .faq-section {
        padding: 90px 0;
        background: white;
    }
    .faq-item {
        border: 1px solid #ededfc;
        border-radius: 14px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .faq-item:hover { border-color: rgba(108, 99, 255, 0.25); }
    .faq-question {
        width: 100%;
        background: none;
        border: none;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.98rem;
        font-weight: 700;
        color: #1a1a2e;
        text-align: left;
        transition: all 0.2s ease;
    }
    .faq-question:hover { color: #6C63FF; }
    .faq-question .faq-icon {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: rgba(108, 99, 255, 0.1);
        color: #6C63FF;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    .faq-question[aria-expanded="true"] .faq-icon {
        background: linear-gradient(135deg, #6C63FF, #a855f7);
        color: white;
        transform: rotate(45deg);
    }
    .faq-answer {
        padding: 0 24px;
        font-size: 0.9rem;
        color: #6b7280;
        line-height: 1.7;
    }
    .faq-answer.show { padding-bottom: 20px; }

    /* ----- CTA BOTTOM ----- */
    .cta-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #1a1a2e, #0f3460);
        position: relative;
        overflow: hidden;
        text-align: center;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        width: 500px; height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(108,99,255,0.2) 0%, transparent 70%);
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
    }
    .cta-title {
        font-size: clamp(1.7rem, 3.5vw, 2.6rem);
        font-weight: 800;
        color: white;
        margin-bottom: 16px;
        position: relative;
    }
    .cta-subtitle {
        color: rgba(255,255,255,0.65);
        font-size: 1.05rem;
        max-width: 500px;
        margin: 0 auto 32px;
        position: relative;
    }

    /* Toast */
    .copy-toast {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%) translateY(80px);
        background: #1a1a2e;
        color: white;
        border-radius: 50px;
        padding: 12px 24px;
        font-size: 0.9rem;
        font-weight: 600;
        box-shadow: 0 8px 30px rgba(0,0,0,0.25);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
    }
    .copy-toast.show { transform: translateX(-50%) translateY(0); }
    .copy-toast i { color: #10b981; }
</style>
@endsection

@section('content')

    {{-- ===== HERO ===== --}}
    <section class="hero-section" aria-label="Hero">
        <div class="hero-orb hero-orb-1" aria-hidden="true"></div>
        <div class="hero-orb hero-orb-2" aria-hidden="true"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="hero-badge">
                        <span class="badge-pill" style="background:rgba(167,139,250,0.15); color:#a78bfa; border-color:rgba(167,139,250,0.25);">
                            <i class="fas fa-bolt" aria-hidden="true"></i>
                            Free · Fast · Secure
                        </span>
                    </div>
                    <h1 class="hero-title">
                        Shorten Any URL Into a
                        <span class="highlight">Tiny Link</span>
                        in Seconds
                    </h1>
                    <p class="hero-subtitle">
                        TinyUrls.in is India's fastest free URL shortener. Paste your long URL, customize the alias, and share a clean link anywhere — no account needed.
                    </p>
                    <div class="hero-stats">
                        <div class="hero-stat-item">
                            <span class="hero-stat-num">{{ number_format($totalUserVisited ?? 1000) }}+</span>
                            <span class="hero-stat-lbl">Users Served</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-num">100%</span>
                            <span class="hero-stat-lbl">Free Forever</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="hero-stat-num">99.9%</span>
                            <span class="hero-stat-lbl">Uptime SLA</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-flex justify-content-end align-items-center">
                    <div style="text-align:center; opacity:0.85; animation: float 6s ease-in-out infinite;">
                        <i class="fas fa-link" style="font-size:9rem; color:rgba(167,139,250,0.6);" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== SHORTENER CARD ===== --}}
    <section class="shortener-wrapper" id="shorten-form" aria-label="URL Shortener">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    <div class="shortener-card">
                        <div class="shortener-card-header">
                            <div class="header-icon" aria-hidden="true">
                                <i class="fas fa-magic"></i>
                            </div>
                            <div>
                                <h2>Shorten Your URL</h2>
                                <p>Paste a long link and get a clean, shareable short URL</p>
                            </div>
                        </div>
                        <div class="shortener-card-body">

                            {{-- Validation Errors --}}
                            @if ($errors->any())
                                <div class="alert-danger-custom" role="alert">
                                    <div class="alert-title">
                                        <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>Please fix the following:
                                    </div>
                                    <div class="alert-body">
                                        <ul class="mb-0 mt-1" style="padding-left: 20px;">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            {{-- Success --}}
                            @if (session('shortened'))
                                <div class="alert-success-custom" role="alert">
                                    <div class="alert-title">
                                        <i class="fas fa-check-circle me-2" aria-hidden="true"></i>Your short link is ready!
                                    </div>
                                    <div class="alert-body">
                                        <div class="url-result">
                                            <a href="{{ session('shortened') }}" target="_blank" rel="noopener noreferrer" id="shortened-url">
                                                {{ session('shortened') }}
                                            </a>
                                            <button class="btn-copy" id="copy-btn" aria-label="Copy short URL">
                                                <i class="fas fa-copy" aria-hidden="true"></i> Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Error --}}
                            @if (session('error'))
                                <div class="alert-danger-custom" role="alert">
                                    <div class="alert-title">
                                        <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>Error
                                    </div>
                                    <div class="alert-body">
                                        @if(is_array(session('error')))
                                            {{ implode(' ', session('error')) }}
                                        @else
                                            {{ session('error') }}
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <form action="/shorten" method="POST" id="shorten-form-el">
                                @csrf
                                <div class="input-group-custom">
                                    <span class="input-icon" aria-hidden="true">
                                        <i class="fas fa-link"></i>
                                    </span>
                                    <input
                                        type="url"
                                        class="input-field"
                                        id="url"
                                        name="url"
                                        placeholder="https://example.com/your-very-long-url-here"
                                        value="{{ old('url') }}"
                                        required
                                        autocomplete="off"
                                        aria-label="Enter URL to shorten"
                                    >
                                </div>

                                <div id="customLinkDiv" style="display:none; margin-bottom: 4px;">
                                    <div class="input-group-custom">
                                        <span class="input-icon" aria-hidden="true">
                                            <i class="fas fa-edit"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="input-field"
                                            id="customLink"
                                            name="customLink"
                                            placeholder="my-custom-alias (letters, numbers, hyphens)"
                                            pattern="[a-zA-Z0-9\-]+"
                                            aria-label="Custom URL alias (optional)"
                                        >
                                    </div>
                                    <p class="input-hint">
                                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                                        Your link will be: <strong>tinyurls.in/<em>your-alias</em></strong>
                                    </p>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn-custom" id="customButton" aria-expanded="false" aria-controls="customLinkDiv">
                                        <i class="fas fa-sliders-h" aria-hidden="true"></i>
                                        Custom Alias
                                    </button>
                                    <button type="submit" class="btn-shorten">
                                        <i class="fas fa-compress-alt" aria-hidden="true"></i>
                                        Shorten URL
                                    </button>
                                </div>
                            </form>

                            <div class="form-trust" aria-label="Trust indicators">
                                <span class="form-trust-item">
                                    <i class="fas fa-shield-alt" aria-hidden="true"></i> Safe Browsing Check
                                </span>
                                <span class="form-trust-item">
                                    <i class="fas fa-lock" aria-hidden="true"></i> HTTPS Secure
                                </span>
                                <span class="form-trust-item">
                                    <i class="fas fa-gift" aria-hidden="true"></i> 100% Free
                                </span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Copy Toast --}}
    <div class="copy-toast" id="copyToast" role="status" aria-live="polite" aria-atomic="true">
        <i class="fas fa-check-circle" aria-hidden="true"></i>
        Copied to clipboard!
    </div>

    {{-- ===== HOW IT WORKS ===== --}}
    <section class="how-section" aria-labelledby="how-title">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">How It Works</div>
                <h2 class="section-title" id="how-title">Shorten a URL in 3 Simple Steps</h2>
                <p class="section-subtitle">No account required. Just paste, customize (optional), and go.</p>
                <div class="section-divider mx-auto mt-3"></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <span class="step-number" aria-hidden="true">1</span>
                        <h3 class="step-title">Paste Your Long URL</h3>
                        <p class="step-desc">Copy any long URL from your browser and paste it into the shortener box above. Works with any website link.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <span class="step-number" aria-hidden="true">2</span>
                        <h3 class="step-title">Customize the Alias <small class="text-muted fw-normal" style="font-size:0.75rem;">(Optional)</small></h3>
                        <p class="step-desc">Click "Custom Alias" to set a memorable branded link like <em>tinyurls.in/my-brand</em> instead of a random code.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <span class="step-number" aria-hidden="true">3</span>
                        <h3 class="step-title">Copy &amp; Share</h3>
                        <p class="step-desc">Hit "Shorten URL", copy your new tiny link, and share it on social media, WhatsApp, email, or anywhere you like.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURES ===== --}}
    <section class="features-section" aria-labelledby="features-title">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Features</div>
                <h2 class="section-title" id="features-title">Why Choose TinyUrls.in?</h2>
                <p class="section-subtitle">Everything you need in a URL shortener — and nothing you don't.</p>
                <div class="section-divider mx-auto mt-3"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap purple">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">Custom Aliases</h3>
                        <p class="feature-desc">Create branded short links that reflect your identity. Choose a custom alias like <em>tinyurls.in/your-brand</em> for better recall and trust.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap green">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">Safe Browsing Protection</h3>
                        <p class="feature-desc">Every URL is scanned against Google's Safe Browsing database before shortening. Phishing and malware links are automatically blocked.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap blue">
                            <i class="fas fa-bolt" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">Lightning Fast Redirects</h3>
                        <p class="feature-desc">Our global infrastructure ensures your short links redirect in milliseconds. No lag, no wait — just instant, reliable delivery every time.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap pink">
                            <i class="fas fa-gift" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">100% Free, Always</h3>
                        <p class="feature-desc">No sign-up, no premium tiers, no expiry. Every feature on TinyUrls.in is free forever — for individuals, businesses, and developers alike.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap orange">
                            <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">Mobile Optimized</h3>
                        <p class="feature-desc">TinyUrls.in works flawlessly on every device — smartphone, tablet, or desktop. A smooth, fast experience wherever you are.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrap indigo">
                            <i class="fas fa-chart-bar" aria-hidden="true"></i>
                        </div>
                        <h3 class="feature-title">Link Analytics</h3>
                        <p class="feature-desc">Track how your short links perform. Monitor unique visitor counts, click trends, and geographic data to measure your sharing impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== TRUST SECTION ===== --}}
    <section class="trust-section" aria-labelledby="trust-title">
        <div class="container" style="position:relative; z-index:1;">
            <div class="text-center mb-5">
                <h2 class="trust-title" id="trust-title">Built for Reliability &amp; Trust</h2>
                <p class="trust-subtitle">We take security and uptime seriously so you can share with confidence.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="trust-feature">
                        <div class="trust-feature-icon">
                            <i class="fas fa-lock" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="trust-feature-title">HTTPS Everywhere</p>
                            <p class="trust-feature-desc">All links and redirects run over SSL/TLS encryption for maximum security.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-feature">
                        <div class="trust-feature-icon">
                            <i class="fas fa-server" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="trust-feature-title">99.9% Uptime</p>
                            <p class="trust-feature-desc">Our infrastructure is monitored 24/7 to keep your links always accessible.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-feature">
                        <div class="trust-feature-icon">
                            <i class="fab fa-google" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="trust-feature-title">Google Safe Browsing</p>
                            <p class="trust-feature-desc">Every URL is checked against Google's Safe Browsing API before creation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-feature">
                        <div class="trust-feature-icon">
                            <i class="fas fa-user-shield" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="trust-feature-title">No Data Sold</p>
                            <p class="trust-feature-desc">We never sell or share your personal data with third parties for marketing.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FAQ ===== --}}
    <section class="faq-section" aria-labelledby="faq-title">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <div class="section-label">FAQ</div>
                        <h2 class="section-title" id="faq-title">Frequently Asked Questions</h2>
                        <p class="section-subtitle">Everything you need to know about TinyUrls.in.</p>
                        <div class="section-divider mx-auto mt-3"></div>
                    </div>

                    <div class="faq-list" id="faqAccordion">
                        @php
                        $faqs = [
                            ['q' => 'Is TinyUrls.in completely free?', 'a' => 'Yes, TinyUrls.in is 100% free forever. There is no sign-up required, no premium plans, and no hidden charges. You can shorten unlimited URLs at absolutely no cost.'],
                            ['q' => 'How do I create a custom short link?', 'a' => 'Click the "Custom Alias" button before shortening. Enter your preferred alias (e.g., my-brand), and your link will be tinyurls.in/my-brand. Custom aliases must be unique and contain only letters, numbers, or hyphens.'],
                            ['q' => 'Are shortened URLs permanent?', 'a' => 'Yes, all shortened URLs on TinyUrls.in are permanent by default and will remain active indefinitely. Links are only removed if they violate our policies or are flagged for abuse.'],
                            ['q' => 'How does safe browsing protection work?', 'a' => 'Every URL is validated and checked against Google\'s Safe Browsing API before shortening. If a URL is identified as phishing, malware, or otherwise malicious, it is automatically blocked and logged.'],
                            ['q' => 'Can I use TinyUrls.in for business or marketing?', 'a' => 'Absolutely. TinyUrls.in is ideal for social media campaigns, email marketing, print media, and any situation where clean, branded links improve click-through rates and user trust.'],
                        ];
                        @endphp

                        @foreach($faqs as $i => $faq)
                        <div class="faq-item">
                            <button
                                class="faq-question"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faqAnswer{{ $i }}"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                aria-controls="faqAnswer{{ $i }}"
                            >
                                {{ $faq['q'] }}
                                <span class="faq-icon" aria-hidden="true">
                                    <i class="fas fa-plus"></i>
                                </span>
                            </button>
                            <div id="faqAnswer{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}">
                                <div class="faq-answer show">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BOTTOM CTA ===== --}}
    <section class="cta-section" aria-labelledby="cta-title">
        <div class="container" style="position:relative; z-index:1;">
            <h2 class="cta-title" id="cta-title">Ready to Shorten Your First Link?</h2>
            <p class="cta-subtitle">Join thousands of users who trust TinyUrls.in to manage their links — it's completely free.</p>
            <a href="#shorten-form" class="btn-brand" style="font-size:1.05rem; padding:16px 40px;">
                <i class="fas fa-magic" aria-hidden="true"></i>
                Start Shortening — It's Free
            </a>
        </div>
    </section>

@endsection

@section('scripts')
<script>
$(document).ready(function () {

    /* ----- Custom Alias Toggle ----- */
    $('#customButton').on('click', function () {
        const $div = $('#customLinkDiv');
        const isVisible = $div.is(':visible');
        $div.slideToggle(250);
        $(this).toggleClass('active', !isVisible);
        $(this).attr('aria-expanded', !isVisible ? 'true' : 'false');
        if (!isVisible) {
            $(this).html('<i class="fas fa-times" aria-hidden="true"></i> Hide Alias');
        } else {
            $(this).html('<i class="fas fa-sliders-h" aria-hidden="true"></i> Custom Alias');
        }
    });

    /* ----- Copy URL ----- */
    $('#copy-btn').on('click', function () {
        const url = $('#shortened-url').attr('href');
        copyToClipboard(url);
    });

    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(showCopied).catch(() => fallbackCopy(text));
        } else {
            fallbackCopy(text);
        }
    }

    function fallbackCopy(text) {
        const $ta = $('<textarea>').val(text).css({ position: 'fixed', left: '-9999px', top: '-9999px' });
        $('body').append($ta);
        $ta[0].select();
        $ta[0].setSelectionRange(0, 99999);
        try {
            document.execCommand('copy');
            showCopied();
        } catch (e) {
            alert('Please copy manually: ' + text);
        }
        $ta.remove();
    }

    function showCopied() {
        $('#copy-btn').addClass('copied').html('<i class="fas fa-check" aria-hidden="true"></i> Copied!');
        setTimeout(() => {
            $('#copy-btn').removeClass('copied').html('<i class="fas fa-copy" aria-hidden="true"></i> Copy');
        }, 2500);

        const $toast = $('#copyToast');
        $toast.addClass('show');
        setTimeout(() => $toast.removeClass('show'), 2800);
    }

    /* ----- Smooth Scroll to Form ----- */
    $('a[href="#shorten-form"]').on('click', function (e) {
        e.preventDefault();
        const offset = $('#shorten-form').offset().top - 80;
        $('html, body').animate({ scrollTop: offset }, 600);
        setTimeout(() => $('#url').trigger('focus'), 700);
    });

    /* ----- Auto-scroll to result on success ----- */
    @if (session('shortened'))
    setTimeout(function () {
        const offset = $('#shorten-form').offset().top - 80;
        $('html, body').animate({ scrollTop: offset }, 800);
    }, 300);
    @endif

    /* ----- FAQ icon toggle ----- */
    $('.faq-question').on('click', function () {
        const target = $(this).data('bs-target');
        const isExpanded = $(this).attr('aria-expanded') === 'true';
        // Bootstrap handles the collapse, we just update our icon
        setTimeout(() => {
            const nowExpanded = $(target).hasClass('show');
            $(this).find('.faq-icon i').toggleClass('fa-plus', !nowExpanded).toggleClass('fa-minus', nowExpanded);
        }, 50);
    });
});
</script>
@endsection
