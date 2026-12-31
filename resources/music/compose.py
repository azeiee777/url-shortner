"""Writes the greeting card music. Every instrument is synthesised here, so nothing is sampled or licensed.

"Auld Lang Syne" is a traditional melody in the public domain. The other five pieces were written for TinyUrls.

    python resources/music/compose.py OUT_DIR [track ...]     needs numpy; writes 16-bit WAV files
    node   resources/music/encode.js OUT_DIR public/audio/cards     needs lamejs; writes the MP3 files

Each piece is an introduction, then a section that repeats for ever. "drop" and "loop" in config/cards.php hold those
two lengths in seconds. The file runs a little past the end of the loop with a copy of its beginning, so a player can
jump back anywhere in that stretch without a click.
"""
import sys
import wave
from pathlib import Path

import numpy as np

SR = 44100
rng = np.random.default_rng(2027)
TAU = 2 * np.pi


def hz(midi): return 440.0 * 2 ** ((midi - 69) / 12)
def clock(seconds): return np.arange(int(seconds * SR)) / SR


def shape(x, low=None, high=None, order=4):
    """Smooth low-pass at `low` and high-pass at `high`, both in Hz."""
    size = 1 << int(np.ceil(np.log2(x.shape[-1] + 2048)))
    f = np.fft.rfftfreq(size, 1 / SR)
    gain = np.ones_like(f)
    if low: gain /= np.sqrt(1 + (f / low) ** (2 * order))
    if high: gain *= 1 / np.sqrt(1 + (high / np.maximum(f, 1e-3)) ** (2 * order))
    return np.fft.irfft(np.fft.rfft(x, size) * gain, size)[..., :x.shape[-1]]


def fades(x, attack=.002, release=.05):
    a, r = max(1, int(attack * SR)), max(1, int(release * SR))
    x = x.copy()
    x[..., :a] *= np.linspace(0, 1, a)[:x.shape[-1]]
    x[..., -r:] *= np.linspace(1, 0, r)[-x.shape[-1]:] ** 1.5
    return x


# ── Instruments: each returns one note, mono or stereo ──
def strings_struck(f, dur, vel, partials, stiffness, tau, roll, strike, detune, tail, bright):
    t = clock(dur + tail)
    out = np.zeros((2, t.size))
    for n in range(1, partials + 1):
        fn = n * f * np.sqrt(1 + stiffness * n * n)
        if fn > 15000: break
        amp = abs(np.sin(np.pi * n * strike)) / n ** roll * np.exp(-n * (bright - .16 * vel))
        life = tau / (1 + .22 * n)
        env = .72 * np.exp(-t / life) + .28 * np.exp(-t / (life * 3.6))
        for side in (0, 1):
            for cents in detune:
                out[side] += amp * env * np.sin(TAU * fn * 2 ** ((cents if side else -cents * .8) / 1200) * t + rng.uniform(0, .6))
    out *= np.where(t > dur, np.exp(-(t - dur) / (tail / 5)), 1)
    return fades(out, .0015, .03) / len(detune)


def piano(f, dur, vel):
    out = strings_struck(f, dur, vel, 16, .0004, 2.6 * (220 / f) ** .5, .75, 1 / 7.6, (.5, 1.4), .5, .27)
    thump = shape(rng.standard_normal(int(.05 * SR)), low=420 + f * .6) * np.exp(-clock(.05) / .012)
    out[:, :thump.size] += thump * .16 * vel
    return out * vel * .9


def santoor(f, dur, vel):
    out = strings_struck(f, dur, vel, 14, .0007, .95 * (440 / f) ** .4, .55, 1 / 9.3, (.8, 3.2, 5), .9, .2)
    click = shape(rng.standard_normal(int(.012 * SR)), high=2200) * np.exp(-clock(.012) / .003)
    out[:, :click.size] += click * .1 * vel
    return out * vel * .62


def guitar(f, dur, vel):
    return strings_struck(f, dur, vel, 14, .0001, .75 * (220 / f) ** .4, .8, 1 / 5.2, (.6, 2.2), .25, .24) * vel * .8


def bell(ratios, base):
    def play(f, dur, vel):
        t = clock(base * 4)
        out = np.zeros((2, t.size))
        for ratio, amp, life in ratios:
            if f * ratio > 16000: continue
            wave_ = amp * np.exp(-t / (base * life)) * np.sin(TAU * f * ratio * t)
            out += np.stack([wave_, np.roll(wave_, int(.0004 * SR))])
        return fades(out, .001, .1) * vel * .5
    return play


musicbox = bell([(1, 1, 1), (2.0, .2, .6), (3.01, .12, .3), (5.9, .16, .12), (9.1, .05, .06)], .85)
glock = bell([(1, 1, 1), (2.756, .34, .45), (5.404, .16, .2), (8.93, .06, .1)], .6)


