/* Главная: сборка логотипа светом, наклон и блик за курсором, уход первого экрана при прокрутке, спектр */
(() => {
  const B = window.Blik || {};
  const hero = document.querySelector('.hero');
  const logo = document.querySelector('[data-hlogo]');
  if (hero && logo) {
    const tilt = logo.querySelector('.hlogo__tilt');
    const spec = logo.querySelector('.hl-spec');
    // запуск сборки: после загрузки шрифтов, чтобы не дёргалась вёрстка
    const start = () => requestAnimationFrame(() => logo.classList.add('on'));
    (document.fonts ? document.fonts.ready : Promise.resolve()).then(() => setTimeout(start, 120));

    if (B.fine && !B.reduced) {
      hero.addEventListener('pointermove', (e) => {
        const r = logo.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        tilt.style.setProperty('--ry', ((x - .5) * 14).toFixed(2) + 'deg');
        tilt.style.setProperty('--rx', ((.5 - y) * 10).toFixed(2) + 'deg');
        // пятно света в координатах viewBox логотипа (110 50 420 535)
        spec.setAttribute('cx', (110 + x * 420).toFixed(1));
        spec.setAttribute('cy', (50 + y * 535).toFixed(1));
        logo.classList.add('is-lit');
      });
      hero.addEventListener('pointerleave', () => { tilt.style.setProperty('--rx', '0deg'); tilt.style.setProperty('--ry', '0deg'); logo.classList.remove('is-lit'); });
    }
    // первый экран уходит при прокрутке
    let tk = false;
    const upd = () => { tk = false; hero.style.setProperty('--hp', Math.min(Math.max(scrollY / (hero.offsetHeight * .9), 0), 1).toFixed(3)); };
    if (!B.reduced) addEventListener('scroll', () => { if (!tk) { tk = true; requestAnimationFrame(upd); } }, { passive: true });
  }

  // спектр: раскрытие по наведению, нажатию и фокусу
  const bands = [...document.querySelectorAll('[data-spectrum] .band')];
  const open = (b) => bands.forEach((x) => x.classList.toggle('on', x === b));
  bands.forEach((b) => {
    b.addEventListener('mouseenter', () => { if (B.fine) open(b); });
    b.addEventListener('click', () => open(b));
    b.addEventListener('focusin', () => open(b));
  });
})();
