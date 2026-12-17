/* UTM builder: runs in the browser and keeps existing parameters and fragments intact. */
(() => {
    const form = document.querySelector('[data-utm]');
    if (!form) return;
    const output = document.querySelector('[data-utm-output]'), copy = document.querySelector('[data-utm-copy]'), hint = document.querySelector('[data-utm-hint]'), visit = document.querySelector('[data-utm-visit]');
    const fields = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    function build() {
        let address;
        try { address = new URL(form.elements.url.value.trim()); if (!/^https?:$/.test(address.protocol)) throw new Error(); }
        catch (_) { output.textContent = 'Your tagged link appears here.'; copy.disabled = visit.hidden = true; hint.textContent = 'Start with the full page address, including https://'; return; }
        fields.forEach(name => {
            const text = form.elements[name].value.trim().replace(/\s+/g, '-');
            if (text) address.searchParams.set(name, form.elements.lower.checked ? text.toLowerCase() : text); else address.searchParams.delete(name);
        });
        output.textContent = address.href; copy.dataset.copy = visit.href = address.href; visit.hidden = false;
        const missing = ['utm_source', 'utm_medium', 'utm_campaign'].filter(name => !form.elements[name].value.trim());
        copy.disabled = missing.length === 3;
        hint.textContent = missing.length ? 'Analytics tools expect source, medium and campaign together.' : 'Ready to copy. Shorten it before sharing so people see a clean link.';
    }
    form.addEventListener('input', build);
    form.addEventListener('submit', event => event.preventDefault());
    document.querySelectorAll('[data-utm-preset]').forEach(button => button.addEventListener('click', () => {
        [form.elements.utm_source.value, form.elements.utm_medium.value] = button.dataset.utmPreset.split(',');
        build();
    }));
    build();
})();
