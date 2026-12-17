@extends('layouts.master', ['suppressAds' => true])
@section('title', 'Pricing: Free Links, or Pro from $2 a Month | TinyUrls')
@section('meta_description', 'Use TinyUrls free, or get Pro for $2 a month or $10 once while founding places last. Pro adds link editing, passwords, expiry dates, bulk tools, API and no ads.')
@php
    $free = config('plans.tiers.free');
    $pro = config('plans.tiers.pro');
    $isPaid = auth()->user()?->isPro() ?? false;
    $unavailable = collect(config('plans.billable_intervals', []))->contains(fn ($interval) => !(bool) data_get($checkoutAvailability ?? [], "pro.$interval", false));
    $places = fn (string $interval) => ($offerStatus[$interval]['known'] ?? false) ? 'the first ' . number_format($offerStatus[$interval]['capacity']) . ' customers' : 'a limited number of customers';
    $options = [
        'monthly' => ['name' => 'Pro Monthly', 'price' => $pro['monthly'], 'suffix' => '/ month', 'note' => 'Founding price for ' . $places('monthly') . '. Cancel renewal any time.', 'button' => 'Choose monthly Pro'],
        'lifetime' => ['name' => 'Pro Lifetime', 'price' => $pro['lifetime'], 'suffix' => 'one time', 'note' => 'Founding price for ' . $places('lifetime') . '. One payment, no renewal.', 'button' => 'Choose lifetime Pro'],
    ];
    $questions = [
        ['question' => 'Can I keep using TinyUrls free?', 'answer' => 'Yes. Short links, custom names, QR codes and 30 days of analytics stay free. Free pages show ads and have fair-use limits.'],
        ['question' => 'What does lifetime include?', 'answer' => 'The same tools as monthly Pro on one account, for a single $' . $pro['lifetime'] . ' payment. It does not renew. The price is for ' . $places('lifetime') . '.'],
        ['question' => 'What happens when the founding places run out?', 'answer' => 'We will revise the price. We have not set or announced a future price. Plans already bought stay as they were at checkout.'],
        ['question' => 'What happens to my links if I cancel?', 'answer' => 'They keep working. Pro continues to the end of the period you paid for, then your account becomes Free. Passwords and end dates you set still apply, and you can remove them at any time.'],
        ['question' => 'Who sees no ads on Pro?', 'answer' => 'You do, on every TinyUrls page while you are signed in. Link preview pages never show ads to anyone.'],
        ['question' => 'How do payments and refunds work?', 'html' => 'Dodo Payments handles checkout and receipts. Read our <a href="' . e(route('refunds')) . '">cancellation and refund page</a> for how to ask for a refund.'],
    ];
