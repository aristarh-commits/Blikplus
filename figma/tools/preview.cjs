#!/usr/bin/env node
/*
 * Превью JSON без Figma: узлы рисуются абсолютно позиционированными блоками в HTML, Playwright снимает скриншот.
 *   node preview.cjs <data/файл.json> <id кадра> <out.png> [--compare] [--scale=0.5] [--height=N]
 *   --compare — рядом настоящий скриншот страницы (слева сайт, справа превью JSON)
 */
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const ROOT = path.resolve(__dirname, '../..');
const args = process.argv.slice(2);
const [file, id, out] = args.filter((a) => !a.startsWith('--'));
const COMPARE = args.includes('--compare');
const SCALE = +(args.find((a) => a.startsWith('--scale='))?.slice(8) || 1);
const HMAX = +(args.find((a) => a.startsWith('--height='))?.slice(9) || 0);

const rgba = (c, o = 1) => `rgba(${Math.round(c.r * 255)},${Math.round(c.g * 255)},${Math.round(c.b * 255)},${(c.a ?? 1) * o})`;
function paintCss(p, images) {
  const o = p.opacity ?? 1;
  if (p.type === 'SOLID') return { bg: rgba(p.color, o) };
  if (p.type === 'IMAGE') return { img: `url(data:image/${images[p.img]?.startsWith('/9j') ? 'jpeg' : 'png'};base64,${images[p.img]}) center/cover` };
  // градиент: точки 0 и 1 по оси градиента через обратную матрицу
  const [[a, b, c], [d, e, f]] = p.gradientTransform;
  const det = a * e - b * d || 1e-9;
  const inv = (gx, gy) => [(e * (gx - c) - b * (gy - f)) / det, (-d * (gx - c) + a * (gy - f)) / det];
  const st = p.gradientStops.map((s) => `${rgba(s.color, o)} ${(s.position * 100).toFixed(2)}%`).join(',');
  if (p.type === 'GRADIENT_LINEAR') return { grad: { kind: 'lin', p0: inv(0, 0.5), p1: inv(1, 0.5), st } };
  return { grad: { kind: 'rad', c: inv(0.5, 0.5), ex: inv(1, 0.5), ey: inv(0.5, 1), st } };
}
function bgLayers(fills, w, h, images) {
  const layers = [];
  for (const p of fills || []) {
    const r = paintCss(p, images);
    if (r.bg) layers.push(`linear-gradient(${r.bg},${r.bg})`);
    else if (r.img) layers.push(r.img);
    else if (r.grad.kind === 'lin') {
      const [x0, y0] = r.grad.p0, [x1, y1] = r.grad.p1;
      const dx = (x1 - x0) * w, dy = (y1 - y0) * h;
      const ang = (Math.atan2(dx, -dy) * 180) / Math.PI;
      const rad = (ang * Math.PI) / 180, L = Math.abs(w * Math.sin(rad)) + Math.abs(h * Math.cos(rad));
      const len = Math.hypot(dx, dy) || 1;
      // смещение начала относительно стандартной линии CSS
      const cx = w / 2 - (L / 2) * Math.sin(rad), cy = h / 2 + (L / 2) * Math.cos(rad);
      const off = ((x0 * w - cx) * Math.sin(rad) - (y0 * h - cy) * Math.cos(rad)) / L;
      const k = len / L;
      const st = p.gradientStops.map((s) => `${rgba(s.color, p.opacity ?? 1)} ${((off + s.position * k) * 100).toFixed(2)}%`).join(',');
      layers.push(`linear-gradient(${ang.toFixed(2)}deg,${st})`);
    } else {
      const [cx, cy] = r.grad.c; const rx = Math.hypot((r.grad.ex[0] - cx) * w, (r.grad.ex[1] - cy) * h), ry = Math.hypot((r.grad.ey[0] - cx) * w, (r.grad.ey[1] - cy) * h);
      layers.push(`radial-gradient(${rx.toFixed(1)}px ${ry.toFixed(1)}px at ${(cx * w).toFixed(1)}px ${(cy * h).toFixed(1)}px,${r.grad.st})`);
    }
  }
  return layers.reverse().join(',');
}
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
const WEIGHTS = { 100: 100, 200: 200, 300: 300, 400: 400, 500: 500, 600: 600, 700: 700 };
function nodeHtml(n, images) {
  const st = [`left:${n.x}px`, `top:${n.y}px`, `width:${n.w}px`, `height:${n.h}px`];
  if (n.o !== undefined) st.push(`opacity:${n.o}`);
  if (n.blend) st.push(`mix-blend-mode:${n.blend.toLowerCase().replace(/_/g, '-').replace('linear-dodge', 'plus-lighter')}`);
  const fx = (n.fx || []).map((e) => (e.type.endsWith('SHADOW') ? `${e.type === 'INNER_SHADOW' ? 'inset ' : ''}${e.offset.x}px ${e.offset.y}px ${e.radius}px ${e.spread || 0}px ${rgba(e.color)}` : null)).filter(Boolean);
  const blur = (n.fx || []).find((e) => e.type === 'LAYER_BLUR'); const bblur = (n.fx || []).find((e) => e.type === 'BACKGROUND_BLUR');
  if (blur) st.push(`filter:blur(${blur.radius / 2}px)`); if (bblur) st.push(`backdrop-filter:blur(${bblur.radius / 2}px)`);
  if (n.t === 'T') {
    let html = '';
    for (const r of n.runs) {
      const txt = esc(n.s.slice(r.i, r.j));
      const c = r.c.type === 'SOLID' ? `color:${rgba(r.c.color, r.c.opacity ?? 1)}` : `background:${bgLayers([r.c], n.w, n.h, images)};-webkit-background-clip:text;color:transparent`;
      html += `<span style="font-family:'${r.f}';font-weight:${WEIGHTS[r.w] || 400};font-size:${r.z}px;line-height:${r.lh}px;letter-spacing:${r.ls}px;${c};${r.tc === 'UPPER' ? 'text-transform:uppercase;' : ''}${r.td === 'UNDERLINE' ? 'text-decoration:underline;' : ''}">${txt}</span>`;
    }
    st.push('white-space:pre', `text-align:${n.al.toLowerCase()}`, 'width:auto', 'height:auto');
    if (n.al !== 'LEFT') st.push(n.al === 'CENTER' ? `left:${n.x + n.w / 2}px;transform:translateX(-50%)` : `left:auto;right:calc(100% - ${n.x + n.w}px)`);
    if (fx.length) st.push(`text-shadow:${(n.fx || []).map((e) => `${e.offset.x}px ${e.offset.y}px ${e.radius}px ${rgba(e.color)}`).join(',')}`);
    return `<div class="n" style="${st.join(';')}">${html}</div>`;
  }
  if (n.t === 'S') return `<div class="n" style="${st.join(';')};${n.ov ? '' : 'overflow:hidden'}">${n.svg}</div>`;
  if (n.t === 'I') return `<img class="n" style="${st.join(';')}" src="data:image/${images[n.img]?.startsWith('/9j') ? 'jpeg' : 'png'};base64,${images[n.img]}">`;
  const bg = bgLayers(n.fills, n.w, n.h, images); if (bg) st.push(`background:${bg}`);
  if (n.r !== undefined) st.push(`border-radius:${Array.isArray(n.r) ? n.r.map((x) => x + 'px').join(' ') : n.r + 'px'}`);
  if (n.strokes && n.strokes.length) {
    const sw = Array.isArray(n.sw) ? n.sw : [n.sw, n.sw, n.sw, n.sw];
    const s0 = n.strokes[0];
    const col = s0.type === 'SOLID' ? rgba(s0.color, s0.opacity ?? 1) : 'rgba(255,255,255,.15)';
    fx.push(`inset 0 ${sw[0]}px 0 0 ${col}`, `inset -${sw[1]}px 0 0 0 ${col}`, `inset 0 -${sw[2]}px 0 0 ${col}`, `inset ${sw[3]}px 0 0 0 ${col}`);
  }
  if (fx.length) st.push(`box-shadow:${fx.join(',')}`);
  if (n.clip) st.push('overflow:hidden');
  return `<div class="n" style="${st.join(';')}">${(n.ch || []).map((c) => nodeHtml(c, images)).join('')}</div>`;
}

