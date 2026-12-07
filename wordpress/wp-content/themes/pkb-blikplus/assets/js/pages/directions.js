/* Направления: геометрия призмы и лестницы данных, подсветка групп, фильтр строк, подбор по запросу */
(() => {
  const B = window.Blik || {};
  const d = document;
  const $ = (s, c = d) => c.querySelector(s), $$ = (s, c = d) => [...c.querySelectorAll(s)];
  const NS = 'http://www.w3.org/2000/svg';
  const f = (n) => (+n).toFixed(1);
  const rem = () => parseFloat(getComputedStyle(d.documentElement).fontSize) || 10;
  const lerp = (a, b, t) => [a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t];
  const pts = (arr) => arr.map((p) => f(p[0]) + ',' + f(p[1])).join(' ');
  // положение элемента относительно предка по offset* (без учёта transform — анимации появления не сбивают геометрию)
  const pos = (el, anc) => { let x = 0, y = 0; for (let n = el; n && n !== anc; n = n.offsetParent) { x += n.offsetLeft; y += n.offsetTop; } return [x, y]; };
  const onLayout = (fn) => {
    let t = 0; const run = () => { cancelAnimationFrame(t); t = requestAnimationFrame(fn); };
    run(); addEventListener('resize', run); addEventListener('load', run); d.fonts?.ready.then(run);
    return run;
  };

  /* ---------- состояние подсветки групп ---------- */
  const stage = $('[data-prism]');
  const rowsBox = $('[data-rows]');
  const rows = rowsBox ? $$('.row', rowsBox) : [];
  const chips = $$('.dfilter .chip');
  const rays = $$('.mprism__ray');
  const count = $('.dfilter__count');
  const outs = stage ? $$('.pout', stage) : [];
  const beams = stage ? $$('.pz-beam', stage) : [];
  let sel = null, hover = null, hoverDim = false;

  const apply = () => {
    const g = hover || sel;
    if (stage) {
      stage.classList.toggle('is-hl', !!g);
      beams.forEach((b) => b.classList.toggle('is-hl', b.dataset.g === g));
      outs.forEach((o) => { o.classList.toggle('is-hl', o.dataset.g === g); o.setAttribute('aria-pressed', String(o.dataset.g === sel)); });
    }
    rays.forEach((r) => r.classList.toggle('is-dim', !!g && r.dataset.g !== g));
    if (rowsBox) {
      const dim = !!hover && hoverDim;
      rowsBox.classList.toggle('is-hl', dim);
      rows.forEach((r) => r.classList.toggle('is-hl', dim && r.dataset.g === hover));
    }
  };
  const setHover = (g, dim) => { hover = g; hoverDim = !!dim; apply(); };

  /* ---------- фильтр строк ---------- */
  let ft;
  const filter = (g) => {
    sel = g === 'all' ? null : g;
    chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.f === (sel || 'all'))));
    apply();
    const show = (r) => !sel || r.dataset.g === sel;
    const n = rows.filter(show).length;
    if (count) {
      const chip = chips.find((c) => c.dataset.f === sel);
      count.textContent = sel ? `Показано ${n} из ${rows.length}: ${chip ? chip.textContent.replace(/\d+$/, '').trim() : ''}` : `Показаны все ${rows.length} направлений`;
    }
    clearTimeout(ft);
    rows.forEach((r) => { if (show(r)) r.classList.remove('is-out'); });
    if (B.reduced) { rows.forEach((r) => { r.hidden = !show(r); r.classList.remove('is-out', 'is-in'); }); return; }
    const visible = rows.filter((r) => !r.hidden);
    const first = new Map(visible.map((r) => [r, r.getBoundingClientRect().top]));
    const leaving = visible.filter((r) => !show(r));
    leaving.forEach((r) => r.classList.add('is-out'));
    ft = setTimeout(() => {
      leaving.forEach((r) => { r.hidden = true; r.classList.remove('is-out'); });
      const entering = rows.filter((r) => r.hidden && show(r));
      entering.forEach((r) => { r.hidden = false; r.classList.add('is-in'); });
      rows.filter((r) => !r.hidden && first.has(r)).forEach((r) => {
        const dy = first.get(r) - r.getBoundingClientRect().top;
        if (Math.abs(dy) > 1) { r.style.transition = 'none'; r.style.transform = `translateY(${dy}px)`; }
      });
      requestAnimationFrame(() => requestAnimationFrame(() => {
        rows.forEach((r) => { r.style.transition = ''; r.style.transform = ''; });
        entering.forEach((r, i) => setTimeout(() => r.classList.remove('is-in'), 40 + i * 70));
      }));
    }, leaving.length ? 260 : 0);
  };
  chips.forEach((c) => {
    c.addEventListener('click', () => filter(c.dataset.f));
    if (c.dataset.f !== 'all') {
      c.addEventListener('pointerenter', () => { if (B.fine) setHover(c.dataset.f, true); });
      c.addEventListener('pointerleave', () => setHover(null));
    }
  });
  rows.forEach((r) => {
    r.addEventListener('pointerenter', () => setHover(r.dataset.g, false));
    r.addEventListener('pointerleave', () => setHover(null));
    r.addEventListener('focus', () => setHover(r.dataset.g, false));
    r.addEventListener('blur', () => setHover(null));
  });

  /* ---------- призма ---------- */
  if (stage) {
    const svg = $('.prism__svg', stage), core = $('.prism__core', stage);
    const q = (s) => $(s, svg);
    const dust = q('.pz-dust');
    const seeds = Array.from({ length: 26 }, (_, i) => [((i * 37) % 97) / 97, ((i * 59) % 89) / 89, .12 + ((i * 13) % 7) / 25, (i % 3) + 1]);
    seeds.forEach((s, i) => {
      const c = d.createElementNS(NS, 'circle'); c.setAttribute('class', 'pz-dot'); c.setAttribute('r', s[3] === 3 ? 1.6 : 1);
      c.style.setProperty('--o', s[2].toFixed(2)); c.style.setProperty('--dd', (i * .23).toFixed(2) + 's'); dust.appendChild(c);
    });
    const dots = $$('.pz-dot', dust);

    const layout = () => {
      const W = stage.clientWidth, H = stage.clientHeight, R = rem();
      if (!W || !H) return;
      svg.setAttribute('viewBox', `0 0 ${f(W)} ${f(H)}`);
      const [x0, y0] = pos(core, stage), w = core.offsetWidth, h = core.offsetHeight;
      const vert = matchMedia('(max-width: 640px)').matches;
      let tri, E, X, S0;
      if (!vert) {
        const A = [x0 + w / 2, y0], L = [x0, y0 + h], Rr = [x0 + w, y0 + h];
        tri = [A, Rr, L];
        E = lerp(A, L, .58);
        X = [.42, .5, .58, .66].map((t) => lerp(A, Rr, t));
        S0 = [-stage.getBoundingClientRect().left, E[1]];
      } else {
        const TL = [x0, y0], TR = [x0 + w, y0], A = [x0 + w / 2, y0 + h];
        tri = [TL, TR, A];
        E = lerp(TL, TR, .56);
        X = [.74, .63, .52, .41].map((t) => lerp(TL, A, t));
        S0 = [E[0], -2 * R];
      }
      // исходный луч
      const g = $('#pz-src', svg);
      g.setAttribute('x1', f(S0[0])); g.setAttribute('y1', f(S0[1])); g.setAttribute('x2', f(E[0])); g.setAttribute('y2', f(E[1]));
      const sd = `M${f(S0[0])} ${f(S0[1])}L${f(E[0])} ${f(E[1])}`;
      $$('.pz-src path', svg).forEach((p) => p.setAttribute('d', sd));
      // призма
      const tp = pts(tri);
      ['.pz-halo', '.pz-body', '.pz-clipshape'].forEach((s) => q(s).setAttribute('points', tp));
      q('.pz-edge').setAttribute('d', `M${tp.replace(/ /g, 'L')}Z`);
      const G = [(tri[0][0] + tri[1][0] + tri[2][0]) / 3, (tri[0][1] + tri[1][1] + tri[2][1]) / 3 + (vert ? -h * .08 : h * .08)];
      q('.pz-facet').setAttribute('d', tri.map((p) => `M${f(p[0])} ${f(p[1])}L${f(G[0])} ${f(G[1])}`).join(''));
      q('.pz-fan').setAttribute('points', pts([E, X[0], X[3]]));
      const fan = $('#pz-fan', svg);
      if (vert) { fan.setAttribute('x1', 1); fan.setAttribute('y1', 1); fan.setAttribute('x2', 0); fan.setAttribute('y2', 0); }
      else { fan.setAttribute('x1', 0); fan.setAttribute('y1', 0); fan.setAttribute('x2', 0); fan.setAttribute('y2', 1); }
      q('.pz-spark-at').setAttribute('transform', `translate(${f(E[0])} ${f(E[1])}) scale(${(R * 2.2 / 24).toFixed(3)})`);
      const gl = q('.pz-glint'), gw = w * .32;
      gl.setAttribute('x', f(x0 - gw)); gl.setAttribute('y', f(y0)); gl.setAttribute('width', f(gw)); gl.setAttribute('height', f(h));
      gl.style.setProperty('--gw', f(w + gw * 2) + 'px');
      // лучи к группам
      beams.forEach((b, i) => {
        const o = outs[i]; if (!o) return;
        const [ox, oy] = pos(o, stage), T = [ox, oy + o.offsetHeight / 2], P = X[i];
        let dd;
        if (!vert) {
          dd = `M${f(P[0])} ${f(P[1])}L${f(T[0])} ${f(T[1])}`;
          const s = Math.min(o.offsetHeight * .22, 2 * R);
          $('.pz-wedge', b).setAttribute('points', pts([[P[0], P[1] - 1.5], [T[0], T[1] - s], [T[0], T[1] + s], [P[0], P[1] + 1.5]]));
        } else {
          const rx = T[0] - (1.6 + i * 1.5) * R, top = y0 + h + 2.6 * R, r = .9 * R;
          dd = `M${f(P[0])} ${f(P[1])}C${f(P[0])} ${f(P[1] + 2 * R)} ${f(rx)} ${f(top - 2.4 * R)} ${f(rx)} ${f(top)}V${f(T[1] - r)}Q${f(rx)} ${f(T[1])} ${f(rx + r)} ${f(T[1])}H${f(T[0])}`;
          $('.pz-wedge', b).setAttribute('points', '');
        }
        $$('path', b).forEach((p) => p.setAttribute('d', dd));
      });
      // пыль
      dots.forEach((c, i) => { c.setAttribute('cx', f(seeds[i][0] * W)); c.setAttribute('cy', f(seeds[i][1] * H)); });
    };
    onLayout(layout);

    outs.forEach((o) => {
      o.addEventListener('pointerenter', () => setHover(o.dataset.g, true));
      o.addEventListener('pointerleave', () => setHover(null));
      o.addEventListener('focus', () => setHover(o.dataset.g, true));
      o.addEventListener('blur', () => setHover(null));
      o.addEventListener('click', () => {
        const g = o.dataset.g;
        if (sel === g) { filter('all'); return; }
        filter(g);
        const list = $('#list');
        if (list) setTimeout(() => list.scrollIntoView({ behavior: B.reduced ? 'auto' : 'smooth', block: 'start' }), 120);
      });
    });
  }

  /* ---------- лестница данных ---------- */
  const flow = $('[data-flow]');
  if (flow) {
    const svg = $('.flow__svg', flow), steps = $$('.fstep', flow), dots = steps.map((s) => $('.fstep__dot', s));
    const label = $('.flow__cmdlabel', flow);
    const layout = () => {
      const W = flow.clientWidth, H = flow.clientHeight, R = rem();
      if (!W || !H) return;
      svg.setAttribute('viewBox', `0 0 ${f(W)} ${f(H)}`);
      const P = dots.map((el) => { const [x, y] = pos(el, flow); return [x + el.offsetWidth / 2, y + el.offsetHeight / 2]; });
      const stacked = matchMedia('(max-width: 1023px)').matches;
      let dd = `M${f(P[0][0])} ${f(P[0][1])}`;
      if (!stacked) {
        const colW = steps[0].offsetWidth;
        for (let i = 1; i < P.length; i++) dd += `H${f(P[i][0])}V${f(P[i][1])}`;
        dd += `H${f(P[P.length - 1][0] + colW)}`;
        const k = 4.2 * R, a = [P[P.length - 1][0] + colW / 2, P[P.length - 1][1] - k], b = [P[0][0] + colW / 2, P[0][1] - k];
        const cd = `M${f(a[0])} ${f(a[1])}L${f(b[0])} ${f(b[1])}`;
        $('.flow__cmd', svg).setAttribute('d', cd); $('.flow__cmdpulse', svg).setAttribute('d', cd);
        if (label) {
          const ang = Math.atan2(a[1] - b[1], a[0] - b[0]) * 180 / Math.PI;
          const m = lerp(b, a, .5 / (P.length - 1) + .02);
          label.style.left = f(m[0]) + 'px'; label.style.top = f(m[1]) + 'px';
          label.style.transform = `translate(-50%, -50%) rotate(${ang.toFixed(2)}deg) translateY(-1.5rem)`;
        }
      } else {
        dd += `V${f(P[P.length - 1][1])}`;
      }
      $$('.flow__glow, .flow__line, .flow__pulse', svg).forEach((p) => p.setAttribute('d', dd));
    };
    onLayout(layout);
  }

  /* ---------- подбор по запросу: вертикальные вкладки ---------- */
  $$('[data-pick]').forEach((p) => {
    const tabs = $$('[role=tab]', p);
    const pick = (t, focus) => {
      tabs.forEach((x) => {
        const on = x === t; x.setAttribute('aria-selected', String(on)); x.tabIndex = on ? 0 : -1;
        const panel = d.getElementById(x.getAttribute('aria-controls')); if (panel) panel.hidden = !on;
      });
      if (focus) t.focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => pick(t));
      t.addEventListener('keydown', (e) => {
        const n = tabs.length, k = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
        let to = null;
        if (k) to = tabs[(i + k + n) % n]; else if (e.key === 'Home') to = tabs[0]; else if (e.key === 'End') to = tabs[n - 1];
        if (to) { e.preventDefault(); pick(to, true); }
      });
    });
  });
})();
