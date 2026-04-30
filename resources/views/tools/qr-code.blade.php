@extends('layouts.master')

@section('title', 'Free QR Code Generator — Custom Colors, Logo & Size | TinyUrls.in')
@section('meta_description', 'Generate a free, fully customizable QR code from any URL. Change colors, add your logo, choose size, and download as PNG — no sign-up required. Best QR code maker in India.')
@section('meta_keywords', 'free qr code generator, custom qr code, colored qr code, qr code with logo, qr code generator online, url to qr code, qr code maker free, qr code download png, qr code india, qr code no signup, branded qr code, custom color qr code, qr code generator 2024 2025')
@section('og_title', 'Free Custom QR Code Generator — TinyUrls.in')
@section('og_description', 'Create a fully customized QR code — change colors, add a center logo, pick size, download PNG. 100% free, no sign-up.')
@section('canonical', 'https://tinyurls.in/tools/qr-code')

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Free Custom QR Code Generator",
    "description": "Generate customizable QR codes — colors, logo, size. Free, no sign-up.",
    "url": "https://tinyurls.in/tools/qr-code",
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home",              "item": "https://tinyurls.in/" },
            { "@type": "ListItem", "position": 2, "name": "QR Code Generator", "item": "https://tinyurls.in/tools/qr-code" }
        ]
    }
}
</script>
@endsection

@section('styles')
<style>
/* ─── HERO ─────────────────────────────────────────────── */
.qr-hero {
    background: #07070F; padding: 64px 0 56px;
    position: relative; overflow: hidden;
}
.qr-hero::before {
    content:''; position:absolute; inset:0;
    background-image: radial-gradient(rgba(255,255,255,0.055) 1px, transparent 1px);
    background-size: 28px 28px; pointer-events:none;
}
.qr-orb {
    position:absolute; border-radius:50%;
    filter:blur(80px); pointer-events:none;
}
.qr-orb-1 { width:400px; height:400px; background:radial-gradient(circle,rgba(79,70,229,.35) 0%,transparent 70%); top:-120px; right:-80px; animation:float 10s ease-in-out infinite; }
.qr-orb-2 { width:280px; height:280px; background:radial-gradient(circle,rgba(124,58,237,.25) 0%,transparent 70%); bottom:-60px; left:-60px; animation:float 13s ease-in-out infinite; animation-delay:-5s; }

