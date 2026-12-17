// Photographs every frame of resources/brand/welcome-email.html with a local Edge. Pack them with render-welcome.py afterwards.
// Usage: node scripts/render-welcome.mjs <folder for frames> [path to browser]
import { spawn } from 'node:child_process'; import { mkdtempSync, writeFileSync, mkdirSync } from 'node:fs'; import { tmpdir } from 'node:os'; import path from 'node:path'; import { fileURLToPath, pathToFileURL } from 'node:url';
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..'), out = process.argv[2], browser = process.argv[3] || 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe';
if (!out) { console.error('Usage: node scripts/render-welcome.mjs <folder for frames> [path to browser]'); process.exit(1); } mkdirSync(out, { recursive: true });
const child = spawn(browser, ['--headless=new', '--no-first-run', '--disable-extensions', '--allow-file-access-from-files', '--remote-debugging-port=9342', '--user-data-dir=' + mkdtempSync(path.join(tmpdir(), 'mail-')), pathToFileURL(root + '/resources/brand/welcome-email.html').href], { stdio: 'ignore' });
const wait = ms => new Promise(r => setTimeout(r, ms)); let page; for (let i = 0; i < 80 && !page; i++) { await wait(250); try { page = (await (await fetch('http://127.0.0.1:9342/json')).json()).find(p => p.type === 'page'); } catch {} }
const ws = new WebSocket(page.webSocketDebuggerUrl); await new Promise(r => ws.onopen = r); let id = 0; const open = new Map(); ws.onmessage = ({ data }) => { const m = JSON.parse(data); if (m.id) { open.get(m.id)(m.result ?? m.error); open.delete(m.id); } };
const send = (method, params = {}) => new Promise(r => { open.set(++id, r); ws.send(JSON.stringify({ id, method, params })); });
const run = async e => { const r = await send('Runtime.evaluate', { expression: e, awaitPromise: true, returnByValue: true }); if (r.exceptionDetails) throw new Error(JSON.stringify(r.exceptionDetails)); return r.result.value; };
await send('Emulation.setDeviceMetricsOverride', { width: 600, height: 252, deviceScaleFactor: 2, mobile: false }); await send('Emulation.setDefaultBackgroundColorOverride', { color: { r: 0, g: 0, b: 0, a: 0 } }); await wait(500);
const shot = async (name, w, h) => writeFileSync(`${out}/${name}.png`, Buffer.from((await send('Page.captureScreenshot', { format: 'png', clip: { x: 0, y: 0, width: w, height: h, scale: 1 } })).data, 'base64'));
const times = await run('frameTimes'); for (let n = 0; n < times.length; n++) { await run(`showFrame(${n})`); await shot('f' + String(n).padStart(2, '0'), 600, 252); } writeFileSync(out + '/times.json', JSON.stringify(times));
for (const [who, gaze] of Object.entries({ link: [.6, .5], qr: [.7, .3], shield: [-.7, .3], chart: [.6, .3], share: [-.7, .3] })) { await run(`showSolo('${who}', [${gaze}])`); await shot('solo-' + who, 120, 120); }
console.log(times.length, 'frames', times.reduce((a, b) => a + b) + 'ms'); child.kill(); process.exit(0);
