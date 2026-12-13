/* Контакты: копирование контактов, маршрут обращения «сигнал до нас» (синхронизирован с формой),
   доработки встроенной формы, световая карта за курсором, реквизиты */
(() => {
  const d = document, B = window.Blik || {};
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const toast = (m) => (B.toast ? B.toast(m) : alert(m));

  /* ---------- копирование: clipboard API + запасной вариант ---------- */
  const copyText = async (text) => {
    try { if (navigator.clipboard && window.isSecureContext) { await navigator.clipboard.writeText(text); return true; } } catch (e) { /* дальше — запасной путь */ }
    const ta = d.createElement('textarea');
    ta.value = text; ta.setAttribute('readonly', ''); ta.style.cssText = 'position:fixed;left:-9999px;top:0;opacity:0';
    d.body.appendChild(ta); ta.select();
    let ok = false; try { ok = d.execCommand('copy'); } catch (e) { ok = false; }
    ta.remove(); return ok;
  };
  $$('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
    const ok = await copyText(b.dataset.copy);
    toast(ok ? (b.dataset.copied || 'Скопировано') : 'Не удалось скопировать: ' + b.dataset.copy);
    if (!ok) return;
    const use = $('use', b); b.classList.add('is-copied'); use?.setAttribute('href', '#i-check');
    clearTimeout(b._t); b._t = setTimeout(() => { b.classList.remove('is-copied'); use?.setAttribute('href', '#ct-i-copy'); }, 2000);
  }));
  $('[data-copy-req]')?.addEventListener('click', async () => {
    const text = $$('[data-req] > div').map((r) => `${$('dt', r).textContent.trim()}: ${$('dd', r).textContent.trim()}`).join('\n');
    const ok = await copyText('ПКБ БЛИК+ — реквизиты (заглушки, уточняются)\n' + text);
    toast(ok ? 'Скопировано. Пока это заглушки — реквизиты уточняются' : 'Не удалось скопировать реквизиты');
  });

  /* ---------- маршрут обращения ---------- */
  const NAMES = { eng: 'инженер направления', pm: 'руководитель проекта', head: 'руководитель ПКБ БЛИК+', all: 'тот, кто ответит по теме' };
  const OUT = {
    eng: 'Обращение получит <b>инженер направления</b>.',
    pm: 'Обращение получит <b>руководитель проекта</b>.',
    head: 'Обращение получит <b>руководитель ПКБ БЛИК+</b>.',
    all: 'Прочитаем обращение и&nbsp;передадим <b>тому, кто ответит</b>.',
  };
  const route = $('[data-route]');
  const form = $('.ct-form form[data-form]');
  let current = 'task';

  if (route) {
    const svg = $('.route__svg', route), base = $('.route__base', svg), fan = $('.route__fan', svg);
    const beam = $('.route__beam', svg), runs = $$('.route__run', svg);
    const topics = $$('.rt', route), stations = $$('.st', route);
    const hub = $('.hub', route), hIn = $('.port--in', hub), hOut = $('.port--out', hub);
    const out = $('[data-route-out]');
    const NS = 'http://www.w3.org/2000/svg';
    let shown = false, tArrive;

    const pt = (el, R) => { const r = el.getBoundingClientRect(); return { x: r.left + r.width / 2 - R.left, y: r.top + r.height / 2 - R.top }; };
    // отрезок от a к b: прямая на «рельсе» (телефон) или плавная S-кривая
    const seg = (a, b) => {
      if (Math.abs(a.x - b.x) < 4) return `L${b.x.toFixed(1)} ${b.y.toFixed(1)}`;
      const k = Math.abs(b.x - a.x) * .55;
      return `C${(a.x + k).toFixed(1)} ${a.y.toFixed(1)} ${(b.x - k).toFixed(1)} ${b.y.toFixed(1)} ${b.x.toFixed(1)} ${b.y.toFixed(1)}`;
    };
    const mk = (cls, dd, extra = {}) => { const p = d.createElementNS(NS, 'path'); p.setAttribute('class', cls); p.setAttribute('d', dd); Object.entries(extra).forEach(([k, v]) => p.setAttribute(k, v)); return p; };
    let geo = null;
    const measure = () => {
      const R = route.getBoundingClientRect();
      svg.setAttribute('viewBox', `0 0 ${R.width.toFixed(1)} ${R.height.toFixed(1)}`);
      geo = {
        t: Object.fromEntries(topics.map((b) => [b.dataset.topic, pt($('.port', b), R)])),
        s: Object.fromEntries(stations.map((s) => [s.dataset.st, pt($('.port', s), R)])),
        hi: pt(hIn, R), ho: pt(hOut, R),
      };
      const M = (p) => `M${p.x.toFixed(1)} ${p.y.toFixed(1)}`;
      base.innerHTML = '';
      Object.values(geo.t).forEach((p) => base.appendChild(mk('route__wire', M(p) + seg(p, geo.hi))));
      Object.values(geo.s).forEach((p) => base.appendChild(mk('route__wire', M(geo.ho) + seg(geo.ho, p))));
    };
    const pathFor = (topic) => {
      const btn = topics.find((b) => b.dataset.topic === topic), to = btn.dataset.to, a = geo.t[topic];
      let p = `M${a.x.toFixed(1)} ${a.y.toFixed(1)}${seg(a, geo.hi)}L${geo.ho.x.toFixed(1)} ${geo.ho.y.toFixed(1)}`;
      if (to !== 'all') p += seg(geo.ho, geo.s[to]);
      return { d: p, to };
    };
    const draw = (topic, animate) => {
      if (!geo) measure();
      const { d: path, to } = pathFor(topic);
      beam.setAttribute('d', path); runs.forEach((r) => r.setAttribute('d', path));
      // «другое»: от приёма пунктиром ко всем трём станциям
      fan.innerHTML = '';
      if (to === 'all') Object.values(geo.s).forEach((p, i) => {
        const dd = `M${geo.ho.x.toFixed(1)} ${geo.ho.y.toFixed(1)}${seg(geo.ho, p)}`;
        fan.appendChild(mk('fan-line', dd));
        const pl = mk('pulse', dd, { pathLength: '100' }); pl.style.animationDelay = (-i * 1.2) + 's'; fan.appendChild(pl);
      });
      const lit = () => {
        stations.forEach((s) => { s.classList.toggle('is-on', s.dataset.st === to); s.classList.toggle('is-maybe', to === 'all'); });
        route.classList.add('is-live');
      };
      clearTimeout(tArrive);
      if (animate && !B.reduced) {
        stations.forEach((s) => s.classList.remove('is-on', 'is-maybe'));
        beam.classList.remove('is-drawn'); void beam.getBoundingClientRect();
        requestAnimationFrame(() => beam.classList.add('is-drawn'));
        hub.classList.remove('is-ping'); setTimeout(() => { void hub.offsetWidth; hub.classList.add('is-ping'); }, 380);
        tArrive = setTimeout(lit, to === 'all' ? 500 : 850);
      } else { beam.classList.add('is-drawn'); lit(); }
    };
    // выбор темы: сцена, форма, подписи
    const select = (topic, { animate = true, from } = {}) => {
      const btn = topics.find((b) => b.dataset.topic === topic); if (!btn) return;
      const changed = topic !== current; current = topic;
      topics.forEach((b) => { const on = b === btn; b.setAttribute('aria-checked', on); b.tabIndex = on ? 0 : -1; });
      const to = btn.dataset.to;
      if (out) out.innerHTML = OUT[to];
      $$('[data-route-name]').forEach((n) => { n.textContent = NAMES[to]; if (changed && n.tagName === 'B') { n.classList.remove('is-flash'); void n.offsetWidth; n.classList.add('is-flash'); } });
      if (form && from !== 'form') $$('.chip[data-topic]', form).forEach((c) => c.setAttribute('aria-pressed', c.dataset.topic === topic));
      if (form) { const h = $('input[name=topic]', form); if (h) h.value = topic; }
      if (shown) draw(topic, animate && changed);
    };
    topics.forEach((b, i) => {
      b.addEventListener('click', () => select(b.dataset.topic));
      b.addEventListener('keydown', (e) => {
        const k = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key]; if (!k) return;
        e.preventDefault(); const n = topics[(i + k + topics.length) % topics.length]; n.focus(); select(n.dataset.topic);
      });
    });
    // первый показ: луч прокладывается, когда сцена появилась на экране
    const io = new IntersectionObserver((es) => es.forEach((e) => {
      if (!e.isIntersecting) return; io.disconnect(); shown = true; measure(); setTimeout(() => draw(current, true), B.reduced ? 0 : 400);
    }), { threshold: .3 });
    io.observe(route);
    // пересчёт геометрии
    let rt;
    const remeasure = () => { clearTimeout(rt); rt = setTimeout(() => { if (!shown) return; measure(); draw(current, false); }, 120); };
    if ('ResizeObserver' in window) new ResizeObserver(remeasure).observe(route); else addEventListener('resize', remeasure);
    d.fonts?.ready.then(remeasure);
    // темы из формы → сцена
    if (form) $$('.chip[data-topic]', form).forEach((c) => c.addEventListener('click', () => select(c.dataset.topic, { from: 'form' })));
    select('task', { animate: false });
  }

  // «Заполнить заявку» — перейти к форме и поставить курсор в имя
  $$('[data-to-form], a[href="#form"]').forEach((a) => a.addEventListener('click', () => {
    setTimeout(() => $('input[name=name]', form || d)?.focus({ preventScroll: true }), 700);
  }));

  /* ---------- встроенная форма: доработки общего скрипта ---------- */
  if (form) {
    const wrap = form.parentElement; // .ct-form__body — blik.js спрячет в нём форму и добавит «спасибо»
    // проверка до общего обработчика (фаза перехвата на обёртке): общий скрипт не проверяет
    // необязательный e-mail и не ставит aria-invalid
    wrap.addEventListener('submit', (e) => {
      let ok = true;
      $$('input:not([type=hidden]), textarea', form).forEach((i) => {
        const box = i.closest('.field, .check'); if (!box) return;
        const v = i.value.trim();
        let bad = false;
        if (i.required) bad = i.type === 'checkbox' ? !i.checked : !v;
        if (!bad && i.type === 'email' && v) bad = !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
        if (!bad && i.type === 'tel' && i.required) bad = i.value.replace(/\D/g, '').length < 11;
        box.classList.toggle('is-error', bad); i.setAttribute('aria-invalid', bad);
        if (bad) ok = false;
      });
      if (!ok) {
        e.preventDefault(); e.stopPropagation();
        $('.is-error input, .is-error textarea', form)?.focus();
        toast('Проверьте отмеченные поля');
      }
    }, true);
    $$('input, textarea', form).forEach((i) => {
      const clear = () => { const box = i.closest('.is-error'); if (box) box.classList.remove('is-error'); i.removeAttribute('aria-invalid'); };
      i.addEventListener('input', clear); i.addEventListener('change', clear);
    });
    // после отправки: фокус на сообщение и подпись, кто получит заявку
    new MutationObserver(() => {
      const done = $('.done', wrap); if (!done || done.dataset.ready) return;
      done.dataset.ready = '1'; wrap.closest('.ct-form')?.classList.add('is-sent'); done.setAttribute('tabindex', '-1'); done.setAttribute('role', 'status');
      const to = topicsTo(current);
      const p = d.createElement('p'); p.className = 'done__to'; p.innerHTML = `Получит: <b></b>`; p.lastChild.textContent = NAMES[to];
      done.appendChild(p);
      done.focus({ preventScroll: true });
      $('.ct-form')?.scrollIntoView({ block: 'nearest', behavior: B.reduced ? 'auto' : 'smooth' });
    }).observe(wrap, { childList: true });
  }
  function topicsTo(topic) { return ({ task: 'eng', complex: 'pm', partner: 'head', other: 'all' })[topic] || 'all'; }

  /* ---------- световая карта: пятно света за курсором ---------- */
  const map = $('[data-map]');
  if (map) {
    const svg = $('.ct-map__svg', map), lit = svg.cloneNode(true);
    lit.classList.add('ct-map__svg--lit'); $$('.draw', lit).forEach((p) => p.classList.remove('draw'));
    svg.after(lit);
    if (B.fine && !B.reduced) {
      map.addEventListener('pointermove', (e) => {
        const r = map.getBoundingClientRect();
        map.style.transition = 'none';
        map.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
        map.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
      });
      map.addEventListener('pointerleave', () => { map.style.transition = ''; map.style.removeProperty('--mx'); map.style.removeProperty('--my'); });
    }
  }

  /* ---------- аккордеон: свёрнутое содержимое не попадает в фокус ---------- */
  $$('.acc__item').forEach((it) => {
    const a = $('.acc__a', it); if (!a) return;
    const sync = () => { a.inert = !it.classList.contains('is-open'); };
    sync(); new MutationObserver(sync).observe(it, { attributes: true, attributeFilter: ['class'] });
  });
})();