def saw(f, t, phase): return 2 * ((f * t + phase) % 1) - 1


def ensemble(low=2600, attack=.35, release=.9):
    def play(f, dur, vel):
        t = clock(dur + release)
        drift = .0016 * np.sin(TAU * 5.1 * t) * np.clip(t / .8, 0, 1) / 5.1
        out = np.stack([sum(saw(f * 2 ** (c / 1200), t + drift * k, rng.random()) for k, c in enumerate(cents, 1)) for cents in ((-9, -3, 4, 11), (-12, -4, 3, 8))])
        env = np.minimum(1, t / attack) ** 1.3 * np.where(t > dur, np.exp(-(t - dur) / (release / 4)), 1)
        return fades(shape(out, low=low * (.6 + .5 * vel), high=max(60, f * .7), order=2) * env, .01, .1) * vel * .085
    return play


strings, warmpad = ensemble(), ensemble(1100, .7, 1.4)


def supersaw(f, dur, vel):
    t = clock(dur + .12)
    out = np.stack([sum(saw(f * 2 ** (c / 1200), t, rng.random()) for c in cents) for cents in ((-14, -6, 2, 10), (-10, -2, 6, 14))])
    return fades(shape(out, low=5200, high=180, order=2) * np.exp(-t / (dur * 1.6)), .004, .1) * vel * .1


def pluck(f, dur, vel):
    t = clock(.55)
    out = sum(np.exp(-t * (7 + 2.4 * n)) * np.sin(TAU * f * n * t) / n ** .8 for n in range(1, 15) if f * n < 14000)
    return fades(np.stack([out, np.roll(out, int(.006 * SR))]), .002, .05) * vel * .42


def epiano(f, dur, vel):
    t = clock(dur + .5)
    body = np.sin(TAU * f * t + (1.1 * vel) * np.exp(-t / .5) * np.sin(TAU * f * t))
    tine = .16 * np.exp(-t / .09) * np.sin(TAU * f * 13.97 * t) if f * 14 < 15000 else 0
    out = (body + tine) * np.exp(-t / 1.9) * np.where(t > dur, np.exp(-(t - dur) / .12), 1)
    sway = .16 * np.sin(TAU * 1.6 * t)
    return fades(np.stack([out * (1 + sway), out * (1 - sway)]), .004, .1) * vel * .42


def bass(f, dur, vel):
    t = clock(dur + .1)
    out = np.sin(TAU * f * t) + .42 * np.sin(TAU * 2 * f * t) * np.exp(-t / .5) + .14 * np.sin(TAU * 3 * f * t) * np.exp(-t / .2)
    return fades(out * np.exp(-t / 2.4), .006, .09) * vel * .6


def tanpura(f, dur, vel):
    t = clock(dur + 1.6)
    out = np.zeros((2, t.size))
    for n in range(1, 26):
        env = np.exp(-t / (2.6 / (1 + .03 * n))) * (1 + .85 * np.sin(TAU * (.55 * t - .11 * n)))
        tone = env * np.sin(TAU * f * n * t + n) / (3 + abs(n - 5)) ** 1.15
        out[n % 2] += tone; out[1 - n % 2] += tone * .6
    return fades(out, .02, .5) * vel * .5


# ── Percussion ──
def hit(seconds, tau, low=None, high=None): return shape(rng.standard_normal(int(seconds * SR)), low, high) * np.exp(-clock(seconds) / tau)


def kick(_, __, vel):
    t = clock(.4)
    return fades(np.sin(TAU * (46 * t + 95 * .032 * (1 - np.exp(-t / .032)))) * np.exp(-t / .13), .001, .05) * vel


def snare(_, __, vel):
    t = clock(.25)
    return fades(.5 * np.sin(TAU * 188 * t) * np.exp(-t / .05) + hit(.25, .07, 9000, 900) * .5, .001, .04) * vel * .6


def rim(_, __, vel): return fades(hit(.16, .035, 5200, 700) + .4 * np.sin(TAU * 410 * clock(.16)) * np.exp(-clock(.16) / .02), .001, .03) * vel * .42


def clap(_, __, vel):
    out = np.zeros(int(.32 * SR))
    for at, tau in ((0, .008), (.011, .008), (.023, .075)):
        burst = hit(.28, tau, 6500, 950); start = int(at * SR); out[start:start + burst.size] += burst
    return fades(out, .001, .05) * vel * .5


def hat(_, __, vel): return fades(hit(.09, .022, 15000, 7600), .001, .02) * vel * .3
def shaker(_, __, vel): return fades(hit(.13, .04, 12000, 5200), .025, .03) * vel * .24
def openhat(_, __, vel): return fades(hit(.3, .1, 15000, 6800), .001, .08) * vel * .24


