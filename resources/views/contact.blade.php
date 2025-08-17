@extends('layouts.master')

@section('title', 'Contact Us - Tiny Urls')

@section('styles')
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 50px;
            border-radius: 0 0 50px 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .contact-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .contact-card .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 25px;
            text-align: center;
        }

        .contact-card .card-header h4 {
            font-size: 1.8rem;
            font-weight: bold;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .contact-card .card-body {
            padding: 40px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .btn {
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            background: linear-gradient(135deg, #5a6fd8, #6a42a0);
        }

        .info-card {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .info-card h3 {
            color: #667eea;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .info-card h3 i {
            color: #764ba2;
            margin-right: 15px;
        }

        .contact-info-item {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea10, #764ba210);
            border: 2px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .contact-info-item:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, #667eea20, #764ba220);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .contact-info-item i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .contact-info-item h5 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .highlight-box {
            background: linear-gradient(135deg, #ff6b6b15, #4ecdc415);
            border: 2px solid rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 20px;
            border-left: 5px solid #667eea;
            margin: 20px 0;
        }

        .accordion-item {
            border: none;
            border-radius: 15px !important;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.9);
        }

        .accordion-button {
            border-radius: 15px !important;
            background: linear-gradient(135deg, #667eea10, #764ba210) !important;
            color: #333 !important;
            border: none !important;
            box-shadow: none !important;
            font-weight: 600;
            padding: 20px;
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, #667eea20, #764ba220) !important;
        }

        .accordion-body {
            background: white;
            color: #666;
            line-height: 1.8;
            border-top: 1px solid #eee;
            padding: 20px;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .stat-item {
            padding: 15px;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: scale(1.05);
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .floating-elements::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: 20%;
            right: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-elements::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: 20%;
            left: 15%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
            }
        }
    </style>
@endsection

@section('content')

    <!-- Hero Section -->
    <div class="hero-section position-relative">
        <div class="floating-elements"></div>
        <div class="container text-center" style="position: relative; z-index: 2;">
            <div class="mb-4">
                <i class="fas fa-comments"
                    style="font-size: 4rem; color: #4ecdc4; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"></i>
            </div>
            <h1 class="display-4 fw-bold mb-4" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">Get in Touch</h1>
            <p class="lead fs-5 mb-0" style="max-width: 800px; margin: 0 auto; line-height: 1.6; opacity: 0.9;">
                We're here to assist you in every possible way. Whether you're facing technical issues, have a suggestion
                for improving our service, or just want to say hello — don't hesitate to reach out.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="row g-4">
            <!-- Left Column - Information -->
            <div class="col-lg-8">

                <!-- Why Reach Out Section -->
                <div class="info-card">
                    <h3><i class="fas fa-question-circle"></i>Why Reach Out?</h3>
                    <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin-bottom: 20px;">
                        At <strong>Tiny Urls</strong>, we believe in simplicity, speed, and strong communication. Our
                        platform is crafted with attention to detail to make your experience smooth and efficient. But even
                        the best services can run into hiccups — and that's where we come in.
                    </p>
                    <div class="highlight-box">
                        <p class="mb-0" style="color: #333; font-style: italic;">
                            When you contact us, you're not just getting support; you're connecting with a team that
                            genuinely cares about your online journey. Our goal is to make URL shortening as seamless as
                            possible.
                        </p>
                    </div>
                </div>

                <!-- How to Reach Us Section -->
                <div class="info-card">
                    <h3><i class="fas fa-paper-plane"></i>How to Reach Us</h3>
                    <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin-bottom: 30px;">
                        The best way to get in touch is through email. We typically respond within 24-48 hours.
                    </p>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="contact-info-item">
                                <i class="fas fa-envelope" style="color: #667eea;"></i>
                                <h5>Email</h5>
                                <a href="mailto:help@abdulajij.in" class="text-decoration-none"
                                    style="color: #667eea; font-weight: 600;">help@abdulajij.in</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="contact-info-item">
                                <i class="fas fa-clock" style="color: #764ba2;"></i>
                                <h5>Support Hours</h5>
                                <p class="mb-0 small" style="color: #666;">Monday - Friday<br>9:00 AM - 6:00 PM IST</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="contact-info-item">
                                <i class="fas fa-map-marker-alt" style="color: #4ecdc4;"></i>
                                <h5>Location</h5>
                                <p class="mb-0 small" style="color: #666;">Noida, Uttar Pradesh<br>India</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Section -->
                <div class="info-card">
                    <h3><i class="fas fa-question-circle"></i>Frequently Asked Questions</h3>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseOne">
                                    <i class="fas fa-link me-3" style="color: #667eea;"></i>
                                    How long are shortened URLs active?
                                </button>
                            </h2>
                            <div id="faqCollapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    By default, all shortened URLs are active indefinitely unless deleted by the user or
                                    flagged for abuse. We're working on introducing link expiration options soon.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseTwo">
                                    <i class="fas fa-code me-3" style="color: #764ba2;"></i>
                                    Is there an API for programmatic shortening?
                                </button>
                            </h2>
                            <div id="faqCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes! Our API lets you create short URLs programmatically. If you're interested in using
                                    our API, please contact us and we'll provide documentation and API keys.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapseThree">
                                    <i class="fas fa-edit me-3" style="color: #4ecdc4;"></i>
                                    Can I customize my shortened URL?
                                </button>
                            </h2>
                            <div id="faqCollapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#faqCollapseThree">
                                <div class="accordion-body">
                                    Absolutely! While we generate a random short link by default, you can customize your URL
                                    to be more meaningful or brand-aligned when creating it.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Still Need Help Section -->
                <div class="info-card text-center">
                    <h3><i class="fas fa-life-ring"></i>Still Need Help?</h3>
                    <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin-bottom: 30px;">
                        If your question wasn't answered above, we'd be happy to help you directly. Just drop us a line via
                        email, and we'll make sure your concerns are addressed.
                    </p>
                    <a href="mailto:help@abdulajij.in" class="btn btn-primary btn-lg rounded-pill px-4">
                        <i class="fas fa-paper-plane me-2"></i>Send us an Email
                    </a>
                </div>
            </div>

            <!-- Right Column - Contact Form & Stats -->
            <div class="col-lg-4">
                <!-- Contact Form -->
                <div class="contact-card sticky-top pulse-animation" style="top: 20px;">
                    <div class="card-header">
                        <i class="fas fa-envelope-open-text mb-3" style="font-size: 2.5rem;"></i>
                        <h4>Quick Contact</h4>
                    </div>
                    <div class="card-body">
                        <form action="mailto:help@abdulajij.in" method="POST" enctype="text/plain">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-2" style="color: #667eea;"></i>Your Name
                                </label>
                                <input type="text" name="name" class="form-control" id="name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-at me-2" style="color: #764ba2;"></i>Your Email
                                </label>
                                <input type="email" name="email" class="form-control" id="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment-dots me-2" style="color: #4ecdc4;"></i>Your Message
                                </label>
                                <textarea name="message" class="form-control" id="message" rows="4" required style="resize: vertical;"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>

                        <div class="mt-3 p-3 rounded-3"
                            style="background: linear-gradient(135deg, #ffc10720, #fd749320); border: 1px solid rgba(255, 193, 7, 0.2);">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-info-circle me-2 mt-1" style="color: #ffc107;"></i>
                                <p class="text-muted mb-0 small">
                                    <strong>Note:</strong> Form submits directly to your email client. You can also email us
                                    directly.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="stats-card">
                    <h5 class="fw-bold mb-3" style="color: #333;">Our Response Promise</h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-item" style="background: linear-gradient(135deg, #28a74520, #20c99720);">
                                <i class="fas fa-clock mb-2" style="font-size: 1.5rem; color: #28a745;"></i>
                                <h6 class="fw-bold mb-1" style="color: #333;">24-48 Hours</h6>
                                <small style="color: #666;">Response Time</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item" style="background: linear-gradient(135deg, #17a2b820, #20c99720);">
                                <i class="fas fa-users mb-2" style="font-size: 1.5rem; color: #17a2b8;"></i>
                                <h6 class="fw-bold mb-1" style="color: #333;">100%</h6>
                                <small style="color: #666;">Support Rate</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection

@section('meta_description', 'Contact us for support with our URL shortening service. Get help with technical issues or
    feature requests.')
@section('meta_keywords', 'contact, support, url shortener, help, technical support')

@section('scripts')
    <script>
        $(document).ready(function() {
            // Add pulse animation to form on focus
            $('.form-control').focus(function() {
                $(this).closest('.contact-card').removeClass('pulse-animation');
            });

            $('.form-control').blur(function() {
                if (!$('.form-control:focus').length) {
                    $(this).closest('.contact-card').addClass('pulse-animation');
                }
            });

            // Smooth hover effects for contact info cards
            $('.contact-info-item').hover(
                function() {
                    $(this).find('i').css('transform', 'scale(1.2) rotate(10deg)');
                },
                function() {
                    $(this).find('i').css('transform', 'scale(1) rotate(0deg)');
                }
            );

            // Enhanced accordion interaction
            $('.accordion-button').on('click', function() {
                var self = this;
                setTimeout(function() {
                    if ($(window).width() > 768) {
                        $('html, body').animate({
                            scrollTop: $(self).offset().top - 100
                        }, 300);
                    }
                }, 200);
            });
        });
    </script>
@endsection
