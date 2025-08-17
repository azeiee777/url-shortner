@extends('layouts.master')

@section('title', 'tinyUrls - URL Shortener')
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

        .url-shortener-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .url-shortener-card .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 25px;
            text-align: center;
        }

        .url-shortener-card .card-header h5 {
            font-size: 1.8rem;
            font-weight: bold;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .url-shortener-card .card-body {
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

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.4);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.6);
            background: linear-gradient(135deg, #5c636a, #3d4245);
        }

        .btn-sm {
            padding: 8px 20px;
            font-size: 0.9rem;
        }

        .alert {
            border: none;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-left: 5px solid #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f1b0b7);
            color: #721c24;
            border-left: 5px solid #dc3545;
        }

        .feature-box {
            border-radius: 20px;
            transition: all 0.4s ease;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            height: 100%;
        }

        .feature-box:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 1);
        }

        .icon-wrapper {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .feature-box:hover .icon-wrapper {
            transform: rotate(360deg) scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: white;
        }

        .feature-box h4 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
            font-weight: bold;
        }

        .feature-box p {
            color: #666;
            font-size: 1rem;
            margin-bottom: 0;
            line-height: 1.6;
        }

        .features-section {
            padding: 60px 0;
        }

        .features-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .features-title h2 {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }

        .features-title p {
            font-size: 1.2rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .toast {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .toast-header {
            background: transparent;
            border: none;
            color: white;
            font-weight: bold;
        }

        .toast-body {
            color: white;
            font-weight: 500;
        }

        .copy-section {
            background: linear-gradient(135deg, #ff6b6b20, #4ecdc420);
            border-radius: 15px;
            padding: 20px;
            border: 2px solid rgba(102, 126, 234, 0.1);
        }

        #shortened-url {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
        }

        #shortened-url:hover {
            color: #764ba2;
            text-decoration: underline;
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
    </style>
@endsection

@section('content')

    <!-- Hero Section -->
    <div class="hero-section position-relative">
        <div class="floating-elements"></div>
        <div class="container text-center" style="position: relative; z-index: 2;">
            <h1 class="display-4 fw-bold mb-4" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                Transform Your Long URLs Into
                <span
                    style="background: linear-gradient(45deg, #ff6b6b, #4ecdc4); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Tiny
                    Links</span>
            </h1>
            <p class="lead fs-5 mb-0" style="max-width: 600px; margin: 0 auto; opacity: 0.9;">
                Create short, memorable links that are perfect for sharing on social media, email campaigns, and anywhere
                you need clean, professional URLs.
            </p>
        </div>
    </div>

    <!-- URL Shortener Section -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="url-shortener-card card pulse-animation">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="fas fa-magic me-2"></i>Shorten Your URL
                        </h5>
                    </div>
                    <div class="card-body">

                        <!-- Display Validation Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>
                                        <strong>Please fix the following errors:</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (session('shortened'))
                            <div class="alert alert-success copy-section">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="d-flex align-items-center mb-2 mb-md-0">
                                        <i class="fas fa-check-circle me-2 fs-4"></i>
                                        <div>
                                            <strong>Success! Your shortened URL:</strong><br>
                                            <a href="{{ session('shortened') }}" target="_blank" id="shortened-url">
                                                {{ session('shortened') }}
                                            </a>
                                        </div>
                                    </div>
                                    <button class="btn btn-secondary btn-sm" id="copy-btn">
                                        <i class="fas fa-copy me-1"></i>Copy Link
                                    </button>
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>{{ session('error') }}</strong>
                                </div>
                            </div>
                        @endif

                        <form action="/shorten" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="url" class="form-label">
                                    <i class="fas fa-link me-2"></i>Enter URL to Shorten
                                </label>
                                <input type="text" class="form-control" id="url" name="url"
                                    placeholder="https://example.com/your-very-long-url-here" required>
                            </div>

                            <div class="mb-4" id="customLinkDiv" style="display: none;">
                                <label for="customLink" class="form-label">
                                    <i class="fas fa-edit me-2"></i>Custom URL (Optional)
                                </label>
                                <input type="text" class="form-control" id="customLink" name="customLink"
                                    placeholder="my-custom-link">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Create a memorable custom alias for your link
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-secondary w-100" id="customButton">
                                        <i class="fas fa-cog me-2"></i>Custom URL
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-compress-alt me-2"></i>Shorten URL
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <!-- Toast Container -->
        <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 start-50 translate-middle-x p-3"
            style="z-index: 1055;">
            <div id="toast" class="toast" style="min-width: 300px;">
                <div class="toast-header">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Success</strong>
                </div>
                <div class="toast-body">
                    <i class="fas fa-clipboard me-2"></i>
                    Shortened URL copied to clipboard!
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <div class="container">
            <div class="features-title">
                <h2>Why Choose Our URL Shortener?</h2>
                <p>Discover the powerful features that make our service stand out from the competition</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-link feature-icon"></i>
                        </div>
                        <h4>Custom URLs</h4>
                        <p>Create memorable custom short links that reflect your brand and make your URLs more professional
                            and recognizable.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-bolt feature-icon"></i>
                        </div>
                        <h4>Lightning Fast</h4>
                        <p>Generate shortened URLs instantly with our optimized system. No waiting, no delays - just fast,
                            reliable service.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-shield-alt feature-icon"></i>
                        </div>
                        <h4>Secure & Safe</h4>
                        <p>All URLs are protected against malicious attacks with advanced security measures to keep you and
                            your users safe.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-chart-line feature-icon"></i>
                        </div>
                        <h4>Analytics</h4>
                        <p>Track clicks, visitor statistics, and geographical data for your shortened URLs with detailed
                            analytics dashboard.</p>
                    </div>
                </div>
            </div>

            <!-- Additional Benefits Row -->
            <div class="row g-4 mt-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-mobile-alt feature-icon"></i>
                        </div>
                        <h4>Mobile Optimized</h4>
                        <p>Perfect responsive design that works flawlessly on all devices - desktop, tablet, and mobile.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-gift feature-icon"></i>
                        </div>
                        <h4>100% Free</h4>
                        <p>No hidden fees, no premium plans. Enjoy unlimited URL shortening completely free of charge.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="feature-box text-center">
                        <div class="icon-wrapper">
                            <i class="fas fa-clock feature-icon"></i>
                        </div>
                        <h4>24/7 Availability</h4>
                        <p>Our service is available round the clock with 99.9% uptime guarantee for reliable link
                            shortening.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection

@section('meta_description', 'Fast and secure URL shortening service with custom links and analytics.')
@section('meta_keywords', 'url shortener, tiny urls, short links, custom urls')

@section('scripts')
    <script>
        $(document).ready(function() {
            // Toggle visibility of custom URL input div with smooth animation
            $('#customButton').click(function() {
                $('#customLinkDiv').slideToggle(300);

                // Change button text and icon based on visibility
                if ($('#customLinkDiv').is(':visible')) {
                    $(this).html('<i class="fas fa-times me-2"></i>Hide Custom URL');
                    $(this).removeClass('btn-secondary').addClass('btn-outline-secondary');
                } else {
                    $(this).html('<i class="fas fa-cog me-2"></i>Custom URL');
                    $(this).removeClass('btn-outline-secondary').addClass('btn-secondary');
                }
            });

            // Copy shortened URL to clipboard with enhanced feedback
            $('#copy-btn').click(function() {
                // Get the URL to copy
                var urlText = $('#shortened-url').attr('href');

                // Use modern clipboard API if available
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(urlText).then(function() {
                        showCopySuccess();
                    }).catch(function() {
                        fallbackCopy(urlText);
                    });
                } else {
                    fallbackCopy(urlText);
                }
            });

            function fallbackCopy(urlText) {
                // Fallback method for older browsers
                var tempTextArea = $('<textarea>');
                tempTextArea.val(urlText);
                tempTextArea.css({
                    position: 'fixed',
                    left: '-999999px',
                    top: '-999999px'
                });
                $('body').append(tempTextArea);

                // Select and copy the text
                tempTextArea.select();
                tempTextArea[0].setSelectionRange(0, 99999); // For mobile devices

                try {
                    document.execCommand('copy');
                    showCopySuccess();
                } catch (err) {
                    console.error('Failed to copy text: ', err);
                    alert('Failed to copy URL. Please copy manually.');
                }

                // Remove the temporary textarea element
                tempTextArea.remove();
            }

            function showCopySuccess() {
                // Update button temporarily
                var originalText = $('#copy-btn').html();
                $('#copy-btn').html('<i class="fas fa-check me-1"></i>Copied!');
                $('#copy-btn').removeClass('btn-secondary').addClass('btn-success');

                setTimeout(function() {
                    $('#copy-btn').html(originalText);
                    $('#copy-btn').removeClass('btn-success').addClass('btn-secondary');
                }, 2000);

                // Show the toast notification
                var toastElement = $('#toast')[0];
                var toast = new bootstrap.Toast(toastElement, {
                    animation: true,
                    autohide: true,
                    delay: 3000
                });
                toast.show();
            }

            // Add pulse animation to form on focus
            $('.form-control').focus(function() {
                $(this).closest('.card').removeClass('pulse-animation');
            });

            $('.form-control').blur(function() {
                if (!$('.form-control:focus').length) {
                    $(this).closest('.card').addClass('pulse-animation');
                }
            });

            // Add smooth scrolling to features section if URL is shortened
            @if (session('shortened'))
                setTimeout(function() {
                    $('html, body').animate({
                        scrollTop: $('.features-section').offset().top - 100
                    }, 1000);
                }, 1500);
            @endif
        });
    </script>
@endsection