def sleigh(_, __, vel):
    t = clock(.3)
    ring = sum(np.sin(TAU * f * t + p) for f, p in ((5230, 0), (6120, 1), (7010, 2), (8240, 3), (9400, 4)))
    return fades((ring * .16 + hit(.3, .3, 12000, 5600) * .5) * np.exp(-t / .07), .008, .05) * vel * .2


def swell(_, dur, vel):
    t = clock(dur + 2.2)
    env = np.where(t < dur, (t / dur) ** 3.2, np.exp(-(t - dur) / .6))
    return fades(np.stack([shape(rng.standard_normal(t.size), 11000, 3000) for _ in (0, 1)]) * env, .01, .3) * vel * .22


def boom(_, __, vel):
    t = clock(2)
    return fades(np.sin(TAU * (52 * t + 1.6 * (1 - np.exp(-t / .05)))) * np.exp(-t / .55) + hit(2, .25, 300) * .7, .002, .3) * vel * .8


def tabla_na(_, __, vel):
    t = clock(.4)
    return fades(sum(a * np.exp(-t / d) * np.sin(TAU * 293.7 * n * t) for n, a, d in ((1, .5, .07), (2, 1, .13), (3, .55, .09), (4, .25, .05), (5.1, .15, .03))) + hit(.4, .006, 9000, 1500) * .5, .0008, .05) * vel * .36


def tabla_ge(_, __, vel):
    t = clock(.6)
    return fades(np.sin(TAU * (72 * t + 26 * (t - .16 * (1 - np.exp(-t / .16))))) * np.exp(-t / .2) + hit(.6, .012, 700) * .5, .002, .1) * vel * .75


def tabla_ka(_, __, vel): return fades(hit(.08, .014, 2600, 350), .0008, .02) * vel * .4


