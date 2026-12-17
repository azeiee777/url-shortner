{{-- Email apps ignore most modern CSS: layout is tables, styles are inline, and every colour is set on both text and background.
     Pictures travel inside the message, because the host answers some automated image requests with a redirect.
     Artwork: resources/brand/welcome-email.html, rendered by scripts/render-welcome.mjs and .py. --}}
@php
    $font = "font-family:'Host Grotesk',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";
    $mono = "font-family:'Geist Mono',ui-monospace,SFMono-Regular,Menlo,Consolas,monospace";
    $h2 = "margin:0;$font;font-size:30px;line-height:1.1;font-weight:600;letter-spacing:-.035em";
    $text = "margin:0;$font;font-size:17px;line-height:1.55;letter-spacing:-.005em";
    $picture = fn (string $file) => $message->embed(resource_path("mail/$file"));
    $jobs = [
        ['qr.png', 'left', '#ffd9cf', '100 links in one paste', 'Drop in your whole product list. Get 100 short links back, ready to export.'],
        ['shield.png', 'right', '#c9f2de', 'Links that lock, or end on time', 'Put a password on a price list. Close an offer at midnight while you sleep.'],
        ['share.png', 'left', '#ffe6b0', 'Know which post did the work', 'Label each link by campaign and see if it was the story, the poster or the WhatsApp message.'],
        ['chart.png', 'right', '#e3dcff', 'This season against the last', "Free remembers {$freeDays} days of clicks. Pro remembers {$pro['analytics_days']}, and lets you download them."],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="format-detection" content="telephone=no,date=no,address=no,email=no,url=no">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<title>Welcome to TinyUrls</title>
<!--[if mso]><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
{{-- Separate blocks: an app that rejects one of these still keeps the others. --}}
<style>
body{margin:0;padding:0;width:100%;-webkit-text-size-adjust:100%}
img{border:0;display:block}
a{text-decoration:none}
@media (max-width:520px){
.side{padding-left:24px!important;padding-right:24px!important}
.h1{font-size:36px!important}
.h2{font-size:27px!important}
.buddy,.stand{width:88px!important}
.buddy{height:88px!important}
.price{font-size:64px!important}
.button a{display:block!important}
.button{width:100%!important}
}
@media (max-width:350px){
.buddy,.stand{width:66px!important}
.buddy{height:66px!important}
}
</style>
<style>
@media (prefers-color-scheme:dark){
.page{background:#0f0d16!important}
.card{background:#1d1a29!important}
.ink{color:#f5f4fa!important}
.soft{color:#b9b6c8!important}
.link{color:#b3a5ff!important}
.night{background:#2b2352!important}
}
</style>
<style>
@@font-face{font-family:'Host Grotesk';src:url('{{ $urls['site'] }}/fonts/host-grotesk.woff2') format('woff2');font-weight:300 800}
@@font-face{font-family:'Geist Mono';src:url('{{ $urls['site'] }}/fonts/geist-mono.woff2') format('woff2');font-weight:100 900}
</style>
</head>
<body class="page" style="margin:0;padding:0;background:#f1f0f7">
<div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#f1f0f7">Links go wrong after you share them. Here is how to fix one without printing anything again.{!! str_repeat('&#8199;&#847; ', 60) !!}</div>
<table role="presentation" class="page" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f1f0f7"><tr><td align="center" style="padding:26px 10px 40px">
<!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;margin:0 auto">

    <tr><td style="padding:0 14px 18px">
        <a href="{{ $urls['site'] }}" class="ink" style="text-decoration:none;{{ $font }};font-size:21px;font-weight:600;letter-spacing:-.035em;color:#101014"><img src="{{ $message->embed(public_path('images/apple-touch-icon.png')) }}" width="32" height="32" alt="" style="display:inline-block;vertical-align:middle;border-radius:9px;margin-right:9px"><span style="vertical-align:middle">TinyUrls</span></a>
    </td></tr>

    {{-- Welcome --}}
    <tr><td class="card" style="background:#ffffff;border-radius:26px;overflow:hidden">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
            <tr><td><img src="{{ $picture('welcome.gif') }}" width="600" alt="Five small characters standing on a link that reads tinyurls.in/welcome" style="width:100%;height:auto;border-radius:26px 26px 0 0;background:#d8ceff;{{ $font }};font-size:15px;color:#4c4b58"></td></tr>
            <tr><td class="side" style="padding:34px 44px 40px">
                <h1 class="ink h1" style="margin:0;{{ $font }};font-size:44px;line-height:1.02;font-weight:600;letter-spacing:-.05em;color:#101014">{{ $name ? "You're in, $name." : "You're in." }}<br>Meet your crew.</h1>
                <p class="soft" style="{{ $text }};padding-top:16px;color:#4c4b58">These five work on every link you make. They shorten it, check it for scams, draw its QR code, help you share it and count the clicks. All free, with no monthly limit on links you make by hand.</p>
                @if($savedLinks)<p class="soft" style="{{ $text }};padding-top:12px;color:#4c4b58">{{ $savedLinks === 1 ? 'The link you made earlier is saved to your account, and it no longer expires.' : "The $savedLinks links you made earlier are saved to your account, and they no longer expire." }}</p>@endif
                <table role="presentation" class="button" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px"><tr><td bgcolor="#5a3ff0" style="border-radius:14px;background:#5a3ff0;text-align:center"><a href="{{ $urls['start'] }}" style="text-decoration:none;display:inline-block;padding:16px 26px;{{ $font }};font-size:17px;font-weight:600;letter-spacing:-.015em;color:#ffffff">{{ $savedLinks ? 'Make another link' : 'Make my first link' }}</a></td></tr></table>
            </td></tr>
        </table>
    </td></tr>
    <tr><td height="14" style="font-size:0;line-height:14px">&nbsp;</td></tr>

    {{-- The reason to care about Pro --}}
    <tr><td bgcolor="#5a3ff0" class="side" style="background:#5a3ff0;border-radius:26px;padding:42px 44px 40px">
        <h2 class="h2" style="{{ $h2 }};color:#ffffff">You print 500 flyers.<br>Then the page moves.</h2>
        <p style="{{ $text }};padding-top:16px;color:#e6e0ff">On Free, every QR code on those flyers now opens the wrong page. On Pro, you change where the link goes, and all 500 work again.</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:26px;background:#ffffff;border-radius:20px"><tr>
            <td class="stand" width="112" valign="bottom" style="padding:14px 0 0 14px"><img class="buddy" src="{{ $picture('link.png') }}" width="112" height="112" alt=""></td>
            <td valign="middle" style="padding:22px 18px 22px 16px">
                {{-- No full address here: mail apps would turn it into a link to a page that does not exist. --}}
                <p style="margin:0;{{ $mono }};font-size:18px;line-height:1.3;font-weight:600;letter-spacing:-.03em;white-space:nowrap;color:#101014">/diwali-offer</p>
                <p style="margin:0;padding:3px 0 9px;{{ $font }};font-size:15px;line-height:1.4;color:#656472">now opens</p>
                <span style="display:inline-block;margin:0 4px 6px 0;padding:7px 11px;border-radius:9px;white-space:nowrap;background:#fdebe9;{{ $mono }};font-size:15px;line-height:1.2;letter-spacing:-.03em;color:#a3281f;text-decoration:line-through">/old-prices</span>
                <span style="display:inline-block;margin:0 0 6px;padding:7px 11px;border-radius:9px;white-space:nowrap;background:#d3f5e5;{{ $mono }};font-size:15px;line-height:1.2;font-weight:600;letter-spacing:-.03em;color:#08664a">/new-prices</span>
            </td>
        </tr></table>
        <p style="{{ $text }};padding-top:18px;color:#ffffff;font-weight:600">Same link. Same printed code. New page.</p>
        <table role="presentation" class="button" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px"><tr><td bgcolor="#ffffff" style="border-radius:14px;background:#ffffff;text-align:center"><a href="{{ $urls[$offer ? 'lifetime' : 'pricing'] }}" style="text-decoration:none;display:inline-block;padding:16px 26px;{{ $font }};font-size:17px;font-weight:600;letter-spacing:-.015em;color:#4329d0">Get link editing with Pro</a></td></tr></table>
    </td></tr>
    <tr><td height="14" style="font-size:0;line-height:14px">&nbsp;</td></tr>

    {{-- What else Pro does --}}
    <tr><td class="side" style="padding:36px 44px 24px"><h2 class="ink h2" style="{{ $h2 }};color:#101014">Four more jobs Pro does</h2></td></tr>
    @foreach($jobs as [$file, $side, $tone, $title, $copy])
    <tr><td bgcolor="{{ $tone }}" style="background:{{ $tone }};border-radius:22px">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
            @if($side === 'left')<td class="stand" width="116" valign="bottom" style="padding:18px 0 0 18px"><img class="buddy" src="{{ $picture($file) }}" width="116" height="116" alt=""></td>@endif
            <td valign="middle" style="padding:24px 22px">
                <h3 style="margin:0;{{ $font }};font-size:21px;line-height:1.15;font-weight:600;letter-spacing:-.03em;color:#101014">{{ $title }}</h3>
                <p style="margin:0;padding-top:7px;{{ $font }};font-size:16px;line-height:1.5;color:#3d3b49">{{ $copy }}</p>
            </td>
            @if($side === 'right')<td class="stand" width="116" valign="bottom" style="padding:18px 18px 0 0"><img class="buddy" src="{{ $picture($file) }}" width="116" height="116" alt=""></td>@endif
        </tr></table>
    </td></tr>
    <tr><td height="10" style="font-size:0;line-height:10px">&nbsp;</td></tr>
    @endforeach
    <tr><td class="side" style="padding:12px 44px 32px"><p class="soft" style="{{ $text }};color:#4c4b58">You also lose the ads while you are signed in, and your own software can make {{ number_format($pro['api_monthly_limit']) }} links a month through the API.</p></td></tr>

    {{-- The offer --}}
    <tr><td bgcolor="#15131f" class="side night" style="background:#15131f;border-radius:26px;padding:44px 44px 42px">
        @if($offer)
        <span style="display:inline-block;padding:7px 13px;border-radius:99px;background:#ffb31a;{{ $font }};font-size:15px;line-height:1.2;font-weight:600;letter-spacing:-.01em;color:#15131f">First {{ number_format($offer['places']) }} customers only</span>
        <p class="price" style="margin:0;padding-top:20px;{{ $font }};font-size:84px;line-height:.95;font-weight:600;letter-spacing:-.06em;color:#ffffff">${{ $offer['price'] }} <span style="font-size:30px;letter-spacing:-.035em;color:#b5b0cf">once</span></p>
        <h2 class="h2" style="{{ $h2 }};padding-top:14px;color:#ffffff">Pro for the life of your account</h2>
        <p style="{{ $text }};padding-top:14px;color:#cfcae4">The monthly plan costs ${{ $pro['monthly'] }}, so this pays for itself in {{ $months }} months. You keep every Pro tool and never get another bill. No renewal. Nothing to cancel.</p>
        <p style="{{ $text }};padding-top:12px;color:#cfcae4">@if($offer['left'] < $offer['places']){{ $offer['left'] === 1 ? 'One place was left when we sent this.' : number_format($offer['left']) . ' places were left when we sent this.' }} @endif{{ 'When all ' . number_format($offer['places']) . ' are taken, this price ends.' }}</p>
        <table role="presentation" class="button" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px"><tr><td bgcolor="#ffb31a" style="border-radius:14px;background:#ffb31a;text-align:center"><a href="{{ $urls['lifetime'] }}" style="text-decoration:none;display:inline-block;padding:18px 30px;{{ $font }};font-size:18px;font-weight:600;letter-spacing:-.02em;color:#15131f">Get lifetime Pro for ${{ $offer['price'] }}</a></td></tr></table>
        <p style="margin:0;padding-top:18px;{{ $font }};font-size:15px;line-height:1.55;color:#b5b0cf">In India you can pay in rupees with UPI. @if($monthlyOpen)Prefer monthly? <a href="{{ $urls['pricing'] }}#monthly" style="color:#ffffff;text-decoration:underline">Pro is ${{ $pro['monthly'] }} a month</a>, and you can stop renewal any time. @endif{{ 'Prices are before tax.' }}</p>
        @else
        <p class="price" style="margin:0;{{ $font }};font-size:84px;line-height:.95;font-weight:600;letter-spacing:-.06em;color:#ffffff">${{ $pro['monthly'] }} <span style="font-size:30px;letter-spacing:-.035em;color:#b5b0cf">a month</span></p>
        <h2 class="h2" style="{{ $h2 }};padding-top:14px;color:#ffffff">Every Pro tool, one small price</h2>
        <p style="{{ $text }};padding-top:14px;color:#cfcae4">Less than one reprint. Stop renewal any time and Pro stays on until the end of the month you paid for. Your links keep working either way.</p>
        <table role="presentation" class="button" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px"><tr><td bgcolor="#ffb31a" style="border-radius:14px;background:#ffb31a;text-align:center"><a href="{{ $urls['pricing'] }}{{ $monthlyOpen ? '#monthly' : '' }}" style="text-decoration:none;display:inline-block;padding:18px 30px;{{ $font }};font-size:18px;font-weight:600;letter-spacing:-.02em;color:#15131f">{{ $monthlyOpen ? "Get Pro for \${$pro['monthly']} a month" : 'Compare Free and Pro' }}</a></td></tr></table>
        <p style="margin:0;padding-top:18px;{{ $font }};font-size:15px;line-height:1.55;color:#b5b0cf">The price is before tax.</p>
        @endif
    </td></tr>

    {{-- Sign-off --}}
    <tr><td class="side" style="padding:36px 44px 8px">
        <p class="ink" style="{{ $text }};color:#101014"><strong style="font-weight:600">P.S.</strong> Not ready? Stay on Free as long as you like. Your links keep working either way. And if a flyer, a menu or a bio link ever points to the wrong place, you know where the fix is.</p>
        <p class="soft" style="{{ $text }};padding-top:14px;color:#4c4b58">Stuck on something? Reply to this email.<br>The TinyUrls team</p>
    </td></tr>
    <tr><td class="side" style="padding:26px 44px 0">
        <p class="soft" style="margin:0;{{ $font }};font-size:13px;line-height:1.65;color:#656472">You got this once because you created a TinyUrls account. TinyUrls is made by {{ config('brand.company') }}, {{ config('brand.street') }}, {{ config('brand.city') }}, {{ config('brand.region') }}, India.<br><a class="link" href="{{ $urls['pricing'] }}" style="color:#4329d0;text-decoration:underline">Pricing</a> &nbsp; <a class="link" href="{{ $urls['refunds'] }}" style="color:#4329d0;text-decoration:underline">Refunds</a> &nbsp; <a class="link" href="{{ $urls['privacy'] }}" style="color:#4329d0;text-decoration:underline">Privacy</a> &nbsp; <a class="link" href="{{ $urls['terms'] }}" style="color:#4329d0;text-decoration:underline">Terms</a></p>
    </td></tr>
</table>
<!--[if mso]></td></tr></table><![endif]-->
</td></tr></table>
</body>
</html>
