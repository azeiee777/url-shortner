// Renders the mascots in resources/brand/crew.html to public/images/crew/*.webp using a local Edge or Chrome.
// Usage: node scripts/render-crew.mjs [path to browser] [pixel size]
import { spawn } from 'node:child_process'; import { mkdtempSync, writeFileSync, mkdirSync } from 'node:fs'; import { tmpdir } from 'node:os'; import path from 'node:path'; import { fileURLToPath, pathToFileURL } from 'node:url';
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..'), browser = process.argv[2] || 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe', size = +(process.argv[3] || 560), wait = ms => new Promise(r => setTimeout(r, ms));
const child = spawn(browser, ['--headless=new', '--no-first-run', '--ignore-gpu-blocklist', '--remote-debugging-port=9341', '--user-data-dir=' + mkdtempSync(path.join(tmpdir(), 'crew-')), pathToFileURL(root + '/resources/brand/crew.html').href], { stdio: 'ignore' });
let page; for (let i = 0; i < 80 && !page; i++) { await wait(250); try { page = (await (await fetch('http://127.0.0.1:9341/json')).json()).find(p => p.type === 'page'); } catch {} }
const socket = new WebSocket(page.webSocketDebuggerUrl); await new Promise(r => { socket.onopen = r; }); let id = 0; const open = new Map();
socket.onmessage = ({ data }) => { const m = JSON.parse(data); if (m.id) { open.get(m.id)(m.result); open.delete(m.id); } };
const run = async expression => { const r = await new Promise(done => { open.set(++id, done); socket.send(JSON.stringify({ id, method: 'Runtime.evaluate', params: { expression, awaitPromise: true, returnByValue: true } })); }); if (r.exceptionDetails) throw new Error(r.exceptionDetails.exception?.description); return r.result.value; };
mkdirSync(root + '/public/images/crew', { recursive: true }); await wait(400);
for (const [i, name] of ['link', 'shield', 'qr', 'chart', 'share'].entries()) { const start = Date.now(), r = JSON.parse(await run(`renderCrew(${i}, ${size})`)), file = Buffer.from(r.data.split(',')[1], 'base64'); writeFileSync(`${root}/public/images/crew/${name}.webp`, file); console.log(name, 'eyes', JSON.stringify(r.eyes), Math.round(file.length / 1024) + 'KB', Date.now() - start + 'ms'); }
child.kill(); process.exit(0);
