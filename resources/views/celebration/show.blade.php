<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎓 {{ $celebration->name }} — {{ number_format($celebration->score, 1) }}% in {{ $celebration->class_name }} | TinyUrls.in</title>

    <meta name="description" content="{{ $celebration->name }} scored {{ number_format($celebration->score, 1) }}% in {{ $celebration->class_name }}. Celebrate this amazing achievement!">

    <meta property="og:type"        content="website">
    <meta property="og:title"       content="🎓 {{ $celebration->name }} scored {{ number_format($celebration->score, 1) }}% in {{ $celebration->class_name }}!">
    <meta property="og:description" content="Celebrating this amazing achievement — check out the page and share the love! 🎉">
    <meta property="og:url"         content="{{ url()->current() }}">
    @if($celebration->photo_path)
    <meta property="og:image"       content="{{ asset($celebration->photo_path) }}">
    @endif

    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="🎓 {{ $celebration->name }} scored {{ number_format($celebration->score, 1) }}%!">
    <meta name="twitter:description" content="Celebrating an amazing result in {{ $celebration->class_name }}. 🎉">

    <meta name="robots" content="noindex, nofollow">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/tinyurls-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --pink:   #f093fb;
            --orange: #f5a623;
            --blue:   #4facfe;
            --green:  #43e97b;
            --bg:     #080816;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--bg);
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        #stars-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        #fireworks-canvas {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }

        .celeb-content {
            position: relative;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2.5rem 1.5rem 4rem;
            text-align: center;
        }

        /* ── top nav strip ── */
        .top-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.9rem 1.5rem;
            background: rgba(8,8,22,0.7);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .nav-brand {
            font-size: 0.9rem;
            font-weight: 800;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            letter-spacing: -0.01em;
        }

        .nav-brand span { color: var(--pink); }

        .nav-create {
            padding: 0.45rem 1.1rem;
            border-radius: 50px;
            background: linear-gradient(135deg, var(--pink), var(--orange));
            color: #fff;
            font-size: 0.8rem;
            font-weight: 800;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .nav-create:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(240,147,251,0.4);
        }

        /* ── Congrats label ── */
        .congrats-label {
            font-size: 0.82rem;
            letter-spacing: 0.35em;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            margin-bottom: 1.75rem;
            margin-top: 3.5rem;
            animation: fadeDown 0.7s ease both;
        }

        /* ── Spinning photo ring ── */
        .photo-ring-wrap {
            position: relative;
            width: 195px;
            height: 195px;
            margin-bottom: 2rem;
            animation: fadeDown 0.8s ease 0.15s both;
        }

        .photo-ring-wrap::before {
            content: '';
            position: absolute;
            inset: -5px;
            border-radius: 50%;
            background: conic-gradient(var(--pink), var(--orange), var(--green), var(--blue), var(--pink));
            animation: spin 2.5s linear infinite;
            z-index: 0;
        }

        .photo-ring-wrap::after {
            content: '';
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: var(--bg);
            z-index: 1;
        }

        .ring-glow {
            position: absolute;
            inset: -22px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(240,147,251,0.35) 0%, transparent 70%);
            animation: glow-pulse 2s ease-in-out infinite;
            z-index: 0;
        }

        .photo-ring-inner {
            position: absolute;
            inset: 8px;
            border-radius: 50%;
            overflow: hidden;
            z-index: 2;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #celeb-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            @if(!$celebration->photo_path) display: none; @endif
        }

        #celeb-emoji {
            font-size: 4.5rem;
            line-height: 1;
            @if($celebration->photo_path) display: none; @endif
        }

        /* ── Name / class ── */
        .celeb-name {
            font-size: clamp(2rem, 9vw, 3.8rem);
            font-weight: 900;
            background: linear-gradient(135deg, var(--pink) 0%, var(--orange) 50%, var(--blue) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.1;
            animation: fadeUp 0.7s ease 0.35s both;
        }

        .celeb-class {
            margin-top: 0.4rem;
            font-size: 1.05rem;
            color: rgba(255,255,255,0.6);
            animation: fadeUp 0.7s ease 0.45s both;
        }

        /* ── Score ── */
        .score-wrap {
            margin-top: 1.5rem;
            display: flex;
            align-items: flex-end;
            gap: 0.2rem;
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.7s both;
        }

        .score-num {
            font-size: clamp(3.5rem, 18vw, 7rem);
            font-weight: 900;
            color: #fff;
            text-shadow:
                0 0 30px rgba(245,166,35,0.9),
                0 0 60px rgba(245,166,35,0.5),
                0 0 100px rgba(240,147,251,0.3);
            line-height: 1;
            letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums;
        }

        .score-pct {
            font-size: 2.2rem;
            font-weight: 800;
            color: rgba(255,255,255,0.6);
            padding-bottom: 0.6rem;
        }

        /* ── Grade badge ── */
        .grade-badge {
            margin-top: 1rem;
            display: inline-block;
            background: linear-gradient(135deg, rgba(240,147,251,0.15), rgba(245,166,35,0.15));
            border: 1px solid rgba(240,147,251,0.3);
            border-radius: 100px;
            padding: 0.45rem 1.4rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: rgba(255,255,255,0.9);
            animation: fadeUp 0.7s ease 0.9s both;
        }

        /* ── Message ── */
        .message-box {
            margin-top: 1.5rem;
            max-width: 490px;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 1.1rem 1.75rem;
            font-size: 0.95rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.7;
            animation: fadeUp 0.7s ease 1s both;
        }

        /* ── Buttons ── */
        .action-row {
            display: flex;
            gap: 0.9rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeUp 0.7s ease 1.1s both;
        }

        .btn-share {
            padding: 0.85rem 2rem;
            border: none;
            border-radius: 100px;
            background: linear-gradient(135deg, var(--pink), var(--orange));
            color: #fff;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            font-family: inherit;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-share:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(240,147,251,0.4);
        }

        .btn-create {
            padding: 0.85rem 2rem;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 100px;
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.85);
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: transform 0.2s, background 0.25s;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        /* ── URL box ── */
        .url-box {
            margin-top: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 0.6rem 0.8rem 0.6rem 1rem;
            max-width: 380px;
            width: 100%;
            animation: fadeUp 0.7s ease 1.15s both;
        }

        .url-text {
            flex: 1;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.6);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .url-copy-btn {
            flex-shrink: 0;
            padding: 0.35rem 0.85rem;
            border-radius: 8px;
            border: none;
            background: rgba(240,147,251,0.2);
            color: var(--pink);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }

        .url-copy-btn:hover { background: rgba(240,147,251,0.35); }

        /* ── Toast ── */
        .toast {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(120px);
            background: rgba(67,233,123,0.92);
            color: #06200e;
            padding: 0.75rem 2rem;
            border-radius: 100px;
            font-weight: 800;
            font-size: 0.9rem;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 999;
            white-space: nowrap;
            font-family: inherit;
        }

        .toast.show { transform: translateX(-50%) translateY(0); }

        /* ── Keyframes ── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-22px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.45); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes glow-pulse {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50%       { opacity: 1;   transform: scale(1.1); }
        }

        @media (max-width: 480px) {
            .action-row { flex-direction: column; align-items: stretch; }
            .btn-share, .btn-create { text-align: center; justify-content: center; }
            .top-nav { padding: 0.75rem 1rem; }
        }
    </style>
</head>
<body>

<canvas id="stars-canvas"></canvas>
<canvas id="fireworks-canvas"></canvas>

{{-- Top nav --}}
<nav class="top-nav">
    <a href="{{ url('/') }}" class="nav-brand">Tiny<span>Urls</span>.in</a>
    <a href="{{ route('celebration.index') }}" class="nav-create">✨ Create Yours</a>
</nav>

<div class="celeb-content">
    <div class="congrats-label">✨ &nbsp; Congratulations &nbsp; ✨</div>

    <div class="photo-ring-wrap">
        <div class="ring-glow"></div>
        <div class="photo-ring-inner">
            <span id="celeb-emoji">🎓</span>
            @if($celebration->photo_path)
                <img id="celeb-photo" src="{{ asset($celebration->photo_path) }}" alt="{{ $celebration->name }}">
            @endif
        </div>
    </div>

    <div class="celeb-name">{{ $celebration->name }}</div>
    <div class="celeb-class">scored in Class {{ $celebration->class_name }}</div>

    <div class="score-wrap">
        <div class="score-num" id="score-num">0</div>
        <div class="score-pct">%</div>
    </div>

    <div class="grade-badge" id="grade-badge"></div>

    <div class="message-box" id="message-box"></div>

    <div class="url-box">
        <span class="url-text" id="page-url">{{ url()->current() }}</span>
        <button class="url-copy-btn" onclick="copyLink()">Copy</button>
    </div>

    <div class="action-row">
        <button class="btn-share" onclick="shareOrCopy()">📤 Share This Page</button>
        <a class="btn-create" href="{{ route('celebration.index') }}">✨ Create Yours</a>
    </div>
</div>

<div class="toast" id="toast">✅ Link copied!</div>

<script>
const SCORE  = {{ $celebration->score }};
const NAME   = @json($celebration->name);
const PAGE_URL = '{{ url()->current() }}';

/* ── Grade & message ── */
function gradeBadge(s) {
    if (s >= 90) return '🏆 Exceptional Performance!';
    if (s >= 80) return '🌟 Outstanding Achievement!';
    if (s >= 70) return '⭐ Excellent Result!';
    if (s >= 60) return '🎯 Great Job!';
    return '👏 Well Done!';
}

function celebMessage(name, s) {
    if (s >= 90) return `Phenomenal, ${name}! Top of the class — your hard work is truly inspiring. The sky is not the limit; it's just the beginning. 🚀`;
    if (s >= 80) return `Brilliant work, ${name}! Your dedication and focus have clearly paid off. Keep this momentum going — amazing things await you! ✨`;
    if (s >= 70) return `Wonderful, ${name}! You should be incredibly proud of this achievement. Every milestone you cross brings you closer to your dreams. 🌟`;
    return `Congratulations, ${name}! Your effort and perseverance are truly commendable. Keep pushing forward — you have so much potential! 💪`;
}

document.getElementById('grade-badge').textContent  = gradeBadge(SCORE);
document.getElementById('message-box').textContent  = celebMessage(NAME, SCORE);

/* ── Score counter ── */
(function () {
    const el  = document.getElementById('score-num');
    const dur = 1800;
    let t0;
    function tick(now) {
        if (!t0) t0 = now;
        const p = Math.min((now - t0) / dur, 1);
        const e = 1 - Math.pow(1 - p, 3);
        el.textContent = (e * SCORE).toFixed(1);
        if (p < 1) requestAnimationFrame(tick);
        else el.textContent = SCORE.toFixed(1);
    }
    setTimeout(() => requestAnimationFrame(tick), 700);
})();

/* ── Share / copy ── */
function shareOrCopy() {
    if (navigator.share) {
        navigator.share({ title: `${NAME} scored ${SCORE.toFixed(1)}%!`, url: PAGE_URL });
    } else {
        copyLink();
    }
}

function copyLink() {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(PAGE_URL).then(showToast);
    } else {
        const ta = document.createElement('textarea');
        ta.value = PAGE_URL;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        showToast();
    }
}

