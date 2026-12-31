/* Sound for greeting cards: music that loops without a seam, small effects, and voice notes. */
window.Cards = window.Cards || {};
(() => {
    const bytes = new Map(), songs = new Map();
    const fetchBytes = url => {
        if (!bytes.has(url)) bytes.set(url, fetch(url).then(response => { if (!response.ok) throw new Error('Sound unavailable'); return response.arrayBuffer(); }).catch(error => { bytes.delete(url); throw error; }));
        return bytes.get(url);
    };
    /* Decoding needs no permission, so a song can be ready before anyone taps. */
    const decode = async url => {
        const Offline = window.OfflineAudioContext || window.webkitOfflineAudioContext;
        const data = (await fetchBytes(url)).slice(0);
        return new Promise((done, failed) => { const work = new Offline(2, 1, 44100).decodeAudioData(data, done, failed); work?.catch?.(failed); });
    };

    class Sound {
        /** tracks: key => { url, drop, loop } */
        constructor(tracks) { this.tracks = tracks; this.muted = false; this.playing = null; this.samples = null; }
        has(name) { return Boolean(this.tracks[name]?.url); }
        prepare(name) {
            if (!this.has(name)) return Promise.resolve(null);
            const { url } = this.tracks[name];
            if (!songs.has(url)) songs.set(url, decode(url).catch(error => { songs.delete(url); throw error; }));
            return songs.get(url);
        }
        /** Must first be called from a tap: phones only allow sound after one. */
        unlock() {
            if (!this.audio) {
                const Audio = window.AudioContext || window.webkitAudioContext;
                if (!Audio) return;
                this.audio = new Audio({ latencyHint: 'playback' });
                this.master = this.audio.createGain(); this.music = this.audio.createGain(); this.effects = this.audio.createGain(); this.speech = this.audio.createGain(); this.meter = this.audio.createAnalyser();
                this.meter.fftSize = 512; this.samples = new Uint8Array(256); this.effects.gain.value = .5; this.speech.gain.value = 1.25;
                this.music.connect(this.meter); [this.music, this.effects, this.speech].forEach(node => node.connect(this.master));
                const guard = this.audio.createDynamicsCompressor(); guard.threshold.value = -8; guard.ratio.value = 6; this.master.connect(guard); guard.connect(this.audio.destination); this.guard = guard;
            }
            // Without this, an iPhone's silent switch would mute the card.
            try { if (navigator.audioSession) navigator.audioSession.type = 'playback'; } catch (_) { /* Older Safari. */ }
            this.audio.resume?.();
            const hush = this.audio.createBufferSource(); hush.buffer = this.audio.createBuffer(1, 1, 22050); hush.connect(this.audio.destination); hush.start();
        }
        async play(name, { from = 0, fade = .05, since } = {}) {
            const turn = this.turn = (this.turn || 0) + 1;
            this.halt(.4);
            if (!this.has(name) || !this.audio) return;
            const song = await this.prepare(name);
            if (turn !== this.turn || !song) return;
            const { drop, loop } = this.tracks[name], source = this.audio.createBufferSource(), gain = this.audio.createGain(), now = this.audio.currentTime;
            source.buffer = song; source.loop = true; source.loopStart = drop + 1; source.loopEnd = drop + 1 + loop; // Files run past the loop, so this join cannot be heard.
            // A slow download joins in where the music should be by now.
            const late = since ? Math.max(0, (performance.now() - since) / 1000) : 0;
            gain.gain.setValueAtTime(0, now); gain.gain.linearRampToValueAtTime(1, now + Math.max(fade, late > .3 ? 1 : 0));
            source.connect(gain); gain.connect(this.music); source.start(now, from + late > drop + 1 ? drop + 1 + (from + late - drop - 1) % loop : from + late);
            this.playing = { name, source, gain };
        }
        halt(fade = .6) {
            if (!this.playing) return;
            const { source, gain } = this.playing, now = this.audio.currentTime; this.playing = null;
            gain.gain.cancelScheduledValues(now); gain.gain.setValueAtTime(gain.gain.value, now); gain.gain.linearRampToValueAtTime(0, now + fade); source.stop(now + fade + .05);
        }
        stop(fade) { this.turn = (this.turn || 0) + 1; this.halt(fade); this.hush(); }
        mute(muted) { this.muted = muted; if (this.audio) this.master.gain.setTargetAtTime(muted ? 0 : 1, this.audio.currentTime, .08); }
        rest() { this.audio?.suspend?.(); }
        wake() { this.audio?.resume?.(); }
        /** 0 to 1: how strong the beat is right now. */
        level() {
            if (!this.playing) return 0;
            this.meter.getByteFrequencyData(this.samples); let low = 0; for (let i = 1; i < 9; i++) low += this.samples[i];
            return Math.max(0, Math.min(1, (low / 8 - 110) / 120));
        }
        noise(seconds) {
            const key = 'noise' + seconds; if (this[key]) return this[key];
            const buffer = this.audio.createBuffer(1, seconds * this.audio.sampleRate, this.audio.sampleRate), data = buffer.getChannelData(0); for (let i = 0; i < data.length; i++) data[i] = Math.random() * 2 - 1;
            return this[key] = buffer;
        }
        /** One short effect made of filtered noise. */
        rush({ type = 'lowpass', from, to, seconds, volume, attack = .004, pan = 0, delay = 0 }) {
            if (!this.audio || this.audio.state !== 'running') return;
            const at = this.audio.currentTime + delay, source = this.audio.createBufferSource(), filter = this.audio.createBiquadFilter(), gain = this.audio.createGain(); source.buffer = this.noise(2);
            filter.type = type; filter.frequency.setValueAtTime(from, at); filter.frequency.exponentialRampToValueAtTime(to, at + seconds); gain.gain.setValueAtTime(.0001, at); gain.gain.linearRampToValueAtTime(volume, at + attack); gain.gain.exponentialRampToValueAtTime(.0001, at + seconds);
            let out = gain; if (this.audio.createStereoPanner) { out = this.audio.createStereoPanner(); out.pan.value = pan; gain.connect(out); }
            source.connect(filter); filter.connect(gain); out.connect(this.effects); source.start(at, Math.random()); source.stop(at + seconds + .05);
        }
        tone(frequency, seconds, volume, delay = 0) {
            if (!this.audio || this.audio.state !== 'running') return;
            const at = this.audio.currentTime + delay; [[1, 1], [2.76, .3], [5.4, .12]].forEach(([ratio, share]) => { const wave = this.audio.createOscillator(), gain = this.audio.createGain(); wave.frequency.value = frequency * ratio; gain.gain.setValueAtTime(.0001, at); gain.gain.linearRampToValueAtTime(volume * share, at + .005); gain.gain.exponentialRampToValueAtTime(.0001, at + seconds / ratio ** .5); wave.connect(gain); gain.connect(this.effects); wave.start(at); wave.stop(at + seconds); });
        }
        boom(pan = 0, volume = .3) { this.rush({ from: 420, to: 60, seconds: 1.1, volume, pan }); this.rush({ type: 'highpass', from: 3200, to: 5200, seconds: .9, volume: volume * .12, pan, delay: .12, attack: .1 }); }
        whistle(volume = .05) { this.rush({ type: 'bandpass', from: 900, to: 2600, seconds: .4, volume, attack: .1 }); }
        paper() { this.rush({ type: 'bandpass', from: 1500, to: 4200, seconds: .35, volume: .28, attack: .06 }); this.rush({ type: 'bandpass', from: 2800, to: 1300, seconds: .5, volume: .18, attack: .1, delay: .3 }); }
        crack() { this.rush({ type: 'highpass', from: 1800, to: 900, seconds: .09, volume: .5 }); }
        /** Plays a voice note and lowers the music underneath it. source: an address or a decoded buffer. */
        async speak(source, onEnd = () => {}) {
            this.hush(); this.unlock();
            const buffer = typeof source === 'string' ? await decode(source) : source, voice = this.audio.createBufferSource(); voice.buffer = buffer; voice.connect(this.speech);
            const music = this.music.gain, now = this.audio.currentTime; music.setTargetAtTime(.16, now, .15);
            const finish = () => { if (this.voice !== voice) return; this.voice = null; music.setTargetAtTime(1, this.audio.currentTime, .5); onEnd(); };
            voice.onended = finish; this.voice = voice; this.finishVoice = finish; voice.start(now + .2);
            return buffer.duration;
        }
        hush() { if (this.voice) { const { voice } = this; voice.onended = null; try { voice.stop(); } catch (_) { /* Already over. */ } this.finishVoice(); } }
    }

    /* Voice recorder. The result is a small WAV file that every phone can play. */
    const RATE = 16000;
    class Recorder {
        constructor(limit) { this.limit = limit; }
        static get supported() { return Boolean(navigator.mediaDevices?.getUserMedia && window.MediaRecorder); }
        async start(onTick) {
            try { if (navigator.audioSession) navigator.audioSession.type = 'auto'; } catch (_) { /* Older Safari. */ }
            this.stream = await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: true, noiseSuppression: true, autoGainControl: true } });
            const parts = []; this.recorder = new MediaRecorder(this.stream); this.recorder.ondataavailable = event => event.data.size && parts.push(event.data);
            const Audio = window.AudioContext || window.webkitAudioContext; this.audio = new Audio(); const meter = this.audio.createAnalyser(); meter.fftSize = 256; this.audio.createMediaStreamSource(this.stream).connect(meter); const levels = new Uint8Array(128);
            this.done = new Promise((resolve, reject) => { this.recorder.onstop = () => new Response(new Blob(parts, { type: this.recorder.mimeType })).arrayBuffer().then(data => this.audio.decodeAudioData(data)).then(sound => this.tidy(sound)).then(resolve, reject).finally(() => this.audio.close()); });
            this.recorder.start(); const began = performance.now();
            this.timer = setInterval(() => { const seconds = (performance.now() - began) / 1000; meter.getByteFrequencyData(levels); onTick(seconds, Math.min(1, levels.slice(2, 40).reduce((sum, value) => sum + value, 0) / 38 / 130)); if (seconds >= this.limit) this.stop(); }, 60);
        }
        stop() { clearInterval(this.timer); if (this.recorder?.state === 'recording') this.recorder.stop(); this.stream?.getTracks().forEach(track => track.stop()); return this.done; }
        async tidy(sound) {
            const Offline = window.OfflineAudioContext || window.webkitOfflineAudioContext, length = Math.min(sound.duration, this.limit), work = new Offline(1, Math.max(1, Math.floor(length * RATE)), RATE), source = work.createBufferSource(), high = work.createBiquadFilter(); high.type = 'highpass'; high.frequency.value = 85; source.buffer = sound; source.connect(high); high.connect(work.destination); source.start();
            const buffer = await work.startRendering(), data = buffer.getChannelData(0); let peak = 0; for (const value of data) peak = Math.max(peak, Math.abs(value));
            const lift = peak > .01 ? Math.min(8, .92 / peak) : 1, edge = RATE * .02; for (let i = 0; i < data.length; i++) data[i] *= lift * Math.min(1, i / edge, (data.length - i) / edge);
            return { buffer, seconds: buffer.duration, file: wav(data) };
        }
    }
    const wav = data => {
        const view = new DataView(new ArrayBuffer(44 + data.length * 2)), text = (at, value) => [...value].forEach((letter, i) => view.setUint8(at + i, letter.charCodeAt(0)));
        text(0, 'RIFF'); view.setUint32(4, 36 + data.length * 2, true); text(8, 'WAVEfmt '); view.setUint32(16, 16, true); view.setUint16(20, 1, true); view.setUint16(22, 1, true); view.setUint32(24, RATE, true); view.setUint32(28, RATE * 2, true); view.setUint16(32, 2, true); view.setUint16(34, 16, true); text(36, 'data'); view.setUint32(40, data.length * 2, true);
        data.forEach((value, i) => view.setInt16(44 + i * 2, Math.max(-1, Math.min(1, value)) * 32767, true));
        return new Blob([view], { type: 'audio/wav' });
    };
    Object.assign(window.Cards, { Sound, Recorder });
})();
