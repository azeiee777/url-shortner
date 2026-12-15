@php
    $tiles = [
        ['tools.qr-code', 'qr-code', 'ink', 'QR code generator', 'Colours, shapes and a logo. Download PNG or print-ready SVG.'],
        ['tools.whatsapp-qr', 'message-circle', 'mint', 'WhatsApp link and QR', 'Let customers start a chat with one tap or one scan.'],
        ['tools.utm-builder', 'tag', 'marigold', 'UTM builder', 'Tag campaign links so analytics knows where visits came from.'],
        ['tools.campaign-links', 'megaphone', 'coral', 'Campaign links', 'Give each placement its own link and see which one works.'],
        ['celebration.index', 'party-popper', 'iris', 'Celebration pages', 'Turn an exam result or milestone into a page worth sharing.'],
    ];
@endphp
<div class="tiles tool-grid">
    @foreach($tiles as [$route, $icon, $tone, $label, $copy])
        @unless(request()->routeIs($route))<a class="tile" href="{{ route($route) }}"><x-sticker :icon="$icon" :tone="$tone"/><h3>{{ $label }}</h3><p>{{ $copy }}</p></a>@endunless
    @endforeach
</div>
