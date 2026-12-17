{{-- Shared by every link card on the page. Filled in by ui.js. --}}
<dialog class="dialog" id="qr-dialog" aria-labelledby="qr-dialog-title"><div class="stack">
    <div class="dialog-head"><h2 id="qr-dialog-title">QR code</h2><form method="dialog"><button class="icon-btn" aria-label="Close"><x-icon name="x"/></button></form></div>
    <div class="dialog-qr" data-qr-stage></div>
    <p class="mono small muted center break" data-qr-text></p>
    <div class="row" style="--gap:8px"><button type="button" class="btn grow" data-qr-save="png"><x-icon name="download"/> Download PNG</button><button type="button" class="btn quiet" data-qr-save="svg">SVG</button></div>
    <a class="text-link small" href="{{ route('tools.qr-code') }}" data-qr-design>Add colours and a logo <x-icon name="arrow-right"/></a>
</div></dialog>
<dialog class="dialog" id="share-dialog" aria-labelledby="share-dialog-title"><div class="stack">
    <div class="dialog-head"><h2 id="share-dialog-title">Share this link</h2><form method="dialog"><button class="icon-btn" aria-label="Close"><x-icon name="x"/></button></form></div>
    <div class="share-grid">
        @foreach(['whatsapp' => ['WhatsApp', 'brand-whatsapp', 'https://wa.me/?text='], 'telegram' => ['Telegram', 'brand-telegram', 'https://t.me/share/url?url='], 'x' => ['X', 'brand-x-twitter', 'https://x.com/intent/post?url='], 'facebook' => ['Facebook', 'brand-facebook-f', 'https://www.facebook.com/sharer/sharer.php?u='], 'linkedin' => ['LinkedIn', 'brand-linkedin-in', 'https://www.linkedin.com/sharing/share-offsite/?url='], 'email' => ['Email', 'mail', 'mailto:?body=']] as [$label, $icon, $target])
            <a href="#" data-share-target="{{ $target }}" target="_blank" rel="noopener noreferrer"><x-icon :name="$icon"/>{{ $label }}</a>
        @endforeach
    </div>
    <button type="button" class="btn quiet" data-share-native hidden><x-icon name="smartphone"/> More apps on this device</button>
    <div class="input-group"><input class="input mono" data-share-text readonly aria-label="Short link"><button type="button" class="icon-btn" data-copy="" aria-label="Copy link"><x-icon name="copy"/></button></div>
</div></dialog>
