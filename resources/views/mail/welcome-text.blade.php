{!! $name ? "You're in, $name." : "You're in." !!}

Your free account is ready. Every link you make is shortened, checked for scams, given a QR code and counted. There is no monthly limit on links you make by hand.
@if($savedLinks)

{{ $savedLinks === 1 ? 'The link you made earlier is saved to your account, and it no longer expires.' : "The $savedLinks links you made earlier are saved to your account, and they no longer expire." }}
@endif

{{ $savedLinks ? 'Make another link' : 'Make your first link' }}:
{!! $urls['start'] !!}


YOU PRINT 500 FLYERS. THEN THE PAGE MOVES.

On Free, every QR code on those flyers now opens the wrong page. On Pro, you change where the link goes, and all 500 work again. Same link. Same printed code. New page.

Pro also gives you:
- 100 links in one paste, ready to export
- Passwords and end dates on any link
- Campaign labels, so you know which post did the work
- {{ $pro['analytics_days'] }} days of click history instead of {{ $freeDays }}
- No ads while you are signed in
- {{ number_format($pro['api_monthly_limit']) }} links a month through the API


@if($offer)
${{ $offer['price'] }} ONCE. PRO FOR THE LIFE OF YOUR ACCOUNT.

For the first {{ number_format($offer['places']) }} customers only. The monthly plan costs ${{ $pro['monthly'] }}, so this pays for itself in {{ $months }} months. No renewal. Nothing to cancel.
@if($offer['left'] < $offer['places'])
Places left when we sent this: {{ number_format($offer['left']) }}
@endif

Get lifetime Pro for ${{ $offer['price'] }}:
{!! $urls['lifetime'] !!}

In India you can pay in rupees with UPI. Prices are before tax.
@else
EVERY PRO TOOL FOR ${{ $pro['monthly'] }} A MONTH.

Stop renewal any time. Your links keep working either way. The price is before tax.

{!! $urls['pricing'] !!}
@endif


P.S. Not ready? Stay on Free as long as you like. Your links keep working either way.

Stuck on something? Reply to this email.
The TinyUrls team

--
You got this once because you created a TinyUrls account.
TinyUrls is made by {{ config('brand.company') }}, {{ config('brand.street') }}, {{ config('brand.city') }}, {{ config('brand.region') }}, India.
Privacy: {!! $urls['privacy'] !!}