.qr-hero-badge {
    display:inline-flex; align-items:center; gap:7px;
    background:rgba(79,70,229,.15); border:1px solid rgba(129,140,248,.3);
    border-radius:50px; padding:5px 16px; color:#818CF8;
    font-size:.8rem; font-weight:700; letter-spacing:.3px; margin-bottom:18px;
}
.qr-hero-title {
    font-size:clamp(1.9rem,4vw,3rem); font-weight:800; color:#fff;
    line-height:1.18; margin-bottom:14px;
}
.qr-hero-title .hl {
    background:linear-gradient(90deg,#818CF8 0%,#C084FC 45%,#F9A8D4 100%);
    background-size:200% auto;
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
    animation:shimmer 5s linear infinite;
}
.qr-hero-sub { font-size:1rem; color:rgba(255,255,255,.52); max-width:520px; line-height:1.8; }

/* ─── BREADCRUMB ───────────────────────────────────────── */
.breadcrumb-bar { padding:12px 0; background:#fff; border-bottom:1px solid rgba(79,70,229,.08); }
.breadcrumb-bar ol { display:flex; align-items:center; gap:8px; list-style:none; margin:0; padding:0; font-size:.85rem; }
.breadcrumb-bar li a { color:#4F46E5; text-decoration:none; font-weight:600; }
.breadcrumb-bar li a:hover { text-decoration:underline; }
.breadcrumb-bar .sep { color:#ccc; }
.breadcrumb-bar .current { color:#8888aa; }

/* ─── LAYOUT ───────────────────────────────────────────── */
.qr-tool { padding:48px 0 80px; }

/* ─── CONTROL PANEL ────────────────────────────────────── */
.ctrl-card {
    background:#fff; border:1px solid #E4E4E7;
    border-radius:22px; overflow:hidden;
    box-shadow:0 4px 24px rgba(79,70,229,.07);
}
.ctrl-header {
    background:linear-gradient(135deg,#4F46E5,#7C3AED);
    padding:18px 24px; display:flex; align-items:center; gap:12px;
}
.ctrl-header-icon {
    width:42px; height:42px; background:rgba(255,255,255,.18); border-radius:11px;
    display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.1rem; flex-shrink:0;
}
.ctrl-header h1 { color:#fff; font-size:1.05rem; font-weight:700; margin:0; }
.ctrl-header p  { color:rgba(255,255,255,.65); font-size:.8rem; margin:2px 0 0; }
.ctrl-body { padding:22px 22px 24px; display:flex; flex-direction:column; gap:0; }

/* Section dividers */
.ctrl-section { margin-top:18px; padding-top:18px; border-top:1px solid #F4F4F5; }
.ctrl-section:first-child { margin-top:0; padding-top:0; border-top:none; }
.ctrl-label {
    display:flex; align-items:center; gap:6px;
    font-size:.78rem; font-weight:700; color:#52525B;
    text-transform:uppercase; letter-spacing:.4px; margin-bottom:10px;
}
.ctrl-label i { color:#7C3AED; font-size:.82rem; }

/* URL input */
.url-input-wrap { position:relative; }
.url-input-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#7C3AED; font-size:.9rem; pointer-events:none; z-index:2; }
.url-input-status { position:absolute; right:12px; top:50%; transform:translateY(-50%); font-size:.85rem; z-index:2; }
.url-input {
    width:100%; padding:13px 40px 13px 42px;
    border:1.5px solid #E4E4E7; border-radius:12px;
    font-size:.93rem; font-family:'Plus Jakarta Sans',sans-serif; color:#09090B;
    background:#FAFAFA; outline:none; transition:all .2s;
}
.url-input:focus { border-color:#4F46E5; background:#fff; box-shadow:0 0 0 3.5px rgba(79,70,229,.1); }
.url-input.valid   { border-color:#22C55E; }
.url-input.invalid { border-color:#F43F5E; }
.url-error-msg { margin-top:6px; font-size:.78rem; color:#9F1239; display:none; }
.url-error-msg.show { display:block; }

/* Size picker */
.size-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; }
.size-opt {
    border:1.5px solid #E4E4E7; border-radius:11px;
    background:#FAFAFA; padding:10px 8px; cursor:pointer; text-align:center;
    font-family:'Plus Jakarta Sans',sans-serif; transition:all .18s;
}
.size-opt:hover { border-color:#4F46E5; color:#4F46E5; background:rgba(79,70,229,.04); }
.size-opt.active { border-color:#4F46E5; background:rgba(79,70,229,.08); }
.size-opt-name { display:block; font-size:.83rem; font-weight:700; color:inherit; }
.size-opt-px   { display:block; font-size:.7rem; color:#A1A1AA; margin-top:2px; }
.size-opt.active .size-opt-name { color:#4F46E5; }

/* Color rows */
.color-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px; }
.color-field label { display:block; font-size:.74rem; font-weight:700; color:#71717A; margin-bottom:5px; }
.color-field-inner {
    display:flex; align-items:center; gap:8px;
    border:1.5px solid #E4E4E7; border-radius:10px; padding:7px 10px;
    background:#FAFAFA; transition:border-color .18s;
}
.color-field-inner:focus-within { border-color:#4F46E5; background:#fff; }
.color-swatch-btn {
    width:28px; height:28px; border-radius:7px;
    border:2px solid rgba(0,0,0,.1); flex-shrink:0;
    padding:0; cursor:pointer; overflow:hidden; position:relative;
}
.color-swatch-btn input[type=color] {
    position:absolute; inset:0; width:100%; height:100%;
    opacity:0; cursor:pointer; border:none; padding:0;
}
.color-hex-input {
    flex:1; border:none; background:transparent; outline:none;
    font-family:'Plus Jakarta Sans',sans-serif; font-size:.82rem;
    font-weight:600; color:#09090B; min-width:0;
}

/* Color presets */
.preset-label { font-size:.72rem; font-weight:700; color:#A1A1AA; text-transform:uppercase; letter-spacing:.3px; margin-bottom:7px; }
.preset-grid { display:flex; flex-wrap:wrap; gap:6px; }
.preset-swatch {
    width:28px; height:28px; border-radius:8px;
    border:2px solid transparent; cursor:pointer;
    transition:all .18s; display:flex; align-items:center; justify-content:center;
    position:relative; overflow:hidden;
    box-shadow:0 1px 4px rgba(0,0,0,.12);
}
.preset-swatch:hover { transform:scale(1.15); box-shadow:0 3px 10px rgba(0,0,0,.2); }
.preset-swatch.active { border-color:#4F46E5; transform:scale(1.15); }
.preset-swatch-tooltip {
    position:absolute; bottom:calc(100% + 4px); left:50%; transform:translateX(-50%);
    background:#09090B; color:#fff; font-size:.65rem; font-weight:600;
    padding:3px 8px; border-radius:5px; white-space:nowrap; pointer-events:none;
    opacity:0; transition:opacity .15s;
}
.preset-swatch:hover .preset-swatch-tooltip { opacity:1; }

/* Logo grid */
.logo-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; }
.logo-opt {
    border:1.5px solid #E4E4E7; border-radius:11px; padding:10px 6px;
    cursor:pointer; text-align:center; background:#FAFAFA; transition:all .18s;
    display:flex; flex-direction:column; align-items:center; gap:5px;
}
.logo-opt:hover { border-color:#4F46E5; background:rgba(79,70,229,.04); }
.logo-opt.active { border-color:#4F46E5; background:rgba(79,70,229,.08); }
.logo-opt-icon {
    width:32px; height:32px; border-radius:8px;
    background:rgba(79,70,229,.1); color:#4F46E5;
    display:flex; align-items:center; justify-content:center;
    font-size:.9rem;
}
.logo-opt.active .logo-opt-icon { background:linear-gradient(135deg,#4F46E5,#7C3AED); color:#fff; }
.logo-opt-label { font-size:.67rem; font-weight:700; color:#52525B; }
.logo-opt.active .logo-opt-label { color:#4F46E5; }

/* Upload area */
.upload-drop {
    border:2px dashed rgba(79,70,229,.3); border-radius:12px;
    padding:16px; text-align:center; cursor:pointer; transition:all .2s;
    background:rgba(79,70,229,.03); margin-top:10px; display:none;
}
.upload-drop.visible { display:block; }
.upload-drop:hover { border-color:#4F46E5; background:rgba(79,70,229,.06); }
.upload-drop.has-file { border-color:#22C55E; background:rgba(34,197,94,.05); }
.upload-drop input[type=file] { display:none; }
.upload-drop p { font-size:.78rem; color:#71717A; margin:6px 0 0; }
.upload-drop .upload-filename { font-size:.75rem; color:#059669; font-weight:700; margin-top:4px; }

/* Generate button */
.btn-generate {
    width:100%; margin-top:20px;
    background:linear-gradient(135deg,#4F46E5,#7C3AED); color:#fff; border:none;
    border-radius:12px; padding:14px 20px; font-size:.97rem; font-weight:700;
    font-family:'Plus Jakarta Sans',sans-serif; cursor:pointer;
    display:flex; align-items:center; justify-content:center; gap:9px;
    box-shadow:0 4px 18px rgba(79,70,229,.32); transition:all .25s;
}
.btn-generate:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(79,70,229,.46); }
.btn-generate:active { transform:translateY(0); }

/* ─── PREVIEW PANEL ────────────────────────────────────── */
.preview-card {
    background:#fff; border:1px solid #E4E4E7;
    border-radius:22px; overflow:hidden;
    box-shadow:0 4px 24px rgba(79,70,229,.07);
    position:sticky; top:20px;
}
.preview-header {
    padding:16px 22px; border-bottom:1px solid #F4F4F5;
    display:flex; align-items:center; justify-content:space-between;
}
.preview-header-title { font-size:.92rem; font-weight:700; color:#09090B; display:flex; align-items:center; gap:7px; }
.preview-header-title i { color:#4F46E5; }
.status-pill {
    display:inline-flex; align-items:center; gap:5px;
    padding:3px 11px; border-radius:50px; font-size:.7rem; font-weight:700;
}
.status-pill.idle    { background:#F4F4F8; color:#A1A1AA; border:1px solid #E4E4E7; }
.status-pill.working { background:#FFF7ED; color:#C2410C; border:1px solid #FED7AA; }
.status-pill.ready   { background:#F0FDF4; color:#166534; border:1px solid #BBF7D0; }

.preview-canvas-area {
    min-height:320px; display:flex; flex-direction:column;
    align-items:center; justify-content:center; padding:28px 22px;
    position:relative;
}

/* Placeholder */
.qr-placeholder { display:flex; flex-direction:column; align-items:center; gap:14px; text-align:center; }
.qr-placeholder-box {
    width:100px; height:100px; border:2px dashed rgba(79,70,229,.25);
    border-radius:20px; background:rgba(79,70,229,.04);
    display:flex; align-items:center; justify-content:center;
    font-size:2.5rem; color:rgba(79,70,229,.25);
}
.qr-placeholder p { font-size:.85rem; color:#A1A1AA; max-width:180px; margin:0; line-height:1.55; }

/* Loading overlay */
.qr-loading-overlay {
    position:absolute; inset:0; background:rgba(255,255,255,.85);
    display:none; flex-direction:column; align-items:center; justify-content:center; gap:12px;
    border-radius:0;
}
.qr-loading-overlay.active { display:flex; }
.qr-spinner {
    width:38px; height:38px; border:3px solid rgba(79,70,229,.15);
    border-top-color:#4F46E5; border-radius:50%; animation:spin .7s linear infinite;
}
@keyframes spin { to { transform:rotate(360deg); } }

/* Canvas */
#qr-display-canvas {
    border-radius:12px; display:none;
    box-shadow:0 8px 32px rgba(0,0,0,.1);
}
#qr-display-canvas.visible { display:block; }

/* Branded short URL area */
.qr-short-url-area {
    display:none; flex-direction:column; align-items:center;
    gap:4px; margin-top:14px; width:100%; max-width:300px;
}
.qr-short-url-area.visible { display:flex; }
.qr-short-url-row {
    display:flex; align-items:center; gap:7px;
    background:#F0EDFF; border:1px solid rgba(124,58,237,.2);
    border-radius:50px; padding:6px 14px 6px 12px;
    width:100%; max-width:280px;
}
.qr-url-chip-link {
    flex:1; font-size:.78rem; font-weight:700; color:#4F46E5;
    text-decoration:none; overflow:hidden; text-overflow:ellipsis;
    white-space:nowrap; min-width:0;
}
.qr-url-chip-link:hover { text-decoration:underline; }
.chip-copy-btn {
    background:none; border:none; cursor:pointer; padding:0;
    color:#7C3AED; font-size:.78rem; flex-shrink:0;
    transition:all .18s; line-height:1;
}
.chip-copy-btn:hover { color:#4F46E5; transform:scale(1.15); }
.chip-copy-btn.copied { color:#22C55E; }
.qr-short-url-label {
    font-size:.65rem; color:#A1A1AA; margin:0;
    letter-spacing:.2px;
}

/* Actions */
.preview-actions { padding:0 22px 22px; display:flex; flex-direction:column; gap:8px; }
.btn-download-png {
    width:100%; background:linear-gradient(135deg,#4F46E5,#7C3AED); color:#fff; border:none;
    border-radius:11px; padding:13px; font-size:.9rem; font-weight:700;
    font-family:'Plus Jakarta Sans',sans-serif; cursor:pointer;
    display:flex; align-items:center; justify-content:center; gap:8px;
    transition:all .25s;
}
.btn-download-png:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(79,70,229,.4); }
.btn-download-png:disabled { opacity:.4; cursor:not-allowed; transform:none; box-shadow:none; }
.btn-shorten-link {
    width:100%; background:transparent; border:1.5px solid #E4E4E7;
    border-radius:11px; padding:11px; font-size:.85rem; font-weight:700;
    font-family:'Plus Jakarta Sans',sans-serif; color:#4F46E5; cursor:pointer;
    display:flex; align-items:center; justify-content:center; gap:8px;
    text-decoration:none; transition:all .2s;
}
.btn-shorten-link:hover { border-color:#4F46E5; background:rgba(79,70,229,.05); color:#4F46E5; }

/* Reset button */
.btn-reset {
    background:none; border:none; color:#A1A1AA; font-size:.78rem; font-weight:600;
    cursor:pointer; display:flex; align-items:center; gap:5px; padding:6px 0;
    font-family:'Plus Jakarta Sans',sans-serif; transition:color .18s;
    margin:0 auto;
}
.btn-reset:hover { color:#F43F5E; }

/* Tip card */
.tip-card {
    margin-top:14px; padding:14px 16px; background:rgba(79,70,229,.05);
    border:1px solid rgba(79,70,229,.14); border-radius:14px;
    display:flex; align-items:flex-start; gap:11px;
}
.tip-icon {
    width:32px; height:32px; background:rgba(79,70,229,.12); border-radius:8px;
    display:flex; align-items:center; justify-content:center; color:#4F46E5;
    font-size:.85rem; flex-shrink:0;
}

/* ─── FEATURES & CTA ───────────────────────────────────── */
.qr-features { padding:60px 0; background:#F9F7F2; }
.qr-feat-card {
    background:#fff; border:1px solid #E4E4E7; border-radius:16px; padding:22px;
    height:100%; text-align:center; transition:all .28s;
}
.qr-feat-card:hover { transform:translateY(-5px); box-shadow:0 12px 36px rgba(79,70,229,.1); border-color:rgba(79,70,229,.2); }
.qr-feat-icon {
    width:50px; height:50px; border-radius:13px;
    background:rgba(79,70,229,.1); color:#4F46E5;
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem; margin:0 auto 14px;
}
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<nav class="breadcrumb-bar" aria-label="Breadcrumb">
    <div class="container">
        <ol>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><span class="sep" aria-hidden="true">›</span></li>
            <li><span class="current" aria-current="page">QR Code Generator</span></li>
        </ol>
    </div>
</nav>

{{-- Hero --}}
<section class="qr-hero" aria-label="QR Code Generator">
    <div class="qr-orb qr-orb-1" aria-hidden="true"></div>
    <div class="qr-orb qr-orb-2" aria-hidden="true"></div>
    <div class="container" style="position:relative;z-index:1;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7">
                <span class="qr-hero-badge"><i class="fas fa-qrcode"></i> Free QR Code Generator</span>
                <h1 class="qr-hero-title">
                    Create a <span class="hl">Custom QR Code</span><br>from Any URL — Free
                </h1>
                <p class="qr-hero-sub mx-auto">
                    Pick your colors, add a center logo, choose size, and download a high-quality PNG — all in your browser, instantly.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Main Tool --}}
<section class="qr-tool" aria-label="QR Code customization tool">
    <div class="container">
        <div class="row g-4 justify-content-center">

            {{-- ── LEFT: Controls ── --}}
            <div class="col-lg-6 col-xl-5">
                <div class="ctrl-card">
                    <div class="ctrl-header">
                        <div class="ctrl-header-icon" aria-hidden="true"><i class="fas fa-sliders-h"></i></div>
                        <div>
                            <h1>Customise Your QR Code</h1>
                            <p>Changes preview live in real time</p>
                        </div>
                    </div>
                    <div class="ctrl-body">

                        {{-- URL --}}
                        <div class="ctrl-section">
                            <div class="ctrl-label"><i class="fas fa-link"></i> URL or Short Link</div>
                            <div class="url-input-wrap">
                                <span class="url-input-icon" aria-hidden="true"><i class="fas fa-link"></i></span>
                                <input type="url" id="qr-url" class="url-input"
                                    placeholder="https://tinyurls.in/your-link"
                                    autocomplete="off" aria-label="Enter URL for QR code">
                                <span class="url-input-status" id="url-status" aria-live="polite"></span>
                            </div>
                            <div class="url-error-msg" id="url-error" role="alert"></div>
                        </div>

                        {{-- Size --}}
                        <div class="ctrl-section">
                            <div class="ctrl-label"><i class="fas fa-expand-arrows-alt"></i> Size</div>
                            <div class="size-grid" role="group" aria-label="QR code size">
                                @foreach($sizePresets as $key => $px)
                                <button type="button" class="size-opt {{ $key === 'md' ? 'active' : '' }}"
                                    data-preset="{{ $key }}" data-px="{{ $px }}"
                                    aria-pressed="{{ $key === 'md' ? 'true' : 'false' }}">
                                    <span class="size-opt-name">{{ ucfirst($key) }}</span>
                                    <span class="size-opt-px">{{ $px }} px</span>
                                </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Colors --}}
                        <div class="ctrl-section">
                            <div class="ctrl-label"><i class="fas fa-palette"></i> Colors</div>
                            <div class="color-row">
                                {{-- Dark (foreground) --}}
                                <div class="color-field">
                                    <label for="hex-dark">Foreground</label>
                                    <div class="color-field-inner">
                                        <button class="color-swatch-btn" id="swatch-dark" style="background:#09090B;" aria-label="Pick foreground color">
                                            <input type="color" id="picker-dark" value="#09090B" tabindex="-1" aria-label="Foreground color picker">
                                        </button>
                                        <input type="text" id="hex-dark" class="color-hex-input" value="#09090B" maxlength="7" aria-label="Foreground color hex">
                                    </div>
                                </div>
                                {{-- Light (background) --}}
                                <div class="color-field">
                                    <label for="hex-light">Background</label>
                                    <div class="color-field-inner">
                                        <button class="color-swatch-btn" id="swatch-light" style="background:#FFFFFF; border-color:rgba(0,0,0,.2);" aria-label="Pick background color">
                                            <input type="color" id="picker-light" value="#FFFFFF" tabindex="-1" aria-label="Background color picker">
                                        </button>
                                        <input type="text" id="hex-light" class="color-hex-input" value="#FFFFFF" maxlength="7" aria-label="Background color hex">
                                    </div>
                                </div>
                            </div>

                            {{-- Color presets --}}
                            <p class="preset-label">Quick Presets</p>
                            <div class="preset-grid" role="group" aria-label="Color presets">
                                @php
                                $presets = [
                                    ['name'=>'Classic',  'dark'=>'#000000','light'=>'#FFFFFF'],
                                    ['name'=>'Indigo',   'dark'=>'#3730A3','light'=>'#EEF2FF'],
                                    ['name'=>'Violet',   'dark'=>'#6D28D9','light'=>'#F5F3FF'],
                                    ['name'=>'Ocean',    'dark'=>'#0369A1','light'=>'#E0F2FE'],
                                    ['name'=>'Forest',   'dark'=>'#166534','light'=>'#F0FDF4'],
                                    ['name'=>'Rose',     'dark'=>'#BE123C','light'=>'#FFF1F2'],
                                    ['name'=>'Amber',    'dark'=>'#92400E','light'=>'#FFFBEB'],
                                    ['name'=>'Midnight', 'dark'=>'#0F172A','light'=>'#F8FAFC'],
                                ];
                                @endphp
                                @foreach($presets as $preset)
                                <button type="button" class="preset-swatch"
                                    style="background:linear-gradient(135deg, {{ $preset['dark'] }} 50%, {{ $preset['light'] }} 50%);"
                                    data-dark="{{ $preset['dark'] }}" data-light="{{ $preset['light'] }}"
                                    title="{{ $preset['name'] }}" aria-label="{{ $preset['name'] }} color preset">
                                    <span class="preset-swatch-tooltip">{{ $preset['name'] }}</span>
                                </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Center Logo --}}
                        <div class="ctrl-section">
                            <div class="ctrl-label"><i class="fas fa-image"></i> Center Logo <span style="font-size:.65rem; font-weight:400; color:#A1A1AA; text-transform:none; letter-spacing:0;">(optional)</span></div>
                            <div class="logo-grid" role="group" aria-label="Center logo options">
                                <button type="button" class="logo-opt active" data-logo="none" aria-pressed="true">
                                    <div class="logo-opt-icon"><i class="fas fa-ban" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">None</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="tinyurls" aria-pressed="false">
                                    <div class="logo-opt-icon"><span style="font-weight:800; font-size:.85rem;">T</span></div>
                                    <span class="logo-opt-label">TinyUrls</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="link" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-link" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Link</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="star" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-star" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Star</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="globe" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-globe" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Globe</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="bolt" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-bolt" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Bolt</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="heart" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-heart" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Heart</span>
                                </button>
                                <button type="button" class="logo-opt" data-logo="upload" aria-pressed="false">
                                    <div class="logo-opt-icon"><i class="fas fa-upload" style="font-size:.8rem;"></i></div>
                                    <span class="logo-opt-label">Upload</span>
                                </button>
                            </div>

                            {{-- Upload drop --}}
                            <div class="upload-drop" id="upload-drop" role="button" tabindex="0" aria-label="Click to upload a logo image">
                                <input type="file" id="logo-upload" accept="image/*" aria-label="Upload logo image">
                                <i class="fas fa-cloud-upload-alt" style="font-size:1.4rem; color:rgba(79,70,229,.4);"></i>
                                <p>Click to upload or drag & drop<br><span style="font-size:.72rem;">PNG, JPG, SVG • Recommended: square</span></p>
                                <p class="upload-filename" id="upload-filename" style="display:none;"></p>
                            </div>
                        </div>

                        <button type="button" class="btn-generate" id="btn-generate">
                            <i class="fas fa-qrcode" aria-hidden="true"></i> Generate QR Code
                        </button>

                    </div>
                </div>

                {{-- Tip --}}
                <div class="tip-card" role="note">
                    <div class="tip-icon" aria-hidden="true"><i class="fas fa-lightbulb"></i></div>
                    <div>
                        <p style="font-size:.82rem; font-weight:700; color:#09090B; margin:0 0 3px;">Pro Tip — Shorten First</p>
                        <p style="font-size:.78rem; color:#52525B; margin:0; line-height:1.55;">
                            Short URLs make smaller, easier-to-scan QR codes.
                            <a href="{{ route('home') }}" style="color:#4F46E5; font-weight:700; text-decoration:none;">Shorten a URL free →</a>
                        </p>
                    </div>
                </div>
            </div>

            {{-- ── RIGHT: Preview ── --}}
            <div class="col-lg-5 col-xl-4">
                <div class="preview-card">
                    <div class="preview-header">
                        <span class="preview-header-title"><i class="fas fa-eye"></i> Live Preview</span>
                        <span class="status-pill idle" id="status-pill">
                            <i class="fas fa-clock"></i> Waiting
                        </span>
                    </div>

                    <div class="preview-canvas-area" id="preview-area">
                        <div class="qr-placeholder" id="qr-placeholder">
                            <div class="qr-placeholder-box" aria-hidden="true">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <p>Enter a URL and click <strong>Generate QR Code</strong></p>
                        </div>

                        <div class="qr-loading-overlay" id="qr-loading" aria-live="polite">
                            <div class="qr-spinner" role="status" aria-label="Generating QR code"></div>
                            <p id="loading-text" style="font-size:.83rem; color:#71717A; margin:0;">Shortening URL…</p>
                        </div>

                        <canvas id="qr-display-canvas" aria-label="Generated QR code"></canvas>

                        {{-- Branded short URL shown below the QR --}}
                        <div class="qr-short-url-area" id="qr-short-url-area">
                            <div class="qr-short-url-row">
                                <i class="fas fa-link" aria-hidden="true" style="color:#7C3AED; font-size:.75rem; flex-shrink:0;"></i>
                                <a id="qr-url-chip" href="#" target="_blank" rel="noopener noreferrer" class="qr-url-chip-link">
                                    —
                                </a>
                                <button class="chip-copy-btn" id="chip-copy-btn" title="Copy short URL" aria-label="Copy short URL">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <p class="qr-short-url-label">Powered by <strong>TinyUrls.in</strong></p>
                        </div>
                    </div>

                    <div class="preview-actions">
                        <button class="btn-download-png" id="btn-download" disabled aria-label="Download QR code as PNG">
                            <i class="fas fa-download" aria-hidden="true"></i> Download PNG
                        </button>
                        <a href="{{ route('home') }}" class="btn-shorten-link">
                            <i class="fas fa-compress-alt" aria-hidden="true"></i> Shorten a URL First
                        </a>
                        <button class="btn-reset" id="btn-reset" aria-label="Reset all settings">
                            <i class="fas fa-undo" aria-hidden="true"></i> Reset to defaults
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Hidden raw QR container (qrcode.js renders here before we process the canvas) --}}
<div id="qr-raw-container" style="position:absolute; left:-9999px; top:-9999px; visibility:hidden;" aria-hidden="true"></div>

{{-- Guest save-nudge --}}
@guest
<div style="background:linear-gradient(135deg,#EEF2FF,#F5F3FF); border-top:1px solid rgba(79,70,229,0.12); border-bottom:1px solid rgba(79,70,229,0.12); padding:24px 0;">
    <div class="container">
        <div style="background:#fff; border:1.5px solid rgba(79,70,229,0.18); border-radius:18px; padding:22px 28px; display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
            <div style="width:46px;height:46px;background:linear-gradient(135deg,#4F46E5,#7C3AED);border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0;">
                <i class="fas fa-bookmark"></i>
            </div>
            <div style="flex:1; min-width:200px;">
                <div style="font-weight:700; font-size:0.95rem; color:#09090B;">Save your QR code history</div>
                <div style="font-size:0.83rem; color:#71717A; margin-top:3px;">Sign in free to see every QR you generate, re-download anytime, and manage from your dashboard.</div>
            </div>
            <div style="display:flex; gap:10px; flex-shrink:0; flex-wrap:wrap;">
                <a href="{{ route('login') }}" style="border:1.5px solid rgba(79,70,229,0.35);color:#4F46E5;border-radius:50px;padding:8px 18px;font-size:0.85rem;font-weight:700;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.background='rgba(79,70,229,0.07)'" onmouseout="this.style.background='transparent'">Sign In</a>
                <a href="{{ route('register') }}" style="background:linear-gradient(135deg,#4F46E5,#7C3AED);color:#fff;border-radius:50px;padding:8px 20px;font-size:0.85rem;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(79,70,229,0.35);transition:all 0.2s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                    <i class="fas fa-user-plus me-1"></i> Sign Up Free
                </a>
            </div>
        </div>
    </div>
</div>
@endguest

@auth
<div style="background:#f0fdf4; border-top:1px solid #86efac; border-bottom:1px solid #86efac; padding:16px 0;">
    <div class="container">
        <div style="display:flex; align-items:center; gap:10px; font-size:0.88rem; color:#166534; font-weight:600; flex-wrap:wrap;">
            <i class="fas fa-check-circle" style="font-size:1rem;"></i>
            QR codes you generate are saved to your
            <a href="{{ route('dashboard', ['tab' => 'qr']) }}" style="color:#059669; text-decoration:underline; font-weight:700;">QR history</a>
            — view, re-download, or delete them anytime.
        </div>
    </div>
</div>
@endauth

{{-- Features --}}
<section class="qr-features" aria-labelledby="qr-feat-title">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label"><i class="fas fa-star" aria-hidden="true"></i> Why Use Our QR Generator</div>
            <h2 class="section-title" id="qr-feat-title">Built for Designers, Marketers &amp; Everyone</h2>
            <div class="section-divider mx-auto mt-3"></div>
        </div>
        <div class="row g-4">
            @php
            $feats = [
                ['i'=>'fa-palette',          't'=>'Full Color Control',    'd'=>'Pick any foreground and background color with the color picker, or choose from 8 curated presets.'],
                ['i'=>'fa-image',             't'=>'Center Logo Support',   'd'=>'Upload your own brand logo or choose from 7 built-in icon presets — perfectly centered with smart white padding.'],
                ['i'=>'fa-expand-arrows-alt', 't'=>'3 Export Sizes',        'd'=>'Generate at 180 px, 280 px, or 400 px. All sizes download as crisp, high-quality PNG files.'],
                ['i'=>'fa-bolt',              't'=>'Instant Live Preview',  'd'=>'Every change — color, logo, size — updates the QR preview in real time. No need to click Generate repeatedly.'],
                ['i'=>'fa-download',          't'=>'Padded PNG Download',   'd'=>'Downloads include a clean white border so your QR code is print-ready and looks professional on any background.'],
                ['i'=>'fa-user-slash',        't'=>'Zero Account Needed',   'd'=>'No sign-up, no email, no subscription. Unlimited free QR codes generated entirely in your browser.'],
            ];
            @endphp
            @foreach($feats as $f)
            <div class="col-lg-4 col-md-6">
                <div class="qr-feat-card">
                    <div class="qr-feat-icon" aria-hidden="true"><i class="fas {{ $f['i'] }}"></i></div>
                    <h3 style="font-size:.97rem; font-weight:700; color:#09090B; margin-bottom:8px;">{{ $f['t'] }}</h3>
                    <p style="font-size:.83rem; color:#8888aa; line-height:1.65; margin:0;">{{ $f['d'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Bottom CTA --}}
<section style="padding:64px 0; background:#07070F; position:relative; overflow:hidden; text-align:center;" aria-label="Call to action">
    <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.04) 1px,transparent 1px);background-size:28px 28px;pointer-events:none;"></div>
    <div style="position:absolute;width:600px;height:300px;border-radius:50%;background:radial-gradient(ellipse,rgba(79,70,229,.2) 0%,transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%);pointer-events:none;"></div>
    <div class="container" style="position:relative;z-index:1;">
        <h2 style="font-size:clamp(1.5rem,3vw,2.3rem);font-weight:800;color:#fff;margin-bottom:12px;">
            Also Need a <span style="background:linear-gradient(90deg,#818CF8,#C084FC,#F9A8D4);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:shimmer 5s linear infinite;">Short Link?</span>
        </h2>
        <p style="color:rgba(255,255,255,.44);font-size:1rem;max-width:380px;margin:0 auto 26px;">Short URLs make smaller, cleaner QR codes. Shorten first — free, no account.</p>
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:9px;background:linear-gradient(135deg,#4F46E5,#7C3AED);color:#fff;border-radius:50px;padding:14px 34px;font-size:1rem;font-weight:700;text-decoration:none;box-shadow:0 4px 20px rgba(79,70,229,.4);transition:all .3s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 34px rgba(79,70,229,.58)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(79,70,229,.4)'">
            <i class="fas fa-compress-alt" aria-hidden="true"></i> Free URL Shortener
        </a>
    </div>
</section>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
(function () {
    'use strict';

    /* ════════════════════════════════════════════════════
       STATE
    ════════════════════════════════════════════════════ */
    var state = {
        url:             '',
        shortenedUrl:    '',          // the tinyurls.in short URL used in the QR
        size:            280,
        preset:          'md',
        darkColor:       '#09090B',
        lightColor:      '#FFFFFF',
        centerLogo:      'none',      // 'none'|'tinyurls'|'link'|'star'|'globe'|'bolt'|'heart'|'upload'
        uploadedImgSrc:  null,        // data-URL from FileReader
        uploadedImgObj:  null,        // HTMLImageElement, ready to draw
    };

    /* ════════════════════════════════════════════════════
       DOM REFS
    ════════════════════════════════════════════════════ */
    var urlInput      = document.getElementById('qr-url');
    var urlStatus     = document.getElementById('url-status');
    var urlError      = document.getElementById('url-error');
    var rawContainer  = document.getElementById('qr-raw-container');
    var displayCanvas = document.getElementById('qr-display-canvas');
    var urlChipLink   = document.getElementById('qr-url-chip');
    var shortUrlArea  = document.getElementById('qr-short-url-area');
    var chipCopyBtn   = document.getElementById('chip-copy-btn');
    var loadingText   = document.getElementById('loading-text');
    var placeholder   = document.getElementById('qr-placeholder');
    var loadingEl     = document.getElementById('qr-loading');
    var statusPill    = document.getElementById('status-pill');
    var downloadBtn   = document.getElementById('btn-download');
    var generateBtn   = document.getElementById('btn-generate');
    var resetBtn      = document.getElementById('btn-reset');
    var uploadDrop    = document.getElementById('upload-drop');
    var logoUpload    = document.getElementById('logo-upload');
    var uploadFilename = document.getElementById('upload-filename');

    var debounceTimer = null;

    /* ════════════════════════════════════════════════════
       HELPERS
    ════════════════════════════════════════════════════ */
    function isValidUrl(str) {
        try { var u = new URL(str); return u.protocol === 'http:' || u.protocol === 'https:'; }
        catch(_) { return false; }
    }

    function isValidHex(h) { return /^#[0-9A-Fa-f]{6}$/.test(h); }

    function scheduleRender(delay) {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(render, delay || 0);
    }

    /* ════════════════════════════════════════════════════
       URL INPUT
    ════════════════════════════════════════════════════ */
    urlInput.addEventListener('input', function () {
        var val = urlInput.value.trim();
        urlError.classList.remove('show');
        urlInput.classList.remove('valid', 'invalid');

        if (!val) { urlStatus.innerHTML = ''; return; }

        if (isValidUrl(val)) {
            urlStatus.innerHTML = '<i class="fas fa-check-circle" style="color:#22C55E;"></i>';
            urlInput.classList.add('valid');
            state.url = val;
            scheduleRender(500);
        } else {
            urlStatus.innerHTML = '<i class="fas fa-times-circle" style="color:#F43F5E;"></i>';
            urlInput.classList.add('invalid');
        }
    });

    urlInput.addEventListener('blur', function () {
        var val = urlInput.value.trim();
        if (val && !isValidUrl(val)) {
            urlError.textContent = 'Please enter a valid URL starting with https:// or http://';
            urlError.classList.add('show');
        }
    });

    /* ════════════════════════════════════════════════════
       SIZE PICKER
    ════════════════════════════════════════════════════ */
    document.querySelectorAll('.size-opt').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.size-opt').forEach(function (b) {
                b.classList.remove('active'); b.setAttribute('aria-pressed', 'false');
            });
            btn.classList.add('active'); btn.setAttribute('aria-pressed', 'true');
            state.size   = parseInt(btn.dataset.px, 10);
            state.preset = btn.dataset.preset;
            if (state.url) scheduleRender(0);
        });
    });

    /* ════════════════════════════════════════════════════
       COLOR PICKERS (dark + light) — wired identically
    ════════════════════════════════════════════════════ */
    function wireColorPair(swatchId, pickerId, hexId, stateKey) {
        var swatch = document.getElementById(swatchId);
        var picker = document.getElementById(pickerId);
        var hex    = document.getElementById(hexId);

        picker.addEventListener('input', function () {
            var v = picker.value;
            hex.value           = v.toUpperCase();
            swatch.style.background = v;
            state[stateKey]     = v;
            if (state.url) scheduleRender(100);
        });

        hex.addEventListener('input', function () {
            var v = hex.value.trim();
            if (!v.startsWith('#')) v = '#' + v;
            if (isValidHex(v)) {
                picker.value            = v;
                swatch.style.background = v;
                state[stateKey]         = v;
                if (state.url) scheduleRender(300);
            }
        });
        hex.addEventListener('blur', function () {
            if (!isValidHex(hex.value.trim())) {
                hex.value = state[stateKey];
            }
        });
    }

    wireColorPair('swatch-dark',  'picker-dark',  'hex-dark',  'darkColor');
    wireColorPair('swatch-light', 'picker-light', 'hex-light', 'lightColor');

    /* ════════════════════════════════════════════════════
       COLOR PRESETS
    ════════════════════════════════════════════════════ */
    document.querySelectorAll('.preset-swatch').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.preset-swatch').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');

            var dark  = btn.dataset.dark;
            var light = btn.dataset.light;

            // Sync all four UI elements
            document.getElementById('picker-dark').value  = dark;
            document.getElementById('picker-light').value = light;
            document.getElementById('hex-dark').value     = dark.toUpperCase();
            document.getElementById('hex-light').value    = light.toUpperCase();
            document.getElementById('swatch-dark').style.background  = dark;
            document.getElementById('swatch-light').style.background = light;

            state.darkColor  = dark;
            state.lightColor = light;
            if (state.url) scheduleRender(0);
        });
    });

    /* ════════════════════════════════════════════════════
       LOGO SELECTOR
    ════════════════════════════════════════════════════ */
    document.querySelectorAll('.logo-opt').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.logo-opt').forEach(function (b) {
                b.classList.remove('active'); b.setAttribute('aria-pressed', 'false');
            });
            btn.classList.add('active'); btn.setAttribute('aria-pressed', 'true');
            state.centerLogo = btn.dataset.logo;

            if (state.centerLogo === 'upload') {
                uploadDrop.classList.add('visible');
            } else {
                uploadDrop.classList.remove('visible');
                if (state.url) scheduleRender(0);
            }
        });
    });

    /* ── File upload ── */
    uploadDrop.addEventListener('click', function () { logoUpload.click(); });
    uploadDrop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') logoUpload.click(); });

    uploadDrop.addEventListener('dragover', function (e) { e.preventDefault(); uploadDrop.style.borderColor = '#4F46E5'; });
    uploadDrop.addEventListener('dragleave', function ()  { uploadDrop.style.borderColor = ''; });
    uploadDrop.addEventListener('drop', function (e) {
        e.preventDefault();
        uploadDrop.style.borderColor = '';
        var file = e.dataTransfer.files[0];
        if (file) loadUploadedImage(file);
    });

    logoUpload.addEventListener('change', function () {
        if (logoUpload.files[0]) loadUploadedImage(logoUpload.files[0]);
    });

    function loadUploadedImage(file) {
        if (!file.type.startsWith('image/')) return;
        uploadFilename.textContent = file.name;
        uploadFilename.style.display = 'block';
        uploadDrop.classList.add('has-file');

        var reader = new FileReader();
        reader.onload = function (e) {
            state.uploadedImgSrc = e.target.result;
            var img = new Image();
            img.onload = function () {
                state.uploadedImgObj = img;
                if (state.url) scheduleRender(0);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    /* ════════════════════════════════════════════════════
       GENERATE BUTTON (manual trigger)
    ════════════════════════════════════════════════════ */
    generateBtn.addEventListener('click', function () {
        var val = urlInput.value.trim();
        if (!val) {
            urlError.textContent = 'Please enter a URL first.';
            urlError.classList.add('show');
            urlInput.focus();
            return;
        }
        if (!isValidUrl(val)) {
            urlError.textContent = 'Please enter a valid URL starting with https:// or http://';
            urlError.classList.add('show');
            return;
        }
        state.url = val;
        render();
    });

    /* ════════════════════════════════════════════════════
       RESET
    ════════════════════════════════════════════════════ */
    resetBtn.addEventListener('click', function () {
        // Reset state
        state = { url:'', size:280, preset:'md', darkColor:'#09090B', lightColor:'#FFFFFF', centerLogo:'none', uploadedImgSrc:null, uploadedImgObj:null };

        // Reset UI
        urlInput.value = ''; urlInput.className = 'url-input'; urlStatus.innerHTML = ''; urlError.classList.remove('show');
        document.getElementById('picker-dark').value  = '#09090B';
        document.getElementById('picker-light').value = '#FFFFFF';
        document.getElementById('hex-dark').value     = '#09090B';
        document.getElementById('hex-light').value    = '#FFFFFF';
        document.getElementById('swatch-dark').style.background  = '#09090B';
        document.getElementById('swatch-light').style.background = '#FFFFFF';
        document.querySelectorAll('.size-opt').forEach(function(b){ b.classList.remove('active'); b.setAttribute('aria-pressed','false'); });
        document.querySelector('.size-opt[data-preset="md"]').classList.add('active');
        document.querySelector('.size-opt[data-preset="md"]').setAttribute('aria-pressed','true');
        document.querySelectorAll('.logo-opt').forEach(function(b){ b.classList.remove('active'); b.setAttribute('aria-pressed','false'); });
        document.querySelector('.logo-opt[data-logo="none"]').classList.add('active');
        document.querySelector('.logo-opt[data-logo="none"]').setAttribute('aria-pressed','true');
        document.querySelectorAll('.preset-swatch').forEach(function(b){ b.classList.remove('active'); });
        uploadDrop.classList.remove('visible','has-file');
        uploadFilename.style.display = 'none'; uploadFilename.textContent = '';

        // Reset preview
        displayCanvas.classList.remove('visible');
        urlChip.classList.remove('visible');
        placeholder.style.display = 'flex';
        downloadBtn.disabled = true;
        setStatus('idle');
    });

    /* ════════════════════════════════════════════════════
       STATUS PILL
    ════════════════════════════════════════════════════ */
    function setStatus(s) {
        statusPill.className = 'status-pill ' + s;
        if (s === 'idle')    statusPill.innerHTML = '<i class="fas fa-clock"></i> Waiting';
        if (s === 'working') statusPill.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating…';
        if (s === 'ready')   statusPill.innerHTML = '<i class="fas fa-check-circle"></i> Ready';
    }

    /* ════════════════════════════════════════════════════
       PRESET ICON BUILDERS  (returns data-URL string)
    ════════════════════════════════════════════════════ */
    var iconPaths = {
        tinyurls: null,   // drawn with text
        link:   '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        star:   '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        globe:  '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        bolt:   '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
        heart:  '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
    };

    function buildPresetSvgDataUrl(logoKey, color) {
        var size = 120;
        var svgContent;

        if (logoKey === 'tinyurls') {
            // Canvas-drawn "T" — handled separately
            return null;
        }

        var path = iconPaths[logoKey];
        if (!path) return null;

        // For stroke icons (globe, link) use stroke; for filled (star, bolt, heart) use fill
        var isStroke = (logoKey === 'globe' || logoKey === 'link');
        var svgStr = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"' +
            (isStroke
                ? ' fill="none" stroke="' + color + '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"'
                : ' fill="' + color + '"') +
            '>' + path + '</svg>';

        return 'data:image/svg+xml;base64,' + btoa(svgStr);
    }

    /* ════════════════════════════════════════════════════
       CANVAS CENTER-LOGO OVERLAY
    ════════════════════════════════════════════════════ */
    function roundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    }

    function drawLogoOnCanvas(ctx, size, img) {
        var logoSize = Math.floor(size * 0.22);
        var pad      = Math.floor(logoSize * 0.22);
        var boxSize  = logoSize + pad * 2;
        var bx       = (size - boxSize) / 2;
        var by       = (size - boxSize) / 2;

        // White rounded background
        ctx.fillStyle = state.lightColor || '#FFFFFF';
        roundRect(ctx, bx - 2, by - 2, boxSize + 4, boxSize + 4, 10);
        ctx.fill();

        ctx.fillStyle = '#FFFFFF';
        roundRect(ctx, bx, by, boxSize, boxSize, 8);
        ctx.fill();

        if (img) {
            ctx.drawImage(img, bx + pad, by + pad, logoSize, logoSize);
        }
    }

    function drawTinyUrlsLogo(ctx, size) {
        var logoSize = Math.floor(size * 0.22);
        var pad      = Math.floor(logoSize * 0.22);
        var boxSize  = logoSize + pad * 2;
        var bx       = (size - boxSize) / 2;
        var by       = (size - boxSize) / 2;

        // Brand background
        ctx.fillStyle = '#FFFFFF';
        roundRect(ctx, bx - 2, by - 2, boxSize + 4, boxSize + 4, 10);
        ctx.fill();

        var grd = ctx.createLinearGradient(bx, by, bx + boxSize, by + boxSize);
        grd.addColorStop(0, '#4F46E5');
        grd.addColorStop(1, '#7C3AED');
        ctx.fillStyle = grd;
        roundRect(ctx, bx, by, boxSize, boxSize, 8);
        ctx.fill();

        // "T" letter
        ctx.fillStyle = '#FFFFFF';
        ctx.font = 'bold ' + Math.floor(logoSize * 0.85) + 'px "Plus Jakarta Sans", Arial, sans-serif';
        ctx.textAlign    = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('T', size / 2, size / 2 + 1);
    }

    /* ════════════════════════════════════════════════════
       MAIN RENDER
    ════════════════════════════════════════════════════ */
    /* ════════════════════════════════════════════════════
       SHORTEN URL via TinyUrls.in API
    ════════════════════════════════════════════════════ */
    function isTinyUrl(url) {
        try {
            var h = new URL(url).hostname.replace('www.', '');
            return h === 'tinyurls.in' || h === window.location.hostname.replace('www.', '');
        } catch(_) { return false; }
    }

    function getShortUrl(url, callback) {
        // Already a TinyUrls.in short link — skip API call
        if (isTinyUrl(url)) {
            return callback(url);
        }

        var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/shorten', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ url: url }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            callback(data.success && data.shortened ? data.shortened : url);
        })
        .catch(function () {
            callback(url); // network error — fall back to original
        });
    }

    /* ════════════════════════════════════════════════════
       MAIN RENDER  (shorten → QR → logo)
    ════════════════════════════════════════════════════ */
    function render() {
        if (!state.url || !isValidUrl(state.url)) return;

        // Show loading state
        placeholder.style.display = 'none';
        displayCanvas.classList.remove('visible');
        shortUrlArea.classList.remove('visible');
        loadingEl.classList.add('active');
        loadingText.textContent = isTinyUrl(state.url) ? 'Generating QR Code…' : 'Shortening URL…';
        downloadBtn.disabled = true;
        setStatus('working');
        rawContainer.innerHTML = '';

        // Step 1 — shorten the URL
        getShortUrl(state.url, function (shortUrl) {
            state.shortenedUrl = shortUrl;
            loadingText.textContent = 'Generating QR Code…';

            // Step 2 — render QR from the short URL
            requestAnimationFrame(function () {
                setTimeout(function () {
                    try {
                        new QRCode(rawContainer, {
                            text:         shortUrl,
                            width:        state.size,
                            height:       state.size,
                            colorDark:    state.darkColor,
                            colorLight:   state.lightColor,
                            correctLevel: QRCode.CorrectLevel.H
                        });
                    } catch (e) {
                        loadingEl.classList.remove('active');
                        placeholder.style.display = 'flex';
                        setStatus('idle');
                        return;
                    }

                    var rawCanvas = rawContainer.querySelector('canvas');
                    if (!rawCanvas) {
                        loadingEl.classList.remove('active');
                        placeholder.style.display = 'flex';
                        return;
                    }

                    // Copy to display canvas
                    displayCanvas.width  = state.size;
                    displayCanvas.height = state.size;
                    var ctx = displayCanvas.getContext('2d');
                    ctx.drawImage(rawCanvas, 0, 0);

                    // Step 3 — apply center logo
                    if (state.centerLogo === 'none') {
                        finaliseRender();
                    } else if (state.centerLogo === 'tinyurls') {
                        drawTinyUrlsLogo(ctx, state.size);
                        finaliseRender();
                    } else if (state.centerLogo === 'upload') {
                        if (state.uploadedImgObj) { drawLogoOnCanvas(ctx, state.size, state.uploadedImgObj); }
                        finaliseRender();
                    } else {
                        var svgUrl = buildPresetSvgDataUrl(state.centerLogo, state.darkColor);
                        if (!svgUrl) { finaliseRender(); return; }
                        var img = new Image();
                        img.onload  = function () { drawLogoOnCanvas(ctx, state.size, img); finaliseRender(); };
                        img.onerror = function () { finaliseRender(); };
                        img.src = svgUrl;
                    }
                }, 80);
            });
        });
    }

    function finaliseRender() {
        loadingEl.classList.remove('active');
        displayCanvas.classList.add('visible');

        // Show branded short URL below the QR
        var shortUrl = state.shortenedUrl || state.url;
        urlChipLink.href        = shortUrl;
        urlChipLink.textContent = shortUrl;
        shortUrlArea.classList.add('visible');

        downloadBtn.disabled = false;
        setStatus('ready');
    }

    /* ── Copy short URL chip ── */
    chipCopyBtn.addEventListener('click', function () {
        var url = state.shortenedUrl || state.url;
        if (!url) return;
        (navigator.clipboard
            ? navigator.clipboard.writeText(url)
            : Promise.reject()
        ).then(showChipCopied).catch(function () {
            var ta = document.createElement('textarea');
            ta.value = url;
            ta.style.cssText = 'position:fixed;left:-9999px;top:-9999px';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); showChipCopied(); } catch(_) {}
            document.body.removeChild(ta);
        });
    });

    function showChipCopied() {
        chipCopyBtn.innerHTML = '<i class="fas fa-check"></i>';
        chipCopyBtn.classList.add('copied');
        setTimeout(function () {
            chipCopyBtn.innerHTML = '<i class="fas fa-copy"></i>';
            chipCopyBtn.classList.remove('copied');
        }, 2000);
    }

    /* ════════════════════════════════════════════════════
       DOWNLOAD PNG  (padded, white border)
    ════════════════════════════════════════════════════ */
    downloadBtn.addEventListener('click', function () {
        var pad  = 24;
        var out  = document.createElement('canvas');
        out.width  = displayCanvas.width  + pad * 2;
        out.height = displayCanvas.height + pad * 2;
        var ctx    = out.getContext('2d');
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, out.width, out.height);
        ctx.drawImage(displayCanvas, pad, pad);

        var link      = document.createElement('a');
        link.download = 'tinyurls-qr.png';
        link.href     = out.toDataURL('image/png');
        link.click();
    });

    /* ════════════════════════════════════════════════════
       AUTO-FILL FROM ?url= QUERY PARAM
    ════════════════════════════════════════════════════ */
    var params = new URLSearchParams(window.location.search);
    if (params.get('url')) {
        var paramUrl    = params.get('url');
        var paramPreset = params.get('preset');
        urlInput.value = paramUrl;
        urlInput.dispatchEvent(new Event('input'));
        if (paramPreset && ['sm','md','lg'].includes(paramPreset)) {
            var presetBtn = document.querySelector('[data-preset="' + paramPreset + '"]');
            if (presetBtn) presetBtn.click();
        }
        if (isValidUrl(paramUrl)) {
            state.url = paramUrl;
            scheduleRender(400);
        }
    }

})();
</script>
@endsection
