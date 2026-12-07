/* Заказная разработка ПО: параллакс экранов на первом экране,
   сцена «сборка приложения»: тип приложения × спринт, модули связаны линиями с частями экрана. */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
  const NS = 'http://www.w3.org/2000/svg';

  /* ---------- первый экран: браузер и телефон слегка смещаются за курсором ---------- */
  const art = $('.dhero .phero__art');
  if (art && B.fine && !B.reduced) {
    art.addEventListener('pointermove', (e) => {
      const r = art.getBoundingClientRect();
      art.style.setProperty('--px', ((e.clientX - r.left) / r.width - .5).toFixed(3));
      art.style.setProperty('--py', ((e.clientY - r.top) / r.height - .5).toFixed(3));
    });
    art.addEventListener('pointerleave', () => { art.style.setProperty('--px', 0); art.style.setProperty('--py', 0); });
  }

  /* ---------- сцена ---------- */
  const box = $('[data-build]');
  if (!box) return;
  const main = $('.build__main', box);
  const svg = $('.build__wires', box);
  const mods = $$('.mod', box);
  const typeBtns = $$('.build__seg button', box);
  const sprintBtns = $$('.build__sprints button', box);
  const live = $('[data-build-live]', box);
  const stateText = $('[data-build-state]', box);
  const TYPES = { web: 'Веб‑приложение', mob: 'Мобильное приложение', mod: 'Модуль к платформе' };
  const SPRINTS = ['', 'каркас и API', 'данные', 'интерфейс', 'интеграции и запуск'];
  const NAMES = { ui: 'интерфейс', db: 'база данных', api: 'API', int: 'интеграции' };
  // импульсы на линиях при запуске: лайм — данные к экрану, белый — запросы от экрана к API
  const PULSES = { ui: [], db: [['', -.4]], api: [['', -1.6], ['w', -.8]], int: [['', -2.4]] };
  let type = box.dataset.type, k = +box.dataset.k, hover = null;

  const dev = () => $(`.dev[data-dev="${type}"]`, box);
  const targets = (m) => $$(`[data-t~="${m}"]`, dev());

  /* линии от модулей к экрану: считаются по фактическому положению блоков */
  const draw = () => {
    const mr = main.getBoundingClientRect();
    const d = dev().getBoundingClientRect();
    const R = (r) => ({ l: r.left - mr.left, t: r.top - mr.top, r: r.right - mr.left, b: r.bottom - mr.top, cx: r.left + r.width / 2 - mr.left, cy: r.top + r.height / 2 - mr.top });
    const D = R(d);
    const clamp = (v, a, z) => Math.max(a, Math.min(z, v));
    svg.textContent = '';
    mods.forEach((mod) => {
      const m = mod.dataset.m;
      const M = R(mod.getBoundingClientRect());
      // точка входа — ближайший к модулю блок, за который он отвечает (так линии не перекрещиваются)
      const side = M.r <= D.l + 1 || M.l >= D.r - 1;
      const ts = targets(m).map((t) => R(t.getBoundingClientRect()));
      const T = ts.length ? ts.reduce((a, x) => (side ? Math.abs(x.cy - M.cy) < Math.abs(a.cy - M.cy) : Math.abs(x.cx - M.cx) < Math.abs(a.cx - M.cx)) ? x : a) : D;
      let p;
      if (M.r <= D.l + 1) { // модуль слева
        const x1 = M.r, y1 = M.cy, x2 = D.l, y2 = clamp(T.cy + (M.cy - T.cy) * .3, D.t + 24, D.b - 24), mx = (x1 + x2) / 2;
        p = [x1, y1, x2, y2, `M${x1} ${y1}C${mx} ${y1} ${mx} ${y2} ${x2} ${y2}`];
      } else if (M.l >= D.r - 1) { // справа
        const x1 = M.l, y1 = M.cy, x2 = D.r, y2 = clamp(T.cy + (M.cy - T.cy) * .3, D.t + 24, D.b - 24), mx = (x1 + x2) / 2;
        p = [x1, y1, x2, y2, `M${x1} ${y1}C${mx} ${y1} ${mx} ${y2} ${x2} ${y2}`];
      } else if (M.b <= D.t + 1) { // сверху
        const x1 = M.cx, y1 = M.b, x2 = clamp(T.cx + (M.cx - T.cx) * .3, D.l + 24, D.r - 24), y2 = D.t, my = (y1 + y2) / 2;
        p = [x1, y1, x2, y2, `M${x1} ${y1}C${x1} ${my} ${x2} ${my} ${x2} ${y2}`];
      } else { // снизу
        const x1 = M.cx, y1 = M.t, x2 = clamp(T.cx + (M.cx - T.cx) * .3, D.l + 24, D.r - 24), y2 = D.b, my = (y1 + y2) / 2;
        p = [x1, y1, x2, y2, `M${x1} ${y1}C${x1} ${my} ${x2} ${my} ${x2} ${y2}`];
      }
      const g = document.createElementNS(NS, 'g');
      g.setAttribute('class', 'bw'); g.dataset.m = m;
      const path = (cls, extra = {}) => { const e = document.createElementNS(NS, 'path'); e.setAttribute('class', cls); e.setAttribute('d', p[4]); for (const a in extra) e.setAttribute(a, extra[a]); g.append(e); return e; };
      path('bw__l');
      PULSES[m].forEach(([w, dl]) => path(w ? 'pulse pulse--w' : 'pulse', { pathLength: 100, style: `--d:${dl}s` }));
      [[p[0], p[1]], [p[2], p[3]]].forEach(([x, y]) => { const c = document.createElementNS(NS, 'circle'); c.setAttribute('class', 'bw__dot'); c.setAttribute('cx', x); c.setAttribute('cy', y); c.setAttribute('r', 4); g.append(c); });
      svg.append(g);
    });
    paint();
  };

  /* состояния модулей, линий, подсветки и кнопок */
  const paint = () => {
    const newest = mods.find((x) => +x.dataset.s === k)?.dataset.m;
    const hl = hover || newest;
    mods.forEach((x) => {
      const s = +x.dataset.s;
      x.classList.toggle('is-done', s <= k);
      x.classList.toggle('is-new', x.dataset.m === hl);
    });
    $$('.bw', svg).forEach((g) => {
      const s = +mods.find((x) => x.dataset.m === g.dataset.m).dataset.s;
      g.classList.toggle('is-done', s <= k);
      g.classList.toggle('is-new', g.dataset.m === hl);
    });
    $$('.is-hl', box).forEach((x) => x.classList.remove('is-hl'));
    if (hl) targets(hl).forEach((x) => x.classList.add('is-hl'));
    sprintBtns.forEach((b) => {
      const n = +b.dataset.sprint;
      b.setAttribute('aria-pressed', n === k);
      b.classList.toggle('is-done', n <= k);
    });
    typeBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.type === type));
    stateText.innerHTML = k === 4 ? 'В&nbsp;работе у&nbsp;пользователей' : `Тестовый стенд · спринт&nbsp;${k}`;
  };

  const say = () => {
    const done = mods.filter((x) => +x.dataset.s <= k).sort((a, b) => a.dataset.s - b.dataset.s).map((x) => NAMES[x.dataset.m]);
    live.textContent = `${TYPES[type]}, спринт ${k} из 4: ${SPRINTS[k]}. Готово: ${done.join(', ')}.`;
  };

  const setK = (n, announce) => { k = n; box.dataset.k = n; paint(); if (announce) say(); };
  let swapT = 0;
  const setType = (t, announce) => {
    if (t === type) { if (announce) say(); return; }
    type = t; box.dataset.type = t;
    hover = null;
    // линии гаснут, перестраиваются под новый экран и появляются снова
    svg.classList.add('is-swap');
    clearTimeout(swapT);
    swapT = setTimeout(() => { draw(); svg.classList.remove('is-swap'); }, 220);
    paint();
    if (announce) say();
  };

  /* автопоказ: спринты 1 → 4 для каждого типа, пока посетитель не вмешался */
  let touched = false, token = 0, vis = false, running = false;
  const ORDER = ['web', 'mob', 'mod'];
  const autoplay = async () => {
    if (running || touched || B.reduced) return;
    running = true;
    const tk = ++token;
    const ok = () => tk === token && !touched && vis;
    while (ok()) {
      await sleep(k === 4 ? 4200 : 2300);
      if (!ok()) break;
      // после запуска — следующий тип приложения, снова с каркаса
      if (k === 4) { setType(ORDER[(ORDER.indexOf(type) + 1) % ORDER.length]); setK(1); }
      else setK(k + 1);
    }
    if (tk === token) running = false;
  };
  const stop = () => { touched = true; token++; };

  typeBtns.forEach((b) => b.addEventListener('click', () => { stop(); setType(b.dataset.type, true); }));
  sprintBtns.forEach((b) => b.addEventListener('click', () => { stop(); setK(+b.dataset.sprint, true); }));
  box.addEventListener('pointerdown', stop);
  box.addEventListener('focusin', stop);

  // наведение на модуль подсвечивает его часть экрана (только мышь)
  if (B.fine) mods.forEach((x) => {
    x.addEventListener('pointerenter', () => { hover = x.dataset.m; paint(); });
    x.addEventListener('pointerleave', () => { hover = null; paint(); });
  });

  draw();
  if ('ResizeObserver' in window) new ResizeObserver(() => draw()).observe(main);
  else addEventListener('resize', draw);
  document.fonts?.ready.then(draw);

  let started = false;
  new IntersectionObserver(([e]) => {
    vis = e.isIntersecting;
    if (!vis) { token++; running = false; return; }
    draw();
    if (B.reduced || touched) return;
    if (!started) { started = true; setTimeout(() => { if (vis && !touched) { setK(1); autoplay(); } }, 900); }
    else autoplay();
  }, { threshold: .3 }).observe(main);
})();