# ── Arranging ──
class Song:
    def __init__(self, bpm, intro, loop, room=1.9, wet=.26):
        self.beat, self.intro, self.loop = 60 / bpm, intro * 4, loop * 4
        self.wet, self.room, self.cache = wet, room, {}
        self.length = int(((self.intro + self.loop) * self.beat + 9) * SR)
        self.dry, self.send = np.zeros((2, self.length)), np.zeros((2, self.length))
        self.keyed = np.zeros((2, self.length))  # Ducks under the kick drum.

    def add(self, voice, at, midi, dur, vel=.7, pan=0., send=1., ducked=False):
        """`at` and `dur` are in beats; negative beats belong to the introduction."""
        key = (voice, midi, round(dur, 3), round(vel, 2))
        sound = self.cache.get(key)
        if sound is None:
            sound = self.cache[key] = np.atleast_2d(voice(hz(midi) if midi else 0, dur * self.beat, vel))
        left, right = (sound[0], sound[-1])
        gain = np.sqrt(.5 * (1 - pan)) * 1.414, np.sqrt(.5 * (1 + pan)) * 1.414
        # The loop is played twice, because its second start is what a listener hears after the end.
        for turn in ((0, self.loop) if at >= 0 else (0,)):
            start = int((self.intro + at + turn) * self.beat * SR)
            if start < 0 or start >= self.length: continue
            stop = min(self.length, start + left.size)
            bus = self.keyed if ducked else self.dry
            for side, wave_ in enumerate((left, right)):
                bus[side, start:stop] += wave_[:stop - start] * gain[side]
                self.send[side, start:stop] += wave_[:stop - start] * gain[side] * send

    def chord(self, voice, at, notes, dur, vel=.6, spread=.0, **options):
        for index, note in enumerate(notes): self.add(voice, at + index * spread, note, dur, vel, **options)

    def line(self, voice, at, notes, vel=.7, lift=0, **options):
        """notes: "F5:1.5 E5:.5 -:1". A trailing ! leans on a note."""
        for item in notes.split():
            name, length = item.split(':')
            accent = name.endswith('!')
            if name[0] != '-': self.add(voice, at, pitch(name.rstrip('!')) + lift, float(length), min(1, vel + (.14 if accent else 0)), **options)
            at += float(length)
        return at

    def flute(self, at, notes, vel=.5, lift=0, send=1.5):
        """One continuous breath, so the notes can slide into each other."""
        steps = [(item.split(':')[0], float(item.split(':')[1])) for item in notes.split()]
        total = sum(length for _, length in steps) * self.beat + .4
        t = clock(total)
        track, loud = np.zeros(t.size), np.zeros(t.size)
        now, last = 0., None
        for name, length in steps:
            span = slice(int(now * SR), int((now + length * self.beat) * SR))
            if name != '-': last = pitch(name) + lift; loud[span] = 1
            if last: track[span] = last
            now += length * self.beat
        track[int(now * SR):] = last
        track[track == 0] = track[track > 0][0]
        smooth = lambda x, s: np.convolve(np.pad(x, (int(s * SR), int(s * SR)), 'edge'), np.hanning(int(s * SR)) / np.hanning(int(s * SR)).sum(), 'same')[int(s * SR):-int(s * SR)]
        moving = np.abs(np.gradient(smooth(track, .05)))
        track = smooth(track, .07) + .22 * np.sin(TAU * 5.2 * t) * smooth((moving < 1e-6).astype(float), .25)
        loud = smooth(loud, .09) * (1 - .3 * np.clip(smooth(moving, .04) / (moving.max() + 1e-9) * 3, 0, 1))
        phase = TAU * np.cumsum(hz(track)) / SR
        tone = sum(a * np.sin(n * phase) for n, a in ((1, 1), (2, .34), (3, .13), (4, .05)))
        breath = shape(rng.standard_normal(t.size), 5200, 900) * .055
        sound = fades((tone * (1 + .05 * np.sin(TAU * 5.2 * t)) + breath) * loud, .03, .2) * vel * .3
        for turn in (0, self.loop):
            start = int((self.intro + at + turn) * self.beat * SR)
            if start >= self.length: continue
            stop = min(self.length, start + sound.size)
            for side, gain in ((0, .92), (1, 1.05)):
                self.dry[side, start:stop] += sound[:stop - start] * gain
                self.send[side, start:stop] += sound[:stop - start] * gain * send

    def duck(self, depth=.6):
        t = np.arange(self.length) / SR
        since = (t % self.beat) / self.beat
        gain = np.where(t < self.intro * self.beat, 1, 1 - depth * np.exp(-since * 5.5))
        self.dry += self.keyed * gain
        self.keyed[:] = 0

    def finish(self, loudness=-17.):
        self.dry += self.keyed
        t = clock(self.room * 1.4)
        impulse = np.stack([sum(shape(rng.standard_normal(t.size), low, high, 2) * np.exp(-6.9 * t / (self.room * k)) * g
                                for low, high, k, g in ((500, 120, 1.15, .9), (3200, 500, 1, .8), (9000, 3200, .5, .5))) for _ in (0, 1)])
        impulse = np.pad(impulse / np.sqrt((impulse ** 2).sum(1, keepdims=True)), ((0, 0), (int(.02 * SR), 0)))
        size = 1 << int(np.ceil(np.log2(self.length + impulse.shape[1])))
        wet = np.fft.irfft(np.fft.rfft(shape(self.send, 7500, 180), size) * np.fft.rfft(impulse, size), size)[:, :self.length]
        mix = shape(self.dry + wet * self.wet, 16500, 32)
        start, stop = int(self.intro * self.beat * SR), int((self.intro + self.loop) * self.beat * SR)
        mix *= 10 ** (loudness / 20) / np.sqrt((mix[:, start:stop] ** 2).mean())
        mix = np.tanh(mix * 1.05) / 1.05
        # Blend into a copy of the loop's start, half a second after it ends.
        span = stop - start; join = start + int(.5 * SR); blend = int(.08 * SR); fade = np.linspace(0, 1, blend)
        mix[:, join + span - blend:join + span] = mix[:, join + span - blend:join + span] * (1 - fade) + mix[:, join - blend:join] * fade
        tail = int(2.5 * SR)
        mix[:, join + span:join + span + tail] = mix[:, join:join + tail]
        mix = mix[:, :join + span + tail]
        peak = np.abs(mix).max()
        return mix * min(1, .93 / peak)


NAMES = {'C': 0, 'D': 2, 'E': 4, 'F': 5, 'G': 7, 'A': 9, 'B': 11}
def pitch(name): return NAMES[name[0]] + name.count('#') - name.count('b') + 12 * (int(name[-1]) + 1)
def notes(text): return [pitch(name) for name in text.split()]


