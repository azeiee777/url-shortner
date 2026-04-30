@extends('layouts.master')

@section('title', 'Free URL Shortener — Create Short Links Instantly | TinyUrls.in')
@section('meta_description', 'TinyUrls.in is India\'s fastest free URL shortener. Paste any long URL, create a custom short link, and share it in seconds. No sign-up required. 100% free forever.')
@section('meta_keywords', 'free url shortener, url shortener india, shorten url online, custom short link, tiny urls, link shortener, short url, tinyurls.in, bitly alternative, bitly free, bit.ly alternative, tinyurl alternative, tinyurl.com alternative, best url shortener, url shortener without sign up, url shortener no account, url shortener no login, url shortener free forever, url shortener online free, short link generator, make short url, create short url, url compressor, url cutter, shorten long url, tiny link maker, url shortener for instagram, url shortener for whatsapp, url shortener for twitter, url shortener for youtube, url shortener for facebook, url shortener for email, url shortener social media, url shortener for business, url shortener india free, custom url alias, branded short link, custom url shortener, permanent url shortener, secure url shortener, safe url shortener, url shortener https, url shortener with analytics, goo.gl alternative, ow.ly alternative, rebrandly alternative, short.io alternative, cutt.ly alternative, is.gd alternative, snip.ly alternative, short url free 2024, short url free 2025, best free link shortener, free link shortener india, url shortener for marketing, url shortener whatsapp link, url shortener for sms, url shortener for bio, link in bio shortener, qr code url shortener, url shortener tool online')
@section('og_title', 'Free URL Shortener — Create Short Links Instantly | TinyUrls.in')
@section('og_description', 'Shorten any URL in one click. Custom aliases, fast redirects, safe link scanning — 100% free at TinyUrls.in')
@section('canonical', 'https://tinyurls.in/')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {"@type":"Question","name":"Is TinyUrls.in completely free?","acceptedAnswer":{"@type":"Answer","text":"Yes, TinyUrls.in is 100% free forever. No sign-up, no premium plans, no hidden charges — unlimited URL shortening at no cost. Unlike Bitly which limits free users, TinyUrls.in is unlimited and free."}},
        {"@type":"Question","name":"How do I create a short URL?","acceptedAnswer":{"@type":"Answer","text":"Simply paste your long URL into the box on our homepage, optionally add a custom alias, and click 'Shorten URL'. Your short link is ready instantly — no account needed."}},
        {"@type":"Question","name":"Can I create a custom short link?","acceptedAnswer":{"@type":"Answer","text":"Absolutely! Click 'Custom Alias' before shortening to set a memorable branded alias like tinyurls.in/my-brand. Custom aliases are free and permanent."}},
        {"@type":"Question","name":"Are the shortened URLs safe?","acceptedAnswer":{"@type":"Answer","text":"Every URL is scanned against Google's Safe Browsing database before shortening. Malicious, phishing, and malware links are automatically blocked to protect your audience."}},
        {"@type":"Question","name":"How long do shortened URLs last?","acceptedAnswer":{"@type":"Answer","text":"All shortened URLs on TinyUrls.in are permanent by default and never expire. They remain active indefinitely unless flagged for abuse — unlike some services that expire free links."}},
        {"@type":"Question","name":"Is TinyUrls.in a good Bitly alternative?","acceptedAnswer":{"@type":"Answer","text":"Yes! TinyUrls.in is the best free Bitly alternative. Unlike Bitly's free plan which limits you to 10 links/month, TinyUrls.in offers unlimited free URL shortening with custom aliases, no sign-up required, and permanent links — all at zero cost."}},
        {"@type":"Question","name":"Can I use TinyUrls.in instead of TinyURL?","acceptedAnswer":{"@type":"Answer","text":"Absolutely. TinyUrls.in is a modern TinyURL alternative that offers everything TinyURL does, plus custom aliases, Google Safe Browsing protection, and a clean modern interface — all free, no sign-up needed."}},
        {"@type":"Question","name":"Does TinyUrls.in work with WhatsApp and Instagram?","acceptedAnswer":{"@type":"Answer","text":"Yes! TinyUrls.in is perfect for WhatsApp, Instagram, Twitter, Facebook, and all social media platforms. Shorten any long URL to a clean tinyurls.in link and share it anywhere."}},
        {"@type":"Question","name":"Is there a URL shortener that doesn't require sign-up?","acceptedAnswer":{"@type":"Answer","text":"Yes — TinyUrls.in requires zero sign-up or account creation. Just paste your URL, click Shorten, and your short link is ready instantly. No email, no password, no registration needed."}},
        {"@type":"Question","name":"Can I use TinyUrls.in for business and marketing?","acceptedAnswer":{"@type":"Answer","text":"Absolutely. TinyUrls.in is ideal for email marketing, social media campaigns, print materials, and WhatsApp marketing. Custom branded aliases like tinyurls.in/your-brand improve click-through rates and look professional."}},
        {"@type":"Question","name":"What happened to Google's URL shortener (goo.gl)?","acceptedAnswer":{"@type":"Answer","text":"Google shut down goo.gl (Google URL Shortener) in 2019. TinyUrls.in is a free goo.gl alternative that offers permanent short links, custom aliases, and safe browsing protection — all without needing a Google account."}},
        {"@type":"Question","name":"Can I shorten YouTube, Instagram, or Amazon links?","acceptedAnswer":{"@type":"Answer","text":"Yes! TinyUrls.in can shorten any valid URL — YouTube videos, Instagram posts, Amazon product links, Google Drive files, Zoom meeting links, and more. Just paste the URL and click Shorten."}},
        {"@type":"Question","name":"Is TinyUrls.in safe to use?","acceptedAnswer":{"@type":"Answer","text":"Yes. TinyUrls.in uses HTTPS encryption for all links and runs every URL through Google's Safe Browsing API before shortening. We never sell your data and your links are private by default."}}
    ]
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "HowTo",
    "name": "How to Shorten a URL for Free",
    "description": "Learn how to create a free short URL using TinyUrls.in — India's best free URL shortener, no sign-up required.",
    "totalTime": "PT30S",
    "estimatedCost": {
        "@type": "MonetaryAmount",
        "currency": "INR",
        "value": "0"
    },
    "tool": [
        {
            "@type": "HowToTool",
            "name": "TinyUrls.in URL Shortener"
        }
    ],
    "step": [
        {
            "@type": "HowToStep",
            "position": 1,
            "name": "Copy your long URL",
            "text": "Copy the long URL you want to shorten from your browser address bar or any source.",
            "url": "https://tinyurls.in/#shorten-form"
        },
        {
            "@type": "HowToStep",
            "position": 2,
            "name": "Paste the URL into TinyUrls.in",
            "text": "Go to TinyUrls.in and paste your long URL into the input box on the homepage.",
            "url": "https://tinyurls.in/#shorten-form"
        },
        {
            "@type": "HowToStep",
            "position": 3,
            "name": "Add a custom alias (optional)",
            "text": "Click 'Custom Alias' to set a memorable branded link like tinyurls.in/my-brand instead of a random code.",
            "url": "https://tinyurls.in/#shorten-form"
        },
        {
            "@type": "HowToStep",
            "position": 4,
            "name": "Click Shorten URL",
            "text": "Click the 'Shorten URL' button. Your free short link is created instantly.",
            "url": "https://tinyurls.in/#shorten-form"
        },
        {
            "@type": "HowToStep",
            "position": 5,
            "name": "Copy and share your short link",
            "text": "Copy your new TinyUrls.in short link and share it on WhatsApp, Instagram, email, or anywhere.",
            "url": "https://tinyurls.in/#shorten-form"
        }
    ]
}
</script>
@endsection

@section('styles')
<style>
/* =============================================
   TINYURLS — PREMIUM 2025 DESIGN
   Palette: Indigo #4F46E5 · Violet #7C3AED
   Hero: near-black #07070F + dot-grid + orbs
   Body: warm off-white #FAFAF8
   ============================================= */

/* body bg inherited from master — cream #F9F7F2 + dot grid */

