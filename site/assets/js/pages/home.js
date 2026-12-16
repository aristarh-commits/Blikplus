/* Главная: знак «БЛИК+ → ПКБ БЛИК+» (видео, assets/blik/blik-transition.js) и название под ним, наклон и блик за курсором,
   уход первого экрана при прокрутке, спектр */
(() => {
  const B = window.Blik || {};
  const hero = document.querySelector('.hero');
  const logo = document.querySelector('[data-hlogo]');
  if (hero && logo) {
    const mark = logo.querySelector('blik-transition');
    const still = logo.querySelector('.hlogo__still');
    const tilt = logo.querySelector('.hlogo__tilt');
    const word = logo.querySelector('.hlogo__word');
    const q = (s) => word.querySelector(s), qa = (s) => [...word.querySelectorAll(s)];
    const clamp = (v) => Math.min(1, Math.max(0, v));
    const seg = (t, a, b) => clamp((t - a) / (b - a));
    const eIO = (x) => (x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2);
    const eOut = (x) => 1 - Math.pow(1 - x, 3);
    const el = { pkb: qa('.hw-pkb .hw-l'), blik: q('.hw-blik'), old: q('.hw-old'), nw: q('.hw-new'), oldL: qa('.hw-L'), glint: q('.hw-glint') };
    // время видео: с 8,3 с знак собран и идёт круг процессора и нейросети; кадр 10,25 с — неподвижный знак
    const BUILT = 8.3, STILL = 10.25;

    /* Название в момент t видео (секунды):
       0.4–1.4   под ландшафтом «БЛИК+» по букве проявляется прежнее название — серебро;
       7.2–8.3   знак собирается в плату: «БЛИК+» опускается и становится хромом, сверху по букве встаёт «ПКБ»;
       8.4–9.3   по названию проходит блик — на каждом круге цикла, раз в 12 с */
    let last = -1;
    const render = (t) => {
      if (t > 9.4 && last > 9.4) { last = t; return; }                // знак собран, блик прошёл — менять нечего
      last = t;
      el.oldL.forEach((l, i) => {
        const k = eOut(seg(t, .4 + i * .09, 1.2 + i * .09));
        l.style.opacity = k; l.style.transform = `translateY(${(12 * (1 - k)).toFixed(2)}px)`;
      });
      const rc = eIO(seg(t, 7.3, 7.95));
      el.old.style.opacity = 1 - rc; el.nw.style.opacity = rc;
      el.blik.style.transform = `translateY(${(-24.8 * (1 - eIO(seg(t, 7.2, 8.05)))).toFixed(2)}px)`;
      el.pkb.forEach((l, i) => {
        const k = eOut(seg(t, 7.45 + i * .1, 8.05 + i * .1));
        l.style.opacity = k; l.style.transform = `translateY(${(-10 * (1 - k)).toFixed(2)}px)`;
      });
      const gk = seg(t, 8.4, 9.3);
      el.glint.style.opacity = gk > 0 && gk < 1 ? 1 : 0;
      el.glint.style.transform = `translateX(${(300 * eIO(gk)).toFixed(1)}px) skewX(-20deg)`;
      logo.classList.toggle('is-built', t >= BUILT - .3);
    };

    // видео не запустилось — неподвижный знак и готовое название
    let fell = false, manual = false;
    const toStill = (blocked) => {
      if (fell) return;
      fell = true; logo.classList.add('is-static'); last = -1; render(STILL);
      // браузер запретил автозапуск (например, iPhone в режиме энергосбережения): по нажатию видео можно запустить
      if (blocked && mark) still.addEventListener('click', () => { fell = false; logo.classList.remove('is-static'); mark.replay(); }, { once: true });
    };
    const inView = () => { const r = logo.getBoundingClientRect(); return r.bottom > 0 && r.top < innerHeight; };

    render(B.reduced ? STILL : 0);
    if (!mark || !customElements.get('blik-transition')) toStill(false);
    else {
      mark.addEventListener('position', (e) => { if (!fell) render(e.detail); });
      mark.addEventListener('mediaerror', () => toStill(false));
      // запуск отклонён: видео стоит в начале, хотя знак на экране и вкладка открыта
      mark.addEventListener('statechange', () => {
        if (!manual && !B.reduced && mark.paused && mark.currentTime < .05 && !document.hidden && inView()) toStill(true);
      });
    }
    // для проверки раскадровки: window.__hlogo.at(9) показывает кадр в момент 9 с (видео на паузе), finish() — готовый знак
    window.__hlogo = {
      at: (t) => { manual = true; if (!fell && mark && mark.pause) { mark.pause(); mark.currentTime = t; } last = -1; render(t); },
      finish: () => window.__hlogo.at(STILL),
      play: () => { manual = false; if (mark && mark.replay) mark.replay(); },
    };

    if (B.fine && !B.reduced) {
      logo.classList.add('has-sheen');
      hero.addEventListener('pointermove', (e) => {
        const r = logo.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
        tilt.style.setProperty('--ry', ((x - .5) * 14).toFixed(2) + 'deg');
        tilt.style.setProperty('--rx', ((.5 - y) * 10).toFixed(2) + 'deg');
        // пятно света — в координатах квадрата знака (высота блока = 1,21 ширины)
        logo.style.setProperty('--sx', (x * 100).toFixed(1) + '%');
        logo.style.setProperty('--sy', (y * 121).toFixed(1) + '%');
        logo.classList.add('is-lit');
      });
      hero.addEventListener('pointerleave', () => { tilt.style.setProperty('--ry', '0deg'); tilt.style.setProperty('--rx', '0deg'); logo.classList.remove('is-lit'); });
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
