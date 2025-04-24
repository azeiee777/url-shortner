@extends('layouts.master')

@section('title', 'Contact Us - Tiny Urls')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Get in Touch with Tiny Urls</h1>
            <p class="lead">
                We're here to assist you in every possible way. Whether you’re facing technical issues, have a suggestion for improving our service, or just want to say hello — don’t hesitate to reach out. Your feedback and ideas matter to us, and we strive to respond promptly and efficiently.
            </p>

            <h3 class="mt-5">Why Reach Out?</h3>
            <p>
                At <strong>Tiny Urls</strong>, we believe in simplicity, speed, and strong communication. Our platform is crafted with attention to detail to make your experience smooth and efficient. But even the best services can run into hiccups — and that's where we come in. When you contact us, you're not just getting support; you're connecting with a team that genuinely cares about your online journey.
            </p>
            <p>
                Our goal is to make URL shortening as seamless as possible. Got an idea? Found a bug? Want to partner with us or know more about our API offerings? Drop us a message — we’d love to hear from you.
            </p>

            <h3 class="mt-5">How to Reach Us</h3>
            <p>
                The best way to get in touch is through email. We typically respond within 24-48 hours.
            </p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:help@abdulajij.in">help@abdulajij.in</a></li>
                <li><strong>Support Hours:</strong> Monday - Friday, 9:00 AM - 6:00 PM IST</li>
                <li><strong>Location:</strong> Noida, Uttar Pradesh, India</li>
            </ul>

            <h3 class="mt-5">Frequently Asked Questions</h3>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne">
                            1. How long are shortened URLs active?
                        </button>
                    </h2>
                    <div id="faqCollapseOne" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            By default, all shortened URLs are active indefinitely unless deleted by the user or flagged for abuse. We’re working on introducing link expiration options soon.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo">
                            2. Is there an API for programmatic shortening?
                        </button>
                    </h2>
                    <div id="faqCollapseTwo" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes! Our API lets you create short URLs programmatically. If you’re interested in using our API, please contact us and we’ll provide documentation and API keys.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree">
                            3. Can I customize my shortened URL?
                        </button>
                    </h2>
                    <div id="faqCollapseThree" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Absolutely! While we generate a random short link by default, you can customize your URL to be more meaningful or brand-aligned when creating it.
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mt-5">Still Need Help?</h3>
            <p>
                If your question wasn’t answered above, we’d be happy to help you directly. Just drop us a line via email, and we’ll make sure your concerns are addressed.
            </p>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Quick Contact</div>
                <div class="card-body">
                    <form action="mailto:help@abdulajij.in" method="POST" enctype="text/plain">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" id="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control" id="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea name="message" class="form-control" id="message" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                    <p class="text-muted mt-2 small">Form submits directly to your email client. For secure responses, email us instead.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
