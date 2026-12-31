/* Plays a greeting card: envelope, countdown, their name in lights, then the letter. Used on the card's page and for the preview. */
(() => {
    const { Stage, Sound } = window.Cards;
    const FONTS = { hand: "Kalam, 'Noto Sans', cursive", grand: "'Rozha One', 'Noto Serif', serif", plain: "'Host Grotesk', 'Noto Sans', sans-serif" };
    const RIGHT_TO_LEFT = /[\u0590-\u08ff]/;

    const longest = name => Math.max(1, ...name.split(/\s+/).map(word => [...word].length));

    class Player {
        constructor(root, { tracks, onOpen, onClose } = {}) {
            this.root = root; this.find = name => root.querySelector(`[data-gc="${name}"]`);
            this.tracks = tracks || JSON.parse(document.getElementById('card-music').textContent);
            this.sound = new Sound(this.tracks); this.onOpen = onOpen; this.timers = [];
            this.calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.find('open').addEventListener('click', () => this.open());
            this.find('sound').addEventListener('click', () => { this.sound.mute(!this.sound.muted); this.showSound(); });
            this.find('skip').addEventListener('click', () => this.letter());
            this.find('again').addEventListener('click', () => { this.reset(); this.open(); });
            this.find('voice').addEventListener('click', () => this.voice());
            this.find('close')?.addEventListener('click', () => onClose?.());
            // The sky answers every tap that is not on the letter.
            // Release, not press: a finger that scrolls never releases on the sky.
            root.addEventListener('pointerup', event => {
                if (!['playing', 'letter'].includes(root.dataset.state) || event.target.closest('.gc-letter, button, a, input, dialog')) return;
                const box = this.canvas.getBoundingClientRect(); this.stage.tap(event.clientX - box.left, event.clientY - box.top);
                if (!this.sound.muted && this.card.scene !== 'midnight') this.sound.tone([880, 988, 1175, 1319, 1480][Math.floor(Math.random() * 5)], 1.1, .07);
            });
            // On its own page the letter scrolls with the page, which phones do best. The preview scrolls inside its window.
            this.page = root.hasAttribute('data-card-page');
            (this.page ? window : this.find('scroll')).addEventListener('scroll', () => { if (this.stage) this.stage.fade = root.dataset.state === 'letter' ? Math.max(0, 1 - (this.page ? scrollY : this.find('scroll').scrollTop) / (innerHeight * .13)) : 1; }, { passive: true });
            this.visibility = () => { if (document.hidden) this.sound.rest(); else if (this.root.dataset.state !== 'closed') this.sound.wake(); };
            document.addEventListener('visibilitychange', this.visibility);
        }
        load(card) {
            this.card = card; this.canvas = this.find('sky'); const { root } = this;
            root.className = root.className.replace(/\bscene-\S+/g, '').trim() + ' scene-' + card.scene; Object.entries({ '--paper-c': 'paper', '--ink-c': 'ink', '--gold': 'accent', '--env': 'env', '--env-deep': 'deep', '--env-in': 'lining', '--wax': 'wax', '--wax-ink': 'stamp' }).forEach(([name, key]) => root.style.setProperty(name, card.look[key])); root.style.setProperty('--hand', FONTS[card.lettering] || FONTS.hand);
            const put = (name, text) => { const element = this.find(name); element.textContent = text; element.dir = RIGHT_TO_LEFT.test(text) ? 'rtl' : 'auto'; };
            put('for', card.to); this.find('for').style.setProperty('--long', longest(card.to)); put('initial', [...card.from.trim()][0]?.toUpperCase() || '♥'); put('dear', card.to); put('headline', card.headline); put('from', card.from); put('cover-title', card.sky || card.headline); put('cover-for', `For ${card.to}`); this.find('art').src = card.art;
            const message = this.find('message'); message.replaceChildren(); message.dir = RIGHT_TO_LEFT.test(card.message) ? 'rtl' : 'auto'; let count = 0;
            card.message.split('\n').forEach((line, index) => {
                if (index) message.append(document.createElement('br'));
                line.split(/(\s+)/).forEach(word => { if (!word.trim()) { message.append(word); return; } const span = document.createElement('span'); span.textContent = word; span.style.setProperty('--n', count++); message.append(span); });
            });
            root.style.setProperty('--pace', Math.max(28, Math.min(110, 5200 / Math.max(1, count))) + 'ms'); root.style.setProperty('--words', count);
            const photo = this.find('photo'); photo.hidden = !card.photo; if (card.photo) photo.querySelector('img').src = card.photo;
            this.find('voice').hidden = !card.voice; this.find('voice-length').textContent = card.voiceSeconds ? `0:${String(Math.round(card.voiceSeconds)).padStart(2, '0')}` : '';
            if (this.stage) this.stage.use(card.scene, card.look.name); else this.stage = new Stage(this.canvas, card.scene, { ink: card.look.name });
            this.stage.onBurst = at => this.sound.audio && !this.sound.muted && this.sound.boom(at * 1.6 - .8, root.dataset.state === 'letter' ? .1 : .26);
            this.stage.onLaunch = quick => quick && this.sound.whistle();
            this.sound.prepare(card.music).catch(() => { /* A card without its music still works. */ });
            document.fonts?.load("40px 'Rozha One'"); document.fonts?.load('20px Kalam');
            this.reset();
        }
        reset() { this.timers.forEach(clearTimeout); this.timers = []; this.root.dataset.state = 'closed'; this.find('scroll').scrollTop = 0; if (this.page) scrollTo({ top: 0, behavior: 'instant' }); this.stage.fade = 1; this.find('line').classList.remove('on'); this.find('count').textContent = ''; this.stage.written = []; this.stage.quiet = true; this.stage.start(); this.sound.stop(.2); this.showSound(); }
        at(seconds, action) { this.timers.push(setTimeout(action, seconds * 1000)); }
        async open() {
            if (this.root.dataset.state !== 'closed') return;
            const { root, card, stage, sound } = this, track = this.tracks[card.music] || this.tracks.none; root.dataset.state = 'opening'; sound.unlock(); this.onOpen?.();
            const began = performance.now(); sound.wake(); sound.crack(); navigator.vibrate?.([14, 50, 26]); setTimeout(() => sound.paper(), 420); if (!this.calm) this.spill();
            // Give the song a moment to arrive; the envelope is opening anyway.
            await Promise.race([sound.prepare(card.music).catch(() => {}), new Promise(done => setTimeout(done, 2500))]);
            await new Promise(done => setTimeout(done, Math.max(0, (this.calm ? 300 : 2250) - (performance.now() - began))));
            if (root.dataset.state !== 'opening') return;
            root.dataset.state = 'playing'; sound.play(card.music, { since: performance.now() }).catch(() => {}); this.pulse(); this.find('skip').focus({ preventScroll: true });
            const drop = track.drop, newYear = card.occasion === 'new-year' && card.sky, line = this.find('line'), say = text => { line.classList.remove('on'); void line.offsetWidth; line.textContent = text; line.classList.add('on'); };
            this.at(.5, () => say(`${card.from} made this for you`));
            if (newYear) {
                this.at(drop - 5.4, () => say(`${card.sky} is almost here`)); this.at(drop - 3.3, () => line.classList.remove('on'));
                [3, 2, 1].forEach(number => this.at(drop - number, () => { const count = this.find('count'); count.classList.remove('on'); void count.offsetWidth; count.textContent = number; count.classList.add('on'); sound.tone(392 + (3 - number) * 49, .9, .16); }));
            } else this.at(drop - 4, () => say('Look up'));
            this.at(drop, () => { line.classList.remove('on'); this.find('count').classList.remove('on'); stage.quiet = false; stage.climax(); sound.boom(0, .5); stage.write(newYear ? card.sky : card.to, { hold: newYear ? 3 : 3.8, tall: .22 }); });
            if (newYear) this.at(drop + 4, () => { stage.write(card.to, { hold: 3.6, tall: .22 }); stage.climax(); });
            this.at(drop + (newYear ? 8.6 : 5), () => this.letter());
        }
        /** Light and gold dust pour out of the envelope as it opens. */
        spill() {
            const box = this.find('open').getBoundingClientRect(), sky = this.canvas.getBoundingClientRect(), x = box.left - sky.left + box.width / 2, y = box.top - sky.top + box.height * .2;
            for (let i = 0; i < 12; i++) this.at(.5 + i * .1, () => this.stage.spout(x + (Math.random() - .5) * box.width * .7, y, 13));
        }
        letter() {
            if (this.root.dataset.state === 'letter') return;
            this.timers.forEach(clearTimeout); this.timers = []; this.root.dataset.state = 'letter'; this.stage.quiet = false; this.find('line').classList.remove('on'); this.find('count').classList.remove('on'); this.stage.clear();
            this.find('scroll').focus({ preventScroll: true });
            // Their name stays in the sky above the letter.
            this.at(this.calm ? .3 : 1.5, () => this.stage.write(this.card.to, { hold: 0, top: .075, tall: .115 }));
        }
        voice() {
            const button = this.find('voice'); if (this.sound.voice) { this.sound.hush(); return; }
            button.classList.add('on'); this.sound.speak(this.card.voice, () => button.classList.remove('on')).catch(() => { button.classList.remove('on'); });
        }
        pulse() { cancelAnimationFrame(this.beat); const tick = () => { if (this.root.dataset.state === 'closed') return; this.stage.energy += (this.sound.level() - this.stage.energy) * .3; this.beat = requestAnimationFrame(tick); }; tick(); }
        showSound() { const button = this.find('sound'); button.setAttribute('aria-pressed', String(this.sound.muted)); button.setAttribute('aria-label', this.sound.muted ? 'Turn sound on' : 'Turn sound off'); }
        close() { this.reset(); this.stage.stop(); this.sound.rest(); }
    }
    Object.assign(window.Cards, { Player, FONTS });

    /* The card's own page */
    const root = document.querySelector('[data-card-page]');
    if (!root) return;
    const { card, urls, wait, ink } = JSON.parse(document.getElementById('card-data').textContent), meta = document.querySelector('meta[name=csrf-token]');
    const post = (url, body) => fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': meta.content, Accept: 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify(body || {}) });
    // Cards stay open in a tab for hours. When the page has gone stale, it fetches a new token and tries once more.
    const send = async (url, body) => {
        const first = await post(url, body); if (first.status !== 419) return first;
        const page = new DOMParser().parseFromString(await (await fetch(location.href, { credentials: 'same-origin' })).text(), 'text/html').querySelector('meta[name=csrf-token]'); if (page) meta.content = page.content;
        return post(url, body);
    };

    if (wait !== null) { // Sealed: the words are not in this page. It fetches them when the time comes.
        const stage = new Stage(root.querySelector('[data-gc=sky]'), root.dataset.scene, { ink }); stage.quiet = true; stage.start();
        const until = performance.now() + wait * 1000, clock = root.querySelector('[data-wait]'), seal = root.querySelector('[data-gc=open]'); let last = '';
        const when = root.querySelector('[data-when]'); when.textContent = new Date(Date.now() + wait * 1000).toLocaleString(undefined, { day: 'numeric', month: 'long', hour: 'numeric', minute: '2-digit' });
        seal.addEventListener('click', () => { seal.classList.remove('nudge'); void seal.offsetWidth; seal.classList.add('nudge'); });
        const tick = () => {
            const left = Math.max(0, Math.ceil((until - performance.now()) / 1000)), days = Math.floor(left / 86400), parts = [Math.floor(left % 86400 / 3600), Math.floor(left % 3600 / 60), left % 60];
            const text = (days ? days + (days === 1 ? ' day ' : ' days ') : '') + parts.map(part => String(part).padStart(2, '0')).join(':'); if (text !== last) clock.textContent = last = text;
            if (left) setTimeout(tick, 250); else { stage.quiet = false; stage.climax(); setTimeout(() => location.reload(), 900 + Math.random() * 1800); } // Spread out, because many cards open at the same second.
        };
        tick(); addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
        return;
    }

    const player = new Player(root, { onOpen: () => { send(urls.opened).catch(() => {}); } });
    player.load(card);

    const reply = root.querySelector('[data-reply]');
    if (reply) {
        const status = reply.querySelector('[role=status]'), note = reply.querySelector('[data-note]'); let reaction = null;
        const deliver = async text => {
            status.textContent = 'Sending…';
            try { const response = await send(urls.reply, { reaction, note: text }); if (!response.ok) { const problem = await response.json().catch(() => ({})); throw new Error(response.status === 422 ? Object.values(problem.errors || {})[0]?.[0] : response.status === 419 ? 'This page was open for a long time. Refresh it and try again.' : ''); } return true; }
            catch (error) { status.textContent = error.message && !/fetch/i.test(error.message) ? error.message : 'That did not go through. Check your connection and try again.'; return false; }
        };
        reply.querySelectorAll('[data-reaction]').forEach(button => button.addEventListener('click', async () => {
            reaction = button.dataset.reaction; reply.querySelectorAll('[data-reaction]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            for (let i = 0; i < 7; i++) { const heart = document.createElement('i'); heart.textContent = button.textContent; heart.style.setProperty('--x', (Math.random() * 120 - 60) + 'px'); heart.style.setProperty('--d', Math.random() * .3 + 's'); button.append(heart); setTimeout(() => heart.remove(), 1900); }
            if (await deliver(null)) { status.textContent = `${card.from} will see this. Add a few words?`; note.hidden = false; }
        }));
        note.addEventListener('submit', async event => { event.preventDefault(); const input = note.querySelector('input'); if (!input.value.trim()) return; if (await deliver(input.value)) { status.textContent = `Sent to ${card.from}.`; note.hidden = true; } });
    }
    const report = document.getElementById('report-card');
    root.querySelector('[data-report]')?.addEventListener('click', () => report.showModal());
    report?.querySelector('form[data-report-form]').addEventListener('submit', async event => {
        event.preventDefault(); const form = event.target, data = Object.fromEntries(new FormData(form)); let sent = false;
        try { sent = (await send(urls.report, data)).ok; } catch (_) { /* Said below. */ }
        form.replaceChildren(Object.assign(document.createElement('p'), { textContent: sent ? 'Thank you. A person will look at this card.' : 'That did not go through. Please try again later.' }));
    });
})();
