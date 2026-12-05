(() => {
    const dialog = document.getElementById('deleteModal');
    if (!dialog) return;
    let trigger;
    let previousOverflow;
    const close = () => {
        dialog.classList.remove('show');
        document.body.style.overflow = previousOverflow || '';
        trigger?.focus();
    };
    document.querySelectorAll('[data-delete-link]').forEach(button => button.addEventListener('click', () => {
        trigger = button;
        document.getElementById('deleteLinkName').textContent = button.dataset.linkName;
        const form = document.getElementById('deleteForm');
        form.reset();
        form.action = button.dataset.action;
        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        dialog.classList.add('show');
        dialog.querySelector('[data-close-delete]').focus();
    }));
    dialog.querySelector('[data-close-delete]').addEventListener('click', close);
    dialog.addEventListener('click', event => { if (event.target === dialog) close(); });
    dialog.addEventListener('keydown', event => {
        if (event.key === 'Escape') { event.preventDefault(); close(); }
        if (event.key === 'Tab') {
            const controls = [...dialog.querySelectorAll('textarea, button, a[href]')];
            const first = controls[0], last = controls[controls.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
})();
