<footer id="site-footer">
    <!-- Stats Bar -->
    <div class="footer-stats-bar">
        <div class="container">
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <span class="stat-number">{{ number_format($totalUserVisited ?? 1000) }}+</span>
                        <span class="stat-label">Users Served</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label">Uptime</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Free Forever</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Available</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <div class="footer-main">
        <div class="container">
            <div class="row g-5">
                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <div class="footer-logo">
                            <div class="footer-logo-icon">
                                <i class="fas fa-link" aria-hidden="true"></i>
                            </div>
                            <span class="footer-brand-name">
                                <span style="color: #a78bfa;">Tiny</span><span style="color: #fff;">Urls</span><span style="color: #a78bfa;">.in</span>
                            </span>
                        </div>
                        <p class="footer-desc">
                            India's trusted free URL shortener. Create clean, custom short links in seconds — no account needed.
                        </p>
                        <div class="footer-trust">
                            <span class="trust-badge">
                                <i class="fas fa-shield-check" aria-hidden="true"></i> Safe &amp; Secure
                            </span>
                            <span class="trust-badge">
                                <i class="fas fa-bolt" aria-hidden="true"></i> Lightning Fast
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="footer-col">
                        <h6 class="footer-heading">Pages</h6>
                        <ul class="footer-links" role="list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Features -->
                <div class="col-lg-3 col-md-3 col-6">
                    <div class="footer-col">
                        <h6 class="footer-heading">Features</h6>
                        <ul class="footer-links" role="list">
                            <li><a href="{{ route('home') }}">Shorten URL</a></li>
                            <li><a href="{{ route('tools.qr-code') }}">QR Code Generator</a></li>
                            <li><a href="{{ route('home') }}">Custom Alias</a></li>
                            <li><a href="{{ route('home') }}">Safe URL Check</a></li>
                            <li><a href="{{ route('about') }}">Link Analytics</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-col">
                        <h6 class="footer-heading">Get in Touch</h6>
                        <div class="footer-contact">
                            <div class="footer-contact-item">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                                <a href="mailto:help@abdulajij.in">help@abdulajij.in</a>
                            </div>
                            <div class="footer-contact-item">
                                <i class="fas fa-clock" aria-hidden="true"></i>
                                <span>Mon–Fri, 9 AM–6 PM IST</span>
                            </div>
                            <div class="footer-contact-item">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                <span>Noida, Uttar Pradesh, India</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SEO Keywords Footer Row -->
    <div style="background:#090912; border-top:1px solid rgba(255,255,255,0.05); padding:24px 0;">
        <div class="container">
            <p style="color:rgba(255,255,255,0.22); font-size:0.78rem; text-align:center; margin:0; line-height:1.9;">
                <strong style="color:rgba(255,255,255,0.35);">TinyUrls.in</strong> — Free URL Shortener &nbsp;·&nbsp;
                <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.28); text-decoration:none;">Shorten URL</a> &nbsp;·&nbsp;
                Custom Short Link &nbsp;·&nbsp;
                Best <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.28); text-decoration:none;">Bitly Alternative</a> &nbsp;·&nbsp;
                TinyURL Alternative &nbsp;·&nbsp;
                URL Shortener India &nbsp;·&nbsp;
                Free Link Shortener &nbsp;·&nbsp;
                URL Shortener Without Sign Up &nbsp;·&nbsp;
                <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.28); text-decoration:none;">Short URL Generator</a> &nbsp;·&nbsp;
                URL Shortener for WhatsApp &nbsp;·&nbsp;
                URL Shortener for Instagram &nbsp;·&nbsp;
                Free goo.gl Alternative &nbsp;·&nbsp;
                Permanent Short Links &nbsp;·&nbsp;
                Branded Short Links &nbsp;·&nbsp;
                URL Compressor &nbsp;·&nbsp;
                Shorten Long URL Free &nbsp;·&nbsp;
                Made in India 🇮🇳
            </p>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-6 text-center text-md-start">
                    <p class="footer-copy">
                        &copy; <script>document.write(new Date().getFullYear());</script>
                        <strong>TinyUrls.in</strong> — Free URL Shortener India. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-bottom-links">
                        <a href="{{ route('privacy') }}">Privacy Policy</a>
                        <span class="sep" aria-hidden="true">·</span>
                        <a href="{{ route('contact') }}">Support</a>
                        <span class="sep" aria-hidden="true">·</span>
                        <a href="{{ route('about') }}">About</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* ============================
       FOOTER STYLES
    ============================ */
    #site-footer {
        background: #0f0f1a;
        color: rgba(255,255,255,0.75);
        margin-top: 0;
    }

    /* Stats Bar */
    .footer-stats-bar {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        padding: 28px 0;
    }
    .stat-block {
        text-align: center;
        padding: 8px;
    }
    .stat-number {
        display: block;
        font-size: 1.6rem;
        font-weight: 800;
        color: white;
        line-height: 1.2;
    }
    .stat-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: rgba(255,255,255,0.75);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 3px;
    }

    /* Main Footer */
    .footer-main {
        padding: 60px 0 40px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }

    /* Brand */
    .footer-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }
    .footer-logo-icon {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(108, 99, 255, 0.4);
    }
    .footer-brand-name {
        font-size: 1.4rem;
        font-weight: 800;
    }
    .footer-desc {
        color: rgba(255,255,255,0.55);
        font-size: 0.9rem;
        line-height: 1.7;
        margin-bottom: 20px;
        max-width: 320px;
    }
    .footer-trust {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .trust-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(108, 99, 255, 0.15);
        border: 1px solid rgba(108, 99, 255, 0.25);
        color: #a78bfa;
        border-radius: 50px;
        padding: 5px 12px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    /* Footer Columns */
    .footer-col { }
    .footer-heading {
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 18px;
    }
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .footer-links a {
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        transition: color 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .footer-links a::before {
        content: '→';
        font-size: 0.75rem;
        opacity: 0;
        transform: translateX(-4px);
        transition: all 0.2s ease;
    }
    .footer-links a:hover {
        color: #a78bfa;
    }
    .footer-links a:hover::before {
        opacity: 1;
        transform: translateX(0);
    }

    /* Contact items */
    .footer-contact {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.88rem;
        color: rgba(255,255,255,0.55);
    }
    .footer-contact-item i {
        color: #a78bfa;
        margin-top: 3px;
        width: 14px;
        flex-shrink: 0;
    }
    .footer-contact-item a {
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        transition: color 0.2s;
    }
    .footer-contact-item a:hover { color: #a78bfa; }

    /* Footer Bottom */
    .footer-bottom {
        padding: 20px 0;
    }
    .footer-copy {
        color: rgba(255,255,255,0.4);
        font-size: 0.85rem;
        margin: 0;
    }
    .footer-copy strong { color: rgba(255,255,255,0.65); }
    .footer-bottom-links {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }
    .footer-bottom-links a {
        color: rgba(255,255,255,0.4);
        text-decoration: none;
        font-size: 0.83rem;
        transition: color 0.2s;
    }
    .footer-bottom-links a:hover { color: #a78bfa; }
    .footer-bottom-links .sep { color: rgba(255,255,255,0.2); }

    @media (max-width: 767px) {
        .footer-bottom-links { justify-content: center; }
        .footer-copy { text-align: center; }
    }
</style>
