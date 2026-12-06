/* Политика: нумерация и световой прогресс в содержании, текущий раздел, кнопка «Наверх» с кольцом прочитанного */
(() => {
  const d = document, B = window.Blik || {};
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);

  const doc = $('.pv-doc'), toc = $('.pv-toc'), secs = $$('.pv-sec[data-toc-title]');
  const nav = $('.pv-toc__nav'), rail = $('.pv-toc__rail'), pct = $('[data-pv-pct]');
  const links = $$('[data-toc-links] a', toc || d);
  const top = $('[data-pv-top]');
  if (!doc || !secs.length) return;

  // номера разделов в содержании (ссылки создаёт blik.js)
  links.forEach((a, i) => { const n = d.createElement('span'); n.className = 'n'; n.setAttribute('aria-hidden', 'true'); n.textContent = String(i + 1).padStart(2, '0'); a.prepend(n); });

  // геометрия «рельса»: центры точек у ссылок
  let dots = [];
  const measure = () => {
    if (!nav || !links.length || !toc.offsetParent) { dots = []; return; }
    const rem = parseFloat(getComputedStyle(d.documentElement).fontSize) || 10;
    const r0 = nav.getBoundingClientRect().top;
    dots = links.map((a) => a.getBoundingClientRect().top - r0 + 1.8 * rem);
    rail.style.setProperty('--r0', dots[0] + 'px');
    rail.style.setProperty('--rh', (dots[dots.length - 1] - dots[0]) + 'px');
  };

  let tk = false;
  const update = () => {
    tk = false;
    const line = innerHeight * .45;
    // текущий раздел и доля прочитанного в нём
    let i = -1;
    secs.forEach((s, k) => { if (s.getBoundingClientRect().top <= line) i = k; });
    let f = 0;
    if (i >= 0) { const r = secs[i].getBoundingClientRect(); f = clamp((line - r.top) / r.height, 0, 1); }
    secs.forEach((s, k) => s.classList.toggle('is-current', k === i));
    links.forEach((a, k) => { a.classList.toggle('is-read', k < i); a.classList.toggle('is-active', k === i); });
    if (dots.length) {
      let fill = 0;
      if (i >= 0) fill = (dots[i] - dots[0]) + (i < dots.length - 1 ? f * (dots[i + 1] - dots[i]) : 0);
      rail.style.setProperty('--rf', fill.toFixed(1) + 'px');
    }
    // процент прочитанного документа
    const dr = doc.getBoundingClientRect();
    const p = clamp((line - dr.top) / (dr.height - innerHeight * .3), 0, 1);
    if (pct) pct.textContent = Math.round(p * 100);
    // кнопка «Наверх»: появляется после первого экрана, кольцо — прогресс всей страницы
    if (top) {
      const H = d.documentElement.scrollHeight - innerHeight;
      top.classList.toggle('is-on', scrollY > innerHeight * .8);
      top.style.setProperty('--p', H > 0 ? (scrollY / H).toFixed(4) : 0);
    }
  };
  const onScroll = () => { if (!tk) { tk = true; requestAnimationFrame(update); } };
  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', () => { measure(); update(); });
  d.fonts?.ready.then(() => { measure(); update(); });
  measure(); update();

  top?.addEventListener('click', () => {
    scrollTo({ top: 0, behavior: B.reduced ? 'auto' : 'smooth' });
    const h1 = $('h1'); if (h1) { h1.setAttribute('tabindex', '-1'); h1.focus({ preventScroll: true }); }
  });
})();
