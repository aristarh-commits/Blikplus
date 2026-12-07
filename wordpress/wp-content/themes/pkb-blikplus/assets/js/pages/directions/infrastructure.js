/* ИТ‑инфраструктура: свет на глобусе за курсором и сцена «мониторинг и восстановление» */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---------- первый экран: освещённая сторона глобуса тянется за курсором ---------- */
  const art = $('[data-globe]');
  const fill = art && $('#gbFill', art);
  if (fill && B.fine && !B.reduced) {
    const home = [.36, .3];
    let [x, y] = home, [tx, ty] = home, raf = 0;
    const step = () => {
      x += (tx - x) * .12; y += (ty - y) * .12;
      fill.setAttribute('cx', x.toFixed(3)); fill.setAttribute('cy', y.toFixed(3));
      raf = Math.abs(tx - x) + Math.abs(ty - y) > .002 ? requestAnimationFrame(step) : 0;
    };
    const go = () => { if (!raf) raf = requestAnimationFrame(step); };
    art.addEventListener('pointermove', (e) => {
      const r = art.getBoundingClientRect();
      tx = .18 + .56 * Math.min(1, Math.max(0, (e.clientX - r.left) / r.width));
      ty = .14 + .56 * Math.min(1, Math.max(0, (e.clientY - r.top) / r.height));
      go();
    });
    art.addEventListener('pointerleave', () => { [tx, ty] = home; go(); });
  }

  /* ---------- сцена: мониторинг → сбой и оповещение → восстановление → проверка ---------- */
  const box = $('[data-mon]');
  if (!box) return;
  const tabs = $$('[role="tab"]', box);
  const bars = $$('.mon__bar i', box);
  const st = $('[data-mon-st]', box), clock = $('[data-mon-clock]', box), log = $('[data-mon-log]', box);
  const run = $('[data-mon-run]', box), runT = $('[data-mon-run-t]', box);
  const pcts = $$('[data-mon-pct]', box);
  const n = tabs.length;

  const STATUS = ['Все узлы на связи', 'Сбой: «Учёт» не отвечает', 'Восстановление из копии', 'Восстановлено и проверено'];
  // журнал событий — пример, время условное. [шаг, время, событие, цвет: l — данные, w — тревога]
  const LOG = [
    [0, '02:00:00', 'Ночная копия сохранена на&nbsp;резервной площадке', 'l'],
    [0, '02:40:00', 'Пробное восстановление ночной копии прошло', 'l'],
    [0, '14:02:00', 'Все узлы отвечают на&nbsp;проверки', ''],
    [1, '14:02:10', '«Учёт» не&nbsp;отвечает на&nbsp;проверку', 'w'],
    [1, '14:02:12', 'Оповещение ушло дежурному инженеру', 'w'],
    [2, '14:09:00', 'Запущено восстановление из&nbsp;ночной копии', 'l'],
    [2.5, '14:31:00', 'Данные восстановлены на&nbsp;сервер', 'l'],
    [3, '14:34:00', 'Проверка: база открывается, обмен идёт', 'l'],
    [3, '14:35:00', 'Все узлы снова на&nbsp;связи', ''],
  ];
  const KEEP = 4;
  const R0 = 14 * 3600 + 9 * 60, RDUR = 22 * 60; // восстановление на условных часах: 14:09 → 14:31
  const hms = (sec) => [sec / 3600, (sec / 60) % 60, sec % 60].map((v) => String(Math.floor(v)).padStart(2, '0')).join(':');

  let timers = [], raf = 0, pv = -1, touched = false;

  const stopAll = () => {
    timers.forEach(clearTimeout); timers = [];
    if (raf) cancelAnimationFrame(raf); raf = 0;
    run.classList.remove('is-running');
  };
  const at = (ms, fn) => timers.push(setTimeout(fn, ms));

  const setP = (p) => {
    box.style.setProperty('--p', p.toFixed(3));
    const v = Math.round(p * 100);
    if (v !== pv) { pv = v; pcts.forEach((t) => { t.textContent = v; }); }
  };
  const addLog = (e, fresh) => {
    const li = document.createElement('li');
    li.className = [e[3] && `is-${e[3]}`, fresh && 'is-new'].filter(Boolean).join(' ');
    li.innerHTML = `<time>${e[1]}</time><span>${e[2]}</span>`;
    log.append(li);
    while (log.children.length > KEEP) log.firstElementChild.remove();
    clock.textContent = e[1];
  };
  const setStage = (k, alert, done) => {
    box.dataset.s = k;
    box.classList.toggle('is-alert', !!alert);
    st.textContent = STATUS[k];
    tabs.forEach((t) => {
      const i = +t.dataset.k, on = i === k;
      t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1;
      t.classList.toggle('is-done', i < k || (on && !!done));
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
    });
    bars.forEach((b, i) => b.classList.toggle('is-on', i <= k));
  };

  // статичный вид шага: схема, журнал и часы — как в этот момент сценария
  const show = (k) => {
    stopAll();
    setStage(k, k === 1, k === 3);
    const p = k === 2 ? .64 : k === 3 ? 1 : 0;
    setP(p);
    log.textContent = '';
    LOG.filter((e) => e[0] <= k).forEach((e) => addLog(e, false));
    if (k === 2) clock.textContent = hms(R0 + RDUR * p);
  };

  // восстановление: полоса на сервере и условные часы идут вместе
  const restore = (dur, done) => {
    const t0 = performance.now();
    const f = (now) => {
      const t = Math.min(1, (now - t0) / dur);
      const p = t < .5 ? 2 * t * t : 1 - (-2 * t + 2) ** 2 / 2;
      setP(p); clock.textContent = hms(R0 + RDUR * p);
      if (t < 1) raf = requestAnimationFrame(f); else { raf = 0; done(); }
    };
    raf = requestAnimationFrame(f);
  };

  // весь сценарий сбоя — около 11 секунд
  const play = () => {
    touched = true;
    show(0);
    runT.textContent = 'Смоделировать сбой';
    run.classList.add('is-running');
    at(900, () => { setStage(1, false); addLog(LOG[3], true); });
    at(2300, () => { setStage(1, true); addLog(LOG[4], true); });
    at(4300, () => { setStage(2); addLog(LOG[5], true); restore(4200, () => addLog(LOG[6], true)); });
    at(9300, () => { setStage(3); addLog(LOG[7], true); });
    at(10800, () => {
      addLog(LOG[8], true); setStage(3, false, true);
      run.classList.remove('is-running'); runT.textContent = 'Повторить сбой';
    });
  };

  const pick = (k, focus) => {
    touched = true;
    show((k + n) % n);
    runT.textContent = 'Смоделировать сбой';
    if (focus) tabs.find((t) => t.tabIndex === 0).focus();
  };
  tabs.forEach((t) => {
    t.addEventListener('click', () => pick(+t.dataset.k));
    t.addEventListener('keydown', (e) => {
      const cur = +box.dataset.s;
      const d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); pick(cur + d, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); pick(e.key === 'Home' ? 0 : n - 1, true); }
    });
  });
  run.addEventListener('click', play);

  // без анимации сразу показываем итог: данные восстановлены и проверены
  if (B.reduced) { show(n - 1); return; }
  show(0);
  // когда схема впервые на экране и посетитель её не трогал — один раз проигрываем сбой сами
  const map = $('.mon__map', box);
  const io = new IntersectionObserver(([e]) => {
    if (!e.isIntersecting) return;
    io.disconnect();
    setTimeout(() => { if (!touched) play(); }, 1400);
  }, { threshold: .5 });
  io.observe(map);
})();
