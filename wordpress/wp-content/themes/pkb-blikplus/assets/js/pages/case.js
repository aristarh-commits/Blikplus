/*
 * Кейсы: генеративные световые обложки и сцена «было / стало».
 * Подключается на cases.html (обложки карточек и генератор в шапке) и на страницах решений cases/<slug>.html.
 *
 *   <svg class="cv" data-cover="mes" data-seed="plan-fact" aria-hidden="true"></svg>
 *   Обложка рисуется светом по типу направления (slug) и seed: тот же seed — та же картинка.
 *   Пропорции берутся из размеров родителя (или data-ratio). Цвет — из --beam родителя.
 *
 *   window.BlikCover.render(svg, type, seed, ratio) — нарисовать вручную
 *   window.BlikCover.TYPES / GROUPS                — справочник типов (название, группа)
 *
 *   [data-scheme] — схема решения на странице кейса: переключатель «было / стало».
 */
(() => {
  const B = window.Blik || {};
  const d = document;

  const TYPES = {
    electronics: { name: 'Электроника и встроенное ПО', g: 1 },
    'industrial-automation': { name: 'Промышленная автоматизация', g: 1 },
    mes: { name: 'Производственные системы (MES)', g: 1 },
    consulting: { name: 'ИТ‑консалтинг и стратегия', g: 2 },
    'business-apps': { name: 'Бизнес‑приложения (ERP, 1С)', g: 2 },
    'custom-development': { name: 'Заказная разработка ПО', g: 2 },
    analytics: { name: 'Обработка данных и аналитика', g: 3 },
    ai: { name: 'Искусственный интеллект', g: 3 },
    infrastructure: { name: 'ИТ‑инфраструктура', g: 4 },
    security: { name: 'Информационная безопасность', g: 4 },
  };
  const GROUPS = { 1: 'Устройства и производство', 2: 'Бизнес и разработка', 3: 'Данные и ИИ', 4: 'Инфраструктура и защита' };

  /* ---------- детерминированный случай ---------- */
  const hash = (s) => { let h = 2166136261; for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return h >>> 0; };
  const prng = (s) => { let a = hash(s); return () => { a = (a + 0x6d2b79f5) | 0; let t = Math.imul(a ^ (a >>> 15), 1 | a); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; }; };
  const n = (v) => Math.round(v * 10) / 10;
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const P = (pts) => 'M' + pts.map((p) => n(p[0]) + ' ' + n(p[1])).join('L');
  // плавная кривая через точки (Катмулл — Ром)
  const smooth = (pts) => {
    let s = `M${n(pts[0][0])} ${n(pts[0][1])}`;
    for (let i = 0; i < pts.length - 1; i++) {
      const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
      s += `C${n(p1[0] + (p2[0] - p0[0]) / 6)} ${n(p1[1] + (p2[1] - p0[1]) / 6)} ${n(p2[0] - (p3[0] - p1[0]) / 6)} ${n(p2[1] - (p3[1] - p1[1]) / 6)} ${n(p2[0])} ${n(p2[1])}`;
    }
    return s;
  };
  // искра ✦ — тот же контур, что у значка i-spark
  const star = (x, y, s) => {
    const k = s / 12, q = (a, b) => n(x + (a - 12) * k) + ' ' + n(y + (b - 12) * k);
    return `M${q(12, 0)}C${q(12.6, 6.6)} ${q(17.4, 11.4)} ${q(24, 12)} ${q(17.4, 12.6)} ${q(12.6, 17.4)} ${q(12, 24)} ${q(11.4, 17.4)} ${q(6.6, 12.6)} ${q(0, 12)} ${q(6.6, 11.4)} ${q(11.4, 6.6)} ${q(12, 0)}Z`;
  };
  const shield = (cx, cy, w, h) => {
    const t = cy - h / 2, b = cy + h / 2, w2 = w / 2;
    return `M${n(cx)} ${n(t)}L${n(cx + w2)} ${n(t + h * .14)}V${n(cy + h * .02)}Q${n(cx + w2)} ${n(cy + h * .34)} ${n(cx)} ${n(b)}Q${n(cx - w2)} ${n(cy + h * .34)} ${n(cx - w2)} ${n(cy + h * .02)}V${n(t + h * .14)}Z`;
  };

  /* ---------- холст: примитивы обложки ---------- */
  function canvas(W, H, r) {
    const out = []; let li = 0;
    const R = (a, b) => a + r() * (b - a);
    const c = {
      W, H, r, R, out, halo: [W / 2, H / 2, W * .5, H * .5],
      I: (a, b) => Math.floor(a + r() * (b - a + 1)),
      base: (p, x = '') => out.push(`<path class="cv-b${x}" d="${p}"/>`),
      lit: (p, x = '') => out.push(`<path class="cv-l${x}" pathLength="1" style="--i:${li++}" d="${p}"/>`),
      white: (p, x = '') => out.push(`<path class="cv-w${x}" d="${p}"/>`),
      pulse: (p, w) => out.push(`<path class="cv-p${w ? ' cv-p--w' : ''}" pathLength="100" style="--d:${n(R(3.4, 6.2))}s;--dl:-${n(R(0, 6))}s" d="${p}"/>`),
      node: (x, y, rr = 3.5, on) => out.push(`<circle class="cv-n${on ? ' cv-n--on' : ''}" cx="${n(x)}" cy="${n(y)}" r="${rr}"${on ? ` style="--dl:-${n(R(0, 3))}s"` : ''}/>`),
      ring: (x, y, rr, x2 = '') => out.push(`<circle class="cv-b${x2}" cx="${n(x)}" cy="${n(y)}" r="${n(rr)}"/>`),
      box: (x, y, w, h, rx = 4, cls = 'cv-f') => out.push(`<rect class="${cls}" x="${n(x)}" y="${n(y)}" width="${n(w)}" height="${n(h)}" rx="${rx}"/>`),
      spark: (x, y, s = 7) => out.push(`<path class="cv-s" style="--dl:-${n(R(0, 3))}s" d="${star(x, y, s)}"/>`),
      text: (x, y, t, a = 'start', x2 = '') => out.push(`<text class="cv-t${x2}" x="${n(x)}" y="${n(y)}" text-anchor="${a}">${t}</text>`),
      raw: (s) => out.push(s),
    };
    return c;
  }

  /* ---------- генераторы по направлениям ---------- */
  const GEN = {
    // дорожки платы: микросхема, шины с изломом 45°, площадки и переходные отверстия
    electronics(c) {
      const { W, H, R, I, r } = c;
      const cx = W * R(.4, .6), cy = H * R(.42, .58), s = R(58, 72), h = s / 2, np = I(4, 6), sp = s / (np + 1), mid = (np - 1) / 2;
      c.halo = [cx, cy, s * 2.8, s * 2.2];
      const lits = [];
      [[-1, 0], [1, 0], [0, -1], [0, 1]].forEach(([ox, oy]) => {
        const len1 = R(10, 26), len2 = R(14, 40), ax = ox ? 0 : 1, ay = ox ? 1 : 0;
        for (let k = 0; k < np; k++) {
          const t = -h + sp * (k + 1);
          const x0 = cx + ox * h + (ox ? 0 : t), y0 = cy + oy * h + (oy ? 0 : t), x1 = x0 + ox * 7, y1 = y0 + oy * 7;
          c.base(P([[x0, y0], [x1, y1]]), ' cv-pin');
          if (r() < .2) continue;
          const sg = k < mid - .1 ? -1 : k > mid + .1 ? 1 : 0;
          const p1 = [x1 + ox * len1, y1 + oy * len1];
          const p2 = [p1[0] + ox * len2 + ax * sg * len2, p1[1] + oy * len2 + ay * sg * len2];
          const pad = r() < .38, l3 = R(16, 60);
          const p3 = pad ? [p2[0] + ox * l3, p2[1] + oy * l3] : [ox > 0 ? W + 10 : ox < 0 ? -10 : p2[0], oy > 0 ? H + 10 : oy < 0 ? -10 : p2[1]];
          const path = P([[x1, y1], p1, p2, p3]);
          if (r() < .34) { c.lit(path); lits.push(path); } else c.base(path);
          if (pad) c.node(p3[0], p3[1], 3.2, r() < .3); else if (r() < .35) c.node(p2[0], p2[1], 2, false);
        }
      });
      c.box(cx - h, cy - h, s, s, 7);
      c.box(cx - h + 9, cy - h + 9, s - 18, s - 18, 3, 'cv-b');
      c.node(cx - h + 15, cy - h + 15, 2.2, true);
      lits.slice(0, 5).forEach((p) => c.pulse(p));
      if (!lits.length) c.spark(cx + h + 14, cy - h - 14, 7);
      else c.spark(cx + h + 6, cy - h - 6, 6);
    },

    // линия с датчиками: конвейер, изделия, датчики над линией, шина в контроллер, команды приводу
    'industrial-automation'(c) {
      const { W, H, R, I } = c;
      const yL = H * R(.62, .68), yT = H * R(.17, .22), kx = W * R(.8, .85), kw = 56, kh = 42;
      c.halo = [W * .5, yL - 30, W * .55, H * .45];
      c.base(P([[-10, yL], [W + 10, yL]])); c.base(P([[-10, yL + 12], [W + 10, yL + 12]]));
      for (let x = R(4, 20); x < W; x += 26) c.ring(x, yL + 6, 4);
      for (let x = R(-24, 16); x < W;) { const w = R(24, 40), h = R(16, 28); c.box(x, yL - h - 1.5, w, h, 3); x += w + R(40, 76); }
      // контроллер
      c.box(kx - kw / 2, yT - kh / 2, kw, kh, 6);
      for (let i = 0; i < 3; i++) c.base(P([[kx - 16, yT - 8 + i * 8], [kx + 12, yT - 8 + i * 8]]));
      c.node(kx + 19, yT - 12, 2.2, true);
      c.text(kx, yT + kh / 2 + 15, 'ПЛК', 'middle');
      // датчики
      const ns = I(3, 4), hit = I(0, ns - 1), xs = [];
      for (let i = 0; i < ns; i++) xs.push(W * (.1 + (.6 * (i + .5)) / ns) + R(-12, 12));
      c.base(P([[W * .04, yT], [kx - kw / 2, yT]]));
      c.lit(P([[xs[0], yT], [kx - kw / 2, yT]]));
      xs.forEach((sx, i) => {
        const hy = yL - R(56, 72);
        c.lit(P([[sx, yT], [sx, hy - 6]]));
        c.raw(`<path class="cv-beam" d="${P([[sx, hy + 6], [sx, yL - 2]])}"/>`);
        c.raw(`<circle class="cv-wave" cx="${n(sx)}" cy="${n(hy)}" r="16" style="--dl:-${n(i * .9)}s"/>`);
        c.box(sx - 8, hy - 6, 16, 11, 2.5);
        c.node(sx, yT, 3, i === hit);
        c.pulse(P([[sx, hy - 6], [sx, yT], [kx - kw / 2, yT]]));
      });
      // команды: от контроллера к приводу конвейера
      const my = yL + 36, cmd = P([[kx + kw / 2, yT], [W - 14, yT], [W - 14, my], [kx + 11, my]]);
      c.white(cmd); c.pulse(cmd, true);
      c.ring(kx, my, 10); c.base(P([[kx - 6, my], [kx + 6, my]])); c.base(P([[kx, my - 6], [kx, my + 6]]));
    },

    // план и факт смены: накопительные линии, «сейчас», выпуск по часам
    mes(c) {
      const { W, H, R, I } = c;
      const x0 = W * .1, x1 = W * .9, yb = H * .64, yt = H * .17, nn = I(8, 10), m = I(Math.ceil(nn * .55), nn - 2), slot = (x1 - x0) / nn;
      c.halo = [W * .55, H * .42, W * .5, H * .5];
      for (let g = 0; g <= 3; g++) { const y = yb - (yb - yt) * g / 3; c.base(P([[x0, y], [x1, y]]), ' cv-grid'); }
      const rt = []; for (let i = 0; i < nn; i++) rt.push(R(.62, 1.22));
      const plan = [[x0, yb], [x1, yt]];
      const fact = [[x0, yb]]; let acc = 0;
      for (let i = 0; i < m; i++) { acc = clamp(acc + rt[i] / nn, 0, 1.04); fact.push([x0 + slot * (i + 1), yb - (yb - yt) * acc]); }
      const xn = x0 + slot * m, fy = fact[fact.length - 1][1];
      c.white(P(plan), ' cv-dash');
      c.base(P([[xn, fy], [x1, clamp(fy - (yb - fy) * (nn - m) / m, yt - 18, yb)]]), ' cv-dash');
      const fp = smooth(fact); c.lit(fp); c.pulse(fp);
      c.base(P([[xn, yt - 16], [xn, H * .92]]), ' cv-dash');
      c.node(xn, fy, 4.2, true); c.spark(xn, yt - 26, 6);
      const yb2 = H * .92, hm = H * .15;
      for (let i = 0; i < nn; i++) {
        const bh = (i < m ? rt[i] : 1) * hm;
        c.box(x0 + slot * i + slot * .2, yb2 - bh, slot * .6, bh, 2, i < m ? 'cv-f' : 'cv-b cv-dash');
      }
      c.text(x1, yt - 9, 'план', 'end');
      c.text(xn - 9, fy - 10, 'факт', 'end', ' cv-t--on');
    },

    // дорожная карта: основной путь, отброшенные варианты, цель
    consulting(c) {
      const { W, H, R, r } = c, m = 5, pts = [];
      for (let i = 0; i < m; i++) pts.push([W * (.1 + .8 * i / (m - 1)), H * (.5 + R(-.17, .17))]);
      pts[0][1] = H * R(.62, .72); pts[m - 1][1] = H * R(.26, .36);
      c.halo = [pts[m - 1][0], pts[m - 1][1], W * .45, H * .55];
      pts.forEach((p) => c.base(P([[p[0], H * .08], [p[0], H * .92]]), ' cv-grid'));
      for (let i = 1; i < m - 1; i++) {
        if (r() < .15) continue;
        const dir = pts[i][1] > H * .5 ? -1 : 1;
        const b1 = [pts[i][0] + R(30, 54), pts[i][1] + dir * R(40, 64)], b2 = [b1[0] + R(26, 44), b1[1] + dir * R(0, 18)];
        c.base(smooth([pts[i], b1, b2]), ' cv-dash');
        c.ring(b2[0], b2[1], 3.2);
      }
      const main = smooth(pts); c.lit(main); c.pulse(main); c.pulse(main, true);
      pts.forEach((p, i) => c.node(p[0], p[1], i === m - 1 ? 5 : 4, i === m - 1 || i === 0));
      const e = pts[m - 1]; c.ring(e[0], e[1], 15); c.ring(e[0], e[1], 26, ' cv-faint');
      c.spark(e[0] + 18, e[1] - 20, 8);
      c.text(pts[0][0], pts[0][1] + 24, 'сейчас', 'middle'); c.text(e[0], e[1] + 40, 'цель', 'middle', ' cv-t--on');
    },

    // поток документов: первичка сходится в учёт и раскладывается по регистрам
    'business-apps'(c) {
      const { W, H, R, I, r } = c;
      const m = I(3, 5), hx = W * R(.5, .56), hy = H * R(.45, .55), dw = 30, dh = 38, docs = [];
      c.halo = [hx, hy, W * .42, H * .5];
      for (let j = 0; j < m; j++) {
        const dx = W * .07 + R(0, W * .06), dy = H * (.2 + .6 * j / (m - 1)) + R(-6, 6);
        docs.push([dx, dy]);
        const f = `M${n(dx)} ${n(dy)}H${n(dx + dw - 9)}L${n(dx + dw)} ${n(dy + 9)}V${n(dy + dh)}H${n(dx)}Z`;
        c.raw(`<path class="cv-f" d="${f}"/>`); c.base(`M${n(dx + dw - 9)} ${n(dy)}V${n(dy + 9)}H${n(dx + dw)}`);
        for (let k = 0; k < 3; k++) c.base(P([[dx + 6, dy + 16 + k * 7], [dx + 6 + R(10, 18), dy + 16 + k * 7]]));
        const s = [dx + dw + 4, dy + dh / 2];
        const flow = `M${n(s[0])} ${n(s[1])}C${n(s[0] + 70)} ${n(s[1])} ${n(hx - 90)} ${n(hy)} ${n(hx - 30)} ${n(hy)}`;
        if (r() < .75 || j === 0) { c.lit(flow); c.pulse(flow); } else c.base(flow);
      }
      c.raw(`<circle class="cv-f" cx="${n(hx)}" cy="${n(hy)}" r="27"/>`); c.ring(hx, hy, 36, ' cv-faint');
      c.text(hx, hy + 6, '1С', 'middle', ' cv-t--big');
      const lx = W * R(.72, .76), lw = W * .9 - lx, rows = 5, rh = 15, ly = hy - rows * rh / 2;
      for (let i = 0; i <= rows; i++) c.base(P([[lx, ly + i * rh], [lx + lw, ly + i * rh]]));
      for (let k = 0; k <= 3; k++) c.base(P([[lx + lw * k / 3, ly], [lx + lw * k / 3, ly + rows * rh]]));
      for (let i = 0; i < rows; i++) { const k = I(0, 2); c.box(lx + lw * k / 3 + 2, ly + i * rh + 2, lw / 3 - 4, rh - 4, 2); }
      const out = P([[hx + 30, hy], [lx - 6, hy]]); c.lit(out); c.pulse(out);
      c.node(hx + 30, hy, 2.6, true);
      const last = docs[m - 1], back = `M${n(hx)} ${n(hy + 30)}C${n(hx)} ${n(hy + 100)} ${n(W * .34)} ${n(H * .95)} ${n(last[0] + dw / 2)} ${n(last[1] + dh + 5)}`;
      c.white(back, ' cv-dash'); c.pulse(back, true);
    },

    // окно с кодом и модули: API, база, приложение
    'custom-development'(c) {
      const { W, H, R, I, r } = c;
      const fx = W * .07, fy = H * .13, fw = W * .5, fh = H * .74;
      c.halo = [fx + fw * .6, H * .5, W * .5, H * .5];
      c.box(fx, fy, fw, fh, 10);
      c.base(P([[fx, fy + 22], [fx + fw, fy + 22]]));
      for (let i = 0; i < 3; i++) c.node(fx + 14 + i * 10, fy + 11, 2.6, i === 2);
      const rows = Math.floor((fh - 44) / 15); let ind = 0, lastEnd = [0, 0];
      for (let i = 0; i < rows; i++) {
        ind = clamp(ind + (r() < .4 ? (r() < .5 ? -1 : 1) : 0), 0, 3);
        const y = fy + 40 + i * 15, x = fx + 26 + ind * 14, len = R(.16, .58) * (fw - 40 - ind * 14);
        c.base(P([[fx + 10, y], [fx + 12, y]]), ' cv-code cv-faint');
        const p = P([[x, y], [x + len, y]]);
        if (r() < .2) c.lit(p, ' cv-code'); else c.base(p, ' cv-code');
        lastEnd = [x + len, y];
      }
      c.raw(`<rect class="cv-caret" x="${n(lastEnd[0] + 6)}" y="${n(lastEnd[1] - 6)}" width="2" height="12"/>`);
      const mx = W * R(.76, .79), mw = W * .18, names = ['API', 'база', 'телефон'];
      names.forEach((t, k) => {
        const my = H * (.22 + .28 * k), y0 = fy + fh * (.28 + .22 * k), xm = fx + fw + (mx - mw / 2 - fx - fw) * R(.35, .65);
        const p = P([[fx + fw, y0], [xm, y0], [xm, my], [mx - mw / 2, my]]);
        c.lit(p); c.pulse(p, k === 1);
        c.box(mx - mw / 2, my - 16, mw, 32, 8);
        c.text(mx, my + 4, t, 'middle', k === 0 ? ' cv-t--on' : '');
      });
    },

    // столбцы факта и пунктир прогноза, линия тренда
    analytics(c) {
      const { W, H, R, I } = c;
      const nn = I(10, 14), x0 = W * .08, x1 = W * .92, slot = (x1 - x0) / nn, yb = H * .82, hm = H * .58, f = nn - I(2, 3);
      c.halo = [W * .62, H * .4, W * .5, H * .5];
      let v = R(.28, .46); const vals = [];
      for (let i = 0; i < nn; i++) { v = clamp(v + R(-.1, .15), .18, .92); vals.push(v); }
      const avg = vals.slice(0, f).reduce((a, b) => a + b, 0) / f;
      c.base(P([[x0 - 6, yb], [x1 + 6, yb]]));
      vals.forEach((val, i) => c.box(x0 + slot * i + slot * .27, yb - val * hm, slot * .46, val * hm, 2, i < f ? 'cv-f' : 'cv-b cv-dash'));
      const tops = vals.map((val, i) => [x0 + slot * (i + .5), yb - val * hm - 10]);
      c.white(P([[x0, yb - avg * hm], [x1, yb - avg * hm]]), ' cv-dash cv-faint');
      const tr = smooth(tops.slice(0, f)); c.lit(tr); c.pulse(tr);
      c.white(smooth(tops.slice(f - 1)), ' cv-dash');
      tops.slice(0, f).forEach((p, i) => { if (i % 3 === 0) c.node(p[0], p[1], 2.6); });
      const lp = tops[f - 1]; c.node(lp[0], lp[1], 4, true); c.spark(lp[0], lp[1] - 22, 6);
      c.text(x0, H * .12, 'факт', 'start', ' cv-t--on');
      c.text(x1, H * .12, 'прогноз', 'end');
    },

    // нейросеть: слои узлов, активный путь сигнала
    ai(c) {
      const { W, H, R, I } = c;
      const L = W / H > 1.45 ? 5 : 4, layers = [];
      c.halo = [W * .55, H * .5, W * .5, H * .55];
      for (let l = 0; l < L; l++) {
        const k = l === L - 1 ? 2 : l === 0 ? I(3, 4) : I(4, 5), x = W * (.12 + .76 * l / (L - 1)), gap = Math.min(H * .7 / Math.max(k - 1, 1), 46);
        layers.push(Array.from({ length: k }, (_, i) => [x + R(-4, 4), H * .5 + (i - (k - 1) / 2) * gap + R(-4, 4)]));
      }
      for (let l = 0; l < L - 1; l++) layers[l].forEach((a) => layers[l + 1].forEach((b) => c.base(P([a, b]), ' cv-faint')));
      const pick = () => layers.map((ly) => ly[I(0, ly.length - 1)]);
      const p1 = pick(), p2 = pick().slice(1);
      p2[p2.length - 1] = p1[p1.length - 1];
      const a = P(p1), b = P(p2);
      c.lit(a); c.lit(b); c.pulse(a); c.pulse(a); c.pulse(b, true);
      const act = new Set([...p1, ...p2]);
      layers.flat().forEach((p) => c.node(p[0], p[1], 4, act.has(p)));
      const o = p1[p1.length - 1]; c.ring(o[0], o[1], 13); c.ring(o[0], o[1], 22, ' cv-faint');
      c.spark(o[0] + 16, o[1] - 18, 7);
    },

    // топология сети: ядро, площадки, резервное кольцо
    infrastructure(c) {
      const { W, H, R, I, r } = c;
      const cx = W * R(.46, .54), cy = H * R(.46, .54), k = I(4, 6), rx = W * .34, ry = H * .32, a0 = R(0, 6.28);
      c.halo = [cx, cy, W * .45, H * .5];
      c.raw(`<ellipse class="cv-b cv-dash" cx="${n(cx)}" cy="${n(cy)}" rx="${n(rx)}" ry="${n(ry)}"/>`);
      const peers = [];
      for (let i = 0; i < k; i++) { const a = a0 + i * 6.283 / k; peers.push([cx + Math.cos(a) * rx, cy + Math.sin(a) * ry]); }
      peers.forEach((p, i) => {
        const dx = p[0] - cx, dy = p[1] - cy;
        for (let j = 0, m = I(1, 2); j < m; j++) {
          const t = R(.22, .38), s = (j ? 1 : -1) * R(.1, .3), q = [p[0] + dx * t - dy * s, p[1] + dy * t + dx * s];
          c.base(P([p, q])); c.node(q[0], q[1], 2.4, r() < .15);
        }
        const link = P([[cx, cy], p]);
        if (i % 2 === 0 || r() < .3) { c.lit(link); c.pulse(i % 3 === 1 ? P([p, [cx, cy]]) : link, i % 3 === 1); } else c.base(link);
      });
      peers.forEach((p) => { c.box(p[0] - 11, p[1] - 14, 22, 28, 4); c.base(P([[p[0] - 6, p[1] - 5], [p[0] + 6, p[1] - 5]])); c.base(P([[p[0] - 6, p[1] + 3], [p[0] + 6, p[1] + 3]])); c.node(p[0] + 5, p[1] + 9, 1.6, true); });
      c.box(cx - 22, cy - 15, 44, 30, 7);
      for (let j = 0; j < 4; j++) c.node(cx - 12 + j * 8, cy, 2, j === 1);
      c.spark(cx + 26, cy - 24, 7);
    },

    // щит и замки: периметр, узлы доступа по ролям
    security(c) {
      const { W, H, R, I, r } = c;
      const cx = W * (.5 + R(-.04, .04)), cy = H * .5, h = H * R(.46, .54), w = h * .82;
      c.halo = [cx, cy, h * 1.6, h * 1.3];
      c.raw(`<ellipse class="cv-orbit" cx="${n(cx)}" cy="${n(cy)}" rx="${n(w * 1.5)}" ry="${n(h * .86)}"/>`);
      const k = I(5, 7), a0 = R(0, 6.28);
      for (let i = 0; i < k; i++) {
        const a = a0 + i * 6.283 / k + R(-.2, .2), nx = cx + Math.cos(a) * W * .38, ny = cy + Math.sin(a) * H * .38;
        const ex = cx + Math.cos(a) * w * .78, ey = cy + Math.sin(a) * h * .72, link = P([[nx, ny], [ex, ey]]);
        if (r() < .5) { c.lit(link); c.pulse(link); } else c.base(link, ' cv-dash');
        c.box(nx - 6, ny - 3, 12, 9, 2); c.base(`M${n(nx - 3.5)} ${n(ny - 3)}V${n(ny - 6)}a3.5 3.5 0 0 1 7 0V${n(ny - 3)}`);
      }
      c.base(shield(cx, cy, w * 1.34, h * 1.28), ' cv-dash');
      const sh = shield(cx, cy, w, h); c.raw(`<path class="cv-f" d="${sh}"/>`); c.lit(sh); c.pulse(sh);
      c.box(cx - 13, cy - 2, 26, 20, 4);
      c.lit(`M${n(cx - 8)} ${n(cy - 2)}V${n(cy - 9)}a8 8 0 0 1 16 0V${n(cy - 2)}`);
      c.node(cx, cy + 7, 2.6, true);
      c.spark(cx + w * .62, cy - h * .5, 7);
    },
  };

  /* ---------- сборка SVG ---------- */
  let uid = 0;
  function render(svg, type, seed, ratio) {
    const gen = GEN[type] || GEN.mes;
    ratio = clamp(+ratio || 1.6, 1, 3);
    const H = 300, W = Math.round(H * ratio), id = 'cv' + (++uid);
    const c = canvas(W, H, prng(type + '|' + (seed || type)));
    gen(c);
    const [hx, hy, hrx, hry] = c.halo;
    svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
    svg.setAttribute('preserveAspectRatio', 'xMidYMid slice');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    svg.classList.add('cv');
    svg.innerHTML = `<defs>`
      + `<radialGradient id="${id}h"><stop offset="0" class="cv-stop" stop-opacity=".5"/><stop offset=".55" class="cv-stop" stop-opacity=".12"/><stop offset="1" class="cv-stop" stop-opacity="0"/></radialGradient>`
      + `<pattern id="${id}d" width="16" height="16" patternUnits="userSpaceOnUse"><circle class="cv-dot" cx="1.5" cy="1.5" r=".8"/></pattern>`
      + `<linearGradient id="${id}g" x1="0" x2="1"><stop offset=".38" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".2"/><stop offset=".62" stop-color="#fff" stop-opacity="0"/></linearGradient>`
      + `</defs><rect class="cv-bg" width="${W}" height="${H}"/><rect width="${W}" height="${H}" fill="url(#${id}d)"/>`
      + `<ellipse class="cv-halo" cx="${n(hx)}" cy="${n(hy)}" rx="${n(hrx)}" ry="${n(hry)}" fill="url(#${id}h)"/>`
      + c.out.join('')
      + `<rect class="cv-glint" x="${-W}" y="0" width="${W}" height="${H}" fill="url(#${id}g)"/>`;
    return svg;
  }

  // все svg[data-cover] на странице; появление — когда обложка попадает в окно
  const ratioOf = (svg) => {
    if (svg.dataset.ratio) return +svg.dataset.ratio;
    const b = svg.parentElement.getBoundingClientRect();
    return b.width && b.height ? Math.round(b.width / b.height * 10) / 10 : 1.6;
  };
  d.querySelectorAll('svg[data-cover]').forEach((svg) => {
    render(svg, svg.dataset.cover, svg.dataset.seed, ratioOf(svg));
    if (B.observe && !B.reduced) B.observe(svg); else svg.classList.add('on');
  });

  window.BlikCover = { render, TYPES, GROUPS };

  /* ---------- схема решения «было / стало» ---------- */
  const scheme = d.querySelector('[data-scheme]');
  if (!scheme) return;

  // Две раскладки: горизонтальная (широкий экран) и вертикальная (телефон).
  // k: data — данные (зелёный), cmd — команды и план (белый), man — ручной перенос, paper — бумага.
  const L = {
    h: {
      vb: [0, 70, 960, 352], bw: 140, bh: 84,
      before: {
        nodes: [[90, 170, 'Линия', 'оборудование'], [350, 170, 'Журнал', 'записи мастера', 1], [610, 170, 'Excel', 'сводка смены', 1], [870, 170, '1С', 'план и учёт'], [480, 350, 'Задание', 'на бумаге', 1]],
        edges: [
          { k: 'man', p: [[160, 170], [280, 170]], l: [220, 156, 'вручную'] },
          { k: 'man', p: [[420, 170], [540, 170]], l: [480, 156, 'в конце смены'], br: .5 },
          { k: 'man', p: [[680, 170], [800, 170]], l: [740, 156, 'перенос'], br: .5 },
          { k: 'paper', p: [[870, 212], [870, 350], [550, 350]], l: [710, 340, 'план печатают'] },
          { k: 'paper', p: [[410, 350], [90, 350], [90, 212]], l: [250, 340, 'мастеру на линию'] },
        ],
      },
      after: {
        nodes: [[90, 170, 'Линия', 'датчики и приводы'], [350, 170, 'АСУ ТП', 'контроллеры'], [610, 170, 'MES', 'план и факт'], [870, 170, '1С', 'план и учёт'], [610, 350, 'Экран смены', 'у линии и у мастера', 0, 170]],
        chains: [
          { k: 'data', p: [[90, 160], [870, 160]] },
          { k: 'cmd', p: [[870, 182], [90, 182]] },
          { k: 'data', p: [[610, 170], [610, 350]] },
        ],
        labels: [[220, 148, 'сигналы'], [480, 148, 'выпуск, простои'], [740, 148, 'факт по партиям'], [740, 202, 'сменное задание', 'middle', 1], [480, 202, 'задание линии', 'middle', 1], [220, 202, 'команды', 'middle', 1], [622, 266, 'план / факт', 'start']],
      },
    },
    v: {
      vb: [0, 10, 360, 840], bw: 200, bh: 76,
      before: {
        nodes: [[150, 60, 'Линия', 'оборудование'], [150, 240, 'Журнал', 'записи мастера', 1], [150, 420, 'Excel', 'сводка смены', 1], [150, 600, '1С', 'план и учёт'], [150, 790, 'Задание', 'на бумаге', 1]],
        edges: [
          { k: 'man', p: [[150, 98], [150, 202]], l: [166, 154, 'вручную', 'start'] },
          { k: 'man', p: [[150, 278], [150, 382]], l: [166, 334, 'в конце смены', 'start'], br: .5 },
          { k: 'man', p: [[150, 458], [150, 562]], l: [166, 514, 'перенос', 'start'], br: .5 },
          { k: 'paper', p: [[150, 638], [150, 752]], l: [166, 700, 'план печатают', 'start'] },
          { k: 'paper', p: [[50, 790], [18, 790], [18, 60], [50, 60]] },
        ],
      },
      after: {
        nodes: [[150, 60, 'Линия', 'датчики и приводы'], [150, 240, 'АСУ ТП', 'контроллеры'], [150, 420, 'MES', 'план и факт'], [150, 600, '1С', 'план и учёт'], [150, 790, 'Экран смены', 'у линии и у мастера']],
        chains: [
          { k: 'data', p: [[138, 60], [138, 600]] },
          { k: 'cmd', p: [[162, 600], [162, 60]] },
          { k: 'data', p: [[150, 420], [320, 420], [320, 790], [150, 790]] },
        ],
        labels: [[126, 154, 'сигналы', 'end'], [126, 334, 'выпуск, простои', 'end'], [126, 514, 'факт по партиям', 'end'], [174, 514, 'сменное задание', 'start', 1], [174, 334, 'задание линии', 'start', 1], [174, 154, 'команды', 'start', 1], [310, 690, 'план / факт', 'end']],
      },
    },
  };

  const len = (pts) => pts.slice(1).reduce((s, p, i) => s + Math.hypot(p[0] - pts[i][0], p[1] - pts[i][1]), 0);
  // разрезать ломаную в точке t (0…1)
  const cut = (pts, t) => {
    let need = len(pts) * t;
    for (let i = 1; i < pts.length; i++) {
      const a = pts[i - 1], b = pts[i], l = Math.hypot(b[0] - a[0], b[1] - a[1]);
      if (need <= l) { const k = need / l, m = [a[0] + (b[0] - a[0]) * k, a[1] + (b[1] - a[1]) * k]; return [[...pts.slice(0, i), m], [m, ...pts.slice(i)], m, [(b[0] - a[0]) / l, (b[1] - a[1]) / l]]; }
      need -= l;
    }
    return [pts, [pts[pts.length - 1]], pts[pts.length - 1], [1, 0]];
  };
  const txt = (x, y, t, a = 'middle', cls = 'sc-l') => `<text class="${cls}" x="${x}" y="${y}" text-anchor="${a}">${t}</text>`;
  const nodeSvg = (lay, [x, y, t, s, man, bw], i) => {
    const w = bw || lay.bw, h = lay.bh;
    return `<g class="sc-node${man ? ' sc-node--man' : ''}" style="--i:${i}"><rect x="${x - w / 2}" y="${y - h / 2}" width="${w}" height="${h}" rx="18"/>`
      + `<circle class="sc-dot" cx="${x - w / 2 + 16}" cy="${y - h / 2 + 16}" r="3"/>`
      + txt(x, y - 2, t, 'middle', 'sc-t') + txt(x, y + 20, s, 'middle', 'sc-s') + '</g>';
  };

  function draw(lay) {
    const [X, Y, W, H] = lay.vb, bf = lay.before, af = lay.after;
    let before = '', after = '';
    bf.edges.forEach((e, i) => {
      const dl = `--dl:-${(i * .7).toFixed(1)}s`;
      if (e.br) {
        const [a, b, m, dir] = cut(e.p, e.br), g = 8;
        const a2 = [...a.slice(0, -1), [m[0] - dir[0] * g, m[1] - dir[1] * g]], b2 = [[m[0] + dir[0] * g, m[1] + dir[1] * g], ...b.slice(1)];
        before += `<path class="sc-man" d="${P(a2)}"/><path class="sc-man" d="${P(b2)}"/>`;
        before += `<path class="sc-stall" pathLength="100" style="${dl}" d="${P(a2)}"/>`;
        before += `<g class="sc-x" style="${dl}"><path d="M${n(m[0] - 5)} ${n(m[1] - 5)}L${n(m[0] + 5)} ${n(m[1] + 5)}M${n(m[0] + 5)} ${n(m[1] - 5)}L${n(m[0] - 5)} ${n(m[1] + 5)}"/></g>`;
      } else {
        before += `<path class="${e.k === 'paper' ? 'sc-paper' : 'sc-man'}" d="${P(e.p)}"/>`;
        before += `<path class="sc-slow" pathLength="100" style="${dl}" d="${P(e.p)}"/>`;
      }
      if (e.l) before += txt(e.l[0], e.l[1], e.l[2], e.l[3] || 'middle', e.k === 'paper' ? 'sc-l sc-l--w' : 'sc-l');
    });
    bf.nodes.forEach((nd, i) => { before += nodeSvg(lay, nd, i); });

    af.chains.forEach((e, i) => {
      const p = P(e.p), cls = e.k === 'cmd' ? ' sc-cmd' : '';
      after += `<path class="sc-wire${cls}" d="${p}"/><path class="sc-lit${cls}" pathLength="1" style="--i:${i}" d="${p}"/>`;
      after += `<path class="sc-p${cls}" pathLength="100" style="--d:${(len(e.p) / 120 + 2).toFixed(1)}s" d="${p}"/>`;
    });
    af.labels.forEach((l) => { after += txt(l[0], l[1], l[2], l[3] || 'middle', l[4] ? 'sc-l sc-l--w' : 'sc-l sc-l--g'); });
    af.nodes.forEach((nd, i) => { after += nodeSvg(lay, nd, i); });

    return `<svg class="sc-svg" viewBox="${X} ${Y} ${W} ${H}" aria-hidden="true" focusable="false">`
      + `<defs><pattern id="scDots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r=".9" fill="rgb(255 255 255 / 7%)"/></pattern></defs>`
      + `<rect x="${X}" y="${Y}" width="${W}" height="${H}" fill="url(#scDots)"/>`
      + `<g class="sc-before">${before}</g><g class="sc-after">${after}</g></svg>`;
  }

  const stage = scheme.querySelector('[data-scheme-stage]');
  const btns = [...scheme.querySelectorAll('[data-state]')];
  const notes = [...scheme.querySelectorAll('[data-note]')];
  const mq = matchMedia('(max-width: 640px)');
  const paint = () => { stage.innerHTML = draw(mq.matches ? L.v : L.h); };
  paint();
  mq.addEventListener?.('change', paint);

  let touched = false;
  const set = (s, byUser) => {
    if (byUser) touched = true;
    scheme.dataset.view = s;
    btns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.state === s));
    notes.forEach((x) => { x.hidden = x.dataset.note !== s; });
    const on = btns.find((b) => b.dataset.state === s), seg = on && on.parentElement;
    if (seg) { seg.style.setProperty('--sx', on.offsetLeft + 'px'); seg.style.setProperty('--sw', on.offsetWidth + 'px'); }
  };
  btns.forEach((b, i) => {
    b.addEventListener('click', () => set(b.dataset.state, true));
    b.addEventListener('keydown', (e) => {
      const k = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (!k) return;
      const nb = btns[(i + k + btns.length) % btns.length]; nb.focus(); set(nb.dataset.state, true);
    });
  });
  set('before');
  addEventListener('resize', () => set(scheme.dataset.view));
  d.fonts?.ready.then(() => set(scheme.dataset.view));
  // при первом показе схема сама переключается на «стало» — если пользователь ещё не нажимал
  const sio = new IntersectionObserver((es) => es.forEach((e) => {
    if (!e.isIntersecting) return;
    sio.disconnect();
    setTimeout(() => { if (!touched) set('after'); }, B.reduced ? 0 : 2600);
  }), { threshold: .45 });
  sio.observe(stage);
})();
