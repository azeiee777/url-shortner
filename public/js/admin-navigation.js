(() => {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('mobileMenuBtn');
    const backdrop = document.getElementById('adminNavBackdrop');
    const main = document.querySelector('.admin-main');
    const mobile = window.matchMedia('(max-width: 768px)');
    if (!sidebar || !toggle || !backdrop || !main) return;

    function setOpen(open, restoreFocus = true) {
        const expanded = open && mobile.matches;
        sidebar.classList.toggle('open', expanded);
        backdrop.classList.toggle('open', expanded);
        document.body.classList.toggle('admin-nav-open', expanded);
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.setAttribute('aria-label', expanded ? 'Close admin navigation' : 'Open admin navigation');
        main.inert = expanded;
        if (expanded) sidebar.querySelector('a').focus();
        else if (restoreFocus && mobile.matches) toggle.focus();
    }

    toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('open')));
    backdrop.addEventListener('click', () => setOpen(false));
    document.getElementById('adminNavClose')?.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', event => {
        if (!sidebar.classList.contains('open')) return;
        if (event.key === 'Escape') { event.preventDefault(); setOpen(false); }
        if (event.key === 'Tab') {
            const links = [...sidebar.querySelectorAll('a[href], button:not([disabled])')];
            const first = links[0];
            const last = links[links.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
    mobile.addEventListener('change', () => setOpen(false, false));
})();
