/*
 * Обход DOM страницы сайта ПКБ БЛИК+ и сборка дерева узлов для Figma.
 * Выполняется ВНУТРИ страницы (Playwright добавляет файл через addScriptTag) и создаёт window.__fx:
 *   __fx.prepare()                 — конечные состояния анимаций, заголовки data-split в обычный текст,
 *                                    псевдоэлементы ::before/::after в настоящие элементы (чтобы их можно было обойти)
 *   __fx.walk({ viewport })        — дерево узлов всей страницы (или только первого экрана) + список растров
 *   __fx.fragment(el)              — дерево одного элемента (для компонентов дизайн-системы)
 *   __fx.mark(id) / __fx.unmark()  — подготовить страницу к снимку растра id: скрыть всё, что в Figma лежит выше
 *
 * Узлы (координаты в итоговом JSON — относительно родителя):
 *   F — фрейм (fills, strokes, r, fx, clip, ch), R — прямоугольник, T — текст (s, runs, al),
 *   S — SVG-строка для figma.createNodeFromSvg, I — картинка (растр).
 */
(() => {
  if (window.__fx) return;
  const d = document, de = d.documentElement;
  const VW = () => de.clientWidth;
  const rnd = (v, k = 100) => Math.round(v * k) / k;
  const clamp01 = (v) => Math.min(1, Math.max(0, v));
  const SKIP = '.skip, .progress, .pt, .cursor-light, .toast, script, style, noscript, template, link, meta, title, [data-fx-skip]';
  const REPLACED = new Set(['IMG', 'SVG', 'CANVAS', 'VIDEO', 'INPUT', 'TEXTAREA', 'SELECT', 'IFRAME', 'svg', 'BR', 'HR', 'OBJECT', 'EMBED']);
  const csCache = new Map();
  const CS = (el) => { let c = csCache.get(el); if (!c) { c = getComputedStyle(el); csCache.set(el, c); } return c; };
  const px = (v) => { const n = parseFloat(v); return isFinite(n) ? n : 0; };

  /* ---------------- цвета ---------------- */
  const cv = d.createElement('canvas').getContext('2d');
  function color(s) {
    if (!s) return null; s = String(s).trim();
    if (s === 'transparent' || s === 'none' || s === 'currentcolor') return { r: 0, g: 0, b: 0, a: 0 };
    let m = /^rgba?\(\s*([-\d.]+)[\s,]+([-\d.]+)[\s,]+([-\d.]+)(?:\s*[,/]\s*([-\d.]+)(%?))?\s*\)$/.exec(s);
    if (m) return { r: clamp01(+m[1] / 255), g: clamp01(+m[2] / 255), b: clamp01(+m[3] / 255), a: m[4] === undefined ? 1 : clamp01(m[5] ? +m[4] / 100 : +m[4]) };
    m = /^color\(srgb\s+([-\d.]+)\s+([-\d.]+)\s+([-\d.]+)(?:\s*\/\s*([-\d.]+)(%?))?\s*\)$/.exec(s);
    if (m) return { r: clamp01(+m[1]), g: clamp01(+m[2]), b: clamp01(+m[3]), a: m[4] === undefined ? 1 : clamp01(m[5] ? +m[4] / 100 : +m[4]) };
    cv.fillStyle = '#000'; cv.fillStyle = s; const v = cv.fillStyle;
    if (v[0] === '#') return { r: parseInt(v.slice(1, 3), 16) / 255, g: parseInt(v.slice(3, 5), 16) / 255, b: parseInt(v.slice(5, 7), 16) / 255, a: 1 };
    m = /rgba?\(([^)]+)\)/.exec(v);
    if (m) { const p = m[1].split(/\s*,\s*/).map(Number); return { r: p[0] / 255, g: p[1] / 255, b: p[2] / 255, a: p[3] === undefined ? 1 : p[3] }; }
    return null;
  }
  const C3 = (c) => ({ r: rnd(c.r, 1000), g: rnd(c.g, 1000), b: rnd(c.b, 1000) });
  const solid = (c, k = 1) => ({ type: 'SOLID', color: C3(c), opacity: rnd(clamp01(c.a * k), 1000) });
  const hex = (c) => '#' + [c.r, c.g, c.b].map((v) => Math.round(clamp01(v) * 255).toString(16).padStart(2, '0')).join('');

  /* ---------------- разбор CSS-значений ---------------- */
  function splitTop(s, sep = ',') {
    const out = []; let dep = 0, cur = '';
    for (const ch of s) {
      if (ch === '(') dep++; else if (ch === ')') dep--;
      if (ch === sep && dep === 0) { out.push(cur.trim()); cur = ''; } else cur += ch;
    }
    if (cur.trim()) out.push(cur.trim());
    return out;
  }
  const fnArgs = (s) => { const i = s.indexOf('('); return splitTop(s.slice(i + 1, s.lastIndexOf(')'))); };
  const COLOR_START = /^(rgba?\(|hsla?\(|color\(|oklch\(|oklab\(|lab\(|lch\(|#|transparent\b|currentcolor\b|white\b|black\b)/i;

  function parseStops(parts, L) {
    const st = [];
    for (const p0 of parts) {
      const p = p0.trim();
      const m = /^((?:rgba?|hsla?|color|oklch|oklab|lab|lch)\([^)]*\)|#[0-9a-fA-F]{3,8}|[a-zA-Z]+)\s*(.*)$/.exec(p);
      if (!m) continue; // подсказка интерполяции «50%» — пропускаем
      const c = color(m[1]); if (!c) continue;
      const pos = m[2].trim() ? m[2].trim().split(/\s+/) : [];
      const conv = (v) => (v.endsWith('%') ? parseFloat(v) / 100 : v.endsWith('px') ? parseFloat(v) / L : v === '0' ? 0 : NaN);
      if (!pos.length) st.push({ c, p: NaN }); else pos.forEach((v) => st.push({ c, p: conv(v) }));
    }
    if (!st.length) return null;
    if (st.length === 1) st.push({ c: st[0].c, p: 1 });
    if (isNaN(st[0].p)) st[0].p = 0;
    if (isNaN(st[st.length - 1].p)) st[st.length - 1].p = 1;
    for (let i = 1; i < st.length; i++) if (isNaN(st[i].p)) {
      let j = i; while (isNaN(st[j].p)) j++;
      const a = st[i - 1].p, b = st[j].p;
      for (let k = i; k < j; k++) st[k].p = a + ((b - a) * (k - i + 1)) / (j - i + 1);
    }
    for (let i = 1; i < st.length; i++) if (st[i].p < st[i - 1].p) st[i].p = st[i - 1].p;
    // прозрачные точки: в CSS цвет интерполируется с учётом альфы, в Figma — нет; берём цвет соседа
    const out = [];
    st.forEach((s, i) => {
      if (s.c.a > 0.002) { out.push(s); return; }
      let prev = null, next = null;
      for (let k = i - 1; k >= 0; k--) if (st[k].c.a > 0.002) { prev = st[k]; break; }
      for (let k = i + 1; k < st.length; k++) if (st[k].c.a > 0.002) { next = st[k]; break; }
      if (prev && next && hex(prev.c) !== hex(next.c)) { out.push({ c: { ...prev.c, a: 0 }, p: s.p }); out.push({ c: { ...next.c, a: 0 }, p: s.p }); }
      else { const n = prev || next || s; out.push({ c: { ...n.c, a: 0 }, p: s.p }); }
    });
    return out.map((s) => ({ position: rnd(clamp01(s.p), 10000), color: { ...C3(s.c), a: rnd(s.c.a, 1000) } }));
  }

  const ANG = (v) => (v.endsWith('deg') ? parseFloat(v) : v.endsWith('turn') ? parseFloat(v) * 360 : v.endsWith('grad') ? parseFloat(v) * 0.9 : v.endsWith('rad') ? (parseFloat(v) * 180) / Math.PI : 180);
  function linear(args, w, h) {
    let ang = 180, i = 0; const a0 = args[0];
    if (/^-?[\d.]+(deg|turn|rad|grad)$/.test(a0)) { ang = ANG(a0); i = 1; }
    else if (/^to\s/.test(a0)) {
      i = 1; const t = a0.slice(3).trim().split(/\s+/).sort().join(' ');
      const diag = (Math.atan2(h, w) * 180) / Math.PI;
      ang = { top: 0, right: 90, bottom: 180, left: 270, 'right top': diag, 'bottom right': 180 - diag, 'bottom left': 180 + diag, 'left top': 360 - diag }[t] ?? 180;
    }
    const rad = (ang * Math.PI) / 180, sx = Math.sin(rad), sy = -Math.cos(rad);
    const L = Math.abs(w * sx) + Math.abs(h * sy) || 1;
    const stops = parseStops(args.slice(i), L); if (!stops) return null;
    const a = (w * sx) / L, b = (h * sy) / L, c = 0.5 - (a + b) / 2;
    const dd = (-w * sy) / L, e = (h * sx) / L, f = 0.5 - (dd + e) / 2;
    return { type: 'GRADIENT_LINEAR', gradientTransform: [[rnd(a, 1e4), rnd(b, 1e4), rnd(c, 1e4)], [rnd(dd, 1e4), rnd(e, 1e4), rnd(f, 1e4)]], gradientStops: stops };
  }
  function lenOf(v, ref) { if (!v) return NaN; if (v.endsWith('%')) return (parseFloat(v) / 100) * ref; if (v.endsWith('px')) return parseFloat(v); if (v === '0') return 0; return NaN; }
  function posPair(t, w, h) {
    const KX = { left: 0, center: 0.5, right: 1 }, KY = { top: 0, center: 0.5, bottom: 1 };
    let x = '50%', y = '50%';
    if (t.length === 1) { if (t[0] in KY && !(t[0] in KX)) y = t[0]; else x = t[0]; }
    else if (t.length >= 2) { x = t[0]; y = t[1]; if ((x === 'top' || x === 'bottom') || (y === 'left' || y === 'right')) [x, y] = [y, x]; }
    const cx = x in KX ? KX[x] * w : lenOf(x, w), cy = y in KY ? KY[y] * h : lenOf(y, h);
    return [isNaN(cx) ? w / 2 : cx, isNaN(cy) ? h / 2 : cy];
  }
  function radial(args, w, h) {
    let i = 0, shape = 'ellipse', size = 'farthest-corner', lens = [], cx = w / 2, cy = h / 2;
    const a0 = args[0];
    if (!COLOR_START.test(a0)) {
      i = 1;
      const [pre, at] = a0.split(/\bat\b/);
      if (at) [cx, cy] = posPair(at.trim().split(/\s+/), w, h);
      (pre || '').trim().split(/\s+/).filter(Boolean).forEach((t) => {
        if (t === 'circle' || t === 'ellipse') shape = t;
        else if (/^(closest|farthest)-(side|corner)$/.test(t)) size = t;
        else lens.push(t);
      });
      if (lens.length === 1) shape = 'circle';
    }
    let rx, ry;
    const dxs = [cx, w - cx].map(Math.abs), dys = [cy, h - cy].map(Math.abs);
    if (lens.length === 2) { rx = lenOf(lens[0], w); ry = lenOf(lens[1], h); }
    else if (lens.length === 1) { rx = ry = lenOf(lens[0], w); }
    else {
      const sideMin = size.startsWith('closest'), dx = sideMin ? Math.min(...dxs) : Math.max(...dxs), dy = sideMin ? Math.min(...dys) : Math.max(...dys);
      if (shape === 'circle') {
        rx = ry = size.endsWith('side') ? (sideMin ? Math.min(dx, dy) : Math.max(dx, dy)) : Math.hypot(dx, dy);
      } else if (size.endsWith('side')) { rx = dx; ry = dy; }
      else { rx = dx * Math.SQRT2; ry = dy * Math.SQRT2; }
    }
    if (!(rx > 0.5) || !(ry > 0.5)) return 'none';
    const stops = parseStops(args.slice(i), rx); if (!stops) return null;
    // видна ли вообще эта подсветка внутри прямоугольника
    let li = -1; stops.forEach((s, k) => { if (s.color.a > 0.004) li = k; });
    if (li < 0) return 'none';
    const last = li === stops.length - 1 ? 1e6 : stops[li + 1].position;
    const ex = rx * last, ey = ry * last;
    const nx = Math.min(Math.max(cx, 0), w), ny = Math.min(Math.max(cy, 0), h);
    if (ex <= 0 || ey <= 0 || ((nx - cx) / ex) ** 2 + ((ny - cy) / ey) ** 2 >= 1) return 'none';
    const tf = [[rnd(w / (2 * rx), 1e4), 0, rnd(0.5 - cx / (2 * rx), 1e4)], [0, rnd(h / (2 * ry), 1e4), rnd(0.5 - cy / (2 * ry), 1e4)]];
    return { type: 'GRADIENT_RADIAL', gradientTransform: tf, gradientStops: stops };
  }
  /* один слой background-image → краска Figma; null — не умеем (растр), 'none' — не видно */
  function gradientPaint(layer, w, h) {
    if (/^linear-gradient\(/.test(layer)) return linear(fnArgs(layer), w, h);
    if (/^radial-gradient\(/.test(layer)) return radial(fnArgs(layer), w, h);
    return null;
  }

  /* фон элемента: заливки, отдельные прямоугольники для слоёв-полосок, признак «сложный» и градиент текста */
  function backgrounds(cs, w, h) {
    const res = { fills: [], subs: [], complex: false, clipText: null };
    const imgs = cs.backgroundImage && cs.backgroundImage !== 'none' ? splitTop(cs.backgroundImage) : [];
    const sizes = splitTop(cs.backgroundSize), poss = splitTop(cs.backgroundPosition), reps = splitTop(cs.backgroundRepeat), clips = splitTop(cs.backgroundClip);
    const textClip = clips.some((c) => c === 'text');
    const bc = color(cs.backgroundColor);
    if (textClip) {
      if (imgs.length) res.clipText = imgs[0];
      else if (bc && bc.a > 0) res.clipText = cs.backgroundColor;
      return res;
    }
    if (bc && bc.a > 0.002) res.fills.push(solid(bc));
    for (let i = imgs.length - 1; i >= 0; i--) {
      const L = imgs[i];
      const sz = (sizes[i % sizes.length] || 'auto').trim(), ps = (poss[i % poss.length] || '0% 0%').trim(), rp = (reps[i % reps.length] || 'repeat').trim();
      let lw = w, lh = h, lx = 0, ly = 0;
      if (!/^(auto|auto auto|cover|contain|100% 100%)$/.test(sz)) {
        const t = sz.split(/\s+/);
        lw = t[0] === 'auto' ? w : lenOf(t[0], w); lh = !t[1] || t[1] === 'auto' ? h : lenOf(t[1], h);
        if (isNaN(lw) || isNaN(lh)) { res.complex = true; continue; }
        if (lw < 0.5 || lh < 0.5) continue;
        const pp = ps.split(/\s+/);
        const px0 = pp[0] || '0%', py0 = pp[1] || '0%';
        lx = px0.endsWith('%') ? ((w - lw) * parseFloat(px0)) / 100 : lenOf(px0, w) || 0;
        ly = py0.endsWith('%') ? ((h - lh) * parseFloat(py0)) / 100 : lenOf(py0, h) || 0;
      }
      const full = Math.abs(lw - w) < 0.6 && Math.abs(lh - h) < 0.6 && Math.abs(lx) < 0.6 && Math.abs(ly) < 0.6;
      if (/^repeating-|^url\(|^conic-|^image-set|^-webkit-/.test(L)) { res.complex = true; continue; }
      if (!full) {
        const covers = lx <= 0.5 && ly <= 0.5 && lx + lw >= w - 0.5 && ly + lh >= h - 0.5;
        if (!covers && !/no-repeat/.test(rp)) { res.complex = true; continue; }
        if (!covers) {
          const p = gradientPaint(L, lw, lh); if (p === 'none') continue; if (!p) { res.complex = true; continue; }
          res.subs.push({ x: lx, y: ly, w: lw, h: lh, fills: [p] }); continue;
        }
      }
      const p = gradientPaint(L, w, h); if (p === 'none') continue; if (!p) { res.complex = true; continue; }
      res.fills.push(p);
    }
    return res;
  }

  function shadows(s, inset) {
    if (!s || s === 'none') return [];
    return splitTop(s).map((x) => {
      const isIn = /\binset\b/.test(x); const cm = /(rgba?\([^)]*\)|#[0-9a-f]+|transparent)/i.exec(x);
      const c = color(cm ? cm[1] : 'rgba(0,0,0,.5)');
      const n = x.replace(cm ? cm[1] : '', '').replace('inset', '').trim().split(/\s+/).map(px);
      return { isIn, c, ox: n[0] || 0, oy: n[1] || 0, blur: n[2] || 0, spread: n[3] || 0 };
    }).filter((s0) => s0.c && s0.c.a > 0.004 && (inset === undefined || s0.isIn === inset));
  }
  const fxShadow = (s0) => ({ type: s0.isIn ? 'INNER_SHADOW' : 'DROP_SHADOW', color: { ...C3(s0.c), a: rnd(s0.c.a, 1000) }, offset: { x: rnd(s0.ox), y: rnd(s0.oy) }, radius: rnd(s0.blur), spread: rnd(s0.spread), visible: true, blendMode: 'NORMAL' });
  function filterFx(f) {
    const out = [];
    if (!f || f === 'none') return out;
    const re = /(drop-shadow|blur)\(((?:[^()]|\([^)]*\))*)\)/g; let m;
    while ((m = re.exec(f))) {
      if (m[1] === 'blur') { const r = px(m[2]); if (r > 0) out.push({ type: 'LAYER_BLUR', radius: rnd(r * 2), visible: true }); }
      else { const sh = shadows(m[2]); if (sh[0]) out.push(fxShadow(sh[0])); }
    }
    return out;
  }
  const BLEND = { multiply: 'MULTIPLY', screen: 'SCREEN', overlay: 'OVERLAY', darken: 'DARKEN', lighten: 'LIGHTEN', 'color-dodge': 'COLOR_DODGE', 'color-burn': 'COLOR_BURN', 'hard-light': 'HARD_LIGHT', 'soft-light': 'SOFT_LIGHT', difference: 'DIFFERENCE', exclusion: 'EXCLUSION', hue: 'HUE', saturation: 'SATURATION', color: 'COLOR', luminosity: 'LUMINOSITY', 'plus-lighter': 'LINEAR_DODGE' };

  /* ---------------- видимое оформление элемента ---------------- */
  function visuals(el, cs, b) {
    const v = { fills: [], strokes: [], sw: 0, r: 0, fx: [], subs: [], blend: null, own: false };
    const bg = backgrounds(cs, b.w, b.h);
    v.fills = bg.fills; v.subs = bg.subs; if (bg.complex) v.own = true;
    v.clipText = bg.clipText;
    // кольцо-рамка через mask-composite (стеклянные карточки): фон становится обводкой
    const mi = cs.maskImage || cs.webkitMaskImage || 'none';
    const mc = (cs.maskComposite || '') + ' ' + (cs.webkitMaskComposite || '');
    const ring = mi !== 'none' && splitTop(mi).length === 2 && /exclude|xor/.test(mc) && px(cs.paddingTop) > 0;
    if (ring) { v.strokes = v.fills.filter((f) => f.type !== 'GRADIENT_RADIAL'); v.fills = []; v.sw = px(cs.paddingTop); v.ring = true; v.subs = []; }
    else if (mi !== 'none') v.mask = true;
    // рамки
    const sides = ['Top', 'Right', 'Bottom', 'Left'].map((s) => {
      const st = cs['border' + s + 'Style'], wd = st === 'none' || st === 'hidden' ? 0 : px(cs['border' + s + 'Width']);
      return { w: wd, c: color(cs['border' + s + 'Color']), st };
    });
    const vis = sides.filter((s) => s.w > 0 && s.c && s.c.a > 0.004);
    const bis = cs.borderImageSource;
    if (bis && bis !== 'none' && sides.some((s) => s.w > 0)) {
      const p = gradientPaint(bis, b.w, b.h);
      if (p && p !== 'none') { v.strokes = [p]; v.sw = sides.map((s) => s.w); }
    } else if (vis.length && !ring) {
      v.strokes = [solid(vis[0].c)];
      const ws = sides.map((s) => (s.c && s.c.a > 0.004 ? s.w : 0));
      v.sw = ws.every((x) => x === ws[0]) ? ws[0] : ws;
      if (/dashed|dotted/.test(vis[0].st)) v.dash = vis[0].st === 'dotted' ? [1, 2] : [4, 4];
    }
    // скругления
    const rr = ['TopLeft', 'TopRight', 'BottomRight', 'BottomLeft'].map((k) => {
      const t = (cs['border' + k + 'Radius'] || '0').split(/\s+/)[0];
      return t.endsWith('%') ? (parseFloat(t) / 100) * Math.min(b.w, b.h) : px(t);
    }).map((x) => rnd(Math.min(x, Math.min(b.w, b.h) / 2 + 0.01)));
    v.r = rr.every((x) => x === rr[0]) ? rr[0] : rr;
    // тени: inset 0 0 0 Npx — это рамка
    shadows(cs.boxShadow).forEach((s0) => {
      if (s0.isIn && !s0.ox && !s0.oy && !s0.blur && s0.spread > 0 && !v.strokes.length) { v.strokes = [solid(s0.c)]; v.sw = s0.spread; return; }
      v.fx.push(fxShadow(s0));
    });
    v.fx.push(...filterFx(cs.filter));
    const bf = cs.backdropFilter || cs.webkitBackdropFilter;
    if (bf && bf !== 'none') { const m = /blur\(([^)]*)\)/.exec(bf); if (m && px(m[1]) > 0) v.fx.push({ type: 'BACKGROUND_BLUR', radius: rnd(px(m[1]) * 2), visible: true }); }
    if (cs.mixBlendMode && cs.mixBlendMode !== 'normal') v.blend = BLEND[cs.mixBlendMode] || null;
    v.has = !!(v.fills.length || v.strokes.length || v.fx.length || v.subs.length || v.own);
    return v;
  }

  /* ---------------- что растрируем ---------------- */
  const FORCE_RASTER = '.hlogo, canvas, video, iframe, [data-fx-raster]';
  function matrixOf(t) {
    if (!t || t === 'none') return null;
    const m = /matrix(3d)?\(([^)]*)\)/.exec(t); if (!m) return null;
    const v = m[2].split(',').map(Number);
    return m[1] ? { a: v[0], b: v[1], c: v[4], d: v[5], is3d: !(v[2] === 0 && v[3] === 0 && v[6] === 0 && v[7] === 0 && v[8] === 0 && v[9] === 0 && v[10] === 1 && v[11] === 0) } : { a: v[0], b: v[1], c: v[2], d: v[3] };
  }
  function clipPathState(cp, b) {
    if (!cp || cp === 'none') return 'ok';
    let m = /^inset\(([^)]*?)(?:\s+round\s[^)]*)?\)$/.exec(cp);
    if (m) {
      const t = m[1].trim().split(/\s+/); const [T, Rr, B, Lf] = [t[0], t[1] ?? t[0], t[2] ?? t[0], t[3] ?? t[1] ?? t[0]];
      const v = [lenOf(T, b.h), lenOf(Rr, b.w), lenOf(B, b.h), lenOf(Lf, b.w)];
      if (v.some(isNaN)) return 'raster';
      if (v[0] + v[2] >= b.h - 0.5 || v[1] + v[3] >= b.w - 0.5) return 'hidden';
      return v.every((x) => x <= 0.5) ? 'ok' : 'raster';
    }
    m = /^circle\(\s*([\d.]+)%/.exec(cp);
    if (m) return +m[1] >= 100 ? 'ok' : +m[1] <= 0 ? 'hidden' : 'raster';
    m = /^circle\(\s*([\d.]+)px/.exec(cp);
    if (m) return +m[1] >= Math.hypot(b.w, b.h) ? 'ok' : +m[1] <= 0 ? 'hidden' : 'raster';
    return 'raster';
  }
  function rasterReason(el, cs, b) {
    if (el.matches(FORCE_RASTER)) return 'scene';
    const mx = matrixOf(cs.transform);
    if (mx && (mx.is3d || Math.abs(mx.b) > 0.01 || Math.abs(mx.c) > 0.01 || Math.abs(mx.a - 1) > 0.01 || Math.abs(mx.d - 1) > 0.01)) return 'transform';
    if (cs.writingMode && cs.writingMode !== 'horizontal-tb') return 'writing-mode';
    const cp = clipPathState(cs.clipPath, b); if (cp === 'raster') return 'clip-path';
    if (cs.perspective && cs.perspective !== 'none' && el.children.length) return 'perspective';
    const mi = cs.maskImage || cs.webkitMaskImage;
    if (mi && mi !== 'none') {
      const mc = (cs.maskComposite || '') + ' ' + (cs.webkitMaskComposite || '');
      if (!(splitTop(mi).length === 2 && /exclude|xor/.test(mc))) return 'mask';
    }
    if (cs.filter && cs.filter !== 'none' && /(brightness|contrast|saturate|grayscale|hue-rotate|invert|sepia|url)\(/.test(cs.filter)) return 'filter';
    return null;
  }

  /* ---------------- SVG ---------------- */
  const SVG_PROPS = ['fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-linecap', 'stroke-linejoin', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-miterlimit', 'clip-rule'];
  const SVG_NONINH = ['opacity', 'stop-color', 'stop-opacity'];
  const SVG_DEF = { 'fill-opacity': '1', 'stroke-opacity': '1', 'fill-rule': 'nonzero', 'clip-rule': 'nonzero', 'stroke-linecap': 'butt', 'stroke-linejoin': 'miter', 'stroke-dasharray': 'none', 'stroke-dashoffset': '0px', 'stroke-miterlimit': '4', opacity: '1', 'stop-opacity': '1' };
  const SHAPES = new Set(['path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'ellipse']);
  function svgComplex(svg, cs, b) {
    const all = svg.querySelectorAll('*');
    if (svg.querySelector('text, foreignObject, image, mask, pattern, filter, [filter], feGaussianBlur')) return 'svg-content';
    let n = 0;
    for (const e of all) {
      if (e.tagName === 'use') { const r = refEl(e); n += r ? r.querySelectorAll('*').length + 1 : 1; } else n++;
      const c = CS(e);
      if (c.display === 'none') continue;
      if (c.filter && c.filter !== 'none') return 'svg-filter';
      if (c.mixBlendMode && c.mixBlendMode !== 'normal') return 'svg-blend';
      const m = matrixOf(c.transform); if (m && m.is3d) return 'svg-3d';
    }
    if (cs.filter && cs.filter !== 'none' && /(brightness|contrast|saturate|grayscale|hue-rotate|invert|sepia|url)\(/.test(cs.filter)) return 'svg-filter';
    if (n > 220) return 'svg-big';
    if (b.w * b.h > 380 * 380 && n > 24) return 'svg-scene';
    return null;
  }
  function refEl(use) {
    const h = use.getAttribute('href') || use.getAttribute('xlink:href') || '';
    return h.startsWith('#') ? d.getElementById(h.slice(1)) : null;
  }
  const urlRef = (v) => v.replace(/url\(\s*"?[^#")]*#([^")]+)"?\s*\)/g, 'url(#$1)');
  function colorAttr(node, name, val, opName) {
    if (/^url\(/.test(val) || val === 'none') { node.setAttribute(name, val); return; }
    const c = color(val); if (!c) return;
    node.setAttribute(name, hex(c));
    if (c.a < 0.999) {
      const cur = node.getAttribute(opName); node.setAttribute(opName, String(rnd((cur ? +cur : 1) * c.a, 1000)));
    }
  }
  function inlineSvgStyle(orig, node, parentCs, isRoot) {
    const c = CS(orig);
    if (c.display === 'none' || c.visibility === 'hidden') return false;
    for (const p of SVG_PROPS) {
      let val = c.getPropertyValue(p); if (!val) continue;
      if (!isRoot && parentCs && parentCs.getPropertyValue(p) === val) continue;
      if (isRoot && SVG_DEF[p] === val) continue;
      val = urlRef(val);
      if (p === 'fill' || p === 'stroke') colorAttr(node, p, val, p + '-opacity');
      else if (p === 'stroke-width' || p === 'stroke-dashoffset') node.setAttribute(p, String(px(val)));
      else if (p === 'stroke-dasharray') node.setAttribute(p, val === 'none' ? 'none' : val.split(/[\s,]+/).map(px).join(' '));
      else node.setAttribute(p, val);
    }
    for (const p of SVG_NONINH) {
      const val = c.getPropertyValue(p); if (!val || SVG_DEF[p] === val) continue;
      if (p === 'stop-color') colorAttr(node, 'stop-color', val, 'stop-opacity');
      else if (p === 'stop-opacity') { const cur = node.getAttribute('stop-opacity'); node.setAttribute(p, String(rnd((cur ? +cur : 1) * +val, 1000))); }
      else if (p === 'opacity' && +val < 0.999) node.setAttribute('opacity', String(rnd(+val, 1000)));
    }
    if (!isRoot) {
      const m = matrixOf(c.transform);
      if (m || c.transform === 'none') {
        if (c.transform === 'none') node.removeAttribute('transform');
        else {
          const mm = /matrix\(([^)]*)\)/.exec(c.transform); const o = c.transformOrigin.split(/\s+/).map(px);
          let ox = o[0] || 0, oy = o[1] || 0;
          if (c.transformBox === 'fill-box' && orig.getBBox) { try { const bb = orig.getBBox(); ox += bb.x; oy += bb.y; } catch (e) { /* нет bbox */ } }
          if (mm) node.setAttribute('transform', `translate(${rnd(ox)} ${rnd(oy)}) matrix(${mm[1].split(',').map((x) => rnd(+x, 1e4)).join(' ')}) translate(${rnd(-ox)} ${rnd(-oy)})`);
        }
      }
    }
    // pathLength: штрихи в долях длины → в единицах
    const pl = orig.getAttribute && orig.getAttribute('pathLength');
    if (pl && orig.getTotalLength && node.hasAttribute('stroke-dasharray') || (pl && orig.getTotalLength && c.strokeDasharray !== 'none')) {
      let L = 0; try { L = orig.getTotalLength(); } catch (e) { L = 0; }
      const k = L / (+pl || 1);
      const da = c.strokeDasharray === 'none' ? null : c.strokeDasharray.split(/[\s,]+/).map(px);
      const off = px(c.strokeDashoffset);
      if (da && k > 0) {
        if (da.length === 1 && da[0] >= +pl - 1e-6) {
          if (Math.abs(off) < 1e-3) { node.setAttribute('stroke-dasharray', 'none'); node.removeAttribute('stroke-dashoffset'); }
          else if (Math.abs(off) >= +pl - 1e-3) return false; // линия ещё «не нарисована»
          else { node.setAttribute('stroke-dasharray', `${rnd(da[0] * k)} ${rnd(da[0] * k)}`); node.setAttribute('stroke-dashoffset', String(rnd(off * k))); }
        } else { node.setAttribute('stroke-dasharray', da.map((x) => rnd(x * k)).join(' ')); node.setAttribute('stroke-dashoffset', String(rnd(off * k))); }
      }
    }
    if (node.removeAttribute) node.removeAttribute('pathLength');
    return true;
  }
  function svgString(svg, b) {
    const clone = svg.cloneNode(true);
    const oAll = [svg, ...svg.querySelectorAll('*')], cAll = [clone, ...clone.querySelectorAll('*')];
    const remove = [];
    for (let i = 0; i < oAll.length; i++) {
      const o = oAll[i], c = cAll[i];
      if (/^(title|desc|script|style|symbol)$/i.test(o.tagName) && i > 0) { remove.push(c); continue; }
      const pcs = i === 0 ? null : CS(o.parentElement || svg);
      if (!inlineSvgStyle(o, c, pcs, i === 0)) { remove.push(c); continue; }
      if (o.tagName === 'use') {
        const ref = refEl(o);
        const g = d.createElementNS('http://www.w3.org/2000/svg', 'g');
        for (const a of c.attributes) if (!/^(href|xlink:href|x|y|width|height|class|style)$/.test(a.name)) g.setAttribute(a.name, a.value);
        if (ref) {
          const x = px(o.getAttribute('x')), y = px(o.getAttribute('y'));
          let tf = `translate(${x} ${y})`;
          const vb = ref.getAttribute('viewBox');
          if (vb) {
            const [vx, vy, vw, vh] = vb.split(/[\s,]+/).map(Number);
            const vpw = o.getAttribute('width') ? lenOf(o.getAttribute('width'), b.w) : (svg.viewBox && svg.viewBox.baseVal && svg.viewBox.baseVal.width) || b.w;
            const vph = o.getAttribute('height') ? lenOf(o.getAttribute('height'), b.h) : (svg.viewBox && svg.viewBox.baseVal && svg.viewBox.baseVal.height) || b.h;
            const s = Math.min(vpw / vw, vph / vh);
            tf += ` translate(${rnd((vpw - vw * s) / 2 - vx * s, 1e3)} ${rnd((vph - vh * s) / 2 - vy * s, 1e3)}) scale(${rnd(s, 1e4)})`;
          }
          const prev = g.getAttribute('transform'); g.setAttribute('transform', (prev ? prev + ' ' : '') + tf);
          if (ref.tagName === 'symbol') for (const k of ref.childNodes) g.appendChild(k.cloneNode(true)); else g.appendChild(ref.cloneNode(true));
          g.querySelectorAll('[id]').forEach((e) => e.removeAttribute('id'));
        }
        c.replaceWith(g); cAll[i] = g;
      }
    }
    remove.forEach((c) => c.remove());
    // ссылки url(#id) на внешние defs
    const ser0 = new XMLSerializer().serializeToString(clone);
    const ids = new Set(); ser0.replace(/url\(#([^)]+)\)/g, (_, id) => ids.add(id));
    const missing = [...ids].filter((id) => !clone.querySelector('#' + CSS.escape(id)) && d.getElementById(id));
    if (missing.length) {
      const defs = d.createElementNS('http://www.w3.org/2000/svg', 'defs');
      missing.forEach((id) => defs.appendChild(d.getElementById(id).cloneNode(true)));
      clone.insertBefore(defs, clone.firstChild);
    }
    for (const e of [clone, ...clone.querySelectorAll('*')]) {
      for (const a of [...e.attributes]) if (/^(class|style|data-|aria-|focusable|tabindex|role)/.test(a.name)) e.removeAttribute(a.name);
    }
    clone.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
    clone.removeAttribute('xmlns:xlink');
    clone.setAttribute('width', String(rnd(b.w)));
    clone.setAttribute('height', String(rnd(b.h)));
    if (!clone.getAttribute('viewBox')) clone.setAttribute('viewBox', `0 0 ${rnd(b.w)} ${rnd(b.h)}`);
    let s = new XMLSerializer().serializeToString(clone);
    s = s.replace(/ xmlns:xlink="[^"]*"/g, '').replace(/xlink:href/g, 'href').replace(/\s{2,}/g, ' ').replace(/>\s+</g, '><');
    return s;
  }

  /* ---------------- текст ---------------- */
  const WS = /^[ \t\n\r\f]+$/;
  function cleanText(s) { return s.replace(/‑/g, '-').replace(/[­​‌‍﻿]/g, ''); }
  function runStyle(el, blockOp) {
    const cs = CS(el);
    let op = blockOp;
    for (let a = el; a && a !== null; a = a.parentElement) { if (a.__fxBlock) break; const o = parseFloat(CS(a).opacity); if (o < 1) op *= o; }
    if (CS(el).visibility !== 'visible') return null;
    const fam = (cs.fontFamily.split(',')[0] || '').replace(/["']/g, '').trim();
    const z = px(cs.fontSize);
    const lh = cs.lineHeight === 'normal' ? z * 1.2 : px(cs.lineHeight);
    const ls = cs.letterSpacing === 'normal' ? 0 : px(cs.letterSpacing);
    let paint = null;
    const tf = color(cs.webkitTextFillColor || cs.color) || { r: 1, g: 1, b: 1, a: 1 };
    if (tf.a < 0.01) {
      // ищем градиент, обрезанный по тексту, у самого элемента или у строчных предков
      for (let a = el; a; a = a.parentElement) {
        const acs = CS(a);
        if (/text/.test(acs.backgroundClip || '') || /text/.test(acs.webkitBackgroundClip || '')) {
          const imgs = acs.backgroundImage !== 'none' ? splitTop(acs.backgroundImage) : [];
          if (imgs.length) { paint = { grad: imgs[imgs.length > 1 ? 0 : 0], op }; markClipText(a); }
          else if (color(acs.backgroundColor)?.a > 0) paint = { solid: color(acs.backgroundColor), op };
          break;
        }
        if (a.__fxBlock) break;
      }
      if (!paint) return null;
    } else paint = { solid: tf, op };
    const tt = cs.textTransform, tdl = cs.textDecorationLine || '';
    return {
      f: fam, w: +cs.fontWeight || 400, z: rnd(z), lh: rnd(lh), ls: rnd(ls), p: paint,
      tc: tt === 'uppercase' ? 'UPPER' : tt === 'lowercase' ? 'LOWER' : tt === 'capitalize' ? 'TITLE' : null,
      td: /underline/.test(tdl) ? 'UNDERLINE' : /line-through/.test(tdl) ? 'STRIKETHROUGH' : null,
      ts: cs.textShadow && cs.textShadow !== 'none' ? cs.textShadow : null,
    };
  }
  const markClipText = (a) => a.setAttribute('data-fxct', '');
  const styleKey = (s) => JSON.stringify([s.f, s.w, s.z, s.lh, s.ls, s.tc, s.td, s.p.grad || '', s.p.solid ? hex(s.p.solid) + s.p.solid.a.toFixed(3) : '', rnd(s.p.op, 1000)]);

  // токены строки: слова с прямоугольниками
  function tokensOf(textNode, styleEl, blockOp, clip, out) {
    const st = runStyle(styleEl, blockOp);
    const pcs = CS(styleEl), ws = pcs.whiteSpace;
    const keepNl = /pre/.test(ws);
    const data = textNode.data; const rg = d.createRange();
    const re = keepNl ? /(\n)|([ \t\r\f]+)|([^ \t\n\r\f]+)/g : /([ \t\n\r\f]+)|([^ \t\n\r\f]+)/g;
    let m;
    while ((m = re.exec(data))) {
      if (keepNl) { if (m[1]) { out.push({ br: true }); continue; } if (m[2]) { out.push({ sp: true }); continue; } }
      else if (m[1]) { out.push({ sp: true }); continue; }
      const word = keepNl ? m[3] : m[2]; const start = m.index;
      if (!st) continue;
      rg.setStart(textNode, start); rg.setEnd(textNode, start + word.length);
      const rects = [...rg.getClientRects()].filter((r) => r.width > 0 || r.height > 0);
      if (!rects.length) continue;
      const tops = new Set(rects.map((r) => Math.round(r.top + r.height / 2)));
      if (rects.length > 1 && tops.size > 1) {
        // слово перенесено (длинное) — меряем по символам
        let cur = null;
        for (let i = 0; i < word.length; i++) {
          rg.setStart(textNode, start + i); rg.setEnd(textNode, start + i + 1);
          const r = rg.getBoundingClientRect(); if (!r.width && !r.height) continue;
          const cy = r.top + r.height / 2;
          if (cur && Math.abs(cy - cur.cy) < r.height / 2) { cur.s += word[i]; cur.r = Math.max(cur.r, r.right); cur.t = Math.min(cur.t, r.top); cur.b = Math.max(cur.b, r.bottom); }
          else { if (cur) { if (word[i - 1] === '\u00ad') cur.s += '-'; out.push(cur); } cur = { s: word[i], l: r.left, r: r.right, t: r.top, b: r.bottom, cy, st }; }
        }
        if (cur) out.push(cur);
        continue;
      }
      const l = Math.min(...rects.map((r) => r.left)), r = Math.max(...rects.map((r0) => r0.right));
      const t = Math.min(...rects.map((r0) => r0.top)), b = Math.max(...rects.map((r0) => r0.bottom));
      out.push({ s: word, l, r, t, b, cy: (t + b) / 2, st });
    }
    // видимость по обрезке
    return out;
  }

  function textNodes(items, block, bcs, ctx) {
    const toks = [];
    for (const it of items) {
      if (it.br) { toks.push({ br: true }); continue; }
      tokensOf(it.node, it.styleEl, 1, ctx.clip, toks);
    }
    // выбрасываем то, что обрезано контейнером
    const sy = scrollY, sx = scrollX;
    const vis = (t) => t.r + sx > ctx.clip.x0 + 0.5 && t.l + sx < ctx.clip.x1 - 0.5 && t.b + sy > ctx.clip.y0 + 0.5 && t.t + sy < ctx.clip.y1 - 0.5;
    // строки
    const lines = []; let cur = null, pendSp = false, prevR = -1e9;
    for (const t of toks) {
      if (t.sp) { pendSp = true; continue; }
      if (t.br) { if (cur) cur.brk = true; cur = null; pendSp = false; continue; }
      if (!vis(t)) { pendSp = false; continue; }
      const lhm = Math.max(t.st.lh, cur ? cur.lh : 0);
      const nl = !cur || cur.brk || t.cy - cur.cy > lhm * 0.5 || (t.l < prevR - 2 && t.cy - cur.cy > 2);
      if (nl) { cur = { toks: [], cy: t.cy, lh: t.st.lh, l: t.l, r: t.r }; lines.push(cur); pendSp = false; }
      t.sp = pendSp && cur.toks.length > 0; pendSp = false;
      cur.toks.push(t); cur.l = Math.min(cur.l, t.l); cur.r = Math.max(cur.r, t.r); cur.lh = Math.max(cur.lh, t.st.lh);
      prevR = t.r;
    }
    if (!lines.length) return [];
    const al = /center/.test(bcs.textAlign) ? 'CENTER' : /right|end/.test(bcs.textAlign) ? 'RIGHT' : 'LEFT';
    // первая строка с отступом (после строчного блока) — отдельным узлом
    const groups = [];
    if (al === 'LEFT' && lines.length > 1) {
      const restL = Math.min(...lines.slice(1).map((l) => l.l));
      if (lines[0].l > restL + 3) { groups.push([lines[0]]); groups.push(lines.slice(1)); } else groups.push(lines);
    } else groups.push(lines);
    return groups.map((ls) => buildText(ls, al, block, bcs));
  }

  function buildText(lines, al, block, bcs) {
    let s = '', runs = [], cur = null;
    const push = (txt, st) => {
      const k = styleKey(st);
      if (cur && cur.k === k) { cur.j += txt.length; }
      else { cur = { k, i: s.length, j: s.length + txt.length, st }; runs.push(cur); }
      s += txt;
    };
    lines.forEach((ln, li) => {
      if (li > 0) push('\n', ln.toks[0].st);
      ln.toks.forEach((t, ti) => { if (ti > 0 && t.sp) push(' ', t.st); push(cleanText(t.s), t.st); });
    });
    const sx = scrollX, sy = scrollY;
    const x0 = Math.min(...lines.map((l) => l.l)) + sx, x1 = Math.max(...lines.map((l) => l.r)) + sx;
    const top = lines[0].cy - lines[0].lh / 2 + sy;
    const hgt = lines.reduce((a, l) => a + l.lh, 0);
    const w = Math.max(1, x1 - x0);
    const node = { t: 'T', x: x0, y: top, w, h: hgt, s, al, runs: [], el: block };
    runs.forEach((r) => {
      const st = r.st; let c;
      if (st.p.grad) {
        const g = gradientPaint(st.p.grad, w, hgt);
        c = g && g !== 'none' ? g : solid({ r: 0.706, g: 0.941, b: 0.416, a: 1 }, st.p.op);
        if (c.type !== 'SOLID' && st.p.op < 1) c.opacity = rnd(st.p.op, 1000);
      } else c = solid(st.p.solid, st.p.op);
      const o = { i: r.i, j: r.j, f: st.f, w: st.w, z: st.z, lh: st.lh, ls: st.ls, c };
      if (st.tc) o.tc = st.tc; if (st.td) o.td = st.td;
      node.runs.push(o);
    });
    const ts = runs.find((r) => r.st.ts);
    if (ts) { const sh = shadows(ts.st.ts); if (sh.length) node.fx = sh.slice(0, 2).map((x) => ({ ...fxShadow({ ...x, isIn: false }), spread: 0 })); }
    return node;
  }

  /* ---------------- обход ---------------- */
  let nodesAll = [], rasters = [], fixedQ = [], stats = {};
  const inter = (a, b) => ({ x0: Math.max(a.x0, b.x0), y0: Math.max(a.y0, b.y0), x1: Math.min(a.x1, b.x1), y1: Math.min(a.y1, b.y1) });
  const meets = (b, c) => b.x + b.w > c.x0 + 0.1 && b.x < c.x1 - 0.1 && b.y + b.h > c.y0 + 0.1 && b.y < c.y1 - 0.1;
  const boxOf = (el) => { const r = el.getBoundingClientRect(); return { x: r.left + scrollX, y: r.top + scrollY, w: r.width, h: r.height }; };
  const nameOf = (el) => {
    const c = typeof el.className === 'string' ? el.className.trim().split(/\s+/).filter((x) => x && !/^(on|is-\w+)$/.test(x)).slice(0, 2).join('.') : '';
    return el.tagName.toLowerCase() + (c ? '.' + c : '') + (el.id ? '#' + el.id : '');
  };
  function zKey(el, cs) {
    const pos = cs.position !== 'static';
    const p = el.parentElement ? CS(el.parentElement).display : '';
    const flexItem = /flex|grid/.test(p);
    const z = cs.zIndex === 'auto' ? null : parseInt(cs.zIndex, 10);
    if (z !== null && (pos || flexItem)) return z < 0 ? z - 10 : 1 + z;
    if (pos) return 1;
    if (parseFloat(cs.opacity) < 1 || cs.transform !== 'none' || cs.filter !== 'none') return 1;
    return 0;
  }
  const isSC = (el, cs) => (cs.position !== 'static' && cs.zIndex !== 'auto') || parseFloat(cs.opacity) < 1 || cs.transform !== 'none' || cs.filter !== 'none' || cs.isolation === 'isolate' || (cs.mixBlendMode && cs.mixBlendMode !== 'normal') || cs.position === 'fixed' || cs.position === 'sticky' || (cs.zIndex !== 'auto' && /flex|grid/.test(el.parentElement ? CS(el.parentElement).display : ''));
  const sortKids = (k) => k.map((n, i) => [n, i]).sort((a, b) => a[0].k - b[0].k || a[1] - b[1]).map((x) => x[0]);

  function mkRaster(el, b0, ctx, why, kind = 'subtree') {
    let b = b0;
    if (kind === 'subtree' && CS(el).overflow === 'visible') {
      // потомки, вылезающие за рамку (подписи под сценой и т. п.)
      let x0 = b.x, y0 = b.y, x1 = b.x + b.w, y1 = b.y + b.h;
      for (const e of el.querySelectorAll('*')) {
        const r = e.getBoundingClientRect(); if (r.width < 1 || r.height < 1) continue;
        const ec = CS(e); if (ec.visibility !== 'visible' || ec.display === 'none') continue;
        x0 = Math.min(x0, r.left + scrollX); y0 = Math.min(y0, r.top + scrollY); x1 = Math.max(x1, r.right + scrollX); y1 = Math.max(y1, r.bottom + scrollY);
      }
      b = { x: x0, y: y0, w: x1 - x0, h: y1 - y0 };
    }
    const c = inter(ctx.clip, { x0: 0, y0: ctx.y0 ?? -1e9, x1: VW(), y1: ctx.y1 ?? 1e9 });
    const x0 = Math.max(Math.floor(b.x), Math.floor(c.x0)), y0 = Math.max(Math.floor(b.y), Math.floor(c.y0));
    const x1 = Math.min(Math.ceil(b.x + b.w), Math.ceil(c.x1)), y1 = Math.min(Math.ceil(b.y + b.h), Math.ceil(c.y1));
    if (x1 - x0 < 1 || y1 - y0 < 1) return null;
    const id = rasters.length;
    const node = { t: 'I', n: nameOf(el) + ' (растр)', x: x0, y: y0, w: x1 - x0, h: y1 - y0, rid: id, el, why };
    rasters.push({ id, el, node, kind, why, clip: { x: x0, y: y0, w: x1 - x0, h: y1 - y0 } });
    stats[why] = (stats[why] || 0) + 1;
    return node;
  }

  function mkSvg(el, cs, b, ctx, key, op) {
    const why = svgComplex(el, cs, b);
    if (why) { const n = mkRaster(el, b, ctx, why); if (n) { n.k = key; if (op < 1) n.o = rnd(op, 1000); } return n ? [n] : []; }
    let svg;
    try { svg = svgString(el, b); } catch (e) { const n = mkRaster(el, b, ctx, 'svg-error'); return n ? [n] : []; }
    const node = { t: 'S', n: nameOf(el), x: b.x, y: b.y, w: b.w, h: b.h, svg, k: key, el };
    if (op < 1) node.o = rnd(op, 1000);
    if (cs.overflow === 'visible') node.ov = true;
    const fx = filterFx(cs.filter); if (fx.length) node.fx = fx;
    return [node];
  }

  function mkImg(el, cs, b, ctx, key, op) {
    const src = el.currentSrc || el.src || '';
    if (/\.svg(\?|#|$)/i.test(src)) {
      try {
        const x = new XMLHttpRequest(); x.open('GET', src, false); x.send();
        if (x.status < 300 && x.responseText.includes('<svg')) {
          const doc = new DOMParser().parseFromString(x.responseText, 'image/svg+xml'); const s = doc.documentElement;
          s.setAttribute('width', String(rnd(b.w))); s.setAttribute('height', String(rnd(b.h)));
          const node = { t: 'S', n: 'img ' + src.split('/').pop(), x: b.x, y: b.y, w: b.w, h: b.h, svg: new XMLSerializer().serializeToString(s).replace(/>\s+</g, '><'), k: key, el };
          if (op < 1) node.o = rnd(op, 1000);
          return [node];
        }
      } catch (e) { /* растр */ }
    }
    const n = mkRaster(el, b, ctx, 'img'); if (n) { n.k = key; if (op < 1) n.o = rnd(op, 1000); }
    return n ? [n] : [];
  }

  function mkInput(el, cs, b, ctx, key, op) {
    const v = visuals(el, cs, b); const out = [];
    const base = { n: nameOf(el), x: b.x, y: b.y, w: b.w, h: b.h, k: key, el };
    if (v.has) out.push(Object.assign({ t: 'R' }, base, pickVis(v)));
    let txt = '', st = cs;
    if (el.tagName === 'SELECT') txt = el.options[el.selectedIndex]?.text || '';
    else if (!/checkbox|radio|range|color|file|hidden/.test(el.type || '')) {
      txt = el.value || '';
      if (!txt && el.placeholder && el.placeholder.trim()) { txt = el.placeholder; st = getComputedStyle(el, '::placeholder'); }
    }
    if (txt) {
      const z = px(cs.fontSize), lh = cs.lineHeight === 'normal' ? z * 1.2 : px(cs.lineHeight);
      const x = b.x + px(cs.borderLeftWidth) + px(cs.paddingLeft);
      const ct = b.y + px(cs.borderTopWidth) + px(cs.paddingTop), ch = b.h - px(cs.borderTopWidth) - px(cs.borderBottomWidth) - px(cs.paddingTop) - px(cs.paddingBottom);
      const y = el.tagName === 'TEXTAREA' ? ct : ct + (ch - lh) / 2;
      const c = color(st.color) || { r: 1, g: 1, b: 1, a: 1 };
      out.push({ t: 'T', x, y, w: b.w - (x - b.x) - px(cs.paddingRight), h: lh, s: cleanText(txt), al: 'LEFT', k: key, el,
        runs: [{ i: 0, j: txt.length, f: (cs.fontFamily.split(',')[0] || '').replace(/["']/g, '').trim(), w: +cs.fontWeight || 400, z: rnd(z), lh: rnd(lh), ls: 0, c: solid(c) }] });
    }
    if (op < 1) out.forEach((n) => { n.o = rnd((n.o ?? 1) * op, 1000); });
    return out;
  }

  function pickVis(v) {
    const o = {};
    if (v.fills.length) o.fills = v.fills;
    if (v.strokes.length) { o.strokes = v.strokes; o.sw = v.sw; if (v.dash) o.dash = v.dash; }
    if (v.r && (Array.isArray(v.r) ? v.r.some((x) => x > 0) : v.r > 0)) o.r = v.r;
    if (v.fx.length) o.fx = v.fx;
    if (v.blend) o.blend = v.blend;
    return o;
  }

  const STRUCT = /^(SECTION|HEADER|FOOTER|NAV|ARTICLE|ASIDE|FORM|DIALOG)$/;

  function walkEl(el, ctx) {
    if (el.nodeType !== 1 || el.matches(SKIP)) return [];
    const cs = CS(el);
    if (cs.display === 'none') return [];
    if (cs.display === 'contents') return flow(el, cs, ctx, true);
    if (cs.visibility !== 'visible') return [];
    const op = parseFloat(cs.opacity); if (op < 0.01) return [];
    if (cs.position === 'fixed' && !ctx.fixed) { fixedQ.push(el); return []; }
    const b = boxOf(el);
    const zero = b.w < 0.5 || b.h < 0.5;
    if (!zero && !meets(b, ctx.clip)) return [];
    if (ctx.y1 !== undefined && !zero && (b.y > ctx.y1 || b.y + b.h < ctx.y0)) return [];
    const tag = el.tagName;
    const key = zKey(el, cs);
    const eop = op * ctx.op;
    if (zero && (cs.overflow !== 'visible' || REPLACED.has(tag))) return [];
    if (clipPathState(cs.clipPath, b) === 'hidden') return [];
    if (!zero) {
      const why = rasterReason(el, cs, b);
      if (why) { const n = mkRaster(el, b, ctx, why); if (!n) return []; n.k = key; if (eop < 1) n.o = rnd(eop, 1000); return [n]; }
    }
    if (tag === 'svg' || el instanceof SVGElement) return zero ? [] : mkSvg(el, cs, b, ctx, key, eop);
    if (tag === 'IMG') return zero ? [] : mkImg(el, cs, b, ctx, key, eop);
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return zero ? [] : mkInput(el, cs, b, ctx, key, eop);
    if (tag === 'IFRAME' || tag === 'HR') { const v = visuals(el, cs, b); return v.has ? [Object.assign({ t: 'R', n: nameOf(el), x: b.x, y: b.y, w: b.w, h: b.h, k: key, el }, pickVis(v))] : []; }

    const v = zero ? { has: false, fills: [], strokes: [], fx: [], subs: [] } : visuals(el, cs, b);
    const clips = cs.overflowX !== 'visible' || cs.overflowY !== 'visible';
    const frameish = v.has || (!zero && (STRUCT.test(tag) && (el.parentElement === d.body || el.parentElement?.tagName === 'MAIN' || ctx.depth < 2)));
    const willFrame = frameish || clips;
    const cctx = { ...ctx, depth: ctx.depth + 1, clip: clips && !zero ? inter(ctx.clip, { x0: b.x, y0: b.y, x1: b.x + b.w, y1: b.y + b.h }) : ctx.clip, op: willFrame ? 1 : eop };
    el.__fxBlock = true;
    let kids = flow(el, cs, cctx, false);
    el.__fxBlock = false;
    // полоски фона (слой с background-size) — отдельные прямоугольники внизу
    const subs = (v.subs || []).map((s) => ({ t: 'R', n: 'фон', x: b.x + s.x, y: b.y + s.y, w: s.w, h: s.h, fills: s.fills, k: -1e6, el }));
    kids = sortKids([...subs, ...kids]);
    const overflow = clips && kids.some((k) => k.x < b.x - 0.5 || k.y < b.y - 0.5 || k.x + k.w > b.x + b.w + 0.5 || k.y + k.h > b.y + b.h + 0.5);
    if (frameish || overflow) {
      const node = Object.assign({ t: kids.length ? 'F' : 'R', n: nameOf(el), x: b.x, y: b.y, w: b.w, h: b.h, k: key, el }, pickVis(v));
      if (eop < 1) node.o = rnd(eop, 1000);
      if (v.own) {
        const r = mkRaster(el, b, ctx, 'background', 'own');
        if (r) { node.fills = [{ type: 'IMAGE', rid: r.rid }]; delete node.strokes; delete node.fx; delete node.sw; rasters[r.rid].node = node; node.rid = r.rid; }
      }
      if (clips && overflow) node.clip = true;
      if (kids.length) { node.t = 'F'; node.ch = kids; }
      return [node];
    }
    // обёртка без оформления — дети поднимаются к родителю
    const sc = isSC(el, cs);
    if (sc) kids.forEach((k) => { k.k = key; });
    else if (cs.position !== 'static') kids.forEach((k) => { if (k.k === 0) k.k = key; });
    return kids;
  }

  // содержимое блока: строчный текст собирается в текстовые узлы, блоки обходятся отдельно
  function flow(el, cs, ctx, contents) {
    const out = []; let items = [], decos = [];
    const flush = () => {
      if (items.some((i) => i.node && !WS.test(i.node.data))) {
        out.push(...decos);
        textNodes(items, el, cs, ctx).forEach((t) => { t.k = 0; if (ctx.op < 1) t.o = rnd(ctx.op, 1000); out.push(t); });
      }
      items = []; decos = [];
    };
    const visit = (p) => {
      for (const n of p.childNodes) {
        if (n.nodeType === 3) { if (n.data) items.push({ node: n, styleEl: p }); continue; }
        if (n.nodeType !== 1) continue;
        if (n.matches(SKIP)) continue;
        const ccs = CS(n);
        if (ccs.display === 'none') continue;
        if (n.tagName === 'BR') { items.push({ br: true }); continue; }
        if (ccs.display === 'contents') { visit(n); continue; }
        const inline = ccs.display === 'inline' && !REPLACED.has(n.tagName) && !(n instanceof SVGElement);
        if (inline) {
          if (ccs.visibility === 'visible' && parseFloat(ccs.opacity) > 0.01) {
            const bgv = backgrounds(ccs, 10, 10);
            const sides = ['Top', 'Right', 'Bottom', 'Left'].map((s) => (ccs['border' + s + 'Style'] === 'none' ? 0 : px(ccs['border' + s + 'Width'])));
            const bcol = color(ccs.borderBottomColor || ccs.borderTopColor);
            if (bgv.fills.length || (sides.some((x) => x > 0) && bcol && bcol.a > 0)) {
              for (const r of n.getClientRects()) {
                if (r.width < 0.5) continue;
                const bx = { x: r.left + scrollX, y: r.top + scrollY, w: r.width, h: r.height };
                if (!meets(bx, ctx.clip)) continue;
                const bv = backgrounds(ccs, bx.w, bx.h);
                const dn = { t: 'R', n: nameOf(n), x: bx.x, y: bx.y, w: bx.w, h: bx.h, k: 0, el: n };
                if (bv.fills.length) dn.fills = bv.fills;
                if (sides.some((x) => x > 0) && bcol && bcol.a > 0) { dn.strokes = [solid(bcol)]; dn.sw = sides.every((x) => x === sides[0]) ? sides[0] : sides; if (/dash|dot/.test(ccs.borderBottomStyle)) dn.dash = [3, 3]; }
                const rr = px(ccs.borderTopLeftRadius); if (rr) dn.r = rr;
                const o = parseFloat(ccs.opacity) * ctx.op; if (o < 1) dn.o = rnd(o, 1000);
                decos.push(dn);
              }
            }
            visit(n);
          }
          continue;
        }
        // блок/строчный блок/замещаемый элемент
        const abs = ccs.position === 'absolute' || ccs.position === 'fixed';
        if (!abs) flush();
        out.push(...walkEl(n, ctx));
      }
    };
    visit(el);
    flush();
    return out;
  }

  /* ---------------- подготовка страницы ---------------- */
  function materialize() {
    let made = 0, reverted = 0;
    const els = [...d.querySelectorAll('body *')].filter((e) => !(e instanceof SVGElement) && !REPLACED.has(e.tagName) && !e.matches(SKIP));
    for (const host of els) {
      for (const which of ['::before', '::after']) {
        const c = getComputedStyle(host, which);
        const content = c.content;
        if (!content || content === 'none' || content === 'normal') continue;
        if (c.display === 'none' || c.visibility !== 'visible' || parseFloat(c.opacity) < 0.01) continue;
        let text = '';
        const sm = /^"((?:[^"\\]|\\.)*)"$/.exec(content); if (sm) text = sm[1].replace(/\\([0-9a-f]{1,6}) ?/gi, (_, h) => String.fromCodePoint(parseInt(h, 16))).replace(/\\(.)/g, '$1');
        const am = /^attr\(([\w-]+)\)$/.exec(content); if (am) text = host.getAttribute(am[1]) || '';
        const bgc = color(c.backgroundColor);
        const paints = (bgc && bgc.a > 0) || c.backgroundImage !== 'none' || c.boxShadow !== 'none' || text.trim() ||
          ['Top', 'Right', 'Bottom', 'Left'].some((s) => c['border' + s + 'Style'] !== 'none' && px(c['border' + s + 'Width']) > 0 && (color(c['border' + s + 'Color'])?.a || 0) > 0);
        if (!paints) continue;
        // запомнить раскладку соседей, чтобы откатить, если вставка её меняет
        const before = [...host.children].slice(0, 40).map((k) => k.getBoundingClientRect());
        const hb = host.getBoundingClientRect();
        const e = d.createElement('fx-pseudo');
        for (let i = 0; i < c.length; i++) { const p = c[i]; if (/^(content|transition|animation|pointer-events|counter-|quotes)/.test(p)) continue; e.style.setProperty(p, c.getPropertyValue(p)); }
        e.style.setProperty('animation', 'none'); e.style.setProperty('transition', 'none');
        if (text) e.textContent = text;
        e.setAttribute('data-fx-pseudo', which);
        if (which === '::before') host.insertBefore(e, host.firstChild); else host.appendChild(e);
        host.setAttribute(which === '::before' ? 'data-fxpb' : 'data-fxpa', '');
        const kids = [...host.children].filter((k) => k !== e).slice(0, 40);
        const ha = host.getBoundingClientRect();
        const moved = Math.abs(ha.width - hb.width) > 0.5 || Math.abs(ha.height - hb.height) > 0.5 || kids.some((k, i) => { const a = k.getBoundingClientRect(), bb = before[i]; return bb && (Math.abs(a.left - bb.left) > 0.5 || Math.abs(a.top - bb.top) > 0.5 || Math.abs(a.width - bb.width) > 0.5); });
        if (moved) { e.remove(); host.removeAttribute(which === '::before' ? 'data-fxpb' : 'data-fxpa'); reverted++; } else made++;
      }
    }
    return { made, reverted };
  }

  const STYLE = `
    [data-fxpb]::before{content:none!important}
    [data-fxpa]::after{content:none!important}
    body::after{display:none!important}
    html.fx-cap [data-fxh]{visibility:hidden!important}
    html.fx-cap [data-fxs],html.fx-cap [data-fxr]{visibility:visible!important}
    html.fx-cap [data-fxt]:not([data-fxr] *):not([data-fxr]),html.fx-cap [data-fxt] *:not([data-fxr] *):not([data-fxr]){color:transparent!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important;text-decoration-color:transparent!important}
    html.fx-cap [data-fxt] [data-fxct]:not([data-fxr] *),html.fx-cap [data-fxt][data-fxct]{background-image:none!important}
    html.fx-cap [data-fxo]{color:transparent!important;-webkit-text-fill-color:transparent!important;text-shadow:none!important}
    html.fx-cap [data-fxo] *{visibility:hidden!important}
  `;

  window.__fx = {
    prepare(opts = {}) {
      try { window.__hlogo?.finish?.(); } catch (e) { /* нет логотипа */ }
      d.querySelectorAll('[data-in],[data-reveal],[data-sweep],[data-draw],[data-count],[data-split],.step,.ftr__word').forEach((e) => e.classList.add('on'));
      d.querySelectorAll('[data-progress]').forEach((e) => e.style.setProperty('--p', '1'));
      // заголовки, разбитые по словам, — обратно в обычный текст
      d.querySelectorAll('[data-split]').forEach((h) => {
        h.querySelectorAll('.w').forEach((w) => w.replaceWith(d.createTextNode(w.textContent)));
        h.normalize(); h.removeAttribute('data-split');
      });
      const st = d.createElement('style'); st.id = 'fx-style'; st.textContent = STYLE; d.head.appendChild(st);
      csCache.clear();
      return opts.pseudo === false ? { made: 0 } : materialize();
    },
    walk(opts = {}) {
      csCache.clear(); nodesAll = []; rasters = []; fixedQ = []; stats = {};
      const W = VW(), H = opts.viewport ? innerHeight : Math.max(d.documentElement.scrollHeight, d.body.scrollHeight);
      const clip = { x0: 0, y0: 0, x1: W, y1: H };
      const ctx = { clip, op: 1, depth: 0 };
      if (opts.viewport) { ctx.y0 = 0; ctx.y1 = H; }
      const bcs = CS(d.body);
      const root = { t: 'F', n: opts.name || d.title, x: 0, y: 0, w: W, h: H, fills: [], clip: true, ch: [], el: d.body, k: 0 };
      const bg = color(bcs.backgroundColor); if (bg && bg.a > 0) root.fills = [solid(bg)];
      d.body.__fxBlock = true;
      let kids = flow(d.body, bcs, ctx, false);
      d.body.__fxBlock = false;
      kids = sortKids(kids);
      const fx = [];
      for (let i = 0; i < fixedQ.length; i++) fx.push(...walkEl(fixedQ[i], { ...ctx, clip: { x0: 0, y0: 0, x1: W, y1: opts.viewport ? H : innerHeight }, fixed: true }));
      fx.forEach((n) => { n.k = 1e6 + (n.k || 0); });
      root.ch = [...kids, ...sortKids(fx)];
      return finish(root);
    },
    fragment(el, name) {
      csCache.clear(); nodesAll = []; rasters = []; fixedQ = []; stats = {};
      const b = boxOf(el);
      const ctx = { clip: { x0: b.x - 2000, y0: b.y - 2000, x1: b.x + b.w + 2000, y1: b.y + b.h + 2000 }, op: 1, depth: 3, fixed: true };
      let ns = walkEl(el, ctx);
      let root;
      if (ns.length === 1 && Math.abs(ns[0].x - b.x) < 1 && Math.abs(ns[0].y - b.y) < 1 && ns[0].t === 'F') root = ns[0];
      else root = { t: 'F', x: b.x, y: b.y, w: b.w, h: b.h, ch: sortKids(ns), el, k: 0 };
      root.n = name; root.fills = root.fills || [];
      return finish(root);
    },
    mark(id) {
      this.unmark();
      const R = rasters[id]; if (!R) return null;
      const ro = R.node.ord;
      for (const n of nodesAll) {
        if (n === R.node || !n.el) continue;
        if (n.ord > ro) n.el.setAttribute(n.t === 'T' ? 'data-fxt' : 'data-fxh', '');
        else if (n.t !== 'T' && n.el !== d.body) n.el.setAttribute('data-fxs', '');
      }
      // хозяин растра должен быть виден, даже если на нём есть пометки
      R.el.removeAttribute('data-fxh'); R.el.removeAttribute('data-fxt');
      R.el.setAttribute(R.kind === 'own' ? 'data-fxo' : 'data-fxr', '');
      for (let a = R.el.parentElement; a; a = a.parentElement) a.removeAttribute('data-fxh');
      de.classList.add('fx-cap');
      return R.clip;
    },
    unmark() {
      de.classList.remove('fx-cap');
      d.querySelectorAll('[data-fxh],[data-fxs],[data-fxt],[data-fxr],[data-fxo]').forEach((e) => { e.removeAttribute('data-fxh'); e.removeAttribute('data-fxs'); e.removeAttribute('data-fxt'); e.removeAttribute('data-fxr'); e.removeAttribute('data-fxo'); });
    },
    color, gradientPaint,
  };

  // порядок отрисовки, относительные координаты, чистка служебных полей
  function finish(root) {
    let ord = 0, count = 0;
    const walkO = (n) => { n.ord = ord++; nodesAll.push(n); (n.ch || []).forEach(walkO); };
    walkO(root);
    const out = (n, px0, py0) => {
      count++;
      const o = { t: n.t };
      if (n.n) o.n = n.n;
      o.x = rnd(n.x - px0); o.y = rnd(n.y - py0); o.w = rnd(Math.max(n.w, 0.01)); o.h = rnd(Math.max(n.h, 0.01));
      for (const k of ['fills', 'strokes', 'sw', 'dash', 'r', 'o', 'fx', 'clip', 'blend', 's', 'al', 'runs', 'svg', 'rid', 'ov', 'why']) if (n[k] !== undefined && n[k] !== null) o[k] = n[k];
      if (n.ch && n.ch.length) o.ch = n.ch.map((c) => out(c, n.x, n.y));
      if (o.t === 'S') count += Math.min(40, (o.svg.match(/<(path|circle|rect|line|polyline|polygon|ellipse)\b/g) || []).length);
      return o;
    };
    const tree = out(root, root.x, root.y);
    return { tree, rasters: rasters.map((r) => ({ id: r.id, clip: r.clip, kind: r.kind, why: r.why })), count, stats: { ...stats } };
  }
})();