# ── The pieces ──
def auld():
    s = Song(84, 3, 16, room=2.4, wet=.3)
    verse = 'F5!:1.5 F5:.5 F5:1 A5:1 G5!:1.5 F5:.5 G5:1 A5:1 F5!:1.5 F5:.5 A5:1 C6:1 D6!:3 D6:1 C6!:1.5 A5:.5 A5:1 F5:1 G5!:1.5 F5:.5 G5:1 A5:1 F5!:1.5 D5:.5 D5:1 C5:1 F5!:3 D6:1'
    chorus = 'C6!:1.5 A5:.5 A5:1 F5:1 G5!:1.5 F5:.5 G5:1 D6:1 C6!:1.5 A5:.5 A5:1 C6:1 D6!:3 F6:1 C6!:1.5 A5:.5 A5:1 F5:1 G5!:1.5 F5:.5 G5:1 A5:1 F5!:1.5 D5:.5 D5:1 C5:1 F5!:3'
    harmony = ['F3 C4 A4|F3 C4 A4', 'E3 C4 G4|C3 Bb3 G4', 'F3 C4 A4|A3 C4 F4', 'Bb2 Bb3 F4|Bb2 D4 F4', 'F3 C4 F4|D3 A3 F4', 'G3 Bb3 F4|C3 Bb3 E4', 'Bb2 F3 D4|C3 Bb3 E4', 'F3 A3 F4|F3 C4 A4']
    s.line(musicbox, -12, 'F5:.5 C6:.5 A5:.5 C6:.5 F6:1 C6:1 D6:.5 A5:.5 F5:.5 A5:.5 D6:1 A5:1 Bb5:.5 D6:.5 G5:.5 Bb5:.5 C6:1', vel=.55, send=1.4)
    s.add(musicbox, -1, pitch('C5') + 12, 1, .7, send=1.4)
    s.chord(warmpad, -12, notes('F3 C4 A4'), 4, .5); s.chord(warmpad, -8, notes('D3 A3 F4'), 4, .55); s.chord(strings, -4, notes('C3 G3 Bb3 E4'), 4, .55)
    s.add(swell, -5, 0, 5, .6)
    s.add(boom, 0, 0, 1, .55)
    s.line(musicbox, 0, verse, vel=.72, lift=12, pan=.12, send=1.2)
    s.line(piano, 0, verse, vel=.42, send=.8)
    s.line(musicbox, 32, chorus, vel=.6, lift=12, pan=.12, send=1.2)
    s.line(strings, 32, chorus, vel=.95, send=1.1); s.line(strings, 32, chorus, vel=.7, lift=-12)
    s.line(piano, 32, chorus, vel=.6, send=.8)
    for part, (vel, layer) in enumerate(((.42, .5), (.55, .72))):
        for index, bar in enumerate(harmony):
            for half, chord in enumerate(bar.split('|')):
                at, voicing = part * 32 + index * 4 + half * 2, notes(chord)
                s.chord(strings, at, voicing, 2.1, layer, send=.9)
                s.add(bass, at, voicing[0] - (12 if voicing[0] > 47 else 0), 1.8, vel, send=.2)
                for step, tone in enumerate((voicing[0], voicing[1], voicing[2], voicing[1])):
                    s.add(piano, at + step * .5, tone, .9, vel * (.95 if step == 0 else .66), pan=-.25)
                if part:
                    for tick in range(4): s.add(sleigh, at + tick * .5, 0, .2, .75 if tick % 2 == 0 else .4, pan=.3, send=.5)
    s.add(swell, 28, 0, 4, .5); s.add(boom, 32, 0, 1, .5)
    s.add(musicbox, 63, pitch('C6'), 1, .7, send=1.2)
    return s.finish()


def still_here():
    s = Song(75, 3, 12, room=2.8, wet=.32)
    chords = ['D2 A2 D3 F#3', 'C#2 A2 E3 A3', 'B1 F#2 D3 F#3', 'G1 D2 B2 D3', 'F#2 D3 A3 D4', 'G2 D3 B3 D4', 'E2 B2 G3 D4', 'A1 E2 A2 D3', 'B1 F#2 D3 A3', 'G1 D2 B2 F#3', 'A1 G2 C#3 E3', 'D2 A2 D3 F#3']
    tune = ['F#5!:2 E5:.5 D5:.5 A4:1', 'E5!:2.5 D5:.5 C#5:1', 'D5!:2 B4:1 D5:1', 'B4!:3 A4:1', 'F#5!:1.5 G5:.5 A5:2', 'B5!:1.5 A5:.5 G5:1 F#5:1', 'G5!:2 F#5:1 E5:1', 'D5!:2 C#5:2',
            'F#5:1 B5!:2 A5:1', 'A5:1 G5!:2 F#5:1', 'E5!:1.5 F#5:.5 G5:1 C#5:1', 'D5!:3 A4:1']
    s.line(piano, -12, 'A4:1 D5:1 F#5:2 A4:1 C#5:1 E5:2 G4:1 B4:1 D5:1 A4:1', vel=.46, send=1.3)
    for at, chord in ((-12, 'D3 A3'), (-8, 'C#3 A3'), (-4, 'G2 D3')): s.chord(piano, at, notes(chord), 4, .34, send=1.2)
    s.add(swell, -4, 0, 4, .3)
    for index, (chord, phrase) in enumerate(zip(chords, tune)):
        at, tones = index * 4, notes(chord)
        swellup = .1 * np.sin(np.pi * index / 11)
        s.line(piano, at, phrase, vel=.6 + swellup, pan=.1, send=1.1)
        if 4 <= index < 11: s.line(piano, at, phrase, vel=.3, lift=12, pan=.2, send=1.3)
        for step, tone in enumerate((0, 1, 2, 3, 2, 3, 2, 1)):
            s.add(piano, at + step * .5 + (.012 if step else 0), tones[tone], 1.4, (.5 if step == 0 else .33) + swellup, pan=-.2)
        s.chord(strings, at, [tones[1] + 12, tones[2] + 12, tones[3] + 12], 4.1, .3 + 2 * swellup, send=1.2)
        s.add(bass, at, tones[0] + (12 if tones[0] < 33 else 0), 3.6, .26 + swellup, send=.2)
    return s.finish(-18.)


