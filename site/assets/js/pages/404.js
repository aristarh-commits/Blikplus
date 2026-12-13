/*
 * 404 «Сигнал потерян»: затухающая волна сигнала до обрыва, искры в такт импульсу,
 * луч от оборванного конца тянется к курсору (при точном указателе) или сам пытается дотянуться до разрыва.
 */
(() => {
  const B = window.Blik || {}, d = document, NS = 'http://www.w3.org/2000/svg';
  const root = d.querySelector('[data-e404]'); if (!root) return;
  const svg = root.querySelector('[data-e404-svg]'), wave = root.querySelector('[data-e404-wave]'), pulse = root.querySelector('[data-e404-pulse]');
  const beam = root.querySelector('[data-e404-beam]'), sparks = root.querySelector('[data-e404-sparks]'), capR = root.querySelector('.e404-cap--r');
  const O = [640, 280], T = [760, 280];

  // волна: амплитуда гаснет к обрыву — сигнал «садится»
  const pts = [];
  for (let x = -420; x <= O[0]; x += 4) {
    const k = Math.max(0, 1 - (x + 420) / 1000), a = 22 * Math.pow(k, 1.2);
    pts.push(`${x} ${(O[1] + a * Math.sin(((x + 420) / 1060) * Math.PI * 22)).toFixed(1)}`);
  }
  const wd = 'M' + pts.join('L');
  wave.setAttribute('d', wd); wave.setAttribute('pathLength', '1'); pulse.setAttribute('d', wd);
  if (B.reduced) { root.classList.add('on'); return; }

  /* ---------- искры ---------- */
  const pool = Array.from({ length: 18 }, () => {
    const el = d.createElementNS(NS, 'circle'); el.setAttribute('class', 'e404-p'); el.setAttribute('r', '1.8'); el.setAttribute('opacity', '0');
    sparks.appendChild(el); return { el, life: 0, x: 0, y: 0, vx: 0, vy: 0, dc: 0 };
  });
  let sraf = 0;
  const step = () => {
    let any = false;
    pool.forEach((p) => {
      if (p.life <= 0) return; any = true;
      p.x += p.vx; p.y += p.vy; p.vy += .14; p.vx *= .97; p.life -= p.dc;
      p.el.setAttribute('cx', p.x.toFixed(1)); p.el.setAttribute('cy', p.y.toFixed(1)); p.el.setAttribute('opacity', Math.max(p.life, 0).toFixed(2));
    });
    sraf = any ? requestAnimationFrame(step) : 0;
  };
  const burst = (x, y, n, dir = 1) => {
    let k = 0;
    for (const p of pool) {
      if (p.life > 0) continue;
      const a = -Math.PI / 2 + (Math.random() - .5) * 2.4, v = 1.4 + Math.random() * 3;
      Object.assign(p, { x, y, vx: Math.cos(a) * v + dir * (.6 + Math.random()), vy: Math.sin(a) * v, life: 1, dc: .018 + Math.random() * .03 });
      if (++k >= n) break;
    }
    if (!sraf) sraf = requestAnimationFrame(step);
  };
  // импульс доходит до обрыва на 80% своего цикла (см. e404run в 404.css)
  const arrive = () => setTimeout(() => { if (!d.hidden) burst(O[0], O[1], 9); }, 3200 * .8);
  pulse.addEventListener('animationstart', arrive);
  pulse.addEventListener('animationiteration', arrive);

  /* ---------- луч к разрыву ---------- */
  let target = null, lastMove = 0, linked = false, visible = true, frame = 0, raf = 0;
  const t0 = performance.now();
  const setLinked = (v) => {
    if (v === linked) return; linked = v;
    root.classList.toggle('is-linked', v);
    if (capR) capR.textContent = v ? 'связь' : 'тишина';
    if (v) burst(T[0], T[1], 10, -1);
  };
  const toSvg = (cx, cy) => { const m = svg.getScreenCTM(); if (!m) return null; const p = new DOMPoint(cx, cy).matrixTransform(m.inverse()); return [p.x, p.y]; };
  if (B.fine) {
    root.addEventListener('pointermove', (e) => { target = toSvg(e.clientX, e.clientY); lastMove = performance.now(); });
    root.addEventListener('pointerleave', () => { target = null; });
  }
  const tick = (now) => {
    raf = 0;
    if (!visible || d.hidden) return; // вне экрана и в фоновой вкладке цикл стоит; его снова запускает run()
    raf = requestAnimationFrame(tick);
    if (!root.classList.contains('on') || (frame++ & 1)) return;
    let end, power;
    if (target && now - lastMove < 2500) {
      const dx = target[0] - O[0], dy = target[1] - O[1], dist = Math.hypot(dx, dy) || 1;
      const near = Math.hypot(target[0] - T[0], target[1] - T[1]) < 48;
      if (near) { end = T; power = 1; }
      else { const reach = Math.min(dist, 92); end = [O[0] + dx / dist * reach, O[1] + dy / dist * reach]; power = Math.min(Math.max(1 - (dist - 80) / 700, .3), .95); }
      setLinked(near);
    } else {
      // сам тянется к разрыву; каждая четвёртая попытка на миг дотягивается
      const ph = ((now - t0) / 2600) % 1, cyc = Math.floor((now - t0) / 2600), e = Math.sin(ph * Math.PI), touch = cyc % 4 === 3;
      end = [O[0] + 18 + e * (touch ? 102 : 80), O[1] + Math.sin(now / 160) * 4 * (1 - e)];
      power = .3 + e * .6;
      setLinked(touch && e > .96);
      if (linked) end = T;
    }
    // ломаная-молния с дрожанием
    const n = 7, jit = linked ? 2 : 6, vx = end[0] - O[0], vy = end[1] - O[1], L = Math.hypot(vx, vy) || 1, px = -vy / L, py = vx / L;
    let s = `M${O[0]} ${O[1]}`;
    for (let i = 1; i < n; i++) { const t = i / n, j = (Math.random() - .5) * 2 * jit * Math.sin(Math.PI * t); s += `L${(O[0] + vx * t + px * j).toFixed(1)} ${(O[1] + vy * t + py * j).toFixed(1)}`; }
    s += `L${end[0].toFixed(1)} ${end[1].toFixed(1)}`;
    beam.setAttribute('d', s); beam.style.opacity = (power * (.75 + Math.random() * .25)).toFixed(2);
    if (Math.random() < .05 * power) burst(end[0], end[1], 1);
  };
  const run = () => { if (!raf && visible && !d.hidden) raf = requestAnimationFrame(tick); };
  run();
  new IntersectionObserver((es) => { visible = es[0].isIntersecting; run(); }).observe(root);
  d.addEventListener('visibilitychange', run);
})();
