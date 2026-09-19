@extends('layouts.master')

@section('title', 'Privacy Policy — TinyUrls.in URL Shortener')
@section('meta_description', 'Read the TinyUrls.in Privacy Policy. Learn how we collect, use, and protect your data when you use our free URL shortening service. Your privacy is our priority.')
@section('meta_keywords', 'tinyurls privacy policy, url shortener privacy, data protection, tinyurls.in policy, link shortener privacy')
@section('og_title', 'Privacy Policy — TinyUrls.in')
@section('og_description', 'Your privacy matters to us. Read how TinyUrls.in handles your data when you use our free URL shortener service.')
@section('canonical', 'https://tinyurls.in/privacy-policy')
@section('robots', 'index, follow')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Privacy Policy — TinyUrls.in",
    "url": "https://tinyurls.in/privacy-policy",
    "description": "Privacy Policy for TinyUrls.in — India's free URL shortener service.",
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tinyurls.in/" },
            { "@type": "ListItem", "position": 2, "name": "Privacy Policy", "item": "https://tinyurls.in/privacy-policy" }
        ]
    }
}
</script>
@endsection

@section('styles')
<style>
    /* body bg inherited from master — cream + dot grid */

    /* Hero */
    .privacy-hero {
        background: linear-gradient(135deg, #07070F 0%, #17103D 58%, #301561 100%);
        padding: 86px 0 78px;
        position: relative; overflow: hidden;
    }
    .privacy-hero::before {
        content: '';
        position: absolute;
        width: 400px; height: 400px; border-radius: 50%;
        background: radial-gradient(circle, rgba(124,58,237,.6), transparent 68%);
        top: -100px; right: -80px; pointer-events: none;
    }
    .privacy-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.07); color: #C4B5FD;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50px; padding: 6px 16px;
        font-size: 0.82rem; font-weight: 600; margin-bottom: 20px;
    }
    .privacy-hero-title {
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        font-weight: 800; color: white; margin-bottom: 16px; line-height: 1.2;
    }
    .privacy-hero-sub {
        color: rgba(255,255,255,.64); font-size: 1.05rem;
        line-height: 1.75; max-width: 560px;
    }
    .privacy-updated {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
        border-radius: 50px; padding: 6px 14px;
        color: rgba(255,255,255,0.65); font-size: 0.8rem;
        margin-top: 20px;
    }

    /* Breadcrumb */
    .breadcrumb-nav {
        padding: 14px 0; background: white;
        border-bottom: 1px solid rgba(108,99,255,0.08);
    }
    .breadcrumb-nav ol {
        display: flex; align-items: center; gap: 8px;
        list-style: none; margin: 0; padding: 0; font-size: 0.85rem;
    }
    .breadcrumb-nav li a { color: #4F46E5; text-decoration: none; font-weight: 600; }
    .breadcrumb-nav li a:hover { text-decoration: underline; }
    .breadcrumb-nav .sep { color: #ccc; }
    .breadcrumb-nav .current { color: #8888aa; }

    /* Layout */
    .privacy-content { padding: 60px 0 80px; }

    /* Sidebar TOC */
    .toc-card {
        background: white;
        border: 1px solid rgba(108,99,255,0.1);
        border-radius: 16px;
        padding: 24px;
        position: sticky;
        top: 80px;
    }
    .toc-title {
        font-size: 0.85rem; font-weight: 700; color: #09090B;
        text-transform: uppercase; letter-spacing: 0.5px;
        margin-bottom: 16px;
        display: flex; align-items: center; gap: 8px;
    }
    .toc-list {
        list-style: none; padding: 0; margin: 0;
        display: flex; flex-direction: column; gap: 4px;
    }
    .toc-list a {
        display: block;
        color: #8888aa; text-decoration: none;
        font-size: 0.85rem; font-weight: 500;
        padding: 7px 12px;
        border-radius: 8px;
        transition: all 0.2s ease;
        line-height: 1.4;
    }
    .toc-list a:hover {
        color: #4F46E5;
        background: rgba(108,99,255,0.06);
    }
    .toc-num {
        display: inline-flex; align-items: center; justify-content: center;
        width: 20px; height: 20px;
        background: rgba(108,99,255,0.1); color: #4F46E5;
        border-radius: 4px; font-size: 0.72rem; font-weight: 700;
        margin-right: 6px; flex-shrink: 0;
    }

    /* Policy sections */
    .policy-section {
        margin-bottom: 40px;
        scroll-margin-top: 90px;
    }
    .policy-section-header {
        display: flex; align-items: center; gap: 14px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 14px; padding: 16px 20px;
        margin-bottom: 20px;
    }
    .policy-section-num {
        width: 36px; height: 36px; flex-shrink: 0;
        background: rgba(255,255,255,0.2);
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 800; font-size: 1rem;
    }
    .policy-section-title {
        color: white; font-size: 1.05rem; font-weight: 700; margin: 0;
    }
    .policy-body {
        padding: 0 4px;
        font-size: 0.93rem; color: #4a4a6a; line-height: 1.8;
    }
    .policy-body p { margin-bottom: 14px; }
    .policy-body p:last-child { margin-bottom: 0; }

    /* Feature grid inside policy */
    .policy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin: 16px 0;
    }
    .policy-grid-item {
        background: rgba(108,99,255,0.04);
        border: 1px solid rgba(108,99,255,0.1);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.25s ease;
    }
    .policy-grid-item:hover {
        background: rgba(108,99,255,0.08);
        border-color: rgba(108,99,255,0.2);
    }
    .pg-icon {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1rem; margin-bottom: 12px;
    }
    .pg-title { font-size: 0.9rem; font-weight: 700; color: #09090B; margin-bottom: 6px; }
    .pg-desc { font-size: 0.82rem; color: #8888aa; line-height: 1.6; margin: 0; }

    /* Do / Don't comparison */
    .compare-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
        margin: 16px 0;
    }
    .compare-item {
        border-radius: 14px; padding: 20px; text-align: center;
    }
    .compare-item.dont {
        background: rgba(244,63,94,0.06);
        border: 1px solid rgba(244,63,94,0.15);
    }
    .compare-item.do {
        background: rgba(16,185,129,0.06);
        border: 1px solid rgba(16,185,129,0.15);
    }
    .compare-icon {
        width: 52px; height: 52px; border-radius: 50%;
        margin: 0 auto 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; color: white;
    }
    .compare-item.dont .compare-icon { background: linear-gradient(135deg, #f43f5e, #e11d48); }
    .compare-item.do .compare-icon { background: linear-gradient(135deg, #10b981, #059669); }
    .compare-title { font-size: 0.9rem; font-weight: 700; margin-bottom: 8px; }
    .compare-item.dont .compare-title { color: #be123c; }
    .compare-item.do .compare-title { color: #065f46; }
    .compare-desc { font-size: 0.82rem; color: #8888aa; line-height: 1.6; margin: 0; }

    /* Alert box */
    .policy-alert {
        display: flex; align-items: flex-start; gap: 14px;
        background: rgba(16,185,129,0.06);
        border: 1px solid rgba(16,185,129,0.2);
        border-left: 4px solid #10b981;
        border-radius: 12px;
        padding: 18px 20px;
        margin: 16px 0;
    }
    .policy-alert i { color: #10b981; font-size: 1.2rem; flex-shrink: 0; margin-top: 2px; }
    .policy-alert p { color: #09090B; font-size: 0.9rem; line-height: 1.7; margin: 0; }

    /* Email btn */
    .email-btn-inline {
        display: inline-flex; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white; border: none; border-radius: 50px;
        padding: 10px 22px; font-size: 0.88rem; font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: none; cursor: pointer;
        box-shadow: 0 4px 15px rgba(108,99,255,0.3);
        transition: all 0.3s ease;
    }
    .email-btn-inline:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108,99,255,0.45);
        color: white;
    }

    /* Notice bar */
    .policy-notice {
        background: rgba(108,99,255,0.06);
        border: 1px solid rgba(108,99,255,0.15);
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 40px;
        display: flex; align-items: flex-start; gap: 14px;
    }
    .policy-notice i { color: #4F46E5; font-size: 1.2rem; flex-shrink: 0; margin-top: 2px; }
    .policy-notice p { font-size: 0.9rem; color: #4a4a6a; line-height: 1.7; margin: 0; }

    @media (max-width: 767px) {
        .compare-grid { grid-template-columns: 1fr; }
        .policy-grid { grid-template-columns: 1fr; }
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
                <li><span class="current" aria-current="page">Privacy Policy</span></li>
            </ol>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="privacy-hero" aria-label="Privacy Policy header">
        <div class="container" style="position:relative; z-index:1;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="privacy-hero-badge" aria-hidden="true">
                        <i class="fas fa-shield-alt"></i> Privacy Policy
                    </div>
                    <h1 class="privacy-hero-title">Your Privacy is Our Priority</h1>
                    <p class="privacy-hero-sub mx-auto">
                        This policy explains what data we collect, why we collect it, and how we protect it. We believe in complete transparency.
                    </p>
                    <div>
                        <span class="privacy-updated">
                            <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                            Last updated: April 2025
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Main content --}}
    <div class="privacy-content">
        <div class="container">
            <div class="row align-items-start g-5">

                {{-- Table of Contents (Sidebar) --}}
                <div class="col-lg-3 d-none d-lg-block">
                    <nav class="toc-card" aria-label="Table of contents">
                        <p class="toc-title">
                            <i class="fas fa-list" aria-hidden="true"></i> Contents
                        </p>
                        <ul class="toc-list" role="list">
                            <li><a href="#section-1"><span class="toc-num">1</span> Information We Collect</a></li>
                            <li><a href="#section-2"><span class="toc-num">2</span> How We Use Your Data</a></li>
                            <li><a href="#section-3"><span class="toc-num">3</span> How We Protect It</a></li>
                            <li><a href="#section-4"><span class="toc-num">4</span> Sharing Your Data</a></li>
                            <li><a href="#section-5"><span class="toc-num">5</span> Third-Party Links</a></li>
                            <li><a href="#section-6"><span class="toc-num">6</span> Your Rights</a></li>
                            <li><a href="#section-7"><span class="toc-num">7</span> Policy Changes</a></li>
                            <li><a href="#section-8"><span class="toc-num">8</span> Contact Us</a></li>
                        </ul>
                    </nav>
                </div>

                {{-- Main Policy Text --}}
                <div class="col-lg-9">

                    {{-- Agreement Notice --}}
                    <div class="policy-notice" role="note">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <p><strong>Agreement:</strong> By using TinyUrls.in, you agree to the data practices described in this Privacy Policy. If you disagree with any part, please discontinue use of the service.</p>
                    </div>

                    {{-- Section 1 --}}
                    <section id="section-1" class="policy-section" aria-labelledby="policy-title-1">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">1</div>
                            <h2 class="policy-section-title" id="policy-title-1">Information We Collect</h2>
                        </div>
                        <div class="policy-body">
                            <p>When you use TinyUrls.in, we may collect limited data to provide, maintain, and improve our service. We collect only what is necessary and nothing more.</p>
                            <div class="policy-grid">
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-user-shield"></i></div>
                                    <p class="pg-title">Personal Information</p>
                                    <p class="pg-desc">We don't require registration for basic use. If you contact us, we may receive your name and email address — only what you voluntarily provide.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-network-wired"></i></div>
                                    <p class="pg-title">Usage Data</p>
                                    <p class="pg-desc">We collect non-personal data such as your IP address (to track unique visitors), browser type, device information, and pages visited.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-link"></i></div>
                                    <p class="pg-title">URLs Submitted</p>
                                    <p class="pg-desc">The URLs you submit for shortening are stored in our database to enable redirect functionality. They are scanned for safety before being saved.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-cookie-bite"></i></div>
                                    <p class="pg-title">Cookies</p>
                                    <p class="pg-desc">We use session cookies for CSRF protection and basic functionality. You may disable cookies in your browser settings, though some features may be affected.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Section 2 --}}
                    <section id="section-2" class="policy-section" aria-labelledby="policy-title-2">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">2</div>
                            <h2 class="policy-section-title" id="policy-title-2">How We Use Your Information</h2>
                        </div>
                        <div class="policy-body">
                            <p>The limited data we collect serves specific, legitimate purposes. We never use it for advertising profiling or unsolicited communications.</p>
                            <div class="policy-grid">
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-cogs"></i></div>
                                    <p class="pg-title">Service Operation</p>
                                    <p class="pg-desc">To provide URL shortening, redirect functionality, and maintain our service reliably.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-shield-alt"></i></div>
                                    <p class="pg-title">Safety &amp; Security</p>
                                    <p class="pg-desc">To scan URLs for malware/phishing via Google Safe Browsing and log unsafe link attempts.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-chart-bar"></i></div>
                                    <p class="pg-title">Usage Analytics</p>
                                    <p class="pg-desc">To track unique visitors (by IP) for public-facing stats. No personal profiles are built.</p>
                                </div>
                                <div class="policy-grid-item">
                                    <div class="pg-icon" aria-hidden="true"><i class="fas fa-envelope"></i></div>
                                    <p class="pg-title">Support Communication</p>
                                    <p class="pg-desc">To respond to inquiries sent to help@abdulajij.in and provide assistance.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Section 3 --}}
                    <section id="section-3" class="policy-section" aria-labelledby="policy-title-3">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">3</div>
                            <h2 class="policy-section-title" id="policy-title-3">How We Protect Your Information</h2>
                        </div>
                        <div class="policy-body">
                            <div class="policy-alert">
                                <i class="fas fa-shield-alt" aria-hidden="true"></i>
                                <p>We implement industry-standard security measures to protect your data. All connections to TinyUrls.in are encrypted via HTTPS/TLS. Our servers use firewalls and access controls. While we strive for maximum security, no internet system is 100% invulnerable — please do not share sensitive information through shortened URLs.</p>
                            </div>
                        </div>
                    </section>

                    {{-- Section 4 --}}
                    <section id="section-4" class="policy-section" aria-labelledby="policy-title-4">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">4</div>
                            <h2 class="policy-section-title" id="policy-title-4">Sharing Your Information</h2>
                        </div>
                        <div class="policy-body">
                            <p>We are committed to never selling, renting, or trading your personal data. Here is exactly what we do and don't do:</p>
                            <div class="compare-grid">
                                <div class="compare-item dont">
                                    <div class="compare-icon" aria-hidden="true"><i class="fas fa-times"></i></div>
                                    <p class="compare-title">What We Never Do</p>
                                    <p class="compare-desc">We never sell, rent, or trade your personal data to third-party advertisers, data brokers, or marketers.</p>
                                </div>
                                <div class="compare-item do">
                                    <div class="compare-icon" aria-hidden="true"><i class="fas fa-check"></i></div>
                                    <p class="compare-title">What We May Share</p>
                                    <p class="compare-desc">Anonymized, aggregated statistics with analytics providers to improve the service. No individual data is shared.</p>
                                </div>
                            </div>
                            <p>We work with trusted hosting providers who process data only as required to deliver our service, under strict confidentiality obligations.</p>
                        </div>
                    </section>

                    {{-- Section 5 --}}
                    <section id="section-5" class="policy-section" aria-labelledby="policy-title-5">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">5</div>
                            <h2 class="policy-section-title" id="policy-title-5">Third-Party Links</h2>
                        </div>
                        <div class="policy-body">
                            <p>TinyUrls.in redirects users to external websites based on shortened links. These third-party websites have their own privacy policies that are entirely independent of ours. We are not responsible for the content, security, or privacy practices of any website your short links point to.</p>
                            <p>We recommend reviewing the privacy policies of any third-party sites you visit. Our Safe Browsing scan reduces risk, but it does not constitute an endorsement of any linked content.</p>
                        </div>
                    </section>

                    {{-- Section 6 --}}
                    <section id="section-6" class="policy-section" aria-labelledby="policy-title-6">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">6</div>
                            <h2 class="policy-section-title" id="policy-title-6">Your Rights</h2>
                        </div>
                        <div class="policy-body">
                            <p>You have the following rights regarding any personal data we may hold about you:</p>
                            <ul style="padding-left:20px; color:#4a4a6a; line-height:2;">
                                <li><strong>Access</strong> — Request a copy of any personal data we hold about you.</li>
                                <li><strong>Correction</strong> — Ask us to correct any inaccurate personal data.</li>
                                <li><strong>Deletion</strong> — Request deletion of your personal data from our systems.</li>
                                <li><strong>Objection</strong> — Object to specific processing of your data.</li>
                            </ul>
                            <p>To exercise any of these rights, contact us at:</p>
                            <a href="mailto:help@abdulajij.in" class="email-btn-inline">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                help@abdulajij.in
                            </a>
                        </div>
                    </section>

                    {{-- Section 7 --}}
                    <section id="section-7" class="policy-section" aria-labelledby="policy-title-7">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">7</div>
                            <h2 class="policy-section-title" id="policy-title-7">Changes to This Policy</h2>
                        </div>
                        <div class="policy-body">
                            <p>We may update this Privacy Policy periodically to reflect changes in our practices, technology, or legal requirements. When we do, the "Last updated" date at the top of this page will be revised.</p>
                            <p>We encourage you to review this page periodically. Continued use of TinyUrls.in after changes constitutes acceptance of the updated policy.</p>
                        </div>
                    </section>

                    {{-- Section 8 --}}
                    <section id="section-8" class="policy-section" aria-labelledby="policy-title-8">
                        <div class="policy-section-header">
                            <div class="policy-section-num" aria-hidden="true">8</div>
                            <h2 class="policy-section-title" id="policy-title-8">Contact Us About Privacy</h2>
                        </div>
                        <div class="policy-body">
                            <p>If you have any questions, concerns, or requests regarding this Privacy Policy or how we handle your data, please don't hesitate to reach out.</p>
                            <div style="background:white; border:1px solid #ededfc; border-radius:14px; padding:24px; display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
                                <div style="width:52px; height:52px; background:linear-gradient(135deg,#4F46E5,#7C3AED); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.2rem; flex-shrink:0;" aria-hidden="true">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div style="flex:1;">
                                    <p style="font-weight:700; color:#09090B; margin:0 0 4px; font-size:0.95rem;">Privacy Inquiries</p>
                                    <a href="mailto:help@abdulajij.in" style="color:#4F46E5; font-weight:600; font-size:0.9rem;">help@abdulajij.in</a>
                                    <p style="color:#8888aa; font-size:0.82rem; margin:4px 0 0;">Response within 24–48 hours, Mon–Fri 9AM–6PM IST</p>
                                </div>
                                <a href="mailto:help@abdulajij.in" class="email-btn-inline">
                                    <i class="fas fa-paper-plane" aria-hidden="true"></i> Contact Us
                                </a>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

@endsection
