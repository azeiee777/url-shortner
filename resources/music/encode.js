// WAV files from compose.py to MP3. Run where lamejs is installed: node encode.js IN_DIR OUT_DIR
const fs = require('fs'), path = require('path');
const { createRequire } = require('module');
// lamejs 1.2 expects a few of its own parts to be global.
const load = createRequire(path.join(process.cwd(), 'package.json'));
globalThis.MPEGMode = load('lamejs/src/js/MPEGMode.js'); globalThis.Lame = load('lamejs/src/js/Lame.js'); globalThis.BitStream = load('lamejs/src/js/BitStream.js');
const { Mp3Encoder } = load('lamejs');
const [, , from, to, only] = process.argv;
fs.mkdirSync(to, { recursive: true });
for (const file of fs.readdirSync(from).filter(name => name.endsWith('.wav') && (!only || name === only + '.wav'))) {
    const wav = fs.readFileSync(path.join(from, file)), pcm = new Int16Array(wav.buffer.slice(wav.byteOffset + 44, wav.byteOffset + wav.length));
    const left = new Int16Array(pcm.length / 2), right = new Int16Array(pcm.length / 2);
    for (let i = 0; i < left.length; i++) { left[i] = pcm[2 * i]; right[i] = pcm[2 * i + 1]; }
    const encoder = new Mp3Encoder(2, 44100, 112), parts = [];
    for (let i = 0; i < left.length; i += 1152) parts.push(Buffer.from(encoder.encodeBuffer(left.subarray(i, i + 1152), right.subarray(i, i + 1152))));
    parts.push(Buffer.from(encoder.flush()));
    const mp3 = Buffer.concat(parts);
    fs.writeFileSync(path.join(to, file.replace('.wav', '.mp3')), mp3);
    console.log(file, Math.round(mp3.length / 1024) + ' KB');
}
