#!/usr/bin/env node
// Headless-Chrome mobile layout checker (375x812 by default) driven over the
// Chrome DevTools Protocol with Node's built-in WebSocket (Node >= 22).
// Normally invoked through scripts/check_mobile_layout.py; usable directly:
//   node scripts/check_mobile_layout.mjs --base http://127.0.0.1:8023 BPIT.php ...
// Per URL prints: header bottom, H1/breadcrumb top, overlap yes/no, tables wider
// than the viewport (FAIL = held open by a min-width or not in a scroller;
// info = content-bound inside an overflow-x scroller), page h-overflow.
// Exit 1 on any overlap / failing table / page overflow, 2 on error.
import { spawn } from 'node:child_process';
import { mkdtempSync, mkdirSync, writeFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const args = process.argv.slice(2);
let base = 'http://127.0.0.1:8023', width = 375, height = 812, shots = null, label = '';
let verbose = false;
// --first-screen 'SEL1,SEL2': every selector must match a visible element whose bottom edge sits inside
// the first screen (viewport height minus a fixed bottom bar such as .mobile-call-cta, if shown).
let firstScreen = [];
let chrome = '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const paths = [];
for (let i = 0; i < args.length; i++) {
  const a = args[i];
  if (a === '--base') base = args[++i];
  else if (a === '--width') width = +args[++i];
  else if (a === '--height') height = +args[++i];
  else if (a === '--shots') shots = args[++i];
  else if (a === '--label') label = args[++i];
  else if (a === '--chrome') chrome = args[++i];
  else if (a === '--verbose') verbose = true;
  else if (a === '--first-screen') firstScreen = args[++i].split(',').map((x) => x.trim()).filter(Boolean);
  else paths.push(a);
}
if (!paths.length) { console.error('usage: check_mobile_layout.mjs [--base URL] [--shots DIR] [--label L] page.php ...'); process.exit(2); }

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const profile = mkdtempSync(join(tmpdir(), 'mlc-'));
const port = 9300 + Math.floor(Math.random() * 500);
const proc = spawn(chrome, ['--headless=new', `--remote-debugging-port=${port}`, `--user-data-dir=${profile}`,
  '--no-first-run', '--no-default-browser-check', '--hide-scrollbars', 'about:blank'], { stdio: 'ignore' });

async function wsUrl() {
  for (let i = 0; i < 100; i++) {
    try {
      const list = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
      const page = list.find((t) => t.type === 'page');
      if (page) return page.webSocketDebuggerUrl;
    } catch {}
    await sleep(100);
  }
  throw new Error('Chrome did not expose a DevTools endpoint');
}

let ws, seq = 0;
const pending = new Map(), waiters = [];
function send(method, params = {}) {
  const id = ++seq;
  ws.send(JSON.stringify({ id, method, params }));
  return new Promise((res, rej) => pending.set(id, { res, rej }));
}
function once(method, timeout = 30000) {
  return new Promise((res) => {
    const t = setTimeout(() => res(null), timeout);
    waiters.push({ method, res: (p) => { clearTimeout(t); res(p); } });
  });
}

const MEASURE = `(() => {
  const vw = document.documentElement.clientWidth;
  const hdr = document.querySelector('.header-area') || document.querySelector('header');
  const h1 = document.querySelector('h1');
  const hb = hdr ? hdr.getBoundingClientRect().bottom : null;
  const ht = h1 ? h1.getBoundingClientRect().top : null;
  // Breadcrumbs sit above the H1 in the hero; a covered crumb is an overlap too.
  const crumb = document.querySelector('.ipu-page-hero__crumbs, .breadcrumb-wrap, nav[aria-label="Breadcrumb"], .breadcrumb');
  const ct = crumb && crumb.offsetParent !== null ? crumb.getBoundingClientRect().top : null;
  const contentTop = [ht, ct].filter(v => v !== null).reduce((a, b) => Math.min(a, b), Infinity);
  // A table wider than the viewport FAILS when the excess is forced (its computed
  // min-width exceeds the viewport) or when no horizontal
  // scroller contains it. A table that is only as wide as its unbreakable content
  // AND sits in an overflow-x:auto/scroll box narrower than the viewport is
  // reported as "contained" (info, not a failure).
  const wide = [], contained = [];
  document.querySelectorAll('table').forEach((t, i) => {
    const w = t.getBoundingClientRect().width;
    if (t.offsetParent === null || w <= vw + 1) return;
    let scroller = null;
    for (let a = t.parentElement; a && a !== document.body; a = a.parentElement) {
      const ox = getComputedStyle(a).overflowX;
      if ((ox === 'auto' || ox === 'scroll') && a.getBoundingClientRect().width <= vw + 1) { scroller = a; break; }
    }
    // Forced = an explicit min-width (inline or stylesheet) still holds it past the viewport.
    const cs = getComputedStyle(t);
    const forced = parseFloat(cs.minWidth) > vw + 1;
    const saved = t.getAttribute('style');
    const info = { i, w: Math.round(w), minWidth: cs.minWidth, scroller: !!scroller, forced,
      cls: t.className, style: saved || '', head: (t.querySelector('tr')||t).textContent.replace(/\\s+/g,' ').trim().slice(0,80) };
    (forced || !scroller ? wide : contained).push(info);
  });
  return JSON.stringify({ vw, hdrPos: hdr ? getComputedStyle(hdr).position : null,
    hb, ht, ct, contentTop: contentTop === Infinity ? null : contentTop, wide, contained, docOverflow: document.documentElement.scrollWidth > vw,
    bundle: [...document.styleSheets].some(s => (s.href||'').includes('bundle.min.css') && s.media.mediaText !== 'print') });
})()`;

let failed = false;
try {
  ws = new WebSocket(await wsUrl());
  await new Promise((r, j) => { ws.onopen = r; ws.onerror = j; });
  ws.onmessage = (ev) => {
    const m = JSON.parse(ev.data);
    if (m.id && pending.has(m.id)) {
      const p = pending.get(m.id); pending.delete(m.id);
      m.error ? p.rej(new Error(m.error.message)) : p.res(m.result);
    } else if (m.method) {
      const idx = waiters.findIndex((w) => w.method === m.method);
      if (idx >= 0) waiters.splice(idx, 1)[0].res(m.params);
    }
  };
  await send('Page.enable');
  await send('Runtime.enable');
  await send('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 2, mobile: true });
  await send('Emulation.setUserAgentOverride', { userAgent: 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1' });
  if (shots) mkdirSync(shots, { recursive: true });

  console.log(`viewport ${width}x${height}  base ${base}`);
  console.log('page | header-pos | header-bottom | h1-top | crumb-top | overlap | wide-tables(FAIL) | contained-scroll(info) | doc-h-overflow');
  for (const p of paths) {
    const url = p.startsWith('http') ? p : `${base.replace(/\/$/, '')}/${p.replace(/^\//, '')}`;
    const loaded = once('Page.loadEventFired');
    await send('Page.navigate', { url });
    await loaded;
    await sleep(1200); // let the deferred bundle.min.css swap media=print -> all
    await send('Runtime.evaluate', { expression: 'window.scrollTo(0,0)' });
    const r = JSON.parse((await send('Runtime.evaluate', { expression: MEASURE, returnByValue: true })).result.value);
    let fsBad = [];
    if (firstScreen.length) {
      const expr = `(() => { const sels = ${JSON.stringify(firstScreen)};
        const vh = window.innerHeight; let limit = vh;
        const bar = document.querySelector('.mobile-call-cta');
        if (bar && getComputedStyle(bar).position === 'fixed' && getComputedStyle(bar).display !== 'none') {
          const t = bar.getBoundingClientRect().top; if (t > 0 && t < limit) limit = t; }
        return JSON.stringify(sels.map((s) => { const el = document.querySelector(s);
          if (!el || !el.getClientRects().length) return { s, bottom: null, limit };
          return { s, bottom: el.getBoundingClientRect().bottom, limit }; })); })()`;
      const fs = JSON.parse((await send('Runtime.evaluate', { expression: expr, returnByValue: true })).result.value);
      for (const x of fs) {
        const ok = x.bottom !== null && x.bottom <= x.limit + 0.5;
        if (!ok) fsBad.push(x.s);
        console.log(`   first-screen ${x.s}: bottom ${x.bottom === null ? 'MISSING' : Math.round(x.bottom)} / limit ${Math.round(x.limit)} ${ok ? 'ok' : 'FAIL'}`);
      }
      if (fsBad.length) failed = true;
    }
    const overlap = r.hb !== null && r.contentTop !== null && r.hb > r.contentTop + 0.5;
    const bad = overlap || r.wide.length > 0 || r.docOverflow;
    if (bad) failed = true;
    const f = (v) => (v === null ? 'n/a' : Math.round(v));
    console.log(`${p} | ${r.hdrPos} | ${f(r.hb)} | ${f(r.ht)} | ${f(r.ct)} | ${overlap ? 'YES' : 'no'} | ${r.wide.length}${r.wide.length ? ' ' + JSON.stringify(r.wide.map(w => w.w)) : ''} | ${r.contained.length}${r.contained.length ? ' ' + JSON.stringify(r.contained.map(w => w.w)) : ''} | ${r.docOverflow ? 'yes' : 'no'}${r.bundle ? '' : ' (bundle.min.css NOT applied)'}`);
    if (verbose) for (const w of [...r.wide, ...r.contained]) console.log(`   table#${w.i} ${w.w}px min-width=${w.minWidth} forced=${w.forced} in-scroller=${w.scroller} class="${w.cls}" style="${w.style}" first-row="${w.head}"`);
    if (shots) {
      const name = p.replace(/^.*\//, '').replace(/\.php$/, '').replace(/[^A-Za-z0-9_-]/g, '_');
      const shot = await send('Page.captureScreenshot', { format: 'png' });
      writeFileSync(join(shots, `${name}${label ? '-' + label : ''}-${width}.png`), Buffer.from(shot.data, 'base64'));
    }
  }
} catch (e) {
  console.error('ERROR', e.message); proc.kill(); rmSync(profile, { recursive: true, force: true }); process.exit(2);
}
try { ws.close(); } catch {}
proc.kill();
await sleep(300);
rmSync(profile, { recursive: true, force: true });
console.log(failed ? 'RESULT: FAIL (header overlap, forced/uncontained over-wide table, page h-overflow, or a --first-screen element below the fold)' : 'RESULT: PASS');
process.exit(failed ? 1 : 0);
