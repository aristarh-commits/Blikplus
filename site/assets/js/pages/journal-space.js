/* Журнал: космос в тексте записи.
 * Для всех записей — оглавление‑созвездие в боковой колонке: разделы — звёзды, прочитанные соединяются линией.
 * Для записей со сценой «космос»:
 *   — звёздное небо за текстом: три слоя с параллаксом, падающие звёзды, у указателя звёзды соединяются в созвездие;
 *   — иллюстрация «нейрон как созвездие» (<figure class="jcosmo" data-cosmo="neuron">): сигнал бежит по ветвям,
 *     клетка вспыхивает, импульс прыгает по узлам аксона и через щель переходит к следующему нейрону;
 *   — звёзды списка тем загораются по очереди, у цитаты — спутник на орбите, в карточках — маленькие созвездия,
 *     у блока «Хотите подключиться?» — планета с орбитами и спутниками.
 * В режиме «меньше движения» всё нарисовано сразу и стоит на месте.
 */
(() => {
  const d = document;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const NS = 'http://www.w3.org/2000/svg';
  const svg = (tag, attrs = {}, parent) => { const e = d.createElementNS(NS, tag); for (const k in attrs) e.setAttribute(k, attrs[k]); if (parent) parent.append(e); return e; };
  const html = (tag, cls, parent) => { const e = d.createElement(tag); if (cls) e.className = cls; if (parent) parent.append(e); return e; };
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const ease = (x) => (x < .5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2);
  function rng(seed) { let s = seed >>> 0 || 1; return () => ((s = (Math.imul(s, 1664525) + 1013904223) >>> 0) / 4294967296); }
  const once = (els, fn, threshold = .3) => {
    if (reduced || !('IntersectionObserver' in window)) { els.forEach(fn); return; }
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { fn(e.target); io.unobserve(e.target); } }), { threshold });
    els.forEach((e) => io.observe(e));
  };
  // запускает цикл анимации, только пока элемент на экране и вкладка открыта
  const loop = (el, tick) => {
    let on = false, raf = 0, last = 0;
    const f = (now) => { raf = 0; if (!on || d.hidden) return; const dt = Math.min(.05, (now - (last || now)) / 1000); last = now; tick(dt, now / 1000); raf = requestAnimationFrame(f); };
    const sync = () => { if (on && !d.hidden && !raf) { last = 0; raf = requestAnimationFrame(f); } };
    new IntersectionObserver((es) => { on = es[0].isIntersecting; sync(); }, { rootMargin: '60px' }).observe(el);
    d.addEventListener('visibilitychange', sync);
  };

  const body = $('.jbody'), prose = $('.jprose');
  if (!body || !prose) return;
  const cosmic = !!$('.jhero .jscene--cosmos');

  /* ---------- оглавление‑созвездие ---------- */
  const heads = $$(':scope > h2, :scope > .jjoin > h2', prose);
  const aside = $('.jaside');
  if (aside && heads.length >= 3) {
    const nav = html('nav', 'jtoc', aside);
    nav.setAttribute('aria-label', 'Разделы записи');
    const sky = svg('svg', { class: 'jtoc__sky', 'aria-hidden': 'true' }, nav);
    const ol = html('ol', '', nav);
    const XS = [.2, 1.8, .7, 2.2, .4, 1.6, 1, 2];
    const items = heads.map((h, i) => {
      if (!h.id) h.id = 'razdel-' + (i + 1);
      const li = html('li', '', ol), a = html('a', '', li);
      li.style.setProperty('--x', XS[i % XS.length] + 'rem');
      a.href = '#' + h.id;
      html('i', '', a);
      html('span', '', a).textContent = h.textContent.trim();
      return li;
    });
    let segs = [], comet = null, cur = -1;
    const place = () => {
      sky.textContent = '';
      const r0 = nav.getBoundingClientRect();
      sky.setAttribute('viewBox', `0 0 ${r0.width} ${r0.height}`);
      const pts = items.map((li) => { const r = $('i', li).getBoundingClientRect(); return [r.left + r.width / 2 - r0.left, r.top + r.height / 2 - r0.top]; });
      segs = pts.slice(1).map((p, i) => { const at = { x1: pts[i][0], y1: pts[i][1], x2: p[0], y2: p[1] }; svg('line', { ...at, class: 'jtoc__ln' }, sky); return svg('line', { ...at, class: 'jtoc__lit', pathLength: 1 }, sky); });
      comet = svg('g', { class: 'jtoc__comet' }, sky);
      svg('circle', { r: 3.2 }, comet);
      comet.__pts = pts;
      cur = -1; mark();
    };
    const mark = () => {
      const line = innerHeight * .35;
      let c = -1;
      heads.forEach((h, i) => { if (h.getBoundingClientRect().top < line) c = i; });
      if (c === cur) return;
      cur = c;
      items.forEach((li, i) => { li.classList.toggle('is-on', i <= c); li.classList.toggle('is-cur', i === c); });
      segs.forEach((s, i) => s.classList.toggle('on', i < c));
      if (comet) { const p = comet.__pts[Math.max(0, c)]; comet.style.transform = `translate(${p[0]}px, ${p[1]}px)`; comet.classList.toggle('on', c >= 0); }
    };
    let tm = 0;
    addEventListener('scroll', () => { if (!tm) tm = requestAnimationFrame(() => { tm = 0; mark(); }); }, { passive: true });
    addEventListener('resize', () => setTimeout(place, 150));
    (d.fonts && d.fonts.ready ? d.fonts.ready : Promise.resolve()).then(place);
  }

  /* ---------- звёзды списка тем загораются по очереди ---------- */
  $$('.jstars', prose).forEach((ul) => { ul.classList.add('js-ign'); once($$('li', ul), (li) => li.classList.add('on'), .6); });

  if (!cosmic) return;
  body.classList.add('has-space');

  /* ---------- звёздное небо за текстом ---------- */
  {
    const wrap = html('div', 'jspace');
    wrap.setAttribute('aria-hidden', 'true');
    const cv = html('canvas', '', wrap);
    body.prepend(wrap);
    const ctx = cv.getContext('2d');
    const R = rng(1216);
    const small = innerWidth < 700;
    let W = 0, H = 0, dpr = 1, stars = [], shoot = [], nextShoot = 2.5, mx = -1e4, my = -1e4, colL = 0, colR = 0, glowL = null, glowT = null;
    const COL = ['236,244,240', '236,244,240', '190,220,255', '120,230,200', '180,240,106'];
    const dot = (rgb, size) => { const c = d.createElement('canvas'); c.width = c.height = size; const g = c.getContext('2d'), m = size / 2, gr = g.createRadialGradient(m, m, 0, m, m, m); gr.addColorStop(0, '#fff'); gr.addColorStop(.18, `rgba(${rgb},.9)`); gr.addColorStop(.45, `rgba(${rgb},.22)`); gr.addColorStop(1, `rgba(${rgb},0)`); g.fillStyle = gr; g.fillRect(0, 0, size, size); return c; };
    glowL = dot('180,240,106', 48); glowT = dot('120,230,200', 48);
    const size = () => {
      const r = cv.getBoundingClientRect();
      dpr = Math.min(devicePixelRatio || 1, small ? 1.75 : 2);
      W = cv.width = Math.round(r.width * dpr); H = cv.height = Math.round(r.height * dpr);
      const pr = prose.getBoundingClientRect();
      colL = (pr.left - r.left) * dpr; colR = (pr.right - r.left) * dpr;
      const n = Math.round(r.width * r.height / (small ? 5200 : 3600));
      stars = Array.from({ length: n }, () => {
        const layer = R() < .55 ? 0 : R() < .7 ? 1 : 2, m = Math.pow(R(), 3);
        const x = R() * W, r = (.45 + layer * .35 + m * .9) * dpr;
        return { x, y: R() * (H + 40 * dpr), l: layer, k: [.06, .16, .32][layer], r, a: (.22 + layer * .14 + m * .4) * (x > colL - 20 * dpr && x < colR + 20 * dpr ? .45 : 1), c: COL[Math.floor(R() * COL.length)], tw: R() < .3 ? .8 + R() * 2.4 : 0, ph: R() * 6.3 };
      });
      // звёзды одного цвета рисуются подряд: меньше переключений кисти
      stars.sort((p, q) => (p.c < q.c ? -1 : p.c > q.c ? 1 : 0));
      if (reduced) draw(0, 0);
    };
    // пока страницу не листают и указатель не двигается, небо перерисовывается реже: звёзды мерцают медленно
    let lastSy = -1, lastMx = 0, idle = 0;
    const draw = (dt, t) => {
      const sy = scrollY * dpr, HH = H + 40 * dpr;
      const still = sy === lastSy && mx === lastMx && !shoot.length && nextShoot > dt;
      lastSy = sy; lastMx = mx;
      if (still && !reduced && (idle += dt) < 1 / 15) { nextShoot -= dt; return; }
      dt = still ? idle + dt : dt; idle = 0;
      ctx.clearRect(0, 0, W, H);
      const near = [], R2 = (small ? 0 : 150 * dpr) ** 2;
      let col = '';
      for (const s of stars) {
        const y = ((s.y - sy * s.k) % HH + HH) % HH - 20 * dpr;
        let a = s.tw ? s.a * (.55 + .45 * Math.sin(t * s.tw + s.ph)) : s.a;
        if (R2) { const dx = s.x - mx, dy = y - my, dd = dx * dx + dy * dy; if (dd < R2) { a = Math.min(1, a + .5 * (1 - dd / R2)); near.push([s.x, y, dd]); } }
        if (s.c !== col) { col = s.c; ctx.fillStyle = `rgb(${col})`; }
        ctx.globalAlpha = a;
        if (s.r < 1.3 * dpr) { const z = s.r * 1.6; ctx.fillRect(s.x - z / 2, y - z / 2, z, z); }
        else { ctx.beginPath(); ctx.arc(s.x, y, s.r, 0, 6.2832); ctx.fill(); }
      }
      // созвездие у указателя: ближайшие звёзды соединяются, как нейроны
      if (near.length > 1) {
        near.sort((p, q) => p[2] - q[2]);
        const pts = near.slice(0, 9), lim = (110 * dpr) ** 2;
        ctx.lineWidth = dpr * .8; ctx.strokeStyle = 'rgb(120,230,200)';
        // каждая звезда соединяется с двумя ближайшими — получается созвездие, а не сетка
        const done = new Set();
        for (let i = 0; i < pts.length; i++) {
          const nb = pts.map((q, j) => [j, (q[0] - pts[i][0]) ** 2 + (q[1] - pts[i][1]) ** 2]).filter(([j, dd]) => j !== i && dd < lim).sort((p, q) => p[1] - q[1]).slice(0, 2);
          for (const [j, dd] of nb) {
            const key = i < j ? i * 16 + j : j * 16 + i;
            if (done.has(key)) continue; done.add(key);
            ctx.globalAlpha = .34 * (1 - dd / lim) * (1 - Math.sqrt(pts[i][2]) / (150 * dpr));
            ctx.beginPath(); ctx.moveTo(pts[i][0], pts[i][1]); ctx.lineTo(pts[j][0], pts[j][1]); ctx.stroke();
          }
        }
        const z = 9 * dpr; ctx.globalAlpha = .9; ctx.drawImage(glowT, pts[0][0] - z, pts[0][1] - z, z * 2, z * 2);
      }
      // падающие звёзды
      if (!reduced) {
        nextShoot -= dt;
        if (nextShoot <= 0) {
          const left = R() < .5, len = (90 + R() * 90) * dpr, room = colL > 160 * dpr;
          const x = !room ? R() * W : left ? R() * colL * .8 : colR + R() * Math.max(0, W - colR);
          shoot.push({ x, y: R() * H * .5, vx: (left ? -1 : 1) * (420 + R() * 220) * dpr, vy: (240 + R() * 140) * dpr, len, t: 0, life: .7 + R() * .4, k: room ? 1 : .5 });
          nextShoot = 3.5 + R() * 5;
        }
        ctx.lineCap = 'round';
        for (let i = shoot.length - 1; i >= 0; i--) {
          const m = shoot[i]; m.t += dt;
          if (m.t > m.life) { shoot.splice(i, 1); continue; }
          const x = m.x + m.vx * m.t, y = m.y + m.vy * m.t, v = Math.hypot(m.vx, m.vy), tx = x - m.vx / v * m.len, ty = y - m.vy / v * m.len;
          const f = Math.sin(Math.PI * m.t / m.life);
          const gr = ctx.createLinearGradient(tx, ty, x, y);
          gr.addColorStop(0, 'rgba(236,244,240,0)'); gr.addColorStop(1, 'rgba(236,244,240,.85)');
          ctx.globalAlpha = f * m.k; ctx.strokeStyle = gr; ctx.lineWidth = 1.4 * dpr;
          ctx.beginPath(); ctx.moveTo(tx, ty); ctx.lineTo(x, y); ctx.stroke();
          const z = 7 * dpr; ctx.drawImage(glowL, x - z, y - z, z * 2, z * 2);
        }
      }
      ctx.globalAlpha = 1;
    };
    body.addEventListener('pointermove', (e) => { if (e.pointerType === 'mouse') { const r = cv.getBoundingClientRect(); mx = (e.clientX - r.left) * dpr; my = (e.clientY - r.top) * dpr; } }, { passive: true });
    body.addEventListener('pointerleave', () => { mx = my = -1e4; });
    let cw = 0, ch = 0;
    new ResizeObserver(() => { const r = cv.getBoundingClientRect(); if (Math.abs(r.width - cw) > 1 || Math.abs(r.height - ch) > 80) { cw = r.width; ch = r.height; size(); } }).observe(cv);
    size();
    if (reduced) addEventListener('scroll', () => draw(0, 0), { passive: true });
    else loop(wrap, draw);
  }

  /* ---------- нейрон как созвездие ---------- */
  $$('.jcosmo[data-cosmo="neuron"] .jcosmo__art', prose).forEach((art) => {
    const R = rng(77);
    const s = svg('svg', { viewBox: '0 0 760 320', class: 'jneuron', 'aria-hidden': 'true' }, art);
    const defs = svg('defs', {}, s);
    const f = svg('filter', { id: 'jnGlow', x: '-200%', y: '-200%', width: '500%', height: '500%' }, defs);
    svg('feGaussianBlur', { stdDeviation: 3, result: 'b' }, f);
    const fm = svg('feMerge', {}, f); svg('feMergeNode', { in: 'b' }, fm); svg('feMergeNode', { in: 'SourceGraphic' }, fm);
    const rg = svg('radialGradient', { id: 'jnSoma' }, defs);
    svg('stop', { offset: 0, 'stop-color': '#fff' }, rg); svg('stop', { offset: .35, 'stop-color': 'rgb(120,230,200)', 'stop-opacity': .7 }, rg); svg('stop', { offset: 1, 'stop-color': 'rgb(120,230,200)', 'stop-opacity': 0 }, rg);
    // фон: мелкие звёзды
    const bgS = svg('g', { class: 'jn-bg' }, s);
    for (let i = 0; i < 70; i++) svg('circle', { cx: (R() * 760).toFixed(1), cy: (R() * 320).toFixed(1), r: (.5 + Math.pow(R(), 3) * 1.3).toFixed(2), style: `--tw:${(2 + R() * 4).toFixed(1)}s;--ph:${(-R() * 4).toFixed(1)}s` }, bgS);
    const gLn = svg('g', { class: 'jn-ln' }, s), gSt = svg('g', { class: 'jn-st' }, s), gP = svg('g', { class: 'jn-pulse', filter: 'url(#jnGlow)' }, s);
    let order = 0;
    const path = (dStr, cls = '') => svg('path', { d: dStr, class: 'ln ' + cls, pathLength: 1, style: `--d:${(order++ * .022).toFixed(2)}s` }, gLn);
    const star = (x, y, r = 2.2, cls = '') => svg('circle', { cx: x.toFixed(1), cy: y.toFixed(1), r, class: 'st ' + cls }, gSt);
    const sample = (p, n = 18) => { const L = p.getTotalLength(), out = []; for (let i = 0; i <= n; i++) { const q = p.getPointAtLength(L * i / n); out.push([q.x, q.y]); } return out; };

    // дендриты: ветвятся от тела клетки; сигнал по ним идёт от кончиков к телу
    const tips = [];
    function grow(x, y, ang, len, depth, chain) {
      const x2 = x + Math.cos(ang) * len, y2 = y + Math.sin(ang) * len, bend = (R() - .5) * len * .5;
      const mx = (x + x2) / 2 - Math.sin(ang) * bend, my = (y + y2) / 2 + Math.cos(ang) * bend;
      const p = path(`M${x.toFixed(1)} ${y.toFixed(1)}Q${mx.toFixed(1)} ${my.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`);
      const ch = [p, ...chain];
      if (depth > 0 && x2 > 14 && x2 < 746 && y2 > 14 && y2 < 306) {
        star(x2, y2, 1.6, 'node');
        const sp = .34 + R() * .22;
        grow(x2, y2, ang - sp, len * (.62 + R() * .14), depth - 1, ch);
        grow(x2, y2, ang + sp, len * (.62 + R() * .14), depth - 1, ch);
      } else tips.push({ st: star(x2, y2, 2 + R() * 1.2, 'tip'), chain: ch });
    }
    const A = [190, 160], Bn = [676, 150];
    [[-2.6, 74], [-2.05, 70], [-3.05, 66], [2.55, 72], [2.0, 64], [-1.45, 58], [1.4, 56]].forEach(([a, l]) => grow(A[0] + Math.cos(a) * 14, A[1] + Math.sin(a) * 14, a, l, 2, []));
    // аксон с узлами (как бусины миелина) и окончания
    const axon = path('M206 162C276 128 330 206 404 170S520 138 574 158', 'axon');
    svg('path', { d: axon.getAttribute('d'), class: 'myel', pathLength: 1 }, gLn);
    const terms = [[612, 112], [626, 146], [624, 180], [606, 214]].map(([x, y]) => { const p = path(`M574 158Q${(574 + x) / 2 + 6} ${(158 + y) / 2} ${x} ${y}`); return { p, st: star(x, y, 2.6, 'bouton') }; });
    // второй нейрон: его дендриты подходят к окончаниям через щель
    const bTips = [[640, 106], [650, 142], [648, 178], [634, 210]];
    const bD = bTips.map(([x, y]) => path(`M${x} ${y}Q${(x + Bn[0]) / 2} ${(y + Bn[1]) / 2 + (y - Bn[1]) * .25} ${Bn[0] - 12} ${Bn[1] + (y - Bn[1]) * .2}`));
    bTips.forEach(([x, y]) => star(x, y, 1.8, 'tip'));
    [[-1.95, 66], [-1.35, 58], [1.3, 60], [1.85, 64]].forEach(([a, l]) => grow(Bn[0] + Math.cos(a) * 14, Bn[1] + Math.sin(a) * 14, a, l, 1, []));
    const bAx = path(`M${Bn[0] + 14} ${Bn[1] + 4}C724 176 742 214 760 236`, 'axon');
    // тела клеток
    const soma = (x, y) => { const g = svg('g', { class: 'soma', transform: `translate(${x} ${y})` }, gSt); svg('circle', { r: 30, fill: 'url(#jnSoma)', class: 'halo' }, g); svg('circle', { r: 6.5, class: 'core' }, g); return g; };
    const sA = soma(...A), sB = soma(...Bn);
    // узлы аксона
    const ax = sample(axon, 60), nodes = [8, 17, 26, 35, 44, 53].map((i) => ({ p: ax[i], st: star(ax[i][0], ax[i][1], 2.4, 'ranvier') }));
    if (reduced) { art.classList.add('on'); return; }

    // импульсы
    const pool = Array.from({ length: 14 }, () => svg('circle', { r: 3, class: 'p', cx: -999, cy: -999 }, gP));
    const flash = (el, k = 2.2) => el.animate([{ transform: 'scale(1)', opacity: 1 }, { transform: `scale(${k})`, opacity: 1, offset: .25 }, { transform: 'scale(1)', opacity: .85 }], { duration: 700, easing: 'cubic-bezier(.2,.8,.2,1)' });
    const flashSoma = (g) => { flash(g.children[0], 1.6); flash(g.children[1], 1.7); };
    const chainPts = (ch) => ch.flatMap((p) => { if (!p.__s) p.__s = sample(p, 14); return [...p.__s].reverse(); });
    const tasks = [];
    const go = (pts, t0, dur, done) => tasks.push({ pts, t0, dur, done, dot: null });
    let T = 0, nextCycle = 1.8;
    function cycle() {
      const pick = tips.slice().sort(() => R() - .5).slice(0, 4);
      pick.forEach((tp, i) => { flash(tp.st, 2.6); go(chainPts(tp.chain), T + i * .12, .9, null); });
      const tS = T + .36 + .9;
      go([], tS, 0, () => {
        flashSoma(sA);
        // скачки по узлам аксона
        const hops = [ax[0], ...nodes.map((n) => n.p), ax[60]];
        hops.slice(1).forEach((p, i) => go([hops[i], p], T + i * .13, .13, () => { if (nodes[i]) flash(nodes[i].st, 2.4); }));
        const tE = T + (hops.length - 1) * .13;
        terms.forEach((tm) => go(sample(tm.p, 8), tE, .28, () => {
          flash(tm.st, 2.6);
          const k = terms.indexOf(tm), b = bD[k];
          const from = [Number(tm.st.getAttribute('cx')), Number(tm.st.getAttribute('cy'))];
          go([from, bTips[k]], T, .12, () => go(sample(b, 10), T, .45, k === 0 ? () => { flashSoma(sB); go(sample(bAx, 12), T, .6, null); } : null));
        }));
      });
    }
    loop(art, (dt) => {
      T += dt;
      nextCycle -= dt;
      if (nextCycle <= 0 && art.classList.contains('on')) { cycle(); nextCycle = 3.6 + R() * 1.2; }
      let k = 0;
      for (let i = tasks.length - 1; i >= 0; i--) {
        const q = tasks[i];
        if (T < q.t0) continue;
        const u = q.dur ? clamp((T - q.t0) / q.dur, 0, 1) : 1;
        if (q.pts.length > 1 && k < pool.length) {
          const pos = ease(u) * (q.pts.length - 1), j = Math.min(q.pts.length - 2, Math.floor(pos)), f = pos - j;
          const c = pool[k++];
          c.setAttribute('cx', (q.pts[j][0] + (q.pts[j + 1][0] - q.pts[j][0]) * f).toFixed(1));
          c.setAttribute('cy', (q.pts[j][1] + (q.pts[j + 1][1] - q.pts[j][1]) * f).toFixed(1));
        }
        if (u >= 1) { tasks.splice(i, 1); if (q.done) q.done(); }
      }
      for (; k < pool.length; k++) pool[k].setAttribute('cx', -999);
    });
    once([art], () => art.classList.add('on'), .35);
  });

  /* ---------- спутник на орбите цитаты ---------- */
  $$('.jquote', prose).forEach((q) => { const o = html('span', 'jq-orbit', q); o.setAttribute('aria-hidden', 'true'); html('i', '', o); const o2 = html('span', 'jq-orbit jq-orbit--far', q); o2.setAttribute('aria-hidden', 'true'); html('i', '', o2); });

  /* ---------- маленькие созвездия в карточках ---------- */
  const MINI = [
    [[[8, 40], [24, 22], [42, 30], [58, 12], [74, 20]], [[0, 1], [1, 2], [2, 3], [3, 4]]],
    [[[10, 14], [30, 30], [50, 16], [66, 34], [46, 44]], [[0, 1], [1, 2], [2, 3], [3, 4], [4, 1]]],
    [[[40, 6], [40, 26], [40, 46], [16, 22], [64, 22]], [[0, 1], [1, 2], [3, 1], [1, 4]]],
    [[[8, 30], [28, 12], [50, 18], [70, 8], [62, 38], [36, 42]], [[0, 1], [1, 2], [2, 3], [2, 4], [4, 5], [5, 0]]],
  ];
  const cards = $$('.jfacts > div', prose);
  cards.forEach((c, i) => {
    const [pts, e] = MINI[i % MINI.length];
    const g = svg('svg', { viewBox: '0 0 80 52', class: 'jfc', 'aria-hidden': 'true' }, c);
    const dd = e.map(([a, b]) => `M${pts[a][0]} ${pts[a][1]}L${pts[b][0]} ${pts[b][1]}`).join('');
    svg('path', { d: dd, class: 'jfc__ln', pathLength: 1 }, g);
    svg('path', { d: dd, class: 'jfc__run', pathLength: 1 }, g);
    pts.forEach(([x, y], k) => svg('circle', { cx: x, cy: y, r: k % 2 ? 1.6 : 2.1, class: 'jfc__st', style: `--k:${k}` }, g));
  });
  once(cards, (c) => c.classList.add('on'), .5);

  /* ---------- планета с орбитами у блока «Хотите подключиться?» ---------- */
  $$('.jjoin', prose).forEach((j) => {
    j.classList.add('has-orbits');
    const s = svg('svg', { viewBox: '-230 -230 460 460', class: 'jorbits', 'aria-hidden': 'true' });
    j.prepend(s);
    const defs = svg('defs', {}, s);
    const pg = svg('radialGradient', { id: 'jpPlanet', cx: .36, cy: .3, r: .8 }, defs);
    [[0, '#effbe4'], [.18, 'rgb(180,240,106)'], [.55, 'rgb(40,120,100)'], [1, '#07100d']].forEach(([o, c]) => svg('stop', { offset: o, 'stop-color': c }, pg));
    const hg = svg('radialGradient', { id: 'jpHalo' }, defs);
    [[0, 'rgb(120,230,200)', .35], [1, 'rgb(120,230,200)', 0]].forEach(([o, c, a]) => svg('stop', { offset: o, 'stop-color': c, 'stop-opacity': a }, hg));
    const R = rng(5);
    const sg = svg('g', { class: 'jo-stars' }, s);
    for (let i = 0; i < 28; i++) { const a = R() * 6.283, r = 60 + R() * 170; svg('circle', { cx: (Math.cos(a) * r).toFixed(1), cy: (Math.sin(a) * r).toFixed(1), r: (.6 + R() * 1.1).toFixed(2), style: `--tw:${(2 + R() * 3).toFixed(1)}s;--ph:${(-R() * 3).toFixed(1)}s` }, sg); }
    svg('circle', { r: 128, class: 'jo-orb' }, s);
    svg('circle', { r: 218, class: 'jo-orb jo-orb--far' }, s);
    const ell = 'M-176 0A176 58 0 1 0 176 0A176 58 0 1 0 -176 0';
    svg('path', { d: ell, class: 'jo-orb jo-orb--ell', transform: 'rotate(-22)' }, s);
    svg('circle', { r: 70, fill: 'url(#jpHalo)' }, s);
    // кольцо планеты: задняя половина — за планетой, передняя — перед ней
    svg('path', { d: 'M-58 0A58 15 0 0 1 58 0', class: 'jo-ring', transform: 'rotate(-18)' }, s);
    svg('circle', { r: 34, fill: 'url(#jpPlanet)', class: 'jo-planet' }, s);
    svg('path', { d: 'M58 0A58 15 0 0 1 -58 0', class: 'jo-ring', transform: 'rotate(-18)' }, s);
    if (reduced) return;
    const moon = (cls, pathD, dur, rot, rev) => {
      const g = svg('g', rot ? { transform: `rotate(${rot})` } : {}, s);
      const c = svg('circle', { r: cls === 'jo-sat' ? 4 : 3, class: cls }, g);
      svg('animateMotion', { dur: dur + 's', repeatCount: 'indefinite', path: pathD, keyPoints: rev ? '1;0' : '0;1', keyTimes: '0;1', calcMode: 'linear' }, c);
    };
    moon('jo-sat', 'M128 0A128 128 0 1 1 -128 0A128 128 0 1 1 128 0', 16, 0);
    moon('jo-sat jo-sat--w', ell, 9, -22, true);
    moon('jo-moon', 'M218 0A218 218 0 1 1 -218 0A218 218 0 1 1 218 0', 44, 0, true);
  });
})();
