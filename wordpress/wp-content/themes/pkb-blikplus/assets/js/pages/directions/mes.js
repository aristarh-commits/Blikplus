/* Производственные системы (MES): живая диаграмма смены и табло «план и факт».
   Все цифры — пример, они считаются здесь же и не связаны с данными заказчика. */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const ov = (a, b, c, d) => Math.max(0, Math.min(b, d) - Math.max(a, c)); // пересечение отрезков
  const clock = (t) => { const m = Math.round(t * 60), h = 8 + Math.floor(m / 60); return `${String(h).padStart(2, '0')}:${String(m % 60).padStart(2, '0')}`; };
  const num = (v) => String(Math.round(v)).replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
  const onScreen = (el, cb, threshold = .3) => new IntersectionObserver(([e]) => cb(e.isIntersecting), { threshold }).observe(el);

  /* ---------- первый экран: диаграмма Ганта, линия «сейчас» идёт по смене ---------- */
  const g = $('[data-gantt]');
  if (g) {
    const X0 = 110, X1 = 506, X = (t) => X0 + (X1 - X0) * t / 12, RATE = 50;
    const rows = [
      { b: [[0, 4.5], [4.8, 9], [9.2, 12]], d: [[6.1, 6.8]] },
      { b: [[0, 3], [3.4, 8], [8.4, 12]], d: [[1.8, 2.4], [9.6, 10.1]] },
      { b: [[0, 6], [6.5, 12]], d: [] },
      { b: [[0, 2.5], [2.9, 7], [7.3, 12]], d: [[4, 5.2]] },
      { b: [[0, 5], [5.5, 12]], d: [[8.2, 8.6]] },
    ];
    const clip = $('.mg-clip', g), now = $('.mg-now', g), tClock = $('[data-mg-clock]', g);
    const heads = $$('.mg-head', g), dots = $$('.mg-dot', g);
    const vPlan = $('[data-mg="plan"]', g), vFact = $('[data-mg="fact"]', g), vDown = $('[data-mg="down"]', g);
    const draw = (t) => {
      const x = X(t);
      clip.setAttribute('width', (x - X0).toFixed(1));
      now.style.transform = `translateX(${(x - X0).toFixed(1)}px)`;
      tClock.textContent = clock(t);
      let fact = 0, down = 0;
      rows.forEach((r, i) => {
        const work = r.b.reduce((s, [a, b]) => s + ov(a, b, 0, t), 0), dn = r.d.reduce((s, [a, b]) => s + ov(a, b, 0, t), 0);
        fact += (work - dn) * RATE; down += dn * 60;
        const isDown = r.d.some(([a, b]) => t >= a && t < b), isGap = !r.b.some(([a, b]) => t >= a && t < b);
        heads[i].setAttribute('cx', x.toFixed(1));
        heads[i].classList.toggle('is-down', isDown); heads[i].classList.toggle('is-gap', isGap);
        dots[i].classList.toggle('is-down', isDown); dots[i].classList.toggle('is-gap', isGap && !isDown);
      });
      vPlan.textContent = num(rows.length * RATE * t); vFact.textContent = num(fact);
      vDown.firstChild.textContent = Math.round(down);
    };
    let t = 5, raf = 0, last = 0, hold = 0;
    const tick = (ts) => {
      const dt = last ? Math.min(.05, (ts - last) / 1000) : 0; last = ts;
      if (hold > 0) { hold -= dt; if (hold <= 0) t = 0; }
      else { t += dt * 12 / 40; if (t >= 12) { t = 12; hold = 1.8; } }
      draw(t); raf = requestAnimationFrame(tick);
    };
    if (B.reduced) draw(8.5);
    else {
      draw(t);
      onScreen(g, (vis) => { cancelAnimationFrame(raf); last = 0; if (vis) raf = requestAnimationFrame(tick); }, 0);
    }
  }

  /* ---------- сцена: табло смены ---------- */
  const box = $('[data-shift]');
  if (!box) return;
  const LINES = [
    { name: 'Линия 1', rate: 63, jobs: [['П‑211', 240], ['П‑212', 300], ['П‑213', 180]], downs: [[3.1, .35, 'Переналадка'], [8.4, .25, 'Замена инструмента']] },
    { name: 'Линия 2', rate: 53, jobs: [['П‑221', 200], ['П‑222', 200], ['П‑223', 200]], downs: [[1.4, .5, 'Нет сырья'], [5.2, 1, 'Ремонт привода']] },
    { name: 'Линия 3', rate: 41.2, jobs: [['П‑231', 240], ['П‑232', 240]], downs: [[6.5, .3, 'Ожидание ОТК']] },
    { name: 'Упаковка', rate: 78, jobs: [['П‑241', 300], ['П‑242', 300], ['П‑243', 300]], downs: [[4, .4, 'Нет тары'], [9.6, .3, 'Переналадка']] },
  ];
  const LATE = -.04, SPEED = 12 / 32; // часов смены за секунду
  LINES.forEach((l) => { l.total = l.jobs.reduce((s, j) => s + j[1], 0); });
  const rows = $$('.shift__row', box);
  const detail = $('[data-detail]', box), panel = $('#shift-detail');
  const playBtn = $('[data-play]', box), restartBtn = $('[data-restart]', box);
  const cl = $('[data-clock]', box), clTag = $('[data-clock-tag]', box), liveSt = $('[data-live-st] span', box);
  const now = $('.shift__now', box);
  const sum = Object.fromEntries($$('[data-sum]', box).map((el) => [el.dataset.sum, el]));
  const ui = rows.map((row, i) => {
    const l = LINES[i], trk = $('.trk', row);
    // границы партий (по количеству) и отметки простоев (по времени)
    let acc = 0;
    $('.trk__cuts', row).innerHTML = l.jobs.slice(0, -1).map(([, q]) => { acc += q; return `<i style="left:${(acc / l.total * 100).toFixed(2)}%"></i>`; }).join('');
    $('.trk__marks', row).innerHTML = l.downs.map(([a, d]) => `<i style="left:${(a / 12 * 100).toFixed(2)}%;width:${(d / 12 * 100).toFixed(2)}%"></i>`).join('');
    return { row, trk, marks: $$('.trk__marks i', row), st: $('[data-st]', row), fact: $('[data-fact]', row), plan: $('[data-plan]', row), dev: $('[data-dev]', row), last: {} };
  });

  // состояние линии в момент t
  const state = (l, t) => {
    const dn = l.downs.reduce((s, [a, d]) => s + ov(a, a + d, 0, t), 0);
    const fact = Math.min(l.total, l.rate * (t - dn));
    const plan = l.total * t / 12;
    const cur = l.downs.find(([a, d]) => t >= a && t < a + d);
    let rest = fact, job = null;
    const jobs = l.jobs.map(([id, q]) => { const done = Math.max(0, Math.min(q, rest)); rest -= done; const o = { id, q, done }; if (!job && done < q) job = o; return o; });
    return { fact, plan, dev: plan > 1 ? fact / plan - 1 : 0, down: cur, downMin: dn * 60, jobs, job, done: fact >= l.total };
  };
  const pct = (v) => { const r = Math.round(v * 100); return `${r > 0 ? '+' : r < 0 ? '−' : ''}${Math.abs(r)}\u00a0%`; };
  const set = (el, key, v, cache) => { if (cache[key] !== v) { cache[key] = v; el.textContent = v; } };

  let t = 2.5, sel = 1, paused = false, userPaused = false, closedAt = 0, raf = 0, last = 0, vis = false, lastDetail = -1;

  const renderDetail = (force) => {
    const stamp = Math.floor(t * 20);
    if (!force && stamp === lastDetail) return;
    lastDetail = stamp;
    const l = LINES[sel], s = state(l, t);
    const late = s.dev < LATE && !s.done;
    const title = t < .05 ? 'Смена начинается' : s.done ? 'Задание выполнено' : t >= 12 ? `Не&nbsp;хватило ${num(l.total - s.fact)}&nbsp;шт` : s.down ? `Простой: ${s.down[2].toLowerCase()}` : late ? `Отстаёт на&nbsp;${Math.abs(Math.round(s.dev * 100))}&nbsp;%` : 'Идёт по&nbsp;плану';
    const downs = l.downs.filter(([a]) => t >= a);
    detail.innerHTML = `<p class="sd__k"><span>0${sel + 1}</span>${l.name} · пример</p>`
      + `<h3 class="${late || s.down ? 'is-late' : ''}">${title}</h3>`
      + `<div class="sd__nums"><div><small>Факт, шт</small><b class="l">${num(s.fact)}</b></div><div><small>План к&nbsp;${clock(t)}</small><b>${num(s.plan)}</b></div></div>`
      + '<h4 class="sd__h">Сменное задание</h4><ul class="sd__jobs">'
      + s.jobs.map((j) => `<li class="${j.done >= j.q ? 'is-done' : j === s.job ? 'is-cur' : ''}"><b>Партия ${j.id}</b><span>${num(j.done)} из&nbsp;${j.q}&nbsp;шт</span><i style="--v:${(j.done / j.q).toFixed(3)}"></i></li>`).join('')
      + '</ul><h4 class="sd__h sd__h--warm">Простои</h4>'
      + (downs.length ? '<ul class="sd__downs">' + downs.map(([a, d, why]) => { const on = t < a + d; return `<li class="${on ? 'is-on' : ''}"><time>${clock(a)}</time><b>${why}</b><span>${on ? 'идёт' : Math.round(d * 60) + '&nbsp;мин'}</span></li>`; }).join('') + '</ul>' : '<p class="sd__none">Простоев пока нет</p>')
      + '<p class="sd__note">Причину остановки мастер выбирает на&nbsp;терминале&nbsp;— она сразу попадает в&nbsp;отчёт смены.</p>';
  };

  const render = () => {
    const p = t / 12;
    now.style.setProperty('--p', p.toFixed(4));
    set(cl, 'c', clock(t), cl); clTag.textContent = cl.textContent;
    let P = 0, F = 0, D = 0;
    ui.forEach((u, i) => {
      const l = LINES[i], s = state(l, t);
      P += s.plan; F += s.fact; D += s.downMin;
      u.trk.style.setProperty('--p', p.toFixed(4)); u.trk.style.setProperty('--f', (s.fact / l.total).toFixed(4));
      u.marks.forEach((m, k) => m.classList.toggle('on', t >= l.downs[k][0]));
      const late = s.dev < LATE && !s.done;
      u.row.classList.toggle('is-late', late); u.row.classList.toggle('is-down', !!s.down); u.row.classList.toggle('is-done', s.done);
      set(u.st, 'st', s.done ? 'задание выполнено' : t >= 12 ? `не\u00a0хватило ${num(l.total - s.fact)}\u00a0шт` : s.down ? `простой · ${s.down[2].toLowerCase()}` : `работает · ${s.job ? s.job.id : ''}`, u.last);
      set(u.fact, 'f', num(s.fact), u.last); set(u.plan, 'p', num(s.plan), u.last); set(u.dev, 'd', pct(s.dev), u.last);
    });
    const dev = P > 1 ? F / P - 1 : 0;
    sum.plan.textContent = num(P); sum.fact.textContent = num(F); sum.dev.textContent = pct(dev); sum.down.textContent = `${Math.round(D)} мин`;
    sum.dev.classList.toggle('is-late', dev < LATE);
    renderDetail();
  };

  const setPaused = (v) => { paused = v; box.classList.toggle('is-paused', v); playBtn.setAttribute('aria-label', v ? 'Продолжить смену' : 'Пауза'); };
  const loop = (ts) => {
    const dt = last ? Math.min(.05, (ts - last) / 1000) : 0; last = ts;
    if (!paused) {
      if (t >= 12) { closedAt += dt; if (closedAt > 5 && !userPaused) restart(); }
      else { t = Math.min(12, t + dt * SPEED); if (t >= 12) close(); }
      render();
    }
    raf = vis ? requestAnimationFrame(loop) : 0;
  };
  const run = () => { cancelAnimationFrame(raf); last = 0; if (vis) raf = requestAnimationFrame(loop); };
  const close = () => { closedAt = 0; box.classList.add('is-closed'); liveSt.textContent = 'Смена закрыта'; renderDetail(true); };
  const restart = () => { t = 0; closedAt = 0; box.classList.remove('is-closed'); liveSt.textContent = 'Идёт смена'; render(); renderDetail(true); };

  // выбор линии: мышь, клавиатура
  const pick = (i, focus) => {
    sel = (i + rows.length) % rows.length;
    rows.forEach((r, k) => { const on = k === sel; r.setAttribute('aria-selected', on); r.tabIndex = on ? 0 : -1; if (on && focus) r.focus(); });
    panel.setAttribute('aria-labelledby', rows[sel].id);
    renderDetail(true);
  };
  rows.forEach((r, i) => {
    r.addEventListener('click', () => pick(i));
    r.addEventListener('keydown', (e) => {
      const d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); pick(sel + d, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); pick(e.key === 'Home' ? 0 : rows.length - 1, true); }
    });
  });
  playBtn.addEventListener('click', () => {
    if (t >= 12) { userPaused = false; setPaused(false); restart(); run(); return; }
    userPaused = !paused; setPaused(!paused); run();
  });
  restartBtn.addEventListener('click', () => { userPaused = false; setPaused(false); restart(); run(); });

  if (B.reduced) {
    // меньше движения: сразу итог смены, запуск — только по кнопке
    t = 12; setPaused(true); userPaused = true; close(); render(); pick(1);
    playBtn.setAttribute('aria-label', 'Показать смену заново');
  } else {
    render(); pick(1);
  }
  onScreen($('.shift__board', box), (v) => { vis = v; run(); }, .25);
})();
