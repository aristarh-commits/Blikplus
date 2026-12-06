/* О компании: сцена «Две ленты» по прокрутке, принципы загораются по мере чтения */
(() => {
  const B = window.Blik || {};
  const d = document;
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const onScroll = (fn) => {
    let tk = false;
    const run = () => { tk = false; fn(); };
    addEventListener('scroll', () => { if (!tk) { tk = true; requestAnimationFrame(run); } }, { passive: true });
    addEventListener('resize', run);
    run();
  };

  /* ---------- Две ленты: фазы 0 — знак, 1 — данные, 2 — управление, 3 — одна система ---------- */
  const rb = d.querySelector('[data-ribbons]');
  if (rb) {
    const stage = rb.querySelector('.rb__stage');
    const items = [...rb.querySelectorAll('.co')].map((el) => [el, +el.dataset.at || 0]);
    const phaseOf = (p) => (p < 0.1 ? 0 : p < 0.4 ? 1 : p < 0.7 ? 2 : 3);
    const set = (p) => {
      stage.style.setProperty('--p', p.toFixed(3));
      const ph = String(phaseOf(p));
      if (stage.dataset.phase !== ph) stage.dataset.phase = ph;
      items.forEach(([el, at]) => el.classList.toggle('on', p >= at));
    };
    if (B.reduced) {
      // без движения: сразу итоговое состояние
      set(1); stage.classList.add('on');
    } else {
      onScroll(() => {
        const r = rb.getBoundingClientRect(), span = r.height - innerHeight;
        set(span > 0 ? clamp(-r.top / span, 0, 1) : 1);
      });
    }
  }

  /* ---------- Принципы: прочитанная строка загорается и остаётся светлой ---------- */
  const vows = [...d.querySelectorAll('[data-vows] .vow')];
  if (vows.length) {
    if (B.reduced) vows.forEach((v) => v.classList.add('lit'));
    else onScroll(() => {
      const line = innerHeight * 0.64;
      let cur = null;
      vows.forEach((v) => {
        const top = v.getBoundingClientRect().top;
        if (top < line) { v.classList.add('lit'); cur = v; }
      });
      vows.forEach((v) => v.classList.toggle('cur', v === cur));
    });
  }
})();
