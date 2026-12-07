/* Искусственный интеллект: сцена «ответ сверяем с документом, прогноз — с фактом».
   Вкладка 1 — ассистент печатает ответ, каждое утверждение подсвечивает свою цитату в документе.
   Вкладка 2 — прогноз против факта по неделям, выход из коридора подсвечен. Все данные — пример. */
(() => {
  const B = window.Blik || {};
  const NB = ' ';
  const wait = (ms) => new Promise((r) => setTimeout(r, ms));

  /* ================= вкладка 1: ответ ↔ документ ================= */
  const qa = document.querySelector('[data-qa]');
  if (qa) {
    const QA = [
      { q: `Как часто менять фильтр на${NB}линии${NB}2?`, a: [[`Фильтр меняют `], [`каждые 500${NB}моточасов`, '2.4'], [` и${NB}раньше срока, `], [`если перепад давления на${NB}фильтре выше 0,8${NB}бар`, '2.5'], ['.']] },
      { q: 'Кто разрешает менять рецептуру?', a: [[`Изменение рецептуры `], [`согласует главный технолог`, '3.2'], [`. Новая рецептура действует `], [`после внесения в${NB}MES и${NB}записи в${NB}журнале смены`, '3.3'], ['.']] },
      { q: `Какой срок гарантии на${NB}насос?`, a: [[`В${NB}загруженных документах ответа нет. Без источника не${NB}отвечаем: добавьте договор поставки, и${NB}ассистент найдёт срок там.`]], none: true },
    ];
    const chips = [...qa.querySelectorAll('[data-q]')];
    const ask = qa.querySelector('[data-qa-ask]'), ans = qa.querySelector('[data-qa-ans]'), st = qa.querySelector('[data-qa-st]');
    const doc = qa.querySelector('.qa__doc'), chat = qa.querySelector('.qa__chat'), svg = qa.querySelector('.qa__wires');
    const paras = Object.fromEntries([...qa.querySelectorAll('[data-p]')].map((li) => [li.dataset.p, li]));
    let run = 0, links = [], cur = 0, touched = false, cycle = 0, started = false;

    const wires = (animLast) => {
      const r = qa.getBoundingClientRect();
      if (!r.width || getComputedStyle(svg).display === 'none') { svg.innerHTML = ''; return; }
      svg.setAttribute('viewBox', `0 0 ${r.width.toFixed(1)} ${r.height.toFixed(1)}`);
      const cr = chat.getBoundingClientRect(), dr = doc.getBoundingClientRect();
      let html = '';
      links.forEach(([m, li], k) => {
        const mr = m.getBoundingClientRect(), lr = li.getBoundingClientRect();
        const x1 = cr.right - r.left - 10, y1 = mr.top + mr.height / 2 - r.top;
        const x2 = dr.left - r.left + 10, y2 = lr.top + lr.height / 2 - r.top;
        const mx = (x1 + x2) / 2;
        const d = `M${x1.toFixed(1)} ${y1.toFixed(1)}C${mx.toFixed(1)} ${y1.toFixed(1)} ${mx.toFixed(1)} ${y2.toFixed(1)} ${x2.toFixed(1)} ${y2.toFixed(1)}`;
        const fresh = animLast && k === links.length - 1 && !B.reduced;
        html += `<path class="qa__w${fresh ? '' : ' is-in'}" pathLength="1" d="${d}"/><path class="pulse qa__p" pathLength="100" d="${d}" style="--d:${(k * .7).toFixed(1)}s"/>`;
        html += `<circle class="qa__end" cx="${x1.toFixed(1)}" cy="${y1.toFixed(1)}" r="3"/><circle class="qa__end" cx="${x2.toFixed(1)}" cy="${y2.toFixed(1)}" r="3"/>`;
      });
      svg.innerHTML = html;
      if (animLast) requestAnimationFrame(() => requestAnimationFrame(() => svg.querySelectorAll('.qa__w').forEach((p) => p.classList.add('is-in'))));
    };

    const play = async (i) => {
      const id = ++run, item = QA[i];
      cur = i; clearTimeout(cycle);
      chips.forEach((c, k) => c.setAttribute('aria-pressed', k === i));
      links = []; wires(false);
      Object.values(paras).forEach((li) => li.classList.remove('is-hit'));
      qa.classList.remove('has-hit');
      st.classList.remove('is-on', 'is-none'); st.innerHTML = '';
      ask.textContent = item.q;
      ans.setAttribute('aria-busy', 'true');
      ans.innerHTML = '<span class="wait">Ищу в&nbsp;документах</span>';
      doc.style.setProperty('--sh', doc.offsetHeight + 'px');
      doc.classList.remove('is-scan'); void doc.offsetWidth; doc.classList.add('is-scan');
      if (!B.reduced) { await wait(1000); if (id !== run) return; }
      ans.innerHTML = '';
      const caret = document.createElement('span'); caret.className = 'qa__caret';
      for (const [text, ref] of item.a) {
        if (id !== run) return;
        const span = document.createElement('span');
        if (ref) { span.className = 'qa__f'; paras[ref].classList.add('is-hit'); qa.classList.add('has-hit'); }
        ans.append(span, caret);
        if (B.reduced) span.textContent = text;
        else for (let k = 1; k <= text.length; k++) { span.textContent = text.slice(0, k); await wait(text[k - 1] === ' ' ? 12 : 24); if (id !== run) return; }
        if (ref) {
          span.classList.add('is-done');
          const m = document.createElement('span'); m.className = 'qa__m'; m.textContent = `п.${NB}${ref}`;
          span.after(' ', m); m.after(caret);
          links.push([m, paras[ref]]); wires(true);
        }
      }
      caret.remove();
      ans.setAttribute('aria-busy', 'false');
      const refs = item.a.filter((s) => s[1]).map((s) => s[1]);
      st.classList.toggle('is-none', !!item.none);
      st.innerHTML = item.none
        ? `<span class="ico" aria-hidden="true" style="text-align:center;font:400 1.8rem/1.4rem var(--display)">∅</span><span><b>Источник не${NB}найден</b>Ассистент не${NB}придумывает ответ, если его нет в${NB}документах.</span>`
        : `<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><span><b>Ответ сверен с${NB}документом</b>${refs.length} утверждения${NB}— ${refs.length} цитаты: п.${NB}${refs.join(` и${NB}п.${NB}`)}.</span>`;
      st.classList.add('is-on');
      if (!touched && !B.reduced) cycle = setTimeout(() => { if (!touched && inView) play((cur + 1) % QA.length); }, 5200);
    };

    chips.forEach((c, k) => c.addEventListener('click', () => { touched = true; play(k); }));
    let rt = 0;
    const redraw = () => { cancelAnimationFrame(rt); rt = requestAnimationFrame(() => wires(false)); };
    if ('ResizeObserver' in window) new ResizeObserver(redraw).observe(qa); else addEventListener('resize', redraw);
    document.fonts?.ready.then(redraw);
    let inView = false;
    new IntersectionObserver(([e]) => {
      inView = e.isIntersecting;
      if (inView && !started) { started = true; play(0); }
    }, { threshold: .35 }).observe(qa);
    // вкладка снова видна — пересчитать провода
    document.querySelectorAll('.aiscene [role="tab"]').forEach((t) => t.addEventListener('click', () => setTimeout(redraw, 30)));
  }

  /* ================= вкладка 2: прогноз ↔ факт ================= */
  const fc = document.querySelector('[data-fc]');
  if (fc) {
    const F = [100, 104, 108, 103, 110, 115, 118, 116, 122, 125, 121, 128];
    const A = [98, 106, 105, 104, 113, 112, 121, 118, 100, 123, 124, 126];
    const TOL = .08, N = F.length, VMAX = 140, VMIN = 80;
    const X = (w) => ((w - .5) / N) * 1200;           // неделя 1…12 → viewBox
    const Y = (v) => ((VMAX - v) / (VMAX - VMIN)) * 100;
    const line = (arr) => 'M' + arr.map((v, k) => `${X(k + 1).toFixed(1)} ${Y(v).toFixed(2)}`).join('L');
    const $ = (s) => fc.querySelector(s);
    $('.fc__fl').setAttribute('d', line(F));
    $('.fc__fa').setAttribute('d', line(A));
    $('.fc__band').setAttribute('d', line(F.map((v) => v * (1 + TOL))) + 'L' + F.map((v, k) => [k, v]).reverse().map(([k, v]) => `${X(k + 1).toFixed(1)} ${Y(v * (1 - TOL)).toFixed(2)}`).join('L') + 'Z');
    $('.fc__x').innerHTML = F.map((_, k) => `<span>${k + 1}</span>`).join('');
    const xs = [...$('.fc__x').children];
    const area = $('.fc__area'), clip = $('.fc__clip'), dot = $('.fc__dot'), cur = $('.fc__cur'), flag = $('.fc__flag');
    const range = $('[data-fc-range]'), out = $('[data-fc-out]'), btn = $('[data-fc-play]');
    const o = { wk: $('[data-fc-wk]'), f: $('[data-fc-f]'), a: $('[data-fc-a]'), d: $('[data-fc-d]'), st: $('[data-fc-st]'), dev: $('.fc__dev') };
    const dev = (k) => (A[k] - F[k]) / F[k];
    const bad = F.findIndex((_, k) => Math.abs(dev(k)) > TOL);
    const pct = (v) => (v > 0 ? '+' : v < 0 ? '−' : '') + Math.abs(v * 100).toFixed(1).replace('.', ',') + NB + '%';
    flag.dataset.t = pct(dev(bad));
    let w = N;

    const place = () => {
      const W = area.clientWidth, H = area.clientHeight; if (!W) return;
      const k = w - 1, px = (X(w) / 1200) * W, py = (Y(A[k]) / 100) * H;
      dot.style.setProperty('--px', px + 'px'); dot.style.setProperty('--py', py + 'px');
      cur.style.setProperty('--px', px + 'px');
      flag.style.setProperty('--fx', (X(bad + 1) / 1200) * W + 'px'); flag.style.setProperty('--fy', (Y(A[bad]) / 100) * H + 'px');
    };
    const set = (n) => {
      w = Math.max(1, Math.min(N, n)); const k = w - 1, d = dev(k), off = Math.abs(d) > TOL;
      range.value = w; out.textContent = w; range.style.setProperty('--fill', ((w - 1) / (N - 1)) * 100 + '%');
      clip.style.width = (X(w) + 1).toFixed(1) + 'px';
      xs.forEach((s, i) => s.classList.toggle('is-on', i === k));
      flag.classList.toggle('is-on', w > bad);
      dot.classList.toggle('is-warn', off);
      o.wk.textContent = `Неделя ${w}`; o.f.textContent = F[k]; o.a.textContent = A[k]; o.d.textContent = pct(d);
      o.dev.classList.toggle('is-warn', off);
      o.st.classList.toggle('is-warn', off);
      o.st.innerHTML = off
        ? `<span class="wi" aria-hidden="true">≠</span><span><b>Вне коридора</b>На${NB}линии был простой (пример). Неделю отмечаем, чтобы не${NB}учить модель на${NB}сбое, и${NB}разбираем причину с${NB}мастером.</span>`
        : `<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><span><b>В${NB}коридоре</b>Факт подтвердил прогноз, отклонение в${NB}пределах ±8${NB}%.</span>`;
      place();
    };
    let playing = 0;
    const stop = () => { clearInterval(playing); playing = 0; btn.disabled = false; };
    const playAll = () => {
      if (B.reduced) { set(N); return; }
      stop(); btn.disabled = true; set(1);
      playing = setInterval(() => { if (w >= N) stop(); else set(w + 1); }, 520);
    };
    range.addEventListener('input', () => { stop(); set(+range.value); });
    btn.addEventListener('click', playAll);
    set(N);
    let shown = false;
    const onShow = () => { place(); if (!shown) { shown = true; playAll(); } };
    // вкладка скрыта, пока её не выбрали: размеры появляются только после показа
    new MutationObserver(() => { if (!fc.hidden) requestAnimationFrame(onShow); }).observe(fc, { attributes: true, attributeFilter: ['hidden'] });
    if ('ResizeObserver' in window) new ResizeObserver(place).observe(area); else addEventListener('resize', place);
  }
})();
