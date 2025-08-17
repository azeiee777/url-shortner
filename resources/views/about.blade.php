@extends('layouts.master')

@section('title', 'About - Tiny Urls')

@section('content')

<!-- Main Content -->
<div class="container py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: calc(100vh - 200px);">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Hero Section -->
            <div class="text-center mb-5 p-5 rounded-4 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h1 class="display-4 fw-bold mb-4" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">About Tiny Urls</h1>
                <p class="lead fs-5 mb-0" style="max-width: 800px; margin: 0 auto; line-height: 1.6;">
                    Welcome to <strong>Tiny Urls</strong>, the free and fast URL shortening service that helps you manage, share, and track your links easily. Whether you're looking to make your URLs more manageable, enhance your social media presence, or track the performance of your links, we're here to help.
                </p>
            </div>

            <!-- Content Cards -->
            <div class="row g-4 mb-5">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4">
                            <p class="card-text" style="line-height: 1.8; color: #333;">
                                In today's digital world, URLs are a critical part of how we share content, communicate, and promote businesses. However, long URLs can be cumbersome, hard to remember, and not user-friendly, especially for marketing and branding purposes. This is where Tiny Urls steps in. Our service provides a simple solution to shorten your URLs, customize them to your liking, and track their performance, giving you more control and insights over your online presence.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mission Section -->
            <div class="mb-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 fw-bold" style="color: #667eea; font-size: 2rem;">
                            <i class="fas fa-bullseye me-3" style="color: #764ba2;"></i>Our Mission
                        </h2>
                        <p class="card-text mb-4" style="line-height: 1.8; color: #333;">
                            Our mission is to empower users by providing a simple, reliable, and easy-to-use URL shortening tool. With Tiny Urls, you can transform long and unattractive URLs into concise and shareable links. We believe that link shortening should be fast, secure, and convenient, which is why we've developed a robust platform that helps you save time, improve user experience, and track the success of your links.
                        </p>
                        <p class="card-text" style="line-height: 1.8; color: #333;">
                            As we continue to evolve, our vision is to introduce innovative features that make your experience even more seamless. We're constantly working to improve our service, add more functionalities, and provide value to our users in new and exciting ways.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us Section -->
            <div class="mb-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 fw-bold" style="color: #667eea; font-size: 2rem;">
                            <i class="fas fa-star me-3" style="color: #764ba2;"></i>Why Choose Tiny Urls?
                        </h2>
                        <p class="card-text mb-4" style="line-height: 1.8; color: #333;">
                            At Tiny Urls, we understand that you need more than just a shortened link. That's why we've crafted our platform to offer more than just the basics. Here are some reasons why millions of users trust us with their URL shortening needs:
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea20, #764ba220);">
                                    <i class="fas fa-bolt me-3 mt-1" style="color: #667eea; font-size: 1.2rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Fast and Easy to Use:</strong>
                                        <p class="mb-0 mt-1" style="color: #666;">With our intuitive interface, shortening URLs takes only seconds. Simply paste your long link, click "Shorten," and share it instantly.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea20, #764ba220);">
                                    <i class="fas fa-edit me-3 mt-1" style="color: #764ba2; font-size: 1.2rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Customizable Links:</strong>
                                        <p class="mb-0 mt-1" style="color: #666;">Personalize your links with custom aliases for better branding and user recognition. Make your links more relevant to your audience.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea20, #764ba220);">
                                    <i class="fas fa-chart-line me-3 mt-1" style="color: #667eea; font-size: 1.2rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Track Your Links:</strong>
                                        <p class="mb-0 mt-1" style="color: #666;">Gain valuable insights with our real-time analytics. Track how many clicks your links receive, where your traffic is coming from, and more.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea20, #764ba220);">
                                    <i class="fas fa-shield-alt me-3 mt-1" style="color: #764ba2; font-size: 1.2rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Secure and Reliable:</strong>
                                        <p class="mb-0 mt-1" style="color: #666;">We ensure that your links are secure and that your data is protected. We use the latest technology to guarantee the safety and reliability of our service.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea20, #764ba220);">
                                    <i class="fas fa-gift me-3 mt-1" style="color: #667eea; font-size: 1.2rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Free Service:</strong>
                                        <p class="mb-0 mt-1" style="color: #666;">No hidden fees, no paid plans – Tiny Urls is completely free to use. Enjoy unlimited link shortening and analytics without worrying about costs.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How It Works Section -->
            <div class="mb-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 fw-bold" style="color: #667eea; font-size: 2rem;">
                            <i class="fas fa-cogs me-3" style="color: #764ba2;"></i>How Tiny Urls Works
                        </h2>
                        <p class="card-text mb-4" style="line-height: 1.8; color: #333;">
                            Using Tiny Urls is incredibly straightforward. Here's a quick overview of how our platform works:
                        </p>

                        <div class="row g-4">
                            <div class="col-md-6 col-lg-3">
                                <div class="text-center p-4 rounded-4" style="background: linear-gradient(135deg, #ff6b6b20, #4ecdc420); border: 2px solid rgba(102, 126, 234, 0.1);">
                                    <div class="mb-3">
                                        <span class="badge rounded-circle p-3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 1.2rem; width: 60px; height: 60px; display: inline-flex; align-items: center; justify-content: center;">1</span>
                                    </div>
                                    <h5 class="fw-bold mb-3" style="color: #333;">Enter the URL</h5>
                                    <p class="small mb-0" style="color: #666;">Start by pasting the long URL that you want to shorten into our easy-to-use form on the homepage.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="text-center p-4 rounded-4" style="background: linear-gradient(135deg, #ff6b6b20, #4ecdc420); border: 2px solid rgba(102, 126, 234, 0.1);">
                                    <div class="mb-3">
                                        <span class="badge rounded-circle p-3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 1.2rem; width: 60px; height: 60px; display: inline-flex; align-items: center; justify-content: center;">2</span>
                                    </div>
                                    <h5 class="fw-bold mb-3" style="color: #333;">Customize (Optional)</h5>
                                    <p class="small mb-0" style="color: #666;">If you wish, you can create a custom alias to make the URL more memorable and relevant.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="text-center p-4 rounded-4" style="background: linear-gradient(135deg, #ff6b6b20, #4ecdc420); border: 2px solid rgba(102, 126, 234, 0.1);">
                                    <div class="mb-3">
                                        <span class="badge rounded-circle p-3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 1.2rem; width: 60px; height: 60px; display: inline-flex; align-items: center; justify-content: center;">3</span>
                                    </div>
                                    <h5 class="fw-bold mb-3" style="color: #333;">Click Shorten</h5>
                                    <p class="small mb-0" style="color: #666;">After entering the URL, simply click the "Shorten" button. Our system will quickly generate a shortened version.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="text-center p-4 rounded-4" style="background: linear-gradient(135deg, #ff6b6b20, #4ecdc420); border: 2px solid rgba(102, 126, 234, 0.1);">
                                    <div class="mb-3">
                                        <span class="badge rounded-circle p-3" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-size: 1.2rem; width: 60px; height: 60px; display: inline-flex; align-items: center; justify-content: center;">4</span>
                                    </div>
                                    <h5 class="fw-bold mb-3" style="color: #333;">Track Your Link</h5>
                                    <p class="small mb-0" style="color: #666;">Once your link is shortened, you can view detailed statistics on how it's performing, including clicks and visitor locations.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Benefits Section -->
            <div class="mb-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 fw-bold" style="color: #667eea; font-size: 2rem;">
                            <i class="fas fa-trophy me-3" style="color: #764ba2;"></i>The Benefits of Using Shortened Links
                        </h2>
                        <p class="card-text mb-4" style="line-height: 1.8; color: #333;">
                            Shortened links have numerous advantages, especially for businesses, marketers, and social media users:
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(45deg, #ff6b6b10, #4ecdc410);">
                                    <i class="fas fa-user-check me-3" style="color: #ff6b6b; font-size: 1.5rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Better User Experience</strong>
                                        <p class="mb-0 mt-1 small" style="color: #666;">Short links are cleaner and easier to share, improving user experience and engagement.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(45deg, #ff6b6b10, #4ecdc410);">
                                    <i class="fas fa-tags me-3" style="color: #4ecdc4; font-size: 1.5rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Branding and Recognition</strong>
                                        <p class="mb-0 mt-1 small" style="color: #666;">Custom URLs help with branding. Use links that reflect your brand name or message.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(45deg, #ff6b6b10, #4ecdc410);">
                                    <i class="fas fa-share-alt me-3" style="color: #ff6b6b; font-size: 1.5rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Improved Social Media Presence</strong>
                                        <p class="mb-0 mt-1 small" style="color: #666;">Shortened links are ideal for platforms like Twitter, where character count is limited.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 rounded-3" style="background: linear-gradient(45deg, #ff6b6b10, #4ecdc410);">
                                    <i class="fas fa-analytics me-3" style="color: #4ecdc4; font-size: 1.5rem;"></i>
                                    <div>
                                        <strong style="color: #333;">Enhanced Analytics</strong>
                                        <p class="mb-0 mt-1 small" style="color: #666;">Detailed insights help you track link performance, identify trends, and adjust strategies.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Future Vision Section -->
            <div class="mb-5">
                <div class="card border-0 shadow-sm" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 fw-bold" style="color: #667eea; font-size: 2rem;">
                            <i class="fas fa-rocket me-3" style="color: #764ba2;"></i>Our Vision for the Future
                        </h2>
                        <p class="card-text mb-4" style="line-height: 1.8; color: #333;">
                            At Tiny Urls, we are not just focused on providing a link-shortening service. We have big plans for the future. In the coming months and years, we aim to expand our service offerings to include more advanced features, such as:
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea10, #764ba210);">
                                    <i class="fas fa-clock me-3 mt-1" style="color: #667eea;"></i>
                                    <div>
                                        <strong style="color: #333;">Link Expiry:</strong>
                                        <span style="color: #666;"> Allowing users to set expiration dates for their shortened links.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea10, #764ba210);">
                                    <i class="fas fa-tachometer-alt me-3 mt-1" style="color: #764ba2;"></i>
                                    <div>
                                        <strong style="color: #333;">Link Management Dashboard:</strong>
                                        <span style="color: #666;"> A user-friendly dashboard to help users manage their links and monitor performance more efficiently.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea10, #764ba210);">
                                    <i class="fas fa-code me-3 mt-1" style="color: #667eea;"></i>
                                    <div>
                                        <strong style="color: #333;">API Integration:</strong>
                                        <span style="color: #666;"> A robust API that businesses and developers can integrate into their applications for automated URL shortening and tracking.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start p-3 rounded-3" style="background: linear-gradient(135deg, #667eea10, #764ba210);">
                                    <i class="fas fa-lock me-3 mt-1" style="color: #764ba2;"></i>
                                    <div>
                                        <strong style="color: #333;">Link Security Features:</strong>
                                        <span style="color: #666;"> Additional features such as password protection for links and enhanced encryption methods.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Community and Contact Section -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4">
                            <h2 class="card-title mb-3 fw-bold" style="color: #667eea; font-size: 1.5rem;">
                                <i class="fas fa-users me-2" style="color: #764ba2;"></i>Join the Community
                            </h2>
                            <p class="card-text" style="line-height: 1.8; color: #333;">
                                We are committed to providing a great user experience and constantly improving our service. By joining the Tiny Urls community, you can be part of a platform that values innovation, simplicity, and user-centric design. We invite you to share your feedback, suggestions, and ideas as we continue to grow and evolve.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                        <div class="card-body p-4">
                            <h2 class="card-title mb-3 fw-bold" style="color: #667eea; font-size: 1.5rem;">
                                <i class="fas fa-envelope me-2" style="color: #764ba2;"></i>Contact Us
                            </h2>
                            <p class="card-text mb-3" style="line-height: 1.8; color: #333;">
                                Have questions or feedback? We'd love to hear from you! You can reach us via email at:
                            </p>
                            <a href="mailto:help@abdulajij.in" class="btn btn-lg rounded-pill px-4" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; text-decoration: none; border: none; transition: all 0.3s ease;">
                                <i class="fas fa-paper-plane me-2"></i>help@abdulajij.in
                            </a>
                            <p class="card-text mt-3 small" style="color: #666;">
                                Our team is always ready to assist you and make your experience with Tiny Urls as smooth and enjoyable as possible.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thank You Section -->
            <div class="text-center mt-5 p-4 rounded-4" style="background: linear-gradient(135deg, #ff6b6b20, #4ecdc420); border: 2px solid rgba(102, 126, 234, 0.1);">
                <h3 class="fw-bold mb-0" style="color: #333; font-size: 1.8rem;">Thank you for choosing Tiny Urls! 🚀</h3>
            </div>
        </div>
    </div>
</div>

<!-- Add FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection