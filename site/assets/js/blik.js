/*
 * ПКБ БЛИК+ — общее поведение и движение. Без зависимостей.
 * Подключается внизу каждой страницы (блок @footer). Всё включается атрибутами в разметке:
 *
 *   data-in[="fade|left|right|scale"]  появление при прокрутке (класс .on)
 *   data-stagger                       дочерним [data-in] проставляется --i для каскада
 *   data-sweep                         пробежка света по заголовку (класс .sweep + .on)
 *   data-split                         заголовок поднимается по словам
 *   data-spot                          край .glass подсвечивается за курсором (--x, --y)
 *   data-tilt[="8"]                    3D-наклон за курсором (--rx, --ry, --gx, --gy)
 *   data-magnetic                      элемент слегка тянется к курсору
 *   data-count                         число считается от 0 при появлении (текст элемента — итог)
 *   data-progress                      линия .path заполняется при прокрутке (--p), шаги .step получают .on
 *   data-parallax="0.15"               сдвиг по прокрутке
 *   data-tabs                          вкладки (role=tab / role=tabpanel)
 *   data-acc                           аккордеон (.acc__item, .acc__q)
 *   data-toc                           содержание по секциям [data-toc-title]
 *   data-marquee                       бегущая строка (дублирует содержимое)
 *   data-modal-open="contact"          открывает модальное окно #modal-contact
 *   data-ask                           быстрая форма: текст переносится в модальную заявку
 *
 * window.Blik — доступ к toast(), openModal(), observe() из скриптов страниц.
 */
