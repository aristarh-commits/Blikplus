/* Партнёрство: стыковка модулей по прокрутке, матрица ответственности, испытания на стенде, заявка */
(() => {
  const B = window.Blik || {};
  const d = document;
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const easeIO = (t) => (t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
  const onMq = (mq, fn) => (mq.addEventListener ? mq.addEventListener('change', fn) : mq.addListener(fn));

  /* ---------- 1. Стыковка модулей ---------- */
  const dock = d.querySelector('[data-dock]');
  if (dock) {
    const sys = dock.querySelector('[data-dock-sys]');
    const L = dock.querySelector('[data-dock-l]'), R = dock.querySelector('[data-dock-r]'), seam = dock.querySelector('[data-dock-seam]');
    const steps = [...dock.querySelectorAll('.dock__steps li')], fills = steps.map((li) => li.querySelector('.dock__fill'));
    // тот же запрос, что и в CSS: закреплённая сцена только на широком и достаточно высоком экране
    const pinMq = matchMedia('(min-width: 641px) and (min-height: 600px) and (prefers-reduced-motion: no-preference)');
    const vMq = matchMedia('(max-width: 640px)');
    const SEG = [[0, .28], [.28, .6], [.6, .9]], DOCK = .6; // доли прокрутки: шаги и момент стыковки
    let mode = '', top = 0, dist = 1, D = 0, S0 = 0, v = false, pos = 0, raf = 0, docked = null, stepI = -1, iface = null, played = false;

    const measure = () => {
      top = dock.getBoundingClientRect().top + scrollY;
      dist = Math.max(1, dock.offsetHeight - innerHeight);
      v = vMq.matches;
      // сдвиг на старте: на широком экране — в свободные поля; на планшете полей нет — модули ещё и чуть уменьшены
      const w = sys.offsetWidth, free = (innerWidth - w) / 2;
      if (v) { D = 64; S0 = 0; } else if (free >= w * .12) { D = w * .12; S0 = 0; } else { D = Math.max(40, free + 16); S0 = .1; }
    };
    // k — насколько модули сблизились (0…1); pp — прогресс прокрутки (только в закреплённом режиме)
    const render = (k, pp) => {
      const off = ((1 - k) * D).toFixed(1);
      const sc = S0 ? ` scale(${(1 - (1 - k) * S0).toFixed(4)})` : '';
      L.style.transform = (v ? `translate3d(0,${-off}px,0)` : `translate3d(${-off}px,0,0)`) + sc;
      R.style.transform = (v ? `translate3d(0,${off}px,0)` : `translate3d(${off}px,0,0)`) + sc;
      L.style.opacity = R.style.opacity = (.45 + .55 * k).toFixed(3);
      const s = clamp(k * 1.3, 0, 1).toFixed(3);
      seam.style.transform = v ? `scaleX(${s})` : `scaleY(${s})`;
      const dk = k > .995;
      if (dk !== docked) { docked = dk; dock.classList.toggle('is-docked', dk); }
      let fi = k > .4;
      if (pp != null) {
        const si = pp < SEG[1][0] ? 0 : pp < SEG[2][0] ? 1 : 2;
        fi = si >= 1;
        if (si !== stepI) { stepI = si; steps.forEach((li, i) => li.classList.toggle('is-on', i <= si)); }
        fills.forEach((f, i) => { f.style.transform = `scaleX(${clamp((pp - SEG[i][0]) / (SEG[i][1] - SEG[i][0]), 0, 1).toFixed(3)})`; });
      }
      if (fi !== iface) { iface = fi; dock.classList.toggle('is-iface', fi); }
    };
    const goal = () => clamp((scrollY - top) / dist, 0, 1);
    const frame = () => render(easeIO(clamp(pos / DOCK, 0, 1)), pos);
    const tick = () => {
      raf = 0;
      const g = goal();
      pos += (g - pos) * .18;
      if (Math.abs(g - pos) < .0005) pos = g; else raf = requestAnimationFrame(tick);
      frame();
    };
    const kick = () => { if (mode === 'pin' && !raf) raf = requestAnimationFrame(tick); };

    // без закрепления (телефон, низкий экран, «меньше движения»): стыковка один раз при появлении
    const play = () => {
      if (played) return; played = true;
      if (B.reduced) { render(1); return; }
      const t0 = performance.now();
      const step = (t) => { const k = clamp((t - t0) / 1700, 0, 1); render(easeIO(k)); if (k < 1 && mode === 'appear') requestAnimationFrame(step); };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting && mode === 'appear') play(); }), { threshold: .3 });

    const setMode = () => {
      cancelAnimationFrame(raf); raf = 0; docked = iface = null; stepI = -1;
      measure();
      mode = pinMq.matches ? 'pin' : 'appear';
      if (mode === 'pin') { pos = goal(); frame(); return; }
      steps.forEach((li) => li.classList.remove('is-on'));
      fills.forEach((f) => { f.style.transform = ''; });
      if (B.reduced) played = true;
      render(played ? 1 : 0);
      if (!played) io.observe(sys);
    };
    const remeasure = () => { measure(); if (mode === 'pin') kick(); else render(played ? 1 : 0); };

    addEventListener('scroll', kick, { passive: true });
    addEventListener('resize', remeasure);
    addEventListener('load', remeasure);
    d.fonts?.ready.then(remeasure);
    if ('ResizeObserver' in window) new ResizeObserver(() => { if (mode === 'pin') { measure(); kick(); } }).observe(d.body);
    onMq(pinMq, setMode);
    onMq(vMq, setMode);
    setMode();
  }

  /* ---------- 2. Матрица ответственности: огоньки переезжают между колонками ---------- */
  const mx = d.querySelector('[data-mx]');
  if (mx) {
    const WHO = ['ваша команда', 'вместе', 'ПКБ БЛИК+'];
    // 0 — ваша команда, 1 — вместе, 2 — ПКБ БЛИК+; строки: платы, прошивка, интеграция, приложение, стенд, документация, сопровождение
    const S = {
      device: { m: [0, 1, 2, 2, 1, 1, 1], t: 'Схемы и платы — ваши. Мы подключаемся на прошивке и берём на себя интеграции и приложение.' },
      soft: { m: [2, 2, 1, 0, 2, 1, 1], t: 'Приложение — ваше. Мы проектируем устройство и прошивку, обмен данными настраиваем вместе.' },
      stand: { m: [0, 0, 1, 0, 2, 2, 1], t: 'Модули ваши. Мы собираем испытательный стенд, ведём протоколы и помогаем со стыками.' },
    };
    const rows = [...mx.querySelectorAll('.mx__rows > li')];
    const btns = [...mx.querySelectorAll('[data-mx-s]')], desc = mx.querySelector('[data-mx-desc]'), nums = [...mx.querySelectorAll('[data-mx-n]')];
    const plural = (n) => (n % 10 === 1 && n % 100 !== 11 ? 'работа' : n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14) ? 'работы' : 'работ');
    const set = (key) => {
      const s = S[key]; if (!s) return;
      btns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.mxS === key));
      rows.forEach((li, i) => {
        li.dataset.who = s.m[i]; li.style.setProperty('--c', s.m[i]);
        const sr = li.querySelector('[data-mx-sr]'); if (sr) sr.textContent = ` — отвечает: ${WHO[s.m[i]]}`;
      });
      desc.textContent = s.t;
      nums.forEach((b, j) => {
        const n = s.m.filter((x) => x === j).length;
        b.textContent = n; if (b.nextElementSibling) b.nextElementSibling.textContent = plural(n);
      });
    };
    btns.forEach((b) => b.addEventListener('click', () => set(b.dataset.mxS)));
    set((btns.find((b) => b.getAttribute('aria-pressed') === 'true') || btns[0]).dataset.mxS);
  }

  /* ---------- 3. Испытательный стенд: сценарии по очереди, протокол заполняется ---------- */
  const bench = d.querySelector('[data-bench]');
  if (bench) {
    const W = {};
    bench.querySelectorAll('.wire').forEach((w) => { W[w.dataset.w] = w; });
    const rows = [...bench.querySelectorAll('tbody tr')];
    const state = bench.querySelector('[data-bench-state]'), btn = bench.querySelector('[data-bench-run]');
    // фазы каждого сценария: [длительность, провода]; tx — к стенду, rx — от стенда, w — белый импульс (команды)
    const TESTS = [
      [[1900, { a: 'tx w', c: 'rx w' }]],
      [[1900, { d: 'tx', b: 'rx' }]],
      [[1000, { c: 'cut' }], [1400, { c: 'rx w', a: 'tx w' }]],
      [[2200, { a: 'tx w', b: 'rx', c: 'rx w', d: 'tx' }]],
    ];
    const ST = ['ожидает', 'идёт', 'пройдено'];
    let timers = [];
    const later = (fn, t) => timers.push(setTimeout(fn, t));
    const setW = (map) => Object.entries(W).forEach(([k, w]) => { w.className = 'wire' + (map[k] ? ' ' + map[k] : ''); });
    const setRow = (i, st) => {
      const r = rows[i]; r.classList.toggle('is-run', st === 1); r.classList.toggle('is-ok', st === 2);
      r.querySelector('.st').textContent = ST[st];
    };
    const finish = () => {
      rows.forEach((_, i) => setRow(i, 2));
      setW({ a: 'ok', b: 'ok', c: 'ok', d: 'ok' });
      state.textContent = 'протокол заполнен';
      bench.classList.remove('is-run'); bench.classList.add('is-done');
    };
    const run = () => {
      timers.forEach(clearTimeout); timers = [];
      bench.classList.remove('is-done');
      rows.forEach((_, i) => setRow(i, 0)); setW({});
      if (B.reduced) { finish(); return; }
      bench.classList.add('is-run');
      let t = 300;
      TESTS.forEach((phases, i) => {
        later(() => { setRow(i, 1); state.textContent = `испытание ${i + 1} из ${TESTS.length}`; }, t);
        phases.forEach(([dur, map]) => { later(() => setW(map), t); t += dur; });
        later(() => { setRow(i, 2); setW({}); }, t);
        t += 350;
      });
      later(finish, t);
    };
    btn.addEventListener('click', run);
    const bio = new IntersectionObserver((es) => { if (es.some((e) => e.isIntersecting)) { bio.disconnect(); run(); } }, { threshold: .35 });
    bio.observe(bench);
  }

  /* ---------- 4. Заявка с темой «партнёрство» ---------- */
  d.querySelectorAll('[data-partner-ask]').forEach((f) => f.addEventListener('submit', (e) => {
    e.preventDefault();
    const msg = (f.querySelector('input')?.value || '').trim();
    if (B.openModal) B.openModal('contact', { topic: 'partner', message: msg });
  }));
})();
