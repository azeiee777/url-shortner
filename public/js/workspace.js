/* Signed-in workspace and admin area. */
(() => {
    /* Sidebar on small screens */
    const sidebar = document.querySelector('[data-sidebar]'), opener = document.querySelector('[data-sidebar-open]');
    const body = document.querySelector('.app-body');
    if (sidebar && opener && body) {
        const small = window.matchMedia('(max-width: 960px)');
        const setOpen = open => {
            const visible = open && small.matches;
            sidebar.classList.toggle('open', visible);
            opener.setAttribute('aria-expanded', String(visible));
            body.inert = visible;
            if (visible) sidebar.querySelector('a').focus(); else if (open === false && small.matches) opener.focus();
        };
        opener.addEventListener('click', () => setOpen(true));
        document.querySelectorAll('[data-sidebar-close]').forEach(button => button.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && sidebar.classList.contains('open')) setOpen(false); });
        small.addEventListener('change', () => { sidebar.classList.remove('open'); body.inert = false; opener.setAttribute('aria-expanded', 'false'); });
    }

    /* Jump to any page, action or search */
    const jump = document.getElementById('jump');
    if (jump?.showModal) {
        const input = jump.querySelector('input'), list = jump.querySelector('ul');
        const pages = [...JSON.parse(jump.dataset.actions).map(([label, url]) => ({ label, url, kind: 'Action' })),
            ...[...document.querySelectorAll('.sidebar nav a')].map(link => ({ label: link.querySelector('span').textContent, url: link.href, kind: 'Page' }))];
        const searches = JSON.parse(jump.dataset.searches);
        let at = 0, items = [];
        const mark = () => [...list.children].forEach((row, index) => {
            row.setAttribute('aria-selected', String(index === at));
            if (index === at) { input.setAttribute('aria-activedescendant', row.id); row.scrollIntoView({ block: 'nearest' }); }
        });
        const draw = () => {
            const text = input.value.trim(), words = text.toLowerCase().split(/\s+/).filter(Boolean);
            // Names that start with what was typed come first, then words that do, then anything containing it.
            const rank = page => { const label = page.label.toLowerCase(), start = words[0] || ''; return label.startsWith(start) ? 0 : label.includes(' ' + start) ? 1 : 2; };
            items = pages.filter(page => words.every(word => page.label.toLowerCase().includes(word))).sort((a, b) => words.length ? rank(a) - rank(b) : 0);
            if (text) items.push(...searches.map(([label, url]) => ({ label: `${label} “${text}”`, url: url + encodeURIComponent(text), kind: 'Search' })));
            at = 0;
            list.replaceChildren(...items.map((item, index) => {
                const row = document.createElement('li'), link = document.createElement('a');
                row.id = 'jump-' + index; row.setAttribute('role', 'option');
                link.href = item.url; link.tabIndex = -1; link.append(Object.assign(document.createElement('span'), { textContent: item.label }), Object.assign(document.createElement('small'), { textContent: item.kind }));
                link.addEventListener('click', () => jump.close());
                row.append(link); row.addEventListener('pointermove', () => { if (at !== index) { at = index; mark(); } });
                return row;
            }));
            mark();
        };
        const show = () => { if (document.querySelector('dialog[open]')) return; input.value = ''; draw(); jump.showModal(); input.focus(); };
        document.querySelectorAll('[data-jump]').forEach(button => button.addEventListener('click', show));
        document.addEventListener('keydown', event => { if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); jump.open ? jump.close() : show(); } });
        input.addEventListener('input', draw);
        input.addEventListener('keydown', event => {
            const step = { ArrowDown: 1, ArrowUp: -1 }[event.key];
            if (step && items.length) { event.preventDefault(); at = (at + step + items.length) % items.length; mark(); }
            if (event.key === 'Enter') { event.preventDefault(); list.children[at]?.querySelector('a').click(); }
        });
        jump.addEventListener('click', event => { if (event.target === jump) jump.close(); });
        if (/Mac|iPhone|iPad/.test(navigator.platform)) document.querySelectorAll('.jump-open kbd').forEach(key => { key.textContent = '⌘ K'; });
    }
    // "New link" opens the form ready to type, from any page.
    const openComposer = () => { if (location.hash === '#quick-url') document.getElementById('quick-url')?.focus(); };
    addEventListener('hashchange', openComposer); openComposer();

    /* Date presets apply at once; custom dates wait for Apply. */
    document.querySelectorAll('.dashboard-date-filter').forEach(form => {
        const period = form.querySelector('[name=period]'), start = form.querySelector('[name=start_date]'), end = form.querySelector('[name=end_date]');
        const sync = () => { start.required = end.required = period.value === 'custom'; end.min = start.value; };
        [start, end].forEach(input => input.addEventListener('change', () => { period.value = 'custom'; sync(); }));
        period.addEventListener('change', () => {
            if (period.value !== 'custom') {
                const option = period.selectedOptions[0];
                start.value = option.dataset.start || ''; end.value = start.value ? option.dataset.end : '';
            }
            sync();
            if (period.value !== 'custom') form.requestSubmit();
        });
        sync();
    });
    document.querySelectorAll('[data-autosubmit]').forEach(select => select.addEventListener('change', () => select.form.requestSubmit()));

    /* Bulk create: count lines, and export the results table. */
    document.querySelectorAll('[data-lines]').forEach(area => {
        const output = document.getElementById(area.dataset.lines);
        const count = () => { output.textContent = area.value.split(/\r?\n/).filter(line => line.trim()).length + ' of 100'; };
        area.addEventListener('input', count); count();
    });
    document.querySelectorAll('[data-export]').forEach(button => button.addEventListener('click', () => {
        // Spreadsheets run cells that look like formulas, so those are stored as text.
        const cell = text => '"' + (/^[=+\-@\t\r]/.test(text) ? "'" + text : text).replace(/"/g, '""') + '"';
        const rows = [...document.getElementById(button.dataset.export).rows].map(row => [...row.cells].map(item => cell(item.textContent.trim())).join(','));
        const address = URL.createObjectURL(new Blob(['\uFEFF' + rows.join('\r\n')], { type: 'text/csv;charset=utf-8' }));
        Object.assign(document.createElement('a'), { href: address, download: 'tinyurls-links.csv' }).click();
        setTimeout(() => URL.revokeObjectURL(address), 1000);
    }));

    /* Saved QR codes */
    if (typeof qrcode !== 'undefined') {
        document.querySelectorAll('[data-qr]').forEach(element => {
            try {
                const code = qrcode(0, 'M'); code.addData(unescape(encodeURIComponent(element.dataset.qr))); code.make();
                element.innerHTML = code.createSvgTag({ cellSize: 4, margin: 8, scalable: true });
                element.querySelector('svg').setAttribute('aria-hidden', 'true');
            } catch (_) { element.textContent = 'Address too long to draw'; }
        });
    }

    /* First-run guide: points at the real controls. */
    const guide = document.getElementById('workspace-guide'), launch = document.getElementById('workspace-guide-launch');
    if (guide?.showModal && launch) {
        const steps = JSON.parse(guide.dataset.steps).filter(step => document.querySelector(step.target));
        const spot = guide.querySelector('.guide-spot'), card = guide.querySelector('.guide-pop');
        const next = guide.querySelector('[data-guide-next]'), back = guide.querySelector('[data-guide-back]');
        let index = 0;
        const place = () => {
            const box = document.querySelector(steps[index].target).getBoundingClientRect();
            const width = document.documentElement.clientWidth, height = window.innerHeight;
            Object.assign(spot.style, { left: box.left - 6 + 'px', top: box.top - 6 + 'px', width: box.width + 12 + 'px', height: box.height + 12 + 'px' });
            const below = height - box.bottom > card.offsetHeight + 28;
            card.style.left = Math.max(12, Math.min(width - card.offsetWidth - 12, box.left)) + 'px';
            card.style.top = Math.max(12, Math.min(height - card.offsetHeight - 12, below ? box.bottom + 18 : box.top - card.offsetHeight - 18)) + 'px';
        };
        const show = () => {
            const step = steps[index];
            guide.querySelector('[data-guide-title]').textContent = step.title;
            guide.querySelector('[data-guide-copy]').textContent = step.copy;
            guide.querySelector('[data-guide-count]').textContent = `${index + 1} of ${steps.length}`;
            back.hidden = index === 0; next.textContent = index === steps.length - 1 ? 'Finish' : 'Next';
            document.querySelector(step.target).scrollIntoView({ block: 'center', behavior: 'instant' });
            place();
        };
        const finish = async () => {
            try {
                const response = await fetch(guide.dataset.complete, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } });
                if (!response.ok) throw new Error();
                guide.close();
            } catch (_) { guide.querySelector('[data-guide-error]').hidden = false; }
        };
        const open = () => { index = 0; guide.showModal(); show(); };
        next.addEventListener('click', () => { if (index === steps.length - 1) finish(); else { index++; show(); } });
        back.addEventListener('click', () => { index--; show(); });
        guide.querySelector('[data-guide-skip]').addEventListener('click', finish);
        launch.addEventListener('click', open);
        window.addEventListener('resize', () => { if (guide.open) place(); });
        if (guide.dataset.auto === 'true' && steps.length) open();
    }
})();