(async () => {
  const data = JSON.parse(fs.readFileSync(file, 'utf8'));
  const frame = data.frames ? data.frames.find((f) => f.id === id) || data.frames[0] : { node: data.components.find((c) => c.name === id).node, w: 400 };
  const root = { ...frame.node, x: 0, y: 0 };
  const fontsCss = fs.readFileSync(path.join(ROOT, 'site/assets/css/fonts.css'), 'utf8');
  const html = `<!doctype html><meta charset="utf-8"><style>${fontsCss} body{margin:0;background:#222} .n{position:absolute;box-sizing:border-box} #r{position:relative} svg{display:block}</style><div id="r" style="width:${root.w}px;height:${root.h}px">${nodeHtml(root, data.images)}</div>`;
  const tmp = path.resolve(path.dirname(out), '.preview-' + path.basename(out) + '.html'); fs.writeFileSync(tmp, html);
  const browser = await chromium.launch();
  const kind = data.kind === 'mobile' ? 'mobile' : 'desktop';
  const W = Math.round(root.w), H = Math.round(HMAX ? Math.min(HMAX, root.h) : root.h);
  const ctx = await browser.newContext({ viewport: { width: W, height: kind === 'mobile' ? 844 : 900 }, deviceScaleFactor: 1 });
  const p = await ctx.newPage();
  await p.goto('file://' + tmp); await p.evaluate(() => document.fonts.ready); await p.waitForTimeout(300);
  const shot = await p.screenshot({ clip: { x: 0, y: 0, width: W, height: H }, fullPage: true });
  let final = shot;
  if (COMPARE && frame.file) {
    // настоящий скриншот той же страницы
    const c2 = await browser.newContext({ viewport: { width: W, height: kind === 'mobile' ? 844 : 900 }, deviceScaleFactor: 1, reducedMotion: 'reduce', isMobile: kind === 'mobile', hasTouch: kind === 'mobile' });
    const p2 = await c2.newPage();
    await p2.goto('file://' + path.join(ROOT, 'site', frame.file)); await p2.evaluate(() => document.fonts.ready); await p2.waitForTimeout(800);
    await p2.evaluate(() => { try { window.__hlogo?.finish?.(); } catch (e) { /* */ } document.querySelectorAll('[data-in],[data-reveal],[data-split],[data-sweep]').forEach((e) => e.classList.add('on')); });
    await p2.waitForTimeout(600);
    const real = await p2.screenshot({ fullPage: true, clip: { x: 0, y: 0, width: W, height: H } });
    const page = await ctx.newPage();
    await page.setViewportSize({ width: W * 2 + 20, height: 900 });
    await page.setContent(`<body style="margin:0;background:#f0f;display:flex;gap:20px;align-items:flex-start"><img src="data:image/png;base64,${real.toString('base64')}"><img src="data:image/png;base64,${shot.toString('base64')}"></body>`);
    await page.waitForTimeout(200);
    final = await page.screenshot({ fullPage: true });
  }
  if (SCALE !== 1) {
    const page = await ctx.newPage();
    await page.setContent(`<body style="margin:0"><img id="i" style="display:block;width:${Math.round(W * (COMPARE ? 2 : 1) * SCALE)}px" src="data:image/png;base64,${final.toString('base64')}"></body>`);
    await page.waitForTimeout(200);
    final = await (await page.$('#i')).screenshot();
  }
  fs.writeFileSync(out, final);
  fs.unlinkSync(tmp);
  await browser.close();
  console.log(out, (final.length / 1024).toFixed(0) + ' КБ');
})();