(() => {
  const d = document, root = d.documentElement;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const WP = window.BLIK_WP || null; // сайт на WordPress: адрес приёма заявок и тексты печатает тема; без него — прототип
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  // элементы, до которых сейчас можно дойти клавишей Tab (видимые, не выключенные, без tabindex="-1")
  const tabbable = (box) => $$('a[href], button, input, textarea, select, [tabindex]', box)
    .filter((x) => !x.disabled && x.tabIndex >= 0 && x.getClientRects().length && getComputedStyle(x).visibility !== 'hidden');

  /* ---------- переход между страницами ---------- */
  const pt = d.createElement('div'); pt.className = 'pt'; pt.setAttribute('aria-hidden', 'true'); d.body.appendChild(pt);
  if (!reduced) {
    root.classList.add('is-entering');
    requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('is-entering')));
    d.addEventListener('click', (e) => {
      const a = e.target.closest('a[href]');
      if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank' || a.hasAttribute('download')) return;
      const href = a.getAttribute('href') || '';
      if (/^(mailto:|tel:|#|javascript:)/i.test(href)) return;
      const url = new URL(a.href, location.href);
      // свои страницы: *.html в прототипе, адреса сайта на WordPress (кроме админки и файлов)
      const own = url.origin === location.origin && (/\.html$/.test(url.pathname) || (WP && !/^\/wp-(admin|login)|\.[a-z0-9]{2,5}$/i.test(url.pathname)));
      if (!own) return;
      if (url.pathname === location.pathname && url.hash) return;
      e.preventDefault(); root.classList.add('is-leaving');
      setTimeout(() => { location.href = a.href; }, 420);
    });
    addEventListener('pageshow', () => root.classList.remove('is-leaving'));
  }

  /* ---------- служебные элементы ---------- */
  const progress = d.createElement('div'); progress.className = 'progress'; progress.setAttribute('aria-hidden', 'true'); d.body.appendChild(progress);
  if (fine && !reduced) {
    const light = d.createElement('div'); light.className = 'cursor-light'; light.setAttribute('aria-hidden', 'true'); d.body.appendChild(light);
    addEventListener('pointermove', (e) => { light.style.setProperty('--mx', e.clientX + 'px'); light.style.setProperty('--my', e.clientY + 'px'); }, { passive: true });
  }

  /* ---------- появление ---------- */
  $$('[data-stagger]').forEach((g) => $$(':scope > [data-in], :scope > * > [data-in]', g).forEach((c, i) => c.style.setProperty('--i', i)));
  // заголовки по словам
  $$('[data-split]').forEach((el) => {
    let wi = 0;
    const walk = (node) => [...node.childNodes].forEach((n) => {
      if (n.nodeType === 3) {
        const parts = n.textContent.split(/([ \t\n\r]+)/); // неразрывный пробел оставляем внутри слова
        const frag = d.createDocumentFragment();
        parts.forEach((p) => {
          if (!p) return;
          if (/^[ \t\n\r]+$/.test(p)) { frag.appendChild(d.createTextNode(' ')); return; }
          const w = d.createElement('span'); w.className = 'w';
          const s = d.createElement('span'); s.textContent = p; s.style.setProperty('--wi', wi++);
          w.appendChild(s); frag.appendChild(w);
        });
        n.replaceWith(frag);
      } else if (n.nodeType === 1 && n.tagName !== 'BR') walk(n);
    });
    walk(el);
  });
  const reveal = (obs) => (es) => es.forEach((e) => {
    if (!e.isIntersecting) return;
    e.target.classList.add('on'); obs().unobserve(e.target);
    if (e.target.hasAttribute('data-count')) count(e.target);
  });
  const io = new IntersectionObserver(reveal(() => io), { rootMargin: '0px 0px -10% 0px' });
  // подвал — в самом низу страницы: на телефоне он целиком попадает в нижние 10% экрана
  // и с отступом выше никогда бы не раскрылся (блик по надписи «ПКБ БЛИК+» не проигрывался)
  const ioEnd = new IntersectionObserver(reveal(() => ioEnd));
  const observe = (el) => (el.closest('.ftr') ? ioEnd : io).observe(el);
  $$('[data-in], [data-sweep], [data-split], [data-draw], [data-count], [data-reveal]').forEach((el) => {
    if (el.hasAttribute('data-sweep')) el.classList.add('sweep');
    observe(el);
  });

  /* ---------- счётчики ---------- */
  function count(el) {
    const m = el.textContent.trim().match(/^(\D*)(\d+)(.*)$/);
    if (!m || reduced) return;
    const [, pre, num, post] = m, to = +num, t0 = performance.now(), dur = 1400 + to * 6;
    const tick = (t) => { const k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 4); el.textContent = pre + Math.round(to * e) + post; if (k < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  }

  /* ---------- курсор: подсветка края, наклон, магнит ---------- */
  if (fine) {
    $$('[data-spot]').forEach((c) => c.addEventListener('pointermove', (e) => {
      const r = c.getBoundingClientRect(); c.style.setProperty('--x', (e.clientX - r.left) + 'px'); c.style.setProperty('--y', (e.clientY - r.top) + 'px');
    }));
    $$('.row').forEach((c) => c.addEventListener('pointermove', (e) => { const r = c.getBoundingClientRect(); c.style.setProperty('--x', (e.clientX - r.left) + 'px'); }));
    if (!reduced) {
      $$('[data-tilt]').forEach((c) => {
        const max = +c.dataset.tilt || 8;
        c.addEventListener('pointermove', (e) => {
          const r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
          c.style.setProperty('--ry', ((x - .5) * max * 2).toFixed(2) + 'deg'); c.style.setProperty('--rx', ((.5 - y) * max * 2).toFixed(2) + 'deg');
          c.style.setProperty('--gx', (x * 100).toFixed(1) + '%'); c.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
        });
        c.addEventListener('pointerleave', () => { c.style.setProperty('--rx', '0deg'); c.style.setProperty('--ry', '0deg'); });
      });
      $$('[data-magnetic]').forEach((b) => {
        b.addEventListener('pointermove', (e) => { const r = b.getBoundingClientRect(); b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * .18}px, ${(e.clientY - r.top - r.height / 2) * .25}px)`; });
        b.addEventListener('pointerleave', () => { b.style.transform = ''; });
      });
    }
  }

  /* ---------- прокрутка: шапка, прогресс, путь, параллакс ---------- */
  const hdr = $('.hdr');
  const paths = $$('[data-progress]'), plx = $$('[data-parallax]');
  let lastY = scrollY, ticking = false;
  const onScroll = () => {
    ticking = false;
    const y = scrollY, H = root.scrollHeight - innerHeight;
    progress.style.setProperty('--sp', H > 0 ? (y / H).toFixed(4) : 0);
    if (hdr) {
      hdr.classList.toggle('is-solid', y > 40);
      const menuOpen = root.classList.contains('menu-open') || root.classList.contains('mega-open');
      hdr.classList.toggle('is-hidden', !menuOpen && y > 240 && y > lastY + 2);
      if (y < lastY - 2) hdr.classList.remove('is-hidden');
    }
    lastY = y;
    const mid = innerHeight * .55;
    paths.forEach((p) => {
      const r = p.getBoundingClientRect();
      p.style.setProperty('--p', clamp((mid - r.top) / r.height, 0, 1).toFixed(4));
      $$('.step', p).forEach((s) => s.classList.toggle('on', s.getBoundingClientRect().top + 40 < mid));
    });
    if (!reduced) plx.forEach((el) => {
      const r = el.getBoundingClientRect(), k = +el.dataset.parallax || .15;
      el.style.transform = `translate3d(0, ${((r.top + r.height / 2 - innerHeight / 2) * -k).toFixed(1)}px, 0)`;
    });
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  addEventListener('resize', onScroll); onScroll();

  /* ---------- мега-меню ---------- */
  const megaBtn = $('[data-mega-btn]'), mega = $('#mega');
  if (megaBtn && mega) {
    let t;
    // закрытая панель ещё 0,7 с видна (анимация) — inert сразу убирает её ссылки из порядка Tab
    const set = (open) => { clearTimeout(t); mega.classList.toggle('is-open', open); mega.inert = !open; megaBtn.setAttribute('aria-expanded', open); root.classList.toggle('mega-open', open); };
    mega.inert = true;
    const later = () => { clearTimeout(t); t = setTimeout(() => set(false), 220); };
    megaBtn.addEventListener('click', () => set(!mega.classList.contains('is-open')));
    if (fine) {
      megaBtn.addEventListener('pointerenter', () => set(true));
      megaBtn.addEventListener('pointerleave', later);
      mega.addEventListener('pointerenter', () => clearTimeout(t));
      mega.addEventListener('pointerleave', later);
    }
    $('.veil')?.addEventListener('click', () => set(false));
    d.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape' || !mega.classList.contains('is-open')) return;
      const inside = mega.contains(d.activeElement); set(false); if (inside) megaBtn.focus();
    });
    // клавиатура: панель стоит в разметке после шапки, поэтому Tab с открытой кнопки ведём сразу в неё,
    // с последней ссылки — к следующему пункту шапки; фокус ушёл за пределы кнопки и панели — панель закрывается
    megaBtn.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab' || e.shiftKey || !mega.classList.contains('is-open')) return;
      const f = tabbable(mega); if (f.length) { e.preventDefault(); f[0].focus(); }
    });
    mega.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab') return;
      const f = tabbable(mega);
      if (e.shiftKey && d.activeElement === f[0]) { e.preventDefault(); megaBtn.focus(); }
      else if (!e.shiftKey && d.activeElement === f[f.length - 1]) {
        const h = tabbable(megaBtn.closest('header') || d), nx = h[h.indexOf(megaBtn) + 1];
        if (nx) { e.preventDefault(); set(false); nx.focus(); }
      }
    });
    [megaBtn, mega].forEach((x) => x.addEventListener('focusout', (e) => {
      if (mega.classList.contains('is-open') && e.relatedTarget && !mega.contains(e.relatedTarget) && e.relatedTarget !== megaBtn) set(false);
    }));
  }

  /* ---------- полноэкранное меню ---------- */
  const burger = $('[data-burger]'), menu = $('#menu');
  if (burger && menu) {
    $$('.menu__main li', menu).forEach((li, i) => li.firstElementChild?.style.setProperty('--i', i));
    const label = burger.getAttribute('aria-label');
    let shut = []; // что закрыли от фокуса, пока меню открыто: страница под меню не должна ловить Tab
    menu.inert = true;
    const set = (open) => {
      root.classList.toggle('menu-open', open); burger.setAttribute('aria-expanded', open); menu.setAttribute('aria-hidden', !open); menu.inert = !open; d.body.style.overflow = open ? 'hidden' : ''; if (open) hdr?.classList.remove('is-hidden');
      burger.setAttribute('aria-label', open ? 'Закрыть меню' : label);
      shut.forEach((x) => { x.inert = false; }); shut = [];
      if (open) shut = [...d.body.children].filter((x) => x !== menu && !x.contains(burger) && !x.matches('.modal, script') && !x.inert);
      shut.forEach((x) => { x.inert = true; });
    };
    burger.addEventListener('click', () => set(!root.classList.contains('menu-open')));
    d.addEventListener('keydown', (e) => { if (e.key === 'Escape' && root.classList.contains('menu-open') && !$('.modal.is-open')) set(false); });
    $$('a', menu).forEach((a) => a.addEventListener('click', () => set(false)));
  }

  /* ---------- вкладки ---------- */
  $$('[data-tabs]').forEach((w) => {
    const list = $('[role=tablist]', w), tabs = $$('[role=tab]', w), ind = d.createElement('span');
    ind.className = 'tabs__ind'; list.prepend(ind);
    const sel = (t, focus) => {
      tabs.forEach((x) => { const on = x === t; x.setAttribute('aria-selected', on); x.tabIndex = on ? 0 : -1; const p = d.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !on; });
      ind.style.width = t.offsetWidth + 'px'; ind.style.transform = `translateX(${t.offsetLeft}px)`; if (focus) t.focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => sel(t));
      t.addEventListener('keydown', (e) => { const k = { ArrowRight: 1, ArrowLeft: -1 }[e.key]; if (k) sel(tabs[(i + k + tabs.length) % tabs.length], true); });
    });
    const init = () => sel(tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0]);
    init(); addEventListener('resize', init); d.fonts?.ready.then(init);
  });

  /* ---------- аккордеон ---------- */
  const accSync = (it) => { const open = it.classList.contains('is-open'); $('.acc__q', it).setAttribute('aria-expanded', open); const a = $('.acc__a', it); if (a) a.inert = !open; };
  $$('[data-acc]').forEach((acc) => $$('.acc__item', acc).forEach((it) => {
    const q = $('.acc__q', it); accSync(it);
    q.addEventListener('click', () => {
      const open = !it.classList.contains('is-open');
      if (acc.dataset.acc === 'single') $$('.acc__item', acc).forEach((x) => { x.classList.remove('is-open'); accSync(x); });
      it.classList.toggle('is-open', open); accSync(it);
    });
  }));

  /* ---------- содержание (липкая панель) ---------- */
  $$('[data-toc]').forEach((toc) => {
    const box = $('[data-toc-links]', toc) || toc;
    const secs = $$('[data-toc-title]');
    secs.forEach((s) => { const a = d.createElement('a'); a.href = '#' + s.id; a.textContent = s.dataset.tocTitle; box.appendChild(a); });
    const links = $$('a', box);
    const tio = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) links.forEach((a) => a.classList.toggle('is-active', a.getAttribute('href') === '#' + e.target.id));
    }), { rootMargin: '-40% 0px -55% 0px' });
    secs.forEach((s) => tio.observe(s));
  });

  /* ---------- бегущая строка ---------- */
  $$('[data-marquee]').forEach((m) => { const t = $('.marquee__track', m) || m; t.innerHTML += t.innerHTML; $$(':scope > *', t).slice(t.children.length / 2).forEach((x) => x.setAttribute('aria-hidden', 'true')); });

  /* ---------- всплывающее сообщение ---------- */
  let toastEl, toastT;
  const toast = (msg) => {
    if (!toastEl) { toastEl = d.createElement('div'); toastEl.className = 'toast'; toastEl.setAttribute('role', 'status'); d.body.appendChild(toastEl); }
    toastEl.innerHTML = '<svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span></span>'; toastEl.lastChild.textContent = msg;
    requestAnimationFrame(() => toastEl.classList.add('is-on')); clearTimeout(toastT); toastT = setTimeout(() => toastEl.classList.remove('is-on'), 3200);
  };
  $$('[data-soon]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); toast(a.dataset.soon || 'Раздел появится позже'); }));

  /* ---------- модальная заявка ---------- */
  let lastFocus;
  const openModal = (id = 'contact', opts = {}) => {
    const m = d.getElementById('modal-' + id); if (!m) return;
    lastFocus = d.activeElement; m.classList.add('is-open'); m.setAttribute('aria-hidden', 'false'); d.body.style.overflow = 'hidden';
    // после отправленной заявки окно снова открывается с пустой формой, а не со «Спасибо»
    $$('[data-done-hid]', m).forEach((x) => { x.hidden = false; x.removeAttribute('data-done-hid'); }); $$('.done', m).forEach((x) => x.remove());
    // отклик на вакансию (topic=career): свои заголовок и подписи, без форматов и компании
    m.classList.toggle('is-career', opts.topic === 'career');
    const ta = $('textarea', m);
    if (ta) { // подставленный прошлой кнопкой текст не переносим в другую заявку
      if (opts.message) ta.value = opts.message; else if (ta.value === m._prefill) ta.value = '';
      m._prefill = opts.message || ''; ta.dispatchEvent(new Event('input'));
    }
    const chips = $$('.chip[data-topic]', m);
    if (chips.some((c) => c.dataset.topic === opts.topic)) chips.forEach((c) => c.setAttribute('aria-pressed', c.dataset.topic === opts.topic));
    const mf = $('form[data-form]', m);
    if (mf) { mf.dataset.topic = opts.topic || ''; mf.dataset.vacancy = opts.vacancy || ''; mf._t0 = Date.now(); }
    setTimeout(() => $('input, textarea', m)?.focus({ preventScroll: true }), 350);
  };
  const closeModal = (m) => { m.classList.remove('is-open'); m.setAttribute('aria-hidden', 'true'); d.body.style.overflow = ''; lastFocus?.focus?.({ preventScroll: true }); };
  $$('.modal').forEach((m) => {
    m.addEventListener('click', (e) => { if (e.target === m || e.target.closest('[data-modal-close]')) closeModal(m); });
    d.addEventListener('keydown', (e) => { if (e.key === 'Escape' && m.classList.contains('is-open')) closeModal(m); });
    // фокус не уходит из открытого окна: Tab с последнего поля — на первое, Shift+Tab с первого — на последнее
    d.addEventListener('keydown', (e) => {
      if (e.key !== 'Tab' || !m.classList.contains('is-open')) return;
      const f = tabbable(m), i = f.indexOf(d.activeElement); if (!f.length) return;
      if (i < 0 || (e.shiftKey && i === 0) || (!e.shiftKey && i === f.length - 1)) { e.preventDefault(); f[e.shiftKey ? f.length - 1 : 0].focus(); }
    });
  });
  d.addEventListener('click', (e) => {
    const b = e.target.closest('[data-modal-open]'); if (!b) return;
    e.preventDefault(); openModal(b.dataset.modalOpen || 'contact', { topic: b.dataset.topic, message: b.dataset.message, vacancy: b.dataset.vacancy });
  });
  $$('[data-ask]').forEach((f) => f.addEventListener('submit', (e) => { e.preventDefault(); const v = $('input', f).value.trim(); openModal('contact', { message: v }); }));

  // формы: темы-чипы, маска телефона, счётчик, проверка, «спасибо»
  $$('form[data-form]').forEach((f) => {
    $$('.chip[data-topic]', f).forEach((c) => c.addEventListener('click', () => { $$('.chip[data-topic]', f).forEach((x) => x.setAttribute('aria-pressed', x === c)); f.dataset.topic = ''; }));
    f._t0 = Date.now();
    if (WP) { // ловушка для ботов: людям не видна
      const hp = d.createElement('label'); hp.setAttribute('aria-hidden', 'true'); hp.style.cssText = 'position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden';
      hp.innerHTML = '<input type="text" name="website" tabindex="-1" autocomplete="off">'; f.appendChild(hp);
    }
    $$('input[type=tel]', f).forEach((i) => i.addEventListener('input', (e) => {
      let v = i.value.replace(/\D/g, '');
      const del = /^delete/.test(e.inputType || '');
      // пустое поле не превращаем в «+7»: иначе набранные следом «+7 912…» дают лишнюю семёрку, а поле нельзя очистить
      if (!v || (del && v.length < 2)) { i.value = ''; return; }
      if (v.startsWith('8')) v = '7' + v.slice(1); if (!v.startsWith('7')) v = '7' + v; v = v.slice(0, 11);
      const p = [v.slice(1, 4), v.slice(4, 7), v.slice(7, 9), v.slice(9, 11)];
      // при стирании скобку за кодом не возвращаем — иначе Backspace на ней «застревает»
      i.value = '+7' + (p[0] ? ` (${p[0]}` : '') + (p[0].length === 3 && (p[1] || !del) ? ')' : '') + (p[1] ? ` ${p[1]}` : '') + (p[2] ? `‑${p[2]}` : '') + (p[3] ? `‑${p[3]}` : '');
    }));
    $$('textarea[maxlength]', f).forEach((t) => { const em = t.parentElement.querySelector('em'); const u = () => em && (em.textContent = `${t.value.length} / ${t.maxLength}`); t.addEventListener('input', u); u(); });
    f.addEventListener('submit', (e) => {
      e.preventDefault(); let ok = true;
      $$('[required]', f).forEach((i) => {
        const wrap = i.closest('.field, .check'); let bad = i.type === 'checkbox' ? !i.checked : !i.value.trim();
        if (!bad && i.type === 'email') bad = !/^\S+@\S+\.\S+$/.test(i.value);
        if (!bad && i.type === 'tel') bad = i.value.replace(/\D/g, '').length < 11;
        wrap?.classList.toggle('is-error', bad); i.setAttribute('aria-invalid', bad); if (bad) ok = false;
      });
      // необязательные поля проверяем, только если они заполнены
      $$('input[type=email]:not([required])', f).forEach((i) => {
        const bad = !!i.value.trim() && !/^\S+@\S+\.\S+$/.test(i.value);
        i.closest('.field')?.classList.toggle('is-error', bad); i.setAttribute('aria-invalid', bad); if (bad) ok = false;
      });
      if (!ok) { $('.is-error input, .is-error textarea', f)?.focus(); return; }
      const box = f.closest('.modal__box, [data-form-box]') || f.parentElement;
      const thanks = (title, text) => {
        // форму не удаляем, а прячем вместе с заголовком (кнопка «Закрыть» остаётся): окно можно открыть снова
        [...box.children].filter((x) => !x.hidden && !x.matches('.modal__close')).forEach((x) => { x.hidden = true; x.setAttribute('data-done-hid', ''); });
        box.insertAdjacentHTML('beforeend', `<div class="done"><svg class="burst" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-spark"/></svg><h2 class="h3">${title}</h2><p>${text}</p></div>`);
        f.reset(); $$('textarea', f).forEach((t) => t.dispatchEvent(new Event('input')));
        const done = $(':scope > .done', box); done.setAttribute('role', 'status'); done.tabIndex = -1; done.focus({ preventScroll: true });
      };
      if (!WP) return thanks('Спасибо! Заявка у&nbsp;нас', 'В&nbsp;статической копии сайта заявки не&nbsp;отправляются. Позвоните или напишите нам: +7&nbsp;(962)&nbsp;760‑01‑76, pkb.blik@yandex.ru');
      sendLead(f).then((r) => {
        if (r.ok) { thanks(WP.done.title, WP.done.text); d.dispatchEvent(new CustomEvent('blik:lead', { detail: { topic: r.topic } })); return; }
        if (r.fields) Object.keys(r.fields).forEach((n) => { const i = $(`[name="${n}"]`, f); const w = i && i.closest('.field, .check'); if (w) { w.classList.add('is-error'); i.setAttribute('aria-invalid', 'true'); } });
        toast(r.code === 'rate' ? 'Слишком много заявок подряд. Попробуйте через несколько минут' : r.fields ? 'Проверьте отмеченные поля' : WP.fail);
        $('.is-error input, .is-error textarea', f)?.focus();
      });
    });
    $$('input, textarea', f).forEach((i) => i.addEventListener('input', () => { i.closest('.is-error')?.classList.remove('is-error'); i.removeAttribute('aria-invalid'); }));
  });

  // заявка → WordPress (REST blik/v1/lead); ответ: { ok, code, fields }
  function sendLead(f) {
    const v = (n) => (f.querySelector(`[name="${n}"]`)?.value || '').trim();
    const pressed = f.querySelector('.chip[data-topic][aria-pressed="true"]');
    const topic = v('topic') || f.dataset.topic || pressed?.dataset.topic || 'other';
    const body = {
      form: f.closest('.modal') ? 'modal' : (f.dataset.formName || 'page'), topic,
      name: v('name'), company: v('company'), phone: v('phone'), email: v('email'), message: v('message'),
      vacancy: f.dataset.vacancy || '', consent: !!(f.querySelector('input[name=consent]') || f.querySelector('input[type=checkbox]'))?.checked,
      page: location.pathname, hp: v('website'), t: Date.now() - (f._t0 || Date.now()),
    };
    const btn = f.querySelector('[type=submit]');
    btn?.setAttribute('disabled', ''); f.setAttribute('aria-busy', 'true');
    return fetch(WP.lead, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body), credentials: 'same-origin' })
      .then((r) => r.json().catch(() => ({})).then((j) => ({ ...j, ok: r.ok && j.ok !== false, topic })))
      .catch(() => ({ ok: false }))
      .finally(() => { btn?.removeAttribute('disabled'); f.removeAttribute('aria-busy'); });
  }

  /* ---------- подвал ---------- */
  $$('[data-year]').forEach((el) => { el.textContent = new Date().getFullYear(); });

  // уведомление о cookies: только когда подключена Яндекс Метрика (её код в <head> объявляет window.ym)
  const ck = $('[data-cookie]');
  if (ck && typeof window.ym === 'function') {
    let seen = false;
    try { seen = localStorage.getItem('blik-cookie') === '1'; } catch (e) { /* хранилище недоступно — покажем */ }
    if (!seen) {
      ck.hidden = false;
      $('[data-cookie-ok]', ck)?.addEventListener('click', () => {
        ck.hidden = true;
        try { localStorage.setItem('blik-cookie', '1'); } catch (e) { /* не сохранится — покажем в следующий раз */ }
      });
    }
  }

  // адрес своей страницы: «directions/mes» → directions/mes.html в прототипе, /directions/mes/ на WordPress
  const url = (p) => (WP ? WP.base + p.replace(/^[/]+|[/]+$/g, '') + '/' : p + '.html');

  window.Blik = { toast, openModal, observe, reduced, fine, url };
})();
