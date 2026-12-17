@extends('layouts.master')
@section('title', 'Contact TinyUrls Support')
@section('meta_description', 'Get help with your TinyUrls links, account or payment, or report an unsafe link. Email support from Zehn Technology in Noida, India.')
@php
    $email = config('brand.support_email');
    $questions = [
        ['question' => 'Can I edit or delete a short link?', 'answer' => 'You can delete your links from the workspace on any plan. Pro also lets you change where a link goes, add a password or set an end date.'],
        ['question' => 'I paid but my account still says Free.', 'answer' => 'Open Plan and billing and choose Refresh payment status. If it has not changed after a few minutes, email us the receipt or payment ID. Please do not pay twice.'],
        ['question' => 'How do I cancel Pro?', 'answer' => 'Open Plan and billing, then the billing portal, and switch off renewal. Pro stays on until the end of the period you paid for.'],
        ['question' => 'My verification code did not arrive.', 'answer' => 'Check your spam folder and that the address is spelled correctly, then ask for a new code after a minute. You can also change the address on the same page.'],
        ['question' => 'How do I ask for my data to be deleted?', 'answer' => 'Email us from the address on your account and tell us what you want removed. We will confirm it is you, then explain anything we must keep by law.'],
    ];
@endphp
@section('content')
<x-page-hero tone="marigold" who="share" title="Get help from a person"><p class="lead">Write to <a href="mailto:{{ $email }}">{{ $email }}</a>. Include the short link or your account email and what you expected to happen. Never send passwords, codes or card numbers.</p></x-page-hero>
<x-room tone="white" title="What do you need?">
    <div class="tiles">
        <a class="tile tone-coral" href="{{ route('report') }}"><x-sticker icon="flag" tone="coral"/><h3>Report a link</h3><p>Scam, phishing or malware? Tell us and we will review it.</p></a>
        <a class="tile tone-iris" href="mailto:{{ $email }}?subject={{ rawurlencode('TinyUrls account or link help') }}"><x-sticker icon="link"/><h3>Links and account</h3><p>Help signing in, or with a link that is not behaving.</p></a>
        <a class="tile tone-mint" href="mailto:{{ $email }}?subject={{ rawurlencode('TinyUrls billing help') }}"><x-sticker icon="credit-card" tone="mint"/><h3>Payments</h3><p>Include your receipt or payment ID.</p></a>
    </div>
</x-room>
<x-ask :items="$questions" title="Quick answers" who="qr">Not covered here?</x-ask>
@endsection
