/* Behaviour shared by every page. Everything here enhances HTML that already works without it. */
(() => {
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Site menu */
    const menu = document.getElementById('site-menu');
    if (menu) {
        const toggles = $$('[data-menu-toggle]');
        const setMenu = open => {
            menu.hidden = !open;
            toggles.forEach(toggle => toggle.setAttribute('aria-expanded', String(open)));
        };
        toggles.forEach(toggle => toggle.addEventListener('click', event => { event.stopPropagation(); setMenu(menu.hidden); }));
        document.addEventListener('click', event => { if (!menu.hidden && !menu.contains(event.target)) setMenu(false); });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !menu.hidden) { setMenu(false); toggles.find(toggle => toggle.offsetParent)?.focus(); }
        });
    }

    /* Copy buttons */
    document.addEventListener('click', async event => {
        const button = event.target.closest('[data-copy]');
        if (!button) return;
        const original = button.dataset.label ?? (button.dataset.label = button.getAttribute('aria-label') || button.textContent.trim());
        const say = text => {
            if (button.classList.contains('icon-btn')) { button.setAttribute('aria-label', text); button.title = text; }
            else { const label = button.querySelector('[data-copy-label]') || button; label.textContent = text; }
        };
        try { await navigator.clipboard.writeText(button.dataset.copy); button.classList.add('done'); say('Copied'); }
        catch (_) { say('Press and hold to copy'); }
        setTimeout(() => { button.classList.remove('done'); say(original); }, 1800);
    });

    /* Show or hide a password */
    $$('[data-reveal]').forEach(button => button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.reveal);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        button.classList.toggle('done', show);
    }));

    /* Password strength: length matters most, variety helps. */
    $$('[data-strength]').forEach(meter => {
        const input = document.getElementById(meter.dataset.strength), bar = meter.querySelector('i');
        const label = document.getElementById(meter.dataset.strength + '-strength');
        input?.addEventListener('input', () => {
            const value = input.value;
            const variety = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/].filter(test => test.test(value)).length;
            const score = value.length < 8 ? Math.min(1, value.length) : Math.min(4, 1 + (value.length >= 10) + (value.length >= 14) + (variety >= 3));
            bar.style.width = score * 25 + '%';
            bar.style.background = ['', 'var(--coral)', 'var(--marigold)', 'var(--mint)', 'var(--mint)'][score];
            if (label) label.textContent = value ? ['', 'Too easy to guess', 'Okay', 'Good', 'Strong'][score] : '';
        });
    });

    /* Ask before anything destructive. Forms without JavaScript still submit normally. */
    const dialog = document.getElementById('confirm-dialog');
    if (dialog?.showModal) {
        let pending = null;
        const confirmButton = dialog.querySelector('[data-confirm-button]'), confirmLink = dialog.querySelector('[data-confirm-link]');
        const ask = (source, href) => {
            dialog.querySelector('#confirm-title').textContent = source.dataset.confirmTitle || 'Are you sure?';
            dialog.querySelector('[data-confirm-text]').textContent = source.dataset.confirm;
            const action = href ? confirmLink : confirmButton;
            confirmButton.hidden = Boolean(href); confirmLink.hidden = !href;
            if (href) confirmLink.href = href; else confirmLink.removeAttribute('href');
            action.textContent = source.dataset.confirmLabel || 'Confirm';
            action.classList.toggle('danger', source.dataset.confirmTone !== 'plain');
        };
        const reasonField = dialog.querySelector('[data-confirm-reason]'), reason = dialog.querySelector('#confirm-reason');
        document.addEventListener('submit', event => {
            const form = event.target;
            if (!form.dataset.confirm || form.dataset.confirmed) return;
            event.preventDefault();
            pending = { form, submitter: event.submitter };
            ask(form);
            const needsReason = form.hasAttribute('data-confirm-reason');
            reasonField.hidden = !needsReason; reason.required = needsReason; reason.value = '';
            dialog.returnValue = '';
            dialog.showModal();
        });
        // Risky links: the dialog holds a real link, because phones block windows opened by a script.
        ['click', 'auxclick'].forEach(type => document.addEventListener(type, event => {
            const link = event.target.closest('a[data-confirm]');
            if (!link || event.button === 2) return;
            event.preventDefault();
            pending = null; reasonField.hidden = true; reason.required = false;
            ask(link, link.href);
            dialog.returnValue = '';
            dialog.showModal();
        }));
        confirmLink.addEventListener('click', () => setTimeout(() => dialog.close()));
        dialog.addEventListener('close', () => {
            const current = pending; pending = null;
            if (!current || dialog.returnValue !== 'confirm') return;
            if (current.form.hasAttribute('data-confirm-reason')) {
                let input = current.form.querySelector('input[name=reason]');
                if (!input) { input = document.createElement('input'); input.type = 'hidden'; input.name = 'reason'; current.form.append(input); }
                input.value = reason.value.trim();
            }
            current.form.dataset.confirmed = '1';
            current.form.requestSubmit(current.submitter || undefined);
        });
    }

    /* One click, one request */
    document.addEventListener('submit', event => {
        if (event.defaultPrevented || event.target.method !== 'post') return;
        const button = event.submitter;
        if (button?.dataset.busy) { const label = button.querySelector('span') || button; label.textContent = button.dataset.busy; }
        setTimeout(() => { if (button) button.disabled = true; });
    });
    window.addEventListener('pageshow', event => { if (event.persisted) $$('button[type=submit]:disabled').forEach(button => { button.disabled = false; }); });

    /* QR and share dialogs for link cards */
    const qrDialog = document.getElementById('qr-dialog'), shareDialog = document.getElementById('share-dialog');
    if (qrDialog?.showModal && shareDialog) {
        let code = null, address = '';
        const bare = text => text.replace(/^https?:\/\//, '');
        const save = (blob, extension) => {
            const href = URL.createObjectURL(blob);
            Object.assign(document.createElement('a'), { href, download: 'qr-' + address.split('/').pop() + '.' + extension }).click();
            setTimeout(() => URL.revokeObjectURL(href), 2000);
        };
        document.addEventListener('click', event => {
            const qr = event.target.closest('[data-link-qr]'), share = event.target.closest('[data-link-share]');
            if (qr && typeof qrcode !== 'undefined') {
                address = qr.dataset.linkQr;
                code = qrcode(0, 'M'); code.addData(address); code.make();
                qrDialog.querySelector('[data-qr-stage]').innerHTML = code.createSvgTag({ cellSize: 8, margin: 24, scalable: true });
                qrDialog.querySelector('[data-qr-text]').textContent = bare(address);
                const design = qrDialog.querySelector('[data-qr-design]');
                design.href = design.href.split('?')[0] + '?link=' + encodeURIComponent(address.split('/').pop());
                qrDialog.showModal();
            }
            if (share) {
                address = share.dataset.linkShare;
                shareDialog.querySelectorAll('[data-share-target]').forEach(link => { link.href = link.dataset.shareTarget + encodeURIComponent(address); });
                shareDialog.querySelector('[data-share-text]').value = address;
                shareDialog.querySelector('[data-copy]').dataset.copy = address;
                shareDialog.querySelector('[data-share-native]').hidden = !navigator.share;
                shareDialog.showModal();
            }
        });
        shareDialog.querySelector('[data-share-native]').addEventListener('click', () => navigator.share({ url: address }).catch(() => {}));
        qrDialog.querySelectorAll('[data-qr-save]').forEach(button => button.addEventListener('click', () => {
            if (button.dataset.qrSave === 'svg') { save(new Blob([qrDialog.querySelector('[data-qr-stage]').innerHTML], { type: 'image/svg+xml' }), 'svg'); return; }
            const count = code.getModuleCount(), cell = Math.floor(1024 / (count + 8)), canvas = document.createElement('canvas');
            canvas.width = canvas.height = (count + 8) * cell;
            const context = canvas.getContext('2d');
            context.fillStyle = '#fff'; context.fillRect(0, 0, canvas.width, canvas.height); context.fillStyle = '#101014';
            for (let row = 0; row < count; row++) for (let column = 0; column < count; column++) if (code.isDark(row, column)) context.fillRect((column + 4) * cell, (row + 4) * cell, cell, cell);
            canvas.toBlob(blob => save(blob, 'png'), 'image/png');
        }));
        [qrDialog, shareDialog].forEach(item => item.addEventListener('click', event => { if (event.target === item) item.close(); }));
    }

    /* The crew watches the pointer, and looks down at the form while someone types. */
    const crew = $$('[data-buddy]');
    if (crew.length && !calm) {
        let queued = false;
        const look = (x, y) => {
            if (queued) return; queued = true;
            requestAnimationFrame(() => {
                queued = false;
                // Measure everyone first, then move the eyes, so the browser works out the layout only once.
                crew.map(buddy => [buddy, buddy.getBoundingClientRect()]).forEach(([buddy, box]) => {
                    if (!box.width || box.bottom < -50 || box.top > innerHeight + 50) return;
                    const dx = x - (box.left + box.width / 2), dy = y - (box.top + box.height / 2), distance = Math.hypot(dx, dy) || 1;
                    const reach = Math.min(5.5, distance / 40);
                    buddy.gaze = [dx / distance * reach, dy / distance * reach]; // Also read by journey.js.
                    buddy.querySelector('.pupils').style.transform = `translate(${buddy.gaze[0]}px, ${buddy.gaze[1]}px)`;
                });
            });
        };
        // One short blink at a time, and only where someone can see it. An endless CSS animation would keep the browser
        // working on every frame, which makes scrolling stutter.
        const blink = buddy => setTimeout(() => {
            const box = document.hidden || buddy.closest('.away') ? null : buddy.getBoundingClientRect();
            if (box?.width && box.bottom > 0 && box.top < innerHeight) {
                buddy.querySelector('.lids').animate?.([{ transform: 'scaleY(0)' }, { transform: 'scaleY(1)', offset: .38 }, { transform: 'scaleY(1)', offset: .6 }, { transform: 'scaleY(0)' }], 250);
            }
            blink(buddy);
        }, 2600 + Math.random() * 4800);
        crew.forEach(blink);
        window.addEventListener('pointermove', event => look(event.clientX, event.clientY), { passive: true });
        document.getElementById('guest-url')?.addEventListener('input', event => {
            const box = event.target.getBoundingClientRect();
            look(box.left + Math.min(box.width, 50 + event.target.value.length * 8), box.top + box.height / 2);
        });
    }

    /* Launch offer: shown once someone has had a look around, never over a task in progress. */
    const offer = document.querySelector('[data-offer]');
    if (offer?.showModal) {
        const KEY = 'tinyurls-offer-seen', DAYS = 3;
        let seen = 0;
        try { seen = Number(localStorage.getItem(KEY)); } catch (_) { /* Storage may be blocked. */ }
        const open = () => {
            offer.showModal();
            try { localStorage.setItem(KEY, Date.now()); } catch (_) { /* Shown again next visit. */ }
        };
        const busy = () => document.querySelector('dialog[open]') || ['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName) || document.hidden;
        const started = Date.now();
        const check = () => {
            const depth = scrollY / Math.max(1, document.body.scrollHeight - innerHeight);
            // Phones wait for real interest; search engines penalise pop-ups that greet mobile visitors.
            const journey = document.querySelector('[data-journey]')?.parentElement.querySelector('.arrival');
            if (journey && scrollY > 40 && journey.getBoundingClientRect().bottom > 0) return; // Not in the middle of the scroll animation.
            const ready = innerWidth < 700 ? depth > .45 : Date.now() - started > 9000 || depth > .3;
            if (!ready || busy()) return;
            removeEventListener('scroll', check); clearInterval(timer); open();
        };
        let timer = 0;
        if (Date.now() - seen > DAYS * 864e5 && !document.querySelector('.link-card.fresh')) {
            addEventListener('scroll', check, { passive: true });
            timer = setInterval(check, 1500);
        }
        $$('[data-offer-open]').forEach(button => button.addEventListener('click', event => { event.preventDefault(); open(); }));
        offer.addEventListener('click', event => { if (event.target === offer) offer.close(); });
    }
    $$('[data-countdown]').forEach(element => {
        const end = Number(element.dataset.countdown);
        const tick = () => {
            const left = end - Math.floor(Date.now() / 1000);
            if (left <= 0) { element.textContent = 'This offer has ended'; return; }
            const days = Math.floor(left / 86400), parts = [Math.floor(left % 86400 / 3600), Math.floor(left % 3600 / 60), left % 60];
            element.textContent = 'Offer ends in ' + (days ? days + 'd ' : '') + `${parts[0]}h ${parts[1]}m ${parts[2]}s`;
            setTimeout(tick, 1000);
        };
        tick();
    });

    /* Sample QR code colours */
    $$('[data-tint]').forEach(button => button.addEventListener('click', () => {
        document.querySelector('[data-tintable]').style.color = button.dataset.tint;
        $$('[data-tint]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    }));

    /* Hero: one long address after another squeezes into a short link. */
    const squeeze = document.querySelector('[data-squeeze]');
    if (squeeze) {
        const pairs = JSON.parse(squeeze.dataset.squeeze);
        const long = squeeze.querySelector('.squeeze-long'), short = squeeze.querySelector('[data-squeeze-short]');
        let index = 0;
        const play = () => {
            [long.textContent, short.textContent] = pairs[index % pairs.length];
            squeeze.classList.remove('playing'); void squeeze.offsetWidth; squeeze.classList.add('playing');
            index++;
        };
        if (!calm) { play(); setInterval(() => { if (!document.hidden) play(); }, 4200); }
    }

    /* Charts: a crosshair that reads out the nearest point, by mouse, touch or keyboard. */
    $$('[data-chart]').forEach(chart => {
        const { labels, values, top, unit } = JSON.parse(chart.dataset.chart);
        const plot = chart.querySelector('.chart-plot');
        if (!values.length) return;
        const make = name => { const element = document.createElement('div'); element.className = name; element.hidden = true; plot.append(element); return element; };
        const cursor = make('chart-cursor'), dot = make('chart-dot'), tip = make('chart-tip');
        let at = values.length - 1;
        const show = index => {
            at = Math.max(0, Math.min(values.length - 1, index));
            const x = values.length === 1 ? 50 : at / (values.length - 1) * 100;
            cursor.style.left = dot.style.left = x + '%';
            dot.style.top = 100 - values[at] / top * 100 + '%';
            tip.style.left = Math.max(12, Math.min(88, x)) + '%';
            tip.replaceChildren(Object.assign(document.createElement('b'), { textContent: values[at].toLocaleString() + ' ' + unit }), labels[at]);
            cursor.hidden = dot.hidden = tip.hidden = false;
        };
        const hide = () => { cursor.hidden = dot.hidden = tip.hidden = true; };
        plot.tabIndex = 0;
        plot.addEventListener('pointermove', event => {
            const box = plot.getBoundingClientRect();
            show(Math.round((event.clientX - box.left) / box.width * (values.length - 1)));
        });
        plot.addEventListener('pointerleave', hide);
        plot.addEventListener('focus', () => show(at));
        plot.addEventListener('blur', hide);
        plot.addEventListener('keydown', event => {
            const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
            if (step) { event.preventDefault(); show(at + step); }
        });
    });

    /* Tabs that switch panels on the same page */
    $$('[role=tablist]').forEach(list => {
        const tabs = $$('[role=tab]', list);
        const select = (tab, focus) => {
            tabs.forEach(item => {
                const active = item === tab;
                item.setAttribute('aria-selected', String(active)); item.tabIndex = active ? 0 : -1;
                document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
            });
            if (focus) tab.focus();
        };
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', event => {
                const next = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1 }[event.key];
                if (next !== undefined) { event.preventDefault(); select(tabs[(next + tabs.length) % tabs.length], true); }
            });
        });
        if (tabs[0]) select(tabs.find(tab => tab.getAttribute('aria-selected') === 'true') || tabs[0]);
    });

    /* Long report tables: search and page in the browser. */
    $$('table[data-table-pager]').forEach(table => {
        const rows = $$('tbody > tr', table).filter(row => !row.querySelector('td[colspan]'));
        const search = table.dataset.search ? document.getElementById(table.dataset.search) : null;
        const size = Number(table.dataset.tablePager) || 10;
        if (rows.length <= size && !search) return;
        let page = 1;
        const nav = document.createElement('nav');
        nav.className = 'tiny-pager'; nav.setAttribute('aria-label', 'Table pages');
        const status = document.createElement('p'); status.setAttribute('role', 'status');
        const controls = document.createElement('div'); controls.className = 'tiny-pager__pages';
        const button = (label, glyph, move) => {
            const element = document.createElement('button');
            element.type = 'button'; element.className = 'tiny-pager__edge'; element.textContent = glyph; element.setAttribute('aria-label', label);
            element.addEventListener('click', () => { page += move; render(); });
            return element;
        };
        const previous = button('Previous rows', '‹', -1), next = button('Next rows', '›', 1);
        controls.append(previous, next); nav.append(status, controls);
        table.parentElement.insertAdjacentElement('afterend', nav);
        function render() {
            const term = search ? search.value.trim().toLocaleLowerCase() : '';
            const matches = rows.filter(row => !term || row.textContent.toLocaleLowerCase().includes(term));
            const pages = Math.max(1, Math.ceil(matches.length / size));
            page = Math.max(1, Math.min(page, pages));
            rows.forEach(row => { row.hidden = true; });
            matches.slice((page - 1) * size, page * size).forEach(row => { row.hidden = false; });
            status.textContent = matches.length ? `${(page - 1) * size + 1}–${Math.min(page * size, matches.length)} of ${matches.length}` : 'No matches';
            previous.disabled = page === 1; next.disabled = page === pages;
        }
        search?.addEventListener('input', () => { page = 1; render(); });
        render();
    });

    /* Celebration confetti, once */
    const canvas = document.querySelector('canvas.confetti');
    if (canvas && !calm) {
        const context = canvas.getContext('2d');
        canvas.width = canvas.offsetWidth; canvas.height = canvas.offsetHeight;
        const colors = ['#5a3ff0', '#ffb31a', '#12a672', '#ff6a4d'];
        const pieces = Array.from({ length: 130 }, (_, index) => ({
            x: Math.random() * canvas.width, y: -Math.random() * canvas.height * .6 - 20, size: 5 + Math.random() * 7,
            fall: 2 + Math.random() * 3, sway: Math.random() * 6, turn: Math.random() * .2 - .1, angle: Math.random() * 6, color: colors[index % 4],
        }));
        const started = performance.now();
        (function frame(now) {
            context.clearRect(0, 0, canvas.width, canvas.height);
            context.globalAlpha = Math.max(0, Math.min(1, (6500 - (now - started)) / 1500));
            pieces.forEach(piece => {
                piece.y += piece.fall; piece.angle += piece.turn; piece.x += Math.sin(piece.y / 40 + piece.sway) * .8;
                context.save(); context.translate(piece.x, piece.y); context.rotate(piece.angle);
                context.fillStyle = piece.color; context.fillRect(-piece.size / 2, -piece.size / 4, piece.size, piece.size / 2); context.restore();
            });
            if (now - started < 6500) requestAnimationFrame(frame);
        })(started);
    }

    /* Photo preview before upload */
    $$('input[type=file][data-preview]').forEach(input => input.addEventListener('change', () => {
        const image = document.getElementById(input.dataset.preview), file = input.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        URL.revokeObjectURL(image.src); image.src = URL.createObjectURL(file); image.hidden = false;
    }));

    /* Share sheet on phones */
    $$('[data-share]').forEach(button => {
        if (!navigator.share) return;
        button.hidden = false;
        button.addEventListener('click', () => navigator.share({ title: document.title, url: button.dataset.share }).catch(() => {}));
    });
})();
