/* Обработка данных и сквозная аналитика: сцена «от цифры к источнику».
   Столбец маржи раскрывается до записей трёх систем; провода и импульсы ведут от источников к цифре. */
(() => {
  const B = window.Blik || {};
  const box = document.querySelector('[data-drill]');
  if (!box) return;
  const $ = (s, r = box) => r.querySelector(s);
  const NS = 'http://www.w3.org/2000/svg';

  // Пример: [номер записи, пояснение, значение]. s — отгрузки (выручка), p — партии (себестоимость), f — расходы периода.
  const months = [
    { m: 'Май', full: 'Май', s: [['О‑287', 'клиент А', 12.4], ['О‑291', 'клиент Б', 10.8], ['О‑296', 'клиент В', 9.6]], p: [['П‑0391', 'линия 1', 7.9], ['П‑0394', 'линия 2', 6.8], ['П‑0398', 'линия 1', 6.1]], f: [['Р‑041', 'доставка', 1.6], ['Р‑044', 'аренда склада', 1.2], ['Р‑047', 'банк', 0.9]] },
    { m: 'Июн', full: 'Июнь', s: [['О‑302', 'клиент А', 14.1], ['О‑305', 'клиент Г', 11.7], ['О‑309', 'клиент Б', 10.2]], p: [['П‑0402', 'линия 2', 8.6], ['П‑0405', 'линия 1', 7.3], ['П‑0409', 'линия 2', 6.4]], f: [['Р‑052', 'доставка', 1.7], ['Р‑055', 'аренда склада', 1.3], ['Р‑058', 'банк', 1.0]] },
    { m: 'Июл', full: 'Июль', s: [['О‑314', 'клиент В', 11.2], ['О‑317', 'клиент А', 10.4], ['О‑321', 'клиент Д', 9.9]], p: [['П‑0418', 'линия 1', 7.4], ['П‑0421', 'линия 2', 6.9, 1], ['П‑0427', 'линия 1', 6.5]], f: [['Р‑063', 'доставка', 1.8], ['Р‑066', 'аренда склада', 1.4], ['Р‑069', 'банк', 1.1]],
      warn: ['П‑0421: себестоимость в&nbsp;MES и&nbsp;в&nbsp;бухгалтерии не&nbsp;совпадает', 'В&nbsp;отчёт взята цифра MES, запись ушла в&nbsp;список на&nbsp;сверку.'] },
    { m: 'Авг', full: 'Август', s: [['О‑326', 'клиент Б', 15.3], ['О‑330', 'клиент А', 12.6], ['О‑334', 'клиент Г', 11.4]], p: [['П‑0433', 'линия 2', 9.1], ['П‑0436', 'линия 1', 7.8], ['П‑0440', 'линия 2', 7.0]], f: [['Р‑074', 'доставка', 1.9], ['Р‑077', 'аренда склада', 1.3], ['Р‑080', 'банк', 1.2]] },
    { m: 'Сен', full: 'Сентябрь', s: [['О‑339', 'клиент А', 16.0], ['О‑343', 'клиент Д', 13.2], ['О‑347', 'клиент В', 12.1]], p: [['П‑0446', 'линия 1', 9.7], ['П‑0449', 'линия 2', 8.0], ['П‑0453', 'линия 1', 7.4]], f: [['Р‑085', 'доставка', 2.0], ['Р‑088', 'аренда склада', 1.5], ['Р‑091', 'банк', 1.1]] },
    { m: 'Окт', full: 'Октябрь', s: [['О‑352', 'клиент Б', 17.2], ['О‑356', 'клиент А', 14.5], ['О‑360', 'клиент Г', 12.8]], p: [['П‑0458', 'линия 2', 10.3], ['П‑0462', 'линия 1', 8.8], ['П‑0465', 'линия 2', 7.7]], f: [['Р‑096', 'доставка', 2.1], ['Р‑099', 'аренда склада', 1.6], ['Р‑102', 'банк', 1.2]] },
  ];
  const sum = (a) => Math.round(a.reduce((t, r) => t + r[2] * 10, 0)) / 10;
  months.forEach((d) => { d.S = sum(d.s); d.P = sum(d.p); d.F = sum(d.f); d.M = Math.round((d.S - d.P - d.F) * 10) / 10; });
  const max = Math.max(...months.map((d) => d.M));
  const fmt = (v, neg) => (neg ? '−' : '') + v.toFixed(1).replace('.', ',');

  const board = $('.drill__board'), chart = $('.drill__chart'), svg = $('.drill__wires');
  const lanes = [...box.querySelectorAll('.drill__lane')];
  const bar = $('.drill__bar');
  const out = { n: $('[data-drill-n]'), m: $('[data-drill-m]'), t: $('[data-drill-total]'), s: $('[data-drill-s]'), p: $('[data-drill-p]'), f: $('[data-drill-f]'), st: $('[data-drill-st]') };

  // столбцы
  chart.innerHTML = months.map((d, i) => `<button class="drill__b${d.warn ? ' is-warn' : ''}" type="button" aria-pressed="false" tabindex="-1" style="--i:${i}"><span class="drill__bw"><span class="drill__col" style="--h:${(d.M / max).toFixed(3)}"><b>${fmt(d.M)}</b></span></span><span class="drill__m">${d.m}</span><span class="sr-only"> — маржа за ${d.full.toLowerCase()}${d.warn ? ', есть расхождение' : ''}</span></button>`).join('');
  const bars = [...chart.children];
  bar.innerHTML = months.map(() => '<i></i>').join('');
  const ticks = [...bar.children];

  const n = months.length;
  let cur = n - 1, timer = 0, touched = false, first = true;

  const wires = (anim) => {
    const r = board.getBoundingClientRect();
    if (!r.width) return;
    svg.setAttribute('viewBox', `0 0 ${r.width.toFixed(1)} ${r.height.toFixed(1)}`);
    const m = bars[cur].querySelector('.drill__m').getBoundingClientRect();
    const bx = m.left + m.width / 2 - r.left, by = m.bottom - r.top + 4;
    let html = `<circle class="drill__dot" cx="${bx.toFixed(1)}" cy="${by.toFixed(1)}" r="3.5" style="--c: var(--ss)"/>`;
    lanes.forEach((ln, k) => {
      const h = ln.getBoundingClientRect();
      const lx = h.left + h.width / 2 - r.left, ly = h.top - r.top;
      const my = (by + ly) / 2;
      const down = `M${bx.toFixed(1)} ${by.toFixed(1)}C${bx.toFixed(1)} ${my.toFixed(1)} ${lx.toFixed(1)} ${my.toFixed(1)} ${lx.toFixed(1)} ${ly.toFixed(1)}`;
      const up = `M${lx.toFixed(1)} ${ly.toFixed(1)}C${lx.toFixed(1)} ${my.toFixed(1)} ${bx.toFixed(1)} ${my.toFixed(1)} ${bx.toFixed(1)} ${by.toFixed(1)}`;
      const c = ln.getAttribute('style');
      html += `<path class="drill__w${anim ? '' : ' is-in'}" pathLength="1" d="${down}" style="${c}"/>`;
      html += `<path class="pulse drill__p${anim ? '' : ' is-in'}" pathLength="100" d="${up}" style="${c}; --d:${(k * .55).toFixed(2)}s"/>`;
      html += `<path class="pulse drill__p${anim ? '' : ' is-in'}" pathLength="100" d="${up}" style="${c}; --d:${(1.3 + k * .55).toFixed(2)}s"/>`;
      html += `<circle class="drill__dot" cx="${lx.toFixed(1)}" cy="${ly.toFixed(1)}" r="3" style="${c}"/>`;
    });
    svg.innerHTML = html;
    if (anim) requestAnimationFrame(() => requestAnimationFrame(() => svg.querySelectorAll('.drill__w, .drill__p').forEach((p) => p.classList.add('is-in'))));
  };

  const sel = (i, focus) => {
    cur = (i + n) % n;
    const d = months[cur];
    bars.forEach((b, k) => { const on = k === cur; b.setAttribute('aria-pressed', on); b.tabIndex = on ? 0 : -1; });
    ticks.forEach((t, k) => t.classList.toggle('is-on', k <= cur));
    lanes.forEach((ln) => {
      const key = ln.dataset.lane, rows = d[key], neg = key !== 's';
      ln.querySelector('ul').innerHTML = rows.map((r, k) => `<li style="--k:${k}"${r[3] ? ' class="is-warn"' : ''}><b>${r[0]}</b><span>${r[1]}</span><em>${fmt(r[2], neg)}</em></li>`).join('');
      ln.querySelector('.drill__sum b').textContent = fmt(d[key.toUpperCase()], neg);
    });
    out.n.textContent = `${String(cur + 1).padStart(2, '0')} / ${String(n).padStart(2, '0')}`;
    out.m.textContent = d.full + ' · пример';
    out.t.textContent = fmt(d.M);
    out.s.textContent = fmt(d.S); out.p.textContent = fmt(d.P, true); out.f.textContent = fmt(d.F, true);
    out.st.classList.toggle('is-warn', !!d.warn);
    out.st.innerHTML = d.warn
      ? `<span class="drill__wi" aria-hidden="true">≠</span><span><b>1 расхождение</b>${d.warn[0]}. ${d.warn[1]}</span>`
      : `<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><span><b>Источники сходятся</b>Выручка, себестоимость и&nbsp;расходы совпадают с&nbsp;записями систем.</span>`;
    wires(!first && !B.reduced);
    first = false;
    if (focus) bars[cur].focus();
  };
  const stop = () => { touched = true; clearInterval(timer); timer = 0; };

  bars.forEach((b, k) => {
    b.addEventListener('click', () => { stop(); sel(k); });
    b.addEventListener('keydown', (e) => {
      const dd = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1 }[e.key];
      if (dd) { e.preventDefault(); stop(); sel(cur + dd, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); stop(); sel(e.key === 'Home' ? 0 : n - 1, true); }
    });
  });
  box.querySelectorAll('[data-drill-step]').forEach((b) => b.addEventListener('click', () => { stop(); sel(cur + +b.dataset.drillStep); }));

  sel(cur);
  // размеры меняются при загрузке шрифтов и смене ширины — провода пересчитываем без анимации
  let rt = 0;
  const redraw = () => { cancelAnimationFrame(rt); rt = requestAnimationFrame(() => wires(false)); };
  if ('ResizeObserver' in window) new ResizeObserver(redraw).observe(board); else addEventListener('resize', redraw);
  document.fonts?.ready.then(redraw);

  // пока посетитель не трогал сцену, месяцы перебираются сами
  if (!B.reduced) {
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !touched && !timer) timer = setInterval(() => sel(cur + 1), 4200);
      else if (!e.isIntersecting && timer) { clearInterval(timer); timer = 0; }
    }, { threshold: .4 }).observe(board);
  }
})();
