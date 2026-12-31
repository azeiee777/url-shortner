<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>Someone answered your card</title></head>
<body style="margin:0;padding:0;background:#f1f0f6;color:#15131f;font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f0f6"><tr><td align="center" style="padding:28px 14px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px">
<tr><td align="center" style="padding:44px 28px 40px;border-radius:26px;background:{{ $look['paper'] }};color:{{ $look['ink'] }}">
<p style="margin:0;font-size:76px;line-height:1.15">{{ $emoji }}</p>
<h1 style="margin:16px 0 0;font-family:Georgia,'Times New Roman',serif;font-size:31px;line-height:1.2;font-weight:700;color:{{ $look['accent'] }}">Someone sent you {{ $said }}</h1>
<p style="margin:12px 0 0;font-size:17px;line-height:1.55">They opened your card for {{ $to }}@if($note) and wrote back:@elseif($hasNote) and wrote you a few words.@else and answered it.@endif</p>
@if($note)<p style="margin:20px 0 0;padding:18px 20px;border-radius:16px;background:#ffffff;color:#15131f;font-size:18px;line-height:1.5">{{ $note }}</p>@endif
<p style="margin:28px 0 0"><a href="{{ $url }}" style="display:inline-block;padding:15px 28px;border-radius:99px;background:{{ $look['accent'] }};color:{{ $look['paper'] }};font-size:17px;font-weight:600;text-decoration:none">{{ $hasNote ? 'Read their answer' : 'See their answer' }}</a></p>
</td></tr>
<tr><td align="center" style="padding:22px 20px;color:#5a5868;font-size:14px;line-height:1.6">You get this because you made a card on <a href="{{ $site }}" style="color:#5a5868">TinyUrls</a>. <a href="{{ $stop }}" style="color:#5a5868">Stop emails about this card</a></td></tr>
</table></td></tr></table></body></html>
