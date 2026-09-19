@extends('layouts.master')

@section('title', 'Contact TinyUrls.in — Get Support for Our URL Shortener')
@section('meta_description', 'Have questions about TinyUrls.in? Contact our support team via email. We respond within 24–48 hours. Find answers to common URL shortener questions in our FAQ.')
@section('meta_keywords', 'contact tinyurls, url shortener support, tinyurls help, link shortener contact, url shortener faq')
@section('og_title', 'Contact TinyUrls.in — URL Shortener Support')
@section('og_description', 'Get in touch with the TinyUrls.in team. We\'re here to help with questions, feedback, or technical issues.')
@section('canonical', 'https://tinyurls.in/contact')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "name": "Contact TinyUrls.in",
    "url": "https://tinyurls.in/contact",
    "description": "Contact TinyUrls.in for support, feedback, or questions about our free URL shortener service.",
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tinyurls.in/" },
            { "@type": "ListItem", "position": 2, "name": "Contact", "item": "https://tinyurls.in/contact" }
        ]
    }
}
</script>
@endsection

@section('styles')
<style>
    /* body bg inherited from master — cream + dot grid */

    /* Hero */
    .contact-hero {
        background: linear-gradient(135deg, #07070F 0%, #17103D 58%, #301561 100%);
        padding: 96px 0 88px;
        position: relative;
        overflow: hidden;
    }
    .contact-hero::before {
        content: '';
        position: absolute;
        width: 400px; height: 400px; border-radius: 50%;
        background: radial-gradient(circle, rgba(124,58,237,.6), transparent 68%);
        top: -100px; right: -80px; pointer-events: none;
    }
    .contact-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.07); color: #C4B5FD;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50px; padding: 6px 16px;
        font-size: 0.82rem; font-weight: 600; margin-bottom: 20px;
    }
    .contact-hero-title {
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        font-weight: 800; color: white; margin-bottom: 18px; line-height: 1.2;
    }
    .contact-hero-sub {
        color: rgba(255,255,255,.64); font-size: 1.05rem;
        line-height: 1.75; max-width: 560px;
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

    /* Section */
    .contact-section { padding: 80px 0; }
    .section-label {
        display: inline-block;
        background: rgba(108,99,255,0.1); color: #4F46E5;
        border: 1px solid rgba(108,99,255,0.2);
        border-radius: 50px; padding: 6px 16px;
        font-size: 0.8rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px;
    }
    .section-title {
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 800; color: #09090B; margin-bottom: 14px;
    }
    .section-divider {
        width: 60px; height: 4px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 2px; margin: 16px 0 0;
    }

    /* Info cards */
    .info-card {
        background: white;
        border: 1px solid #ededfc;
        border-radius: 20px;
        padding: 32px;
        height: 100%;
        transition: all 0.3s ease;
    }
    .info-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(108,99,255,0.1);
        border-color: rgba(108,99,255,0.2);
    }
    .info-card-icon {
        width: 60px; height: 60px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: 20px;
    }
    .info-card-icon.purple { background: rgba(108,99,255,0.1); color: #4F46E5; }
    .info-card-icon.green  { background: rgba(16,185,129,0.1); color: #10b981; }
    .info-card-icon.orange { background: rgba(249,115,22,0.1); color: #f97316; }
    .info-card-title { font-size: 1.05rem; font-weight: 700; color: #09090B; margin-bottom: 8px; }
    .info-card-text { font-size: 0.87rem; color: #8888aa; line-height: 1.65; margin: 0; }
    .info-card-link {
        color: #4F46E5; font-weight: 700; font-size: 0.9rem;
        text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
    }
    .info-card-link:hover { text-decoration: underline; }

    /* Contact Form */
    .contact-form-card {
        background: white;
        border: 1px solid #ededfc;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(108,99,255,0.1);
    }
    .contact-form-header {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        padding: 24px 28px;
        display: flex; align-items: center; gap: 14px;
    }
    .form-header-icon {
        width: 48px; height: 48px;
        background: rgba(255,255,255,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.2rem;
    }
    .form-header-title { color: white; font-size: 1.15rem; font-weight: 700; margin: 0; }
    .form-header-sub { color: rgba(255,255,255,0.75); font-size: 0.82rem; margin: 2px 0 0; }

    .contact-form-body { padding: 28px; }

    .form-group { margin-bottom: 18px; }
    .form-lbl {
        display: block; font-size: 0.85rem; font-weight: 700;
        color: #09090B; margin-bottom: 7px;
    }
    .form-lbl span { color: #f43f5e; margin-left: 2px; }
    .form-inp, .form-ta {
        width: 100%;
        border: 2px solid #e8e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #09090B;
        background: #fafafa;
        transition: all 0.25s ease;
        outline: none;
    }
    .form-inp:focus, .form-ta:focus {
        border-color: #4F46E5;
        background: white;
        box-shadow: 0 0 0 4px rgba(108,99,255,0.1);
    }
    .form-inp::placeholder, .form-ta::placeholder { color: #bbb; }
    .form-ta { resize: vertical; min-height: 120px; }

    .btn-send {
        width: 100%;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white; border: none;
        border-radius: 12px; padding: 14px;
        font-size: 0.97rem; font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 18px rgba(108,99,255,0.3);
    }
    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108,99,255,0.45);
    }

    .form-note {
        margin-top: 14px;
        background: rgba(249,115,22,0.06);
        border: 1px solid rgba(249,115,22,0.15);
        border-radius: 10px;
        padding: 12px 14px;
        display: flex; align-items: flex-start; gap: 8px;
        font-size: 0.8rem; color: #78350f;
    }
    .form-note i { color: #f97316; margin-top: 1px; flex-shrink: 0; }

    /* FAQ */
    .faq-section { padding: 80px 0; background-color: #FFFFFF; background-image: radial-gradient(rgba(79,70,229,0.04) 1px, transparent 1px); background-size: 22px 22px; }
    .faq-item {
        border: 1px solid #ededfc; border-radius: 14px;
        margin-bottom: 12px; overflow: hidden; transition: all 0.2s ease;
    }
    .faq-item:hover { border-color: rgba(108,99,255,0.25); }
    .faq-question {
        width: 100%; background: none; border: none;
        padding: 18px 22px;
        display: flex; justify-content: space-between; align-items: center;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.95rem; font-weight: 700; color: #09090B;
        text-align: left; transition: color 0.2s ease;
    }
    .faq-question:hover { color: #4F46E5; }
    .faq-icon {
        width: 28px; height: 28px; border-radius: 50%;
        background: rgba(108,99,255,0.1); color: #4F46E5;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; transition: all 0.3s ease; flex-shrink: 0;
    }
    .faq-question[aria-expanded="true"] .faq-icon {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white; transform: rotate(45deg);
    }
    .faq-answer {
        padding: 0 22px; font-size: 0.88rem; color: #6b7280; line-height: 1.7;
    }
    .faq-answer.show { padding-bottom: 18px; }

    /* Response promise */
    .promise-card {
        background: linear-gradient(135deg, rgba(108,99,255,0.05), rgba(168,85,247,0.05));
        border: 1px solid rgba(108,99,255,0.12);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
    }
    .promise-num { font-size: 1.6rem; font-weight: 800; color: #4F46E5; display: block; }
    .promise-lbl { font-size: 0.78rem; color: #8888aa; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
</style>
@endsection

@section('content')

    {{-- Breadcrumb --}}
    <nav class="breadcrumb-nav" aria-label="Breadcrumb">
        <div class="container">
            <ol>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><span class="sep" aria-hidden="true">›</span></li>
                <li><span class="current" aria-current="page">Contact</span></li>
            </ol>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="contact-hero" aria-label="Contact page hero">
        <div class="container" style="position:relative; z-index:1;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="contact-hero-badge" aria-hidden="true">
                        <i class="fas fa-comments"></i> Contact Us
                    </div>
                    <h1 class="contact-hero-title">We'd Love to Hear From You</h1>
                    <p class="contact-hero-sub mx-auto">
                        Whether you have a question, a feature suggestion, or just want to say hello — our team is ready to listen. Reach out and we'll get back to you within 24–48 hours.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Info Cards --}}
    <section class="contact-section" aria-labelledby="contact-info-title">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Get in Touch</div>
                <h2 class="section-title" id="contact-info-title">How to Reach Us</h2>
                <div class="section-divider mx-auto mt-3"></div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="info-card-icon purple mx-auto" aria-hidden="true">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="info-card-title">Email Support</h3>
                        <p class="info-card-text mb-3">The best way to reach us. We aim to respond within 24–48 hours on business days.</p>
                        <a href="mailto:help@abdulajij.in" class="info-card-link">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                            help@abdulajij.in
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="info-card-icon green mx-auto" aria-hidden="true">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="info-card-title">Support Hours</h3>
                        <p class="info-card-text">Monday – Friday<br><strong style="color:#09090B;">9:00 AM – 6:00 PM IST</strong></p>
                        <p class="info-card-text mt-2">Weekends &amp; holidays may have delayed responses.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card text-center">
                        <div class="info-card-icon orange mx-auto" aria-hidden="true">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3 class="info-card-title">Location</h3>
                        <p class="info-card-text">TinyUrls.in is proudly built and operated from:</p>
                        <p class="info-card-text"><strong style="color:#09090B;">Noida, Uttar Pradesh<br>India</strong></p>
                    </div>
                </div>
            </div>

            {{-- Form + FAQ --}}
            <div class="row g-5 align-items-start">
                {{-- Left: FAQ --}}
                <div class="col-lg-7">
                    <div class="section-label mb-3">FAQ</div>
                    <h2 class="section-title" style="font-size:1.8rem;">Frequently Asked Questions</h2>
                    <p style="color:#8888aa; margin-bottom:28px; line-height:1.7;">
                        Check below for instant answers to common questions about TinyUrls.in.
                    </p>

                    <div id="contactFaqAccordion">
                        @php
                        $faqs = [
                            ['q' => 'How long are shortened URLs active?', 'a' => 'All shortened URLs on TinyUrls.in are active indefinitely by default. They are only removed if they violate our usage policies or are reported for abuse. We are working on adding optional link expiry dates soon.'],
                            ['q' => 'Is there an API for programmatic URL shortening?', 'a' => 'We are actively working on a developer API. If you\'re interested in early access or want to discuss integration, please email us at help@abdulajij.in and we\'ll get back to you.'],
                            ['q' => 'Can I change or delete my short link after creating it?', 'a' => 'Currently, links cannot be edited after creation. If you need a link removed for any reason, email us with the short URL and we\'ll handle it promptly.'],
                            ['q' => 'Why is my URL being rejected?', 'a' => 'We validate every URL for proper format and run it through Google\'s Safe Browsing API. If your URL is rejected, it may be malformed (missing https://) or flagged as potentially unsafe. Ensure it starts with https:// and is a valid, accessible URL.'],
                            ['q' => 'Is TinyUrls.in really free forever?', 'a' => 'Yes, absolutely. TinyUrls.in is and will remain 100% free. No sign-up, no limits, no hidden charges. We are committed to keeping this service accessible to everyone.'],
                        ];
                        @endphp

                        @foreach($faqs as $i => $faq)
                        <div class="faq-item">
                            <button
                                class="faq-question"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#cfaqAnswer{{ $i }}"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                aria-controls="cfaqAnswer{{ $i }}"
                            >
                                {{ $faq['q'] }}
                                <span class="faq-icon" aria-hidden="true">
                                    <i class="fas fa-plus"></i>
                                </span>
                            </button>
                            <div id="cfaqAnswer{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#contactFaqAccordion">
                                <div class="faq-answer show">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4 p-4" style="background:rgba(108,99,255,0.04); border:1px solid rgba(108,99,255,0.1); border-radius:14px;">
                        <p style="color:#4a4a6a; font-size:0.9rem; margin:0; line-height:1.7;">
                            <strong style="color:#4F46E5;">Still have questions?</strong>
                            If your question isn't answered above, email us directly at
                            <a href="mailto:help@abdulajij.in" style="color:#4F46E5; font-weight:600;">help@abdulajij.in</a>
                            and we'll respond within 24–48 hours.
                        </p>
                    </div>
                </div>

                {{-- Right: Contact Form --}}
                <div class="col-lg-5">
                    <div class="contact-form-card" style="position: sticky; top: 80px;">
                        <div class="contact-form-header">
                            <div class="form-header-icon" aria-hidden="true">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>
                            <div>
                                <h3 class="form-header-title">Send Us a Message</h3>
                                <p class="form-header-sub">We reply within 24–48 hours</p>
                            </div>
                        </div>
                        <div class="contact-form-body">
                            <form action="mailto:help@abdulajij.in" method="POST" enctype="text/plain" aria-label="Contact form">
                                <div class="form-group">
                                    <label for="contact-name" class="form-lbl">Your Name <span aria-hidden="true">*</span></label>
                                    <input type="text" id="contact-name" name="name" class="form-inp"
                                           placeholder="e.g. Rahul Sharma" required autocomplete="name">
                                </div>
                                <div class="form-group">
                                    <label for="contact-email" class="form-lbl">Email Address <span aria-hidden="true">*</span></label>
                                    <input type="email" id="contact-email" name="email" class="form-inp"
                                           placeholder="you@example.com" required autocomplete="email">
                                </div>
                                <div class="form-group">
                                    <label for="contact-subject" class="form-lbl">Subject</label>
                                    <input type="text" id="contact-subject" name="subject" class="form-inp"
                                           placeholder="How can we help?">
                                </div>
                                <div class="form-group">
                                    <label for="contact-message" class="form-lbl">Message <span aria-hidden="true">*</span></label>
                                    <textarea id="contact-message" name="message" class="form-ta"
                                              placeholder="Describe your question or feedback in detail..." required></textarea>
                                </div>
                                <button type="submit" class="btn-send">
                                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                    Send Message
                                </button>
                            </form>
                            <div class="form-note" role="note">
                                <i class="fas fa-info-circle" aria-hidden="true"></i>
                                <span>This form opens your default email client. You can also email us directly at <strong>help@abdulajij.in</strong>.</span>
                            </div>

                            {{-- Response promise --}}
                            <div class="row g-3 mt-3">
                                <div class="col-6">
                                    <div class="promise-card">
                                        <span class="promise-num">24–48h</span>
                                        <span class="promise-lbl">Response Time</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="promise-card">
                                        <span class="promise-num">100%</span>
                                        <span class="promise-lbl">Reply Rate</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
$(document).ready(function () {
    // FAQ icon toggle
    $('.faq-question').on('click', function () {
        const target = $(this).data('bs-target');
        setTimeout(() => {
            const nowExpanded = $(target).hasClass('show');
            $(this).find('.faq-icon i').toggleClass('fa-plus', !nowExpanded).toggleClass('fa-minus', nowExpanded);
        }, 50);
    });
});
</script>
@endsection
