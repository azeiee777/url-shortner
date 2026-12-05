(() => {
    const dialog = document.getElementById('workspace-guide');
    const launch = document.getElementById('workspace-guide-launch');
    if (!dialog || !launch || !dialog.showModal) return;
    const card = dialog.querySelector('.workspace-guide-card');
    const highlight = dialog.querySelector('.workspace-guide-highlight');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const steps = [
        { target: '#quick-url', container: '.workspace-composer-field', title: 'Start with a destination', copy: 'Paste the full URL here. TinyUrls checks destinations for safety before creating your short link.' },
        { target: '#quick-alias', container: '.workspace-composer-field', title: 'Make the link yours', copy: 'Choose an optional custom key, such as your campaign name. Leave it empty for an automatic key, then select Shorten link.' },
        { target: '.dash-tabs', title: 'Your links, neatly organized', copy: 'Switch between Links and QR Codes here. In your list, use the icons to copy, preview, manage or view analytics.' },
        { target: '.workspace-filters > summary', title: 'Explore a date range', copy: 'Open Date filters to select a preset instantly, or choose From and To dates and apply your custom range.' },
        { target: '.dashboard-tools a[href$="/analytics"]', title: 'Understand your clicks', copy: 'Open Analytics for recorded clicks, countries and traffic sources. Your plan determines the available history.' },
        { target: '.dashboard-tools a[href$="/billing/manage"]', title: 'Your plan, in one place', copy: 'See your current access and manage billing here. You can replay this guide any time from Workspace guide.' }
    ].filter(step => document.querySelector(step.target));
    if (!steps.length) return;
    let index = 0, saving = false, frame = 0, target = null;
    const next = dialog.querySelector('[data-guide-next]');
    const back = dialog.querySelector('[data-guide-back]');
    const clamp = (value, min, max) => Math.max(min, Math.min(value, Math.max(min, max)));
    function position() {
        frame = 0;
        if (!dialog.open || !target) return;
        const rect = target.getBoundingClientRect();
        const vw = document.documentElement.clientWidth, vh = window.innerHeight;
        card.style.maxHeight = `${vh - 24}px`;
        card.dataset.constrained = 'false';
        const gap = 16, edge = 12, width = card.offsetWidth;
        let height = card.offsetHeight;
        Object.assign(highlight.style, { left: `${rect.left - 6}px`, top: `${rect.top - 6}px`, width: `${rect.width + 12}px`, height: `${rect.height + 12}px` });
        let left, top, side;
        if (vw >= 700 && vw - rect.right >= width + gap + edge) {
            side = 'right'; left = rect.right + gap; top = rect.top;
        } else if (vw >= 700 && rect.left >= width + gap + edge) {
            side = 'left'; left = rect.left - width - gap; top = rect.top;
        } else if (vh - rect.bottom >= height + gap + edge) {
            side = 'bottom'; left = rect.left + rect.width / 2 - width / 2; top = rect.bottom + gap;
        } else if (rect.top >= height + gap + edge) {
            side = 'top'; left = rect.left + rect.width / 2 - width / 2; top = rect.top - height - gap;
        } else {
            side = rect.top > vh - rect.bottom ? 'top' : 'bottom';
            left = rect.left + rect.width / 2 - width / 2;
            const available = side === 'top' ? rect.top - gap - edge : vh - rect.bottom - gap - edge;
            card.style.maxHeight = `${Math.max(70, available)}px`;
            card.dataset.constrained = 'true';
            height = card.offsetHeight;
            top = side === 'top' ? rect.top - height - gap : rect.bottom + gap;
        }
        left = clamp(left, edge, vw - width - edge); top = clamp(top, edge, vh - height - edge);
        Object.assign(card.style, { left: `${left}px`, top: `${top}px` });
        card.dataset.side = side;
        const arrow = side === 'left' || side === 'right'
            ? clamp(rect.top + rect.height / 2 - top, 20, height - 20)
            : clamp(rect.left + rect.width / 2 - left, 20, width - 20);
        card.style.setProperty('--guide-arrow', `${arrow}px`);
    }
    function schedulePosition() { if (!frame) frame = requestAnimationFrame(position); }
    function render() {
        const step = steps[index];
        const element = document.querySelector(step.target);
        target = step.container ? element.closest(step.container) : element;
        document.getElementById('workspace-guide-title').textContent = step.title;
        document.getElementById('workspace-guide-copy').textContent = step.copy;
        document.getElementById('workspace-guide-step').textContent = `Step ${index + 1} of ${steps.length}`;
        dialog.querySelectorAll('.workspace-guide-progress span').forEach((el, i) => { el.hidden = i >= steps.length; el.classList.toggle('active', i <= index); });
        back.hidden = index === 0;
        next.textContent = index === steps.length - 1 ? 'Get started' : 'Next';
        document.getElementById('workspace-guide-title').focus({ preventScroll: true });
        const behavior = reducedMotion.matches ? 'instant' : 'smooth';
        if (window.innerHeight < 500) {
            window.scrollTo({top: window.scrollY + target.getBoundingClientRect().top - 24, behavior});
        } else target.scrollIntoView({ behavior, block: 'center', inline: 'nearest' });
        position();
        if (!reducedMotion.matches && card.animate) card.animate([{opacity: .5, transform: 'translateY(4px)'}, {opacity: 1, transform: 'translateY(0)'}], {duration: 180});
    }
    function open() { index = 0; dialog.showModal(); render(); }
    function close() { dialog.close(); target = null; launch.focus({ preventScroll: true }); }
    async function finish() {
        if (saving) return;
        saving = true; next.disabled = true; back.disabled = true;
        document.getElementById('workspace-guide-error').hidden = true;
        try {
            const response = await fetch(dialog.dataset.saveUrl, { method: 'POST', credentials: 'same-origin', headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'
            }});
            if (!response.ok) throw new Error('Save failed');
            dialog.dataset.auto = 'false'; close();
        } catch (_) { document.getElementById('workspace-guide-error').hidden = false; position(); }
        finally { saving = false; next.disabled = false; back.disabled = false; }
    }
    next.addEventListener('click', () => { if (index < steps.length - 1) { index++; render(); } else finish(); });
    back.addEventListener('click', () => { if (index > 0) { index--; render(); } });
    dialog.querySelector('[data-guide-skip]').addEventListener('click', finish);
    dialog.querySelector('[data-guide-close]').addEventListener('click', close);
    dialog.addEventListener('close', () => { target = null; if (frame) cancelAnimationFrame(frame); frame = 0; });
    window.addEventListener('scroll', schedulePosition, { passive: true, capture: true });
    window.addEventListener('resize', schedulePosition, { passive: true });
    if (window.visualViewport) window.visualViewport.addEventListener('resize', schedulePosition);
    if (window.ResizeObserver) new ResizeObserver(schedulePosition).observe(card);
    launch.addEventListener('click', open);
    if (dialog.dataset.auto === 'true') open();
})();
