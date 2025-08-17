@extends('layouts.master')

@section('title', 'Privacy Policy - tinyUrls')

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
            position: relative;
            overflow: hidden;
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

        .policy-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin-bottom: 30px;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .policy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .policy-card .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 25px;
            text-align: left;
        }

        .policy-card .card-header h3 {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
        }

        .section-number {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
            font-weight: bold;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .policy-card .card-body {
            padding: 40px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .feature-item {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            border-radius: 15px;
            padding: 25px;
            border: 2px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .feature-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .feature-item:hover .feature-icon {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .feature-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .feature-item h5 {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }

        .feature-item p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
            text-align: center;
            margin: 0;
        }

        .info-box {
            background: linear-gradient(135deg, #ff6b6b20, #4ecdc420);
            border-radius: 15px;
            padding: 25px;
            border-left: 5px solid #667eea;
            margin: 25px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .info-box .info-icon {
            font-size: 1.5rem;
            color: #667eea;
            margin-right: 15px;
        }

        .comparison-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .comparison-item {
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .comparison-item.dont {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(231, 72, 70, 0.1));
            border: 2px solid rgba(220, 53, 69, 0.2);
        }

        .comparison-item.do {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1));
            border: 2px solid rgba(40, 167, 69, 0.2);
        }

        .comparison-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .comparison-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }

        .comparison-item.dont .comparison-icon {
            background: linear-gradient(135deg, #dc3545, #c82333);
        }

        .comparison-item.do .comparison-icon {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .email-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .email-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            color: white;
            text-decoration: none;
        }

        .email-btn i {
            margin-right: 8px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 0;
                border-radius: 0 0 25px 25px;
            }

            .comparison-grid {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .policy-card .card-body {
                padding: 25px;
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
                <i class="fas fa-shield-alt"
                    style="font-size: 4rem; color: #4ecdc4; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"></i>
            </div>
            <h1 class="display-4 fw-bold mb-4" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                Privacy Policy
            </h1>
            <p class="lead fs-5 mb-0" style="max-width: 700px; margin: 0 auto; opacity: 0.95; line-height: 1.6;">
                Your privacy matters to us. Learn how we collect, use, and protect your information when you use our URL
                shortening service.
            </p>
        </div>
    </div>

    <div class="container">
        <!-- Important Notice -->
        <div class="info-box">
            <div class="d-flex align-items-start">
                <i class="fas fa-info-circle info-icon"></i>
                <div>
                    <h5 class="mb-2 fw-bold" style="color: #333;">Agreement Notice</h5>
                    <p class="mb-0" style="color: #666; line-height: 1.6;">
                        By using our platform, you agree to the terms and conditions described in this privacy policy.
                    </p>
                </div>
            </div>
        </div>

        <!-- Information Collection -->
        <div class="policy-card">
            <div class="card-header">
                <h3>
                    <span class="section-number">1</span>
                    Information We Collect
                </h3>
            </div>
            <div class="card-body">
                <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin-bottom: 30px;">
                    When you use tinyUrls, we may collect certain information to provide and improve our service:
                </p>

                <div class="feature-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h5>Personal Information</h5>
                        <p>We don't require personal information for basic use. If you contact us, we may collect your name
                            and email address voluntarily provided.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5>Usage Data</h5>
                        <p>We collect non-personal data like IP address, browser type, device information, and pages visited
                            to improve our service.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-cookie-bite"></i>
                        </div>
                        <h5>Cookies</h5>
                        <p>We use cookies to enhance your experience. You can disable them in your browser settings, though
                            some features may be affected.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- How We Use Information -->
        <div class="policy-card">
            <div class="card-header">
                <h3>
                    <span class="section-number">2</span>
                    How We Use Your Information
                </h3>
            </div>
            <div class="card-body">
                <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin-bottom: 30px;">
                    The information we collect is used for the following purposes:
                </p>

                <div class="feature-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h5>Service Operation</h5>
                        <p>To provide, maintain, and improve our URL shortening service and ensure optimal performance.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h5>Usage Monitoring</h5>
                        <p>To analyze user interactions, enhance experience, and troubleshoot technical issues.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h5>Communication</h5>
                        <p>To respond to inquiries, provide support, and communicate important service updates.</p>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h5>Legal Compliance</h5>
                        <p>To comply with legal obligations and protect rights, property, and safety.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Protection -->
        <div class="policy-card">
            <div class="card-header">
                <h3>
                    <span class="section-number">3</span>
                    How We Protect Your Information
                </h3>
            </div>
            <div class="card-body">
                <div class="info-box"
                    style="background: linear-gradient(135deg, #28a74520, #20c99720); border-left-color: #28a745;">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-shield-alt"
                            style="font-size: 2rem; color: #28a745; margin-right: 20px; margin-top: 5px;"></i>
                        <div>
                            <p style="line-height: 1.8; color: #333; font-size: 1.1rem; margin: 0;">
                                Your privacy is our priority. We implement multiple security measures including encryption,
                                secure servers, and firewalls to protect your data. While we strive for absolute security,
                                please note that no internet transmission is 100% secure.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Sharing -->
        <div class="policy-card">
            <div class="card-header">
                <h3>
                    <span class="section-number">4</span>
                    Sharing Your Information
                </h3>
            </div>
            <div class="card-body">
                <div class="comparison-grid">
                    <div class="comparison-item dont">
                        <div class="comparison-icon">
                            <i class="fas fa-times"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #dc3545;">What We Don't Do</h5>
                        <p style="color: #666;">We never sell, rent, or trade your personal data to third parties for
                            marketing purposes.</p>
                    </div>

                    <div class="comparison-item do">
                        <div class="comparison-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #28a745;">What We May Share</h5>
                        <p style="color: #666;">We may share anonymized, aggregated data with trusted analytics providers to
                            improve our service.</p>
                    </div>
                </div>

                <div class="info-box mt-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-users info-icon"></i>
                        <div>
                            <p style="line-height: 1.8; color: #333; margin: 0;">
                                We work with trusted third-party service providers for hosting and analytics. These
                                providers only receive data necessary for their functions and are required to maintain
                                confidentiality.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Sections Grid -->
        <div class="row g-4 mb-5">
            <!-- Third-Party Links -->
            <div class="col-lg-6">
                <div class="policy-card h-100">
                    <div class="card-header">
                        <h3>
                            <span class="section-number">5</span>
                            Third-Party Links
                        </h3>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-3">
                            <div class="feature-icon" style="margin: 0 auto;">
                                <i class="fas fa-external-link-alt"></i>
                            </div>
                        </div>
                        <p style="line-height: 1.8; color: #333; flex-grow: 1;">
                            Our website may contain links to external sites. These third-party sites have their own privacy
                            policies that we don't control. We recommend reviewing their policies before sharing personal
                            information.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Your Rights -->
            <div class="col-lg-6">
                <div class="policy-card h-100">
                    <div class="card-header">
                        <h3>
                            <span class="section-number">6</span>
                            Your Rights
                        </h3>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-3">
                            <div class="feature-icon" style="margin: 0 auto;">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <p style="line-height: 1.8; color: #333; margin-bottom: 20px; flex-grow: 1;">
                            You have the right to access, correct, or delete your personal information. Contact us to review
                            or update any personal data you've provided.
                        </p>
                        <div class="text-center">
                            <a href="mailto:help@abdulajij.in" class="email-btn">
                                <i class="fas fa-envelope"></i>
                                help@abdulajij.in
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Changes to Policy -->
            <div class="col-lg-6">
                <div class="policy-card h-100">
                    <div class="card-header">
                        <h3>
                            <span class="section-number">7</span>
                            Changes to This Policy
                        </h3>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-3">
                            <div class="feature-icon" style="margin: 0 auto;">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                        </div>
                        <p style="line-height: 1.8; color: #333; flex-grow: 1;">
                            We may update this policy periodically to reflect changes in our practices or legal
                            requirements. Updates will be posted here with a revised date. We encourage regular review of
                            this policy.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Us -->
            <div class="col-lg-6">
                <div class="policy-card h-100">
                    <div class="card-header">
                        <h3>
                            <span class="section-number">8</span>
                            Contact Us
                        </h3>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-3">
                            <div class="feature-icon" style="margin: 0 auto;">
                                <i class="fas fa-comments"></i>
                            </div>
                        </div>
                        <p style="line-height: 1.8; color: #333; margin-bottom: 20px; flex-grow: 1;">
                            Have questions about this Privacy Policy or how we handle your information? We're here to help
                            and address any concerns you may have.
                        </p>
                        <div class="text-center">
                            <a href="mailto:help@abdulajij.in" class="email-btn">
                                <i class="fas fa-paper-plane"></i>
                                Get in Touch
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection

@section('meta_description', 'Privacy Policy for tinyUrls - Learn how we collect, use, and protect your information.')
@section('meta_keywords', 'privacy policy, data protection, url shortener privacy, tinyurls')
