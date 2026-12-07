/* Промышленная автоматизация: живая мнемосхема и сцена «уровни» */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);

  /* ---------- мнемосхема: уровни в ёмкостях ---------- */
  const art = $('.mimic');
  if (art) {
    const geo = [{ x0: 40, x1: 160, top: 220, h: 200 }, { x0: 380, x1: 500, top: 200, h: 220 }];
    const parts = geo.map((g, k) => ({ g, rect: $(`[data-tank="${k + 1}"]`, art), surf: $(`[data-surf="${k + 1}"]`, art), val: $(`[data-val="${k + 1}"]`, art), last: -1 }));
    const set = (p, lv) => {
      const y = p.g.top + p.g.h * (1 - lv);
      p.rect.setAttribute('y', y.toFixed(1)); p.rect.setAttribute('height', (p.g.top + p.g.h - y).toFixed(1));
      p.surf.setAttribute('d', `M${p.g.x0} ${y.toFixed(1)}H${p.g.x1}`);
      const v = Math.round(lv * 100); if (v !== p.last) { p.last = v; p.val.textContent = v; }
    };
    set(parts[0], .6); set(parts[1], .45);
    if (!B.reduced) {
      let vis = false, raf = 0;
      const tick = (ts) => {
        const s = ts / 1000;
        set(parts[0], .58 + .16 * Math.sin(s * .45));
        set(parts[1], .5 - .14 * Math.sin(s * .45 + .5));
        if (vis) raf = requestAnimationFrame(tick);
      };
      new IntersectionObserver(([e]) => { vis = e.isIntersecting; cancelAnimationFrame(raf); if (vis) raf = requestAnimationFrame(tick); }).observe(art);
    }
  }

  /* ---------- уровни: оборудование → АСУ ТП → MES → ERP ---------- */
  const box = $('[data-levels]');
  if (!box) return;
  const scene = $('.levels__scene', box);
  const tabs = [...box.querySelectorAll('[role="tab"]')];
  const plates = [...box.querySelectorAll('.lv')];
  const ports = [...box.querySelectorAll('.lv__ports')];
  const bars = [...box.querySelectorAll('.levels__bar i')];
  const n = tabs.length;
  let cur = 0, timer = 0, touched = false;

  const sel = (i, focus) => {
    cur = (i + n) % n;
    tabs.forEach((t, k) => {
      const on = k === cur;
      t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
    });
    plates.forEach((g) => g.classList.toggle('is-on', +g.dataset.i === cur));
    ports.forEach((g) => g.classList.toggle('is-on', +g.dataset.i === cur));
    bars.forEach((b, k) => b.classList.toggle('is-on', k <= cur));
    if (focus) tabs[cur].focus();
  };
  const stop = () => { touched = true; clearInterval(timer); timer = 0; };

  tabs.forEach((t, k) => {
    t.addEventListener('click', () => { stop(); sel(k); });
    t.addEventListener('keydown', (e) => {
      const d = { ArrowUp: 1, ArrowRight: 1, ArrowDown: -1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); stop(); sel(cur + d, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); stop(); sel(e.key === 'Home' ? 0 : n - 1, true); }
    });
  });
  box.querySelectorAll('[data-lv-step]').forEach((b) => b.addEventListener('click', () => { stop(); sel(cur + +b.dataset.lvStep); }));
  plates.forEach((g) => $('.lv__top', g).addEventListener('click', () => { stop(); sel(+g.dataset.i); }));

  // пока посетитель не трогал сцену, уровни перебираются сами — снизу вверх, как идут данные
  if (!B.reduced) {
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !touched && !timer) timer = setInterval(() => sel(cur + 1), 3800);
      else if (!e.isIntersecting && timer) { clearInterval(timer); timer = 0; }
    }, { threshold: .45 }).observe(scene);
  }
  sel(0);
})();
