/* Электроника и встроенное ПО: свет за курсором по плате и сцена «плата по слоям» */
(() => {
  const B = window.Blik || {};
  const $ = (s, r = document) => r.querySelector(s);

  /* ---------- первый экран: пятно света идёт за курсором по плате ---------- */
  const art = $('[data-eboard]');
  if (art && B.fine && !B.reduced) {
    const svg = $('svg', art), spot = $('.eb-spot', art);
    art.addEventListener('pointermove', (e) => {
      const m = svg.getScreenCTM(); if (!m) return;
      const p = new DOMPoint(e.clientX, e.clientY).matrixTransform(m.inverse());
      spot.setAttribute('cx', p.x.toFixed(1)); spot.setAttribute('cy', p.y.toFixed(1));
      art.classList.add('is-lit');
    });
    art.addEventListener('pointerleave', () => art.classList.remove('is-lit'));
  }

  /* ---------- плата по слоям: схема → трассировка → компоненты → прошивка → корпус ---------- */
  const box = $('[data-pcb]');
  if (!box) return;
  const sec = box.closest('section');
  const scene = $('.pcb__scene', box);
  const tabs = [...box.querySelectorAll('[role="tab"]')];
  const layers = [...box.querySelectorAll('.ly')];
  const bars = [...sec.querySelectorAll('.pcb__bar i')];
  const pack = $('[data-pack]', box);
  const n = layers.length;
  let cur = 0, timer = 0, touched = false, packed = false;

  // на телефоне кадрируем сцену плотнее, чтобы слои были крупнее
  const svg = $('svg', scene), vbD = svg.getAttribute('viewBox'), vbM = svg.dataset.vbM;
  const mq = matchMedia('(max-width: 640px)');
  const frame = () => svg.setAttribute('viewBox', mq.matches && vbM ? vbM : vbD);
  frame(); mq.addEventListener('change', frame);

  const sel = (k, focus) => {
    cur = (k + n) % n;
    tabs.forEach((t) => {
      const on = +t.dataset.k === cur;
      t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1;
      document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      if (on && focus) t.focus();
    });
    layers.forEach((g) => g.classList.toggle('is-on', +g.dataset.i === cur));
    bars.forEach((b, i) => b.classList.toggle('is-on', i <= cur));
  };
  const setPack = (v) => {
    packed = v; box.classList.toggle('is-packed', v);
    pack.setAttribute('aria-pressed', v);
    $('span', pack).textContent = v ? 'Разложить на слои' : 'Собрать плату';
  };
  const stop = () => { touched = true; clearInterval(timer); timer = 0; };
  const pick = (k, focus) => { stop(); if (packed) setPack(false); sel(k, focus); };

  tabs.forEach((t) => {
    t.addEventListener('click', () => pick(+t.dataset.k));
    t.addEventListener('keydown', (e) => {
      // в списке слои идут сверху вниз (05 → 01), поэтому «вниз» — слой ниже
      const d = { ArrowUp: 1, ArrowRight: 1, ArrowDown: -1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); pick(cur + d, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); pick(e.key === 'Home' ? n - 1 : 0, true); }
    });
  });
  layers.forEach((g) => {
    const top = $('.ly__top', g);
    top.addEventListener('click', () => pick(+g.dataset.i));
    if (B.fine) {
      top.addEventListener('pointerenter', () => g.classList.add('is-hover'));
      top.addEventListener('pointerleave', () => g.classList.remove('is-hover'));
    }
  });
  // собрать / разложить: в собранном виде подсвечен корпус — готовое устройство
  pack.addEventListener('click', () => { stop(); setPack(!packed); if (packed) sel(n - 1); });

  // пока посетитель не трогал сцену, слои перебираются сами — снизу вверх, как собирается устройство
  if (!B.reduced) {
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !touched && !timer) timer = setInterval(() => { if (!packed) sel(cur + 1); }, 3600);
      else if (!e.isIntersecting && timer) { clearInterval(timer); timer = 0; }
    }, { threshold: .45 }).observe(scene);
  }
  sel(0);
})();
