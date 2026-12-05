/* Shared compact actions and progressive enhancement for bounded report tables. */
(() => {
    function init() {
        document.querySelectorAll('.admin-content .btn-admin, .admin-content .admin-icon-action, .admin-content .aa-button, .admin-search button, .tools-table button, .tools-button-secondary').forEach(control => {
            if (control.closest('[role="dialog"], .modal, #deleteLinkModal') || control.hasAttribute('data-close-delete')) return;
            const icon = control.querySelector('i');
            if (!icon) return;
            const label = control.textContent.trim().replace(/\s+/g, ' ') || control.title;
            if (!label) return;
            control.title = label;
            if (!control.hasAttribute('aria-label')) control.setAttribute('aria-label', label);
            icon.setAttribute('aria-hidden', 'true');
            control.replaceChildren(icon);
            if (!control.classList.contains('admin-icon-action')) control.classList.add('tiny-icon-control');
        });
        document.querySelectorAll('table[data-table-pager]').forEach(table => {
            if (table.dataset.pagerReady) return;
            table.dataset.pagerReady = 'true';
            const rows = [...table.querySelectorAll('tbody > tr')].filter(row => !row.querySelector('td[colspan]'));
            if (!rows.length) return;
            const search = table.closest('.analytics-country-explorer')?.querySelector('input[type="search"]');
            const size = 10;
            let page = 1;
            const nav = document.createElement('nav');
            nav.className = 'tiny-pager';
            nav.setAttribute('aria-label', 'Table pagination');
            const status = document.createElement('p');
            status.className = 'tiny-pager__summary';
            status.setAttribute('role', 'status');
            const controls = document.createElement('div');
            controls.className = 'tiny-pager__pages';
            const prev = document.createElement('button'), next = document.createElement('button');
            for (const [button, label, glyph] of [[prev, 'Previous page', '‹'], [next, 'Next page', '›']]) {
                button.type = 'button'; button.className = 'tiny-pager__edge';
                button.title = label; button.setAttribute('aria-label', label); button.textContent = glyph;
            }
            const current = document.createElement('span');
            current.className = 'tiny-pager__number tiny-pager__current';
            controls.append(prev, current, next); nav.append(status, controls);
            table.parentElement.insertAdjacentElement('afterend', nav);
            function render() {
                const term = search?.value.trim().toLocaleLowerCase() || '';
                const matches = rows.filter(row => !term || (row.dataset.country || row.textContent.toLocaleLowerCase()).includes(term));
                const pages = Math.max(1, Math.ceil(matches.length / size));
                page = Math.min(page, pages);
                rows.forEach(row => { row.hidden = true; });
                matches.slice((page - 1) * size, page * size).forEach(row => { row.hidden = false; });
                status.textContent = matches.length ? `Showing ${(page - 1) * size + 1}–${Math.min(page * size, matches.length)} of ${matches.length}` : 'No matching rows';
                current.textContent = `${page} / ${pages}`;
                prev.disabled = page === 1; next.disabled = page === pages;
            }
            prev.addEventListener('click', () => { page--; render(); });
            next.addEventListener('click', () => { page++; render(); });
            search?.addEventListener('input', () => { page = 1; render(); });
            render();
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
