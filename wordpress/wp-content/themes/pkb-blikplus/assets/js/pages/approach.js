/* Как работаем: лента этапов, которая едет по горизонтали при прокрутке; схема форматов; чек-лист */
(() => {
  const B = window.Blik || {};
  const d = document;
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const easeIO = (t) => (t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

  /* ---------- 1. Этапы: закреплённая секция, лента едет под «головкой» ---------- */
  const tl = d.querySelector('[data-tl]');
  if (tl) {
    const track = tl.querySelector('[data-tl-track]');
    const fill = tl.querySelector('[data-tl-fill]'), line = fill.parentElement;
    const cursor = tl.querySelector('[data-tl-cursor]');
    const steps = [...tl.querySelectorAll('.tl__st')], N = steps.length;
    const num = tl.querySelector('[data-tl-num]'), rail = tl.querySelector('[data-tl-map]');
    const dots = [...tl.querySelectorAll('[data-tl-go]')];
    // тот же запрос, что и в CSS: на телефоне и при «меньше движения» остаётся вертикальный путь
    const mq = matchMedia('(min-width: 641px) and (min-height: 600px) and (prefers-reduced-motion: no-preference)');
    // позиция ленты в шагах между этапами: от -L0 (видно «Старт») до N-1+L1 (видно «Итог»)
    const L0 = .2, endEl = tl.querySelector('.tl__edge--end');
    let L1 = .6, SPAN = N - 1 + L0 + L1;
    let on = false, top = 0, dist = 1, gap = 1, len = 1, pos = -L0, raf = 0, lit = -1, done = null;

    // замеры — только при изменении размеров, не во время прокрутки
    const measure = () => {
      top = tl.getBoundingClientRect().top + scrollY;
      dist = Math.max(1, tl.offsetHeight - innerHeight);
      gap = steps[1].offsetLeft - steps[0].offsetLeft || 1;
      len = line.offsetWidth || 1;
      // конец ленты — у финальной искры: головка останавливается ровно на ней
      const nr = steps[N - 1].querySelector('.tl__node').getBoundingClientRect();
      L1 = clamp((endEl.getBoundingClientRect().left - (nr.left + nr.width / 2)) / gap, .3, 1.2);
      SPAN = N - 1 + L0 + L1;
    };
    const goal = () => -L0 + clamp((scrollY - top) / dist, 0, 1) * SPAN;

    const render = () => {
      const x = pos * gap;
      track.style.transform = `translate3d(${(-x).toFixed(1)}px,0,0)`;
      cursor.style.transform = `translate3d(${x.toFixed(1)}px,0,0)`;
      fill.style.transform = `translate3d(${(clamp(x, 0, len) - len).toFixed(1)}px,0,0)`;
      rail.style.transform = `scaleX(${clamp(pos / (N - 1), 0, 1).toFixed(4)})`;
      const fin = pos > N - 1 + L1 - .04;
      if (fin !== done) { done = fin; tl.classList.toggle('is-done', fin); }
      const n = clamp(Math.floor(pos + .04) + 1, 0, N); // сколько этапов уже зажглось
      if (n === lit) return;
      lit = n;
      steps.forEach((s, i) => { s.classList.toggle('is-lit', i < n); s.classList.toggle('is-cur', i === n - 1); });
      dots.forEach((b, i) => {
        b.classList.toggle('is-lit', i < n); b.classList.toggle('is-cur', i === n - 1);
        if (i === n - 1) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
      });
      const t = String(Math.max(n, 1)).padStart(2, '0');
      if (num.textContent !== t) {
        num.textContent = t;
        num.animate?.([{ transform: 'translateY(45%)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: 600, easing: 'cubic-bezier(.16,1,.3,1)' });
      }
    };
    // лёгкая инерция: лента догоняет прокрутку, без рывков от колеса мыши
    const tick = () => {
      raf = 0;
      const g = goal();
      pos += (g - pos) * .18;
      if (Math.abs(g - pos) < .0008) pos = g; else raf = requestAnimationFrame(tick);
      render();
    };
    const kick = () => { if (on && !raf) raf = requestAnimationFrame(tick); };
    const remeasure = () => { if (on) { measure(); kick(); } };

    const setMode = () => {
      on = mq.matches;
      cancelAnimationFrame(raf); raf = 0; lit = -1; done = null; tl.classList.remove('is-done');
      if (on) { measure(); pos = goal(); render(); return; }
      [track, cursor, fill, rail].forEach((el) => { el.style.transform = ''; });
      steps.forEach((s) => s.classList.remove('is-lit', 'is-cur'));
    };

    addEventListener('scroll', kick, { passive: true });
    addEventListener('resize', remeasure);
    addEventListener('load', remeasure);
    d.fonts?.ready.then(remeasure);
    if ('ResizeObserver' in window) new ResizeObserver(remeasure).observe(d.body);
    mq.addEventListener ? mq.addEventListener('change', setMode) : mq.addListener(setMode);
    setMode();

    // мини-карта: переход к этапу
    dots.forEach((b, i) => b.addEventListener('click', () => {
      if (!on) { steps[i].scrollIntoView({ behavior: B.reduced ? 'auto' : 'smooth', block: 'center' }); return; }
      measure();
      scrollTo({ top: top + ((i + L0 + .06) / SPAN) * dist, behavior: 'smooth' });
    }));
  }

  /* ---------- 2. Форматы: кто ведёт этап — световая линия между дорожками ---------- */
  const fm = d.querySelector('[data-fmt]');
  if (fm) {
    const NS = 'http://www.w3.org/2000/svg';
    const tabs = [...fm.querySelectorAll('[role=tab]')];
    const svg = fm.querySelector('[data-fmt-svg]'), map = fm.querySelector('[data-fmt-map]');
    const STAGES = ['Обследование', 'Проект', 'Стенд', 'Запуск', 'Сопровождение'];
    const LANES = [['ПКБ БЛИК+', '#b4f06a'], ['Вместе', '#dcf5be'], ['Ваша команда', '#ffffff']];
    // дорожка на каждом этапе: 0 — ведёт ПКБ БЛИК+, 1 — вместе, 2 — ваша команда (пример раскладки)
    const PLAN = { task: [1, 0, 0, 0, 2], complex: [0, 0, 0, 1, 0], partner: [1, 1, 1, 2, 1] };
    const narrow = matchMedia('(max-width: 640px)');
    let G, cur = PLAN[(tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0]).dataset.fmtKey].slice(), anim = 0, line, pulse, dots = [];

    const el = (tag, attrs, parent) => { const e = d.createElementNS(NS, tag); for (const k in attrs) e.setAttribute(k, attrs[k]); if (parent) parent.appendChild(e); return e; };
    const geom = () => (narrow.matches
      ? { v: true, W: 340, H: 640, pt: (i, j) => [154 + j * 80, 124 + i * 116], stage: (i) => [0, 124 + i * 116], lane: (j) => [154 + j * 80, 36] }
      : { v: false, W: 1000, H: 360, pt: (i, j) => [215 + i * 178, 115 + j * 100], stage: (i) => [215 + i * 178, 40], lane: (j) => [0, 115 + j * 100] });
    const pct = ([x, y]) => `left:${(x / G.W * 100).toFixed(3)}%;top:${(y / G.H * 100).toFixed(3)}%`;
    const mix = (v) => { const t = clamp(v / 2, 0, 1); return `rgb(${Math.round(180 + 75 * t)} ${Math.round(240 + 15 * t)} ${Math.round(106 + 149 * t)})`; };

    const draw = () => {
      const P = cur.map((v, i) => G.pt(i, v)), e = 40;
      let s;
      if (!G.v) {
        s = `M${P[0][0] - e} ${P[0][1].toFixed(1)}H${P[0][0]}`;
        for (let k = 1; k < P.length; k++) { const [x0, y0] = P[k - 1], [x1, y1] = P[k], m = (x1 - x0) / 2; s += `C${x0 + m} ${y0.toFixed(1)} ${x1 - m} ${y1.toFixed(1)} ${x1} ${y1.toFixed(1)}`; }
        s += `H${P[P.length - 1][0] + e}`;
      } else {
        s = `M${P[0][0].toFixed(1)} ${P[0][1] - e}V${P[0][1]}`;
        for (let k = 1; k < P.length; k++) { const [x0, y0] = P[k - 1], [x1, y1] = P[k], m = (y1 - y0) / 2; s += `C${x0.toFixed(1)} ${y0 + m} ${x1.toFixed(1)} ${y1 - m} ${x1.toFixed(1)} ${y1}`; }
        s += `V${P[P.length - 1][1] + e}`;
      }
      line.setAttribute('d', s); pulse.setAttribute('d', s);
      dots.forEach(([h, c], i) => {
        const [x, y] = P[i], col = mix(cur[i]);
        for (const n of [h, c]) { n.setAttribute('cx', x.toFixed(1)); n.setAttribute('cy', y.toFixed(1)); n.setAttribute('fill', col); }
      });
    };

    const build = () => {
      G = geom();
      svg.textContent = '';
      svg.setAttribute('viewBox', `0 0 ${G.W} ${G.H}`);
      svg.style.aspectRatio = `${G.W} / ${G.H}`;
      const a = G.pt(0, 0), b = G.pt(0, 2);
      const lg = el('linearGradient', { id: 'fmG', gradientUnits: 'userSpaceOnUse', x1: a[0], y1: a[1], x2: b[0], y2: b[1] }, el('defs', {}, svg));
      LANES.forEach(([, c], j) => el('stop', { offset: j / 2, 'stop-color': c }, lg));
      for (let j = 0; j < 3; j++) {
        const p = G.pt(0, j), q = G.pt(STAGES.length - 1, j), e = 40;
        el('path', { class: `fm-lane fm-lane--${j}`, d: G.v ? `M${p[0]} ${p[1] - e}V${q[1] + e}` : `M${p[0] - e} ${p[1]}H${q[0] + e}` }, svg);
      }
      STAGES.forEach((_, i) => { const p = G.pt(i, 0), q = G.pt(i, 2); el('path', { class: 'fm-col', d: `M${p[0]} ${p[1]}L${q[0]} ${q[1]}` }, svg); });
      STAGES.forEach((_, i) => LANES.forEach((__, j) => { const [x, y] = G.pt(i, j); el('circle', { class: 'fm-sock', cx: x, cy: y, r: 6 }, svg); }));
      line = el('path', { class: 'fm-line' }, svg);
      pulse = el('path', { class: 'pulse fm-pulse', pathLength: 100 }, svg);
      dots = STAGES.map(() => { const g = el('g', {}, svg); return [el('circle', { class: 'fm-halo', r: 18 }, g), el('circle', { class: 'fm-core', r: 7.5 }, g)]; });
      // подписи этапов и дорожек — HTML поверх схемы, в тех же координатах
      map.querySelectorAll('.fm-lab').forEach((n) => n.remove());
      const lab = (txt, cls, xy, color) => {
        const s = d.createElement('span'); s.className = 'fm-lab ' + cls; s.textContent = txt; s.setAttribute('aria-hidden', 'true');
        s.style.cssText = pct(xy) + (color ? `;--c:${color}` : ''); map.appendChild(s);
      };
      STAGES.forEach((s, i) => lab(s, G.v ? 'fm-lab--row' : 'fm-lab--st', G.stage(i)));
      LANES.forEach(([s, c], j) => lab(s, G.v ? 'fm-lab--lane' : 'fm-lab--ln', G.lane(j), c));
      draw();
    };

    const go = (key) => {
      const from = cur.slice(), to = PLAN[key], t0 = performance.now(), D = 900, ST = 80;
      cancelAnimationFrame(anim);
      if (B.reduced) { cur = to.slice(); draw(); return; }
      const step = (t) => {
        let done = true;
        cur = from.map((f, i) => { const k = clamp((t - t0 - i * ST) / D, 0, 1); if (k < 1) done = false; return f + (to[i] - f) * easeIO(k); });
        draw();
        if (!done) anim = requestAnimationFrame(step);
      };
      anim = requestAnimationFrame(step);
    };

    const select = (t, focus) => {
      tabs.forEach((x) => {
        const s = x === t;
        x.setAttribute('aria-selected', s); x.tabIndex = s ? 0 : -1;
        const p = d.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !s;
      });
      if (focus) t.focus();
      go(t.dataset.fmtKey);
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => select(t));
      t.addEventListener('keydown', (e) => {
        const k = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
        if (k) { e.preventDefault(); select(tabs[(i + k + tabs.length) % tabs.length], true); }
        else if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); select(tabs[e.key === 'Home' ? 0 : tabs.length - 1], true); }
      });
    });
    build();
    narrow.addEventListener ? narrow.addEventListener('change', build) : narrow.addListener(build);
  }

  /* ---------- 3. Чек-лист перед стартом ---------- */
  const need = d.querySelector('[data-need]');
  if (need) {
    const boxes = [...need.querySelectorAll('input[type=checkbox]')];
    const n = need.querySelector('[data-need-n]'), bar = need.querySelector('[data-need-bar]'), msg = need.querySelector('[data-need-msg]');
    const upd = () => {
      const c = boxes.filter((b) => b.checked).length, full = c === boxes.length;
      n.textContent = c;
      bar.style.transform = `scaleX(${c / boxes.length})`;
      need.classList.toggle('is-full', full);
      msg.textContent = full ? 'Всё на месте — можно начинать с обследования.'
        : c ? 'Хорошее начало. Остальное подготовим вместе на обследовании.'
        : 'Чего‑то нет? Это нормально: начнём с того, что есть.';
    };
    boxes.forEach((b) => b.addEventListener('change', upd));
    upd();
  }
})();
