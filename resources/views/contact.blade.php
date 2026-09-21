@extends('layouts.master')
@section('title', 'Contact TinyUrls Support | Zehn Technology')
@section('meta_description', 'Contact Zehn Technology, Sector 132, Noida, for TinyUrls account, link and billing support. Report unsafe links or send privacy requests to our team.')

@section('content')
<section class="ui-hero text-center">
    <div class="container">
        <span class="ui-kicker"><i class="fas fa-comments" aria-hidden="true"></i> Here to help</span>
        <h1>Let's get you<br><span class="text-aurora">back to sharing.</span></h1>
        <p class="ui-lead mx-auto mb-0">Need a hand with a link, your account, or a payment? Pick a topic below and send us the details.</p>
    </div>
</section>
<section class="ui-overlap">
    <div class="container">
        <div class="row g-4">
            @foreach([
                ['icon' => 'fa-link', 'title' => 'Links & account', 'body' => 'Tell us which link or account needs attention and what you expected to happen.', 'subject' => 'TinyUrls account or link help'],
                ['icon' => 'fa-credit-card', 'title' => 'Billing & subscriptions', 'body' => 'Include your account email and payment or receipt ID. Never send full card details.', 'subject' => 'TinyUrls billing help'],
                ['icon' => 'fa-shield-halved', 'title' => 'Report an unsafe link', 'body' => 'Send the short URL and why it concerns you. Avoid opening a destination you do not trust.', 'subject' => 'TinyUrls unsafe link report'],
            ] as $topic)
                <div class="col-md-4">
                    <article class="ui-card">
                        <span class="ui-icon"><i class="fas {{ $topic['icon'] }}" aria-hidden="true"></i></span>
                        <h2>{{ $topic['title'] }}</h2>
                        <p>{{ $topic['body'] }}</p>
                        <a href="mailto:{{ config('brand.support_email') }}?subject={{ rawurlencode($topic['subject']) }}">Email us <i class="fas fa-arrow-up-right-from-square ms-1" aria-hidden="true"></i></a>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
<section class="ui-section ui-section-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <p class="ui-eyebrow">Direct support</p>
                <address class="ui-muted"><strong>{{ config('brand.company') }}</strong><br>{{ config('brand.street') }}, {{ config('brand.city') }}<br>{{ config('brand.region') }}, India</address>
                <h2>A useful message gets<br>you useful help.</h2>
                <p class="ui-muted mt-3">Include the short URL, your account email, and any error message. A brief description of the steps you tried helps us investigate.</p>
                <div class="ui-notice mt-4">
                    <strong>{{ config('brand.support_email') }}</strong><br>
                    Support is handled by email. We cannot promise an immediate response, but each request helps us understand what needs attention.
                </div>
                <p class="small ui-muted mt-3">Please never include your password, API key, or full card number.</p>
                <a href="mailto:{{ config('brand.support_email') }}" class="ui-btn ui-btn-primary mt-2"><i class="fas fa-envelope" aria-hidden="true"></i> Open your email app</a>
            </div>
            <div class="col-lg-7">
                <p class="ui-eyebrow">A quick answer might help</p>
                <details class="ui-faq" open><summary>Can I edit or delete a short link?</summary><p>You can delete links owned by your account from the dashboard. Creator and Growth can also change destinations, set passwords, and add expiry dates. Guest links are not automatically assigned to a new account.</p></details>
                <details class="ui-faq"><summary>How do I cancel my subscription?</summary><p>Sign in, open <a href="{{ route('billing.manage') }}">Billing &amp; plan</a>, and use the billing portal to cancel renewal. Paid access continues until the end of the confirmed paid period. For payment questions, <a href="{{ route('refunds') }}">read our refund information</a> or email us.</p></details>
                <details class="ui-faq"><summary>I paid but my account still shows Free.</summary><p>Payment confirmation can take a moment. Refresh your billing page. If the charge completed and the plan is still missing, send your receipt or payment ID and account email. Do not submit another payment while we check.</p></details>
                <details class="ui-faq"><summary>Is there an API?</summary><p>Growth includes API access and 1,000 API link creations per month. You can create and revoke your keys from your account. Keep keys private and revoke any key you suspect was exposed.</p></details>
                <details class="ui-faq"><summary>How do I make a privacy request?</summary><p>Email us from the address associated with your account. Describe the data or account involved and the request you want us to review. See our <a href="{{ route('privacy') }}">privacy policy</a> for details about the data we process.</p></details>
            </div>
        </div>
    </div>
</section>
@endsection
