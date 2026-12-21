/* Журнал: сцены записей (космос с нейронами, чертёж стола, новогодняя ёлка-плата), обложки в ленте, гирлянда, обратный отсчёт, «Скопировать ссылку» */
(() => {
  const d = document, B = window.Blik || {};
  const $$ = (s, c = d) => [...c.querySelectorAll(s)];

  // космос: на первом экране записи — во всю ширину, указатель ловим по всему экрану; в ленте — облегчённая обложка
  if (window.BlikCosmos) {
    $$('canvas[data-cosmos]').forEach((cv, i) => {
      const card = cv.closest('.jcard');
      const hero = cv.closest('.jhero');
      window.BlikCosmos.mount(cv, card ? { mini: true, layout: 'cover', hit: card, seed: 11 + i } : { hit: hero || cv, layout: 'hero', seed: 20261216 });
    });
  }

  // чертёж и ёлка: рисуются, когда попадают в кадр
  const plans = $$('.jplan, .jny');
  if (plans.length) {
    if (B.reduced) plans.forEach((p) => p.classList.add('on'));
    else {
      const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } }), { threshold: .25 });
      plans.forEach((p) => io.observe(p));
    }
  }

  // ёлка-плата: щелчок по ёлке меняет режим гирлянды — бегущий огонь, мерцание, все горят
  const MODES = ['run', 'twinkle', 'all'];
  $$('.jhero .jny').forEach((svg) => {
    const tree = svg.querySelector('.ny-tree');
    if (tree) tree.addEventListener('click', () => {
      svg.dataset.mode = MODES[(MODES.indexOf(svg.dataset.mode || 'run') + 1) % MODES.length];
    });
  });

  // снег над ёлкой: падает, пока первый экран в кадре; при «уменьшить движение» — один неподвижный кадр.
  // Холст — в половину разрешения и 30 кадров в секунду: снежинки мягкие, а нагрузки почти нет
  $$('.jhero .jscene--newyear').forEach((scene) => {
    const cv = d.createElement('canvas');
    cv.className = 'jsnow';
    scene.insertBefore(cv, scene.firstChild);
    const g = cv.getContext('2d');
    if (!g) return;
    const Q = .5;
    // снежинка — мягкая круглая точка, нарисованная один раз: так она остаётся круглой и в половинном разрешении
    const dot = d.createElement('canvas');
    dot.width = dot.height = 32;
    const dg = dot.getContext('2d'), rg = dg.createRadialGradient(16, 16, 0, 16, 16, 16);
    rg.addColorStop(0, 'rgba(238,246,255,1)'); rg.addColorStop(.45, 'rgba(238,246,255,.85)'); rg.addColorStop(1, 'rgba(238,246,255,0)');
    dg.fillStyle = rg; dg.fillRect(0, 0, 32, 32);
    let w = 0, h = 0, flakes = [], raf = 0, seen = true, last = 0, drawn = 0;
    const rnd = (a, b) => a + Math.random() * (b - a);
    const flake = (top) => {
      const r = Math.pow(Math.random(), 2.2) * 2.4 + .6;
      return { x: rnd(0, w), y: top ? rnd(-h * .2, -4) : rnd(0, h), r, vy: 12 + r * 14, ph: rnd(0, 6.3), sw: rnd(.4, 1.4), a: Math.min(.85, .25 + r * .22) };
    };
    const size = () => {
      w = scene.clientWidth; h = scene.clientHeight;
      cv.width = Math.max(1, Math.round(w * Q)); cv.height = Math.max(1, Math.round(h * Q));
      g.setTransform(Q, 0, 0, Q, 0, 0);
      flakes = Array.from({ length: Math.min(140, Math.round(w * h / 13000)) }, () => flake(false));
    };
    const draw = () => {
      g.clearRect(0, 0, w, h);
      for (const f of flakes) { g.globalAlpha = f.a; g.drawImage(dot, f.x - f.r * 1.8, f.y - f.r * 1.8, f.r * 3.6, f.r * 3.6); }
    };
    const step = (now) => {
      raf = 0;
      if (now - drawn >= 32) {
        const dt = Math.min(.08, last ? (now - last) / 1000 : 0); last = drawn = now;
        for (const f of flakes) {
          f.ph += dt * f.sw;
          f.y += f.vy * dt; f.x += Math.sin(f.ph) * f.r * 6 * dt + 4 * dt;
          if (f.y > h + 4) Object.assign(f, flake(true));
          if (f.x > w + 4) f.x = -4;
        }
        draw();
      }
      if (seen && !d.hidden) raf = requestAnimationFrame(step);
    };
    const go = () => { if (!raf && seen && !d.hidden && !B.reduced) { last = 0; raf = requestAnimationFrame(step); } };
    size();
    if (B.reduced) { draw(); return; }
    new ResizeObserver(() => { size(); if (!raf) draw(); }).observe(scene);
    new IntersectionObserver(([e]) => { seen = e.isIntersecting; go(); }).observe(scene);
    d.addEventListener('visibilitychange', go);
    go();
  });

  // обратный отсчёт до праздника: до начала — дни, часы, минуты; во время и после — короткая фраза
  const plural = (n, f) => f[(n % 10 === 1 && n % 100 !== 11) ? 0 : (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 10 || n % 100 >= 20)) ? 1 : 2];
  $$('[data-countdown]').forEach((box) => {
    const at = Date.parse(box.dataset.countdown), until = Date.parse(box.dataset.until || '') || at + 7 * 3600e3;
    if (!at) return;
    const el = (k) => box.querySelector(`[data-cd="${k}"]`);
    const tick = () => {
      const now = Date.now();
      if (now < at) {
        const mins = Math.ceil((at - now) / 60e3), dd = Math.floor(mins / 1440), hh = Math.floor(mins % 1440 / 60), mm = mins % 60;
        el('d').textContent = dd; el('dl').textContent = plural(dd, ['день', 'дня', 'дней']);
        el('h').textContent = hh; el('hl').textContent = plural(hh, ['час', 'часа', 'часов']);
        el('m').textContent = mm; el('ml').textContent = plural(mm, ['минута', 'минуты', 'минут']);
        // нули впереди не показываем: «3 часа 20 минут», а не «0 дней 3 часа 20 минут»
        el('d').parentElement.hidden = dd === 0;
        el('h').parentElement.hidden = dd === 0 && hh === 0;
        el('row').hidden = false;
        return true;
      }
      el('row').hidden = true;
      const past = now >= until;
      box.classList.toggle('jcount--now', !past); box.classList.toggle('jcount--past', past);
      el('eye').textContent = past ? 'Праздник прошёл' : 'Праздник идёт';
      el('note').textContent = past ? 'Спасибо, что были вместе. С\u00a0Новым годом!' : 'Мы уже собрались\u00a0— ждём вас!';
      return !past;
    };
    if (tick()) { const t = setInterval(() => { if (!tick()) clearInterval(t); }, 15e3); }
  });

  // «Скопировать ссылку» — прямую ссылку на запись удобно переслать
  $$('[data-share]').forEach((b) => b.addEventListener('click', async () => {
    const url = location.href.split('#')[0];
    let ok = false;
    try { await navigator.clipboard.writeText(url); ok = true; } catch (e) {
      const t = d.createElement('textarea'); t.value = url; t.style.cssText = 'position:fixed;opacity:0'; d.body.append(t); t.select();
      try { ok = d.execCommand('copy'); } catch (e2) { ok = false; }
      t.remove();
    }
    if (B.toast) B.toast(ok ? 'Ссылка скопирована' : url);
  }));
})();
