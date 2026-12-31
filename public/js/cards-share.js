/* After a card is made: a picture and a video for a status, and copies for more people. */
(() => {
    const root = document.querySelector('[data-sent]'); if (!root) return;
    const { Stage, Sound, FONTS } = window.Cards, card = JSON.parse(document.getElementById('card-data').textContent), tracks = JSON.parse(document.getElementById('card-music').textContent), status = root.querySelector('[data-save-status]'), $ = selector => document.querySelector(selector);
    const LOOK = [card.look.paper, card.look.ink, card.look.accent];
    const GRAND = FONTS.grand, hand = FONTS[card.lettering] || FONTS.hand;
    document.querySelectorAll('[data-local]').forEach(element => { element.textContent = new Date(element.dataset.local).toLocaleString(undefined, { day: 'numeric', month: 'long', hour: 'numeric', minute: '2-digit' }); });

    const wrap = (ctx, text, width) => text.split('\n').flatMap(part => { const lines = []; let line = ''; const words = /\s/.test(part) ? part.split(/\s+/) : [...part]; const gap = /\s/.test(part) ? ' ' : ''; words.forEach(word => { const next = line ? line + gap + word : word; if (line && ctx.measureText(next).width > width) { lines.push(line); line = word; } else line = next; }); lines.push(line); return lines; });
    const fit = (ctx, text, font, size, width, lines = 1) => { for (; size > 12; size *= .94) { ctx.font = `${size}px ${font}`; const rows = wrap(ctx, text, width); if (rows.length <= lines && rows.every(row => ctx.measureText(row).width <= width)) return [size, rows]; } return [size, wrap(ctx, text, width)]; };

    /* The letter, drawn on the canvas. shown runs from 0 to 1 as it slides in. */
    const letter = (ctx, w, h, picture, shown = 1) => {
        const u = w / 540, pad = 46 * u, left = 34 * u, wide = w - left * 2, inner = wide - pad * 2; ctx.save(); ctx.textAlign = 'center'; ctx.textBaseline = 'alphabetic';
        const [headSize, head] = fit(ctx, card.headline, GRAND, 58 * u, inner, 2), photo = picture ? 190 * u : 0; let size = 29 * u, body;
        for (;; size *= .95) { ctx.font = `${size}px ${hand}`; body = wrap(ctx, card.message, inner); if (body.length * size * 1.45 < h * (picture ? .24 : .37) || size < 11 * u) break; }
        const tall = pad * 2 + (photo ? photo + 44 * u : 0) + 30 * u + head.length * headSize * 1.1 + 24 * u + body.length * size * 1.45 + 92 * u, top = Math.min(h * .27, h - tall - 62 * u) + (1 - shown) * 60 * u; let y = top + pad;
        ctx.globalAlpha = shown; ctx.shadowColor = 'rgba(5,2,25,.55)'; ctx.shadowBlur = 50 * u; ctx.shadowOffsetY = 18 * u; ctx.fillStyle = LOOK[0]; ctx.beginPath(); ctx.roundRect(left, top, wide, tall, [6 * u, 6 * u, 24 * u, 24 * u]); ctx.fill(); ctx.shadowColor = 'transparent';
        ctx.strokeStyle = LOOK[2]; ctx.lineWidth = 1.6 * u; ctx.beginPath(); ctx.roundRect(left + 11 * u, top + 11 * u, wide - 22 * u, tall - 22 * u, [3 * u, 3 * u, 16 * u, 16 * u]); ctx.stroke();
        if (picture) { const pw = photo * Math.min(1.25, Math.max(.75, picture.width / picture.height)), frame = 9 * u; ctx.save(); ctx.translate(w / 2, y + photo / 2); ctx.rotate(-.045); ctx.shadowColor = 'rgba(0,0,0,.4)'; ctx.shadowBlur = 18 * u; ctx.fillStyle = '#fff'; ctx.fillRect(-pw / 2 - frame, -photo / 2 - frame, pw + frame * 2, photo + frame * 3.4); ctx.shadowColor = 'transparent'; const s = Math.max(pw / picture.width, photo / picture.height), sw = pw / s, sh = photo / s; ctx.drawImage(picture, (picture.width - sw) / 2, (picture.height - sh) / 2, sw, sh, -pw / 2, -photo / 2, pw, photo); ctx.restore(); y += photo + 44 * u; }
        const [dearSize] = fit(ctx, `Dear ${card.to},`, hand, 25 * u, inner); ctx.fillStyle = LOOK[1]; ctx.font = `${dearSize}px ${hand}`; y += 22 * u; ctx.fillText(`Dear ${card.to},`, w / 2, y); y += 12 * u; ctx.fillStyle = LOOK[2]; ctx.font = `${headSize}px ${GRAND}`; head.forEach(row => { y += headSize * 1.1; ctx.fillText(row, w / 2, y); });
        y += 24 * u; ctx.fillStyle = LOOK[1]; ctx.font = `${size}px ${hand}`; body.forEach(row => { y += size * 1.45; ctx.fillText(row, w / 2, y); }); y += 46 * u; ctx.font = `${20 * u}px ${hand}`; ctx.fillText('With love,', w / 2, y); y += 36 * u; const [fromSize] = fit(ctx, card.from, hand, 34 * u, inner); ctx.fillStyle = LOOK[2]; ctx.font = `${fromSize}px ${hand}`; ctx.fillText(card.from, w / 2, y);
        ctx.font = `600 ${17 * u}px 'Host Grotesk', sans-serif`; const snowy = card.scene === 'snow'; ctx.fillStyle = snowy ? LOOK[1] : '#fff'; ctx.shadowColor = snowy ? 'rgba(255,255,255,.8)' : 'rgba(0,0,0,.6)'; ctx.shadowBlur = 8 * u; ctx.fillText(`Make yours at ${card.url}`, w / 2, h - 26 * u); ctx.restore();
    };
    const ready = Promise.all([document.fonts.load("50px 'Rozha One'"), document.fonts.load("50px 'Rozha One'", card.to + card.headline), document.fonts.load('20px Kalam', card.message + card.to + 'a'), document.fonts.load("600 20px 'Host Grotesk'"), card.photo ? new Promise(done => { const image = new Image(); image.onload = () => done(image); image.onerror = () => done(null); image.src = card.photo; }) : null]).then(list => list[4], () => null);
    const paint = async (canvas, w, h) => { const picture = await ready; canvas.width = w; canvas.height = h; const stage = new Stage(canvas, card.scene, { still: true, width: w, height: h, ink: card.look.name }); for (let t = 0; t < 7; t += 1 / 30) { stage.step(1 / 30); if (t < 5 && t + 1 / 30 >= 5) stage.write(card.to, { hold: 0, top: .07, tall: .13 }); if (t > 5.6) stage.draw(); } letter(stage.ctx, w, h, picture); };
    paint(root.querySelector('[data-poster]'), 540, 960);

    const slug = 'card-for-' + (card.to.normalize('NFKD').replace(/[^\w]+/g, '-').replace(/^-|-$/g, '').toLowerCase() || 'you');
    const deliver = async (blob, name, button, label) => {
        const file = new File([blob], name, { type: blob.type });
        // On a phone the share sheet can post straight to a status. It needs a fresh tap, so the button changes its job.
        if (navigator.canShare?.({ files: [file] }) && matchMedia('(pointer: coarse)').matches) { button.querySelector('span').textContent = label; button.disabled = false; button.ready = () => navigator.share({ files: [file] }).catch(error => { if (error.name !== 'AbortError') download(file); }); status.textContent = 'Ready. Tap again and choose WhatsApp, then My status.'; }
        else { download(file); button.disabled = false; status.textContent = 'Saved to your downloads. Add it to your WhatsApp status.'; }
    };
    const download = file => { const href = URL.createObjectURL(file); Object.assign(document.createElement('a'), { href, download: file.name }).click(); setTimeout(() => URL.revokeObjectURL(href), 4000); };
    const picture = root.querySelector('[data-save-picture]');
    picture.addEventListener('click', async () => { if (picture.ready) { picture.ready(); return; } picture.disabled = true; status.textContent = 'Drawing your picture…'; await new Promise(done => setTimeout(done, 40)); try { const canvas = document.createElement('canvas'); await paint(canvas, 1080, 1920); await deliver(await new Promise(done => canvas.toBlob(done, 'image/jpeg', .92)), slug + '.jpg', picture, 'Share picture'); } catch (_) { picture.disabled = false; status.textContent = 'We could not make the picture on this device.'; } });

    /* A 16-second film of the card with its music. WhatsApp only takes MP4, so the button appears where the browser can make one. */
    const video = root.querySelector('[data-save-video]'), format = window.MediaRecorder && HTMLCanvasElement.prototype.captureStream && ['video/mp4;codecs=avc1.42E01F,mp4a.40.2', 'video/mp4;codecs=avc1,mp4a.40.2', 'video/mp4'].find(type => MediaRecorder.isTypeSupported(type));
    if (format) video.hidden = false;
    video.addEventListener('click', async () => {
        if (video.ready) { video.ready(); return; } video.disabled = true; const sound = new Sound(tracks); sound.unlock(); status.textContent = 'Getting the music…';
        try {
            const photo = await ready; await sound.prepare(card.music).catch(() => {}); const canvas = root.querySelector('[data-poster]'), W = 720, H = 1280, LONG = 16; canvas.width = W; canvas.height = H; const stage = new Stage(canvas, card.scene, { still: true, width: W, height: H, ink: card.look.name }); for (let t = 0; t < 1; t += .04) stage.step(.04); stage.draw();
            const stream = canvas.captureStream(30), out = sound.audio.createMediaStreamDestination(); sound.guard.disconnect(); sound.guard.connect(out); out.stream.getAudioTracks().forEach(track => stream.addTrack(track)); const parts = [], recorder = new MediaRecorder(stream, { mimeType: format, videoBitsPerSecond: 5e6, audioBitsPerSecond: 128000 }); recorder.ondataavailable = event => event.data.size && parts.push(event.data); const finished = new Promise((done, failed) => { recorder.onstop = done; recorder.onerror = failed; });
            stage.onBurst = at => sound.boom(at * 1.6 - .8, .16); const newYear = card.occasion === 'new-year' && card.sky; sound.play(card.music, { from: Math.max(0, tracks[card.music].drop - 1) }); recorder.start(1000); const began = performance.now(); let last = began, scene = 0, broken = false;
            await new Promise(done => { const frame = now => {
                const t = (now - began) / 1000; if (document.hidden) { broken = true; done(); return; } stage.energy += (sound.level() - stage.energy) * .3; stage.step(Math.min(.05, (now - last) / 1000)); last = now;
                if (scene === 0 && t > 1) { scene = 1; stage.climax(); sound.boom(0, .5); stage.write(newYear ? card.sky : card.to, { hold: newYear ? 1.9 : 3.8, tall: .2 }); } if (scene === 1 && t > 4.3 && newYear) { scene = 2; stage.write(card.to, { hold: 2.4, tall: .2 }); } if (scene < 3 && t > 7.6) { scene = 3; stage.clear(); stage.write(card.to, { hold: 0, top: .07, tall: .13 }); }
                stage.draw(); if (t > 8) letter(stage.ctx, W, H, photo, Math.min(1, (t - 8) / .8)); status.textContent = `Filming your card, ${Math.max(0, Math.ceil(LONG - t))} seconds left. Keep this page open.`; if (t >= LONG) done(); else requestAnimationFrame(frame); }; requestAnimationFrame(frame); });
            recorder.stop(); await finished; sound.stop(.1); sound.rest(); if (broken) throw new Error('hidden'); await deliver(new Blob(parts, { type: 'video/mp4' }), slug + '.mp4', video, 'Share video');
        } catch (error) { sound.stop(.1); video.disabled = false; status.textContent = error.message === 'hidden' ? 'Filming stopped because the page was hidden. Try again and keep it open.' : 'This device could not make the video. The picture works everywhere.'; }
    });

    /* Answers appear while the sender watches. */
    const answers = $('[data-answers]'), seen = () => new Set([...answers.querySelectorAll('[data-answer]')].map(item => item.dataset.answer)); let waiting = 0, tries = 0, shown = '';
    const cheer = item => {
        const face = item.querySelector('b').textContent, note = document.createElement('div'); note.className = 'toast'; note.setAttribute('role', 'status'); note.textContent = `${face} ${item.querySelector('span').firstChild.textContent}`; document.querySelector('.toast.card-news')?.remove(); note.classList.add('card-news'); document.body.append(note); setTimeout(() => note.remove(), 6000); navigator.vibrate?.([20, 60, 20]);
    };
    const look = async () => {
        clearTimeout(waiting); if (document.hidden) return; // Then the answer comes by email instead.
        try { const response = await fetch(answers.dataset.answers, { credentials: 'same-origin', headers: { Accept: 'application/json' } }); if (response.status === 404) return; if (response.ok) { const result = await response.json(), before = seen(); if (result.html !== shown) answers.innerHTML = shown = result.html; const fresh = [...answers.querySelectorAll('[data-answer]')].filter(item => !before.has(item.dataset.answer)); fresh.forEach(item => item.classList.add('new')); if (fresh.length) { cheer(fresh[0]); tries = 0; } } } catch (_) { /* Offline for a moment. The next look will catch up. */ }
        waiting = setTimeout(look, (tries++ < 60 ? 8 : 30) * 1000);
    };
    waiting = setTimeout(look, 6000); document.addEventListener('visibilitychange', () => { if (!document.hidden) { tries = 0; look(); } });

    const alerts = $('[data-alerts]');
    alerts.addEventListener('submit', async event => {
        event.preventDefault(); event.stopImmediatePropagation(); const say = alerts.querySelector('[data-alerts-status]'), button = alerts.querySelector('button'); button.disabled = true;
        try { const response = await fetch(alerts.action, { method: 'POST', body: new FormData(alerts), credentials: 'same-origin', headers: { Accept: 'application/json' } }), result = await response.json().catch(() => ({})); say.textContent = response.ok ? (result.email ? `Done. We will write to ${result.email} when someone answers.` : 'Emails about this card are off.') : Object.values(result.errors || {})[0]?.[0] || 'That did not work. Refresh the page and try again.'; }
        catch (_) { say.textContent = 'We could not reach TinyUrls. Check your connection and try again.'; }
        button.disabled = false;
    });

    /* The same card for more people */
    const form = $('[data-again]'), list = $('[data-again-list]'), problem = $('[data-again-error]');
    form.addEventListener('submit', async event => {
        event.preventDefault(); event.stopImmediatePropagation(); const button = form.querySelector('button'), input = form.querySelector('[name=to_name]'); problem.hidden = true; if (!input.value.trim()) { input.focus(); return; } button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: { Accept: 'application/json' } }), result = await response.json().catch(() => ({})); if (!response.ok) throw new Error(result.errors ? Object.values(result.errors)[0][0] : response.status === 429 ? 'That was a lot of cards at once. Wait a minute, then try again.' : 'That did not work. Refresh the page and try again.');
            const row = document.createElement('div'), name = document.createElement('b'), copy = document.createElement('button'), send = document.createElement('a'); name.textContent = result.to; copy.type = 'button'; copy.className = 'btn quiet sm'; copy.dataset.copy = result.url; copy.textContent = 'Copy'; send.className = 'btn whatsapp sm'; send.target = '_blank'; send.rel = 'noopener noreferrer'; send.href = 'https://wa.me/?text=' + encodeURIComponent(result.text + '\n' + result.url); send.textContent = 'WhatsApp'; row.append(name, copy, send); list.prepend(row); input.value = ''; input.focus();
        } catch (error) { problem.textContent = /fetch/i.test(error.message) ? 'We could not reach TinyUrls. Check your connection and try again.' : error.message; problem.hidden = false; }
        button.disabled = false;
    });
})();
