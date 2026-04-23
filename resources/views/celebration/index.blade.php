@extends('layouts.master')

@section('title', 'Celebration Page Generator — Share Your Achievement | TinyUrls.in')
@section('meta_description', 'Create a beautiful shareable celebration page for your exam results, achievements, or milestones. Generate a short link and share with friends and family.')
@section('og_title', 'Create Your Celebration Page — TinyUrls.in')
@section('og_description', 'Turn your achievement into a beautiful shareable page with fireworks, your photo, and a short link anyone can open.')

@section('styles')
<style>
    .celeb-hero {
        background: var(--hero-bg);
        min-height: 100vh;
        padding: 60px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .celeb-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 70% 50% at 20% 30%, rgba(240,147,251,0.12) 0%, transparent 60%),
            radial-gradient(ellipse 60% 60% at 80% 70%, rgba(79,170,254,0.1) 0%, transparent 60%);
        pointer-events: none;
    }

    .celeb-hero canvas {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    .hero-inner {
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(240,147,251,0.12);
        border: 1px solid rgba(240,147,251,0.25);
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #f093fb;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 1.2rem;
    }

    .hero-title {
        font-size: clamp(2rem, 6vw, 3.4rem);
        font-weight: 900;
        background: linear-gradient(135deg, #f093fb 0%, #f5a623 50%, #4facfe 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.15;
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        color: rgba(255,255,255,0.55);
        font-size: 1.05rem;
        max-width: 500px;
        margin: 0 auto 2.5rem;
    }

    /* ── Glass Form Card ── */
    .glass-form {
        background: rgba(255,255,255,0.04);
        backdrop-filter: blur(28px);
        border: 1px solid rgba(255,255,255,0.09);
        border-radius: 28px;
        padding: 2.75rem 2.25rem;
        box-shadow: 0 30px 70px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,255,255,0.04);
        max-width: 480px;
        margin: 0 auto;
    }

    /* ── Photo upload ── */
    .photo-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 2rem;
    }

    #upload-ring {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        cursor: pointer;
        position: relative;
        background: rgba(255,255,255,0.05);
        border: 2px dashed rgba(240,147,251,0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: border-color 0.3s, transform 0.2s, box-shadow 0.3s;
    }

    #upload-ring:hover {
        border-color: #f093fb;
        transform: scale(1.04);
        box-shadow: 0 0 30px rgba(240,147,251,0.2);
    }

    #upload-ring.has-photo {
        border-style: solid;
        border-color: #f093fb;
        box-shadow: 0 0 30px rgba(240,147,251,0.3);
    }

    .upload-icon-inner {
        font-size: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        pointer-events: none;
    }

    .upload-icon-inner span {
        font-size: 0.62rem;
        color: rgba(255,255,255,0.4);
        line-height: 1;
    }

    #preview-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .photo-hint {
        font-size: 0.73rem;
        color: rgba(255,255,255,0.3);
    }

    /* ── Fields ── */
    .cf-field {
        margin-bottom: 1.1rem;
    }

    .cf-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: rgba(255,255,255,0.55);
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 0.45rem;
    }

    .cf-input {
        width: 100%;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 14px;
        padding: 0.88rem 1rem;
        color: #fff;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
        font-family: inherit;
    }

    .cf-input::placeholder {
        color: rgba(255,255,255,0.22);
    }

    .cf-input:focus {
        border-color: rgba(240,147,251,0.6);
        background: rgba(255,255,255,0.09);
        box-shadow: 0 0 0 3px rgba(240,147,251,0.1);
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; }
    input[type="number"] { -moz-appearance: textfield; }

    .cf-error {
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 0.3rem;
    }

    .gen-btn {
        width: 100%;
        margin-top: 0.85rem;
        padding: 1rem;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #f093fb, #f5a623);
        color: #fff;
        font-size: 1.05rem;
        font-weight: 800;
        cursor: pointer;
        letter-spacing: 0.02em;
        font-family: inherit;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }

    .gen-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 38px rgba(240,147,251,0.45);
    }

    .gen-btn:active { transform: translateY(0); }

    .gen-btn.loading {
        pointer-events: none;
        opacity: 0.75;
    }

    /* ── How it works ── */
    .steps-row {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 3.5rem;
    }

    .step-card {
        flex: 1;
        min-width: 160px;
        max-width: 220px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 20px;
        padding: 1.5rem 1rem;
        text-align: center;
    }

    .step-num {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(240,147,251,0.2), rgba(245,166,35,0.2));
        border: 1px solid rgba(240,147,251,0.3);
        color: #f093fb;
        font-weight: 900;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.8rem;
    }

    .step-title {
        font-weight: 700;
        color: rgba(255,255,255,0.85);
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }

    .step-desc {
        font-size: 0.78rem;
        color: rgba(255,255,255,0.4);
        line-height: 1.55;
    }

    @media (max-width: 576px) {
        .glass-form { padding: 2rem 1.25rem; }
        .steps-row { gap: 1rem; }
        .step-card { min-width: 130px; }
    }
