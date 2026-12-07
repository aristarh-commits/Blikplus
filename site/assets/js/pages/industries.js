/* Отрасли: светящаяся матрица «отрасль × направление» — крест подсветки, панель «что обычно нужно», клавиатура */
(() => {
  const B = window.Blik || {};
  const d = document;
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const mx = $('[data-mx]'), src = $('#mx-data');
  if (!mx || !src) return;
  const data = JSON.parse(src.textContent);
  const N = data.dirs.length;
  const cols = $$('.mx__col', mx), rows = $$('.mx__row', mx), cells = $$('.mx__cell', mx);
  const grid = $('.mx__grid', mx), box = $('.mx__in', mx);
  const PH_IND = 'Заглушка: нужен список отраслей', PH_EX = 'Заглушка: пример, заменить реальными данными';
  const ph = (t, title) => `<span class="ph" title="${title}">${t}</span>`;
  const LV = ['', 'редко', 'иногда', 'часто'];
  const url = B.url || ((p) => p + '.html'); // адрес страницы направления: прототип или WordPress

  /* ---------- панель ---------- */
  const renderInd = (r) => {
    const it = data.inds[r];
    const by = (l) => data.dirs.filter((x, c) => it.lv[c] === l);
    return `<p class="mx__kick">Что обычно нужно · ${ph('пример', PH_EX)}</p>
      <h3 class="mx__ttl">${ph(it.name, PH_IND)}</h3>
      <p class="mx__lead">${it.need}</p>
      <p class="mx__sub">Чаще всего</p>
      <ul class="mx__list">${by(3).map((x) => `<li><a href="${url('directions/' + x.slug)}" style="--beam: var(--c${x.g})"><i data-l="3"></i>${x.full}</a></li>`).join('')}</ul>
      <p class="mx__sub">Иногда</p>
      <p class="mx__also">${by(2).map((x) => x.short).join(', ') || '—'}</p>`;
  };
  const renderDir = (c) => {
    const x = data.dirs[c];
    const list = data.inds.map((it) => [it, it.lv[c]]).filter(([, l]) => l >= 2).sort((a, b) => b[1] - a[1]);
    return `<p class="mx__kick">Направление · ${data.groups[x.g]}</p>
      <h3 class="mx__ttl">${x.full}</h3>
      <p class="mx__lead">${x.desc}</p>
      <p class="mx__sub">Где обычно нужно · ${ph('пример', PH_EX)}</p>
      <ul class="mx__list">${list.map(([it, l]) => `<li style="--beam: var(--c${x.g})"><i data-l="${l}"></i>${ph(it.name, PH_IND)}<small>${LV[l]}</small></li>`).join('')}</ul>
      <a class="more" href="${url('directions/' + x.slug)}"><span>О&nbsp;направлении</span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>`;
  };
  let shown = 'r0';
  const show = (t, i) => {
    const key = t + i; if (key === shown) return; shown = key;
    box.innerHTML = t === 'r' ? renderInd(i) : renderDir(i);
    if (!B.reduced) { box.classList.remove('is-swap'); void box.offsetWidth; box.classList.add('is-swap'); }
  };

  /* ---------- крест подсветки ---------- */
  const cross = (r, c) => {
    mx.classList.toggle('is-act', r != null || c != null);
    cells.forEach((el, k) => {
      const rr = Math.floor(k / N), cc = k % N;
      el.classList.toggle('is-xr', rr === r); el.classList.toggle('is-xc', cc === c); el.classList.toggle('is-x', rr === r || cc === c);
    });
    rows.forEach((b, i) => b.classList.toggle('is-x', i === r));
    cols.forEach((b, i) => b.classList.toggle('is-x', i === c));
  };

  /* ---------- выбор (сохраняется) и предпросмотр (наведение) ---------- */
  let sel = { t: 'r', i: 0 };
  const restore = () => { if (sel.t === 'r') cross(sel.i, null); else cross(null, sel.i); show(sel.t, sel.i); };
  const select = (t, i) => {
    sel = { t, i };
    rows.forEach((b, k) => { const on = t === 'r' && k === i; b.setAttribute('aria-pressed', String(on)); });
    cols.forEach((b, k) => { const on = t === 'c' && k === i; b.setAttribute('aria-pressed', String(on)); });
    // «бегающий» tabindex: в каждой группе кнопок один шаг табуляции
    if (t === 'r') rows.forEach((b, k) => { b.tabIndex = k === i ? 0 : -1; });
    else cols.forEach((b, k) => { b.tabIndex = k === i ? 0 : -1; });
    restore();
  };

  rows.forEach((b, i) => {
    b.addEventListener('click', () => select('r', i));
    b.addEventListener('focus', () => select('r', i));
    b.addEventListener('pointerenter', () => { if (B.fine) { cross(i, null); show('r', i); } });
    b.addEventListener('keydown', (e) => {
      const k = { ArrowDown: 1, ArrowUp: -1 }[e.key];
      let to = null;
      if (k) to = rows[(i + k + rows.length) % rows.length];
      else if (e.key === 'Home') to = rows[0]; else if (e.key === 'End') to = rows[rows.length - 1];
      else if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') to = cols.find((x) => x.tabIndex === 0) || cols[0];
      if (to) { e.preventDefault(); to.focus(); }
    });
  });
  cols.forEach((b, i) => {
    b.addEventListener('click', () => select('c', i));
    b.addEventListener('focus', () => select('c', i));
    b.addEventListener('pointerenter', () => { if (B.fine) { cross(null, i); show('c', i); } });
    b.addEventListener('keydown', (e) => {
      const k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      let to = null;
      if (k) to = cols[(i + k + cols.length) % cols.length];
      else if (e.key === 'Home') to = cols[0]; else if (e.key === 'End') to = cols[cols.length - 1];
      else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') to = rows.find((x) => x.tabIndex === 0) || rows[0];
      if (to) { e.preventDefault(); to.focus(); }
    });
  });
  cells.forEach((el, k) => {
    const r = Math.floor(k / N), c = k % N;
    el.addEventListener('pointerenter', () => { if (B.fine) { cross(r, c); show('r', r); } });
    el.addEventListener('click', () => { select('r', r); cross(r, c); });
  });
  grid.addEventListener('pointerleave', restore);

  // после «зажигания» огоньков убираем задержки, чтобы подсветка отзывалась сразу
  const built = () => setTimeout(() => mx.classList.add('is-built'), B.reduced ? 0 : 1600);
  if (mx.classList.contains('on')) built();
  else { const mo = new MutationObserver(() => { if (mx.classList.contains('on')) { mo.disconnect(); built(); } }); mo.observe(mx, { attributes: true, attributeFilter: ['class'] }); }

  select('r', 0);
})();
