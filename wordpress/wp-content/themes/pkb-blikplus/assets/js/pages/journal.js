/* Журнал: сцены записей (космос с нейронами, чертёж стола), обложки в ленте, «Скопировать ссылку» */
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

  // чертёж: рисуется, когда попадает в кадр
  const plans = $$('.jplan');
  if (plans.length) {
    if (B.reduced) plans.forEach((p) => p.classList.add('on'));
    else {
      const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } }), { threshold: .25 });
      plans.forEach((p) => io.observe(p));
    }
  }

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
