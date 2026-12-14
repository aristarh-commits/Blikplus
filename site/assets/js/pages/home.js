/* Главная: переход логотипа «БЛИК+ → ПКБ БЛИК+», наклон и блик за курсором, уход первого экрана при прокрутке, спектр */
(() => {
  const B = window.Blik || {};
  const hero = document.querySelector('.hero');
  const logo = document.querySelector('[data-hlogo]');
  if (hero && logo) {
    const svg = logo.querySelector('.hlogo__svg');
    const tilt = logo.querySelector('.hlogo__tilt');
    const spec = logo.querySelector('.hl-spec');
    const replay = logo.querySelector('[data-hlogo-replay]');
    const q = (s) => svg.querySelector(s), qa = (s) => [...svg.querySelectorAll(s)];

    /* ---------- математика кадра ---------- */
    const clamp = (v) => Math.min(1, Math.max(0, v));
    const seg = (t, a, b) => clamp((t - a) / (b - a));
    const eIO = (x) => (x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2);
    const eOut = (x) => 1 - Math.pow(1 - x, 3);
    const eIn = (x) => x * x * x;
    const eBack = (x) => { const c = 1.70158; return 1 + (c + 1) * Math.pow(x - 1, 3) + c * Math.pow(x - 1, 2); };
    const mix = (a, b, t) => a + (b - a) * t;
    const rgb = (c1, c2, t) => `rgb(${c1.map((v, i) => Math.round(mix(v, c2[i], t))).join(' ')})`;

    /* ---------- геометрия: старая лента и новая дорожка в одних координатах ---------- */
    const C = [320, 237];                                           // общий центр знаков
    const OLD = (x, y) => [205.6 + .42 * x, 74.1 + .42 * y];                  // как у группы .ho (пиксели рендера лент)
    const NEW = (x, y, r) => (r ? [120 + 4 * (100 - x), 37 + 4 * (100 - y)] : [120 + 4 * x, 37 + 4 * y]); // как у .hn
    const N = 160;
    const fromPath = (el, a, b) => {
      const L = el.getTotalLength();
      return Array.from({ length: N }, (_, i) => { const p = el.getPointAtLength(L * (a + (b - a) * i / (N - 1))); return OLD(p.x, p.y); });
    };
    // равномерно по длине ломаной; вершины попадают в выборку точно, чтобы изгибы под 45° остались острыми
    const fromPoly = (pts) => {
      const segs = []; let L = 0;
      for (let i = 1; i < pts.length; i++) { const l = Math.hypot(pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]); segs.push([L, l]); L += l; }
      const out = Array.from({ length: N }, (_, i) => {
        const d = L * i / (N - 1); let k = 0; while (k < segs.length - 1 && d > segs[k][0] + segs[k][1]) k++;
        const f = Math.min(1, (d - segs[k][0]) / segs[k][1]); const a = pts[k], b = pts[k + 1];
        return [mix(a[0], b[0], f), mix(a[1], b[1], f)];
      });
      segs.forEach(([d]) => { const i = Math.round(d / L * (N - 1)); if (i > 0 && i < N - 1) { const k = segs.findIndex((s) => s[0] === d); out[i] = pts[k].slice(); } });
      return out;
    };
    const traceO = (r) => fromPoly([[19, 51.2], [19, 36.8], [36.8, 19], [72, 19]].map(([x, y]) => NEW(x, y, r)));
    const traceI = (r) => fromPoly([[29.8, 63.4], [29.8, 41.27], [41.27, 29.8], [52, 29.8]].map(([x, y]) => NEW(x, y, r)));
    // сдвиг нити поперёк ленты: d > 0 — к центру знака
    const offset = (pts, d) => pts.map((p, i) => {
      const a = pts[Math.max(0, i - 1)], b = pts[Math.min(pts.length - 1, i + 1)];
      let nx = -(b[1] - a[1]), ny = b[0] - a[0]; const l = Math.hypot(nx, ny) || 1; nx /= l; ny /= l;
      if (nx * (C[0] - p[0]) + ny * (C[1] - p[1]) < 0) { nx = -nx; ny = -ny; }
      return [p[0] + nx * d, p[1] + ny * d];
    });
    // все нити поворачиваются вокруг центра как одно целое (угол наилучшего совмещения старой формы с новой)
    // и по пути перетекают в дорожки: форма не перекручивается
    let lines = null, TH = 0;
    const build = () => {
      const [clG, clD] = qa('.ho-cl');
      // лента расслаивается на две нити: внешняя станет дорожкой со стрелкой, внутренняя — короткой дорожкой;
      // хвост ленты становится остриём дорожки, а прежнее остриё — площадкой: так формы совпадают лучше всего
      // и знак поворачивается по часовой стрелке, в ту же сторону, куда идут его новые стрелки
      lines = [
        { src: offset(fromPath(clG, 1, 0), -5), dst: traceO(false), w: [17, 24.8], c: 'g' },
        { src: offset(fromPath(clG, .95, .22), 9), dst: traceI(false), w: [9, 17.6], c: 'g' },
        { src: offset(fromPath(clD, 1, 0), -5), dst: traceO(true), w: [17, 24.8], c: 'w' },
        { src: offset(fromPath(clD, .95, .22), 9), dst: traceI(true), w: [9, 17.6], c: 'w' },
      ];
      let sn = 0, cs = 0;
      lines.forEach((l) => l.src.forEach((p, i) => {
        const x = p[0] - C[0], y = p[1] - C[1], u = l.dst[i][0] - C[0], v = l.dst[i][1] - C[1];
        sn += x * v - y * u; cs += x * u + y * v;
      }));
      TH = Math.atan2(sn, cs);
    };
    const shape = (l, pg) => {
      const s = .16, out = [];
      for (let i = 0; i < N; i++) {
        const u = i / (N - 1);                                   // 0 — хвост/площадка, 1 — остриё
        const e = eIO(clamp((pg - s * (1 - u)) / (1 - s)));     // остриё чуть впереди, хвост догоняет
        const a = TH * eIO(pg), ca = Math.cos(a), sa = Math.sin(a);
        const x = l.src[i][0] - C[0], y = l.src[i][1] - C[1];
        const rx = C[0] + x * ca - y * sa, ry = C[1] + x * sa + y * ca;
        const k = 1 + .06 * Math.sin(Math.PI * pg);             // знак слегка «вдыхает» в полёте
        const px = C[0] + (mix(rx, l.dst[i][0], e) - C[0]) * k, py = C[1] + (mix(ry, l.dst[i][1], e) - C[1]) * k;
        out.push((i ? 'L' : 'M') + px.toFixed(1) + ' ' + py.toFixed(1));
      }
      return out.join('');
    };

    /* ---------- элементы ---------- */
    const el = {
      ho: q('.ho'), hoRib: qa('.ho-rib'), hoHalo: qa('.ho-halo'), hoLine: qa('.ho-line'), hoSpark: qa('.ho-spark'), hoGlint: qa('.ho-glint'),
      hoHot: qa('.ho-hot'), heads: qa('.ho-head'), revs: qa('.rev'), hm: q('.hm'), hmHalo: q('.hm__halo'), hmCore: qa('.hm__core path'), hmGlow: qa('.hm__halo path'),
      hn: q('.hn'), hnHalo: q('.hn-halo'), hnPlus: q('.hn-plus'), pings: qa('.hn-ping circle'), hnGlint: q('.hn-glint'), star: q('.hx-spark'),
      old: q('.hw-old'), oldL: qa('.hw-old .hw-L, .hw-old .hw-plus'), nw: q('.hw-new'), blik: q('.hw-blik'), pkb: qa('.hw-pkb .hw-l'),
    };
    const touched = new Set();
    const css = (e, k, v) => { e.style[k] = v; touched.add(e); };
    const att = (e, k, v) => { e.setAttribute(k, v); touched.add(e); };
    // нити рождаются из раскалённого металла: начинают почти белыми, затем остывают до цветов нового знака
    const G0 = [214, 250, 176], GL = [236, 255, 214], G1 = [131, 200, 93];
    const W0 = [228, 232, 230], WL = [255, 255, 255], W1 = [243, 246, 238];
    const END = 6.4;

    /* Кадр перехода в момент t (секунды):
       0–1.5   свет обводит контуры металлических лент «БЛИК+»;
       0.2–1.95 металл проявляется вдоль каждой ленты за огоньком, 1.95–2.9 по нему проходит блик;
       2.5–3.35 металл раскаляется добела и гаснет — остаются нити света;
       2.9–5   нити перестраиваются в дорожки платы;
       4.3–5.3 искра в центре становится плюсом, на площадках вспыхивает контакт;
       4.9–6   «БЛИК+» опускается, сверху встаёт «ПКБ» — логотип ПКБ БЛИК+ */
    const render = (t) => {
      // I. прежний знак: металлические ленты
      css(el.ho, 'opacity', String(1 - seg(t, 3.3, 3.5)));
      // металл проявляется вдоль оси ленты (зелёная первой), фронт ведёт огонёк
      el.revs.forEach((r, i) => {
        const L = r.blikLen || (r.blikLen = r.getTotalLength());
        const f = eIO(seg(t, .05 + i * .25, 1.75 + i * .25));
        css(r, 'strokeDasharray', `${L.toFixed(1)} ${L.toFixed(1)}`);
        css(r, 'strokeDashoffset', (L * (1 - f)).toFixed(1));
        // огонёк виден, только пока фронт идёт по самой ленте (полоса маски длиннее ленты с обоих концов)
        const d = L * f, e0 = +r.dataset.e0, e1 = +r.dataset.e1;
        const vis = clamp((d - e0 + 30) / 70) * clamp((L - e1 - d + 10) / 50);
        const h = el.heads[i], pt = r.getPointAtLength(d);
        att(h, 'transform', `translate(${pt.x.toFixed(1)} ${pt.y.toFixed(1)}) scale(${(.8 + .3 * vis).toFixed(3)})`);
        css(h, 'opacity', vis.toFixed(3));
      });
      const hot = eIO(seg(t, 2.5, 3));                           // металл раскаляется добела
      const fillOut = 1 - eIO(seg(t, 2.95, 3.35));
      el.hoRib.forEach((f) => css(f, 'opacity', String(fillOut)));
      el.hoHot.forEach((h) => css(h, 'opacity', String(.92 * hot)));
      const amb = eOut(seg(t, .9, 2));
      css(el.hoHalo[0], 'opacity', String((.42 * amb + .4 * hot) * fillOut));
      css(el.hoHalo[1], 'opacity', String((.14 * amb + .34 * hot) * fillOut));
      el.hoLine.forEach((l) => {
        css(l, 'strokeDashoffset', String(1 - eIO(seg(t, 0, 1.5))));
        css(l, 'opacity', String(1 - eIO(seg(t, 1.45, 2.3))));
      });
      el.hoSpark.forEach((sp, i) => {
        const k = seg(t, 1.55 + i * .2, 2.2 + i * .2);
        css(sp, 'opacity', String(eOut(k) * (1 - seg(t, 2.9, 3.1))));
        css(sp, 'transform', `scale(${Math.max(0, eBack(k)).toFixed(3)}) rotate(${(-120 * (1 - k)).toFixed(1)}deg)`);
      });
      // блик по металлу: широкая мягкая полоса слева направо, по тёмной ленте чуть позже
      el.hoGlint.forEach((g, i) => {
        const gk = seg(t, 1.95 + i * .12, 2.85 + i * .12);
        css(g, 'opacity', gk > 0 && gk < 1 ? '1' : '0');
        css(g, 'transform', `translateX(${(1480 * eIO(gk)).toFixed(1)}px) skewX(-20deg)`);
      });

      // название: сначала «БЛИК+» в прежнем серебре, потом белое и зелёный плюс
      el.oldL.forEach((l, i) => {
        const k = eOut(seg(t, 1 + i * .08, 1.7 + i * .08));
        css(l, 'opacity', String(k)); css(l, 'transform', `translateY(${(12 * (1 - k)).toFixed(2)}px)`);
      });
      const rc = eIO(seg(t, 5, 5.6));
      css(el.old, 'opacity', String(1 - rc)); css(el.nw, 'opacity', String(rc));
      css(el.blik, 'transform', `translateY(${(-24.8 * (1 - eIO(seg(t, 4.9, 5.75)))).toFixed(2)}px)`);
      el.pkb.forEach((l, i) => {
        const k = eOut(seg(t, 5.15 + i * .09, 5.8 + i * .09));
        css(l, 'opacity', String(k)); css(l, 'transform', `translateY(${(-10 * (1 - k)).toFixed(2)}px)`);
      });

      // II. ленты света
      const on = t > 2.85 && t < 5.4;
      css(el.hm, 'opacity', on ? '1' : '0');
      if (on) {
        const pg = seg(t, 3.15, 4.95), lit = Math.sin(Math.PI * Math.min(1, pg * 1.1));
        const core = eOut(seg(t, 2.9, 3.25)) * (1 - seg(t, 5.0, 5.35));
        lines.forEach((l, i) => {
          const d = shape(l, pg), w = mix(l.w[0], l.w[1], eIO(pg)) * (1 - .5 * Math.sin(Math.PI * pg)); // в полёте нить тоньше
          const [c0, cl, c1] = l.c === 'g' ? [G0, GL, G1] : [W0, WL, W1];
          const col = pg < .5 ? rgb(c0, cl, eOut(pg * 2)) : rgb(cl, c1, eIn((pg - .5) * 2));
          att(el.hmCore[i], 'd', d); att(el.hmCore[i], 'stroke', col); att(el.hmCore[i], 'stroke-width', w.toFixed(1)); css(el.hmCore[i], 'opacity', String(core));
          att(el.hmGlow[i], 'd', d); att(el.hmGlow[i], 'stroke', col); att(el.hmGlow[i], 'stroke-width', (w + 14).toFixed(1));
        });
        css(el.hmHalo, 'opacity', String(.85 * lit * core));
      }

      // III. новый знак
      css(el.hn, 'opacity', String(eIO(seg(t, 4.8, 5.15))));
      css(el.hnHalo, 'opacity', String(.3 * eOut(seg(t, 4.9, 5.9))));
      const s1 = seg(t, 4.3, 4.8), s2 = seg(t, 4.85, 5.25);
      css(el.star, 'opacity', String(eOut(s1) * (1 - s2)));
      css(el.star, 'transform', `scale(${(Math.max(0, eBack(s1)) * (1 - .6 * s2)).toFixed(3)}) rotate(${(-90 + 90 * s1 + 45 * s2).toFixed(1)}deg)`);
      const pk = seg(t, 4.85, 5.3);
      css(el.hnPlus, 'opacity', String(eOut(pk)));
      css(el.hnPlus, 'transform', `rotate(${(-90 * (1 - eOut(pk))).toFixed(1)}deg) scale(${(.4 + .6 * Math.max(0, eBack(pk))).toFixed(3)})`);
      el.pings.forEach((c, j) => {
        const k = seg(t, 4.95 + j * .06, 5.5 + j * .06);
        css(c, 'opacity', String(k > 0 && k < 1 ? 1 - eOut(k) : 0)); css(c, 'transform', `scale(${(1 + .95 * eOut(k)).toFixed(3)})`);
      });
      const nk = seg(t, 5.55, 6.25);
      css(el.hnGlint, 'opacity', nk > 0 && nk < 1 ? '1' : '0');
      css(el.hnGlint, 'transform', `translateX(${(540 * eIO(nk)).toFixed(1)}px) skewX(-20deg)`);
      logo.style.setProperty('--glow', String(.35 + .65 * eOut(seg(t, 1, 2.4))));
    };

    let raf = 0, t0 = 0;
    const finish = () => {
      cancelAnimationFrame(raf); raf = 0;
      touched.forEach((e) => e.removeAttribute('style')); touched.clear();
      el.hmCore.concat(el.hmGlow).forEach((p) => p.removeAttribute('d'));
      logo.style.removeProperty('--glow');
      logo.classList.remove('is-playing'); logo.classList.add('is-idle');
      if (replay) replay.hidden = false;
    };
    const play = () => {
      if (!lines) build();
      cancelAnimationFrame(raf);
      logo.classList.remove('is-idle'); logo.classList.add('is-playing');
      t0 = performance.now();
      const tick = (now) => { const t = (now - t0) / 1000; if (t >= END) return finish(); render(t); raf = requestAnimationFrame(tick); };
      render(0); raf = requestAnimationFrame(tick);
    };
    // для проверки раскадровки: window.__hlogo.at(3.6) показывает кадр в момент 3,6 с
    window.__hlogo = { at: (t) => { if (!lines) build(); cancelAnimationFrame(raf); logo.classList.add('is-playing'); render(t); }, play, finish };

    if (B.reduced) finish();
    else {
      // переход играем, только если логотип виден при загрузке; иначе сразу новый знак
      const start = () => {
        const r = logo.getBoundingClientRect();
        if (r.bottom > 0 && r.top < innerHeight) play(); else finish();
      };
      render(0); logo.classList.add('is-playing');
      // ждём шрифты и картинки металлических лент (но не дольше 1,5 с — на медленной сети переход всё равно начнётся)
      const imgs = qa('.ho-rib image').map((i) => { const im = new Image(); im.src = i.href.baseVal; return im.decode ? im.decode().catch(() => {}) : Promise.resolve(); });
      const ready = Promise.all([document.fonts ? document.fonts.ready : null, ...imgs]);
      Promise.race([ready, new Promise((r) => setTimeout(r, 1500))]).then(() => setTimeout(start, 150));
    }
    if (replay) replay.addEventListener('click', () => { replay.hidden = true; play(); });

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
