/* Greeting card scenes. Each one is painted live on a canvas: a fixed backdrop, things that move, sparks that leave
   trails, and lights that gather into words. Used by the card itself, the studio, and the pictures people save. */
window.Cards = window.Cards || {};
(() => {
    const TAU = Math.PI * 2;
    const rand = (a = 1, b) => b === undefined ? Math.random() * a : a + Math.random() * (b - a);
    const pick = list => list[Math.floor(Math.random() * list.length)];
    const clamp = (value, low = 0, high = 1) => Math.max(low, Math.min(high, value));
    const ease = x => 1 - Math.pow(1 - clamp(x), 3);
    const sheet = (width, height) => Object.assign(document.createElement('canvas'), { width: Math.max(1, Math.round(width)), height: Math.max(1, Math.round(height)) });

    /* Repeatable randomness, so a backdrop looks the same after the phone is turned. */
    const seeded = seed => () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };

    const glows = new Map();
    const glow = colour => {
        if (glows.has(colour)) return glows.get(colour);
        const image = sheet(64, 64), ctx = image.getContext('2d'), light = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
        light.addColorStop(0, '#fff'); light.addColorStop(.07, '#fff'); light.addColorStop(.2, colour); light.addColorStop(.35, colour + '66'); light.addColorStop(1, colour + '00');
        ctx.fillStyle = light; ctx.fillRect(0, 0, 64, 64);
        glows.set(colour, image);
        return image;
    };
    const puffs = new Map();
    const puff = colour => {
        if (puffs.has(colour)) return puffs.get(colour);
        const image = sheet(64, 64), ctx = image.getContext('2d'), cloud = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
        cloud.addColorStop(0, colour + 'ee'); cloud.addColorStop(.5, colour + '77'); cloud.addColorStop(1, colour + '00');
        ctx.fillStyle = cloud; ctx.fillRect(0, 0, 64, 64);
        puffs.set(colour, image);
        return image;
    };
    const wash = (ctx, w, h, stops, y0 = 0, y1 = h) => {
        const fill = ctx.createLinearGradient(0, y0, 0, y1);
        stops.forEach(([at, colour]) => fill.addColorStop(at, colour));
        ctx.fillStyle = fill; ctx.fillRect(0, y0, w, y1 - y0);
    };
    const stars = (ctx, w, h, count, random) => {
        for (let i = 0; i < count; i++) {
            ctx.globalAlpha = .15 + random() * .75; ctx.fillStyle = random() > .8 ? '#ffe9c4' : '#dfe6ff';
            const size = (random() ** 3 * 1.7 + .5) * w / 420 ** 1; ctx.beginPath(); ctx.arc(random() * w, random() ** 1.4 * h, Math.min(size, 2.6), 0, TAU); ctx.fill();
        }
        ctx.globalAlpha = 1;
    };
    /* A mountain line: a few waves of different length, added together. */
    const ridge = (ctx, w, base, height, colour, random, rough = 1) => {
        const waves = Array.from({ length: 5 }, (_, i) => [random() * TAU, (1.1 + i * 1.7) * (.7 + random() * .6), 1 / (1 + i * 1.25)]);
        ctx.fillStyle = colour; ctx.beginPath(); ctx.moveTo(0, base + height * 4);
        for (let x = 0; x <= w + 4; x += 4) {
            const at = x / Math.max(w, 700) * TAU;
            let y = waves.reduce((sum, [phase, speed, size]) => sum + Math.sin(at * speed + phase) * size, 0);
            y += rough * .12 * Math.abs(Math.sin(at * 23 + waves[0][0]));
            ctx.lineTo(x, base - (y + 1.3) * height * .42);
        }
        ctx.lineTo(w, base + height * 4); ctx.closePath(); ctx.fill();
    };

    /* ───────────── Scenes ───────────── */
    const FIRE = ['#ffd27a', '#ff6f61', '#7fd8ff', '#c79bff', '#8effc1', '#ff9ad1', '#fff0c9'];

    const midnight = {
        words: ['#ffc861', '#ffe3a6'], horizon: .77,
        paint(ctx, w, h, stage) {
            const random = seeded(77), sea = h * this.horizon;
            wash(ctx, w, h, [[0, '#050823'], [.42, '#121a52'], [.72, '#3f2a77'], [.9, '#9a4579'], [1, '#e58a6d']], 0, sea);
            stars(ctx, w, sea * .7, Math.round(w * h / 5200), random);
            const unit = Math.max(w / 26, 15);
            const block = (x, width, height, shade, lit) => {
                ctx.fillStyle = shade; ctx.fillRect(x, sea - height, width + 1, height);
                const crown = random();
                if (crown > .82) { ctx.beginPath(); ctx.arc(x + width / 2, sea - height, width * .36, Math.PI, 0); ctx.fill(); ctx.fillRect(x + width / 2 - 1, sea - height - width * .8, 2, width * .5); }
                else if (crown > .6) { ctx.beginPath(); ctx.moveTo(x, sea - height); ctx.lineTo(x + width / 2, sea - height - width * .7); ctx.lineTo(x + width, sea - height); ctx.fill(); }
                else if (crown > .4) { ctx.fillRect(x + width * .2, sea - height - unit * .5, width * .6, unit * .6); ctx.fillRect(x + width / 2 - 1, sea - height - unit * 1.7, 2, unit * 1.5); }
                const gap = Math.max(5, unit * .3);
                for (let wx = x + gap * .7; wx < x + width - gap * .6; wx += gap) for (let wy = sea - height + gap; wy < sea - gap * .5; wy += gap * 1.25) {
                    if (random() > lit) continue;
                    ctx.fillStyle = pick2(random, ['#ffcf7d', '#ffe6b0', '#ff9f5a', '#a9c8ff']); ctx.globalAlpha = .35 + random() * .6; ctx.fillRect(wx, wy, gap * .42, gap * .55); ctx.globalAlpha = 1;
                }
            };
            for (let x = -unit; x < w + unit;) { const width = unit * (.8 + random() * 1.1); block(x, width, h * (.07 + random() * .13), '#2b2163', .16); x += width; }
            for (let x = -unit; x < w + unit;) { const width = unit * (1 + random() * 1.5); block(x, width, h * (.03 + random() * .105), '#0b0d2c', .34); x += width + (random() > .75 ? unit * .3 : 0); }
            // The water repeats the sky, darker and squeezed.
            ctx.save(); ctx.translate(0, sea); ctx.scale(1, -(h - sea) / (sea * .5)); ctx.drawImage(ctx.canvas, 0, sea * .5 * stage.scale, ctx.canvas.width, sea * .5 * stage.scale, 0, -sea * .5, w, sea * .5); ctx.restore();
            wash(ctx, w, h, [[0, '#0a0c2e88'], [1, '#04061cf2']], sea, h);
            ctx.fillStyle = '#ffc98a55'; ctx.fillRect(0, sea - 1, w, 1.5);
        },
        start(stage) { stage.next = .2; },
        move(stage, dt) {
            if ((stage.next -= dt) < 0 && !stage.quiet) { stage.rocket(rand(.12, .88) * stage.w, rand(.12, .44) * stage.h); stage.next = rand(.5, 1.5) * (stage.calm ? 2.4 : 1) / (1 + stage.energy * .6); }
        },
        front(ctx, stage) {
            const { w, h, t } = stage, sea = h * this.horizon, deep = h - sea;
            ctx.save(); ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = .5;
            const rows = 14, light = stage.light;
            for (let i = 0; i < rows; i++) { // Slices slide sideways, which reads as ripples.
                const from = (1 - (i + 1) / rows) * light.height * this.horizon, tall = light.height * this.horizon / rows;
                ctx.save(); ctx.translate(Math.sin(t * 1.7 + i * 1.3) * (2 + i * .7), sea + deep * (i + 1) / rows); ctx.scale(1, -1);
                ctx.drawImage(light, 0, from, light.width, tall, 0, 0, w, deep / rows + .5); ctx.restore();
            }
            ctx.restore();
            ctx.strokeStyle = '#ffd9a0'; ctx.lineWidth = 1;
            for (let i = 0; i < 16; i++) {
                const y = sea + deep * ((i * .618) % 1) ** 1.3, x = w * ((i * .377 + t * .004 * (i % 3 + 1)) % 1);
                ctx.globalAlpha = .12 + .1 * Math.sin(t * 1.4 + i * 2); ctx.beginPath(); ctx.moveTo(x, y); ctx.lineTo(x + w * (.03 + .05 * ((i * .73) % 1)), y); ctx.stroke();
            }
            ctx.globalAlpha = 1;
        },
        tap(stage, x, y) { stage.rocket(x, Math.min(y, stage.h * .6), true); },
        climax(stage) { for (let i = 0; i < 9; i++) stage.later(i * .16, () => stage.burst(rand(.1, .9) * stage.w, rand(.1, .5) * stage.h)); },
    };
    const pick2 = (random, list) => list[Math.floor(random() * list.length)];

    let lanternArt = null;
    const lantern = () => {
        if (lanternArt) return lanternArt;
        const image = sheet(120, 160), ctx = image.getContext('2d');
        const halo = ctx.createRadialGradient(60, 88, 4, 60, 84, 60); halo.addColorStop(0, '#ffb95acc'); halo.addColorStop(.5, '#ff8a3a44'); halo.addColorStop(1, '#ff6a2a00');
        ctx.fillStyle = halo; ctx.fillRect(0, 0, 120, 160);
        const paper = ctx.createLinearGradient(0, 38, 0, 122); paper.addColorStop(0, '#e8642a'); paper.addColorStop(.45, '#ff9f45'); paper.addColorStop(1, '#fff0ae');
        ctx.fillStyle = paper; ctx.beginPath(); ctx.moveTo(36, 52); ctx.quadraticCurveTo(60, 26, 84, 52); ctx.quadraticCurveTo(88, 90, 76, 120); ctx.lineTo(44, 120); ctx.quadraticCurveTo(32, 90, 36, 52); ctx.fill();
        ctx.strokeStyle = '#c8461a55'; ctx.lineWidth = 1.5; [48, 60, 72].forEach(x => { ctx.beginPath(); ctx.moveTo(60 + (x - 60) * .5, 40); ctx.quadraticCurveTo(60 + (x - 60) * 1.6, 80, 60 + (x - 60) * 1.05, 120); ctx.stroke(); });
        ctx.fillStyle = '#fffbe0'; ctx.beginPath(); ctx.ellipse(60, 116, 9, 6, 0, 0, TAU); ctx.fill();
        return lanternArt = image;
    };
    const lanterns = {
        words: ['#ffb35c', '#ffe2ae'], horizon: .74,
        paint(ctx, w, h) {
            const random = seeded(41), lake = h * this.horizon;
            wash(ctx, w, h, [[0, '#130f36'], [.36, '#3b1a52'], [.68, '#8f3454'], [.88, '#df6a48'], [1, '#ffbd73']], 0, lake);
            stars(ctx, w, lake * .55, Math.round(w * h / 9000), random);
            ridge(ctx, w, lake - h * .03, h * .15, '#7b3358', random); ridge(ctx, w, lake - h * .008, h * .095, '#4b2049', random); ridge(ctx, w, lake + h * .004, h * .045, '#24102f', random, 2.4);
            wash(ctx, w, h, [[0, '#e88a58'], [.12, '#a4465a'], [.5, '#47204f'], [1, '#160d33']], lake, h);
            ctx.globalAlpha = .5; ctx.fillStyle = '#24102f'; ctx.fillRect(0, lake, w, h * .012); ctx.globalAlpha = 1;
        },
        start(stage) { stage.flock = Array.from({ length: stage.calm ? 22 : 46 }, () => this.make(stage, rand(-.1, 1.05))); },
        make(stage, y, x = rand(), depth = rand() ** 1.6) { return { x: x * stage.w, y: y * stage.h, depth, size: (16 + depth * 46) * stage.unit, rise: (9 + depth * 20) * stage.unit, sway: rand(TAU), speed: rand(.3, .8) }; },
        move(stage, dt) {
            stage.flock.forEach(one => { one.y -= one.rise * dt * (1 + stage.energy * .7); one.x += Math.sin(stage.t * one.speed + one.sway) * 7 * dt * stage.unit; });
            stage.flock = stage.flock.filter(one => !(one.y < -one.size * 1.6 && one.guest));
            stage.flock.forEach(one => { if (one.y < -one.size * 1.6) Object.assign(one, this.make(stage, this.horizon + rand(.02, .14))); });
        },
        back(ctx, stage) {
            const art = lantern(), lake = stage.h * this.horizon;
            stage.flock.sort((a, b) => a.depth - b.depth).forEach(one => {
                const flicker = .86 + .14 * Math.sin(stage.t * 5 + one.sway * 3), wide = one.size * 1.5, tall = one.size * 2, near = clamp((lake + stage.h * .12 - one.y) / (stage.h * .1));
                if (one.y < lake) { // Its light on the water.
                    ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = .13 * flicker * (.4 + one.depth); ctx.drawImage(glow('#ff9a4a'), one.x - wide * .3, lake + (lake - one.y) * .3, wide * .6, tall * 1.7); ctx.globalCompositeOperation = 'source-over';
                }
                ctx.globalAlpha = flicker * (.45 + one.depth * .55) * (one.guest ? 1 : .3 + near * .7);
                ctx.save(); ctx.translate(one.x, one.y); ctx.rotate(Math.sin(stage.t * one.speed + one.sway) * .07); ctx.drawImage(art, -wide / 2, -tall / 2, wide, tall); ctx.restore();
            });
            ctx.globalAlpha = 1;
        },
        tap(stage, x, y) { stage.flock.push({ ...this.make(stage, 0, 0, .9), x, y, rise: 58 * stage.unit, guest: true }); stage.embers(x, y, 12, '#ffb35c'); },
        climax(stage) { for (let i = 0; i < 26; i++) stage.later(i * .07, () => stage.flock.push({ ...this.make(stage, rand(.8, 1.08)), rise: rand(60, 120) * stage.unit, guest: true })); },
    };

    const RANGOLI = [ // radius, petals, length, width, colour, shape
        [0, 1, .1, .1, '#ffb31a', 'dot'], [.1, 8, .12, .075, '#fff3dc', 'petal'], [.2, 8, .13, .1, '#ff3d5a', 'petal'], [.17, 16, .02, .02, '#ffd75e', 'dot'],
        [.32, 16, .12, .072, '#ffb31a', 'petal'], [.4, 16, .1, .05, '#16b8a6', 'petal'], [.47, 32, .016, .016, '#fff3dc', 'dot'], [.5, 16, .17, .115, '#ff6a2b', 'petal'], [.53, 16, .1, .06, '#ffe28a', 'petal'],
        [.68, 32, .1, .06, '#f34f9b', 'petal'], [.8, 32, .022, .022, '#fff3dc', 'dot'], [.83, 32, .13, .05, '#7d5cff', 'petal'], [.985, 64, .011, .011, '#ffd75e', 'dot'],
    ];
    const MARIGOLD = ['#ff9d1c', '#ffc02e', '#ff7a1a', '#f2476a', '#fff0d0'];
    const rangoli = {
        words: ['#ffd763', '#fff1c4'], busy: .95,
        paint(ctx, w, h) {
            const random = seeded(9), floor = ctx.createRadialGradient(w / 2, h * .46, 0, w / 2, h * .5, Math.hypot(w, h) * .58);
            floor.addColorStop(0, '#a8175c'); floor.addColorStop(.5, '#74104c'); floor.addColorStop(1, '#2d0628'); ctx.fillStyle = floor; ctx.fillRect(0, 0, w, h);
            for (let i = 0; i < w * h / 260; i++) { ctx.globalAlpha = random() * .1; ctx.fillStyle = random() > .5 ? '#ffb0d0' : '#1c0018'; ctx.fillRect(random() * w, random() * h, 1.6, 1.6); }
            ctx.globalAlpha = 1;
        },
        start(stage) {
            stage.drawn = stage.still ? 1 : 0; stage.art = null; stage.petals = Array.from({ length: stage.calm ? 10 : 26 }, () => this.petal(stage, rand(-.1, 1)));
            stage.radius = Math.min(stage.w * .485, stage.h * .36); stage.centre = [stage.w / 2, stage.h * (stage.w > stage.h ? .5 : .46)];
        },
        petal(stage, y, x = rand()) { return { x: x * stage.w, y: y * stage.h, vx: rand(-8, 8), vy: rand(26, 62) * stage.unit, turn: rand(TAU), spin: rand(-2, 2), size: rand(5, 11) * stage.unit, colour: pick(MARIGOLD) }; },
        design(ctx, radius, progress) {
            RANGOLI.forEach(([at, count, length, width, colour, form], ring) => {
                const mine = clamp(progress * (RANGOLI.length + 2.5) - ring, 0, 1.6);
                for (let i = 0; i < count; i++) {
                    const grown = ease((mine - i / count * .6) / .6);
                    if (!grown) continue;
                    ctx.save(); ctx.rotate(i / count * TAU + (ring % 2 ? Math.PI / count : 0)); ctx.translate(0, -at * radius); ctx.scale(grown, grown); ctx.fillStyle = colour;
                    ctx.beginPath();
                    if (form === 'dot') ctx.arc(0, 0, length * radius, 0, TAU);
                    else { const l = length * radius, s = width * radius; ctx.moveTo(0, 0); ctx.bezierCurveTo(s, -l * .3, s * .75, -l * .8, 0, -l); ctx.bezierCurveTo(-s * .75, -l * .8, -s, -l * .3, 0, 0); }
                    ctx.fill();
                    if (form === 'petal' && width > .07) { ctx.globalAlpha = .55; ctx.fillStyle = '#fff3dc'; ctx.beginPath(); ctx.ellipse(0, -length * radius * .5, width * radius * .14, length * radius * .24, 0, 0, TAU); ctx.fill(); ctx.globalAlpha = 1; }
                    ctx.restore();
                }
            });
        },
        bake(stage) { // Once finished it never changes, so it is kept as a picture with the grain of coloured powder.
            const size = stage.radius * 2.1 * stage.scale, image = sheet(size, size), ctx = image.getContext('2d'), random = seeded(5);
            ctx.translate(size / 2, size / 2); ctx.scale(stage.scale, stage.scale); this.design(ctx, stage.radius, 1.2); ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.globalCompositeOperation = 'destination-out';
            for (let i = 0; i < size * size / 26; i++) { ctx.globalAlpha = random() * .5; ctx.fillRect(random() * size, random() * size, 1.4 * stage.scale, 1.4 * stage.scale); }
            stage.art = image;
        },
        move(stage, dt) {
            if (stage.drawn < 1.2) stage.drawn += dt / 6.5;
            stage.petals.forEach(one => { one.y += one.vy * dt; one.x += (one.vx + Math.sin(stage.t + one.turn) * 14) * dt; one.turn += one.spin * dt; if (one.y > stage.h + 20) one.guest ? one.gone = true : Object.assign(one, this.petal(stage, -.05)); });
            stage.petals = stage.petals.filter(one => !one.gone);
        },
        back(ctx, stage) {
            const [x, y] = stage.centre, { radius, t } = stage;
            if (!stage.art && stage.drawn >= 1) this.bake(stage);
            ctx.save(); ctx.translate(x, y);
            if (stage.art) ctx.drawImage(stage.art, -radius * 1.05, -radius * 1.05, radius * 2.1, radius * 2.1); else this.design(ctx, radius, stage.drawn);
            ctx.restore();
            const lamps = 14, across = stage.w > stage.h ? 1.17 : 1.0, up = stage.w > stage.h ? 1.0 : 1.24;
            for (let i = 0; i < lamps; i++) {
                const lit = ease(stage.drawn * 6 - 1 - i * .22), angle = i / lamps * TAU - Math.PI / 2 + Math.PI / lamps;
                if (lit) this.lamp(ctx, clamp(x + Math.cos(angle) * radius * across * 1.06, 20 * stage.unit, stage.w - 20 * stage.unit), y + Math.sin(angle) * radius * up, 15 * stage.unit, lit * (.86 + .14 * Math.sin(t * 9 + i * 7) + stage.energy * .25), t * 7 + i);
            }
        },
        lamp(ctx, x, y, s, lit, phase) {
            ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = .5 * Math.min(1, lit); const halo = s * 7 * lit; ctx.drawImage(glow('#ff9a3c'), x - halo / 2, y - s * .8 - halo / 2, halo, halo); ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = 1;
            ctx.fillStyle = '#a13c18'; ctx.beginPath(); ctx.moveTo(x - s, y - s * .12); ctx.quadraticCurveTo(x, y + s * 1.35, x + s, y - s * .12); ctx.closePath(); ctx.fill();
            ctx.fillStyle = '#d8682b'; ctx.beginPath(); ctx.ellipse(x, y - s * .1, s, s * .3, 0, 0, TAU); ctx.fill(); ctx.fillStyle = '#ffcf6b'; ctx.beginPath(); ctx.ellipse(x, y - s * .08, s * .76, s * .18, 0, 0, TAU); ctx.fill();
            const lean = Math.sin(phase) * s * .14, tall = s * 1.35 * lit;
            [['#ff8a1f', 1], ['#ffe08a', .62], ['#fff', .3]].forEach(([colour, k]) => { ctx.fillStyle = colour; ctx.beginPath(); ctx.moveTo(x, y - s * .02); ctx.quadraticCurveTo(x + s * .5 * k, y - tall * .4 * k, x + lean, y - s * .1 - tall * k); ctx.quadraticCurveTo(x - s * .5 * k, y - tall * .4 * k, x, y - s * .02); ctx.fill(); });
        },
        front(ctx, stage) {
            stage.petals.forEach(one => { ctx.save(); ctx.translate(one.x, one.y); ctx.rotate(one.turn); ctx.scale(1, .45 + .4 * Math.abs(Math.sin(one.turn * 1.3))); ctx.fillStyle = one.colour; ctx.beginPath(); ctx.ellipse(0, 0, one.size, one.size * .62, 0, 0, TAU); ctx.fill(); ctx.restore(); });
        },
        tap(stage, x, y) { for (let i = 0; i < 16; i++) { const angle = rand(TAU), speed = rand(20, 150); stage.petals.push({ ...this.petal(stage, 0), x: x + Math.cos(angle) * speed * .25, y: y + Math.sin(angle) * speed * .25, vx: Math.cos(angle) * speed * .5, guest: true }); } },
        climax(stage) { stage.drawn = Math.max(stage.drawn, .55); for (let i = 0; i < 70; i++) stage.later(i * .025, () => stage.petals.push({ ...this.petal(stage, rand(-.25, -.02)), vy: rand(90, 210) * stage.unit, guest: true })); },
    };

    const snow = {
        words: ['#6dffd0', '#d4fff2'],
        paint(ctx, w, h, stage) {
            const random = seeded(23), u = stage.unit;
            wash(ctx, w, h, [[0, '#030d1c'], [.45, '#08293a'], [.75, '#14555a'], [1, '#2a7a72']]); stars(ctx, w, h * .6, Math.round(w * h / 4200), random);
            ridge(ctx, w, h * .74, h * .15, '#0f3f4d', random); ridge(ctx, w, h * .78, h * .08, '#0a2c3a', random, 4);
            const pine = (x, base, size, colour, frost) => {
                ctx.fillStyle = colour; ctx.fillRect(x - size * .03, base - size * .1, size * .06, size * .12);
                for (let tier = 0; tier < 5; tier++) { const y = base - size * (.08 + tier * .18), half = size * (.27 - tier * .045); ctx.fillStyle = colour; ctx.beginPath(); ctx.moveTo(x - half, y); ctx.quadraticCurveTo(x, y - size * .06, x + half, y); ctx.lineTo(x, y - size * .3); ctx.fill(); if (frost) { ctx.fillStyle = frost; ctx.beginPath(); ctx.moveTo(x - half * .62, y - size * .09); ctx.quadraticCurveTo(x - half * .1, y - size * .1, x, y - size * .3); ctx.lineTo(x - half * .05, y - size * .13); ctx.fill(); } }
            };
            for (let i = 0; i < 26; i++) pine(random() * w, h * (.8 + random() * .02), (46 + random() * 46) * u, '#08303a');
            const hill = (base, bend, top, bottom) => { const fill = ctx.createLinearGradient(0, base - bend, 0, h); fill.addColorStop(0, top); fill.addColorStop(1, bottom); ctx.fillStyle = fill; ctx.beginPath(); ctx.moveTo(0, base); ctx.bezierCurveTo(w * .3, base - bend, w * .6, base + bend * .7, w, base - bend * .4); ctx.lineTo(w, h); ctx.lineTo(0, h); ctx.fill(); };
            hill(h * .815, h * .03, '#a9d6d8', '#3f7f8b');
            const cx = w * .68, cy = h * .835, s = 62 * u; stage.cabin = [cx + s * .42, cy - s * 1.12];
            ctx.fillStyle = '#3a1f1c'; ctx.fillRect(cx - s * .6, cy - s * .62, s * 1.2, s * .64); ctx.fillStyle = '#2a1413'; for (let i = 1; i < 6; i++) ctx.fillRect(cx - s * .6, cy - s * .62 + i * s * .107, s * 1.2, 1.3);
            ctx.fillStyle = '#4a2a25'; ctx.fillRect(cx + s * .33, cy - s * 1.1, s * .17, s * .36);
            ctx.fillStyle = '#eefafa'; ctx.beginPath(); ctx.moveTo(cx - s * .8, cy - s * .55); ctx.lineTo(cx, cy - s * 1.2); ctx.lineTo(cx + s * .8, cy - s * .55); ctx.quadraticCurveTo(cx + s * .4, cy - s * .7, cx, cy - s * 1.0); ctx.quadraticCurveTo(cx - s * .4, cy - s * .7, cx - s * .8, cy - s * .55); ctx.fill(); ctx.fillRect(cx + s * .31, cy - s * 1.14, s * .21, s * .06);
            [[-.42, .3], [.16, .3]].forEach(([x, wide]) => { ctx.fillStyle = '#ffd27a'; ctx.fillRect(cx + x * s, cy - s * .45, wide * s, s * .26); ctx.fillStyle = '#3a1f1c'; ctx.fillRect(cx + (x + wide / 2) * s - 1, cy - s * .45, 2, s * .26); ctx.fillRect(cx + x * s, cy - s * .33, wide * s, 2); });
            ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = .6; ctx.drawImage(glow('#ff9a3c'), cx - s * 1.6, cy - s * 1.5, s * 3.2, s * 2.6); ctx.globalAlpha = .35; ctx.drawImage(glow('#ffb35c'), cx - s * 1.2, cy - s * .1, s * 2.4, s * .7); ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = 1;
            hill(h * .9, -h * .035, '#e4f5f4', '#7fb3bb');
            pine(w * .1, h * .94, 190 * u, '#0c3b41', '#dff3f2'); pine(w * .25, h * .925, 120 * u, '#0e444a', '#dff3f2'); pine(w * .95, h * .95, 160 * u, '#0c3b41', '#dff3f2');
        },
        start(stage) {
            stage.flakes = Array.from({ length: stage.calm ? 50 : 130 }, () => this.flake(stage, rand())); stage.veil = sheet(110, 80);
            stage.bright = .75;
        },
        flake(stage, y, x = rand()) { const depth = rand(); return { x: x * stage.w, y: y * stage.h, r: (.7 + depth * 2.6) * stage.unit, vy: (16 + depth * 44) * stage.unit, sway: rand(TAU), depth }; },
        move(stage, dt) {
            stage.bright += (.72 + stage.energy * .5 - stage.bright) * dt * 1.5;
            stage.flakes.forEach(one => { one.y += one.vy * dt; one.x += (Math.sin(stage.t * .7 + one.sway) * 16 + (one.vx || 0)) * dt; if (one.vx) one.vx *= .97; if (one.y > stage.h + 6) one.guest ? one.gone = true : Object.assign(one, this.flake(stage, -.02)); });
            stage.flakes = stage.flakes.filter(one => !one.gone);
        },
        back(ctx, stage) {
            const { veil, t, w, h } = stage, v = veil.getContext('2d'); v.globalCompositeOperation = 'source-over'; v.clearRect(0, 0, 110, 80); v.globalCompositeOperation = 'lighter';
            [['#28f0a0', .0, 34, .9], ['#36c8ff', 2.1, 26, .55], ['#b06bff', 4.4, 20, .5]].forEach(([colour, shift, tall, strong]) => {
                for (let x = 0; x < 110; x++) {
                    const y = 34 + Math.sin(x * .05 + t * .16 + shift) * 13 + Math.sin(x * .117 - t * .11 + shift * 2) * 6, fold = .5 + .5 * Math.sin(x * .33 + t * .5 + shift + Math.sin(x * .09 + t * .2) * 3);
                    const high = tall * (.6 + fold * .8); v.globalAlpha = clamp(strong * stage.bright * (.42 + fold * .95) * Math.sin(Math.PI * (x + 6) / 122));
                    v.drawImage(curtain(colour), 0, 0, 1, 64, x, y - high, 1.4, high * 1.25);
                }
            });
            ctx.globalCompositeOperation = 'lighter'; ctx.imageSmoothingQuality = 'high'; ctx.drawImage(veil, 0, -h * .03, w, h * .72);
            const [sx, sy] = stage.cabin; ctx.globalCompositeOperation = 'source-over';
            for (let i = 0; i < 7; i++) { const age = (t * .13 + i / 7) % 1, size = (10 + age * 46) * stage.unit; ctx.globalAlpha = .22 * (1 - age); ctx.drawImage(puff('#cfe6ea'), sx + Math.sin(age * 5 + i) * 9 * stage.unit + age * 24 * stage.unit - size / 2, sy - age * 110 * stage.unit - size / 2, size, size); }
            ctx.globalAlpha = 1;
        },
        front(ctx, stage) { ctx.fillStyle = '#fff'; stage.flakes.forEach(one => { ctx.globalAlpha = .35 + one.depth * .6; ctx.beginPath(); ctx.arc(one.x, one.y, one.r, 0, TAU); ctx.fill(); }); ctx.globalAlpha = 1; },
        tap(stage, x, y) { stage.embers(x, y, 14, '#bffff0'); for (let i = 0; i < 20; i++) { const angle = rand(TAU), speed = rand(20, 160); stage.flakes.push({ ...this.flake(stage, 0), x, y: y + Math.sin(angle) * speed * .3, vx: Math.cos(angle) * speed, guest: true }); } },
        climax(stage) { stage.bright = 2.4; for (let i = 0; i < 12; i++) stage.later(i * .22, () => stage.shooting()); },
    };
    const strips = new Map();
    const curtain = colour => {
        if (!strips.has(colour)) { const image = sheet(1, 64), ctx = image.getContext('2d'), fill = ctx.createLinearGradient(0, 0, 0, 64); fill.addColorStop(0, colour + '00'); fill.addColorStop(.72, colour + 'cc'); fill.addColorStop(.86, colour); fill.addColorStop(1, colour + '00'); ctx.fillStyle = fill; ctx.fillRect(0, 0, 1, 64); strips.set(colour, image); }
        return strips.get(colour);
    };

    const GULAL = ['#e5236d', '#ff8a1f', '#6a3bd8', '#0f9c8d', '#f4b400'];
    const sunrise = {
        words: ['#c2185b', '#e2521d', '#6a2bb8'], solid: true,
        paint(ctx, w, h) {
            wash(ctx, w, h, [[0, '#3f8fc0'], [.26, '#8fc3d4'], [.46, '#fbd9ae'], [.66, '#ffb877'], [.8, '#ff9466'], [1, '#ff9466']]);
        },
        start(stage) {
            const { w, h, scale } = stage, random = seeded(64); stage.up = stage.still ? 1 : 0; stage.dust = [];
            stage.hills = [['#f39a77', .7, .11], ['#c9687a', .77, .1], ['#84406f', .845, .085], ['#3d2150', .925, .07]].map(([colour, base, tall], i) => {
                const image = sheet(w * scale, h * scale), ctx = image.getContext('2d'); ctx.scale(scale, scale); ridge(ctx, w, h * base, h * tall, colour, random, i * .5);
                const mist = ctx.createLinearGradient(0, h * (base - tall * .6), 0, h * (base + .09)); mist.addColorStop(0, '#ffe0b800'); mist.addColorStop(1, ['#ffd7ad', '#f9b08e', '#c57e8a', '#3d2150'][i] + 'bb'); ctx.globalCompositeOperation = 'source-atop'; ctx.fillStyle = mist; ctx.fillRect(0, 0, w, h); return image;
            });
            stage.kites = [['#e5236d', '#ffd23f'], ['#0f9c8d', '#fff3dc'], ['#6a3bd8', '#ff8a1f'], ['#ff5a36', '#fff3dc'], ['#1769c2', '#ffd23f'], ['#d81b60', '#7fe0d0']].map((colours, i) => ({ colours, x: [.16, .83, .34, .68, .07, .93][i], y: [.2, .15, .1, .28, .42, .4][i], size: [25, 30, 17, 19, 16, 15][i] * stage.unit, phase: i * 1.9 }));
            stage.birds = Array.from({ length: 9 }, (_, i) => ({ x: -.1 - i * .03, y: .3 + Math.abs(i - 4) * .013, phase: i * .7 }));
        },
        move(stage, dt) { stage.up = Math.min(1, stage.up + dt / 9); stage.birds.forEach(one => { one.x += dt * .03; if (one.x > 1.15) one.x -= 1.5; }); stage.dust.forEach(one => { one.age += dt / one.life; one.x += one.vx * dt; one.y += one.vy * dt; one.vx *= .97; one.vy = one.vy * .97 + 5 * dt; }); stage.dust = stage.dust.filter(one => one.age < 1); },
        back(ctx, stage) {
            const { w, h, t, unit } = stage, sx = w * .5, sy = h * (.74 - .2 * ease(stage.up)), r = 52 * unit;
            ctx.save(); ctx.translate(sx, sy); ctx.globalCompositeOperation = 'soft-light';
            for (let i = 0; i < 18; i++) { ctx.save(); ctx.rotate(i / 18 * TAU + t * .018); ctx.globalAlpha = (.3 + .14 * Math.sin(t * .8 + i * 2.4)) * stage.up; ctx.fillStyle = '#fff6da'; ctx.beginPath(); ctx.moveTo(-r * .16, 0); ctx.lineTo(-h * .09, -h); ctx.lineTo(h * .09, -h); ctx.lineTo(r * .16, 0); ctx.fill(); ctx.restore(); }
            ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = .85; const halo = r * (7 + stage.energy); ctx.drawImage(puff('#ffe9ad'), -halo / 2, -halo / 2, halo, halo); ctx.globalAlpha = 1;
            const disc = ctx.createLinearGradient(0, -r, 0, r); disc.addColorStop(0, '#fffbe4'); disc.addColorStop(1, '#ffd35c'); ctx.fillStyle = disc; ctx.beginPath(); ctx.arc(0, 0, r, 0, TAU); ctx.fill(); ctx.restore();
            ctx.strokeStyle = '#5a2b4e'; ctx.lineWidth = 1.7 * unit; ctx.lineCap = 'round';
            stage.birds.forEach(one => { const flap = Math.sin(t * 6 + one.phase) * 4 * unit, x = one.x * w, y = one.y * h + Math.sin(t + one.phase) * 4, s = 7 * unit; ctx.beginPath(); ctx.moveTo(x - s, y - flap); ctx.quadraticCurveTo(x - s * .4, y - 2 * unit, x, y); ctx.quadraticCurveTo(x + s * .4, y - 2 * unit, x + s, y - flap); ctx.stroke(); });
            stage.hills.forEach((image, i) => { ctx.drawImage(image, 0, (1 - ease(stage.up * 1.6)) * h * .03 * (4 - i), w, h); });
            stage.kites.forEach(kite => {
                const x = kite.x * w + Math.sin(t * .55 + kite.phase) * 17 * unit, y = kite.y * h + Math.cos(t * .8 + kite.phase) * 12 * unit, s = kite.size, tilt = Math.sin(t * .9 + kite.phase) * .22 + (kite.x < .5 ? .25 : -.25);
                ctx.strokeStyle = '#5a2b4e66'; ctx.lineWidth = .8; ctx.beginPath(); ctx.moveTo(x, y); ctx.quadraticCurveTo(x + (w / 2 - x) * .2, h * .72, w * (.3 + kite.x * .4), h * .99); ctx.stroke();
                ctx.save(); ctx.translate(x, y); ctx.rotate(tilt); const half = (points, colour) => { ctx.fillStyle = colour; ctx.beginPath(); points.forEach(([px, py]) => ctx.lineTo(px * s, py * s)); ctx.fill(); };
                half([[0, -1.15], [.88, 0], [0, 1.15], [-.88, 0]], kite.colours[0]); half([[0, -1.15], [.88, 0], [0, 0]], kite.colours[1]); half([[0, 1.15], [-.88, 0], [0, 0]], kite.colours[1]); half([[0, 1.05], [.26, 1.55], [-.26, 1.55]], kite.colours[0]);
                ctx.strokeStyle = kite.colours[0]; ctx.lineWidth = 1.6; ctx.beginPath(); ctx.moveTo(0, s * 1.5); for (let k = 1; k < 12; k++) ctx.lineTo(Math.sin(t * 3 + k * .7 + kite.phase) * s * .13 * (k / 5), s * (1.5 + k * .16)); ctx.stroke(); ctx.restore();
            });
        },
        front(ctx, stage) { stage.dust.forEach(one => { const size = one.size * (.4 + ease(one.age) * 1.2); ctx.globalAlpha = (1 - one.age) * .75; ctx.drawImage(puff(one.colour), one.x - size / 2, one.y - size / 2, size, size); }); ctx.globalAlpha = 1; },
        throwDust(stage, x, y, colour, count = 16, force = 1) { for (let i = 0; i < count; i++) { const angle = rand(TAU), speed = rand(20, 190) * force * stage.unit; stage.dust.push({ x, y, vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed, size: rand(30, 95) * stage.unit, colour, age: 0, life: rand(1.6, 3) }); } },
        tap(stage, x, y) { this.throwDust(stage, x, y, pick(GULAL)); },
        climax(stage) { [.12, .88, .3, .7, .5].forEach((x, i) => stage.later(i * .2, () => this.throwDust(stage, x * stage.w, rand(.5, .75) * stage.h, GULAL[i], 18, 1.7))); },
    };

    const CONFETTI = ['#ff3f8e', '#ffd23f', '#35e0ff', '#fff6ea', '#9b6bff', '#ff7a2f'];
    const party = {
        words: ['#ff6fb0', '#ffdc7a', '#7fdcff'], busy: .5,
        paint(ctx, w, h) {
            wash(ctx, w, h, [[0, '#1a0316'], [.45, '#5a0b3c'], [.78, '#a3164f'], [1, '#a3164f']]); const floor = h * .8; wash(ctx, w, h, [[0, '#d3295f'], [.2, '#6d0f45'], [1, '#1c0418']], floor, h);
            ctx.strokeStyle = '#ffb0d022'; for (let i = -14; i <= 14; i++) { ctx.beginPath(); ctx.moveTo(w / 2 + i * w * .05, floor); ctx.lineTo(w / 2 + i * w * .24, h); ctx.stroke(); } for (let i = 1; i < 8; i++) { const y = floor + (h - floor) * (i / 8) ** 1.9; ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(w, y); ctx.stroke(); }
        },
        start(stage) { stage.bits = Array.from({ length: stage.calm ? 16 : 46 }, () => this.bit(stage, rand())); stage.pulse = 0; stage.ball = [stage.w / 2, stage.h * .17, Math.min(stage.w * .17, stage.h * .1)]; },
        bit(stage, y, x = rand()) { return { x: x * stage.w, y: y * stage.h, vx: rand(-14, 14), vy: rand(40, 90) * stage.unit, turn: rand(TAU), spin: rand(-5, 5), size: rand(4, 8) * stage.unit, colour: pick(CONFETTI) }; },
        move(stage, dt) {
            stage.pulse = Math.max(stage.energy, stage.pulse - dt * 1.8);
            stage.bits.forEach(one => { one.vy += ((one.guest ? 85 : 62) * stage.unit - one.vy) * dt * 1.6; one.vx *= 1 - dt * .9; one.y += one.vy * dt; one.x += (one.vx + Math.sin(stage.t * 2 + one.turn) * 12) * dt; one.turn += one.spin * dt; if (one.y > stage.h + 12) one.guest ? one.gone = true : Object.assign(one, this.bit(stage, -.03)); });
            stage.bits = stage.bits.filter(one => !one.gone);
        },
        back(ctx, stage) {
            const { w, h, t, pulse } = stage, [bx, by, r] = stage.ball; ctx.globalCompositeOperation = 'lighter';
            ['#ff3f8e', '#35a8ff', '#ffb02f', '#a05bff', '#2fe0b8'].forEach((colour, i) => { const angle = Math.sin(t * (.32 + i * .06) + i * 1.4) * 1.05 + (i - 2) * .2, long = h * 1.1, ex = bx + Math.sin(angle) * long, ey = by + Math.cos(angle) * long, wide = w * .17, beam = ctx.createLinearGradient(bx, by, ex, ey); beam.addColorStop(0, colour + '88'); beam.addColorStop(1, colour + '00'); ctx.globalAlpha = .34 + pulse * .55; ctx.fillStyle = beam; ctx.beginPath(); ctx.moveTo(bx, by); ctx.lineTo(ex - Math.cos(angle) * wide, ey + Math.sin(angle) * wide); ctx.lineTo(ex + Math.cos(angle) * wide, ey - Math.sin(angle) * wide); ctx.fill(); });
            for (let i = 0; i < 90; i++) { const spin = (i * .618 * TAU + t * .22) % TAU, lift = ((i * 37) % 90) / 90; if (Math.cos(spin) < -.15) continue; const x = w / 2 + Math.sin(spin) * w * .72, y = h * (.03 + lift * .84), size = (9 + (i % 5) * 3) * stage.unit; ctx.globalAlpha = (.2 + .5 * pulse + .12 * Math.sin(t * 3 + i)) * clamp(Math.cos(spin) + .3); ctx.drawImage(glow(CONFETTI[i % 5]), x - size, y - size * .7, size * 2, size * 1.4); }
            ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = 1; ctx.strokeStyle = '#f7c6da77'; ctx.lineWidth = 1.5; ctx.beginPath(); ctx.moveTo(bx, 0); ctx.lineTo(bx, by - r); ctx.stroke();
            const body = ctx.createRadialGradient(bx - r * .4, by - r * .4, r * .1, bx, by, r); body.addColorStop(0, '#f6dfec'); body.addColorStop(.5, '#a8739a'); body.addColorStop(1, '#2c0d2b'); ctx.fillStyle = body; ctx.beginPath(); ctx.arc(bx, by, r, 0, TAU); ctx.fill();
            const rows = 11; for (let row = 0; row < rows; row++) { const lat = (row + .5) / rows * Math.PI - Math.PI / 2, ring = Math.cos(lat), y = by + Math.sin(lat) * r, tall = Math.PI * r / rows * ring * .84 + 1, count = Math.max(5, Math.round(ring * 24)); for (let i = 0; i < count; i++) { const lon = (i / count * TAU + t * .4) % TAU, front = Math.cos(lon); if (front < .06) continue; const x = bx + Math.sin(lon) * ring * r, wide = TAU * r * ring / count * front * .84, shine = .5 + .5 * Math.sin(i * 12.9 + row * 78.2 + Math.floor(t * 5 + i * .7) * 1.7); ctx.fillStyle = shine > .9 ? '#ffffff' : [CONFETTI[(i + row) % 5], '#e9c5dc', '#7b4b78'][Math.floor(shine * 3)] || '#e9c5dc'; ctx.globalAlpha = .38 + shine * .6; ctx.fillRect(x - wide / 2, y - Math.min(tall, r / 6.6) / 2, wide, Math.min(tall, r / 6.6)); } }
            // The ball goes dark while a name is written across it.
            const crossed = stage.written.some(word => !word.left && word.y < by + r * 1.2); stage.dark = (stage.dark || 0) + ((crossed ? 1 : 0) - (stage.dark || 0)) * .07; if (stage.dark > .01) { ctx.globalAlpha = stage.dark * .8; ctx.fillStyle = '#1b0417'; ctx.beginPath(); ctx.arc(bx, by, r * 1.03, 0, TAU); ctx.fill(); }
            ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = (.55 + pulse * .4) * (1 - stage.dark); for (let i = 0; i < 4; i++) { const at = t * .7 + i * 1.9, s = r * (.5 + .4 * Math.sin(t * 5 + i * 3)); ctx.drawImage(glow('#ffe3f0'), bx + Math.sin(at) * r * .7 - s, by + Math.cos(at * 1.3) * r * .6 - s, s * 2, s * 2); } ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over';
        },
        front(ctx, stage) { stage.bits.forEach(one => { ctx.save(); ctx.translate(one.x, one.y); ctx.rotate(one.turn); ctx.scale(1, Math.cos(one.turn * 1.7)); ctx.fillStyle = one.colour; ctx.fillRect(-one.size, -one.size * .5, one.size * 2, one.size); ctx.restore(); }); },
        blast(stage, x, y, count, angle, spread) { for (let i = 0; i < count; i++) { const a = angle + rand(-spread, spread), speed = rand(160, 720) * stage.unit; stage.bits.push({ ...this.bit(stage, 0), x, y, vx: Math.cos(a) * speed, vy: Math.sin(a) * speed, guest: true }); } },
        tap(stage, x, y) { this.blast(stage, x, y, 26, -Math.PI / 2, Math.PI); },
        climax(stage) { this.blast(stage, 0, stage.h * .82, 80, -1.05, .38); this.blast(stage, stage.w, stage.h * .82, 80, -Math.PI + 1.05, .38); },
    };

    /* Black and gold: art-deco rays, falling glitter, and bubbles rising as in a glass. */
    const GOLD = ['#ffe9a8', '#e8b64a', '#fff7dd', '#c98f2b', '#ffd36b'];
    const gala = {
        words: ['#ffd36b', '#fff2c2'],
        paint(ctx, w, h) {
            const random = seeded(23), base = ctx.createRadialGradient(w / 2, h * .2, 0, w / 2, h * .3, Math.hypot(w, h) * .8);
            base.addColorStop(0, '#5a3f14'); base.addColorStop(.32, '#2a1c0a'); base.addColorStop(1, '#080502'); ctx.fillStyle = base; ctx.fillRect(0, 0, w, h);
            const x = w / 2, y = h * 1.02, reach = Math.hypot(w, h) * 1.1, rays = 34;
            for (let i = 0; i <= rays; i++) { const angle = -Math.PI + i / rays * Math.PI, beam = ctx.createLinearGradient(x, y, x + Math.cos(angle) * reach, y + Math.sin(angle) * reach); beam.addColorStop(0, '#f1c66600'); beam.addColorStop(.25, '#f1c66655'); beam.addColorStop(.8, '#f1c66606'); ctx.strokeStyle = beam; ctx.lineWidth = i % 2 ? 1 : 2.4; ctx.beginPath(); ctx.moveTo(x, y); ctx.lineTo(x + Math.cos(angle) * reach, y + Math.sin(angle) * reach); ctx.stroke(); }
            const u = Math.min(w, h * .7); [.2, .27, .36, .385, .5].forEach((size, i) => { ctx.strokeStyle = '#f4cf7c'; ctx.globalAlpha = .75 - i * .12; ctx.lineWidth = i === 2 ? 5 : 1.6; ctx.beginPath(); ctx.arc(x, h, u * size, Math.PI, TAU); ctx.stroke(); });
            const sun = ctx.createRadialGradient(x, h, 0, x, h, u * .2); sun.addColorStop(0, '#fff0c0'); sun.addColorStop(1, '#c98a2a'); ctx.globalAlpha = 1; ctx.fillStyle = sun; ctx.beginPath(); ctx.arc(x, h, u * .185, Math.PI, TAU); ctx.fill();
            for (let i = 0; i < w * h / 1500; i++) { ctx.globalAlpha = random() * .5; ctx.fillStyle = '#ffe2a0'; ctx.fillRect(random() * w, random() * h, 1.3, 1.3); } ctx.globalAlpha = 1;
        },
        start(stage) { stage.bits = Array.from({ length: stage.calm ? 20 : 70 }, () => this.flake(stage, rand(-.1, 1))); stage.fizz = Array.from({ length: stage.calm ? 12 : 34 }, () => this.bubble(stage, rand())); },
        flake(stage, y, x = rand()) { return { x: x * stage.w, y: y * stage.h, vx: rand(-9, 9), vy: rand(24, 70) * stage.unit, turn: rand(TAU), spin: rand(-4, 4), size: rand(1.8, 5.4) * stage.unit, colour: pick(GOLD) }; },
        bubble(stage, y) { return { x: rand() * stage.w, y: y * stage.h, size: rand(1.5, 5) ** 1.3 * stage.unit, sway: rand(TAU), speed: rand(24, 72) * stage.unit }; },
        move(stage, dt) {
            stage.bits.forEach(one => { one.vy += ((one.guest ? 80 : 46) * stage.unit - one.vy) * dt * 1.5; one.vx *= 1 - dt * .8; one.y += one.vy * dt; one.x += (one.vx + Math.sin(stage.t * 1.4 + one.turn) * 11) * dt; one.turn += one.spin * dt; if (one.y > stage.h + 9) one.guest ? one.gone = true : Object.assign(one, this.flake(stage, -.03)); }); stage.bits = stage.bits.filter(one => !one.gone);
            stage.fizz.forEach(one => { one.y -= one.speed * dt * (1 + stage.energy); one.x += Math.sin(stage.t * 2 + one.sway) * 9 * dt; if (one.y < -10) Object.assign(one, this.bubble(stage, 1.03)); });
        },
        back(ctx, stage) {
            const { w, h, t } = stage; ctx.globalCompositeOperation = 'lighter';
            for (let i = 0; i < 9; i++) { const x = w * (.5 + .62 * Math.sin(i * 2.4 + t * .05)), y = h * (.12 + .72 * ((i * .37) % 1)) + Math.sin(t * .3 + i) * 14, size = (70 + i % 4 * 46) * stage.unit; ctx.globalAlpha = .1 + .07 * Math.sin(t + i * 2) + stage.energy * .13; ctx.drawImage(puff('#e2a63c'), x - size, y - size, size * 2, size * 2); }
            ctx.globalCompositeOperation = 'source-over'; ctx.lineWidth = 1.1; stage.fizz.forEach(one => { ctx.globalAlpha = .62; ctx.strokeStyle = '#ffe5a6'; ctx.beginPath(); ctx.arc(one.x, one.y, one.size, 0, TAU); ctx.stroke(); ctx.globalAlpha = .9; ctx.fillStyle = '#fffbe8'; ctx.beginPath(); ctx.arc(one.x - one.size * .34, one.y - one.size * .34, one.size * .2, 0, TAU); ctx.fill(); }); ctx.globalAlpha = 1;
        },
        front(ctx, stage) { stage.bits.forEach(one => { const face = Math.cos(one.turn * 1.9); ctx.save(); ctx.translate(one.x, one.y); ctx.rotate(one.turn); ctx.scale(1, face); ctx.fillStyle = Math.abs(face) > .9 ? '#fffdf0' : one.colour; ctx.fillRect(-one.size, -one.size * .6, one.size * 2, one.size * 1.2); ctx.restore(); }); },
        spray(stage, x, y, count, angle, spread, force = 1) { for (let i = 0; i < count; i++) { const a = angle + rand(-spread, spread), speed = rand(120, 640) * stage.unit * force; stage.bits.push({ ...this.flake(stage, 0), x, y, vx: Math.cos(a) * speed, vy: Math.sin(a) * speed, guest: true }); } },
        tap(stage, x, y) { this.spray(stage, x, y, 26, -Math.PI / 2, Math.PI, .7); stage.embers(x, y, 22, '#ffd36b'); },
        climax(stage) { this.spray(stage, stage.w / 2, stage.h * .96, 170, -Math.PI / 2, .75, 1.5); [.2, .5, .8].forEach((x, i) => stage.later(.1 + i * .22, () => stage.burst(stage.w * x, stage.h * rand(.16, .34), 'willow'))); },
    };

    /* A full moon between two flowering branches. */
    const PETALS = ['#ffd3e2', '#ffb3cf', '#ff9cc4', '#fff0f5', '#f57fae'];
    const blossom = {
        words: ['#ffb3d1', '#fff0f6'], horizon: .82,
        paint(ctx, w, h, stage) {
            const random = seeded(61), lake = h * this.horizon, u = Math.min(w, h * .62);
            wash(ctx, w, h, [[0, '#1b1446'], [.45, '#4a2468'], [.8, '#a84a86'], [1, '#f19ab4']], 0, lake); stars(ctx, w, lake * .5, Math.round(w * h / 9000), random);
            const mx = w * .5, my = h * .3, r = u * .3, halo = ctx.createRadialGradient(mx, my, r * .7, mx, my, r * 3); halo.addColorStop(0, '#ffe3e8aa'); halo.addColorStop(.4, '#ffb7cc33'); halo.addColorStop(1, '#ffb7cc00'); ctx.fillStyle = halo; ctx.fillRect(0, 0, w, lake);
            const face = ctx.createRadialGradient(mx - r * .3, my - r * .3, r * .1, mx, my, r); face.addColorStop(0, '#e9b9c9'); face.addColorStop(1, '#a56a94'); ctx.fillStyle = face; ctx.beginPath(); ctx.arc(mx, my, r, 0, TAU); ctx.fill();
            ctx.save(); ctx.clip(); [[-.35, -.2, .24], [.3, .18, .3], [-.1, .5, .18], [.36, -.42, .15], [-.6, .3, .16]].forEach(([x, y, s]) => { ctx.globalAlpha = .2; ctx.fillStyle = '#7b4676'; ctx.beginPath(); ctx.ellipse(mx + x * r, my + y * r, s * r, s * r * .8, .4, 0, TAU); ctx.fill(); }); ctx.restore(); ctx.globalAlpha = 1;
            ridge(ctx, w, lake - h * .02, h * .13, '#7a3b7a', random); ridge(ctx, w, lake + h * .004, h * .07, '#4a2460', random);
            wash(ctx, w, h, [[0, '#d97fa4'], [.25, '#7a3a7c'], [1, '#1d1240']], lake, h); ctx.globalAlpha = .35; ctx.fillStyle = '#ffe9ee'; for (let i = 0; i < 26; i++) { const y = lake + (h - lake) * random(), wide = u * .3 * (1 - (y - lake) / (h - lake) * .4) * (.3 + random()); ctx.fillRect(mx - wide / 2 + (random() - .5) * 30, y, wide, 1.4); } ctx.globalAlpha = 1;
            const tips = [], grow = (x, y, angle, length, thick) => { const ex = x + Math.cos(angle) * length, ey = y + Math.sin(angle) * length; ctx.strokeStyle = '#2a1230'; ctx.lineWidth = thick; ctx.lineCap = 'round'; ctx.beginPath(); ctx.moveTo(x, y); ctx.quadraticCurveTo((x + ex) / 2 + (random() - .5) * length * .3, (y + ey) / 2 + (random() - .5) * length * .3, ex, ey); ctx.stroke(); tips.push([ex, ey, thick]); if (thick < 1.6 || length < u * .035) return; grow(ex, ey, angle + (random() - .5) * .55, length * .8, thick * .7); if (random() > .2) grow(ex, ey, angle + (random() > .5 ? 1 : -1) * (.5 + random() * .5), length * .66, thick * .55); };
            grow(-w * .03, h * .04, .42, u * .2, u * .03); grow(w * 1.03, h * .015, Math.PI - .5, u * .17, u * .026); grow(w * 1.03, h * .6, Math.PI + .4, u * .13, u * .02); grow(-w * .03, h * .7, -.4, u * .12, u * .018);
            // The middle stays clear, because the name is written there.
            const flower = (x, y, s) => { if (Math.abs(x / w - .5) < .29 && y > h * .05 && y < h * .62) return; const turn = random() * TAU; ctx.fillStyle = PETALS[Math.floor(random() * 5)]; for (let i = 0; i < 5; i++) { ctx.save(); ctx.translate(x, y); ctx.rotate(turn + i / 5 * TAU); ctx.beginPath(); ctx.ellipse(0, -s * .62, s * .42, s * .62, 0, 0, TAU); ctx.fill(); ctx.restore(); } ctx.fillStyle = '#c2356e'; ctx.beginPath(); ctx.arc(x, y, s * .22, 0, TAU); ctx.fill(); };
            tips.forEach(([x, y, thick]) => { for (let i = 0; i < (thick < u * .012 ? 4 : 1); i++) flower(x + (random() - .5) * u * .075, y + (random() - .5) * u * .075, u * (.014 + random() * .015)); });
            stage.tips = tips.map(([x, y]) => [x, y]);
        },
        start(stage) { stage.petals = Array.from({ length: stage.calm ? 12 : 38 }, () => this.petal(stage, rand(-.1, 1))); stage.wind = 0; },
        petal(stage, y, x = rand(-.2, 1)) { return { x: x * stage.w, y: y * stage.h, vx: rand(6, 26), vy: rand(20, 48) * stage.unit, turn: rand(TAU), spin: rand(-1.8, 1.8), size: rand(4, 9) * stage.unit, colour: pick(PETALS) }; },
        move(stage, dt) { stage.wind = Math.max(0, stage.wind - dt * .5); stage.petals.forEach(one => { one.y += (one.vy + Math.sin(stage.t * 1.6 + one.turn) * 14) * dt; one.x += (one.vx + stage.wind * 190 + Math.sin(stage.t + one.turn) * 16) * dt; one.turn += one.spin * dt * (1 + stage.wind * 2); if (one.y > stage.h + 16 || one.x > stage.w + 30) one.guest ? one.gone = true : Object.assign(one, this.petal(stage, rand(-.1, .5), rand(-.25, -.02))); }); stage.petals = stage.petals.filter(one => !one.gone); },
        back(ctx, stage) { const { w, h, t } = stage, size = Math.min(w, h * .62) * (.62 + stage.energy * .16); ctx.globalCompositeOperation = 'lighter'; ctx.globalAlpha = .2 + .05 * Math.sin(t * .8) + stage.energy * .15; ctx.drawImage(puff('#ff9cbc'), w / 2 - size, h * .3 - size, size * 2, size * 2); ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over'; },
        front(ctx, stage) { stage.petals.forEach(one => { ctx.save(); ctx.translate(one.x, one.y); ctx.rotate(one.turn); ctx.scale(1, .35 + .6 * Math.abs(Math.sin(one.turn * 1.4))); ctx.fillStyle = one.colour; ctx.beginPath(); ctx.moveTo(0, one.size * .9); ctx.bezierCurveTo(one.size, one.size * .3, one.size * .7, -one.size, 0, -one.size * .7); ctx.bezierCurveTo(-one.size * .7, -one.size, -one.size, one.size * .3, 0, one.size * .9); ctx.fill(); ctx.restore(); }); },
        shake(stage, x, y, count) { for (let i = 0; i < count; i++) { const angle = rand(TAU), speed = rand(20, 130); stage.petals.push({ ...this.petal(stage, 0), x: x + Math.cos(angle) * speed * .2, y: y + Math.sin(angle) * speed * .2, vx: Math.cos(angle) * speed, guest: true }); } },
        tap(stage, x, y) { this.shake(stage, x, y, 18); stage.wind = Math.min(1, stage.wind + .25); },
        climax(stage) { stage.wind = 1; const tips = stage.tips || []; for (let i = 0; i < 90 && tips.length; i++) stage.later(i * .02, () => { const [x, y] = pick(tips); this.shake(stage, x, y, 1); }); },
    };

    /* Deep space: a band of stars, a ringed planet, and shooting stars. */
    const galaxy = {
        words: ['#8fd3ff', '#e9dcff'],
        paint(ctx, w, h) {
            const random = seeded(88), u = Math.min(w, h * .62); wash(ctx, w, h, [[0, '#070420'], [.5, '#150b46'], [1, '#2a1266']]);
            ctx.globalCompositeOperation = 'lighter'; for (let i = 0; i < 46; i++) { const k = random(), x = w * (-.1 + k * 1.2), y = h * (.86 - k * .78) + (random() - .5) * h * .22, size = u * (.16 + random() * .3); ctx.globalAlpha = .1 + random() * .13; ctx.drawImage(puff(['#6a3bff', '#ff4fa3', '#2f8dff', '#22c8c0', '#a24bff'][Math.floor(random() * 5)]), x - size, y - size, size * 2, size * 2); }
            for (let i = 0; i < w * h / 420; i++) { const k = random(), spread = (random() + random() + random() - 1.5) * h * .2; ctx.globalAlpha = random() * .8; ctx.fillStyle = random() > .7 ? '#ffd9c0' : '#dbe6ff'; const s = random() ** 4 * 1.7 + .4; ctx.fillRect(w * (-.05 + k * 1.1), h * (.82 - k * .72) + spread, s, s); } ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = 1; stars(ctx, w, h, Math.round(w * h / 2600), random);
            const x = w * .8, y = h * .8, r = u * .2, ring = back => { ctx.save(); ctx.translate(x, y); ctx.rotate(-.38); ctx.scale(1, .26); [[1.55, 9, '#ffcfa6'], [1.78, 14, '#c79bff'], [2.02, 5, '#8fd3ff']].forEach(([size, thick, colour]) => { ctx.strokeStyle = colour; ctx.globalAlpha = .72; ctx.lineWidth = thick * u / 390; ctx.beginPath(); ctx.arc(0, 0, r * size, back ? Math.PI : 0, back ? TAU : Math.PI); ctx.stroke(); }); ctx.restore(); ctx.globalAlpha = 1; };
            ring(true); const ball = ctx.createLinearGradient(x - r, y - r, x + r * .8, y + r); ball.addColorStop(0, '#ffd9b0'); ball.addColorStop(.35, '#ff8f8a'); ball.addColorStop(.7, '#8a3fb5'); ball.addColorStop(1, '#22104f'); ctx.fillStyle = ball; ctx.beginPath(); ctx.arc(x, y, r, 0, TAU); ctx.fill(); ctx.save(); ctx.clip(); ctx.translate(x, y); ctx.rotate(-.38); for (let i = 0; i < 6; i++) { ctx.globalAlpha = .13; ctx.fillStyle = i % 2 ? '#fff' : '#5a1a6e'; ctx.fillRect(-r, -r + i * r * .36, r * 2, r * .15); } ctx.restore(); ctx.globalAlpha = 1; ring(false);
        },
        start(stage) { stage.points = Array.from({ length: stage.calm ? 20 : 64 }, () => ({ x: rand() * stage.w, y: rand() * stage.h, size: rand(3, 11) * stage.unit, phase: rand(TAU), colour: pick(['#8fd3ff', '#ffd9c0', '#d9c4ff', '#9fffe8']) })); stage.next = 1.4; },
        move(stage, dt) { stage.points.forEach(one => { one.x -= dt * one.size * .22; if (one.x < -12) one.x = stage.w + 12; }); if (!stage.calm && (stage.next -= dt) < 0) { stage.next = rand(1.6, 4.2); stage.shooting(); } stage.points = stage.points.filter(one => !one.until || one.until > stage.t); },
        back(ctx, stage) { ctx.globalCompositeOperation = 'lighter'; stage.points.forEach(one => { const size = one.size * (1 + stage.energy * .8) * 1.6; ctx.globalAlpha = .5 + .5 * Math.sin(stage.t * 1.8 + one.phase); const art = glow(one.colour); ctx.drawImage(art, one.x - size / 2, one.y - size / 2, size, size); if (one.size > 8) { ctx.drawImage(art, one.x - size * 1.5, one.y - .9, size * 3, 1.8); ctx.drawImage(art, one.x - .9, one.y - size * 1.5, 1.8, size * 3); } }); ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over'; },
        tap(stage, x, y) { stage.points.push({ x, y, size: 26 * stage.unit, phase: 1.5 - stage.t * 1.8, colour: '#ffe9c4', until: stage.t + 9 }); stage.embers(x, y, 30, '#a9dcff'); },
        climax(stage) { stage.burst(stage.w * .5, stage.h * .32, 'ring'); stage.later(.15, () => stage.burst(stage.w * .5, stage.h * .32, 'double')); for (let i = 0; i < 9; i++) stage.later(.2 + i * .19, () => stage.shooting()); },
    };

    const SCENES = { midnight, gala, lanterns, rangoli, snow, sunrise, party, blossom, galaxy };

    /* ───────────── Stage ───────────── */
    class Stage {
        /** still: drawn frame by frame by the caller, for pictures and videos. */
        constructor(canvas, scene, { still = false, width, height, ink } = {}) {
            this.canvas = canvas; this.ctx = canvas.getContext('2d', { alpha: false }); this.still = still;
            this.calm = !still && matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.quality = 1; this.fade = 1; this.energy = 0; this.t = 0; this.quiet = false;
            this.fixed = still ? [width, height] : null;
            this.tick = this.tick.bind(this);
            this.use(scene, ink);
            if (!still) {
                this.watcher = new ResizeObserver(() => { clearTimeout(this.resizing); this.resizing = setTimeout(() => this.fit(), 120); }); this.watcher.observe(canvas);
                this.sleeper = () => document.hidden ? this.pause() : this.running && this.resume(); document.addEventListener('visibilitychange', this.sleeper);
            }
        }
        /** ink: the light, deep and halo colours of the names, from the card's chosen look. */
        use(name, ink) { this.ink = ink; this.scene = SCENES[name] || midnight; this.sparks = []; this.rockets = []; this.written = []; this.waiting = []; this.fit(true); }
        fit(force) {
            const box = this.fixed ? { width: this.fixed[0], height: this.fixed[1] } : { width: this.canvas.clientWidth, height: this.canvas.clientHeight };
            if (!box.width || !box.height) { this.w = this.w || 0; return; }
            // Phone browsers resize the page as their toolbars slide away. Only a real change is worth repainting for.
            if (!force && this.w === box.width && Math.abs(this.h - box.height) < 90) return;
            this.w = box.width; this.h = box.height;
            this.scale = this.fixed ? 1 : Math.min(devicePixelRatio || 1, 2, Math.sqrt(1.7e6 / (this.w * this.h))) * this.quality;
            this.unit = clamp(Math.min(this.w / 390, this.h / 640), .32, 2.4);
            this.canvas.width = Math.round(this.w * this.scale); this.canvas.height = Math.round(this.h * this.scale);
            this.backdrop = sheet(this.canvas.width, this.canvas.height);
            const ctx = this.backdrop.getContext('2d', { alpha: false }); ctx.scale(this.scale, this.scale); this.scene.paint(ctx, this.w, this.h, this);
            this.light = sheet(this.canvas.width * .5, this.canvas.height * .5); this.glowing = this.light.getContext('2d');
            this.sparks = []; this.scene.start?.(this);
            if (!this.running) this.draw();
        }
        start() { if (this.running) return; this.running = true; if (!this.w) this.fit(true); this.resume(); }
        resume() { cancelAnimationFrame(this.frame); this.last = performance.now(); this.slow = this.spent = this.counted = 0; this.frame = requestAnimationFrame(this.tick); }
        pause() { cancelAnimationFrame(this.frame); }
        stop() { this.running = false; this.pause(); }
        destroy() { this.stop(); this.watcher?.disconnect(); clearTimeout(this.resizing); if (this.sleeper) document.removeEventListener('visibilitychange', this.sleeper); }
        tick(now) {
            if (!this.running) return;
            const gap = now - this.last, began = performance.now(); this.last = now;
            if (this.w) { this.step(Math.min(gap / 1000, .05)); this.draw(); }
            // An older phone that cannot keep up gets a slightly softer picture instead of a stutter.
            // Battery savers halve the frame rate on purpose, so the work itself is timed as well as the gap between frames.
            if (gap < 400) { this.slow += gap; this.spent += performance.now() - began; if (++this.counted === 50) { if ((this.slow / 50 > 48 || this.spent / 50 > 20) && this.scale * .8 >= 1.2) { this.quality *= .8; this.fit(true); } this.slow = this.spent = this.counted = 0; } }
            this.frame = requestAnimationFrame(this.tick);
        }
        later(delay, action) { this.waiting.push([this.t + delay, action]); }
        step(dt) {
            this.t += dt;
            const due = this.waiting.filter(([at]) => at <= this.t); if (due.length) { this.waiting = this.waiting.filter(([at]) => at > this.t); due.forEach(([, action]) => action()); }
            this.scene.move?.(this, dt);
            this.rockets = this.rockets.filter(one => {
                one.age += dt; const k = clamp(one.age / one.time), before = [one.x, one.y]; one.x = one.fromX + (one.toX - one.fromX) * k + Math.sin(k * 9 + one.toX) * 3; one.y = one.fromY + (one.toY - one.fromY) * ease(k);
                this.sparks.push({ x: one.x, y: one.y, px: before[0], py: before[1], vx: rand(-9, 9), vy: rand(10, 40), age: 0, life: rand(.2, .5), size: 1.5, colour: '#ffd9a0', pull: 30, drag: .9 });
                if (k < 1) return true; this.burst(one.toX, one.toY, one.kind); return false;
            });
            this.sparks = this.sparks.filter(one => {
                one.age += dt; if (one.age >= one.life) return false; one.px = one.x; one.py = one.y; const drag = Math.pow(one.drag, dt * 60); one.vx *= drag; one.vy = one.vy * drag + one.pull * dt * this.unit; one.x += one.vx * dt; one.y += one.vy * dt; return true;
            });
            this.written = this.written.filter(word => !(word.left && this.t - word.left > 1.9));
            this.written.forEach(word => { if (!word.left && word.until && this.t > word.until) word.left = this.t; });
        }
        rocket(x, y, quick = false) { this.rockets.push({ fromX: x + rand(-.12, .12) * this.w, fromY: this.h * (this.scene.horizon || .9), toX: x, toY: y, x, y: this.h, age: 0, time: quick ? .42 : rand(.8, 1.15), kind: undefined }); this.onLaunch?.(quick); }
        burst(x, y, kind = pick(['peony', 'peony', 'willow', 'ring', 'palm', 'double'])) {
            const colour = pick(FIRE), second = pick(FIRE), power = rand(.8, 1.25) * this.unit * (this.w > 900 ? 1.35 : 1), room = clamp(1 - this.sparks.length / 1500, .25), count = Math.round((this.calm ? 40 : { peony: 110, willow: 90, ring: 64, palm: 44, double: 120 }[kind]) * room);
            for (let i = 0; i < count; i++) {
                const angle = kind === 'ring' ? i / count * TAU : rand(TAU), reach = { peony: rand() ** .45 * 250, willow: rand() ** .5 * 215, ring: 225 + rand(8), palm: rand(150, 300), double: i % 2 ? 130 + rand(12) : 200 + rand(70) }[kind] * power;
                this.sparks.push({ x, y, px: x, py: y, vx: Math.cos(angle) * reach, vy: Math.sin(angle) * reach * (kind === 'ring' ? .62 : 1), age: 0, life: { peony: rand(1, 1.8), willow: rand(1.9, 3), ring: rand(1.1, 1.6), palm: rand(1.3, 2.1), double: rand(1, 1.7) }[kind], size: kind === 'palm' ? 2.8 : 1.9, colour: kind === 'willow' ? '#ffcf7a' : i % 2 && kind === 'double' ? second : colour, pull: kind === 'willow' ? 58 : 74, drag: kind === 'willow' ? .957 : .962, blink: rand() > .72 });
            }
            this.sparks.push({ x, y, px: x, py: y, vx: 0, vy: 0, age: 0, life: .22, size: 60 * power, colour: '#fff4dd', pull: 0, drag: 1, flash: true });
            this.onBurst?.(x / this.w);
        }
        embers(x, y, count, colour) { for (let i = 0; i < count; i++) { const angle = rand(TAU), speed = rand(20, 130) * this.unit; this.sparks.push({ x, y, px: x, py: y, vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed, age: 0, life: rand(.6, 1.4), size: 1.7, colour, pull: 26, drag: .95 }); } }
        spout(x, y, count) { for (let i = 0; i < count; i++) { const speed = rand(150, 520) * this.unit, angle = -Math.PI / 2 + rand(-.75, .75); this.sparks.push({ x, y, px: x, py: y, vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed, age: 0, life: rand(.7, 1.7), size: rand(1.2, 2.6), colour: pick(['#ffe9a8', '#ffcf6b', '#fff7dd', ...(this.ink && !this.scene.solid ? [this.ink[1]] : [])]), pull: 210, drag: .975, blink: rand() > .6 }); } }
        shooting() { const x = rand(.1, .9) * this.w, y = rand(.04, .34) * this.h, toward = pick([-1, 1]); for (let i = 0; i < 12; i++) this.sparks.push({ x: x - toward * i * 5, y: y - i * 2, px: x, py: y, vx: toward * 520 * this.unit, vy: 190 * this.unit, age: 0, life: .75 - i * .03, size: 2.3 - i * .12, colour: '#d8fff2', pull: 0, drag: .985 }); }
        tap(x, y) { this.scene.tap(this, x, y); }
        climax() { this.scene.climax?.(this); }

        /** Lights gather into words. hold 0 keeps them until clear(). Any script works, because the shapes come from drawn text. */
        write(text, { hold = 3, top = .3, tall = .2, font = "'Rozha One', 'Noto Serif', serif", from } = {}) {
            if (!this.w) return;
            const wide = Math.min(this.w * .86, 860), high = this.h * tall, fit = lines => { const probe = sheet(8, 8).getContext('2d'); probe.font = `100px ${font}`; return Math.min(high / lines.length / 1.02, 100 * wide / Math.max(...lines.map(line => probe.measureText(line).width), 1)); };
            const words = text.trim().split(/\s+/); let lines = [words.join(' ')];
            const consider = option => { if (fit(option) > fit(lines) * 1.05) lines = option; };
            for (let cut = 1; cut < words.length; cut++) { consider([words.slice(0, cut).join(' '), words.slice(cut).join(' ')]); for (let next = cut + 1; next < words.length; next++) consider([words.slice(0, cut), words.slice(cut, next), words.slice(next)].map(part => part.join(' '))); }
            const size = fit(lines), image = sheet(this.w, high * 1.3), ctx = image.getContext('2d', { willReadFrequently: true });
            ctx.font = `${size}px ${font}`; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = ctx.strokeStyle = '#fff'; ctx.lineJoin = 'round';
            // Thin strokes, such as the line along the top of Hindi letters, are widened to the gap between lights. Without them म reads as ग.
            const trace = gap => { ctx.clearRect(0, 0, image.width, image.height); ctx.lineWidth = gap * (/^[\u0000-\u024f\s]+$/.test(text) ? .3 : .72); lines.forEach((line, i) => { const y = image.height / 2 + (i - (lines.length - 1) / 2) * size * 1.02; ctx.fillText(line, this.w / 2, y); ctx.strokeText(line, this.w / 2, y); }); return ctx.getImageData(0, 0, image.width, image.height).data; };
            const small = size < 34, cap = this.calm ? 420 : this.quality < 1 ? 650 : 1150; let points = [], step = Math.max(2, size / 34);
            for (;; step *= 1.12) { const pixels = trace(step); points = []; for (let y = 0, row = 0; y < image.height; y += step, row++) for (let x = row % 2 * step / 2; x < image.width; x += step) if (pixels[(Math.floor(y) * image.width + Math.floor(x)) * 4 + 3] > 130) points.push([x, y]); if (points.length <= cap) break; }
            const y0 = this.h * top - image.height / 2 + high / 2, origin = from || [this.w / 2, this.h * .62];
            const xs = points.map(([x]) => x), spanX = points.length ? Math.max(...xs) - Math.min(...xs) : 0;
            // Letters this small cannot be made of lights, so they are written in one glowing line with a few lights around them.
            if (small) points = points.filter((_, i) => i % 9 === 0);
            const word = { lines, font: `${size}px ${font}`, size, small: small && { lines, font: `${size}px ${font}`, size }, wide: spanX + size * .5, high: lines.length * size, y: y0 + image.height / 2, born: this.t, until: hold ? this.t + hold : 0, left: 0, step, dots: points.map(([x, y]) => ({ x, y: y + y0, fx: origin[0], fy: origin[1], bend: rand(-90, 90), wait: rand(.35), colour: pick(this.ink ? [this.ink[0], this.ink[1]] : this.scene.words), phase: rand(TAU), vx: rand(-60, 60), vy: rand(-40, 30) })) };
            this.written.push(word); return word;
        }
        clear() { this.written.forEach(word => { word.left = word.left || this.t; }); }
        drawWords(ctx) {
            const solid = this.scene.solid;
            // A soft shadow behind the words keeps them readable over a busy picture.
            if (!solid) this.written.forEach(word => { const shown = clamp((this.t - word.born) / 1.2) * (word.left ? clamp(1 - (this.t - word.left) / 1.2) : 1); ctx.globalAlpha = shown * this.fade * (this.scene.busy || .3); ctx.drawImage(puff('#0b0418'), this.w / 2 - word.wide * .78, word.y - word.high * 1.05, word.wide * 1.56, word.high * 2.1); });
            ctx.globalAlpha = 1; ctx.globalCompositeOperation = solid ? 'source-over' : 'lighter';
            this.written.forEach(word => {
                const age = this.t - word.born, gone = word.left ? this.t - word.left : 0, base = clamp(word.step * 1.1, 2.6, 13);
                if (word.small) { ctx.save(); ctx.globalCompositeOperation = 'source-over'; ctx.globalAlpha = this.fade * clamp((age - .5) / .9) * (word.left ? clamp(1 - gone / 1.2) : 1); ctx.font = word.small.font; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = solid ? word.dots[0]?.colour || '#c2185b' : '#fff3d6'; if (!solid) { ctx.shadowColor = '#ffb84d'; ctx.shadowBlur = 14; } word.small.lines.forEach((line, i) => ctx.fillText(line, this.w / 2, word.y + (i - (word.small.lines.length - 1) / 2) * word.small.size * 1.02)); ctx.restore(); }
                word.dots.forEach(dot => {
                    const k = ease((age - dot.wait) / 1.05); if (!k) return;
                    let x = dot.fx + (dot.x - dot.fx) * k + Math.sin(k * Math.PI) * dot.bend, y = dot.fy + (dot.y - dot.fy) * k - Math.sin(k * Math.PI) * 40, alpha = Math.min(1, k * 1.6);
                    x += Math.sin(this.t * 1.7 + dot.phase) * .7; y += Math.cos(this.t * 1.4 + dot.phase) * .7;
                    if (gone) { x += dot.vx * gone; y += dot.vy * gone + 70 * gone * gone; alpha *= clamp(1 - gone / 1.8); }
                    const twinkle = .74 + .26 * Math.sin(this.t * 6 + dot.phase * 3), size = base * (solid ? 1.25 : 2.1) * (.8 + twinkle * .3);
                    ctx.globalAlpha = alpha * this.fade * (solid ? 1 : twinkle * .8) * (1 - .55 * clamp((age - .9) / .7));
                    if (solid) { ctx.fillStyle = dot.colour; ctx.beginPath(); ctx.arc(x, y, size * .42, 0, TAU); ctx.fill(); }
                    else ctx.drawImage(glow(dot.colour), x - size / 2, y - size / 2, size, size);
                });
            });
            ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over';
            // Once the lights have gathered, the letters fill with the scene's own colour, so the name is easy to read.
            this.written.forEach(word => {
                if (word.small) return; const age = this.t - word.born, gone = word.left ? this.t - word.left : 0, shown = clamp((age - .75) / .7) * (word.left ? clamp(1 - gone / .5) : 1); if (!shown) return;
                word.face ||= this.face(word); const { image } = word.face; ctx.globalAlpha = shown * this.fade; ctx.drawImage(image, 0, word.y - image.height / this.scale / 2, this.w, image.height / this.scale);
            });
            ctx.globalAlpha = 1;
        }
        /** The filled letters, drawn once and reused for every frame. */
        face(word) {
            const { size, lines } = word, tall = lines.length * size * 1.02 + size * 1.1, image = sheet(this.w * this.scale, tall * this.scale), ctx = image.getContext('2d'), [light, deep, halo] = this.ink || (this.scene.solid ? ['#b3145a', '#6a1b8f', '#fff1dc'] : ['#fff4cf', '#ffb93f', '#0a0c33']);
            ctx.scale(this.scale, this.scale); ctx.font = word.font; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.lineJoin = 'round';
            const at = i => tall / 2 + (i - (lines.length - 1) / 2) * size * 1.02, every = action => lines.forEach((line, i) => action(line, at(i)));
            ctx.shadowColor = halo; ctx.shadowBlur = size * .34 * this.scale; ctx.fillStyle = halo; every((line, y) => ctx.fillText(line, this.w / 2, y)); ctx.shadowBlur = size * .12 * this.scale; every((line, y) => ctx.fillText(line, this.w / 2, y)); ctx.shadowColor = 'transparent';
            every((line, y) => { const fill = ctx.createLinearGradient(0, y - size * .42, 0, y + size * .42); fill.addColorStop(0, light); fill.addColorStop(.52, light); fill.addColorStop(1, deep); ctx.fillStyle = fill; ctx.fillText(line, this.w / 2, y); });
            return { image };
        }
        draw() {
            if (!this.w) return;
            const { ctx, glowing, light } = this; ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over'; ctx.drawImage(this.backdrop, 0, 0); ctx.setTransform(this.scale, 0, 0, this.scale, 0, 0);
            this.scene.back?.(ctx, this);
            glowing.setTransform(1, 0, 0, 1, 0, 0); glowing.globalCompositeOperation = 'destination-out'; glowing.globalAlpha = 1; glowing.fillStyle = 'rgba(0,0,0,.13)'; glowing.fillRect(0, 0, light.width, light.height);
            if (this.sparks.length) {
                glowing.setTransform(this.scale * .5, 0, 0, this.scale * .5, 0, 0); glowing.globalCompositeOperation = 'source-over'; glowing.lineCap = 'round';
                this.sparks.forEach(one => {
                    const left = 1 - one.age / one.life;
                    if (one.flash) { glowing.globalAlpha = left * .8; glowing.drawImage(glow(one.colour), one.x - one.size * 2, one.y - one.size * 2, one.size * 4, one.size * 4); return; }
                    glowing.globalAlpha = one.blink && left < .5 ? (rand() > .5 ? left * 1.6 : 0) : Math.min(1, left * 1.5); glowing.strokeStyle = one.colour; glowing.lineWidth = one.size * this.unit * 1.5; glowing.beginPath(); glowing.moveTo(one.px, one.py); glowing.lineTo(one.x + .01, one.y); glowing.stroke();
                });
            }
            ctx.globalCompositeOperation = 'lighter'; ctx.drawImage(light, 0, 0, this.w, this.h); ctx.globalAlpha = .9;
            this.sparks.forEach(one => { if (one.flash || one.age / one.life > .55) return; const size = one.size * this.unit * 3; ctx.drawImage(glow(one.colour), one.x - size / 2, one.y - size / 2, size, size); });
            ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over';
            this.scene.front?.(ctx, this); this.drawWords(ctx);
        }
    }

    Object.assign(window.Cards, { Stage, SCENES: Object.keys(SCENES) });
})();
