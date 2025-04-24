@extends('layouts.master')

@section('title', 'Privacy Policy - Tiny Urls')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Privacy Policy for Tiny Urls</h1>

    <p class="lead">
        At <strong>Tiny Urls</strong>, we are committed to safeguarding your privacy. This Privacy Policy outlines how we collect, use, and protect your personal information when you use our URL shortening service. By using our platform, you agree to the terms and conditions described in this policy.
    </p>

    <h2 class="mt-5">1. Information We Collect</h2>
    <p>
        When you use Tiny Urls, we may collect certain personal information, including but not limited to:
    </p>
    <ul>
        <li><strong>Personal Information:</strong> We do not require you to provide personal information to use our URL shortening service. However, if you choose to contact us, we may collect your name, email address, and any other information you voluntarily provide in communication with us.</li>
        <li><strong>Usage Data:</strong> We collect non-personal information about how you interact with our website, including your IP address, browser type, device type, referral URLs, and the pages you visit. This data helps us improve our website and service.</li>
        <li><strong>Cookies:</strong> Like many websites, Tiny Urls uses cookies to enhance user experience. Cookies are small text files that are stored on your device to track your activities on our site. You can choose to disable cookies through your browser settings, but this may affect some functionalities of our website.</li>
    </ul>

    <h2 class="mt-5">2. How We Use Your Information</h2>
    <p>
        The information we collect is used for the following purposes:
    </p>
    <ul>
        <li><strong>To Provide and Improve Our Service:</strong> We use the collected data to ensure the proper functioning of our URL shortening service and to improve our website's performance, security, and usability.</li>
        <li><strong>To Monitor Usage:</strong> We analyze the data to understand how users interact with our service, which helps us to enhance user experience and troubleshoot any issues.</li>
        <li><strong>For Communication:</strong> If you contact us, we may use your email address to respond to your inquiries, resolve issues, or provide support.</li>
        <li><strong>To Comply with Legal Obligations:</strong> We may use or disclose your information if required by law or to protect the rights, property, and safety of Tiny Urls, our users, or others.</li>
    </ul>

    <h2 class="mt-5">3. How We Protect Your Information</h2>
    <p>
        Your privacy is very important to us, and we take the protection of your information seriously. We use a variety of security measures to protect your personal data, including encryption, secure servers, and firewalls. However, no data transmission over the internet is 100% secure, so while we strive to protect your information, we cannot guarantee absolute security.
    </p>

    <h2 class="mt-5">4. Sharing Your Information</h2>
    <p>
        We do not sell, rent, or trade your personal data to third parties. However, we may share non-personal, aggregated data with trusted third parties, such as analytics providers, to help us improve our service. This data does not personally identify you.
    </p>
    <p>
        Tiny Urls may also use third-party service providers to perform certain functions on our behalf, such as hosting services or email marketing. These third-party providers are only given access to the data necessary to perform their functions, and they are required to protect the confidentiality of your information.
    </p>

    <h2 class="mt-5">5. Third-Party Links</h2>
    <p>
        Our website may contain links to other websites. Please note that these third-party sites have their own privacy policies, which we do not control. We recommend that you review the privacy policies of these external sites before sharing any personal information.
    </p>

    <h2 class="mt-5">6. Your Rights</h2>
    <p>
        You have the right to access, correct, or delete your personal information at any time. If you would like to review or update any personal information you have provided to us, please contact us at <a href="mailto:help@abdulajij.in">help@abdulajij.in</a>. If you no longer wish to receive communications from us, you can unsubscribe from our emails by clicking the "unsubscribe" link in the email.
    </p>

    <h2 class="mt-5">7. Changes to This Privacy Policy</h2>
    <p>
        We may update this Privacy Policy from time to time to reflect changes in our practices, legal requirements, or service offerings. When we make updates, we will post the updated policy on this page and update the "last updated" date at the bottom of this page. We encourage you to review this policy periodically to stay informed about how we are protecting your information.
    </p>

    <h2 class="mt-5">8. Contact Us</h2>
    <p>
        If you have any questions or concerns about this Privacy Policy or how we handle your information, please do not hesitate to reach out to us at <a href="mailto:help@abdulajij.in">help@abdulajij.in</a>.
    </p>

    <p class="text-center mt-4">
        <strong>Thank you for trusting Tiny Urls with your URL shortening needs. Your privacy and security are our top priorities.</strong>
    </p>

    <p class="text-center mt-4">
        <small>Last Updated: {{ date('F j, Y') }}</small>
    </p>
</div>
@endsection
