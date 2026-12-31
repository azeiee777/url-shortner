/* Scroll-driven characters on public pages.
   Each character has three resting places in the page: the dock under the hero, a gap in the sentence and a spot in the
   showcase. While it rests, the copy in that place is visible, so it scrolls perfectly with the page. In between, one
   "flyer" travels from place to place, shrinking on the way up and growing on the way down, in step with the scroll.

   What keeps it smooth:
   - One spring follows the scroll position and everything is worked out from it, so speed never changes suddenly.
   - Flyers live in a layer that sticks and scrolls exactly like the sentence, so the browser moves them with the page.
   - While moving, only transform and opacity change. Nothing is painted again.
   - Positions are measured when the layout changes, not on every frame. */
(() => {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const clamp = value => Math.max(0, Math.min(1, value));
    const mix = (from, to, at) => from + (to - from) * at;
    const smooth = t => t * t * (3 - 2 * t); // Starts and stops gently.
    const hump = t => 4 * t * (1 - t); // 0 at both ends, 1 in the middle.
    const make = (name, className, parent) => {
        const element = Object.assign(document.createElement(name), { className });
        parent.append(element);
        return element;
    };
    const parts = []; // Each has measure(height, scroll) and draw(position, scroll).

    const journey = document.querySelector('[data-journey]');
    if (journey) {
        const promise = journey.querySelector('.promise'), stick = journey.querySelector('.promise-stick'), row = journey.querySelector('.crew-dock'), line = journey.querySelector('[data-words]');

        // Every word becomes its own element so it can fade in; the characters' gaps stay where they are.
        const words = [];
        [...line.childNodes].forEach(node => {
            if (node.nodeType !== Node.TEXT_NODE) { words.push(node); return; }
            const pieces = node.textContent.split(/(\s+)/).filter(Boolean).map(text => {
                if (/^\s+$/.test(text)) return document.createTextNode(' ');
                const word = Object.assign(document.createElement('span'), { className: 'word', textContent: text });
                words.push(word);
                return word;
            });
            node.replaceWith(...pieces);
        });
        journey.classList.add('live');

        const rail = make('div', 'flight', journey), stage = make('div', 'stage', rail);
        rail.setAttribute('aria-hidden', 'true');

        const cast = [...journey.querySelectorAll('[data-dock]')].map(dock => {
            const who = dock.dataset.dock;
            const rests = { dock, slot: journey.querySelector(`[data-slot="${who}"]`), seat: document.querySelector(`[data-arrive="${who}"]`) };
            const flyer = make('div', 'flyer', stage), shade = make('canvas', 'shade', flyer);
            const body = dock.firstElementChild.cloneNode(true), eyes = body.cloneNode(true);
            body.querySelectorAll('g').forEach(group => group.remove());
            eyes.querySelectorAll('image, .lids').forEach(element => element.remove());
            eyes.classList.add('eyes');
            flyer.dataset.fly = who; flyer.append(body, eyes);
            return { rests, flyer, shade, eyes, art: body.querySelector('image').getAttribute('href'), at: null, word: words.indexOf(rests.slot) / (words.length - 1) };
        });

        const place = (actor, where) => {
            if (actor.at === where) return;
            const landed = actor.at === 'flyer';
            actor.at = where;
            for (const name in actor.rests) {
                actor.rests[name].classList.toggle('away', name !== where);
                actor.rests[name].classList.toggle('touched', name === where && landed);
            }
            actor.flyer.style.visibility = where === 'flyer' ? 'visible' : 'hidden';
        };
        // Where the resting copy is looking, so the eyes do not jump at take-off or landing.
        const gaze = rest => rest.firstElementChild.gaze || [0, 0];

        // The soft shadow is drawn once and then only faded.
        const shadow = (actor, size) => {
            const image = new Image();
            image.onload = () => {
                const scale = .5, pad = 50, { shade } = actor, side = (size + pad * 2) * scale;
                shade.width = shade.height = Math.ceil(side);
                Object.assign(shade.style, { left: `${-pad}px`, top: `${-pad}px`, width: `${size + pad * 2}px`, height: `${size + pad * 2}px` });
                const pen = shade.getContext('2d');
                pen.shadowColor = 'rgb(20 12 60 / .24)'; pen.shadowBlur = 32 * scale;
                pen.shadowOffsetX = side * 2; pen.shadowOffsetY = 18 * scale;
                pen.drawImage(image, pad * scale - side * 2, pad * scale, size * scale, size * scale);
            };
            image.src = actor.art;
        };

        const between = (low, value, high) => Math.max(low, Math.min(high, value));
        let from = 0, span = 1, size = 0, opens = 0, top = 0, ends = 0, shelf = 0; // Page positions, in pixels.
        parts.push({
            measure(height, scroll) {
                const box = promise.getBoundingClientRect(), sheet = stick.getBoundingClientRect(), dock = row.getBoundingClientRect();
                top = box.top + scroll;
                opens = journey.getBoundingClientRect().top + scroll; // The stage starts to stick here, the sentence at `top`…
                ends = box.bottom + scroll - sheet.height; // …and both let go here.
                shelf = parseFloat(getComputedStyle(row).top); // Where the dock sticks, from the top of the screen.
                // The sentence is complete at 78%, leaving a beat to read it before it scrolls away.
                from = top - height * .34;
                span = Math.max(1, (box.height - height * .66) * .78);
                const seats = cast.map(actor => actor.rests.seat.getBoundingClientRect());
                const spot = (box, left, above) => ({ x: box.left - left + box.width / 2, y: box.top - above + box.height / 2, size: box.width });
                const sideways = Math.abs(seats[0].top - seats[1].top) < 4;
                cast.forEach((actor, index) => {
                    actor.spots = [spot(actor.rests.dock.getBoundingClientRect(), sheet.left, dock.top), spot(actor.rests.slot.getBoundingClientRect(), sheet.left, sheet.top), spot(seats[index], sheet.left, -scroll)];
                    // Lands just as its words appear. It sets off early enough for the flight to be unhurried.
                    actor.land = from + (actor.word / 1.12 + .05) * span;
                    actor.lift = Math.min(Math.max(actor.land - height * .72, 24), actor.land - height * .2);
                    actor.fall = seats[index].bottom + scroll - height * (1.54 - (sideways ? index * .05 : 0));
                    actor.rest = actor.fall + height * .68;
                });
                const largest = Math.ceil(Math.max(cast[0].rests.dock.offsetWidth, cast[0].rests.seat.offsetWidth));
                if (largest && largest !== size) {
                    size = largest;
                    stage.style.setProperty('--flyer', `${size}px`);
                    cast.forEach(actor => shadow(actor, size));
                }
            },
            draw(position, scroll) {
                const reveal = clamp((position - from) / span);
                words.forEach((word, index) => {
                    if (word.dataset.slot) return; // The character itself arrives here, fully visible.
                    const value = clamp((reveal * 1.12 - index / words.length) * 9);
                    if (value === word.shown) return;
                    word.shown = value;
                    word.style.opacity = value;
                    word.style.transform = `translate3d(0, ${((1 - smooth(value)) * .42).toFixed(3)}em, 0)`;
                });

                // How far the dock, the sentence and the page have moved against the stage, which sticks to the screen.
                const base = between(opens, scroll, ends), shifts = [Math.max(top, scroll + shelf) - base, between(top, scroll, ends) - base, -base];
                cast.forEach((actor, index) => {
                    actor.up = clamp((position - actor.lift) / (actor.land - actor.lift));
                    actor.down = clamp((position - actor.fall) / (actor.rest - actor.fall));
                    if (actor.down === 1) return place(actor, 'seat');
                    if (actor.down === 0 && actor.up === 0) return place(actor, 'dock');
                    if (actor.down === 0 && actor.up === 1) return place(actor, 'slot');

                    const [dock, slot, seat] = actor.spots.map((spot, at) => ({ ...spot, y: spot.y + shifts[at] })), side = index % 2 ? 1 : -1;
                    const rise = smooth(actor.up), drop = smooth(actor.down), lift = hump(rise) * (1 - drop), sink = hump(drop);
                    const x = mix(mix(dock.x, slot.x, rise), seat.x, drop);
                    const y = mix(mix(dock.y, slot.y, rise), seat.y, drop) - lift * 26;
                    const width = mix(mix(dock.size, slot.size, rise), seat.size, drop);
                    const turn = (lift * 16 - sink * 20) * side;
                    actor.flyer.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0) rotate(${turn.toFixed(2)}deg) scale(${(width / size).toFixed(4)}) translate(-50%, -50%)`;

                    // The eyes look ahead in the air, and match the resting copy at both ends.
                    const air = Math.max(lift, sink), goal = actor.down > 0 ? seat : slot, gx = goal.x - x, gy = goal.y - y, far = Math.hypot(gx, gy) || 1;
                    const now = gaze(actor.rests[actor.down > .5 ? 'seat' : actor.down > 0 || actor.up > .5 ? 'slot' : 'dock']);
                    const look = [mix(now[0], gx / far * 5, air), mix(now[1], gy / far * 5, air)].map(value => (value / 120 * size).toFixed(2));
                    actor.eyes.style.transform = `translate3d(${look[0]}px, ${look[1]}px, 0)`;
                    actor.shade.style.opacity = air.toFixed(3);
                    place(actor, 'flyer');
                });
            },
        });
    }

    /* Characters that drop onto the top edge of a section as it arrives. */
    const perches = [...document.querySelectorAll('[data-perch]')].map(element => ({ element, top: 0, shown: -1 }));
    if (perches.length) {
        let tall = 1;
        parts.push({
            measure(height, scroll) {
                tall = height;
                perches.forEach(perch => { perch.top = perch.element.parentElement.getBoundingClientRect().top + scroll; });
            },
            draw(position) {
                perches.forEach(perch => {
                    const fall = clamp((tall * .98 - perch.top + position) / (tall * .46));
                    if (fall === perch.shown) return;
                    perch.shown = fall;
                    const eased = smooth(fall);
                    perch.element.style.opacity = clamp(fall * 3.2);
                    perch.element.style.transform = `translate3d(0, ${((eased - 1) * tall * .2).toFixed(2)}px, 0) rotate(${((eased - 1) * 38).toFixed(2)}deg) scale(${mix(.28, 1, eased).toFixed(4)})`;
                });
            },
        });
    }

    /* The character in a page heading shrinks away as you read on, and comes back when you return. */
    const casts = [...document.querySelectorAll('[data-recede]')];
    if (casts.length) {
        let tall = 1;
        parts.push({
            measure(height) { tall = height; },
            draw(position) {
                const gone = clamp(position / (tall * .62));
                casts.forEach(element => { element.style.transform = `scale(${mix(1, .42, gone).toFixed(4)}) rotate(${(gone * 7).toFixed(2)}deg)`; });
            },
        });
    }

    if (!parts.length) return;

    // The height a phone screen has with its address bar showing. innerHeight changes as that bar slides away mid-scroll.
    const ruler = make('div', 'ruler', document.body);
    let position = scrollY, speed = 0, last = 0, queued = false, stale = true, tall = 1;
    const STIFFNESS = 12;
    const frame = now => {
        const seconds = last ? Math.min(.05, (now - last) / 1000) : 1 / 60, target = scrollY;
        last = now;
        if (stale) {
            stale = false;
            tall = ruler.offsetHeight || innerHeight;
            parts.forEach(part => part.measure(tall, target));
        }
        // A spring that never overshoots, solved exactly so 60 Hz and 120 Hz screens move alike.
        if (Math.abs(target - position) > tall * 3) { position = target; speed = 0; }
        const behind = position - target, pull = (speed + STIFFNESS * behind) * seconds, fade = Math.exp(-STIFFNESS * seconds);
        position = target + (behind + pull) * fade;
        speed = (speed - STIFFNESS * pull) * fade;
        const settled = Math.abs(target - position) < .2 && Math.abs(speed) < 8;
        if (settled) { position = target; speed = 0; last = 0; }
        parts.forEach(part => part.draw(position, target));
        queued = !settled;
        if (queued) requestAnimationFrame(frame);
    };
    const wake = () => { if (!queued) { queued = true; requestAnimationFrame(frame); } };
    const remeasure = () => { stale = true; wake(); };
    addEventListener('scroll', wake, { passive: true });
    addEventListener('resize', remeasure);
    document.fonts?.ready.then(remeasure);
    if ('ResizeObserver' in window) new ResizeObserver(remeasure).observe(document.body);
    wake();
})();