def aangan():
    s = Song(90, 3, 16, room=1.7, wet=.24)
    for bar in range(-3, 16):
        for beat, string in enumerate(('A2', 'D3', 'D3', 'D2')): s.add(tanpura, bar * 4 + beat, pitch(string), 1, .42, pan=.35 - beat * .2, send=.6)
    s.line(santoor, -12, 'D5:.5 E5:.5 F#5:.5 A5:.5 B5:1 A5:1 F#5:.5 A5:.5 B5:.5 D6:.5 E6:1 D6:1 A4:.25 B4:.25 D5:.25 E5:.25 F#5:.25 A5:.25 B5:.25 D6:.25 E6:.25 F#6:.25 A6:1.5', vel=.62, send=1.2)
    s.add(swell, -4, 0, 4, .32)
    a = 'F#5:1.5 E5:.5 D5:1 E5:1 F#5:1 A5:2 B5:1 A5:1.5 F#5:.5 E5:1 F#5:1 E5:3 -:1'
    b = 'A5:1 B5:1 D6:2 B5:1.5 A5:.5 F#5:2 E5:1 F#5:1 A5:1 F#5:1 E5:.5 F#5:.5 D5:2.5 -:.5'
    c = 'D6:1.5 B5:.5 A5:2 B5:1 A5:1 F#5:2 A5:1 F#5:1 E5:1 D5:1 D5:3 -:1'
    for index, phrase in enumerate((a, b, a, c)): s.flute(index * 16, phrase, .62)
    figures = {'D': 'D4 A4 D5 F#5 A5 F#5 D5 A4', 'B': 'B3 F#4 B4 D5 F#5 D5 B4 F#4', 'E': 'E4 B4 E5 F#5 B5 F#5 E5 B4', 'A': 'A3 E4 A4 B4 E5 B4 A4 E4'}
    for bar, root in enumerate('DBDA' 'DBEA' 'DBDA' 'BEAD'):
        run = notes(figures[root])
        for step in range(16):
            s.add(santoor, bar * 4 + step * .25, run[step % 8] + (12 if step >= 8 and bar % 4 == 3 else 0), .5, (.44 if step % 4 == 0 else .27) + (.06 if bar >= 8 else 0), pan=.4 * np.sin(step), send=.8)
        s.add(bass, bar * 4, {'D': 38, 'B': 35, 'E': 40, 'A': 33}[root], 3.4, .42, send=.1)
        s.add(bass, bar * 4 + 2.5, {'D': 45, 'B': 42, 'E': 47, 'A': 40}[root], 1.2, .3, send=.1)
        # Keherwa: dha ge na ti, na ka dhin na
        for step, strokes in enumerate((('na', 'ge'), ('ge',), ('na',), ('ka',), ('na',), ('ka',), ('na', 'ge'), ('na',))):
            for stroke in strokes: s.add({'na': tabla_na, 'ge': tabla_ge, 'ka': tabla_ka}[stroke], bar * 4 + step * .5, 0, .4, .85 if step in (0, 6) else .6, pan=.12 if stroke == 'na' else -.12, send=.35)
        if bar % 4 == 3:
            for step in range(6): s.add(tabla_na, bar * 4 + 2.5 + step * .25, 0, .3, .4 + step * .06, send=.35)
        for tick in range(4): s.add(glock, bar * 4 + tick, 98, .3, .1 if tick else .2, pan=-.5, send=.8)
    return s.finish()


