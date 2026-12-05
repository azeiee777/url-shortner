(() => {
    const panel = document.getElementById('session-idle-warning');
    if (!panel) return;
    let expires = Number(panel.dataset.expires);
    let offset = Number(panel.dataset.serverTime) * 1000 - Date.now();
    let pendingActivity = false, inFlight = false, lastSent = Date.now(), expired = false, lastExpiryAttempt = 0;
    const csrf = document.querySelector('meta[name="csrf-token"]');
    const button = panel.querySelector('[data-idle-stay]');
    const error = panel.querySelector('[data-idle-error]');
    const serverNow = () => (Date.now() + offset) / 1000;
    const channel = window.BroadcastChannel && panel.dataset.channel ? new BroadcastChannel('tinyurls-idle-' + panel.dataset.channel) : null;
    function signedOut(broadcast = true) {
        if (expired) return;
        expired = true;
        if (broadcast && channel) channel.postMessage({ expired: true });
        window.location.replace(panel.dataset.login);
    }
    function update(data, broadcast = true) {
        if (!Number.isFinite(data.server_time) || !Number.isFinite(data.expires_at)) return;
        offset = data.server_time * 1000 - Date.now();
        expires = data.expires_at;
        error.hidden = true;
        if (broadcast && channel) channel.postMessage({ server_time: data.server_time, expires_at: expires });
    }
    async function request(kind) {
        if (inFlight || expired) return;
        inFlight = true; button.disabled = true;
        try {
            const response = await fetch(panel.dataset[kind], {
                method: kind === 'status' ? 'GET' : 'POST', credentials: 'same-origin', cache: 'no-store',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf ? csrf.content : '' }
            });
            if (response.status === 401 || response.status === 419) { signedOut(); return; }
            if (!response.ok && response.status !== 409) throw new Error('Session check failed');
            update(await response.json());
            if (kind === 'activity') { lastSent = Date.now(); pendingActivity = false; }
        } catch (_) { error.hidden = false; panel.hidden = false; }
        finally { inFlight = false; button.disabled = false; }
    }
    function activity(event) {
        if (!event.isTrusted || expired) return;
        pendingActivity = true;
        // Touch only after real interaction; unattended tabs cannot renew.
        if (Date.now() - lastSent >= 60000 || expires - serverNow() <= 120) request('activity');
    }
    ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach(type => window.addEventListener(type, activity, { passive: true, capture: true }));
    button.addEventListener('click', () => request('activity'));
    if (channel) channel.onmessage = event => {
        if (event.data.expired) signedOut(false); else update(event.data, false);
    };
    document.addEventListener('visibilitychange', () => { if (!document.hidden) request('status'); });
    window.addEventListener('pageshow', event => { if (event.persisted) request('status'); });
    function tick() {
        if (expired) return;
        const remaining = Math.ceil(expires - serverNow());
        if (remaining <= 0) {
            if (Date.now() - lastExpiryAttempt >= 10000) { lastExpiryAttempt = Date.now(); request('expire'); }
            return;
        }
        if (pendingActivity && Date.now() - lastSent >= 60000) request('activity');
        panel.hidden = remaining > 120 && error.hidden;
        panel.querySelector('[data-idle-countdown]').textContent = `${Math.floor(remaining / 60)}:${String(remaining % 60).padStart(2, '0')}`;
    }
    setInterval(tick, 1000); tick();
})();
