/* Builds a WhatsApp chat link and QR code in the browser. The number is never sent to TinyUrls. */
(() => {
    const root = document.querySelector('[data-whatsapp]');
    if (!root) return;
    const form = root.querySelector('form'), status = root.querySelector('[data-status]'), stage = root.querySelector('[data-stage]');
    const result = root.querySelector('[data-result]'), link = root.querySelector('[data-link]');
    const say = (message, problem = false) => { status.textContent = message; status.className = problem ? 'error' : 'hint'; };
    let code = null;

    const render = text => {
        code = qrcode(0, 'M');
        code.addData(text); code.make();
        stage.innerHTML = code.createSvgTag({ cellSize: 8, margin: 32, scalable: true });
    };

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (root.dataset.open !== 'true') { window.location.href = root.dataset.signIn; return; }
        const raw = form.elements.phone.value.trim(), phone = raw.replace(/[+()\s-]/g, '');
        if (!/^[+()\d\s-]+$/.test(raw) || !/^[1-9]\d{6,14}$/.test(phone)) {
            say('Enter the full number with its country code, for example 91 98765 43210.', true); form.elements.phone.focus(); return;
        }
        const message = form.elements.message.value.trim();
        const address = 'https://wa.me/' + phone + (message ? '?text=' + encodeURIComponent(message) : '');
        try { render(address); }
        catch (_) { say('That message is too long for a QR code. Shorten it and try again.', true); return; }
        link.value = address;
        result.querySelector('[data-copy]').dataset.copy = address;
        result.querySelector('[data-open-chat]').href = address;
        result.hidden = false;
        say('Ready. Open the chat once to check the number before you print it.');
    });

    root.querySelector('[data-download]').addEventListener('click', () => {
        if (!code) return;
        const modules = code.getModuleCount(), cell = Math.floor(1024 / (modules + 8)), size = (modules + 8) * cell;
        const canvas = document.createElement('canvas'); canvas.width = canvas.height = size;
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff'; context.fillRect(0, 0, size, size); context.fillStyle = '#101014';
        for (let row = 0; row < modules; row++) for (let column = 0; column < modules; column++) {
            if (code.isDark(row, column)) context.fillRect((column + 4) * cell, (row + 4) * cell, cell, cell);
        }
        const download = document.createElement('a');
        download.download = 'tinyurls-whatsapp-qr.png'; download.href = canvas.toDataURL('image/png'); download.click();
    });

    // A sample, so the page shows what it makes before anything is typed.
    if (typeof qrcode !== 'undefined') { render('https://wa.me/'); code = null; }
})();