def snowfall():
    s = Song(75, 3, 12, room=1.5, wet=.2)
    chords = ['F2|A3 C4 E4 G4', 'E2|G3 B3 D4 E4', 'A2|G3 C4 E4 B4', 'A2|G3 C4 D4 A4', 'F2|A3 C4 E4 G4', 'G2|A3 B3 D4 E4', 'C3|G3 B3 D4 E4', 'C3|G3 Bb3 D4 E4', 'D2|F3 A3 C4 E4', 'E2|G3 B3 D4 G4', 'F2|A3 C4 E4 G4', 'G2|F3 A3 B3 E4']
    tune = ['E5:1.5 G5:.5 A5:2', 'G5:1 E5:1 D5:2', 'C5:.5 D5:.5 E5:2 G5:1', 'A5:2.5 G5:.5 E5:1', 'C6:1.5 B5:.5 G5:2', 'A5:1 B5:1 D6:2', 'B5:1.5 G5:.5 E5:2', 'D5:1 E5:3', 'F5:1 E5:.5 F5:.5 A5:2', 'G5:1.5 E5:.5 B4:2', 'C5:.5 E5:.5 G5:.5 C6:.5 B5:2', 'A5:1 G5:1 D5:2']
    for index, chord in enumerate(('F3 A3 C4 E4 G4', 'E3 G3 B3 D4', 'D3 F3 A3 C4 E4')): s.chord(epiano, -12 + index * 4, notes(chord), 3.8, .42, spread=.06)
    s.line(musicbox, -12, '-:2 G5:.5 A5:.5 C6:1 -:2 B5:1 G5:1 E5:.5 F5:.5 A5:.5 C6:.5 E6:2', vel=.4, lift=12, send=1.4)
    s.add(swell, -3, 0, 3, .22)
    swing = .1
    for bar, chord in enumerate(chords):
        at, (root, upper) = bar * 4, chord.split('|')
        s.chord(epiano, at, notes(upper), 1.6, .5, spread=.015); s.chord(epiano, at + 2.5 + swing, notes(upper), 1.2, .38, spread=.012)
        s.add(bass, at, pitch(root), 1.6, .62, send=.1); s.add(bass, at + 2.5 + swing, pitch(root), 1.2, .5, send=.1)
        s.chord(warmpad, at, notes(upper)[1:], 4, .3)
        s.line(musicbox, at + .02, tune[bar], vel=.46, pan=.25, send=1.5)
        for beat in (0, 2.5 + swing): s.add(kick, at + beat, 0, .4, .62, send=.05)
        for beat in (1, 3): s.add(rim, at + beat + .02, 0, .2, .8, pan=.08, send=.5)
        for step in range(8): s.add(hat, at + step * .5 + (swing if step % 2 else 0), 0, .1, .55 if step % 2 == 0 else .32, pan=-.3, send=.2)
    specks = rng.random(s.length) > .99985
    s.dry += np.stack([shape(specks * rng.uniform(-1, 1, s.length), 6000, 900), shape(np.roll(specks, 9) * rng.uniform(-1, 1, s.length), 6000, 900)]) * .28
    s.dry += shape(rng.standard_normal((2, s.length)), 2200, 400) * .0016
    return s.finish(-18.)


def first_light():
    s = Song(110, 4, 16, room=1.4, wet=.18)
    chords = {'G': 'G2 D3 G3 B3 D4 G4', 'D': 'F#2 D3 A3 D4 F#4 A4', 'Em': 'E2 B2 G3 B3 E4 G4', 'C': 'C3 G3 C4 E4 G4 C5'}
    order = ['G', 'D', 'Em', 'C'] * 3 + ['C', 'D', 'Em', 'D']
    a = 'B4:1 D5:1 G5!:1.5 F#5:.5 A5!:1.5 F#5:.5 D5:2 G5:1 F#5:.5 G5:.5 B5!:2 G5!:1 E5:1 G5:2'
    b = 'B5!:1.5 A5:.5 G5:1 D5:1 F#5!:1.5 G5:.5 A5:2 G5:.5 A5:.5 B5!:1 D6:1 B5:1 C6!:1 B5:.5 G5:.5 E5:2'
    c = 'E5:1 G5:1 C6!:2 A5!:1.5 G5:.5 F#5:1 A5:1 B5!:1.5 A5:.5 G5:2 A5!:1 F#5:1 D5:2'
    strum = ((0, .8), (1, .55), (1.5, .4), (2.5, .5), (3, .62), (3.5, .42))
    for bar in range(-4, 16):
        name = order[bar % 4 if bar < 0 else bar]
        tones, soft = notes(chords[name]), bar < 0
        for beat, vel in strum:
            for index, tone in enumerate(tones[1:] if beat % 1 == 0 else reversed(tones[2:])):
                s.add(guitar, bar * 4 + beat + index * .022, tone, .8, vel * (.55 if soft else .7), pan=-.35 + index * .16, send=.5)
        if soft: continue
        s.add(bass, bar * 4, tones[0], 1.4, .72, send=.05); s.add(bass, bar * 4 + 1.5, tones[0], .9, .55, send=.05); s.add(bass, bar * 4 + 2.5, tones[0] + 7, 1.3, .6, send=.05)
        s.chord(strings, bar * 4, tones[2:5], 4.1, .55 + .25 * (bar >= 8), send=.8)
        for beat in range(4): s.add(kick, bar * 4 + beat, 0, .4, .62 if beat % 2 == 0 else .4, send=.03)
        for beat in (1, 3): s.add(clap, bar * 4 + beat, 0, .2, .8, send=.7)
        for step in range(8): s.add(shaker, bar * 4 + step * .5, 0, .1, .75 if step % 2 else .45, pan=.35, send=.2)
    s.line(glock, -8, 'D6:1 B5:1 G5:2 E6:1 D6:1 G6:1 A5:1', vel=.34, send=1.4)
    s.add(swell, -4, 0, 4, .5); s.add(boom, 0, 0, 1, .4)
    for index, phrase in enumerate((a, b, a, c)):
        s.line(glock, index * 16, phrase, vel=.44, lift=12, pan=.2, send=1)
        s.line(guitar, index * 16, phrase, vel=.72, pan=.12, send=.7)
        if index % 2: s.line(strings, index * 16, phrase, vel=.9, send=.9)
    s.add(swell, 28, 0, 4, .4)
    return s.finish(-16.5)