function showToast() {
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2600);
}

/* ── Starfield ── */
(function () {
    const cvs = document.getElementById('stars-canvas');
    const ctx = cvs.getContext('2d');
    let stars = [];
    function init() {
        cvs.width = innerWidth; cvs.height = innerHeight;
        stars = Array.from({ length: 220 }, () => ({
            x: Math.random() * cvs.width,
            y: Math.random() * cvs.height,
            r: Math.random() * 1.4 + 0.2,
            phase: Math.random() * Math.PI * 2,
            speed: Math.random() * 0.008 + 0.003,
        }));
    }
    function draw() {
        ctx.clearRect(0, 0, cvs.width, cvs.height);
        stars.forEach(s => {
            s.phase += s.speed;
            const a = 0.25 + 0.65 * Math.abs(Math.sin(s.phase));
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${a.toFixed(2)})`;
            ctx.fill();
        });
        requestAnimationFrame(draw);
    }
    addEventListener('resize', init);
    init(); draw();
})();

/* ── Fireworks ── */
(function () {
    const cvs = document.getElementById('fireworks-canvas');
    const ctx = cvs.getContext('2d');
    cvs.width = innerWidth; cvs.height = innerHeight;
    addEventListener('resize', () => { cvs.width = innerWidth; cvs.height = innerHeight; });

    const PAL = ['#f093fb','#f5a623','#4facfe','#43e97b','#fa709a','#fee140','#a18cd1','#ff6b6b'];
    const sparks = [];

    class Spark {
        constructor(x, y, col) {
            this.x = x; this.y = y;
            this.vx = (Math.random() - 0.5) * 10;
            this.vy = (Math.random() - 0.5) * 10 - 1.5;
            this.life  = 1;
            this.decay = Math.random() * 0.018 + 0.008;
            this.r     = Math.random() * 3 + 1;
            this.col   = col;
        }
        step() {
            this.x += this.vx; this.y += this.vy;
            this.vy += 0.14; this.vx *= 0.98;
            this.life -= this.decay;
        }
        paint() {
            const alpha = Math.floor(this.life * 255).toString(16).padStart(2, '0');
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.r * this.life, 0, Math.PI * 2);
            ctx.fillStyle = this.col + alpha;
            ctx.fill();
        }
    }

    function burst(x, y) {
        const col = PAL[Math.floor(Math.random() * PAL.length)];
        const n   = 55 + Math.floor(Math.random() * 45);
        for (let i = 0; i < n; i++) sparks.push(new Spark(x, y, col));
    }

    [0, 180, 360, 560, 760, 1000, 1250].forEach(d => {
        setTimeout(() => burst(
            Math.random() * 0.7 * innerWidth  + 0.15 * innerWidth,
            Math.random() * 0.55 * innerHeight + 0.1  * innerHeight
        ), d);
    });

    const iv = setInterval(() => {
        burst(
            Math.random() * 0.8 * innerWidth  + 0.1 * innerWidth,
            Math.random() * 0.6 * innerHeight + 0.05 * innerHeight
        );
    }, 900);
    setTimeout(() => clearInterval(iv), 14000);

    (function frame() {
        ctx.fillStyle = 'rgba(8,8,22,0.18)';
        ctx.fillRect(0, 0, cvs.width, cvs.height);
        for (let i = sparks.length - 1; i >= 0; i--) {
            sparks[i].step(); sparks[i].paint();
            if (sparks[i].life <= 0) sparks.splice(i, 1);
        }
        requestAnimationFrame(frame);
    })();
})();
</script>
</body>
</html>
