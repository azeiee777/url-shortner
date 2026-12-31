/* QR designer. Drawing happens here; the server is asked once, when the code is created. */
(() => {
    const root = document.querySelector('[data-designer]');
    if (!root || typeof qrcode === 'undefined') return;
    const form = root.querySelector('form'), stage = root.querySelector('[data-stage]'), status = root.querySelector('[data-status]');
    const downloads = root.querySelectorAll('[data-download]'), result = root.querySelector('[data-result]');
    const canSave = root.dataset.canSave === 'true', open = root.dataset.open === 'true';
    const state = { text: root.dataset.text || '', ready: false, filename: 'qr-code', logo: null, upload: null };
    const value = name => form.elements[name]?.value;
    const icons = JSON.parse(root.dataset.icons);

    const matrix = text => {
        // Level H keeps the code readable with a logo covering its centre.
        const code = qrcode(0, 'H');
        code.addData(unescape(encodeURIComponent(text)));
        code.make();
        return code;
    };

    function svg(text) {
        const code = matrix(text), count = code.getModuleCount(), quiet = 4, total = count + quiet * 2;
        const dark = value('dark'), light = value('light'), dots = value('shape') === 'dots';
        const hole = state.logo ? Math.ceil(count * .24) : 0, from = (count - hole) / 2, to = from + hole;
        const finder = (row, column) => (row < 7 && column < 7) || (row < 7 && column >= count - 7) || (row >= count - 7 && column < 7);
        let path = '';
        for (let row = 0; row < count; row++) for (let column = 0; column < count; column++) {
            if (!code.isDark(row, column) || (hole && row >= from && row < to && column >= from && column < to)) continue;
            if (dots && finder(row, column)) continue;
            const x = column + quiet, y = row + quiet;
            path += dots ? `M${x + .5},${y + .06}a.44,.44 0 1,0 .01,0z` : `M${x},${y}h1v1h-1z`;
        }
        const eyes = dots ? [[quiet, quiet], [quiet + count - 7, quiet], [quiet, quiet + count - 7]].map(([x, y]) =>
            `<rect x="${x + .5}" y="${y + .5}" width="6" height="6" rx="1.9" fill="none" stroke="${dark}"/><rect x="${x + 2}" y="${y + 2}" width="3" height="3" rx="1" fill="${dark}"/>`).join('') : '';
        const size = hole * .82, offset = quiet + (count - size) / 2;
        const logo = !state.logo ? '' : state.logo === 'upload' ? `<image href="${state.upload}" x="${offset}" y="${offset}" width="${size}" height="${size}" preserveAspectRatio="xMidYMid meet"/>`
            : `<svg x="${offset}" y="${offset}" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${dark}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${icons[state.logo]}</svg>`;
        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${total} ${total}" shape-rendering="${dots ? 'auto' : 'crispEdges'}"><rect width="${total}" height="${total}" fill="${light}"/><path fill="${dark}" d="${path}"/>${eyes}${logo}</svg>`;
    }

    function contrast() {
        const luminance = hex => {
            const [r, g, b] = [1, 3, 5].map(index => parseInt(hex.slice(index, index + 2), 16) / 255).map(part => part <= .03928 ? part / 12.92 : ((part + .055) / 1.055) ** 2.4);
            return .2126 * r + .7152 * g + .0722 * b;
        };
        const dark = luminance(value('dark')), light = luminance(value('light'));
        return dark >= light ? 0 : (light + .05) / (dark + .05);
    }

    function draw() {
        const text = state.text || 'https://tinyurls.in';
        try { stage.innerHTML = svg(text); }
        catch (_) { say('That address is too long for a QR code. Choose the trackable option to use a short link.', true); return; }
        if (contrast() < 3) say('Phones may not read this. Use a dark code on a light background.', true);
        else if (state.ready) say('Ready. Scan it with your phone before you print it.');
        else say('This is a sample. Enter an address and create your code.');
        downloads.forEach(button => { button.disabled = !state.ready; });
    }

    function say(message, problem = false) {
        status.textContent = message;
        status.className = problem ? 'error' : 'hint';
    }

    const reset = () => { state.ready = false; state.text = ''; result.hidden = true; };

    form.addEventListener('input', event => {
        if (event.target.name === 'url' || event.target.name === 'trackable') reset();
        if (event.target.name === 'theme') {
            const [dark, light] = event.target.value.split(',');
            form.elements.dark.value = dark; form.elements.light.value = light;
        }
        if (event.target.name === 'logo') {
            state.logo = event.target.value === 'none' ? null : event.target.value;
            root.querySelector('[data-upload]').hidden = state.logo !== 'upload';
            if (state.logo === 'upload' && !state.upload) state.logo = null;
        }
        draw();
    });

    root.querySelector('[data-upload] input').addEventListener('change', event => {
        const file = event.target.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = () => { state.upload = reader.result; state.logo = 'upload'; draw(); };
        reader.readAsDataURL(file);
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const button = form.querySelector('[type=submit]'), url = value('url').trim();
        let address;
        try { address = new URL(url); if (!/^https?:$/.test(address.protocol)) throw new Error(); }
        catch (_) { say('Enter a full web address that starts with https://', true); form.elements.url.focus(); return; }
        if (!canSave) {
            if (!open) { window.location.href = root.dataset.signIn; return; }
            Object.assign(state, { text: url, ready: true, filename: 'qr-' + address.hostname.replace(/[^a-z0-9]+/gi, '-') });
            draw();
            return;
        }
        button.disabled = true; say('Checking the address…');
        try {
            const response = await fetch(root.dataset.action, {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ url, trackable: form.elements.trackable.checked, preset: value('preset') }),
            });
            const data = await response.json().catch(() => ({}));
            if (response.status === 401 || response.status === 419) { window.location.href = root.dataset.signIn; return; }
            if (!response.ok) throw new Error(response.status === 429 ? 'Too many codes in a minute. Wait a moment and try again.' : data.errors?.url?.[0] || data.errors?.alias?.[0] || data.message || 'We could not create this code. Try again.');
            Object.assign(state, { text: data.text, ready: true, filename: data.filename.replace(/\.png$/, '') });
            result.hidden = !data.trackable;
            const link = result.querySelector('a'); link.href = data.text; link.textContent = data.text.replace(/^https?:\/\//, '');
            result.querySelector('[data-copy]').dataset.copy = data.text;
            draw();
        } catch (error) { state.ready = false; say(error.message, true); }
        finally { button.disabled = false; }
    });

    const save = (href, name) => { const link = document.createElement('a'); link.href = href; link.download = name; document.body.append(link); link.click(); link.remove(); };
    downloads.forEach(button => button.addEventListener('click', () => {
        const markup = svg(state.text), source = URL.createObjectURL(new Blob([markup], { type: 'image/svg+xml' }));
        if (button.dataset.download === 'svg') { save(source, state.filename + '.svg'); setTimeout(() => URL.revokeObjectURL(source), 2000); return; }
        const image = new Image(), pixels = { sm: 512, md: 1024, lg: 2048 }[value('preset')] || 1024;
        image.onload = () => {
            const canvas = document.createElement('canvas'); canvas.width = canvas.height = pixels;
            const context = canvas.getContext('2d'); context.imageSmoothingEnabled = value('shape') === 'dots' || Boolean(state.logo);
            context.drawImage(image, 0, 0, pixels, pixels);
            canvas.toBlob(blob => { const href = URL.createObjectURL(blob); save(href, state.filename + '.png'); setTimeout(() => URL.revokeObjectURL(href), 2000); }, 'image/png');
            URL.revokeObjectURL(source);
        };
        image.onerror = () => say('The image could not be saved. Try the SVG download.', true);
        image.src = source;
    }));

    if (state.text) state.ready = true;
    draw();
})();
