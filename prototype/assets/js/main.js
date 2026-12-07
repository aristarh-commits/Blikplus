/*
 * ПКБ БЛИК+ — прототип. Поведение без зависимостей:
 * шапка, мега-меню, полноэкранная навигация с поиском, параллакс первого экрана,
 * появление при скролле, слайдер плашки, аккордеоны, вкладки, боковая панель, модальная форма.
 */
(() => {
  document.documentElement.classList.remove('no-js');

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const desktop = matchMedia('(min-width: 991px)');
  const finePointer = matchMedia('(hover: hover) and (pointer: fine)');

  /* ---------- Блокировка прокрутки при открытых слоях ---------- */
  const locks = new Set();
  const lock = (key, on) => {
    on ? locks.add(key) : locks.delete(key);
    document.body.classList.toggle('is-locked', locks.size > 0);
  };

  /* ---------- Тост ---------- */
  const toastEl = $('.toast');
  let toastTimer;
  const toast = (text) => {
    if (!toastEl) return;
    toastEl.textContent = text;
    toastEl.classList.add('is-shown');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('is-shown'), 2800);
  };
  $$('[data-proto]').forEach((a) => a.addEventListener('click', (e) => {
    e.preventDefault();
    toast(a.dataset.proto || 'В прототипе готовы главная и страница «Промышленная автоматизация»');
  }));

  /* ---------- Шапка: прячется при скролле вниз, появляется со сплошным фоном при скролле вверх ---------- */
  const header = $('.header');
  let lastY = scrollY;
  const onHeaderScroll = () => {
    const y = scrollY;
    const delta = y - lastY;
    if (y <= 10) {
      header.classList.remove('is-solid', 'is-hidden');
    } else if (delta > 4 && y > 120) {
      header.classList.add('is-hidden');
    } else if (delta < -4) {
      header.classList.remove('is-hidden');
      header.classList.add('is-solid');
    }
    lastY = y;
  };

  /* ---------- Мега-меню ---------- */
  const mega = $('.mega');
  const veil = $('.veil');
  const megaTrigger = $('[data-mega]');
  let megaTimer;
  const setMega = (open) => {
    if (!mega) return;
    clearTimeout(megaTimer);
    mega.classList.toggle('is-open', open);
    veil.classList.toggle('is-open', open);
    header.classList.toggle('is-menu', open);
    megaTrigger.classList.toggle('is-open', open);
    megaTrigger.setAttribute('aria-expanded', open);
    mega.setAttribute('aria-hidden', !open);
  };
  if (mega && megaTrigger) {
    $$('[data-cascade]', mega).forEach((el, i) => el.style.setProperty('--order', i));
    const openSoon = () => { if (finePointer.matches && desktop.matches) { clearTimeout(megaTimer); megaTimer = setTimeout(() => setMega(true), 80); } };
    const closeSoon = () => { clearTimeout(megaTimer); megaTimer = setTimeout(() => setMega(false), 220); };
    megaTrigger.addEventListener('mouseenter', openSoon);
    megaTrigger.addEventListener('mouseleave', closeSoon);
    mega.addEventListener('mouseenter', () => clearTimeout(megaTimer));
    mega.addEventListener('mouseleave', closeSoon);
    megaTrigger.addEventListener('click', () => setMega(!mega.classList.contains('is-open')));
    veil.addEventListener('click', () => setMega(false));
  }

  /* ---------- Полноэкранная навигация ---------- */
  const nav = $('.nav');
  const setNav = (open, focusSearch = false) => {
    if (!nav) return;
    setMega(false);
    nav.classList.toggle('is-open', open);
    nav.setAttribute('aria-hidden', !open);
    lock('nav', open);
    if (open) setTimeout(() => (focusSearch ? $('.search input', nav) : $('.nav__close', nav))?.focus(), 350);
  };
  $$('[data-nav-open]').forEach((b) => b.addEventListener('click', () => setNav(true, b.dataset.navOpen === 'search')));
  $$('[data-nav-close]').forEach((b) => b.addEventListener('click', () => setNav(false)));
  if (nav) {
    // Подменю «Направления»
    $$('.nav__item--sub > .nav__link', nav).forEach((btn) => btn.addEventListener('click', () => {
      const item = btn.parentElement;
      const open = !item.classList.contains('is-open');
      item.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open);
    }));
    // Превью справа при наведении
    const preview = $('.nav__preview', nav);
    $$('.nav__item', nav).forEach((item) => item.addEventListener('mouseenter', () => {
      if (!preview || !item.dataset.img) return;
      const img = $('img', preview);
      if (img.getAttribute('src') !== item.dataset.img) {
        img.style.opacity = 0;
        setTimeout(() => { img.src = item.dataset.img; img.style.opacity = 1; }, 150);
      }
      $('p', preview).textContent = item.dataset.desc || '';
    }));
    // Поиск по страницам прототипа (локальный индекс)
    const input = $('.search input', nav);
    const results = $('.nav__results', nav);
    const index = $$('[data-search-index] a').map((a) => ({ title: a.textContent.trim(), href: a.getAttribute('href'), proto: a.dataset.proto }));
    const esc = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    input?.addEventListener('input', () => {
      const q = input.value.trim();
      nav.classList.toggle('is-searching', q.length > 0);
      results.innerHTML = '';
      if (!q) return;
      const re = new RegExp(`(${esc(q)})`, 'gi');
      const found = index.filter((p) => p.title.toLowerCase().includes(q.toLowerCase()));
      if (!found.length) {
        results.innerHTML = '<p class="nav__results-empty">Ничего не нашлось. Попробуйте «данные», «MES» или «ИИ».</p>';
        return;
      }
      found.forEach((p) => {
        const a = document.createElement('a');
        a.href = p.href;
        a.innerHTML = `<span>${p.title.replace(re, '<mark>$1</mark>')}</span><svg class="icon"><use href="#i-arrow-r"/></svg>`;
        if (p.proto !== undefined) a.addEventListener('click', (e) => { e.preventDefault(); toast('В прототипе готова только страница «Промышленная автоматизация»'); });
        else a.addEventListener('click', () => setNav(false));
        results.append(a);
      });
    });
    $$('.nav a[href^="#"], .nav a[href*="index.html#"]').forEach((a) => a.addEventListener('click', () => setNav(false)));
  }

  /* ---------- Модальная форма ---------- */
  const modal = $('.modal');
  let lastFocus;
  const setModal = (open, topic) => {
    if (!modal) return;
    setNav(false);
    modal.classList.toggle('is-open', open);
    modal.setAttribute('aria-hidden', !open);
    lock('modal', open);
    if (open) {
      lastFocus = document.activeElement;
      if (topic) { const sel = $('select', modal); if (sel) sel.value = topic; }
      setTimeout(() => $('input, select', modal)?.focus(), 400);
    } else lastFocus?.focus?.();
  };
  $$('[data-modal-open]').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); setModal(true, b.dataset.modalOpen); }));
  $$('[data-modal-close]').forEach((b) => b.addEventListener('click', () => setModal(false)));

  const form = $('.form');
  if (form) {
    const ta = $('textarea', form);
    const count = $('.field__count', form);
    ta?.addEventListener('input', () => { count.textContent = `${ta.value.length} / ${ta.maxLength}`; });
    const tel = $('input[type="tel"]', form);
    tel?.addEventListener('input', () => {
      let d = tel.value.replace(/\D/g, '');
      if (d.startsWith('8')) d = '7' + d.slice(1);
      if (!d.startsWith('7')) d = '7' + d;
      d = d.slice(0, 11);
      const p = [d.slice(1, 4), d.slice(4, 7), d.slice(7, 9), d.slice(9, 11)];
      tel.value = '+7' + (p[0] ? ` (${p[0]}` : '') + (p[0].length === 3 ? ')' : '') + (p[1] ? ` ${p[1]}` : '') + (p[2] ? `-${p[2]}` : '') + (p[3] ? `-${p[3]}` : '');
    });
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let ok = true;
      $$('[required]', form).forEach((f) => {
        const bad = f.type === 'checkbox' ? !f.checked : !f.value.trim() || (f.type === 'email' && !/^\S+@\S+\.\S+$/.test(f.value));
        (f.closest('.field') || f.closest('.check'))?.classList.toggle('is-invalid', bad);
        if (bad) ok = false;
      });
      if (!ok) { toast('Заполните отмеченные поля'); return; }
      form.classList.add('is-done');
    });
  }

  addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (modal?.classList.contains('is-open')) setModal(false);
    else if (nav?.classList.contains('is-open')) setNav(false);
    else setMega(false);
    closeToc?.();
  });

  /* ---------- Появление при скролле ---------- */
  $$('[data-reveal-group]').forEach((g) => $$('[data-reveal]', g).forEach((el, i) => el.style.setProperty('--order', i)));
  const io = new IntersectionObserver((entries) => entries.forEach((en) => {
    if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
  }), { rootMargin: '0px 0px -12% 0px', threshold: 0.01 });
  $$('[data-reveal], .flow, .feature__media').forEach((el) => io.observe(el));

  /* ---------- Параллакс первого экрана: картинка увеличивается 1 → 1.1 ---------- */
  const heroImg = $('[data-hero-img]');
  const heroBox = heroImg?.closest('.hero, .dhero');
  const onHeroScroll = () => {
    if (!heroImg || reduced) return;
    const h = heroBox.offsetHeight;
    const p = Math.min(Math.max(scrollY / h, 0), 1);
    heroImg.style.transform = `translate3d(0, ${p * h * 0.25}px, 0) scale(${1 + p * 0.1})`;
  };

  /* ---------- Боковая панель на странице направления ---------- */
  const inner = $('.inner-nav');
  const toc = $('.toc');
  const tocBtn = $('[data-toc]');
  var closeToc = () => { toc?.classList.remove('is-open'); tocBtn?.setAttribute('aria-expanded', 'false'); };
  if (inner) {
    tocBtn.addEventListener('click', () => {
      const open = !toc.classList.contains('is-open');
      toc.classList.toggle('is-open', open);
      tocBtn.setAttribute('aria-expanded', open);
    });
    $$('a', toc).forEach((a) => a.addEventListener('click', closeToc));
    document.addEventListener('click', (e) => { if (!inner.contains(e.target)) closeToc(); });
    $('[data-copy]')?.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(location.href); } catch { /* в прототипе без https буфер может быть недоступен */ }
      toast('Ссылка скопирована');
    });
    $$('[data-share]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); toast(`Поделиться в ${a.dataset.share}: подключим на рабочем сайте`); }));
    // Подсветка текущего раздела
    const links = $$('a', toc);
    const sections = links.map((a) => $(a.getAttribute('href'))).filter(Boolean);
    const sio = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (!en.isIntersecting) return;
      links.forEach((a) => a.classList.toggle('is-current', a.getAttribute('href') === `#${en.target.id}`));
    }), { rootMargin: '-40% 0px -55% 0px' });
    sections.forEach((s) => sio.observe(s));
  }
  const footer = $('.footer');
  const onInnerScroll = () => {
    if (!inner) return;
    const past = scrollY > innerHeight * 0.8;
    const nearEnd = footer.getBoundingClientRect().top < innerHeight;
    inner.classList.toggle('is-visible', past && !nearEnd);
    if (!past || nearEnd) closeToc();
  };

  // Метка «Прототип» появляется после первого экрана, чтобы не перекрывать его
  const badge = $('[data-proto-badge]');
  const onBadge = () => badge?.classList.toggle('is-visible', scrollY > innerHeight * 0.7);

  let ticking = false;
  addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => { onHeaderScroll(); onHeroScroll(); onInnerScroll(); onBadge(); ticking = false; });
  }, { passive: true });
  onHeroScroll(); onInnerScroll();

  /* ---------- Слайдер плашки на первом экране ---------- */
  $$('[data-plate]').forEach((plate) => {
    const slides = $$('.plate__slide', plate);
    const cur = $('.plate__count b', plate);
    const bar = $('.plate__progress i', plate);
    const delay = 6000;
    let i = 0, timer;
    const go = (n) => {
      slides[i].classList.remove('is-active');
      slides[i].setAttribute('aria-hidden', 'true');
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('is-active');
      slides[i].removeAttribute('aria-hidden');
      cur.textContent = i + 1;
      restart();
    };
    const restart = () => {
      clearTimeout(timer);
      if (reduced) return;
      bar.classList.remove('is-run'); void bar.offsetWidth; bar.classList.add('is-run');
      timer = setTimeout(() => go(i + 1), delay);
    };
    $('[data-prev]', plate).addEventListener('click', () => go(i - 1));
    $('[data-next]', plate).addEventListener('click', () => go(i + 1));
    plate.addEventListener('mouseenter', () => { clearTimeout(timer); bar.classList.remove('is-run'); });
    plate.addEventListener('mouseleave', restart);
    plate.style.setProperty('--plate-delay', `${delay}ms`);
    restart();
  });

  /* ---------- Карта компетенций: аккордеон по наведению (на тач-экранах по нажатию) ---------- */
  $$('[data-comp]').forEach((comp) => {
    const items = $$('.comp__item', comp);
    const imgs = $$('.comp__img', comp);
    const activate = (n) => items.forEach((it, k) => {
      it.classList.toggle('is-active', k === n);
      $('.comp__head', it).setAttribute('aria-expanded', k === n);
      imgs[k]?.classList.toggle('is-active', k === n);
    });
    items.forEach((it, k) => {
      it.addEventListener('mouseenter', () => { if (finePointer.matches) activate(k); });
      $('.comp__head', it).addEventListener('click', () => activate(k));
    });
  });

  /* ---------- Вкладки ---------- */
  $$('[data-tabs]').forEach((tabs) => {
    const btns = $$('[role="tab"]', tabs);
    const select = (btn) => btns.forEach((b) => {
      const on = b === btn;
      b.setAttribute('aria-selected', on);
      b.tabIndex = on ? 0 : -1;
      $(`#${b.getAttribute('aria-controls')}`).hidden = !on;
    });
    btns.forEach((b, k) => {
      b.addEventListener('click', () => select(b));
      b.addEventListener('keydown', (e) => {
        const d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!d) return;
        const next = btns[(k + d + btns.length) % btns.length];
        select(next); next.focus();
      });
    });
  });

  /* ---------- FAQ ---------- */
  $$('.faq__q').forEach((q) => q.addEventListener('click', () => {
    const item = q.closest('.faq__item');
    const open = !item.classList.contains('is-open');
    item.classList.toggle('is-open', open);
    q.setAttribute('aria-expanded', open);
  }));
})();
