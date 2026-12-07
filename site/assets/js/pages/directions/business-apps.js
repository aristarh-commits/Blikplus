/* Бизнес‑приложения: заказ заполняется и расходится по документам (первый экран),
   сцена «ввод один раз»: заказ проходит склад → производство → бухгалтерию → отчёт вручную или через обмен. */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  /* ---------- первый экран: поля заказа заполняются, данные уходят в счёт и накладную ---------- */
  const art = $('[data-ba-art]');
  if (art) {
    const svg = $('svg', art);
    const step = (i, on) => $$(`[data-r="${i}"]`, svg).forEach((x) => x.classList.toggle('is-on', on));
    if (B.reduced) for (let i = 0; i <= 5; i++) step(i, true);
    else {
      let vis = false, running = false;
      const loop = async () => {
        running = true;
        while (vis) {
          for (let i = 0; i <= 5 && vis; i++) {
            $$('.is-typing', svg).forEach((x) => x.classList.remove('is-typing'));
            step(i, true);
            const row = $(`.ba-row[data-r="${i}"]`, svg); if (row) row.classList.add('is-typing');
            await sleep(i < 5 ? 900 : 600);
          }
          $$('.is-typing', svg).forEach((x) => x.classList.remove('is-typing'));
          await sleep(3200);
          svg.classList.add('is-reset');
          await sleep(700);
          for (let i = 0; i <= 5; i++) step(i, false);
          await sleep(60);
          svg.classList.remove('is-reset');
          await sleep(700);
        }
        running = false;
      };
      new IntersectionObserver(([e]) => { vis = e.isIntersecting; if (vis && !running) setTimeout(loop, 1400); }).observe(art);
    }
  }

  /* ---------- сцена «ввод один раз» ---------- */
  const box = $('[data-once]');
  if (!box) return;
  const line = $('.once__line', box);
  const rail = $('.once__rail', box);
  const dot = $('.once__dot', box);
  const fill = $('.once__fill', box);
  const cols = $$('.once__col', box);
  const docNode = $('.once__node', cols[0]);
  const st = cols.slice(1);
  const segBtns = $$('.once__seg button', box);
  const nums = $$('.once__stats b', box);
  const live = $('[data-once-live]', box);
  let mode = 'before', token = 0, geo = null;

  // геометрия рельса: по центрам узлов (горизонтально на широком экране, вертикально на телефоне)
  const measure = () => {
    const lr = line.getBoundingClientRect();
    const c = (el) => { const r = el.getBoundingClientRect(); return [r.left + r.width / 2 - lr.left, r.top + r.height / 2 - lr.top]; };
    const pts = cols.map((x) => c($('.once__node', x)));
    const v = Math.abs(pts[1][0] - pts[0][0]) < 2;
    const a = pts[0], z = pts[pts.length - 1];
    const len = v ? z[1] - a[1] : z[0] - a[0];
    rail.style.left = a[0] + 'px'; rail.style.top = a[1] + 'px';
    rail.style.width = v ? '0px' : len + 'px'; rail.style.height = v ? len + 'px' : '0px';
    rail.classList.toggle('is-v', v);
    dot.style.left = a[0] + 'px'; dot.style.top = a[1] + 'px';
    geo = { v, len, stops: pts.map((p) => (v ? p[1] - a[1] : p[0] - a[0]) / len) };
    setP(curP);
  };
  let curP = 0;
  const setP = (p) => {
    curP = p; if (!geo) return;
    const d = p * geo.len;
    // в режиме «как сейчас» бумага едет над рельсом (--lift), чтобы не закрывать значок станции
    dot.style.transform = geo.v ? `translate(-50%, calc(-50% + ${d}px))` : `translate(calc(-50% + ${d}px), calc(-50% - var(--lift, 0px)))`;
    fill.style.transform = geo.v ? `scaleY(${p})` : `scaleX(${p})`;
  };
  const tween = (to, dur, tk) => new Promise((res) => {
    const from = curP, t0 = performance.now();
    const f = (t) => {
      if (tk !== token) return res(false);
      const k = Math.min((t - t0) / dur, 1), e = mode === 'after' ? k : (1 - Math.cos(Math.PI * k)) / 2;
      setP(from + (to - from) * e);
      // в режиме «как будет» станция загорается, когда импульс проходит её узел
      if (mode === 'after') st.forEach((s, i) => { if (curP >= geo.stops[i + 1] - .005) s.classList.add('is-done'); });
      if (k < 1) requestAnimationFrame(f); else res(true);
    };
    requestAnimationFrame(f);
  });
  const wait = async (ms, tk) => { await sleep(ms); return tk === token; };

  const reset = () => {
    st.forEach((s) => s.classList.remove('is-typing', 'is-manual', 'is-done'));
    cols[0].classList.remove('is-sent');
    box.classList.remove('is-end');
    setP(0);
  };
  const final = () => { // конечное состояние без анимации
    reset();
    cols[0].classList.add('is-sent');
    st.forEach((s) => s.classList.add(mode === 'after' ? 'is-done' : 'is-manual'));
    setP(1); box.classList.add('is-end');
  };

  const run = async () => {
    const tk = ++token;
    reset();
    if (B.reduced || !geo) { final(); return true; }
    if (!(await wait(500, tk))) return false;
    cols[0].classList.add('is-sent');
    if (mode === 'after') {
      if (!(await wait(300, tk))) return false;
      if (!(await tween(1, 2600, tk))) return false;
    } else {
      // ручной перенос: бумага медленно едет от станции к станции, на каждой заказ набирают заново
      for (let i = 0; i < st.length; i++) {
        if (!(await tween(geo.stops[i + 1], 1100, tk))) return false;
        st[i].classList.add('is-typing');
        if (!(await wait(1500, tk))) return false;
        st[i].classList.remove('is-typing'); st[i].classList.add('is-manual');
        if (!(await wait(250, tk))) return false;
      }
    }
    box.classList.add('is-end');
    return true;
  };

  const setMode = (m, announce) => {
    if (m !== mode) {
      mode = m;
      box.classList.toggle('is-after', m === 'after');
      segBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.mode === m));
      nums.forEach((b) => { b.textContent = m === 'after' ? b.dataset.b : b.dataset.a; b.classList.remove('is-flip'); void b.offsetWidth; b.classList.add('is-flip'); });
    }
    if (announce) live.textContent = m === 'after'
      ? 'Как будет: заказ вводят один раз, склад, производство, бухгалтерия и отчёт получают его через обмен.'
      : 'Как сейчас: заказ переносят вручную на каждом участке, в бухгалтерии возникло расхождение.';
    return run();
  };

  /* автопоказ: «как сейчас» → «как будет» → снова, пока посетитель не нажал */
  let touched = false, auto = false;
  const autoplay = async () => {
    if (auto) return; auto = true;
    while (!touched) {
      const ok = await run();
      if (touched || !ok) break;
      await sleep(mode === 'after' ? 3400 : 2000);
      if (touched) break;
      mode === 'after' ? setModeQuiet('before') : setModeQuiet('after');
      if (!vis) break;
    }
    auto = false;
  };
  const setModeQuiet = (m) => { // смена режима без запуска (автопоказ запустит сам)
    mode = m; box.classList.toggle('is-after', m === 'after');
    segBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.mode === m));
    nums.forEach((b) => { b.textContent = m === 'after' ? b.dataset.b : b.dataset.a; b.classList.remove('is-flip'); void b.offsetWidth; b.classList.add('is-flip'); });
  };
  const stop = () => { touched = true; };

  segBtns.forEach((b) => b.addEventListener('click', () => { stop(); setMode(b.dataset.mode, true); }));
  $('[data-once-run]', box).addEventListener('click', () => { stop(); run(); });

  measure();
  addEventListener('resize', measure);
  document.fonts?.ready.then(measure);

  let vis = false, started = false;
  new IntersectionObserver(([e]) => {
    vis = e.isIntersecting;
    if (vis) measure();
    if (B.reduced) { if (!started) { started = true; final(); } return; }
    if (vis && !touched && !started) { started = true; setTimeout(autoplay, 900); }
    else if (vis && !touched && !auto) autoplay();
    else if (!vis && !touched) { token++; final(); } // пауза: прерываем проход и показываем итог
  }, { threshold: .3 }).observe(line);
  final(); // до первого показа — итоговое состояние, без пустых карточек
})();
