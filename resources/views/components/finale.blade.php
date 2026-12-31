@props(['title' => 'Got a long link open right now?', 'lead' => 'Paste it in. Your short link and its QR code are ready in seconds.', 'href' => null, 'label' => 'Shorten it'])
<section class="room ink finale"><div class="container">
    <h2>{{ $title }}</h2><p>{{ $lead }}</p><a class="btn lg" href="{{ $href ?? route('home') . '#guest-url' }}">{{ $label }} <x-icon name="arrow-right"/></a>
    <div class="cast" aria-hidden="true">@foreach(['link', 'shield', 'qr', 'share', 'chart'] as $who)<x-buddy :who="$who"/>@endforeach</div>
</div></section>
