/* ИТ‑консалтинг: созвездие систем на первом экране и сцена «карта систем: как сейчас / как будет».
   Карта строится из данных ниже под три раскладки (1440 / 768 / 390), чтобы подписи оставались читаемыми.
   Узлы переезжают CSS-переходом transform (координаты в CSS-переменных --ax/--ay и --bx/--by). */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---------- первый экран: лёгкий параллакс созвездия за курсором ---------- */
  const art = $('[data-cons-art]');
  if (art && B.fine && !B.reduced) {
    const hero = art.closest('.phero');
    hero.addEventListener('pointermove', (e) => {
      const r = art.getBoundingClientRect();
      art.style.setProperty('--px', (((e.clientX - r.left) / r.width - .5) * 2).toFixed(3));
      art.style.setProperty('--py', (((e.clientY - r.top) / r.height - .5) * 2).toFixed(3));
    });
    hero.addEventListener('pointerleave', () => { art.style.setProperty('--px', 0); art.style.setProperty('--py', 0); });
  }

  /* ---------- сцена: карта систем ---------- */
  const box = $('[data-smap]');
  if (!box) return;
  const svg = $('.smap__svg', box);
  const stage = $('.smap__stage', box);
  const NS = 'http://www.w3.org/2000/svg';
  const mk = (tag, attrs, parent) => { const e = document.createElementNS(NS, tag); for (const k in attrs) e.setAttribute(k, attrs[k]); if (parent) parent.appendChild(e); return e; };

  // позиции: [x, y, поворот, масштаб, непрозрачность]; a — как сейчас, b — как будет
  const NODES = [
    { id: 'site', t: 'Сайт', s: 'заявки', d: { a: [150, 95, -4], b: [160, 140] }, m: { a: [92, 58, -5], b: [78, 70] } },
    { id: 'crm', t: 'CRM', s: 'продажи', d: { a: [395, 215, 5], b: [450, 140] }, m: { a: [262, 128, 6], b: [282, 140] } },
    { id: 'erp', t: 'Учёт', s: '1С · ERP', d: { a: [770, 105, -3], b: [750, 140] }, m: { a: [104, 205, -3], b: [282, 280] } },
    { id: 'hr', t: 'Кадры', s: 'зарплата', d: { a: [1065, 165, 6], b: [1040, 140] }, m: { a: [272, 262, 4], b: [282, 420] } },
    { id: 'wms', t: 'Склад', s: 'остатки', d: { a: [190, 430, 3], b: [160, 420] }, m: { a: [84, 418, 4], b: [78, 210] } },
    { id: 'mes', t: 'Производство', s: 'MES', d: { a: [560, 450, -5], b: [450, 420] }, m: { a: [268, 440, -4], b: [78, 350] } },
    { id: 'bi', t: 'Отчёты', s: 'руководителю', d: { a: [1010, 440, 4], b: [750, 420] }, m: { a: [118, 538, 3], b: [78, 490] } },
    { id: 'nsi', t: 'Справочники', s: 'товары, клиенты', born: true, d: { a: [1040, 420, 0, .6, 0], b: [1040, 420] }, m: { a: [282, 560, 0, .6, 0], b: [282, 560] } },
    { id: 'xls', t: 'Excel', s: 'таблицы', gone: true, d: { a: [690, 290, -7], b: [750, 420, 0, .55, 0] }, m: { a: [190, 330, -7], b: [78, 490, 0, .55, 0] } },
  ];
  // копии справочника у трёх систем (смещение от узла)
  const TAGS = [{ on: 'crm', d: [60, -46], m: [40, -36] }, { on: 'erp', d: [-62, -46], m: [50, -36] }, { on: 'wms', d: [62, 46], m: [50, 36] }];
  // связи «как сейчас»: откуда, куда, ручной перенос, номер находки
  const LA = [['site', 'crm', 1, 1], ['crm', 'erp', 1, 1], ['wms', 'xls', 1, 2], ['xls', 'crm', 1, 2], ['erp', 'xls', 1, 3], ['mes', 'xls', 1, 3], ['xls', 'bi', 1, 3],
    ['erp', 'hr', 0, 0], ['erp', 'wms', 0, 0], ['mes', 'wms', 0, 0], ['crm', 'mes', 0, 0], ['hr', 'bi', 0, 0]];
  // импульсы «как будет»: откуда, куда, белый (команды), находка, задержка
  const PULSES = [['site', 'erp', 0, 1, 0], ['wms', 'crm', 0, 2, 1.1], ['mes', 'bi', 0, 3, .5], ['erp', 'bi', 0, 3, 2.3], ['nsi', 'crm', 0, 4, 1.6], ['nsi', 'wms', 0, 4, 2.9], ['nsi', 'erp', 0, 4, 3.8], ['erp', 'mes', 1, 0, .8]];
  // находки: метка «как сейчас» (на связи или у копии справочника) и «как будет» (на отводе к системе)
  const MARKS = [{ f: 1, a: ['l', 1], b: 'erp' }, { f: 2, a: ['l', 3], b: 'crm' }, { f: 3, a: ['l', 6], b: 'bi' }, { f: 4, a: ['t', 1], b: 'nsi' }];
  const FN = { 1: { a: ['site', 'crm', 'erp'], b: ['site', 'erp'] }, 2: { a: ['wms', 'xls', 'crm'], b: ['wms', 'crm'] }, 3: { a: ['erp', 'mes', 'xls', 'bi'], b: ['erp', 'mes', 'bi'] }, 4: { a: ['crm', 'erp', 'wms'], b: ['nsi', 'crm', 'erp', 'wms'] } };

  const LAY = {
    d: { w: 1200, h: 560, cw: 150, ch: 60, r: 16, ty: -2, sy: 15, tw: 84, th: 22, bus: [40, 280, 1160] },
    t: { w: 900, h: 560, cw: 128, ch: 58, r: 15, ty: -2, sy: 16, tw: 80, th: 22, bus: [30, 280, 870], sx: .75 },
    m: { w: 360, h: 600, cw: 124, ch: 46, r: 13, ty: -1, sy: 13, tw: 76, th: 20, bus: [180, 22, 590], v: true },
  };
  const pick = () => (matchMedia('(max-width: 640px)').matches ? 'm' : matchMedia('(max-width: 1023px)').matches ? 't' : 'd');
  const full = (p) => [p[0], p[1], p[2] || 0, p[3] ?? 1, p[4] ?? 1];

  let key = '', state = 'before', cur = 1;

  const build = () => {
    key = pick();
    const L = LAY[key], src = key === 't' ? 'd' : key, sx = L.sx || 1;
    const P = {};
    NODES.forEach((n) => { const a = full(n[src].a), b = full(n[src].b); a[0] *= sx; b[0] *= sx; P[n.id] = { a, b }; });
    svg.textContent = '';
    svg.setAttribute('viewBox', `0 0 ${L.w} ${L.h}`);
    svg.classList.toggle('is-t', key === 't'); svg.classList.toggle('is-m', key === 'm');
    const lay = (c) => mk('g', { class: c }, svg);
    const gB = lay('sm-gb'), gR = lay('sm-gr'), gA = lay('sm-ga'), gN = lay('sm-gn'), gT = lay('sm-gt'), gM = lay('sm-gm');

    /* — как будет: шина обмена и отводы к системам — */
    const [b0, b1, b2] = L.bus;
    const busD = L.v ? `M${b0} ${b1}V${b2}` : `M${b0} ${b1}H${b2}`;
    mk('path', { class: 'sm-lb sm-lb--bus', d: busD, pathLength: 1, style: '--i:0' }, gB);
    // подпись шины — между первыми двумя системами, чтобы не пересекать отводы
    const lx = (P.site.b[0] + P.crm.b[0]) / 2;
    const lbl = mk('text', L.v ? { class: 'sm-bus-t', x: b0 + 8, y: b1 + 6, transform: `rotate(90 ${b0 + 8} ${b1 + 6})` } : { class: 'sm-bus-t', x: lx, y: b1 - 10, 'text-anchor': 'middle' }, gB);
    lbl.textContent = 'ОБМЕН ДАННЫМИ';
    const edge = (id) => { // точка, где отвод касается карточки, и точка на шине
      const [x, y] = P[id].b;
      if (L.v) { const left = x < b0; return { e: [left ? x + L.cw / 2 : x - L.cw / 2, y], j: [b0, y] }; }
      const top = y < b1; return { e: [x, top ? y + L.ch / 2 : y - L.ch / 2], j: [x, b1] };
    };
    let si = 1;
    NODES.filter((n) => !n.gone).forEach((n) => {
      const { e, j } = edge(n.id);
      mk('path', { class: 'sm-lb', d: `M${j[0]} ${j[1]}L${e[0]} ${e[1]}`, pathLength: 1, 'data-n': n.id, style: `--i:${si++}` }, gB);
      mk('circle', { class: 'sm-j', cx: j[0], cy: j[1], r: 4, 'data-n': n.id, style: `--i:${si}` }, gB);
    });
    // маршруты и импульсы
    const route = (from, to) => { const A = edge(from), Z = edge(to); return `M${A.e[0]} ${A.e[1]}L${A.j[0]} ${A.j[1]}L${Z.j[0]} ${Z.j[1]}L${Z.e[0]} ${Z.e[1]}`; };
    PULSES.forEach(([f, t, w, fi, dl]) => {
      const d = route(f, t);
      mk('path', { class: 'sm-route' + (w ? ' sm-route--w' : ''), d, 'data-f': fi }, gR);
      mk('path', { class: 'pulse sm-p' + (w ? ' pulse--w' : ''), d, pathLength: 100, style: `--d:${dl}s` }, gR);
    });

    /* — как сейчас: связи точка‑точка и ручные переносы — */
    const mids = [];
    LA.forEach(([f, t, man, fi], i) => {
      const [x1, y1] = P[f].a, [x2, y2] = P[t].a;
      const dx = x2 - x1, dy = y2 - y1, len = Math.hypot(dx, dy), k = (i % 2 ? 1 : -1) * .14 * len;
      const cx = (x1 + x2) / 2 - dy / len * k, cy = (y1 + y2) / 2 + dx / len * k;
      const d = `M${x1.toFixed(1)} ${y1.toFixed(1)}Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
      mids.push([.25 * x1 + .5 * cx + .25 * x2, .25 * y1 + .5 * cy + .25 * y2]);
      mk('path', { class: 'sm-la' + (man ? ' is-m' : ''), d, pathLength: 1, 'data-f': fi, style: `--i:${i}` }, gA);
      if (man) mk('path', { class: 'sm-lc', d, 'data-f': fi }, gA);
    });
    // копии справочника
    const tagPos = TAGS.map((tg) => { const o = tg[src], a = P[tg.on].a; return [a[0] + o[0] * sx, a[1] + o[1]]; });
    for (let i = 0; i < tagPos.length - 1; i++) {
      const [x1, y1] = tagPos[i], [x2, y2] = tagPos[i + 1];
      const d = `M${x1.toFixed(1)} ${y1.toFixed(1)}Q${((x1 + x2) / 2).toFixed(1)} ${(Math.min(y1, y2) - 30).toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
      mk('path', { class: 'sm-la is-m is-tag', d, pathLength: 1, 'data-f': 4, style: `--i:${LA.length + i}` }, gA);
      mk('path', { class: 'sm-lc is-tag', d, 'data-f': 4 }, gA);
    }

    /* — системы — */
    const setPos = (g, a, b) => {
      ['x', 'y', 'r', 's', 'o'].forEach((p, i) => { g.style.setProperty('--a' + p, a[i]); g.style.setProperty('--b' + p, b[i]); });
    };
    NODES.forEach((n, i) => {
      const g = mk('g', { class: 'sm-n' + (n.gone ? ' sm-n--gone' : '') + (n.born ? ' sm-n--born' : ''), 'data-n': n.id }, gN);
      setPos(g, P[n.id].a, P[n.id].b);
      const inn = mk('g', { class: 'sm-n__in', style: `--i:${i}` }, g);
      mk('rect', { x: -L.cw / 2, y: -L.ch / 2, width: L.cw, height: L.ch, rx: L.r }, inn);
      mk('text', { class: 'sm-t', x: 0, y: L.ty, 'text-anchor': 'middle' }, inn).textContent = n.t;
      mk('text', { class: 'sm-s', x: 0, y: L.sy, 'text-anchor': 'middle' }, inn).textContent = n.s;
    });
    const nsiB = P.nsi.b;
    TAGS.forEach((tg, i) => {
      const g = mk('g', { class: 'sm-tag', 'data-n': tg.on }, gT);
      setPos(g, [...tagPos[i], 0, 1, 1], [nsiB[0], nsiB[1], 0, .4, 0]);
      const inn = mk('g', { class: 'sm-n__in', style: `--i:${9 + i}` }, g);
      mk('rect', { x: -L.tw / 2, y: -L.th / 2, width: L.tw, height: L.th, rx: L.th / 2 }, inn);
      mk('text', { class: 'sm-tag-t', x: 0, y: 3.5, 'text-anchor': 'middle' }, inn).textContent = 'справочник';
    });

    /* — метки находок — */
    MARKS.forEach((m) => {
      const a = m.a[0] === 'l' ? mids[m.a[1]] : [tagPos[m.a[1]][0] - (L.tw / 2 + 16), tagPos[m.a[1]][1]];
      const { e, j } = edge(m.b);
      const b = [(e[0] + j[0]) / 2, (e[1] + j[1]) / 2];
      const g = mk('g', { class: 'sm-m', 'data-f': m.f }, gM);
      setPos(g, [a[0], a[1], 0, 1, 1], [b[0], b[1], 0, 1, 1]);
      mk('circle', { class: 'sm-m__h', r: 20 }, g);
      mk('circle', { class: 'sm-m__c', r: 11.5 }, g);
      mk('text', { class: 'sm-m__t', y: 3.6, 'text-anchor': 'middle' }, g).textContent = '0' + m.f;
      mk('path', { class: 'sm-m__k', d: 'M-4.6 .2l3 3 6.2-6.4' }, g);
      g.addEventListener('click', () => { stop(); select(m.f, true); });
    });
    paint();
  };

  /* ---------- состояние ---------- */
  const segBtns = $$('.smap__seg button', box);
  const finds = $$('.smap__f', box);
  const live = $('[data-smap-live]', box);
  const nums = $$('.smap__stats b', box);

  const paint = () => {
    const after = state === 'after', f = FN[cur];
    box.classList.toggle('is-after', after);
    $$('.sm-la, .sm-lc, .sm-route, .sm-m', svg).forEach((x) => x.classList.toggle('is-hl', +x.dataset.f === cur));
    $$('.sm-n', svg).forEach((x) => { x.classList.toggle('is-hla', f.a.includes(x.dataset.n)); x.classList.toggle('is-hlb', f.b.includes(x.dataset.n)); });
    $$('.sm-tag', svg).forEach((x) => x.classList.toggle('is-hla', cur === 4));
    $$('.sm-lb[data-n], .sm-j', svg).forEach((x) => x.classList.toggle('is-hlb', f.b.includes(x.dataset.n)));
  };
  const say = () => {
    const btn = finds[cur - 1];
    live.textContent = `${state === 'after' ? 'Как будет' : 'Как сейчас'}. ${$('.smap__ft', btn).textContent}: ${$(state === 'after' ? '.is-b' : '.is-a', btn).textContent}`;
  };
  // пока идёт переезд, часть переходов ждёт своей очереди (см. .is-moving в CSS)
  let mt = 0;
  const moving = () => { box.classList.add('is-moving'); clearTimeout(mt); mt = setTimeout(() => box.classList.remove('is-moving'), 2800); };
  const setState = (s, announce) => {
    if (s === state) return;
    state = s; moving();
    segBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.state === s));
    nums.forEach((b) => {
      b.textContent = s === 'after' ? b.dataset.b : b.dataset.a;
      b.classList.remove('is-flip'); void b.offsetWidth; b.classList.add('is-flip');
    });
    paint(); if (announce) say();
  };
  const select = (f, announce) => {
    cur = f;
    finds.forEach((b) => b.setAttribute('aria-pressed', +b.dataset.f === f));
    paint(); if (announce) say();
  };

  /* ---------- автопоказ, пока посетитель не трогал сцену ---------- */
  let timer = 0, touched = false, step = 0, vis = false;
  const SEQ = [['before', 1], ['before', 2], ['before', 3], ['before', 4], ['after', 1], ['after', 2], ['after', 3], ['after', 4]];
  const stop = () => { touched = true; clearTimeout(timer); timer = 0; };
  const next = () => {
    step = (step + 1) % SEQ.length;
    const [s, f] = SEQ[step], change = s !== state;
    setState(s); select(f);
    timer = setTimeout(next, change ? 4200 : 2600);
  };

  segBtns.forEach((b) => b.addEventListener('click', () => { stop(); setState(b.dataset.state, true); }));
  finds.forEach((b) => b.addEventListener('click', () => { stop(); select(+b.dataset.f, true); }));
  box.addEventListener('pointerdown', stop);
  box.addEventListener('focusin', stop);

  build();
  // перестраиваем карту при смене раскладки (без анимации переезда)
  ['(max-width: 640px)', '(max-width: 1023px)'].forEach((q) => matchMedia(q).addEventListener('change', () => {
    if (pick() === key) return;
    box.classList.add('no-tr'); build();
    requestAnimationFrame(() => requestAnimationFrame(() => box.classList.remove('no-tr')));
  }));

  let seen = false;
  if (!B.reduced) {
    new IntersectionObserver(([e]) => {
      vis = e.isIntersecting;
      if (vis && !seen) { seen = true; moving(); }
      if (vis && !touched && !timer) timer = setTimeout(next, 3200);
      else if (!vis && timer) { clearTimeout(timer); timer = 0; }
    }, { threshold: .35 }).observe(stage);
  }
})();
