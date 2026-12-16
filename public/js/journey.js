/* Scroll-driven characters on public pages.
   Each character has three resting places in the page: the dock under the hero, a gap in the sentence and a spot in the
   showcase. While it rests, the copy in that place is visible, so it scrolls perfectly with the page. In between, one
   "flyer" travels from place to place, shrinking on the way up and growing on the way down, in step with the scroll. */
(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const clamp = value => Math.max(0, Math.min(1, value));
    const mix = (from, to, at) => from + (to - from) * at;
    const inOut = t => t < .5 ? 4 * t * t * t : 1 - (-2 * t + 2) ** 3 / 2;
    const out = t => 1 - (1 - t) ** 3;
    const steps = [];

    const journey = document.querySelector('[data-journey]');
    if (journey) {
        const promise = journey.querySelector('.promise'), line = journey.querySelector('[data-words]');

        // Every word becomes its own element so it can fade in; the characters' gaps stay where they are.
        const words = [];
        [...line.childNodes].forEach(node => {
            if (node.nodeType !== Node.TEXT_NODE) { words.push(node); return; }
            const parts = node.textContent.split(/(\s+)/).filter(Boolean).map(text => {
                if (/^\s+$/.test(text)) return document.createTextNode(' ');
                const word = Object.assign(document.createElement('span'), { className: 'word', textContent: text });
                words.push(word);
                return word;
            });
            node.replaceWith(...parts);
        });
        journey.classList.add('live');

        const cast = [...journey.querySelectorAll('[data-dock]')].map(dock => {
            const who = dock.dataset.dock, slot = journey.querySelector(`[data-slot="${who}"]`), seat = document.querySelector(`[data-arrive="${who}"]`);
            const flyer = document.createElement('div');
            flyer.className = 'flyer'; flyer.setAttribute('aria-hidden', 'true');
            flyer.append(dock.firstElementChild.cloneNode(true));
            document.body.append(flyer);
            return { dock, slot, seat, flyer, pupils: flyer.querySelector('.pupils'), up: 0, down: 0, at: null, word: words.indexOf(slot) / (words.length - 1) };
        });
        const shown = words.map(() => -1);
        let reveal = 0;

        const place = (actor, where) => {
            if (actor.at === where) return;
            const landed = actor.at === 'flyer';
            actor.at = where;
            for (const name of ['dock', 'slot', 'seat']) {
                actor[name].classList.toggle('away', name !== where);
                actor[name].classList.toggle('touched', name === where && landed);
            }
            actor.flyer.style.visibility = where === 'flyer' ? 'visible' : 'hidden';
        };

        steps.push((ease, height) => {
            const box = promise.getBoundingClientRect();
            const start = height * .34, travel = start + box.height - height;
            const progress = clamp((start - box.top) / travel);
            // The sentence is complete at 78%, leaving a beat to read it before it scrolls away.
            const target = clamp(progress / .78);
            reveal += (target - reveal) * ease;
            if (Math.abs(target - reveal) < .0008) reveal = target;

            const places = cast.map(actor => [actor.dock, actor.slot, actor.seat].map(element => element.getBoundingClientRect()));
            const sideways = Math.abs(places[0][2].top - places[1][2].top) < 4;

            words.forEach((word, index) => {
                const value = Math.round(clamp((reveal * 1.12 - index / words.length) * 9) * 50) / 50;
                if (value === shown[index]) return;
                shown[index] = value;
                word.style.opacity = value;
                if (!word.dataset.slot) word.style.transform = value === 1 ? '' : `translateY(${(1 - value) * .42}em)`;
            });

            let moving = reveal !== target;
            cast.forEach((actor, index) => {
                const [dock, slot, seat] = places[index];
                const leaves = actor.word / 1.12 - .12;
                const up = clamp((target - leaves) / .17);
                const down = clamp((height * 1.36 - (sideways ? index * height * .05 : 0) - seat.bottom) / (height * .44));
                actor.up += (up - actor.up) * ease; actor.down += (down - actor.down) * ease;
                if (Math.abs(up - actor.up) < .002) actor.up = up;
                if (Math.abs(down - actor.down) < .002) actor.down = down;
                if (actor.up !== up || actor.down !== down) moving = true;

                if (actor.down === 1) return place(actor, 'seat');
                if (actor.down === 0 && actor.up === 0) return place(actor, 'dock');
                if (actor.down === 0 && actor.up === 1) return place(actor, 'slot');
                place(actor, 'flyer');

                const rise = inOut(actor.up), drop = inOut(actor.down), side = index % 2 ? 1 : -1;
                const x = mix(mix(dock.left, slot.left, out(actor.up)), seat.left, drop);
                const y = mix(mix(dock.top, slot.top, rise), seat.top, drop) - Math.sin(Math.PI * actor.up) * 26 * (1 - drop);
                const size = mix(mix(dock.width, slot.width, rise), seat.width, inOut(clamp(actor.down * 1.15)));
                const turn = (Math.sin(Math.PI * actor.up) * 16 * (1 - drop) + Math.sin(Math.PI * actor.down) * -20) * side;
                // Turn around the middle: shift to the centre, rotate, shift back.
                actor.flyer.style.transform = `translate3d(${x + size / 2}px, ${y + size / 2}px, 0) rotate(${turn}deg) scale(${size / 200}) translate(-100px, -100px)`;
                const goal = actor.down > 0 ? seat : slot;
                const gx = goal.left - x, gy = goal.top - y, far = Math.hypot(gx, gy) || 1;
                actor.pupils.style.transform = `translate(${gx / far * 5}px, ${gy / far * 5}px)`;
            });

            return moving;
        });
    }

    /* Characters that drop onto the top edge of a section as it arrives. */
    const perches = [...document.querySelectorAll('[data-perch]')].map(element => ({ element, now: -1 }));
    if (perches.length) {
        steps.push((ease, height) => {
            let moving = false;
            const tops = perches.map(perch => perch.element.parentElement.getBoundingClientRect().top);
            perches.forEach((perch, index) => {
                const target = clamp((height * .98 - tops[index]) / (height * .42));
                if (perch.now < 0) perch.now = target;
                else if (perch.now === target) return;
                perch.now += (target - perch.now) * ease;
                if (Math.abs(target - perch.now) < .002) perch.now = target; else moving = true;
                const fall = perch.now, size = mix(.28, 1, out(fall));
                perch.element.style.opacity = Math.min(1, fall * 4);
                perch.element.style.transform = fall === 1 ? '' : `translateY(${(1 - inOut(fall)) * -height * .2}px) rotate(${(1 - fall) * -38}deg) scale(${size})`;
            });
            return moving;
        });
    }

    /* The character in a page heading shrinks away as you read on, and comes back when you return. */
    const casts = [...document.querySelectorAll('[data-recede]')].map(element => ({ element, now: 0 }));
    if (casts.length) {
        steps.push((ease, height) => {
            let moving = false;
            casts.forEach(cast => {
                const target = clamp(scrollY / (height * .62));
                if (cast.now === target) return;
                cast.now += (target - cast.now) * ease;
                if (Math.abs(target - cast.now) < .002) cast.now = target; else moving = true;
                cast.element.style.transform = `scale(${mix(1, .42, cast.now)}) rotate(${cast.now * 7}deg)`;
            });
            return moving;
        });
    }

    if (!steps.length) return;
    let queued = false, last = 0, settled = false;
    const frame = now => {
        // The same glide on 60 Hz and 120 Hz screens.
        const passed = last ? Math.min(50, now - last) : 16;
        const ease = settled ? 1 - Math.pow(1 - .17, passed / 16.7) : 1;
        settled = true;
        const moving = steps.map(step => step(ease, innerHeight)).some(Boolean);
        queued = moving; last = moving ? now : 0;
        if (moving) requestAnimationFrame(frame);
    };
    const wake = () => { if (!queued) { queued = true; requestAnimationFrame(frame); } };
    addEventListener('scroll', wake, { passive: true });
    addEventListener('resize', wake);
    document.fonts?.ready.then(wake);
    wake();
})();