/* ======= HERO ======= */
.hero-section {
    background: #07070F;
    padding: 100px 0 150px;
    position: relative;
    overflow: hidden;
}
/* Dot-grid texture */
.hero-section::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
}
/* Aurora orbs */
.hero-orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); pointer-events: none;
}
.hero-orb-1 {
    width: 520px; height: 520px;
    background: radial-gradient(circle, rgba(79,70,229,0.38) 0%, transparent 70%);
    top: -140px; right: -120px;
    animation: float 10s ease-in-out infinite;
}
.hero-orb-2 {
    width: 380px; height: 380px;
    background: radial-gradient(circle, rgba(124,58,237,0.28) 0%, transparent 70%);
    bottom: -80px; left: -80px;
    animation: float 13s ease-in-out infinite; animation-delay: -5s;
}
.hero-orb-3 {
    width: 240px; height: 240px;
    background: radial-gradient(circle, rgba(236,72,153,0.18) 0%, transparent 70%);
    top: 52%; left: 40%;
    animation: float 8s ease-in-out infinite; animation-delay: -3s;
}

/* Hero typography */
.hero-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(79,70,229,0.15);
    border: 1px solid rgba(129,140,248,0.3);
    border-radius: 50px; padding: 5px 16px;
    color: #818CF8; font-size: 0.8rem; font-weight: 700;
    letter-spacing: 0.3px; margin-bottom: 22px;
}
.hero-title {
    font-size: clamp(2.2rem, 5.5vw, 3.8rem);
    font-weight: 800; color: #fff;
    line-height: 1.17; margin-bottom: 20px; letter-spacing: -0.5px;
}
.hero-title .highlight {
    background: linear-gradient(90deg, #818CF8 0%, #C084FC 45%, #F9A8D4 100%);
    background-size: 200% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: shimmer 5s linear infinite;
}
.hero-subtitle {
    font-size: 1.08rem; color: rgba(255,255,255,0.56);
    max-width: 500px; line-height: 1.8; margin-bottom: 36px;
}

/* Hero stats — bordered tile row */
.hero-stats {
    display: flex; flex-wrap: wrap;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px; overflow: hidden; width: fit-content;
}
.hero-stat-item {
    padding: 14px 26px;
    border-right: 1px solid rgba(255,255,255,0.08);
}
.hero-stat-item:last-child { border-right: none; }
.hero-stat-num {
    display: block; font-size: 1.45rem; font-weight: 800; line-height: 1.2;
    background: linear-gradient(135deg, #818CF8, #C084FC);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.hero-stat-lbl {
    display: block; font-size: 0.7rem; font-weight: 600;
    color: rgba(255,255,255,0.36); text-transform: uppercase;
    letter-spacing: 0.6px; margin-top: 3px;
}

/* Hero right: URL demo card */
.hero-url-demo {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px; padding: 28px 28px 24px;
    backdrop-filter: blur(16px);
    width: 100%; max-width: 320px;
    position: relative;
}
.demo-label {
    font-size: 0.68rem; font-weight: 700;
    color: rgba(255,255,255,0.32);
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;
}
.demo-long-url {
    font-size: 0.75rem; color: rgba(255,255,255,0.38);
    word-break: break-all; line-height: 1.5;
    padding: 9px 12px; background: rgba(0,0,0,0.3);
    border-radius: 8px; margin-bottom: 14px;
    font-family: 'Courier New', monospace;
}
.demo-arrow {
    text-align: center; font-size: 1.3rem; color: #818CF8;
    margin-bottom: 14px; display: block;
    animation: float 3s ease-in-out infinite;
}
.demo-short-url {
    font-size: 0.97rem; font-weight: 700; color: #818CF8;
    padding: 9px 12px; background: rgba(79,70,229,0.15);
    border: 1px solid rgba(129,140,248,0.3);
    border-radius: 8px; font-family: 'Courier New', monospace;
    margin-bottom: 14px; display: block;
}
.demo-copy-btn {
    width: 100%;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 10px; padding: 11px;
    font-size: 0.82rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    opacity: 0.8; cursor: default;
}

/* ======= SHORTENER CARD ======= */
.shortener-wrapper {
    position: relative; z-index: 10; margin-top: -90px;
}
/* Gradient-border ring */
.card-ring {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 55%, #C084FC 100%);
    border-radius: 26px; padding: 1.5px;
    box-shadow: 0 32px 80px rgba(79,70,229,0.22), 0 8px 20px rgba(0,0,0,0.15);
}
.shortener-card {
    background: #fff; border-radius: 24px; overflow: hidden;
}
.shortener-card-header {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    padding: 22px 30px; display: flex; align-items: center; gap: 14px;
}
.shortener-card-header .header-icon {
    width: 44px; height: 44px;
    background: rgba(255,255,255,0.18); border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.15rem;
}
.shortener-card-header h2 { color: white; font-size: 1.15rem; font-weight: 700; margin: 0; }
.shortener-card-header p { color: rgba(255,255,255,0.68); font-size: 0.82rem; margin: 2px 0 0; }
.shortener-card-body { padding: 28px 30px 26px; }

/* Inputs */
.input-group-custom { position: relative; margin-bottom: 14px; }
.input-icon {
    position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    color: #7C3AED; font-size: 0.95rem; z-index: 2; pointer-events: none;
}
.input-field {
    width: 100%; border: 1.5px solid #E4E4E7;
    border-radius: 12px; padding: 14px 16px 14px 44px;
    font-size: 0.97rem; font-family: 'Plus Jakarta Sans', sans-serif;
    color: #09090B; background: #FAFAFA;
    transition: all 0.2s ease; outline: none;
}
.input-field:focus {
    border-color: #4F46E5; background: white;
    box-shadow: 0 0 0 3.5px rgba(79,70,229,0.12);
}
.input-field::placeholder { color: #A1A1AA; }
.input-hint {
    font-size: 0.78rem; color: #A1A1AA; margin-top: 5px; padding-left: 2px;
    display: flex; align-items: center; gap: 5px;
}
.input-hint strong { color: #52525B; }

/* Buttons */
.form-actions { display: flex; gap: 10px; margin-top: 18px; }
.btn-shorten {
    flex: 1; background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 12px;
    padding: 14px 20px; font-size: 0.97rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    box-shadow: 0 4px 16px rgba(79,70,229,0.32); transition: all 0.25s ease;
}
.btn-shorten:hover { transform: translateY(-2px); box-shadow: 0 8px 26px rgba(79,70,229,0.46); }
.btn-shorten:active { transform: translateY(0); }

.btn-custom {
    background: transparent; border: 1.5px solid #E4E4E7;
    border-radius: 12px; padding: 14px 18px;
    font-size: 0.875rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #4F46E5; cursor: pointer; white-space: nowrap;
    display: flex; align-items: center; gap: 7px; transition: all 0.2s ease;
}
.btn-custom:hover { border-color: #4F46E5; background: rgba(79,70,229,0.05); }
.btn-custom.active { border-color: #4F46E5; background: rgba(79,70,229,0.08); }

/* Alerts */
.alert-success-custom {
    background: #F0FDF4; border: 1px solid #BBF7D0;
    border-left: 3px solid #22C55E;
    border-radius: 12px; padding: 16px 18px; margin-bottom: 18px;
}
.alert-danger-custom {
    background: #FFF1F2; border: 1px solid #FECDD3;
    border-left: 3px solid #F43F5E;
    border-radius: 12px; padding: 16px 18px; margin-bottom: 18px;
}
.alert-title { font-weight: 700; font-size: 0.9rem; margin-bottom: 4px; }
.alert-success-custom .alert-title { color: #14532D; }
.alert-danger-custom .alert-title { color: #881337; }
.alert-body { font-size: 0.875rem; }
.alert-success-custom .alert-body { color: #166534; }
.alert-danger-custom .alert-body { color: #9F1239; }

.url-result {
    display: flex; align-items: center; gap: 10px; margin-top: 10px;
    background: white; border: 1px solid #86EFAC;
    border-radius: 9px; padding: 9px 12px;
}
.url-result a {
    color: #4F46E5; font-weight: 700; font-size: 0.95rem;
    text-decoration: none; word-break: break-all; flex: 1;
}
.url-result a:hover { text-decoration: underline; }
.btn-copy {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 7px;
    padding: 6px 14px; font-size: 0.78rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer;
    display: flex; align-items: center; gap: 5px;
    transition: all 0.2s ease; white-space: nowrap;
}
.btn-copy:hover { opacity: 0.88; transform: scale(1.02); }
.btn-copy.copied { background: linear-gradient(135deg, #16A34A, #059669); }

.form-trust {
    display: flex; gap: 16px; margin-top: 18px; flex-wrap: wrap;
    padding-top: 16px; border-top: 1px solid #F4F4F5;
}
.form-trust-item {
    display: flex; align-items: center; gap: 5px;
    font-size: 0.78rem; color: #A1A1AA; font-weight: 500;
}
.form-trust-item i { color: #22C55E; }

/* ── Guest Save Nudge ── */
.guest-save-nudge {
    background: linear-gradient(135deg, #EEF2FF 0%, #F5F3FF 100%);
    border: 1.5px solid rgba(79,70,229,0.25);
    border-radius: 14px; padding: 16px 20px; margin-bottom: 16px;
}
.nudge-icon {
    width: 40px; height: 40px; border-radius: 12px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 0.95rem; flex-shrink: 0;
}
.nudge-title { font-weight: 700; font-size: 0.9rem; color: #09090B; }
.nudge-sub   { font-size: 0.8rem; color: #71717A; margin-top: 2px; }
.nudge-btn-ghost {
    border: 1.5px solid rgba(79,70,229,0.35); color: #4F46E5;
    border-radius: 50px; padding: 7px 16px; font-size: 0.82rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s; white-space: nowrap;
}
.nudge-btn-ghost:hover { background: rgba(79,70,229,0.07); color: #4F46E5; }
.nudge-btn-primary {
    background: linear-gradient(135deg, #4F46E5, #7C3AED); color: #fff;
    border: none; border-radius: 50px; padding: 7px 16px; font-size: 0.82rem; font-weight: 700;
    text-decoration: none; transition: all 0.2s; white-space: nowrap;
    box-shadow: 0 3px 12px rgba(79,70,229,0.35);
}
.nudge-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 5px 18px rgba(79,70,229,0.5); color: #fff; }

.auth-save-confirm {
    background: #f0fdf4; border: 1.5px solid #86efac; color: #166534;
    border-radius: 12px; padding: 12px 16px; margin-bottom: 16px;
    font-size: 0.88rem; font-weight: 600; display: flex; align-items: center;
}

/* ── Login Inspiration Section ── */
.login-inspire {
    padding: 80px 0;
    background: linear-gradient(135deg, #07070F 0%, #1a1040 100%);
    position: relative; overflow: hidden;
}
.login-inspire::before {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(79,70,229,0.12) 1px, transparent 1px);
    background-size: 28px 28px;
}
.inspire-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.18; }
.inspire-orb-1 { width: 280px; height: 280px; background: #4F46E5; top: -80px; right: 5%; }
.inspire-orb-2 { width: 200px; height: 200px; background: #7C3AED; bottom: -60px; left: 8%; }
.inspire-title { font-size: clamp(1.5rem, 3vw, 2rem); font-weight: 800; color: #fff; }
.inspire-sub   { color: rgba(255,255,255,0.55); font-size: 0.95rem; }
.inspire-perk {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 18px; background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1); border-radius: 16px;
    transition: all 0.2s ease;
}
.inspire-perk:hover { background: rgba(255,255,255,0.09); transform: translateY(-2px); }
.inspire-perk-icon {
    width: 42px; height: 42px; border-radius: 12px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 1rem; flex-shrink: 0;
}
.inspire-perk-title { font-weight: 700; color: #fff; font-size: 0.9rem; }
.inspire-perk-desc  { color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 3px; }

/* ======= HOW IT WORKS ======= */
.how-section {
    padding: 96px 0;
    background-color: #FFFFFF;
    background-image: radial-gradient(rgba(79,70,229,0.04) 1px, transparent 1px);
    background-size: 22px 22px;
}
.section-title {
    font-size: clamp(1.65rem, 3vw, 2.4rem);
    font-weight: 800; color: #09090B; margin-bottom: 12px;
}
.section-subtitle {
    font-size: 1rem; color: #A1A1AA; max-width: 480px; margin: 0 auto; line-height: 1.75;
}
.step-card {
    padding: 28px 24px; background: #FAFAF8;
    border: 1px solid #E4E4E7; border-radius: 18px;
    height: 100%; transition: all 0.28s ease;
}
.step-card:hover {
    transform: translateY(-6px); background: white;
    box-shadow: 0 12px 40px rgba(79,70,229,0.1);
    border-color: rgba(79,70,229,0.2);
}
.step-number {
    display: inline-flex; align-items: center; justify-content: center;
    width: 46px; height: 46px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border-radius: 13px; font-size: 1.1rem; font-weight: 800;
    margin-bottom: 16px; box-shadow: 0 4px 14px rgba(79,70,229,0.3);
}
.step-title { font-size: 1.05rem; font-weight: 700; color: #09090B; margin-bottom: 8px; }
.step-desc { font-size: 0.875rem; color: #A1A1AA; line-height: 1.65; margin: 0; }

/* ======= FEATURES ======= */
.features-section { padding: 96px 0; background: transparent; } /* shows cream+dot body */
.feature-card {
    background: white; border: 1px solid #E4E4E7;
    border-radius: 18px; padding: 28px 24px;
    height: 100%; transition: all 0.3s ease;
    position: relative; overflow: hidden;
}
/* Accent top-bar — unique per card, triggered by wrapper class */
.feature-card::after {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 2.5px;
    border-radius: 18px 18px 0 0;
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.3s ease;
}
.feature-card:hover { transform: translateY(-7px); box-shadow: 0 16px 44px rgba(0,0,0,0.07); border-color: #D4D4D8; }
.feature-card:hover::after { transform: scaleX(1); }
.fc-indigo  .feature-card::after { background: #4F46E5; }
.fc-emerald .feature-card::after { background: #059669; }
.fc-sky     .feature-card::after { background: #0284C7; }
.fc-amber   .feature-card::after { background: #D97706; }
.fc-violet  .feature-card::after { background: #7C3AED; }
.fc-rose    .feature-card::after { background: #E11D48; }

.feature-icon-wrap {
    width: 56px; height: 56px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem; margin-bottom: 18px;
}
.fi-indigo  { background: rgba(79,70,229,0.1);  color: #4F46E5; }
.fi-emerald { background: rgba(5,150,105,0.1);  color: #059669; }
.fi-sky     { background: rgba(2,132,199,0.1);  color: #0284C7; }
.fi-amber   { background: rgba(217,119,6,0.1);  color: #D97706; }
.fi-violet  { background: rgba(124,58,237,0.1); color: #7C3AED; }
.fi-rose    { background: rgba(225,29,72,0.1);  color: #E11D48; }

.feature-title { font-size: 1rem; font-weight: 700; color: #09090B; margin-bottom: 9px; }
.feature-desc  { font-size: 0.85rem; color: #A1A1AA; line-height: 1.65; margin: 0; }

/* ======= TRUST (near-black) ======= */
.trust-section {
    padding: 80px 0; background: #07070F;
    position: relative; overflow: hidden;
}
.trust-section::before {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 28px 28px; pointer-events: none;
}
.trust-section::after {
    content: ''; position: absolute;
    width: 600px; height: 300px; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(79,70,229,0.18) 0%, transparent 70%);
    top: 50%; left: 50%; transform: translate(-50%,-50%); pointer-events: none;
}
.trust-title { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; color: white; margin-bottom: 10px; }
.trust-subtitle { color: rgba(255,255,255,0.44); font-size: 1rem; max-width: 460px; margin: 0 auto 40px; }
.trust-feature {
    display: flex; align-items: flex-start; gap: 14px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px; padding: 20px; height: 100%;
    transition: all 0.25s ease;
}
.trust-feature:hover {
    background: rgba(255,255,255,0.07);
    border-color: rgba(129,140,248,0.25); transform: translateY(-3px);
}
.trust-feature-icon {
    width: 42px; height: 42px;
    background: rgba(79,70,229,0.2); border: 1px solid rgba(129,140,248,0.2);
    border-radius: 11px; display: flex; align-items: center; justify-content: center;
    color: #818CF8; font-size: 1rem; flex-shrink: 0;
}
.trust-feature-title { font-size: 0.92rem; font-weight: 700; color: white; margin-bottom: 4px; }
.trust-feature-desc  { font-size: 0.8rem; color: rgba(255,255,255,0.42); margin: 0; line-height: 1.6; }

/* ======= FAQ ======= */
.faq-section {
    padding: 96px 0;
    background-color: #FFFFFF;
    background-image: radial-gradient(rgba(79,70,229,0.04) 1px, transparent 1px);
    background-size: 22px 22px;
}
.faq-item {
    border: 1px solid #E4E4E7; border-radius: 12px;
    margin-bottom: 10px; overflow: hidden; transition: border-color 0.2s;
}
.faq-item:hover { border-color: rgba(79,70,229,0.25); }
.faq-question {
    width: 100%; background: none; border: none; padding: 18px 20px;
    display: flex; justify-content: space-between; align-items: center;
    cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.93rem; font-weight: 700; color: #09090B;
    text-align: left; transition: color 0.18s;
}
.faq-question:hover { color: #4F46E5; }
.faq-icon {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
    background: rgba(79,70,229,0.08); color: #4F46E5;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; transition: all 0.25s ease;
}
.faq-question[aria-expanded="true"] .faq-icon {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; transform: rotate(45deg);
}
.faq-answer { padding: 0 20px; font-size: 0.875rem; color: #71717A; line-height: 1.75; }
.faq-answer.show { padding-bottom: 18px; }

/* ======= BOTTOM CTA ======= */
.cta-section {
    padding: 90px 0; background: #07070F;
    position: relative; overflow: hidden; text-align: center;
}
.cta-section::before {
    content: ''; position: absolute; inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 28px 28px; pointer-events: none;
}
.cta-section::after {
    content: ''; position: absolute;
    width: 700px; height: 360px; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(79,70,229,0.22) 0%, rgba(124,58,237,0.12) 50%, transparent 70%);
    top: 50%; left: 50%; transform: translate(-50%,-50%); pointer-events: none;
}
.cta-title {
    font-size: clamp(1.8rem, 3.5vw, 2.9rem); font-weight: 800; color: white;
    margin-bottom: 14px; position: relative; z-index: 1; letter-spacing: -0.3px;
}
.cta-title .cta-highlight {
    background: linear-gradient(90deg, #818CF8, #C084FC, #F9A8D4);
    background-size: 200% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text; animation: shimmer 5s linear infinite;
}
.cta-subtitle {
    color: rgba(255,255,255,0.44); font-size: 1rem;
    max-width: 440px; margin: 0 auto 32px; position: relative; z-index: 1;
}
.cta-btn {
    display: inline-flex; align-items: center; gap: 9px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 50px;
    padding: 15px 40px; font-size: 1rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer;
    text-decoration: none;
    box-shadow: 0 4px 20px rgba(79,70,229,0.4);
    transition: all 0.3s ease; position: relative; z-index: 1;
}
.cta-btn:hover { transform: translateY(-2px); color: white; box-shadow: 0 10px 34px rgba(79,70,229,0.58); }

/* ======= RESULT TABS ======= */
.result-block {
    margin-bottom: 18px;
    border: 1px solid #BBF7D0;
    border-radius: 12px;
    overflow: hidden;
}
.result-tabs {
    display: flex;
    border-bottom: 1px solid #E4E4E7;
    background: #FAFAFA;
}
.result-tab {
    flex: 1; padding: 11px 14px;
    border: none; background: none; cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.82rem; font-weight: 700; color: #71717A;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    border-bottom: 2.5px solid transparent;
    transition: all 0.18s ease;
    position: relative;
}
.result-tab:hover { color: #4F46E5; background: rgba(79,70,229,0.04); }
.result-tab.active {
    color: #4F46E5;
    border-bottom-color: #4F46E5;
    background: white;
}
.result-tab-badge {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; font-size: 0.6rem; font-weight: 800;
    padding: 1px 6px; border-radius: 50px;
    letter-spacing: 0.3px;
    animation: pulse-glow 2s infinite;
}
.result-panel { display: block; }
.result-panel[hidden] { display: none; }

/* QR inline panel */
.qr-result-area {
    padding: 20px 18px;
    display: flex; align-items: center; gap: 18px;
    background: #F0FDF4;
    flex-wrap: wrap;
}
.qr-inline-preview {
    flex-shrink: 0;
    background: white; padding: 10px;
    border: 1px solid #BBF7D0; border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
}
#inline-qr-canvas canvas { display: block; border-radius: 6px; }
.qr-inline-actions {
    flex: 1; min-width: 160px;
    display: flex; flex-direction: column; gap: 8px;
}
.qr-inline-url {
    font-size: 0.78rem; color: #166534; font-weight: 700;
    word-break: break-all; margin: 0 0 4px;
}
.btn-qr-dl {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 9px;
    padding: 10px 16px; font-size: 0.82rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer; display: flex; align-items: center; gap: 6px;
    transition: all 0.2s ease; justify-content: center;
}
.btn-qr-dl:hover { opacity: 0.88; transform: translateY(-1px); }
.btn-qr-full {
    background: transparent; border: 1.5px solid rgba(79,70,229,0.3);
    border-radius: 9px; padding: 8px 14px;
    font-size: 0.78rem; font-weight: 700; color: #4F46E5;
    text-decoration: none;
    display: flex; align-items: center; gap: 6px; justify-content: center;
    transition: all 0.2s ease;
}
.btn-qr-full:hover { border-color: #4F46E5; background: rgba(79,70,229,0.06); color: #4F46E5; }

/* ======= QR PROMO BANNER ======= */
.qr-promo-banner {
    background: white;
    border: 1.5px solid rgba(79,70,229,0.15);
    border-radius: 20px;
    padding: 24px 28px;
    display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
    box-shadow: 0 4px 20px rgba(79,70,229,0.08);
    transition: all 0.3s ease;
    margin-top: 20px;
}
.qr-promo-banner:hover { box-shadow: 0 8px 32px rgba(79,70,229,0.15); transform: translateY(-2px); }
.qr-promo-icon-wrap {
    width: 58px; height: 58px; flex-shrink: 0;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 1.5rem;
    box-shadow: 0 6px 20px rgba(79,70,229,0.35);
    animation: pulse-glow 2.5s infinite;
}
.qr-promo-text { flex: 1; min-width: 200px; }
.qr-promo-text .badge-new {
    display: inline-flex; align-items: center; gap: 4px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; font-size: 0.65rem; font-weight: 800;
    padding: 2px 9px; border-radius: 50px;
    letter-spacing: 0.4px; margin-bottom: 6px;
    text-transform: uppercase;
}
.qr-promo-text h3 {
    font-size: 1.02rem; font-weight: 800; color: #09090B; margin: 0 0 4px;
}
.qr-promo-text p {
    font-size: 0.83rem; color: #71717A; margin: 0; line-height: 1.5;
}
.btn-qr-promo {
    display: inline-flex; align-items: center; gap: 7px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    color: white; border: none; border-radius: 50px;
    padding: 11px 22px; font-size: 0.875rem; font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    text-decoration: none; cursor: pointer; white-space: nowrap;
    box-shadow: 0 4px 14px rgba(79,70,229,0.32);
    transition: all 0.25s ease;
}
.btn-qr-promo:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(79,70,229,0.5); color: white; }

/* ======= TOAST ======= */
.copy-toast {
    position: fixed; bottom: 28px; left: 50%;
    transform: translateX(-50%) translateY(72px);
    background: #09090B; color: white; border-radius: 50px;
    padding: 11px 24px; font-size: 0.875rem; font-weight: 600;
    box-shadow: 0 8px 32px rgba(0,0,0,0.35);
    z-index: 9999; display: flex; align-items: center; gap: 8px;
    transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
    white-space: nowrap; border: 1px solid rgba(255,255,255,0.1);
}
.copy-toast.show { transform: translateX(-50%) translateY(0); }
.copy-toast i { color: #22C55E; }
</style>
@endsection

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero-section" aria-label="Hero">
    <div class="hero-orb hero-orb-1" aria-hidden="true"></div>
    <div class="hero-orb hero-orb-2" aria-hidden="true"></div>
    <div class="hero-orb hero-orb-3" aria-hidden="true"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <span class="hero-eyebrow">
                    <i class="fas fa-bolt" aria-hidden="true"></i>
                    Free · Fast · Secure
                </span>
                <h1 class="hero-title">
                    Shorten Any URL Into a<br>
                    <span class="highlight">Tiny Link</span> in Seconds
                </h1>
                <p class="hero-subtitle">
                    India's fastest free URL shortener. Paste your long URL, add a custom alias, and share a clean link anywhere — no account needed.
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
                <div class="hero-url-demo">
                    <div class="demo-label">Long URL</div>
                    <div class="demo-long-url">https://example.com/blog/how-to-shorten-urls-for-free-in-2025</div>
                    <span class="demo-arrow"><i class="fas fa-arrow-down" aria-hidden="true"></i></span>
                    <div class="demo-label">Short URL</div>
                    <div class="demo-short-url">tinyurls.in/free-url</div>
                    <button class="demo-copy-btn" disabled aria-hidden="true">
                        <i class="fas fa-copy"></i> Copy Link
                    </button>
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
                <div class="card-ring">
                <div class="shortener-card">
                    <div class="shortener-card-header">
                        <div class="header-icon" aria-hidden="true">
                            <i class="fas fa-magic"></i>
                        </div>
                        <div>
                            <h2>Shorten Your URL</h2>
                            <p>Paste a long link and get a clean, shareable short URL instantly</p>
                        </div>
                    </div>
                    <div class="shortener-card-body">

                        @if ($errors->any())
                            <div class="alert-danger-custom" role="alert">
                                <div class="alert-title"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>Please fix the following:</div>
                                <div class="alert-body">
                                    <ul class="mb-0 mt-1" style="padding-left:20px;">
                                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @if (session('shortened'))
                        @guest
                        <div class="guest-save-nudge" role="alert">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <div class="nudge-icon"><i class="fas fa-bookmark"></i></div>
                                <div class="flex-grow-1">
                                    <div class="nudge-title">Save & manage this link</div>
                                    <div class="nudge-sub">Sign in free to see your full link history and delete links anytime.</div>
                                </div>
                                <div class="d-flex gap-2 flex-shrink-0">
                                    <a href="{{ route('login') }}" class="nudge-btn-ghost">Sign In</a>
                                    <a href="{{ route('register') }}" class="nudge-btn-primary">Sign Up Free</a>
                                </div>
                            </div>
                        </div>
                        @endguest
                        @auth
                        <div class="auth-save-confirm" role="status">
                            <i class="fas fa-check-circle me-2"></i>
                            Link saved to your <a href="{{ route('dashboard') }}" style="color:#059669; font-weight:700; text-decoration:underline;">dashboard</a> — view &amp; manage it anytime.
                        </div>
                        @endauth
                        <div class="result-block" role="region" aria-label="Shortened URL result">
                            {{-- Tab bar --}}
                            <div class="result-tabs" role="tablist" aria-label="Result type">
                                <button class="result-tab active" id="tab-link" role="tab" aria-selected="true" aria-controls="panel-link" data-tab="link">
                                    <i class="fas fa-link" aria-hidden="true"></i> Short Link
                                </button>
                                <button class="result-tab" id="tab-qr" role="tab" aria-selected="false" aria-controls="panel-qr" data-tab="qr">
                                    <i class="fas fa-qrcode" aria-hidden="true"></i> QR Code
                                    <span class="result-tab-badge">NEW</span>
                                </button>
                            </div>

                            {{-- Panel: Short Link --}}
                            <div id="panel-link" class="result-panel" role="tabpanel" aria-labelledby="tab-link">
                                <div class="alert-success-custom" style="margin-bottom:0; border-radius:0 0 10px 10px;">
                                    <div class="alert-title"><i class="fas fa-check-circle me-2" aria-hidden="true"></i>Your short link is ready!</div>
                                    <div class="alert-body">
                                        <div class="url-result">
                                            <a href="{{ session('shortened') }}" target="_blank" rel="noopener noreferrer" id="shortened-url">{{ session('shortened') }}</a>
                                            <button class="btn-copy" id="copy-btn" aria-label="Copy short URL">
                                                <i class="fas fa-copy" aria-hidden="true"></i> Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Panel: QR Code --}}
                            <div id="panel-qr" class="result-panel" role="tabpanel" aria-labelledby="tab-qr" hidden>
                                <div class="qr-result-area">
                                    <div class="qr-inline-preview">
                                        <div id="inline-qr-canvas"></div>
                                    </div>
                                    <div class="qr-inline-actions">
                                        <p class="qr-inline-url">{{ session('shortened') }}</p>
                                        <button class="btn-qr-dl" id="inline-download-btn" aria-label="Download QR code as PNG">
                                            <i class="fas fa-download" aria-hidden="true"></i> Download PNG
                                        </button>
                                        <a href="{{ route('tools.qr-code') }}?url={{ urlencode(session('shortened')) }}"
                                           class="btn-qr-full" target="_blank" rel="noopener">
                                            <i class="fas fa-expand-alt" aria-hidden="true"></i> Open Full QR Tool
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if (session('error'))
                            <div class="alert-danger-custom" role="alert">
                                <div class="alert-title"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>Error</div>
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
                                <span class="input-icon" aria-hidden="true"><i class="fas fa-link"></i></span>
                                <input type="url" class="input-field" id="url" name="url"
                                    placeholder="https://example.com/your-very-long-url-here"
                                    value="{{ old('url') }}" required autocomplete="off"
                                    aria-label="Enter URL to shorten">
                            </div>

                            <div id="customLinkDiv" style="display:none; margin-bottom:4px;">
                                <div class="input-group-custom">
                                    <span class="input-icon" aria-hidden="true"><i class="fas fa-pen"></i></span>
                                    <input type="text" class="input-field" id="customLink" name="customLink"
                                        placeholder="my-custom-alias  (letters, numbers, hyphens)"
                                        pattern="[a-zA-Z0-9\-]+" aria-label="Custom URL alias (optional)">
                                </div>
                                <p class="input-hint">
                                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                                    Your link will be: <strong>tinyurls.in/<em>your-alias</em></strong>
                                </p>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-custom" id="customButton" aria-expanded="false" aria-controls="customLinkDiv">
                                    <i class="fas fa-sliders-h" aria-hidden="true"></i> Custom Alias
                                </button>
                                <button type="submit" class="btn-shorten">
                                    <i class="fas fa-compress-alt" aria-hidden="true"></i> Shorten URL
                                </button>
                            </div>
                        </form>

                        <div class="form-trust" aria-label="Trust indicators">
                            <span class="form-trust-item"><i class="fas fa-shield-alt" aria-hidden="true"></i> Safe Browsing Check</span>
                            <span class="form-trust-item"><i class="fas fa-lock" aria-hidden="true"></i> HTTPS Secure</span>
                            <span class="form-trust-item"><i class="fas fa-gift" aria-hidden="true"></i> 100% Free</span>
                        </div>
                    </div>
                </div>
                </div>{{-- /.card-ring --}}
            </div>
        </div>
    </div>
</section>

<div class="copy-toast" id="copyToast" role="status" aria-live="polite" aria-atomic="true">
    <i class="fas fa-check-circle" aria-hidden="true"></i> Copied to clipboard!
</div>

{{-- ===== QR PROMO BANNER ===== --}}
<div class="container" style="position:relative; z-index:5; margin-top:32px; margin-bottom:8px;">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <a href="{{ route('tools.qr-code') }}" class="qr-promo-banner" aria-label="Try the free QR code generator">
                <div class="qr-promo-icon-wrap" aria-hidden="true">
                    <i class="fas fa-qrcode"></i>
                </div>
                <div class="qr-promo-text">
                    <span class="badge-new"><i class="fas fa-bolt"></i> New Feature</span>
                    <h3>Free QR Code Generator — Also Available!</h3>
                    <p>Turn any short link or URL into a scannable QR code. Download as PNG instantly — no sign-up, no cost.</p>
                </div>
                <span class="btn-qr-promo">
                    <i class="fas fa-qrcode" aria-hidden="true"></i> Try QR Generator
                </span>
            </a>
        </div>
    </div>
</div>

{{-- ===== HOW IT WORKS ===== --}}
<section class="how-section" aria-labelledby="how-title">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fas fa-route" aria-hidden="true"></i> How It Works</div>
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
                    <h3 class="step-title">Customize the Alias <small class="text-muted fw-normal" style="font-size:0.73rem;">(Optional)</small></h3>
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
            <div class="section-label"><i class="fas fa-star" aria-hidden="true"></i> Features</div>
            <h2 class="section-title" id="features-title">Why Choose TinyUrls.in?</h2>
            <p class="section-subtitle">Everything you need in a URL shortener — and nothing you don't.</p>
            <div class="section-divider mx-auto mt-3"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fc-indigo">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-indigo"><i class="fas fa-pen-nib" aria-hidden="true"></i></div>
                    <h3 class="feature-title">Custom Aliases</h3>
                    <p class="feature-desc">Create branded short links that reflect your identity. Choose <em>tinyurls.in/your-brand</em> for better recall and click-through rates.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fc-emerald">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-emerald"><i class="fas fa-shield-alt" aria-hidden="true"></i></div>
                    <h3 class="feature-title">Safe Browsing Protection</h3>
                    <p class="feature-desc">Every URL is scanned against Google's Safe Browsing database before shortening. Phishing and malware links are automatically blocked.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fc-sky">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-sky"><i class="fas fa-bolt" aria-hidden="true"></i></div>
                    <h3 class="feature-title">Lightning Fast Redirects</h3>
                    <p class="feature-desc">Our infrastructure ensures your short links redirect in milliseconds. No lag, no wait — instant, reliable delivery every time.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fc-rose">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-rose"><i class="fas fa-gift" aria-hidden="true"></i></div>
                    <h3 class="feature-title">100% Free, Always</h3>
                    <p class="feature-desc">No sign-up, no premium tiers, no expiry. Every feature on TinyUrls.in is free forever — for individuals, businesses, and developers alike.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fc-amber">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-amber"><i class="fas fa-mobile-alt" aria-hidden="true"></i></div>
                    <h3 class="feature-title">Mobile Optimized</h3>
                    <p class="feature-desc">TinyUrls.in works flawlessly on every device — smartphone, tablet, or desktop. A smooth, fast experience wherever you are.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fc-violet">
                <div class="feature-card">
                    <div class="feature-icon-wrap fi-violet"><i class="fas fa-chart-bar" aria-hidden="true"></i></div>
                    <h3 class="feature-title">Link Analytics</h3>
                    <p class="feature-desc">Track how your short links perform. Monitor unique visitor counts and click trends to measure your sharing impact.</p>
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
                    <div class="trust-feature-icon"><i class="fas fa-lock" aria-hidden="true"></i></div>
                    <div>
                        <p class="trust-feature-title">HTTPS Everywhere</p>
                        <p class="trust-feature-desc">All links and redirects run over SSL/TLS encryption for maximum security.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="trust-feature">
                    <div class="trust-feature-icon"><i class="fas fa-server" aria-hidden="true"></i></div>
                    <div>
                        <p class="trust-feature-title">99.9% Uptime</p>
                        <p class="trust-feature-desc">Our infrastructure is monitored 24/7 to keep your links always accessible.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="trust-feature">
                    <div class="trust-feature-icon"><i class="fab fa-google" aria-hidden="true"></i></div>
                    <div>
                        <p class="trust-feature-title">Google Safe Browsing</p>
                        <p class="trust-feature-desc">Every URL is checked against Google's Safe Browsing API before creation.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="trust-feature">
                    <div class="trust-feature-icon"><i class="fas fa-user-shield" aria-hidden="true"></i></div>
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
                    <div class="section-label"><i class="fas fa-question-circle" aria-hidden="true"></i> FAQ</div>
                    <h2 class="section-title" id="faq-title">Frequently Asked Questions</h2>
                    <p class="section-subtitle">Everything you need to know about TinyUrls.in.</p>
                    <div class="section-divider mx-auto mt-3"></div>
                </div>

                @php
                $faqs = [
                    ['q' => 'Is TinyUrls.in completely free?', 'a' => 'Yes, TinyUrls.in is 100% free forever. There is no sign-up required, no premium plans, and no hidden charges. You can shorten unlimited URLs at absolutely no cost — unlike Bitly which limits free accounts to 10 links/month.'],
                    ['q' => 'How do I create a custom short link?', 'a' => 'Click the "Custom Alias" button before shortening. Enter your preferred alias (e.g., my-brand), and your link will be tinyurls.in/my-brand. Custom aliases must be unique and contain only letters, numbers, or hyphens.'],
                    ['q' => 'Are shortened URLs permanent?', 'a' => 'Yes, all shortened URLs on TinyUrls.in are permanent by default and will remain active indefinitely. Links are only removed if they violate our policies or are flagged for abuse.'],
                    ['q' => 'How does safe browsing protection work?', 'a' => 'Every URL is validated and checked against Google\'s Safe Browsing API before shortening. If a URL is identified as phishing, malware, or otherwise malicious, it is automatically blocked and logged.'],
                    ['q' => 'Can I use TinyUrls.in for business or marketing?', 'a' => 'Absolutely. TinyUrls.in is ideal for social media campaigns, email marketing, print media, and any situation where clean, branded links improve click-through rates and user trust.'],
                    ['q' => 'Is TinyUrls.in the best Bitly alternative?', 'a' => 'Yes! TinyUrls.in is one of the best free Bitly alternatives available. Bitly free plan limits you to just 10 short links per month. TinyUrls.in gives you unlimited free URL shortening, custom aliases, and permanent links — no account needed.'],
                    ['q' => 'Does TinyUrls.in work for WhatsApp and Instagram links?', 'a' => 'Absolutely. TinyUrls.in is perfect for shortening links for WhatsApp, Instagram bio, Twitter, Facebook, Telegram, YouTube, and all social media. Clean short links get more clicks and look more professional.'],
                    ['q' => 'Is there a URL shortener without registration?', 'a' => 'Yes — TinyUrls.in is a 100% free URL shortener with no registration required. Just paste your URL and click Shorten. No email, no password, no account — instant short links.'],
                    ['q' => 'Can I shorten Amazon, YouTube, or Google Maps links?', 'a' => 'Yes! TinyUrls.in can shorten any valid URL — Amazon product links, YouTube videos, Google Maps locations, Google Drive files, Zoom meetings, Instagram posts, and more.'],
                    ['q' => 'What is the best free alternative to goo.gl (Google URL Shortener)?', 'a' => 'Google shut down goo.gl in 2019. TinyUrls.in is the best free goo.gl alternative — offering permanent short links, custom aliases, and Google Safe Browsing protection at no cost.'],
                ];
                @endphp

                <div id="faqAccordion">
                    @foreach($faqs as $i => $faq)
                    <div class="faq-item">
                        <button class="faq-question" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faqAnswer{{ $i }}"
                            aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                            aria-controls="faqAnswer{{ $i }}">
                            {{ $faq['q'] }}
                            <span class="faq-icon" aria-hidden="true"><i class="fas fa-plus"></i></span>
                        </button>
                        <div id="faqAnswer{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}">
                            <div class="faq-answer show">{{ $faq['a'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== COMPARISON TABLE ===== --}}
<section style="padding:80px 0; background:#fff;" aria-labelledby="compare-title">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fas fa-balance-scale" aria-hidden="true"></i> Comparison</div>
            <h2 class="section-title" id="compare-title">TinyUrls.in vs Bitly vs TinyURL — Which is Best?</h2>
            <p class="section-subtitle mx-auto">See why TinyUrls.in is the #1 free Bitly alternative and TinyURL alternative for users in India and worldwide.</p>
            <div class="section-divider mx-auto mt-3"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" style="border-color:#E4E4E7; border-radius:16px; overflow:hidden; font-size:0.9rem;" aria-label="URL shortener comparison table">
                <thead>
                    <tr style="background:linear-gradient(135deg,#4F46E5,#7C3AED); color:white;">
                        <th scope="col" style="padding:16px 20px; border-color:rgba(255,255,255,0.15);">Feature</th>
                        <th scope="col" style="padding:16px 20px; border-color:rgba(255,255,255,0.15); text-align:center;">
                            <strong>TinyUrls.in</strong><br><span style="font-size:0.75rem;opacity:0.8;">Best Free Bitly Alternative</span>
                        </th>
                        <th scope="col" style="padding:16px 20px; border-color:rgba(255,255,255,0.15); text-align:center;">
                            Bitly<br><span style="font-size:0.75rem;opacity:0.8;">Free Plan</span>
                        </th>
                        <th scope="col" style="padding:16px 20px; border-color:rgba(255,255,255,0.15); text-align:center;">
                            TinyURL<br><span style="font-size:0.75rem;opacity:0.8;">Free Plan</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $rows = [
                        ['Feature', 'Price', 'Free Forever', '$0 / Limited', 'Free (ads)'],
                        ['Feature', 'Sign-up Required', 'No ✓', 'Yes ✗', 'No ✓'],
                        ['Feature', 'Monthly Link Limit', 'Unlimited ✓', '10 links ✗', 'Unlimited ✓'],
                        ['Feature', 'Custom Aliases', 'Free ✓', 'Paid Only ✗', 'Paid Only ✗'],
                        ['Feature', 'Links Expire?', 'Never ✓', 'After 30 days ✗', 'Never ✓'],
                        ['Feature', 'Safe Browsing Check', 'Yes ✓', 'No ✗', 'No ✗'],
                        ['Feature', 'India Optimized', 'Yes ✓', 'No ✗', 'No ✗'],
                        ['Feature', 'Analytics', 'Basic ✓', 'Limited ✓', 'Paid Only ✗'],
                        ['Feature', 'HTTPS Secure', 'Yes ✓', 'Yes ✓', 'Yes ✓'],
                    ];
                    @endphp
                    @foreach($rows as $i => $row)
                    <tr style="background:{{ $i % 2 === 0 ? '#FAFAF8' : '#fff' }};">
                        <td style="padding:13px 20px; font-weight:600; color:#09090B; border-color:#E4E4E7;">{{ $row[1] }}</td>
                        <td style="padding:13px 20px; text-align:center; border-color:#E4E4E7; color:{{ str_contains($row[2],'✓') ? '#059669' : '#E11D48' }}; font-weight:600;">{{ $row[2] }}</td>
                        <td style="padding:13px 20px; text-align:center; border-color:#E4E4E7; color:{{ str_contains($row[3],'✓') ? '#059669' : '#E11D48' }}; font-weight:600;">{{ $row[3] }}</td>
                        <td style="padding:13px 20px; text-align:center; border-color:#E4E4E7; color:{{ str_contains($row[4],'✓') ? '#059669' : '#E11D48' }}; font-weight:600;">{{ $row[4] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-center mt-4" style="color:#8888aa; font-size:0.85rem;">
            TinyUrls.in is 100% free, has no link limits, and requires zero sign-up — making it the <strong>best free alternative to Bitly</strong> and TinyURL for Indian users.
        </p>
    </div>
</section>

{{-- ===== SEO CONTENT SECTION ===== --}}
<section style="padding:80px 0; background:#F9F7F2;" aria-labelledby="seo-content-title">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="text-center mb-5">
                    <div class="section-label"><i class="fas fa-book-open" aria-hidden="true"></i> URL Shortener Guide</div>
                    <h2 class="section-title" id="seo-content-title">The Complete Guide to Free URL Shortening in India</h2>
                    <div class="section-divider mx-auto mt-3"></div>
                </div>

                <div style="color:#52525B; line-height:1.85; font-size:0.95rem;">

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">What is a URL Shortener?</h3>
                    <p>A <strong>URL shortener</strong> is an online tool that converts a long, complex web address into a short, easy-to-share link. For example, a 120-character Amazon product URL like <em>https://www.amazon.in/dp/B09XY...</em> becomes a clean link like <strong>tinyurls.in/amazon-deal</strong>. URL shorteners are widely used for social media posts, WhatsApp messages, email campaigns, SMS marketing, and print materials where long URLs are impractical.</p>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">Why TinyUrls.in is the Best Free URL Shortener in India</h3>
                    <p><strong>TinyUrls.in</strong> is built specifically for Indian users and global audiences who need a reliable, permanently free URL shortener. Unlike Bitly (which limits free users to 10 links per month and requires sign-up), TinyUrls.in offers <strong>unlimited free URL shortening with no account required</strong>. Whether you're a student, blogger, marketer, or business owner, TinyUrls.in has you covered.</p>
                    <ul style="margin:14px 0 14px 22px; color:#52525B;">
                        <li style="margin-bottom:8px;"><strong>Unlimited free links</strong> — no monthly caps like Bitly</li>
                        <li style="margin-bottom:8px;"><strong>Custom aliases</strong> — set <em>tinyurls.in/your-brand</em> instead of random codes</li>
                        <li style="margin-bottom:8px;"><strong>No sign-up required</strong> — instant shortening, zero friction</li>
                        <li style="margin-bottom:8px;"><strong>Google Safe Browsing</strong> — every URL is scanned for malware and phishing</li>
                        <li style="margin-bottom:8px;"><strong>Permanent links</strong> — your short URLs never expire</li>
                        <li style="margin-bottom:8px;"><strong>HTTPS secure</strong> — all redirects use SSL/TLS encryption</li>
                    </ul>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">TinyUrls.in vs Bitly — Best Free Bitly Alternative</h3>
                    <p>Bitly is one of the most well-known URL shorteners, but its free plan is very restrictive. Free Bitly accounts are limited to <strong>just 10 short links per month</strong>, and custom branded links require a paid subscription starting at $8/month. For users who need unlimited free URL shortening, <strong>TinyUrls.in is the best Bitly alternative</strong> — offering everything Bitly's paid plan offers, completely free, with no sign-up.</p>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">URL Shortener for WhatsApp, Instagram, and Social Media</h3>
                    <p>Short links are essential for social media and messaging apps. On <strong>WhatsApp</strong>, long URLs break across multiple lines and look unprofessional. On <strong>Instagram</strong>, you can only have one link in your bio — make it a custom short link. On <strong>Twitter/X</strong>, every character counts. TinyUrls.in creates clean, short links that are perfect for WhatsApp groups, Instagram bios, Twitter posts, YouTube descriptions, Facebook posts, and Telegram channels.</p>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">Free URL Shortener for Business and Marketing in India</h3>
                    <p>Businesses across India use TinyUrls.in for digital marketing, email campaigns, and print advertising. Custom short links like <em>tinyurls.in/diwali-sale</em> or <em>tinyurls.in/your-brand</em> are memorable, look professional, and can be printed on flyers, business cards, and banners. Compared to Bitly, Rebrandly, Short.io, and Cutt.ly — TinyUrls.in is the only option that offers <strong>branded custom aliases completely free</strong>.</p>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">How to Use TinyUrls.in — Step by Step</h3>
                    <ol style="margin:14px 0 14px 22px; color:#52525B;">
                        <li style="margin-bottom:8px;"><strong>Copy your long URL</strong> — from any browser, app, or document</li>
                        <li style="margin-bottom:8px;"><strong>Paste it into the box</strong> on TinyUrls.in homepage</li>
                        <li style="margin-bottom:8px;"><strong>Optional: Add a custom alias</strong> — click "Custom Alias" and type your preferred short name</li>
                        <li style="margin-bottom:8px;"><strong>Click "Shorten URL"</strong> — your free short link is created in under 1 second</li>
                        <li style="margin-bottom:8px;"><strong>Copy and share</strong> — via WhatsApp, email, social media, or anywhere</li>
                    </ol>

                    <h3 style="font-size:1.15rem; font-weight:700; color:#09090B; margin:32px 0 12px;">Popular URL Shortener Use Cases</h3>
                    <div class="row g-3" style="margin:0;">
                        @php
                        $usecases = [
                            ['icon'=>'fa-whatsapp fab', 'title'=>'WhatsApp Marketing', 'desc'=>'Send clean, clickable links in WhatsApp broadcasts and groups. Short links get more clicks and look trustworthy.'],
                            ['icon'=>'fa-instagram fab', 'title'=>'Instagram Bio Link', 'desc'=>'Put one clean custom link in your Instagram bio. Change the destination anytime while keeping the same short URL.'],
                            ['icon'=>'fa-envelope fas', 'title'=>'Email Campaigns', 'desc'=>'Prevent long URL line-breaks in emails. Short links improve deliverability and look more professional.'],
                            ['icon'=>'fa-print fas', 'title'=>'Print & Offline Media', 'desc'=>'Add short, typeable URLs to business cards, flyers, banners, and newspaper ads for easy print-to-digital conversion.'],
                            ['icon'=>'fa-youtube fab', 'title'=>'YouTube & Video', 'desc'=>'Shorten affiliate links, product URLs, or landing pages to share in YouTube descriptions and end screens.'],
                            ['icon'=>'fa-sms fas', 'title'=>'SMS Marketing', 'desc'=>'SMS has strict character limits. Short URLs fit perfectly in bulk SMS campaigns and OTP messages.'],
                        ];
                        @endphp
                        @foreach($usecases as $uc)
                        <div class="col-md-6">
                            <div style="display:flex; gap:14px; padding:16px; background:white; border:1px solid #E4E4E7; border-radius:12px; align-items:flex-start;">
                                <div style="width:38px; height:38px; background:rgba(79,70,229,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color:#4F46E5; font-size:1rem; flex-shrink:0;" aria-hidden="true">
                                    <i class="{{ $uc['icon'] }}"></i>
                                </div>
                                <div>
                                    <p style="font-weight:700; color:#09090B; font-size:0.9rem; margin:0 0 4px;">{{ $uc['title'] }}</p>
                                    <p style="font-size:0.83rem; color:#8888aa; margin:0; line-height:1.6;">{{ $uc['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== BOTTOM CTA ===== --}}
@guest
<section class="login-inspire" aria-labelledby="inspire-title">
    <div class="inspire-orb inspire-orb-1"></div>
    <div class="inspire-orb inspire-orb-2"></div>
    <div class="container" style="position:relative; z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-12 col-lg-5">
                <div class="section-label mb-3">
                    <i class="fas fa-user-circle"></i> Free Account
                </div>
                <h2 class="inspire-title" id="inspire-title">
                    Track every link you<br>ever shorten
                </h2>
                <p class="inspire-sub mt-3 mb-4">
                    Sign up for free in 30 seconds — no credit card, no spam, no limits.
                    Every URL you shorten gets saved to your personal dashboard.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn-brand" style="font-size:0.95rem; padding:12px 28px;">
                        <i class="fas fa-user-plus me-2"></i> Create Free Account
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline-brand" style="font-size:0.95rem; padding:10px 24px; color:#fff !important; border-color:rgba(255,255,255,0.3);">
                        Sign In
                    </a>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="inspire-perk">
                            <div class="inspire-perk-icon"><i class="fas fa-history"></i></div>
                            <div>
                                <div class="inspire-perk-title">Full Link History</div>
                                <div class="inspire-perk-desc">See every URL you've ever shortened, in one place</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="inspire-perk">
                            <div class="inspire-perk-icon"><i class="fas fa-trash-alt"></i></div>
                            <div>
                                <div class="inspire-perk-title">Delete Anytime</div>
                                <div class="inspire-perk-desc">Remove links you no longer need from your dashboard</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="inspire-perk">
                            <div class="inspire-perk-icon"><i class="fas fa-copy"></i></div>
                            <div>
                                <div class="inspire-perk-title">One-click Copy</div>
                                <div class="inspire-perk-desc">Copy any saved link instantly without re-shortening</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="inspire-perk">
                            <div class="inspire-perk-icon"><i class="fas fa-infinity"></i></div>
                            <div>
                                <div class="inspire-perk-title">Free Forever</div>
                                <div class="inspire-perk-desc">No limits, no plans, no credit card required ever</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest

<section class="cta-section" aria-labelledby="cta-title">
    <div class="container" style="position:relative; z-index:1;">
        @auth
        <h2 class="cta-title" id="cta-title">
            Ready to Shorten Your <span class="cta-highlight">Next Link?</span>
        </h2>
        <p class="cta-subtitle">All your links are saved to your dashboard — shorten as many as you like.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="#shorten-form" class="cta-btn">
                <i class="fas fa-magic" aria-hidden="true"></i>
                Shorten Another URL
            </a>
            <a href="{{ route('dashboard') }}" class="cta-btn" style="background:rgba(255,255,255,0.12); box-shadow:none; border:1.5px solid rgba(255,255,255,0.25);">
                <i class="fas fa-th-large" aria-hidden="true"></i>
                My Dashboard
            </a>
        </div>
        @else
        <h2 class="cta-title" id="cta-title">
            Ready to Shorten Your <span class="cta-highlight">First Link?</span>
        </h2>
        <p class="cta-subtitle">Join thousands of users who trust TinyUrls.in to manage their links — completely free.</p>
        <a href="#shorten-form" class="cta-btn">
            <i class="fas fa-magic" aria-hidden="true"></i>
            Start Shortening — It's Free
        </a>
        @endauth
    </div>
</section>

@endsection

@section('scripts')
@if (session('shortened'))
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endif
<script>
$(document).ready(function () {

    /* ── Result Tabs ── */
    var qrInitialized = false;

    $('.result-tab').on('click', function () {
        var tab = $(this).data('tab');
        $('.result-tab').removeClass('active').attr('aria-selected', 'false');
        $(this).addClass('active').attr('aria-selected', 'true');

        if (tab === 'link') {
            $('#panel-link').removeAttr('hidden');
            $('#panel-qr').attr('hidden', true);
        } else {
            $('#panel-link').attr('hidden', true);
            $('#panel-qr').removeAttr('hidden');
            if (!qrInitialized) {
                qrInitialized = true;
                initInlineQr();
            }
        }
    });

    function initInlineQr() {
        @if (session('shortened'))
        var url = '{{ session('shortened') }}';
        try {
            new QRCode(document.getElementById('inline-qr-canvas'), {
                text:         url,
                width:        180,
                height:       180,
                colorDark:    '#09090B',
                colorLight:   '#FFFFFF',
                correctLevel: QRCode.CorrectLevel.H
            });
        } catch(e) { /* QRCode.js unavailable */ }
        @endif
    }

    /* ── Inline QR Download ── */
    $('#inline-download-btn').on('click', function () {
        var canvas = document.querySelector('#inline-qr-canvas canvas');
        if (!canvas) return;
        var pad  = 16;
        var out  = document.createElement('canvas');
        out.width  = canvas.width  + pad * 2;
        out.height = canvas.height + pad * 2;
        var ctx    = out.getContext('2d');
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, out.width, out.height);
        ctx.drawImage(canvas, pad, pad);
        var link      = document.createElement('a');
        link.download = 'tinyurls-qr.png';
        link.href     = out.toDataURL('image/png');
        link.click();
    });

    /* Custom Alias Toggle */
    $('#customButton').on('click', function () {
        const $div = $('#customLinkDiv');
        const isVisible = $div.is(':visible');
        $div.slideToggle(250);
        $(this).toggleClass('active', !isVisible);
        $(this).attr('aria-expanded', !isVisible ? 'true' : 'false');
        $(this).html(!isVisible
            ? '<i class="fas fa-times" aria-hidden="true"></i> Hide Alias'
            : '<i class="fas fa-sliders-h" aria-hidden="true"></i> Custom Alias');
    });

    /* Copy URL */
    $('#copy-btn').on('click', function () {
        const url = $('#shortened-url').attr('href');
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(showCopied).catch(() => fallbackCopy(url));
        } else {
            fallbackCopy(url);
        }
    });

    function fallbackCopy(text) {
        const $ta = $('<textarea>').val(text).css({ position:'fixed', left:'-9999px', top:'-9999px' });
        $('body').append($ta);
        $ta[0].select(); $ta[0].setSelectionRange(0, 99999);
        try { document.execCommand('copy'); showCopied(); } catch (e) { alert('Copy manually: ' + text); }
        $ta.remove();
    }

    function showCopied() {
        $('#copy-btn').addClass('copied').html('<i class="fas fa-check" aria-hidden="true"></i> Copied!');
        setTimeout(() => $('#copy-btn').removeClass('copied').html('<i class="fas fa-copy" aria-hidden="true"></i> Copy'), 2500);
        const $t = $('#copyToast');
        $t.addClass('show');
        setTimeout(() => $t.removeClass('show'), 2800);
    }

    /* Smooth scroll */
    $('a[href="#shorten-form"]').on('click', function (e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: $('#shorten-form').offset().top - 80 }, 600);
        setTimeout(() => $('#url').trigger('focus'), 700);
    });

    /* Auto-scroll on success */
    @if (session('shortened'))
    setTimeout(() => $('html, body').animate({ scrollTop: $('#shorten-form').offset().top - 80 }, 800), 300);
    @endif

    /* FAQ icon */
    $('.faq-question').on('click', function () {
        const target = $(this).data('bs-target');
        setTimeout(() => {
            const open = $(target).hasClass('show');
            $(this).find('.faq-icon i').toggleClass('fa-plus', !open).toggleClass('fa-minus', open);
        }, 50);
    });
});
</script>
@endsection
