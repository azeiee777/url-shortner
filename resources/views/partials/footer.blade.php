@php
    $columns = [
        'Free tools' => ['home' => 'URL shortener', 'tools.qr-code' => 'QR code generator', 'tools.whatsapp-qr' => 'WhatsApp link and QR', 'tools.utm-builder' => 'UTM builder', 'tools.campaign-links' => 'Campaign links', 'cards.index' => 'Greeting cards', 'celebration.index' => 'Celebration pages'],
        'Company' => ['about' => 'About TinyUrls', 'pricing' => 'Plans and pricing', 'contact' => 'Contact and support', 'report' => 'Report a link'],
        'Legal' => ['privacy' => 'Privacy policy', 'terms' => 'Terms of service', 'refunds' => 'Cancellations and refunds'],
    ];
@endphp
<footer class="site-footer">
    <div class="footer-card"><div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><x-icon name="link-2"/></span> TinyUrls</a>
                <p>Short links and QR codes that show people where they lead before they open.</p>
                <a href="mailto:{{ config('brand.support_email') }}">{{ config('brand.support_email') }}</a>
            </div>
            @foreach($columns as $heading => $links)
                <div><h2>{{ $heading }}</h2><ul>@foreach($links as $route => $label)<li><a href="{{ route($route) }}">{{ $label }}</a></li>@endforeach</ul></div>
            @endforeach
            <div><h2>Popular guides</h2><ul>@foreach(\App\Support\Guides::all()->take(6) as $guide)<li><a href="{{ route('guides.show', $guide['slug']) }}">{{ $guide['short'] ?? $guide['title'] }}</a></li>@endforeach</ul></div>
        </div>
        <p class="footer-legal"><span>© {{ date('Y') }} TinyUrls, a product of {{ config('brand.company') }}</span><span>{{ config('brand.street') }}, {{ config('brand.city') }}, India</span></p>
    </div></div>
</footer>