</style>
@endsection

@section('body_class', 'celeb-page')

@section('content')
<section class="celeb-hero">
    <canvas id="stars-canvas"></canvas>

    <div class="container hero-inner text-center">
        <div class="hero-badge">
            <span>✨</span> Celebration Pages
        </div>
        <h1 class="hero-title">Turn Your Achievement<br>Into a Shareable Page</h1>
        <p class="hero-subtitle">Fill in your details, get a short link instantly — share it anywhere.</p>

        <div class="glass-form">
            <form action="{{ route('celebration.store') }}" method="POST" enctype="multipart/form-data" id="celeb-form">
                @csrf

                {{-- Photo upload --}}
                <div class="photo-zone">
                    <div id="upload-ring" onclick="document.getElementById('photo-input').click()" title="Upload your photo (optional)">
                        <div class="upload-icon-inner">📷<span>Upload Photo</span></div>
                        <img id="preview-img" alt="preview">
                    </div>
                    <span class="photo-hint">Optional photo — appears on your celebration page</span>
                    <input type="file" id="photo-input" name="photo" accept="image/*" style="display:none">
                    @error('photo') <span class="cf-error">{{ $message }}</span> @enderror
                </div>

                <div class="cf-field">
                    <label class="cf-label" for="inp-name">Your Name</label>
                    <input class="cf-input @error('name') border-danger @enderror"
                           type="text" id="inp-name" name="name"
                           placeholder="e.g. Priya Sharma" maxlength="100"
                           value="{{ old('name') }}" autocomplete="off">
                    @error('name') <div class="cf-error">{{ $message }}</div> @enderror
                </div>

                <div class="cf-field">
                    <label class="cf-label" for="inp-class">Class / Grade</label>
                    <input class="cf-input @error('class_name') border-danger @enderror"
                           type="text" id="inp-class" name="class_name"
                           placeholder="e.g. 10th, 12th, B.Tech…" maxlength="30"
                           value="{{ old('class_name') }}" autocomplete="off">
                    @error('class_name') <div class="cf-error">{{ $message }}</div> @enderror
                </div>

                <div class="cf-field">
                    <label class="cf-label" for="inp-score">Percentage / Score</label>
                    <input class="cf-input @error('score') border-danger @enderror"
                           type="number" id="inp-score" name="score"
                           placeholder="e.g. 86.7" min="0" max="100" step="0.01"
                           value="{{ old('score') }}">
                    @error('score') <div class="cf-error">{{ $message }}</div> @enderror
                </div>

                <button class="gen-btn" type="submit" id="gen-btn">
                    🚀 Generate My Celebration Page
                </button>
            </form>
        </div>

        <div class="steps-row">
            <div class="step-card">
                <div class="step-num">1</div>
                <div class="step-title">Fill Your Details</div>
                <div class="step-desc">Name, class, score and an optional photo</div>
            </div>
            <div class="step-card">
                <div class="step-num">2</div>
                <div class="step-title">Get a Short Link</div>
                <div class="step-desc">A unique shareable URL is created instantly</div>
            </div>
            <div class="step-card">
                <div class="step-num">3</div>
                <div class="step-title">Share & Celebrate</div>
                <div class="step-desc">Send it on WhatsApp, Instagram, anywhere</div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.getElementById('photo-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('preview-img');
        img.src = e.target.result;
        img.style.display = 'block';
        document.getElementById('upload-ring').classList.add('has-photo');
        document.querySelector('.upload-icon-inner').style.display = 'none';
    };
    reader.readAsDataURL(file);
});

document.getElementById('celeb-form').addEventListener('submit', function () {
    const btn = document.getElementById('gen-btn');
    btn.classList.add('loading');
    btn.textContent = '⏳ Generating…';
});

/* ── Starfield ── */
(function () {
    const cvs = document.getElementById('stars-canvas');
    const ctx = cvs.getContext('2d');
    let stars = [];

    function init() {
        cvs.width  = innerWidth;
        cvs.height = document.querySelector('.celeb-hero').offsetHeight;
        stars = Array.from({ length: 180 }, () => ({
            x: Math.random() * cvs.width,
            y: Math.random() * cvs.height,
            r: Math.random() * 1.3 + 0.2,
            phase: Math.random() * Math.PI * 2,
            speed: Math.random() * 0.009 + 0.003,
        }));
    }

    function draw() {
        ctx.clearRect(0, 0, cvs.width, cvs.height);
        stars.forEach(s => {
            s.phase += s.speed;
            const a = 0.2 + 0.6 * Math.abs(Math.sin(s.phase));
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${a.toFixed(2)})`;
            ctx.fill();
        });
        requestAnimationFrame(draw);
    }

    addEventListener('resize', init);
    init();
    draw();
})();
</script>
@endsection
