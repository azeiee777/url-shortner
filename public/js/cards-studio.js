/* The studio where greeting cards are made. The form also works as a plain form; this adds the live parts. */
(() => {
    const { Stage, Sound, Player, Recorder } = window.Cards, $ = (selector, root = document) => root.querySelector(selector), $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const form = $('[data-studio]'); if (!form) return;
    const data = JSON.parse($('#studio-data').textContent), tracks = JSON.parse($('#card-music').textContent), field = form.elements, calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const HEADLINES = { birthday: 'Happy Birthday', 'thank-you': 'Thank you', congratulations: 'Congratulations', love: 'Thinking of you' };

    /* Hero: whatever name is typed appears in the sky. */
    const hero = $('[data-hero]');
    if (hero) {
        const stage = new Stage($('canvas', hero), 'midnight'), input = $('#hero-name'), names = ['Aziz', 'माँ', data.year, 'Rahul', 'Papa', 'আম্মু', 'Best friend']; let turn = 0, timer = 0;
        const show = () => { clearTimeout(timer); const own = input.value.trim(); stage.clear(); stage.write(own || names[turn++ % names.length], { hold: own ? 0 : 3.4, top: innerWidth < 700 ? .13 : .1, tall: innerWidth < 700 ? .2 : .26, from: [stage.w / 2, stage.h * .5] }); if (!own) timer = setTimeout(show, 4700); };
        new IntersectionObserver(([entry]) => { if (entry.isIntersecting) stage.start(); else stage.stop(); }).observe(hero);
        document.fonts.load("50px 'Rozha One'").finally(() => setTimeout(show, 500));
        input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(show, 450); });
        $('[data-hero-form]').addEventListener('submit', event => { event.preventDefault(); if (input.value.trim()) { field.to_name.value = input.value.trim(); save(); } $('#studio').scrollIntoView({ behavior: calm ? 'auto' : 'smooth' }); setTimeout(() => (field.to_name.value ? field.from_name : field.to_name).focus({ preventScroll: true }), calm ? 0 : 700); });
        hero.addEventListener('pointerdown', event => { if (event.target.closest('form, a')) return; const box = hero.getBoundingClientRect(); stage.tap(event.clientX - box.left, event.clientY - box.top); });
    }

    /* Drafts stay on this device, so signing up for a photo never loses the words. */
    const DRAFT = 'tinyurls-card-draft', KEPT = ['to_name', 'from_name', 'occasion', 'headline', 'message', 'scene', 'music', 'lettering', 'colour'];
    const save = () => { if (data.editing) return; try { localStorage.setItem(DRAFT, JSON.stringify({ at: Date.now(), ...Object.fromEntries(KEPT.map(name => [name, field[name].value])) })); } catch (_) { /* Storage may be blocked. */ } };
    if (!data.editing && !$('.studio-form .error:not([hidden])')) {
        try { const draft = JSON.parse(localStorage.getItem(DRAFT)); if (draft && Date.now() - draft.at < 3 * 864e5) KEPT.forEach(name => { if (draft[name] && !(data.replyTo && ['to_name', 'from_name', 'message'].includes(name))) field[name].value = draft[name]; }); } catch (_) { /* Start fresh. */ }
    }
    form.addEventListener('input', save); form.addEventListener('change', save);

    /* Words */
    const language = $('#language'), ideas = $('[data-ideas]'), count = $('[data-count]');
    const measure = () => { count.textContent = `${field.message.value.length} of ${field.message.maxLength}`; };
    const known = () => [...Object.values(data.languages).map(item => item[1]), ...Object.values(HEADLINES)];
    const setMessage = text => { field.message.value = text; measure(); save(); };
    let suggested = null;
    const suggest = text => { // Never throw away words someone wrote themselves.
        if (field.message.value.trim() && field.message.value !== suggested && !confirmReplace()) return; suggested = text; setMessage(text); clearError('message');
    };
    let asked = false; const confirmReplace = () => { if (asked) return true; asked = window.confirm('Replace what you have written?'); return asked; };
    const drawIdeas = () => {
        const occasion = field.occasion.value, chosen = data.languages[language.value], list = occasion === 'new-year' && chosen[2] ? [[chosen[0], chosen[2]]] : data.occasions[occasion].wishes;
        ideas.replaceChildren(...list.map(([label, text]) => { const chip = document.createElement('button'); chip.type = 'button'; chip.textContent = label; chip.addEventListener('click', () => suggest(text)); return chip; }));
        $('[data-language] .field').hidden = occasion !== 'new-year'; showMidnight();
    };
    const setHeadline = () => { if (!field.headline.value.trim() || known().includes(field.headline.value.trim())) field.headline.value = field.occasion.value === 'new-year' ? data.languages[language.value][1] : HEADLINES[field.occasion.value]; };
    language.addEventListener('change', () => { setHeadline(); drawIdeas(); save(); });
    $$('[name=occasion]', form).forEach(input => input.addEventListener('change', () => { setHeadline(); drawIdeas(); }));
    field.message.addEventListener('input', () => { measure(); asked = false; });

    /* When it opens */
    const midnight = new Date(Number(data.year), 0, 1), middle = $('[data-midnight]'), later = $('[data-later]'), laterInput = $('#later'), local = date => new Date(date - date.getTimezoneOffset() * 6e4).toISOString().slice(0, 16);
    const showMidnight = () => { const possible = field.occasion.value === 'new-year' && midnight > Date.now() && midnight - Date.now() < 92 * 864e5; middle.hidden = !possible; if (!possible && field.when.value === 'midnight') field.when.value = 'now'; };
    const showLater = () => { later.hidden = field.when.value !== 'later'; if (!later.hidden) laterInput.min = local(new Date()); };
    if (data.opensAt) { const at = new Date(data.opensAt); if (+at === +midnight) field.when.value = 'midnight'; else laterInput.value = local(at); }
    $$('[name=when]', form).forEach(input => input.addEventListener('change', () => { showLater(); clearError('opens_at'); }));

    /* Songs */
    const sound = new Sound(tracks); let listening = null;
    const listen = name => {
        $$('[data-play]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.play === name)));
        listening = name; if (!name) { sound.stop(.4); return; } sound.unlock(); sound.play(name, { from: Math.max(0, tracks[name].drop - 1), fade: .5 }).catch(() => listen(null));
    };
    $$('[data-play]').forEach(button => button.addEventListener('click', () => { const name = button.dataset.play; if (listening === name) listen(null); else { field.music.value = name; songTouched = true; save(); listen(name); } }));
    let songTouched = data.editing;
    $$('[name=music]', form).forEach(input => input.addEventListener('change', () => { songTouched = true; if (input.value === 'none') listen(null); else if (listening) listen(input.value); }));
    /* Colours: the scene's own, or a set of their choice. */
    const lookNow = () => { const own = data.looks[field.scene.value], set = data.colours[field.colour.value]; return set ? { ...set, name: field.scene.value in data.day ? set.day : set.name } : own; };
    const showOwn = () => { const look = data.looks[field.scene.value], swatch = $('[data-own-colours]'); [['--e', 'env'], ['--p', 'paper'], ['--w', 'wax']].forEach(([name, key]) => swatch.style.setProperty(name, look[key])); };
    $$('[name=scene]', form).forEach(input => input.addEventListener('change', showOwn)); showOwn();
    $$('[name=scene]', form).forEach(input => input.addEventListener('change', () => { if (!songTouched) field.music.value = input.dataset.song; save(); }));
    document.addEventListener('visibilitychange', () => { if (document.hidden && listening) listen(null); });

    /* Photo: made smaller here, so it uploads quickly on a phone. */
    let photo = null, photoUrl = data.photo, removePhoto = false, voice = null, removeVoice = false;
    const showPhoto = () => { const image = $('[data-photo-image]'); if (!image) return; image.hidden = !photoUrl; if (photoUrl) image.src = photoUrl; else image.removeAttribute('src'); $('[data-photo-remove]').hidden = !photoUrl; };
    field.photo?.addEventListener('change', async () => {
        const file = field.photo.files[0]; if (!file) return; clearError('photo'); let ready = file;
        try {
            const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' }), scale = Math.min(1, 1400 / Math.max(bitmap.width, bitmap.height)), canvas = document.createElement('canvas'); canvas.width = Math.round(bitmap.width * scale); canvas.height = Math.round(bitmap.height * scale);
            const context = canvas.getContext('2d'); context.fillStyle = '#fff'; context.fillRect(0, 0, canvas.width, canvas.height); context.drawImage(bitmap, 0, 0, canvas.width, canvas.height); ready = await new Promise(done => canvas.toBlob(done, 'image/jpeg', .88)) || file;
        } catch (_) { if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) { setError('photo', 'This browser cannot read that photo. Try a JPEG or PNG.'); field.photo.value = ''; return; } }
        if (photo) URL.revokeObjectURL(photoUrl); photo = ready; photoUrl = URL.createObjectURL(ready); removePhoto = false; showPhoto();
    });
    $('[data-photo-remove]')?.addEventListener('click', () => { photo = null; photoUrl = null; removePhoto = true; field.photo.value = ''; showPhoto(); });

    /* Voice */
    const box = $('[data-voice]');
    if (box) {
        const button = $('[data-record]', box), status = $('[data-voice-status]', box), play = $('[data-voice-play]', box), remove = $('[data-voice-remove]', box), limit = Number(box.dataset.limit), first = status.textContent; let recorder = null;
        const settle = () => { recorder = null; box.classList.remove('recording'); button.setAttribute('aria-label', 'Record your voice'); };
        if (!Recorder.supported) { button.disabled = true; status.textContent = 'This browser cannot record sound. Try Chrome or Safari.'; }
        button.addEventListener('click', async () => {
            if (recorder) { recorder.stop(); return; }
            listen(null); sound.hush(); clearError('voice'); const mine = recorder = new Recorder(limit);
            try {
                await mine.start((seconds, level) => { box.style.setProperty('--level', level); status.textContent = `Recording, ${Math.max(0, Math.ceil(limit - seconds))} seconds left. Tap to stop.`; }); box.classList.add('recording'); button.setAttribute('aria-label', 'Stop recording');
                const result = await mine.done; settle(); if (result.seconds < .6) { status.textContent = 'That was too short. Tap, speak, then tap again.'; return; }
                voice = result; removeVoice = false; status.textContent = `Your voice note is ${Math.round(result.seconds)} seconds long.`; play.hidden = remove.hidden = false;
            } catch (error) { mine.stop(); settle(); status.textContent = first; setError('voice', error.name === 'NotAllowedError' ? 'Your browser is blocking the microphone. Allow it in the address bar, then try again.' : 'We could not record. Check that a microphone is connected.'); }
        });
        play.addEventListener('click', () => { if (sound.voice) { sound.hush(); return; } listen(null); play.textContent = 'Stop'; sound.speak(voice ? voice.buffer : data.voice, () => { play.textContent = 'Listen'; }).catch(() => { play.textContent = 'Listen'; setError('voice', 'We could not play that. Please record it again.'); }); });
        remove.addEventListener('click', () => { sound.hush(); voice = null; removeVoice = true; play.hidden = remove.hidden = true; status.textContent = `Up to ${limit} seconds. The music goes quiet while you speak.`; });
    }

    /* Errors sit next to the thing they are about. */
    const spot = name => $(`[data-error="${name}"]`) || (() => { const input = field[name]; if (!input?.closest) return $('[data-error=limit]'); const line = document.createElement('p'); line.className = 'error'; line.dataset.error = name; line.id = 'error-' + name; input.setAttribute('aria-describedby', line.id); input.closest('.field').append(line); return line; })();
    const setError = (name, text) => { const line = spot(name); line.textContent = text; line.hidden = false; if (field[name]?.setAttribute) field[name].setAttribute('aria-invalid', 'true'); return line; };
    const clearError = name => { const line = $(`[data-error="${name}"]`); if (line) { line.hidden = true; line.textContent = ''; } if (field[name]?.removeAttribute) field[name].removeAttribute('aria-invalid'); };
    ['to_name', 'from_name', 'headline', 'message'].forEach(name => field[name].addEventListener('input', () => clearError(name)));
    const reveal = names => { const target = field[names[0]]?.focus ? field[names[0]] : spot(names[0]); target.scrollIntoView({ block: 'center', behavior: calm ? 'auto' : 'smooth' }); target.focus?.({ preventScroll: true }); };

    /* Preview: the real player, with what is in the form. */
    const dialog = $('#card-preview'); let player = null;
    const text = (name, spare) => field[name].value.trim() || spare;
    $('[data-preview]').addEventListener('click', () => {
        listen(null); sound.hush(); dialog.showModal(); document.documentElement.style.overflow = 'hidden'; player = player || new Player($('.gc', dialog), { tracks, onClose: () => dialog.close() });
        player.load({ to: text('to_name', 'Aziz'), from: text('from_name', 'You'), headline: text('headline', 'Happy New Year'), message: text('message', 'Your message will appear here, one word at a time.'), occasion: field.occasion.value, sky: field.occasion.value === 'new-year' ? data.year : null, scene: field.scene.value, music: field.music.value, lettering: field.lettering.value, look: lookNow(), art: $(`[name=scene][value=${field.scene.value}] + span img`).src, photo: photoUrl, voice: voice ? voice.buffer : removeVoice ? null : data.voice, voiceSeconds: voice ? voice.seconds : data.voiceSeconds });
    });
    dialog.addEventListener('close', () => { player?.close(); document.documentElement.style.overflow = ''; });

    /* Send */
    const button = $('[data-send]'), label = $('span', button), idle = label.textContent; let sending = false;
    form.addEventListener('submit', async event => {
        event.preventDefault(); if (sending) return; ['to_name', 'from_name', 'headline', 'message', 'photo', 'voice', 'opens_at', 'limit'].forEach(clearError);
        const missing = Object.entries({ to_name: 'Who is this card for?', from_name: 'Add your name, so they know who sent it.', headline: 'Add a greeting, such as “Happy New Year”.', message: 'Write a few words, or pick one of our wishes.' }).filter(([name]) => !field[name].value.trim());
        if (missing.length) { missing.forEach(([name, problem]) => setError(name, problem)); reveal(missing.map(([name]) => name)); return; }
        let opens = ''; if (field.when.value === 'midnight') opens = midnight.toISOString(); else if (field.when.value === 'later') { const at = new Date(laterInput.value); if (!laterInput.value || at <= Date.now()) { setError('opens_at', 'Choose a date and time that is still to come.'); laterInput.focus(); return; } opens = at.toISOString(); }
        const body = new FormData(form); body.set('opens_at', opens); body.delete('when'); body.delete('photo'); if (photo) body.set('photo', photo, 'photo.jpg'); if (voice) body.set('voice', voice.file, 'voice.wav'); if (removePhoto) body.set('remove_photo', '1'); if (removeVoice) body.set('remove_voice', '1');
        sending = true; button.disabled = true; label.textContent = 'Sealing the envelope…';
        try {
            const response = await fetch(form.action, { method: 'POST', body, credentials: 'same-origin', headers: { Accept: 'application/json' } }), result = await response.json().catch(() => ({}));
            if (result.redirect) { if (response.ok) try { localStorage.removeItem(DRAFT); } catch (_) { /* Fine. */ } location.href = result.redirect; return; }
            if (response.status === 422) { const names = Object.keys(result.errors || {}); names.forEach(name => setError(name, result.errors[name][0])); reveal(names); }
            else setError('limit', { 419: 'This page was open for a long time. Refresh it; your words are saved.', 429: 'That was a lot of cards at once. Wait a minute, then try again.', 413: 'The photo or recording is too large to upload.' }[response.status] || 'Something went wrong on our side. Your words are saved, so please try again.');
        } catch (_) { setError('limit', 'We could not reach TinyUrls. Check your connection and try again.'); }
        sending = false; button.disabled = false; label.textContent = idle;
    });
    addEventListener('pageshow', event => { if (event.persisted) { sending = false; button.disabled = false; label.textContent = idle; } });

    drawIdeas(); measure(); showLater(); showPhoto();
})();
