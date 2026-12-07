/*
 * Проекты: генератор обложек в шапке, фильтр по группам с FLIP-перестройкой сетки, «анатомия» кейса.
 * Обложки рисует case.js (window.BlikCover) — он подключается раньше этого файла.
 * Фильтр можно открыть ссылкой: cases.html#g1 … #g4.
 */
(() => {
  const B = window.Blik || {}, C = window.BlikCover, d = document;
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const ease = 'cubic-bezier(.16, 1, .3, 1)';

  /* ---------- генератор в шапке: обложки всех направлений по очереди ---------- */
  const gen = $('[data-gen]');
  if (gen && C) {
    const screen = $('[data-gen-screen]', gen), dots = $('[data-gen-dots]', gen);
    const nameEl = $('[data-gen-name]', gen), groupEl = $('[data-gen-group]', gen), seedEl = $('[data-gen-seed]', gen);
    const types = Object.keys(C.TYPES);
    const seeds = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'k', 'm'];
    let cur = -1, timer = 0, visible = true, gen2 = 0;
    const btns = types.map((t, i) => {
      const b = d.createElement('button');
      b.type = 'button'; b.className = 'gen__dot'; b.style.setProperty('--beam', `var(--c${C.TYPES[t].g})`);
      b.setAttribute('aria-label', C.TYPES[t].name); b.setAttribute('aria-pressed', 'false');
      b.addEventListener('click', () => { show(i); restart(); });
      dots.appendChild(b); return b;
    });
    const show = (i) => {
      if (i === cur) return; cur = i;
      const t = types[i], g = C.TYPES[t].g, seed = 'hero-' + seeds[i] + (gen2 ? '-' + gen2 : '');
      const ns = 'http://www.w3.org/2000/svg', svg = d.createElementNS(ns, 'svg');
      svg.style.setProperty('--beam', `var(--c${g})`);
      const r = screen.getBoundingClientRect();
      C.render(svg, t, seed, r.height ? Math.round(r.width / r.height * 10) / 10 : 1.2);
      $$('svg.cv', screen).forEach((o) => { o.classList.add('is-out'); setTimeout(() => o.remove(), 1300); });
      screen.appendChild(svg);
      requestAnimationFrame(() => requestAnimationFrame(() => svg.classList.add('on')));
      gen.style.setProperty('--beam', `var(--c${g})`);
      nameEl.textContent = C.TYPES[t].name; groupEl.textContent = C.GROUPS[g];
      seedEl.textContent = 'seed ' + (Math.abs([...seed].reduce((h, ch) => (h * 31 + ch.charCodeAt(0)) | 0, 7)) % 65536).toString(16).padStart(4, '0');
      btns.forEach((b, k) => b.setAttribute('aria-pressed', k === i));
    };
    const tick = () => { if (visible && !d.hidden) { if (cur === types.length - 1) gen2++; show((cur + 1) % types.length); } };
    const restart = () => { clearInterval(timer); if (!B.reduced) timer = setInterval(tick, 4200); };
    show(types.indexOf('mes'));
    restart();
    new IntersectionObserver((es) => { visible = es[0].isIntersecting; }).observe(gen);
    gen.addEventListener('pointerenter', () => clearInterval(timer));
    gen.addEventListener('pointerleave', restart);
    gen.addEventListener('focusin', () => clearInterval(timer));
  }

  /* ---------- фильтр: FLIP-перестройка сетки ---------- */
  const grid = $('[data-pgrid]');
  if (grid) {
    const items = $$('.pcard', grid), chips = $$('[data-filter]'), countEl = $('[data-flt-count]');
    const cases = items.filter((el) => el.dataset.group !== 'any');
    const plural = (k) => { const a = k % 10, b = k % 100; return k + ' ' + (a === 1 && b !== 11 ? 'пример' : a >= 2 && a <= 4 && (b < 12 || b > 14) ? 'примера' : 'примеров'); };
    chips.forEach((c) => { const f = c.dataset.filter, k = f === 'all' ? cases.length : cases.filter((el) => el.dataset.group === f).length; const n = $('[data-n]', c); if (n) n.textContent = k; });
    let token = 0, current = 'all';
    const match = (el, f) => f === 'all' || el.dataset.group === f || el.dataset.group === 'any';

    // появление карточек по мере прокрутки
    if (!B.reduced && 'IntersectionObserver' in window) {
      grid.classList.add('is-js');
      const cio = new IntersectionObserver((es) => {
        let j = 0;
        es.forEach((e) => { if (!e.isIntersecting) return; e.target.style.setProperty('--d', (j++ * 110) + 'ms'); e.target.classList.add('is-in'); cio.unobserve(e.target); });
      }, { rootMargin: '0px 0px -6% 0px' });
      items.forEach((el) => cio.observe(el));
    }

    const apply = (f, instant) => {
      if (f === current && !instant) return;
      current = f; const my = ++token;
      grid.classList.add('is-filtered'); items.forEach((el) => el.classList.add('is-in'));
      chips.forEach((c) => c.setAttribute('aria-pressed', c.dataset.filter === f));
      countEl.textContent = plural(cases.filter((el) => match(el, f)).length);
      items.forEach((el) => el.getAnimations().forEach((a) => a.cancel()));
      const leaving = items.filter((el) => !el.hidden && !match(el, f));
      const entering = items.filter((el) => el.hidden && match(el, f));
      if (instant || B.reduced || !grid.animate) {
        items.forEach((el) => { el.hidden = !match(el, f); el.classList.add('on'); });
        return;
      }
      const out = leaving.map((el) => el.animate([{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'scale(.94)' }], { duration: 240, easing: 'ease-in', fill: 'forwards' }).finished.catch(() => {}));
      Promise.all(out).then(() => {
        if (my !== token) return;
        const stay = items.filter((el) => !el.hidden && match(el, f));
        const first = new Map(stay.map((el) => [el, el.getBoundingClientRect()]));
        const h0 = grid.offsetHeight;
        items.forEach((el) => { el.hidden = !match(el, f); });
        leaving.forEach((el) => el.getAnimations().forEach((a) => a.cancel()));
        const h1 = grid.offsetHeight;
        if (h0 !== h1) grid.animate([{ height: h0 + 'px' }, { height: h1 + 'px' }], { duration: 600, easing: ease });
        stay.forEach((el) => {
          const a = first.get(el), b = el.getBoundingClientRect(), dx = a.left - b.left, dy = a.top - b.top;
          if (Math.abs(dx) > 1 || Math.abs(dy) > 1) el.animate([{ transform: `translate(${dx}px, ${dy}px)` }, { transform: 'none' }], { duration: 760, easing: ease });
        });
        entering.forEach((el, i) => {
          el.classList.add('on'); $('svg.cv', el)?.classList.add('on');
          el.animate([{ opacity: 0, transform: 'translateY(3.2rem) scale(.96)' }, { opacity: 1, transform: 'none' }], { duration: 800, delay: 120 + i * 90, easing: ease, fill: 'backwards' });
        });
      });
    };
    chips.forEach((c) => c.addEventListener('click', () => apply(c.dataset.filter)));
    const fromHash = () => { const m = location.hash.match(/^#(g[1-4])$/); if (m) apply(m[1], true); };
    fromHash();
    addEventListener('hashchange', fromHash);
  }

  /* ---------- анатомия кейса: шаг подсвечивает блок на «листе» ---------- */
  const anat = $('[data-anat]');
  if (anat) {
    const steps = $$('.anat__steps li', anat), blks = $$('.anat__blk', anat);
    let k = 0, timer = 0, touched = false;
    const set = (i) => {
      k = i;
      steps.forEach((s, j) => { s.classList.toggle('is-on', j === i); $('button', s).setAttribute('aria-pressed', j === i); });
      blks.forEach((b) => b.classList.toggle('is-on', +b.dataset.k === i));
      anat.style.setProperty('--k', i);
    };
    const stop = () => { touched = true; clearInterval(timer); anat.classList.add('is-manual'); };
    steps.forEach((s, i) => {
      s.addEventListener('click', () => { stop(); set(i); });
      s.addEventListener('focusin', () => { stop(); set(i); });
      if (B.fine) s.addEventListener('pointerenter', () => { stop(); set(i); });
    });
    set(0);
    if (!B.reduced) new IntersectionObserver((es) => {
      clearInterval(timer);
      if (es[0].isIntersecting && !touched) timer = setInterval(() => set((k + 1) % steps.length), 3200);
    }, { threshold: .35 }).observe(anat);
  }
})();
