/* Космос с нейронами — сцена журнала (запись про ИИ и её обложка в ленте).
 * Галактика, в которой звёзды — нейроны: спиральные рукава собраны из связей, по ним бегут сигналы,
 * сработавший нейрон вспыхивает искрой ✦ (фирменный блик). Часть «фоновых звёзд» — тоже нейроны:
 * когда до них доходит сигнал, видно тонкий аксон, и звезда вспыхивает. Метеор, долетев до рукава, запускает цепочку.
 * На небе по очереди проступают созвездия: линии прорисовываются, по ним бежит сигнал, как по аксону, потом созвездие гаснет.
 * Наведение и касание будят нейроны. В режиме «меньше движения» — один неподвижный кадр.
 *
 * BlikCosmos.mount(canvas, { mini, seed, hit, layout })
 *   mini   — облегчённая версия для обложки карточки
 *   hit    — элемент, на котором ловим указатель (по умолчанию — canvas)
 *   layout — 'hero' | 'cover'
 */
(() => {
  const TAU = Math.PI * 2;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const easeOut = (x) => 1 - Math.pow(1 - x, 3);

  function rng(seed) { let s = (seed >>> 0) || 1; return () => ((s = (Math.imul(s, 1664525) + 1013904223) >>> 0) / 4294967296); }
  const gauss = (r) => { let u = 0; while (!u) u = r(); return Math.sqrt(-2 * Math.log(u)) * Math.cos(TAU * r()); };

  const mk = (w, h) => { const c = document.createElement('canvas'); c.width = Math.max(1, Math.ceil(w)); c.height = Math.max(1, Math.ceil(h || w)); return c; };
  // мягкое свечение
  function glow(size, rgb, core = 1) {
    const c = mk(size), g = c.getContext('2d'), m = size / 2, gr = g.createRadialGradient(m, m, 0, m, m, m);
    gr.addColorStop(0, `rgba(255,255,255,${core})`);
    gr.addColorStop(.12, `rgba(${rgb},${.9 * core})`);
    gr.addColorStop(.35, `rgba(${rgb},.28)`);
    gr.addColorStop(1, `rgba(${rgb},0)`);
    g.fillStyle = gr; g.fillRect(0, 0, size, size);
    return c;
  }
  // искра ✦ — тот же контур, что у иконки сайта, с длинными тонкими лучами
  const SPARK = new Path2D('M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z');
  function spark(size, rgb) {
    const c = mk(size), g = c.getContext('2d'), m = size / 2;
    g.globalCompositeOperation = 'lighter';
    for (const v of [0, 1]) {
      const gr = v ? g.createLinearGradient(m, 0, m, size) : g.createLinearGradient(0, m, size, m);
      gr.addColorStop(0, `rgba(${rgb},0)`); gr.addColorStop(.5, `rgba(255,255,255,.9)`); gr.addColorStop(1, `rgba(${rgb},0)`);
      g.fillStyle = gr;
      const t = Math.max(1, size * .012);
      v ? g.fillRect(m - t / 2, 0, t, size) : g.fillRect(0, m - t / 2, size, t);
    }
    const s = size * .3 / 24;
    g.save(); g.translate(m - 12 * s, m - 12 * s); g.scale(s, s);
    g.shadowColor = `rgb(${rgb})`; g.shadowBlur = 14 / s;
    g.fillStyle = '#fff'; g.fill(SPARK);
    g.restore();
    const gr = g.createRadialGradient(m, m, 0, m, m, m * .5);
    gr.addColorStop(0, `rgba(${rgb},.35)`); gr.addColorStop(1, `rgba(${rgb},0)`);
    g.fillStyle = gr; g.fillRect(0, 0, size, size);
    return c;
  }

  const TEAL = '120,230,200', LIME = '180,240,106', WHITE = '236,244,240', ICE = '190,220,255', WARM = '255,232,200';
  const SPR = {};
  function sprites() {
    if (SPR.teal) return SPR;
    SPR.teal = glow(64, TEAL); SPR.lime = glow(64, LIME); SPR.white = glow(64, WHITE); SPR.ice = glow(48, ICE, .8); SPR.warm = glow(48, WARM, .8);
    SPR.sparkTeal = spark(160, TEAL); SPR.sparkLime = spark(160, LIME);
    SPR.core = glow(256, TEAL, .55);
    const ring = mk(128), g = ring.getContext('2d');
    g.strokeStyle = `rgba(${LIME},.9)`; g.lineWidth = 2; g.shadowColor = `rgb(${LIME})`; g.shadowBlur = 10;
    g.beginPath(); g.arc(64, 64, 52, 0, TAU); g.stroke();
    SPR.ring = ring;
    return SPR;
  }

  // созвездия: точки в единичном квадрате и линии между ними
  const SHAPES = [
    { p: [[0, .62], [.17, .44], [.34, .5], [.5, .36], [.74, .4], [.86, .12], [1, .32], [.88, .6]], e: [[0, 1], [1, 2], [2, 3], [3, 4], [4, 5], [5, 6], [6, 7], [7, 4]] },      // ковш
    { p: [[0, .2], [.24, .66], [.48, .34], [.74, .72], [1, .28]], e: [[0, 1], [1, 2], [2, 3], [3, 4]] },                                                 // «W»
    { p: [[.5, 0], [.5, .3], [.5, .58], [.5, 1], [.08, .36], [.28, .33], [.72, .27], [.94, .22]], e: [[0, 1], [1, 2], [2, 3], [4, 5], [5, 1], [1, 6], [6, 7]] }, // крест
    { p: [[.08, .5], [.3, .2], [.56, .08], [.84, .22], [.96, .52], [.74, .7], [.48, .56], [.3, .84]], e: [[0, 1], [1, 2], [2, 3], [3, 4], [4, 5], [5, 6], [6, 1], [6, 7]] }, // «нейрон»
  ];

  function mount(canvas, opt = {}) {
    if (!canvas || canvas.__cosmos) return canvas && canvas.__cosmos;
    const ctx = canvas.getContext('2d');
    if (!ctx) return null;
    const S = sprites();
    const mini = !!opt.mini;
    const hit = opt.hit || canvas;
    const R = rng(opt.seed || 20261216);
    const small = Math.min(innerWidth, innerHeight) < 700;

    /* ---------- галактика-нейросеть ---------- */
    const N = mini ? 76 : small ? 104 : 156;
    const SAT = mini ? 8 : small ? 14 : 22;     // «звёзды» вне диска — тоже нейроны
    const ARMS = 3, TWIST = 2.7;
    const nodes = [];
    for (let i = 0; i < N; i++) {
      let x, y, z, kind;
      if (i < N * .17) {                  // ядро
        const r = Math.abs(gauss(R)) * .15, a = R() * TAU;
        x = Math.cos(a) * r; y = Math.sin(a) * r; z = gauss(R) * .06; kind = 'core';
      } else {                            // рукава
        const arm = i % ARMS, t = Math.pow(R(), .8), r = .14 + t * .94;
        const th = arm * TAU / ARMS + r * TWIST + gauss(R) * .16;
        const j = .03 + r * .055;
        x = Math.cos(th) * r + gauss(R) * j; y = Math.sin(th) * r + gauss(R) * j; z = gauss(R) * .045 * (1.25 - r); kind = 'arm';
      }
      nodes.push({ x, y, z, kind, rr: Math.hypot(x, y) });
    }
    for (let i = 0; i < SAT; i++) {
      const a = R() * TAU, r = 1.25 + R() * .75;
      nodes.push({ x: Math.cos(a) * r, y: Math.sin(a) * r, z: (R() - .5) * 1.4, kind: 'sat', rr: r });
    }
    nodes.forEach((n) => {
      n.big = n.kind === 'core' ? R() < .3 : n.kind === 'arm' ? R() < .12 : 0;
      n.act = 0; n.cool = 0; n.tw = R() * TAU; n.tws = .6 + R() * 1.6;
      n.tint = n.kind === 'sat' ? (R() < .5 ? 'ice' : 'warm') : n.kind === 'core' ? 'white' : (R() < .25 ? 'lime' : 'teal');
      n.born = n.kind === 'sat' ? 1.8 + R() * 1.2 : .15 + n.rr * 1.5 + R() * .35;
      n.links = []; n.sx = 0; n.sy = 0; n.sz = 0; n.p = 1; n.k = 0;
    });

    // связи: несколько ближайших соседей + длинные аксоны от ядра; спутники — к ближайшему нейрону рукава
    const edges = [];
    const has = new Set();
    const link = (a, b, axon = false) => {
      const key = a < b ? a + ':' + b : b + ':' + a;
      if (a === b || has.has(key)) return;
      has.add(key);
      const A = nodes[a], B = nodes[b];
      const e = { a, b, len: Math.hypot(A.x - B.x, A.y - B.y, A.z - B.z), heat: 0, axon, born: Math.max(A.born, B.born) + .1 };
      edges.push(e); A.links.push(e); B.links.push(e);
    };
    for (let i = 0; i < N; i++) {
      const A = nodes[i], d = [];
      for (let j = 0; j < N; j++) if (j !== i) { const B = nodes[j]; d.push([(A.x - B.x) ** 2 + (A.y - B.y) ** 2 + (A.z - B.z) ** 2, j]); }
      d.sort((p, q) => p[0] - q[0]);
      const k = A.kind === 'core' ? 3 : 2;
      for (let m = 0; m < k; m++) if (d[m][0] < (A.kind === 'sat' ? 0 : .05)) link(i, d[m][1]);
      if (A.kind === 'arm' && R() < .18 && d[2] && d[2][0] < .08) link(i, d[2][1]);
    }
    for (let i = 0; i < ARMS * 2; i++) {             // аксоны: ядро → рукава
      const c = Math.floor(R() * N * .17), far = nodes.map((n, j) => [n, j]).filter(([n]) => n.kind === 'arm' && n.rr > .45 && n.rr < .75);
      if (far.length) link(c, far[Math.floor(R() * far.length)][1], true);
    }
    for (let i = N; i < N + SAT; i++) {
      const A = nodes[i];
      let best = -1, bd = 1e9;
      for (let j = 0; j < N; j++) { const B = nodes[j]; if (B.kind !== 'arm') continue; const dd = (A.x - B.x) ** 2 + (A.y - B.y) ** 2 + (A.z - B.z) ** 2; if (dd < bd) { bd = dd; best = j; } }
      if (best >= 0) link(i, best, true);
    }

    // звёздная пыль: тело галактики, из которого «вырастают» нейроны
    const DUST = mini ? 340 : small ? 720 : 1300;
    const dust = new Float32Array(DUST * 4), dp = new Float32Array(DUST * 3);
    for (let i = 0; i < DUST; i++) {
      let x, y, z;
      if (R() < .2) { const r = Math.abs(gauss(R)) * .2, a = R() * TAU; x = Math.cos(a) * r; y = Math.sin(a) * r; z = gauss(R) * .07; }
      else {
        const arm = i % ARMS, t = Math.pow(R(), .7), r = .08 + t * 1.06;
        const th = arm * TAU / ARMS + r * TWIST + gauss(R) * .2, j = .02 + r * .075;
        x = Math.cos(th) * r + gauss(R) * j; y = Math.sin(th) * r + gauss(R) * j; z = gauss(R) * .05 * (1.2 - r);
      }
      dust[i * 4] = x; dust[i * 4 + 1] = y; dust[i * 4 + 2] = z; dust[i * 4 + 3] = .2 + Math.pow(R(), 2.2) * .8;
    }

    // светящееся тело галактики: рисуем один раз «сверху», в кадре — одной картинкой с поворотом и наклоном
    const GS = mini ? 512 : small ? 768 : 1024, GR = 1.3;
    const body = mk(GS);
    {
      const g = body.getContext('2d'), toPx = (v) => (v / GR * .5 + .5) * GS;
      g.globalCompositeOperation = 'lighter';
      const Rg = rng((opt.seed || 7) + 5);
      const n = mini ? 1300 : 2600;
      for (let i = 0; i < n; i++) {
        let x, y;
        if (Rg() < .14) { const r = Math.abs(gauss(Rg)) * .17, a = Rg() * TAU; x = Math.cos(a) * r; y = Math.sin(a) * r; }
        else {
          const arm = i % ARMS, t = Math.pow(Rg(), .75), r = .06 + t * 1.1;
          const th = arm * TAU / ARMS + r * TWIST + gauss(Rg) * .17, j = .025 + r * .07;
          x = Math.cos(th) * r + gauss(Rg) * j; y = Math.sin(th) * r + gauss(Rg) * j;
        }
        const rr = Math.hypot(x, y), z = GS * (.012 + Rg() * .03) * (1.2 - Math.min(1, rr) * .5);
        g.globalAlpha = (.022 + Rg() * .045) * (1.1 - Math.min(1, rr) * .55) * (rr < .25 ? .45 : 1);
        g.drawImage(Rg() < .1 ? S.white : Rg() < .1 ? S.lime : S.teal, toPx(x) - z, toPx(y) - z, z * 2, z * 2);
      }
      g.globalAlpha = 1;
      const m = GS / 2, gr = g.createRadialGradient(m, m, 0, m, m, GS * .1);
      gr.addColorStop(0, 'rgba(255,255,250,.6)'); gr.addColorStop(.25, `rgba(${TEAL},.22)`); gr.addColorStop(1, `rgba(${TEAL},0)`);
      g.fillStyle = gr; g.fillRect(0, 0, GS, GS);
    }

    /* ---------- размеры и фон ---------- */
    let W = 0, H = 0, dpr = 1, cx = 0, cy = 0, sc = 1, bg = null, stars = null, twinkles = [], margin = 0, slots = [], wideL = true;
    function layout() {
      const r = canvas.getBoundingClientRect();
      const cap = mini ? 1.5 : small ? 1.75 : 2;
      dpr = Math.min(devicePixelRatio || 1, cap);
      W = Math.max(1, Math.round(r.width * dpr)); H = Math.max(1, Math.round(r.height * dpr));
      canvas.width = W; canvas.height = H;
      const wide = wideL = r.width >= 900;
      if (opt.layout === 'cover' || mini) { cx = W * .5; cy = H * .52; sc = Math.min(W * .5, H * 1.05); }
      else if (wide) { cx = W * .66; cy = H * .5; sc = Math.min(W * .36, H * .82); }
      else { cx = W * .5; cy = Math.min(H * .34, (92 + r.width * .4) * dpr); sc = Math.min(W * .58, H * .5); }
      margin = Math.round(Math.max(W, H) * .03);
      // свободные участки неба: справа сверху, справа снизу, под галактикой; на узком экране — по углам над текстом
      slots = (wide ? [[.8, .17, .2], [.9, .72, .17], [.5, .84, .16], [.6, .1, .15]] : [[.24, .18, .22], [.8, .15, .2], [.8, .4, .18]])
        .map(([x, y, s]) => ({ x: x * W, y: y * H, s: s * Math.min(W, H * 1.6) }));
      paintSky();
    }

    function paintSky() {
      // туманности — в половинном разрешении, потом растягиваем: так они мягче и дешевле
      const bw = Math.ceil((W + margin * 2) / 2), bh = Math.ceil((H + margin * 2) / 2);
      bg = mk(bw, bh);
      const g = bg.getContext('2d');
      g.fillStyle = '#07090b'; g.fillRect(0, 0, bw, bh);
      const gx = (cx + margin) / 2, gy = (cy + margin) / 2, gs = sc / 2;
      const blob = (x, y, r, rgb, a) => { const gr = g.createRadialGradient(x, y, 0, x, y, r); gr.addColorStop(0, `rgba(${rgb},${a})`); gr.addColorStop(1, `rgba(${rgb},0)`); g.fillStyle = gr; g.fillRect(x - r, y - r, r * 2, r * 2); };
      const Rs = rng((opt.seed || 7) + 99);
      blob(gx, gy, gs * 1.9, '40,90,120', .32);
      blob(gx, gy, gs * .9, TEAL, .1);
      for (let i = 0; i < (mini ? 14 : 26); i++) {            // облака вдоль диагонали галактики
        const t = Rs() * 2 - 1, x = gx + t * gs * 2.4 + gauss(Rs) * gs * .35, y = gy - t * gs * .9 + gauss(Rs) * gs * .35;
        const pal = Rs();
        blob(x, y, gs * (.25 + Rs() * .7), pal < .45 ? TEAL : pal < .7 ? '60,80,170' : pal < .85 ? LIME : '110,70,170', .035 + Rs() * .05);
      }
      blob(bw * .08, bh * .1, Math.max(bw, bh) * .45, '40,60,140', .12);
      blob(bw * .95, bh * .95, Math.max(bw, bh) * .4, '30,90,80', .1);
      // края — в цвет страницы, чтобы сцена перетекала в фон сайта
      const vg = g.createRadialGradient(gx, gy, Math.min(bw, bh) * .3, bw / 2, bh / 2, Math.max(bw, bh) * .75);
      vg.addColorStop(0, 'rgba(9,11,10,0)'); vg.addColorStop(1, 'rgba(9,11,10,.85)');
      g.fillStyle = vg; g.fillRect(0, 0, bw, bh);

      // неподвижные звёзды — в полном разрешении
      const sw = W + margin * 2, sh = H + margin * 2;
      stars = mk(sw, sh);
      const s = stars.getContext('2d');
      const n = Math.round(sw * sh / (dpr * dpr) / (mini ? 900 : 1500));
      for (let i = 0; i < n; i++) {
        const x = Rs() * sw, y = Rs() * sh, m = Math.pow(Rs(), 3), r = (.35 + m * 1.1) * dpr, a = .18 + m * .75;
        const c = Rs(); s.fillStyle = `rgba(${c < .7 ? WHITE : c < .85 ? ICE : WARM},${a})`;
        s.beginPath(); s.arc(x, y, r, 0, TAU); s.fill();
      }
      // несколько ярких звёзд с лучами
      for (let i = 0; i < (mini ? 2 : 7); i++) {
        const x = Rs() * sw, y = Rs() * sh, z = (18 + Rs() * 30) * dpr;
        s.globalAlpha = .45 + Rs() * .35; s.drawImage(Rs() < .5 ? S.sparkTeal : S.sparkLime, x - z / 2, y - z / 2, z, z); s.globalAlpha = 1;
      }
      twinkles = Array.from({ length: mini ? 24 : small ? 60 : 110 }, () => ({ x: Rs() * sw, y: Rs() * sh, r: (2 + Math.pow(Rs(), 2) * 7) * dpr, ph: Rs() * TAU, sp: .5 + Rs() * 2.2, t: Rs() < .7 ? 'white' : Rs() < .5 ? 'ice' : 'warm' }));
    }

    /* ---------- сигналы, метеоры, вспышки ---------- */
    const signals = [], meteors = [], rings = [];
    const MAXSIG = mini ? 26 : 80;
    function fire(n, gen = 0, power = 1) {
      if (n.cool > 0) { n.act = Math.max(n.act, .35); return; }
      n.act = Math.min(1.4, Math.max(n.act, power)); n.cool = .55;
      const p = gen === 0 ? .95 : .7 * Math.pow(.84, gen);
      for (const e of n.links) {
        if (signals.length >= MAXSIG) break;
        if (R() > (e.axon ? p * .8 : p)) continue;
        const from = nodes[e.a] === n ? e.a : e.b, to = from === e.a ? e.b : e.a;
        signals.push({ e, from, to, t: 0, dur: (e.axon ? .9 : .32) + e.len * 1.6, gen });
      }
    }
    function nearest(x, y, maxD) {
      let best = null, bd = maxD * maxD;
      for (const n of nodes) { if (n.k < .5) continue; const d = (n.sx - x) ** 2 + (n.sy - y) ** 2; if (d < bd) { bd = d; best = n; } }
      return best;
    }

    /* ---------- созвездия ---------- */
    const cons = [];
    let nextCons = 1.2, consN = 0, slotN = 0;
    const consR = rng((opt.seed || 7) + 404);
    function addCons(at, born) {
      const sh = SHAPES[consN++ % SHAPES.length], sl = slots[slotN++ % slots.length];
      if (!sl) return;
      const rot = (consR() - .5) * .9, c = Math.cos(rot), s = Math.sin(rot), sz = sl.s;
      const pts = sh.p.map(([u, v]) => { const x = (u - .5) * sz, y = (v - .5) * sz * .7; return { x: sl.x + x * c - y * s, y: sl.y + x * s + y * c, b: .6 + consR() * .4 }; });
      cons.push({ pts, e: sh.e, t0: born, life: 9.5, pulse: 0 });
    }
    function consStep(dt) {
      if (mini || !slots.length) return;
      for (let i = cons.length - 1; i >= 0; i--) if (time - cons[i].t0 > cons[i].life) cons.splice(i, 1);
      nextCons -= dt;
      if (nextCons <= 0 && cons.length < 2) { addCons(slotN, time); nextCons = 4.2 + consR() * 2.4; }
    }
    function consDraw(ox, oy) {
      for (const k of cons) {
        const a = time - k.t0, n = k.e.length;
        const fade = clamp(a / .8, 0, 1) * clamp((k.life - a) / 1.4, 0, 1);
        if (fade <= 0) continue;
        // линии прорисовываются по очереди
        ctx.lineWidth = Math.max(.8, dpr * .8);
        for (let j = 0; j < n; j++) {
          const g = reduced ? 1 : clamp((a - .4 - j * .22) / .5, 0, 1);
          if (g <= 0) break;
          const A = k.pts[k.e[j][0]], B = k.pts[k.e[j][1]];
          ctx.globalAlpha = fade * .32;
          ctx.strokeStyle = `rgb(${WHITE})`;
          ctx.beginPath(); ctx.moveTo(A.x + ox, A.y + oy); ctx.lineTo(A.x + ox + (B.x - A.x) * g, A.y + oy + (B.y - A.y) * g); ctx.stroke();
        }
        // сигнал бежит по линиям, как по аксону
        const ps = reduced ? -1 : (a - .4 - n * .22 - .3) * 2.2;
        if (ps > 0 && ps < n) {
          const j = Math.floor(ps), f = easeInOut(ps - j), A = k.pts[k.e[j][0]], B = k.pts[k.e[j][1]];
          const x = A.x + (B.x - A.x) * f + ox, y = A.y + (B.y - A.y) * f + oy, z = 6 * dpr;
          ctx.globalAlpha = fade;
          ctx.drawImage(S.lime, x - z, y - z, z * 2, z * 2);
        }
        // звёзды созвездия; та, до которой дошёл сигнал, вспыхивает искрой
        k.pts.forEach((p, i) => {
          const lit = ps > 0 && k.e.some(([u, v], j) => (v === i && ps > j + .85 && ps < j + 1.6) || (u === i && ps > j - .1 && ps < j + .5));
          const z = (2.4 + p.b * 2.2 + (lit ? 2.5 : 0)) * dpr;
          ctx.globalAlpha = fade * (.55 + p.b * .45);
          ctx.drawImage(lit ? S.lime : S.white, p.x + ox - z, p.y + oy - z, z * 2, z * 2);
          if (lit || p.b > .85) { const q = (lit ? 30 : 16) * dpr; ctx.globalAlpha = fade * (lit ? .9 : .4); ctx.drawImage(lit ? S.sparkLime : S.sparkTeal, p.x + ox - q / 2, p.y + oy - q / 2, q, q); }
        });
      }
    }

    /* ---------- указатель ---------- */
    let px = 0, py = 0, tx = 0, ty = 0, lastHover = 0, boost = 0;
    const local = (e) => { const r = canvas.getBoundingClientRect(); return [(e.clientX - r.left) * dpr, (e.clientY - r.top) * dpr, r]; };
    if (!reduced) {
      hit.addEventListener('pointermove', (e) => {
        const [x, y, r] = local(e);
        tx = clamp((e.clientX - r.left) / r.width * 2 - 1, -1, 1); ty = clamp((e.clientY - r.top) / r.height * 2 - 1, -1, 1);
        if (mini || e.pointerType !== 'mouse') return;
        const now = performance.now();
        if (now - lastHover < 90) return;
        lastHover = now;
        const n = nearest(x, y, 34 * dpr);
        if (n) fire(n, 1, .9);
      }, { passive: true });
      hit.addEventListener('pointerleave', () => { tx = 0; ty = 0; boost = 0; });
      hit.addEventListener('pointerenter', () => { if (mini) boost = 1; });
      if (!mini) hit.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button')) return;
        const [x, y] = local(e);
        const n = nearest(x, y, 240 * dpr);
        if (!n) return;
        fire(n, 0, 1.4);
        rings.push({ n, t: 0 });
      });
    }

    /* ---------- кадр ---------- */
    let t0 = 0, last = 0, time = 0, raf = 0, running = false, nextFire = 2.6, nextMeteor = 5, firstCascade = false;
    const ROLL = -.32;
    const cr = Math.cos(ROLL), sr = Math.sin(ROLL);

    function project(time) {
      const rot = time * .028 + 1.1;
      const tilt = 1.1 + py * .1, yaw = -.18 + px * .22;
      const c = Math.cos(rot), s = Math.sin(rot), ct = Math.cos(tilt), st = Math.sin(tilt), cyw = Math.cos(yaw), syw = Math.sin(yaw);
      const CAM = 3.4, F = 3.1;
      view.rot = rot; view.cyw = cyw; view.syw = syw; view.ct = ct; view.st = st; view.p0 = F / CAM;
      for (const n of nodes) {
        const k = n.k = reduced ? 1 : easeOut(clamp((time - n.born) / 1.6, 0, 1));
        const sp = n.kind === 'sat' ? 1 : 1 + (1 - k) * 1.6;      // при появлении звёзды стягиваются к галактике
        const x = (n.x * c - n.y * s) * sp, y = (n.x * s + n.y * c) * sp, z = n.z * sp;
        const y2 = y * ct - z * st, z2 = y * st + z * ct;
        const x3 = x * cyw + z2 * syw, z3 = -x * syw + z2 * cyw;
        const p = F / (CAM - z3);
        const X = x3 * p * sc, Y = y2 * p * sc;
        n.sx = cx + X * cr - Y * sr; n.sy = cy + X * sr + Y * cr; n.sz = z3; n.p = p;
      }
      const kd = reduced ? 1 : easeOut(clamp((time - .1) / 2.4, 0, 1)), sp = 1 + (1 - kd) * 1.4;
      dustK = kd;
      for (let i = 0; i < DUST; i++) {
        const x = (dust[i * 4] * c - dust[i * 4 + 1] * s) * sp, y = (dust[i * 4] * s + dust[i * 4 + 1] * c) * sp, z = dust[i * 4 + 2] * sp;
        const y2 = y * ct - z * st, z2 = y * st + z * ct;
        const x3 = x * cyw + z2 * syw, z3 = -x * syw + z2 * cyw;
        const p = F / (CAM - z3), X = x3 * p * sc, Y = y2 * p * sc;
        dp[i * 3] = cx + X * cr - Y * sr; dp[i * 3 + 1] = cy + X * sr + Y * cr; dp[i * 3 + 2] = clamp((z3 + 1.1) / 2.2, .3, 1);
      }
    }
    let dustK = 0;
    const view = {};

    function frame(now) {
      raf = 0;
      if (!running) return;
      if (!t0) { t0 = now; last = now; }
      const dt = Math.min(.05, (now - last) / 1000);
      last = now; time = (now - t0) / 1000;
      step(dt);
      draw();
      raf = requestAnimationFrame(frame);
    }

    function step(dt) {
      px += (tx - px) * Math.min(1, dt * 2.2); py += (ty - py) * Math.min(1, dt * 2.2);
      for (const n of nodes) { n.act *= Math.pow(.18, dt); n.cool -= dt; }
      for (const e of edges) e.heat *= Math.pow(.32, dt);
      for (let i = signals.length - 1; i >= 0; i--) {
        const g = signals[i];
        g.t += dt / g.dur;
        g.e.heat = Math.min(1, g.e.heat + dt * 3);
        if (g.t >= 1) { signals.splice(i, 1); fire(nodes[g.to], g.gen + 1, .85); }
      }
      if (!firstCascade && time > 2.2) { firstCascade = true; fire(nodes[0], 0, 1.4); for (let i = 1; i < 4; i++) fire(nodes[i], 0, 1.2); }
      nextFire -= dt * (1 + boost * 2.5);
      if (nextFire <= 0 && time > 2.4) {
        const n = nodes[Math.floor(R() * N)];
        fire(n, 0, 1.1);
        nextFire = mini ? 1.2 + R() * 1.6 : .6 + R() * 1.1;
      }
      if (!mini) {
        nextMeteor -= dt;
        if (nextMeteor <= 0 && time > 3.5) {
          const arm = nodes.filter((n) => n.kind === 'arm' && n.rr > .55 && n.sz > -.2);
          const target = arm[Math.floor(R() * arm.length)];
          if (target) {
            const fromLeft = R() < .5, sx = fromLeft ? -W * .05 : W * 1.05, sy = -H * .05 + R() * H * .35;
            meteors.push({ target, sx, sy, t: 0, dur: 1.1 + R() * .5 });
          }
          nextMeteor = 6 + R() * 7;
        }
        for (let i = meteors.length - 1; i >= 0; i--) {
          const m = meteors[i];
          m.t += dt / m.dur;
          if (m.t >= 1) { meteors.splice(i, 1); fire(m.target, 0, 1.5); rings.push({ n: m.target, t: 0 }); }
        }
      }
      for (let i = rings.length - 1; i >= 0; i--) { rings[i].t += dt / 1.1; if (rings[i].t >= 1) rings.splice(i, 1); }
      consStep(dt);
    }

    function draw() {
      project(time);
      const ox = -px * margin * .8 - margin, oy = -py * margin * .8 - margin;
      ctx.globalCompositeOperation = 'source-over';
      ctx.globalAlpha = 1;
      ctx.imageSmoothingEnabled = true;
      ctx.drawImage(bg, ox * .5 - margin * .5, oy * .5 - margin * .5, W + margin * 2, H + margin * 2);
      const intro = reduced ? 1 : clamp(time / 1.6, 0, 1);
      ctx.globalAlpha = intro;
      ctx.drawImage(stars, ox, oy);
      ctx.globalCompositeOperation = 'lighter';
      for (const s of twinkles) {
        const a = intro * (.35 + .65 * Math.max(0, Math.sin(time * s.sp + s.ph)));
        if (a < .04) continue;
        ctx.globalAlpha = a * .8;
        ctx.drawImage(S[s.t], s.x + ox - s.r, s.y + oy - s.r, s.r * 2, s.r * 2);
      }
      consDraw(ox + margin, oy + margin);

      // свечение ядра: дышит вместе с активностью
      let actSum = 0;
      for (let i = 0; i < N * .17; i++) actSum += nodes[i].act;
      const core = sc * (.72 + Math.min(.3, actSum * .03));
      ctx.globalAlpha = clamp(time / 2.4, 0, 1) * (.42 + Math.min(.2, actSum * .015));
      ctx.drawImage(S.core, cx - core, cy - core, core * 2, core * 2);
      const bz = sc * .16;
      ctx.globalAlpha *= .55;
      ctx.drawImage(S.white, cx - bz, cy - bz * .7, bz * 2, bz * 1.4);

      // тело галактики
      if (dustK > 0) {
        ctx.save();
        ctx.globalAlpha = dustK * .85;
        ctx.translate(cx, cy); ctx.rotate(ROLL);
        ctx.scale(sc * view.p0, sc * view.p0);
        ctx.transform(view.cyw, 0, view.st * view.syw, view.ct, 0, 0);
        ctx.rotate(view.rot);
        const u = 2 * GR / GS * (1 + (1 - dustK) * 1.4);
        ctx.scale(u, u);
        ctx.drawImage(body, -GS / 2, -GS / 2);
        ctx.restore();
      }
      // пыль: три цвета — бирюзовый, белый, зелёный
      if (dustK > 0) {
        const pz = Math.max(1, dpr * (mini ? .9 : 1.1));
        for (let pass = 0; pass < 3; pass++) {
          ctx.fillStyle = pass === 0 ? `rgb(${TEAL})` : pass === 1 ? `rgb(${WHITE})` : `rgb(${LIME})`;
          for (let i = pass; i < DUST; i += 3) {
            const b = dust[i * 4 + 3];
            ctx.globalAlpha = dustK * b * dp[i * 3 + 2] * (pass === 2 ? .55 : .8);
            const z = pz * (.8 + b * 1.4);
            ctx.fillRect(dp[i * 3] - z / 2, dp[i * 3 + 1] - z / 2, z, z);
          }
        }
      }

      // связи: спокойные — пачками по яркости, нагретые — по одной
      const buckets = [[], [], [], []];
      const hot = [];
      for (const e of edges) {
        const A = nodes[e.a], B = nodes[e.b];
        const g = reduced ? 1 : clamp((time - e.born) / .9, 0, 1);
        if (g <= 0) continue;
        if (e.heat > .06) hot.push(e);
        if (e.axon && e.heat < .06) continue;            // аксоны видно, только пока по ним бежит сигнал
        const depth = clamp(((A.sz + B.sz) / 2 + 1) / 2, 0, 1);
        const b = Math.min(3, Math.floor(depth * 4));
        buckets[b].push(A.sx, A.sy, g < 1 ? A.sx + (B.sx - A.sx) * g : B.sx, g < 1 ? A.sy + (B.sy - A.sy) * g : B.sy);
      }
      ctx.globalAlpha = 1;
      ctx.lineWidth = Math.max(.8, dpr * .7);
      buckets.forEach((arr, i) => {
        if (!arr.length) return;
        ctx.strokeStyle = `rgba(${TEAL},${(mini ? .1 : .07) + i * .055})`;
        ctx.beginPath();
        for (let j = 0; j < arr.length; j += 4) { ctx.moveTo(arr[j], arr[j + 1]); ctx.lineTo(arr[j + 2], arr[j + 3]); }
        ctx.stroke();
      });
      ctx.lineWidth = Math.max(1, dpr * 1.1);
      for (const e of hot) {
        const A = nodes[e.a], B = nodes[e.b];
        ctx.strokeStyle = `rgba(${LIME},${Math.min(.75, e.heat * (e.axon ? .22 : .7))})`;
        ctx.beginPath(); ctx.moveTo(A.sx, A.sy); ctx.lineTo(B.sx, B.sy); ctx.stroke();
      }

      // нейроны
      for (const n of nodes) {
        if (n.k <= 0) continue;
        const depth = clamp((n.sz + 1.1) / 2.2, .25, 1);
        const tw = n.kind === 'sat' ? .55 + .45 * Math.sin(time * n.tws + n.tw) : 1;
        const base = n.kind === 'sat' ? 2.2 : n.kind === 'core' ? 2.6 : 2;
        const size = (base + n.big * 3 + n.act * 9) * n.p * dpr * (mini ? .9 : 1) * (small && !mini ? .95 : 1);
        ctx.globalAlpha = n.k * depth * tw * (n.kind === 'sat' ? .8 : .95);
        const spr = n.act > .3 ? S.lime : S[n.tint] || S.teal;
        ctx.drawImage(spr, n.sx - size, n.sy - size, size * 2, size * 2);
        if (n.act > .25 || n.big) {
          const a = n.act > .25 ? Math.min(1, n.act) : .22 * depth;
          const z = (14 + n.act * 34 + n.big * 8) * n.p * dpr * (mini ? .7 : 1);
          ctx.globalAlpha = a * n.k;
          ctx.drawImage(n.act > .5 ? S.sparkLime : S.sparkTeal, n.sx - z / 2, n.sy - z / 2, z, z);
        }
      }

      // сигналы: светлая голова и короткий хвост
      for (const g of signals) {
        const A = nodes[g.from], B = nodes[g.to];
        const t = easeInOut(g.t), t2 = Math.max(0, t - .22);
        const x = A.sx + (B.sx - A.sx) * t, y = A.sy + (B.sy - A.sy) * t;
        const x2 = A.sx + (B.sx - A.sx) * t2, y2 = A.sy + (B.sy - A.sy) * t2;
        const gr = ctx.createLinearGradient(x2, y2, x, y);
        gr.addColorStop(0, `rgba(${LIME},0)`); gr.addColorStop(1, `rgba(${LIME},.95)`);
        ctx.globalAlpha = 1; ctx.strokeStyle = gr; ctx.lineWidth = Math.max(1.2, dpr * 1.6);
        ctx.beginPath(); ctx.moveTo(x2, y2); ctx.lineTo(x, y); ctx.stroke();
        const z = 7 * dpr * A.p;
        ctx.drawImage(S.lime, x - z, y - z, z * 2, z * 2);
      }

      // метеоры
      for (const m of meteors) {
        const t = m.t * m.t, tgt = m.target;
        const x = m.sx + (tgt.sx - m.sx) * t, y = m.sy + (tgt.sy - m.sy) * t;
        const t2 = Math.max(0, m.t - .16) ** 2;
        const x2 = m.sx + (tgt.sx - m.sx) * t2, y2 = m.sy + (tgt.sy - m.sy) * t2;
        const gr = ctx.createLinearGradient(x2, y2, x, y);
        gr.addColorStop(0, 'rgba(255,255,255,0)'); gr.addColorStop(1, 'rgba(255,255,255,.9)');
        ctx.globalAlpha = Math.min(1, m.t * 4); ctx.strokeStyle = gr; ctx.lineWidth = 1.6 * dpr;
        ctx.beginPath(); ctx.moveTo(x2, y2); ctx.lineTo(x, y); ctx.stroke();
        const z = 9 * dpr;
        ctx.drawImage(S.white, x - z, y - z, z * 2, z * 2);
      }
      // кольца вспышек
      for (const r of rings) {
        const z = (14 + easeOut(r.t) * 70) * dpr * r.n.p;
        ctx.globalAlpha = (1 - r.t) * .8;
        ctx.drawImage(S.ring, r.n.sx - z, r.n.sy - z, z * 2, z * 2);
      }
      ctx.globalAlpha = 1;
      ctx.globalCompositeOperation = 'source-over';
    }
    function easeInOut(x) { return x < .5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2; }

    /* ---------- жизненный цикл ---------- */
    let visible = false;
    const start = () => { if (running || reduced) return; running = true; last = performance.now(); if (t0) t0 = last - time * 1000; raf = requestAnimationFrame(frame); };
    const stop = () => { running = false; if (raf) cancelAnimationFrame(raf); raf = 0; };
    const sync = () => (visible && !document.hidden ? start() : stop());
    layout();
    if (reduced) { time = 40; if (!mini) { addCons(0, time - 2); addCons(1, time - 2); } draw(); }
    const io = new IntersectionObserver((es) => { visible = es[0].isIntersecting; sync(); }, { rootMargin: '80px' });
    io.observe(canvas);
    document.addEventListener('visibilitychange', sync);
    let rt = 0;
    const ro = new ResizeObserver(() => { clearTimeout(rt); rt = setTimeout(() => { const w = W, h = H; layout(); if (reduced || !running) draw(); void w; void h; }, 120); });
    ro.observe(canvas);

    const api = { fire: () => fire(nodes[Math.floor(R() * N)], 0, 1.3), stop, start: sync };
    canvas.__cosmos = api;
    return api;
  }

  window.BlikCosmos = { mount };
})();
