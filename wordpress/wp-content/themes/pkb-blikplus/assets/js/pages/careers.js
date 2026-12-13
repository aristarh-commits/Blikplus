/* Карьера: тюнер ролей (луч, связи‑импульсы, панель роли), пропуск с меняющейся ролью, карточки вакансий, форма отклика */
(() => {
  const B = window.Blik || {};
  const d = document;
  const $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const desk = matchMedia('(min-width: 1024px)');
  const rem = () => parseFloat(getComputedStyle(d.documentElement).fontSize) || 10;
  const beamOf = (el) => getComputedStyle(el).getPropertyValue('--beam').trim();

  /* ---------- Спектр ролей ---------- */
  const tuner = d.querySelector('[data-tuner]');
  const roles = tuner ? $$('.role', tuner) : [];
  if (tuner) {
    const byId = Object.fromEntries(roles.map((r) => [r.dataset.id, r]));
    const svg = tuner.querySelector('.tuner__arcs');
    let cur = null, auto = null, hoverT = null, stopped = !!B.reduced;

    const center = (li) => {
      const t = tuner.getBoundingClientRect(), r = li.querySelector('.role__dot').getBoundingClientRect();
      return [r.left + r.width / 2 - t.left, r.top + r.height / 2 - t.top];
    };
    // связи от активной роли к соседям: над шкалой — дуги, между линиями — S‑кривые
    const draw = () => {
      if (!cur || !desk.matches) { svg.innerHTML = ''; return; }
      const t = tuner.getBoundingClientRect(), R = rem();
      svg.setAttribute('viewBox', `0 0 ${Math.round(t.width)} ${Math.round(t.height)}`);
      const [x1, y1] = center(cur), b = beamOf(cur);
      tuner.style.setProperty('--nx', x1.toFixed(1) + 'px');
      tuner.style.setProperty('--nb', b);
      svg.style.setProperty('--ab', b);
      svg.innerHTML = cur.dataset.near.split(' ').map((id, k) => {
        const [x2, y2] = center(byId[id]);
        let p;
        if (Math.abs(y1 - y2) < 4) {
          const yy = y1 - Math.min(R * 9.5, Math.abs(x2 - x1) * 0.5 + R * 2);
          p = `M${x1.toFixed(1)} ${y1.toFixed(1)}C${x1.toFixed(1)} ${yy.toFixed(1)} ${x2.toFixed(1)} ${yy.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
        } else {
          const m = (y1 + y2) / 2;
          p = `M${x1.toFixed(1)} ${y1.toFixed(1)}C${x1.toFixed(1)} ${m.toFixed(1)} ${x2.toFixed(1)} ${m.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
        }
        return `<path class="arc" pathLength="1" d="${p}" style="--k:${k}"/><path class="arc-pulse" pathLength="100" d="${p}" style="--k:${k}"/>`;
      }).join('');
    };

    const set = (li, { user = false, focus = false } = {}) => {
      if (user) stop();
      // на телефоне повторное нажатие сворачивает роль
      if (li === cur) {
        if (user && !desk.matches && !focus) { li.classList.remove('is-on'); li.querySelector('.role__btn').setAttribute('aria-expanded', 'false'); roles.forEach((r) => r.classList.remove('is-near')); cur = null; }
        return;
      }
      cur = li;
      const near = new Set(li.dataset.near.split(' '));
      roles.forEach((r) => {
        const on = r === li;
        r.classList.toggle('is-on', on); r.classList.toggle('is-near', near.has(r.dataset.id));
        r.querySelector('.role__btn').setAttribute('aria-expanded', String(on));
      });
      draw();
      if (focus) li.querySelector('.role__btn').focus({ preventScroll: desk.matches });
    };

    // автопрогон по спектру, пока человек не взаимодействовал (только широкий экран)
    const step = () => { const i = roles.indexOf(cur); set(roles[(i + 1) % roles.length]); };
    const start = () => { if (!stopped && desk.matches && !auto) auto = setInterval(step, 3600); };
    const pause = () => { clearInterval(auto); auto = null; };
    function stop() { stopped = true; pause(); }
    new IntersectionObserver((es) => es.forEach((e) => (e.isIntersecting ? start() : pause())), { threshold: 0.35 }).observe(tuner);

    roles.forEach((li, i) => {
      const btn = li.querySelector('.role__btn');
      btn.addEventListener('click', () => set(li, { user: true }));
      btn.addEventListener('focus', () => { if (desk.matches) set(li, { user: true }); });
      btn.addEventListener('keydown', (e) => {
        const k = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (!k) return;
        e.preventDefault();
        const nx = roles[(i + k + roles.length) % roles.length];
        nx.querySelector('.role__btn').focus();
        if (!desk.matches) set(nx, { user: true, focus: true });
      });
      if (B.fine) {
        btn.addEventListener('pointerenter', () => { if (!desk.matches) return; clearTimeout(hoverT); hoverT = setTimeout(() => set(li, { user: true }), 90); });
        btn.addEventListener('pointerleave', () => clearTimeout(hoverT));
      }
    });
    // чипы «С кем на связи» переключают на соседнюю роль
    tuner.addEventListener('click', (e) => {
      const c = e.target.closest('[data-go]'); if (!c) return;
      set(byId[c.dataset.go], { user: true, focus: true });
    });

    // луч ходит за курсором по шкале и возвращается к активной роли
    if (B.fine && !B.reduced) {
      tuner.addEventListener('pointermove', (e) => {
        if (!desk.matches) return;
        stop();
        const t = tuner.getBoundingClientRect(), y = e.clientY - t.top;
        const pt = parseFloat(getComputedStyle(tuner).getPropertyValue('--pt')) * rem();
        if (y > 0 && y < pt - rem()) {
          tuner.classList.add('is-scrub');
          tuner.style.setProperty('--nx', Math.max(0, Math.min(t.width, e.clientX - t.left)).toFixed(1) + 'px');
        } else if (tuner.classList.contains('is-scrub')) { tuner.classList.remove('is-scrub'); draw(); }
      });
      tuner.addEventListener('pointerleave', () => { tuner.classList.remove('is-scrub'); draw(); });
    }

    set(byId.r1);
    addEventListener('resize', draw);
    desk.addEventListener?.('change', () => { draw(); if (!desk.matches) pause(); });
    d.fonts?.ready.then(draw);
  }

  /* ---------- Пропуск: роль меняется по спектру ---------- */
  const card = d.querySelector('.pass__card'), rv = d.querySelector('[data-pass-role]');
  if (card && rv && roles.length) {
    const list = roles.map((r) => ({ name: r.querySelector('.rd__t').textContent.trim(), x: parseFloat(r.style.getPropertyValue('--x')) || 0, b: beamOf(r) }));
    let i = 0;
    const show = (k) => { const it = list[k]; rv.textContent = it.name; card.style.setProperty('--mx', it.x); card.style.setProperty('--pb', it.b); };
    show(0);
    // роли сменяются, только пока пропуск на экране и вкладка открыта — вне экрана таймер не работает
    let vis = false;
    if (!B.reduced) {
      new IntersectionObserver(([e]) => { vis = e.isIntersecting; }).observe(card);
      setInterval(() => {
        if (!vis || d.hidden) return;
        i = (i + 1) % list.length;
        rv.classList.add('is-out');
        setTimeout(() => { show(i); rv.classList.remove('is-out'); }, 380);
      }, 2600);
    }
  }

  /* ---------- Вакансии: «Задачи и условия» раскрываются в карточке ---------- */
  // кнопка — aria-expanded/aria-controls; свёрнутые подробности inert (не в фокусе и не для скринридера).
  // Ссылка careers.html#job-2 сразу открывает нужную вакансию.
  const setJob = (job, open) => {
    const btn = job.querySelector('.job__more'), det = btn && d.getElementById(btn.getAttribute('aria-controls'));
    if (!det) return;
    job.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', String(open));
    det.inert = !open;
  };
  $$('.job').forEach((job) => {
    const btn = job.querySelector('.job__more');
    if (!btn) return;
    setJob(job, btn.getAttribute('aria-expanded') === 'true');
    btn.addEventListener('click', () => setJob(job, btn.getAttribute('aria-expanded') !== 'true'));
  });
  const openFromHash = () => {
    const job = location.hash.length > 1 && d.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (job && job.classList.contains('job')) setJob(job, true);
  };
  openFromHash();
  addEventListener('hashchange', openFromHash);

  /* ---------- Отклик: роль + пара слов → общая модальная заявка ---------- */
  const jf = d.querySelector('[data-join]');
  if (jf) {
    const chips = $$('.chip[data-role]', jf);
    const pick = (id) => chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.role === id)));
    chips.forEach((c) => c.addEventListener('click', () => pick(c.dataset.role)));
    jf.addEventListener('submit', (e) => {
      e.preventDefault();
      const c = chips.find((x) => x.getAttribute('aria-pressed') === 'true');
      const v = jf.querySelector('input').value.trim();
      const role = c && c.dataset.role !== 'other' ? c.dataset.label : 'другое';
      const msg = `Хочу в команду ПКБ БЛИК+. Роль: ${role}.${v ? ' ' + v : ''}`;
      if (B.openModal) B.openModal('contact', { topic: 'career', message: msg });
    });
  }
})();