@endphp
@section('content')
<x-page-hero class="with-tool" :who="['link', 'chart']" title="Free forever. Pro when links are part of your work." lead="Prices are in US dollars before tax. Pricing will be revised after these spots are filled.">
    <x-slot:below><div class="container">
        <div class="stack" style="--gap:14px;margin-bottom:14px"><x-flash/>@if($errors->any())<x-notice tone="bad">{{ $errors->first() }}</x-notice>@endif @if($unavailable)<x-notice tone="warn">Paid checkout is coming soon. Free links work as normal.</x-notice>@endif</div>
        <div class="pricing-grid">
        <article class="plan-card"><h2>{{ $free['name'] }}</h2><p class="plan-price">$0 <small>forever</small></p><p class="muted">No card. Ads help pay for it.</p><a class="btn quiet block" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Open your links' : 'Start free' }}</a><ul class="ticks">@foreach($free['features'] as $feature)<li><x-icon name="check"/><span>{{ $feature }}</span></li>@endforeach</ul></article>
        @foreach($options as $interval => $option)
            @php($offer = $offerStatus[$interval] ?? ['known' => false, 'checkout_available' => false, 'sold_out' => false])
            @php($available = (bool) data_get($checkoutAvailability ?? [], "pro.$interval", false) && $offer['checkout_available'])
            <article id="{{ $interval }}" class="plan-card {{ $interval === 'lifetime' ? 'featured' : '' }}"><h2>{{ $option['name'] }}</h2><p class="plan-price">${{ $option['price'] }} <small>{{ $option['suffix'] }}</small></p><p class="muted">{{ $option['note'] }}</p>
                @include('components.founding-offer-meter', ['offer' => $offer])
                @if($isPaid)<a class="btn quiet block" href="{{ route('billing.manage') }}">Manage your plan</a>
                @elseif($offer['sold_out'])<button class="btn block" type="button" disabled>Founding offer filled</button><p class="small muted">Pricing will be revised. Free stays available.</p>
                @elseif($offer['known'] && !$offer['checkout_available'])<button class="btn block" type="button" disabled>Check back for an opening</button><p class="small muted">Remaining spots are held in active checkouts.</p>
                @elseif(!$available)<button class="btn block" type="button" disabled>Coming soon</button><p class="small muted">Paid checkout is temporarily unavailable. Please try again later.</p>
                @elseif(auth()->check())<form method="POST" action="{{ route('billing.checkout') }}">@csrf<input type="hidden" name="plan" value="pro"><input type="hidden" name="interval" value="{{ $interval }}"><button class="btn {{ $interval === 'lifetime' ? '' : 'iris' }} block" type="submit" data-busy="Opening checkout…"><span>{{ $option['button'] }}</span></button></form>
                @else<a class="btn {{ $interval === 'lifetime' ? '' : 'iris' }} block" href="{{ route('login', ['from' => 'pricing']) }}">{{ $option['button'] }}</a>@endif
                <ul class="ticks">@foreach($pro['features'] as $feature)<li><x-icon name="check"/><span>{{ $feature }}</span></li>@endforeach</ul>
            </article>
        @endforeach
    </div>
        <p class="small center" style="margin-top:18px">A founding place is yours once payment succeeds; an open checkout holds one for a while. Customers in India can pay for lifetime in INR with UPI.</p>
    </div></x-slot:below>
</x-page-hero>
<x-room tone="white" title="Compare plans" lead="Pro adds control after you share, more volume, and no ads.">
    <div class="card" style="padding:6px 10px"><div class="table-wrap"><table class="table compare"><thead><tr><th scope="col">What you get</th><th scope="col">Free</th><th scope="col">Pro</th></tr></thead><tbody>
        @foreach([
            ['Short links with custom names', 'Unlimited*', 'Unlimited*'], ['QR code designer', true, true], ['Link previews and scam checks', true, true],
            ['Analytics history', $free['analytics_days'] . ' days', $pro['analytics_days'] . ' days'], ['Ads while signed in', 'Yes', 'None'],
            ['Edit where a link goes', false, true], ['Passwords and end dates', false, true], ['Campaign labels and UTM tags', false, true], ['CSV export', false, true],
            ['Bulk creation', false, $pro['bulk_limit'] . ' at a time'], ['API', false, number_format($pro['api_monthly_limit']) . ' links a month'],
        ] as [$label, $inFree, $inPro])
            <tr><th scope="row">{{ $label }}</th>@foreach([$inFree, $inPro] as $value)<td>@if($value === true)<x-icon name="check" label="Included" style="color:var(--good)"/>@elseif($value === false)<x-icon name="x" label="Not included" style="color:#8a8896"/>@else{{ $value }}@endif</td>@endforeach</tr>
        @endforeach
    </tbody></table></div></div>
    <p class="small faint" style="margin-top:14px">*No monthly limit on links made by hand. Rate limits protect everyone from abuse.</p>
</x-room>
<x-ask :items="$questions" title="Before you choose" tone="marigold" who="shield"/>
<x-finale title="Try it before you decide" lead="Make a short link without an account. Upgrade only if you need more."/>
@endsection