def twelve():
    s = Song(120, 4, 16, room=1.5, wet=.17)
    chords = ['A3 C4 E4 A4|A1', 'F3 A3 C4 G4|F1', 'G3 C4 E4 G4|C2', 'G3 B3 D4 A4|G1']
    hook = ['E5:.75 E5:.75 D5:.5 E5:1 G5:1 A5!:1.5 G5:.5 E5:1 C5:1 E5:.75 E5:.75 G5:.5 A5:1 G5:1 D5!:1.5 E5:.5 D5:2',
            'A5!:.75 A5:.75 G5:.5 A5:1 C6:1 A5!:1.5 G5:.5 E5:2 G5:.75 G5:.75 A5:.5 C6:1 B5:1 G5!:1.5 A5:.5 B5:2']
    for bar in range(-4, 16):
        voicing, root = chords[bar % 4].split('|')
        tones, low = notes(voicing), pitch(root)
        build = 1 if bar >= 0 else (bar + 5) / 5
        for step in range(16):
            s.add(pluck, bar * 4 + step * .25, tones[(step * 3) % 4] + (12 if step % 8 > 4 else 0), .3, (.5 if step % 4 == 0 else .32) * (.45 + .55 * build), pan=.5 * np.sin(step * 1.7), send=1, ducked=True)
        s.chord(warmpad, bar * 4, tones, 4, .4 * build + .15, ducked=True)
        if bar < 0:
            if bar >= -2:
                for step in range(8 if bar == -2 else 16): s.add(snare, bar * 4 + step * (.5 if bar == -2 else .25), 0, .1, .14 + .022 * step + (.1 if bar == -1 else 0), send=.5)
            continue
        for beat in range(4):
            s.add(kick, bar * 4 + beat, 0, .4, .98, send=.02); s.add(openhat, bar * 4 + beat + .5, 0, .2, .72, pan=.12, send=.15)
            for half in (.5, .75): s.add(bass, bar * 4 + beat + half, low + 12, .22, .72, send=.02, ducked=True)
            s.add(bass, bar * 4 + beat + .25, low + 12, .22, .45, send=.02, ducked=True)
        for beat in (1, 3): s.add(clap, bar * 4 + beat, 0, .2, .95, send=.6)
        for at, length in ((0, .7), (.75, .7), (1.5, .45), (2.5, .45), (3, .7)): s.chord(supersaw, bar * 4 + at, tones, length, .62 if bar >= 8 else .48, send=.6, ducked=True)
        for step in range(16): s.add(hat, bar * 4 + step * .25, 0, .1, .3 if step % 2 else .16, pan=-.3, send=.1)
    s.add(swell, -8, 0, 8, .8); s.add(boom, 0, 0, 1, .6); s.add(swell, 28, 0, 4, .5)
    for index in range(4):
        s.line(pluck, index * 16, hook[index % 2], vel=.95, lift=12, pan=.05, send=1.1)
        s.line(supersaw, index * 16, hook[index % 2], vel=.62 if index < 2 else .82, lift=0, send=.9)
    s.duck()
    return s.finish(-15.5)


PIECES = {'auld': auld, 'piano': still_here, 'santoor': aangan, 'snowfall': snowfall, 'golden': first_light, 'city': twelve}

if __name__ == '__main__':
    out = Path(sys.argv[1]); out.mkdir(parents=True, exist_ok=True)
    for name in sys.argv[2:] or PIECES:
        mix = PIECES[name]()
        with wave.open(str(out / f'{name}.wav'), 'wb') as file:
            file.setnchannels(2); file.setsampwidth(2); file.setframerate(SR)
            file.writeframes((np.clip(mix, -1, 1).T * 32767 + rng.uniform(-.5, .5, mix.T.shape)).astype('<i2').tobytes())
        print(f'{name}: {mix.shape[1] / SR:.2f}s, peak {np.abs(mix).max():.2f}, rms {20 * np.log10(np.sqrt((mix ** 2).mean())):.1f} dB')
