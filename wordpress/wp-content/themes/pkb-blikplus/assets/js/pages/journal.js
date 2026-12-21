/* Журнал: сцены записей (космос с нейронами, чертёж стола, новогодняя ёлка-плата), обложки в ленте,
   гирлянды, бенгальский огонь и хлопушка, обратный отсчёт на светящемся табло, «Скопировать ссылку» */
(() => {
  const d = document, B = window.Blik || {};
  const $$ = (s, c = d) => [...c.querySelectorAll(s)];

  // космос: на первом экране записи — во всю ширину, указатель ловим по всему экрану; в ленте — облегчённая обложка
  if (window.BlikCosmos) {
    $$('canvas[data-cosmos]').forEach((cv, i) => {
      const card = cv.closest('.jcard');
      const hero = cv.closest('.jhero');
      window.BlikCosmos.mount(cv, card ? { mini: true, layout: 'cover', hit: card, seed: 11 + i } : { hit: hero || cv, layout: 'hero', seed: 20261216 });
    });
  }

  // гирлянды: провод провисает дугами, на нём лампочки, как на старой ёлочной гирлянде.
  // Вешаются над первым экраном новогодней записи и на блоки с атрибутом data-garland; число дуг — по ширине
  const NS = 'http://www.w3.org/2000/svg';
  const GLOW = { r: '255,88,98', g: '255,206,96', l: '196,250,120', b: '150,214,255' };
  const garHosts = [...$$('.jhero .jscene--newyear'), ...$$('.jprose [data-garland]')];
  if (garHosts.length && !d.getElementById('jgar-defs')) {
    const defs = d.createElementNS(NS, 'svg');
    defs.id = 'jgar-defs'; defs.setAttribute('aria-hidden', 'true');
    defs.setAttribute('style', 'position:absolute;width:0;height:0;overflow:hidden');
    defs.innerHTML = '<defs>' + Object.entries(GLOW).map(([k, c]) => `<radialGradient id="jgar-${k}"><stop offset="0" stop-color="rgb(${c})" stop-opacity=".55"/><stop offset=".35" stop-color="rgb(${c})" stop-opacity=".2"/><stop offset="1" stop-color="rgb(${c})" stop-opacity="0"/></radialGradient>`).join('') + '</defs>';
    d.body.append(defs);
  }
  garHosts.forEach((host) => {
    const hero = host.classList.contains('jscene');
    const svg = d.createElementNS(NS, 'svg');
    svg.setAttribute('class', 'jgar' + (hero ? ' jgar--hero' : ''));
    svg.setAttribute('aria-hidden', 'true');
    host.append(svg);
    let lastW = 0;
    const build = () => {
      const w = Math.round(svg.getBoundingClientRect().width), h = Math.round(svg.getBoundingClientRect().height);
      if (!w || !h || w === lastW) return;
      lastW = w;
      const big = hero && w >= 1024, span = big ? 230 : hero ? 130 : 150, n = Math.max(2, Math.round(w / span)), sw = w / n,
        top = hero ? 4 : 1, sag = big ? 34 : hero ? 18 : 22, per = 3, sc = big ? 1.35 : hero ? 1.1 : 1;
      let wire = `M-2 ${top}`, lamps = '', idx = 0;
      for (let i = 0; i < n; i++) {
        const x0 = i * sw, cx = x0 + sw / 2, x1 = x0 + sw;
        wire += `Q${cx.toFixed(1)} ${top + sag * 2} ${x1.toFixed(1)} ${top}`;
        for (let j = 1; j <= per; j++) {
          const t = j / (per + 1), x = x0 + sw * t, y = top + sag * 4 * t * (1 - t);
          const k = 'rglb'[idx % 4], tilt = ((idx * 37) % 17 - 8) + (t - .5) * -28;
          lamps += `<g class="jgar__lamp jgar__lamp--${k}" style="--g:${idx % 4};--n:${idx}" transform="translate(${x.toFixed(1)} ${y.toFixed(1)}) rotate(${tilt.toFixed(1)}) scale(${sc})">`
            + `<circle class="jgar__halo" cy="11" r="15" fill="url(#jgar-${k})"/><rect class="jgar__cap" x="-2.6" y="-1" width="5.2" height="5" rx="1"/>`
            + '<path class="jgar__bulb" d="M-3.4 4C-4.6 8-3.8 13 0 16.5 3.8 13 4.6 8 3.4 4Z"/><path class="jgar__shine" d="M-1.4 6.5q-1 3.5.4 6.5"/></g>';
          idx++;
        }
      }
      svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
      svg.innerHTML = `<path class="jgar__wire" pathLength="1" d="${wire}H${w + 2}"/><g class="jgar__lamps">${lamps}</g>`;
    };
    build();
    new ResizeObserver(build).observe(svg);
  });

  // чертёж, ёлка и гирлянды: рисуются, когда попадают в кадр
  const plans = $$('.jplan, .jny, .jgar');
  if (plans.length) {
    if (B.reduced) plans.forEach((p) => p.classList.add('on'));
    else {
      const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } }), { threshold: .25 });
      plans.forEach((p) => io.observe(p));
    }
  }

  // ёлка-плата: щелчок по ёлке меняет режим всех гирлянд на странице — бегущий огонь, мерцание, все горят
  const MODES = ['run', 'twinkle', 'all'];
  $$('.jhero .jny').forEach((svg) => {
    const tree = svg.querySelector('.ny-tree');
    if (tree) tree.addEventListener('click', () => {
      const mode = MODES[(MODES.indexOf(svg.dataset.mode || 'run') + 1) % MODES.length];
      [svg, ...$$('.jgar')].forEach((el) => { el.dataset.mode = mode; });
    });
  });

  // снег над ёлкой: падает, пока первый экран в кадре; при «уменьшить движение» — один неподвижный кадр.
  // Холст — в половину разрешения и 30 кадров в секунду: снежинки мягкие, а нагрузки почти нет
  $$('.jhero .jscene--newyear').forEach((scene) => {
    const cv = d.createElement('canvas');
    cv.className = 'jsnow';
    scene.insertBefore(cv, scene.firstChild);
    const g = cv.getContext('2d');
    if (!g) return;
    const Q = .5;
    // снежинка — мягкая круглая точка, нарисованная один раз: так она остаётся круглой и в половинном разрешении
    const dot = d.createElement('canvas');
    dot.width = dot.height = 32;
    const dg = dot.getContext('2d'), rg = dg.createRadialGradient(16, 16, 0, 16, 16, 16);
    rg.addColorStop(0, 'rgba(238,246,255,1)'); rg.addColorStop(.45, 'rgba(238,246,255,.85)'); rg.addColorStop(1, 'rgba(238,246,255,0)');
    dg.fillStyle = rg; dg.fillRect(0, 0, 32, 32);
    let w = 0, h = 0, flakes = [], raf = 0, seen = true, last = 0, drawn = 0;
    const rnd = (a, b) => a + Math.random() * (b - a);
    const flake = (top) => {
      const r = Math.pow(Math.random(), 2.2) * 2.4 + .6;
      return { x: rnd(0, w), y: top ? rnd(-h * .2, -4) : rnd(0, h), r, vy: 12 + r * 14, ph: rnd(0, 6.3), sw: rnd(.4, 1.4), a: Math.min(.85, .25 + r * .22) };
    };
    const size = () => {
      w = scene.clientWidth; h = scene.clientHeight;
      cv.width = Math.max(1, Math.round(w * Q)); cv.height = Math.max(1, Math.round(h * Q));
      g.setTransform(Q, 0, 0, Q, 0, 0);
      flakes = Array.from({ length: Math.min(140, Math.round(w * h / 13000)) }, () => flake(false));
    };
    const draw = () => {
      g.clearRect(0, 0, w, h);
      for (const f of flakes) { g.globalAlpha = f.a; g.drawImage(dot, f.x - f.r * 1.8, f.y - f.r * 1.8, f.r * 3.6, f.r * 3.6); }
    };
    const step = (now) => {
      raf = 0;
      if (now - drawn >= 32) {
        const dt = Math.min(.08, last ? (now - last) / 1000 : 0); last = drawn = now;
        for (const f of flakes) {
          f.ph += dt * f.sw;
          f.y += f.vy * dt; f.x += Math.sin(f.ph) * f.r * 6 * dt + 4 * dt;
          if (f.y > h + 4) Object.assign(f, flake(true));
          if (f.x > w + 4) f.x = -4;
        }
        draw();
      }
      if (seen && !d.hidden) raf = requestAnimationFrame(step);
    };
    const go = () => { if (!raf && seen && !d.hidden && !B.reduced) { last = 0; raf = requestAnimationFrame(step); } };
    size();
    if (B.reduced) { draw(); return; }
    new ResizeObserver(() => { size(); if (!raf) draw(); }).observe(scene);
    new IntersectionObserver(([e]) => { seen = e.isIntersecting; go(); }).observe(scene);
    d.addEventListener('visibilitychange', go);
    go();
  });

  // бенгальский огонь за указателем мыши и хлопушка с конфетти и серпантином по щелчку — на всей странице новогодней записи.
  // Один холст во весь экран поверх текста, но под шапкой, меню и окнами; рисует, только пока есть искры,
  // в остальное время скрыт. Края у холста — края экрана, поэтому искрам негде копиться. При «уменьшить движение» — ничего
  $$('.jhero .jscene--newyear').slice(0, 1).forEach(() => {
    if (B.reduced) return;
    const cv = d.createElement('canvas');
    cv.className = 'jfx';
    cv.setAttribute('aria-hidden', 'true');
    cv.style.visibility = 'hidden';
    d.body.append(cv);
    const g = cv.getContext('2d');
    if (!g) return;
    let w = 0, h = 0, dpr = 1, raf = 0, last = 0, px = -1, py = -1, moved = 0;
    const parts = [];
    const rnd = (a, b) => a + Math.random() * (b - a);
    const size = () => {
      dpr = Math.min(1.5, window.devicePixelRatio || 1);
      w = innerWidth; h = innerHeight;
      cv.width = Math.max(1, Math.round(w * dpr)); cv.height = Math.max(1, Math.round(h * dpr));
    };
    // стираем весь холст в его собственных пикселях: при дробном масштабе экрана не остаётся недотёртой кромки
    const wipe = () => { g.setTransform(1, 0, 0, 1, 0, 0); g.clearRect(0, 0, cv.width, cv.height); };
    // мягкое тёплое пятно — сердцевина бенгальского огня
    const core = d.createElement('canvas');
    core.width = core.height = 64;
    { const cg = core.getContext('2d'), rg = cg.createRadialGradient(32, 32, 0, 32, 32, 32);
      rg.addColorStop(0, 'rgba(255,255,240,1)'); rg.addColorStop(.18, 'rgba(255,236,170,.9)'); rg.addColorStop(.5, 'rgba(255,190,90,.25)'); rg.addColorStop(1, 'rgba(255,160,60,0)');
      cg.fillStyle = rg; cg.fillRect(0, 0, 64, 64); }
    const CONF = ['#ff5a64', '#f1c867', '#b4f06a', '#8fd3ff', '#ffffff', '#ff9a1f'];
    const spark = (x, y, burst) => {
      const a = rnd(0, Math.PI * 2), v = rnd(burst ? 120 : 60, burst ? 420 : 260);
      parts.push({ t: 's', x, y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, life: rnd(.25, .6), age: 0, hue: Math.random() < .3 ? 1 : 0 });
    };
    const confetti = (x, y) => {
      for (let i = 0; i < 70; i++) {
        const a = rnd(-Math.PI * .92, -Math.PI * .08), v = rnd(260, 760);
        parts.push({ t: 'c', x, y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, life: rnd(2.2, 3.4), age: 0, c: CONF[i % CONF.length], rot: rnd(0, 6.3), vr: rnd(-12, 12), sz: rnd(5, 9), ph: rnd(0, 6.3) });
      }
      for (let i = 0; i < 6; i++) {
        const a = rnd(-Math.PI * .8, -Math.PI * .2), v = rnd(380, 640);
        parts.push({ t: 'r', x, y, vx: Math.cos(a) * v, vy: Math.sin(a) * v, life: rnd(2.6, 3.4), age: 0, c: CONF[(i * 2 + 1) % CONF.length], ph: rnd(0, 6.3), trail: [] });
      }
      for (let i = 0; i < 26; i++) spark(x, y, true);
    };
    // движение частицы за шаг dt секунд (гасит скорость так же при любой частоте кадров)
    const move = (p, dt) => {
      if (p.t === 's') { p.vy += 520 * dt; p.vx *= Math.pow(.4, dt); p.x += p.vx * dt; p.y += p.vy * dt; return; }
      // бумага тормозит о воздух и кружится
      p.vx *= Math.pow(.18, dt); p.vy = p.vy * Math.pow(.3, dt) + 260 * dt; p.ph += dt * 7;
      p.x += (p.vx + Math.sin(p.ph) * 40) * dt; p.y += p.vy * dt;
      if (p.t === 'c') p.rot += p.vr * dt;
    };
    const step = (now) => {
      raf = 0;
      // возраст частиц считаем по часам, а не по кадрам: на медленном устройстве конфетти и искры гаснут в срок,
      // а не висят на экране втрое дольше. Движение — мелкими шагами, чтобы не прыгало при редких кадрах
      const gap = last ? (now - last) / 1000 : .016; last = now;
      const real = Math.min(.2, gap), n = Math.max(1, Math.ceil(real / .034)), dt = real / n;
      // пока указатель двигается, огонь сыплет искры
      if (px >= 0 && now - moved < 140) for (let i = 0; i < 4; i++) spark(px, py, false);
      wipe();
      g.setTransform(dpr, 0, 0, dpr, 0, 0);
      g.globalCompositeOperation = 'lighter';
      if (px >= 0 && now - moved < 400) {
        const k = 1 - (now - moved) / 400, r = 26 + Math.random() * 8;
        g.globalAlpha = .9 * k; g.drawImage(core, px - r, py - r, r * 2, r * 2);
      }
      for (let i = parts.length - 1; i >= 0; i--) {
        const p = parts[i];
        p.age += gap;
        if (p.age >= p.life) { parts.splice(i, 1); continue; }
        for (let j = 0; j < n; j++) move(p, dt);
        if (p.y > h + 40 || p.x < -60 || p.x > w + 60) { parts.splice(i, 1); continue; }
        const k = 1 - p.age / p.life;
        if (p.t === 's') {
          g.globalCompositeOperation = 'lighter';
          g.globalAlpha = Math.min(1, k * 1.6);
          g.strokeStyle = p.hue ? 'rgb(255,210,120)' : 'rgb(255,248,220)';
          g.lineWidth = 1.4; g.beginPath(); g.moveTo(p.x, p.y); g.lineTo(p.x - p.vx * .035, p.y - p.vy * .035); g.stroke();
          continue;
        }
        g.globalCompositeOperation = 'source-over';
        g.globalAlpha = Math.min(1, k * 2.5);
        if (p.t === 'c') {
          g.save(); g.translate(p.x, p.y); g.rotate(p.rot); g.scale(1, Math.cos(p.ph * .8));
          g.fillStyle = p.c; g.fillRect(-p.sz / 2, -p.sz * .3, p.sz, p.sz * .6); g.restore();
        } else {
          p.trail.push(p.x + Math.sin(p.ph * 1.6) * 7, p.y);
          if (p.trail.length > 44) p.trail.splice(0, 2);
          g.strokeStyle = p.c; g.lineWidth = 2.4; g.lineCap = 'round'; g.lineJoin = 'round';
          g.beginPath(); g.moveTo(p.trail[0], p.trail[1]);
          for (let j = 2; j < p.trail.length; j += 2) g.lineTo(p.trail[j], p.trail[j + 1]);
          g.stroke();
        }
      }
      g.globalAlpha = 1; g.globalCompositeOperation = 'source-over';
      if (parts.length || (px >= 0 && now - moved < 400)) raf = requestAnimationFrame(step);
      else { last = 0; parts.length = 0; wipe(); cv.style.visibility = 'hidden'; }
    };
    const go = () => { cv.style.visibility = ''; if (!raf) raf = requestAnimationFrame(step); };
    size();
    addEventListener('resize', size);
    if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
      d.addEventListener('pointermove', (e) => {
        if (e.pointerType === 'touch') return;
        px = e.clientX; py = e.clientY; moved = performance.now(); go();
      }, { passive: true });
      d.documentElement.addEventListener('pointerleave', () => { px = py = -1; });
    }
    // хлопушка: по щелчку в любом месте страницы, кроме ссылок, кнопок, полей, самой ёлки, шапки, меню и окон
    const SKIP = 'a, button, input, textarea, select, label, summary, [role="button"], [contenteditable], .ny-tree, .hdr, .menu, .mega, .veil, .modal, .cookie, .toast';
    d.addEventListener('click', (e) => {
      if (e.button !== 0 || !(e.target instanceof Element) || e.target.closest(SKIP)) return;
      if (String(window.getSelection ? window.getSelection() : '').trim()) return;
      confetti(e.clientX, e.clientY); go();
    });
  });

  // обратный отсчёт до праздника — на табло из семисегментных цифр, как у электронных часов.
  // До начала — дни, часы, минуты и секунды (дни скрываются, когда их не осталось); во время и после — короткая фраза.
  // Цифры — картинка для глаз; рядом тем же числом текст для экранных дикторов
  const plural = (n, f) => f[(n % 10 === 1 && n % 100 !== 11) ? 0 : (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 10 || n % 100 >= 20)) ? 1 : 2];
  const SEG = ['abcdef', 'bc', 'abdeg', 'abcdg', 'bcfg', 'acdfg', 'acdefg', 'abc', 'abcdefg', 'abcdfg'];
  const LW = 28, LH = 50, LT = 6, LG = 1.3, LS = 9, SK = 6;
  const hs = (y) => `M${LT / 2 + LG} ${y}l${LT / 2} ${-LT / 2}H${LW - LT - LG}l${LT / 2} ${LT / 2}l${-LT / 2} ${LT / 2}H${LT + LG}Z`;
  const vs = (x, y1, y2) => `M${x} ${y1}l${LT / 2} ${LT / 2}V${y2 - LT / 2}l${-LT / 2} ${LT / 2}l${-LT / 2} ${-LT / 2}V${y1 + LT / 2}Z`;
  const SEGP = {
    a: hs(LT / 2), g: hs(LH / 2), d: hs(LH - LT / 2),
    f: vs(LT / 2, LT / 2 + LG, LH / 2 - LG), b: vs(LW - LT / 2, LT / 2 + LG, LH / 2 - LG),
    e: vs(LT / 2, LH / 2 + LG, LH - LT / 2 - LG), c: vs(LW - LT / 2, LH / 2 + LG, LH - LT / 2 - LG)
  };
  const led = (b, txt) => {
    if (b.dataset.v === txt) return;
    b.dataset.v = txt;
    const n = txt.length, vw = n * LW + (n - 1) * LS + SK;
    let body = '';
    [...txt].forEach((ch, i) => {
      const on = SEG[+ch] || '';
      body += `<g transform="translate(${i * (LW + LS) + SK} 0) skewX(-7)">` + Object.keys(SEGP).map((k) => `<path class="${on.includes(k) ? 'l' : 'o'}" d="${SEGP[k]}"/>`).join('') + '</g>';
    });
    b.innerHTML = `<svg class="jled" viewBox="0 0 ${vw} ${LH}" width="${vw}" height="${LH}" aria-hidden="true">${body}</svg><span class="sr-only">${+txt}</span>`;
  };
  $$('[data-countdown]').forEach((box) => {
    const at = Date.parse(box.dataset.countdown), until = Date.parse(box.dataset.until || '') || at + 7 * 3600e3;
    if (!at) return;
    const el = (k) => box.querySelector(`[data-cd="${k}"]`);
    const sec = !!el('s');
    // двоеточия между часами, минутами и секундами
    ['m', 's'].forEach((k) => {
      const u = el(k) && el(k).parentElement;
      if (u) { const c = d.createElement('span'); c.className = 'jcount__colon'; c.setAttribute('aria-hidden', 'true'); u.before(c); }
    });
    const put = (k, v, f, pad) => {
      const b = el(k);
      if (!b) return;
      led(b, pad ? String(v).padStart(2, '0') : String(v));
      const l = el(k + 'l');
      if (l) l.textContent = plural(v, f);
    };
    let t = 0;
    const tick = () => {
      const now = Date.now();
      if (now < at) {
        const left = sec ? Math.ceil((at - now) / 1e3) : Math.ceil((at - now) / 60e3) * 60;
        const dd = Math.floor(left / 86400), hh = Math.floor(left % 86400 / 3600), mm = Math.floor(left % 3600 / 60), ss = left % 60;
        put('d', dd, ['день', 'дня', 'дней'], false);
        put('h', hh, ['час', 'часа', 'часов'], sec);
        put('m', mm, ['минута', 'минуты', 'минут'], sec);
        put('s', ss, ['секунда', 'секунды', 'секунд'], true);
        // нули впереди не показываем: без секунд — «3 часа 20 минут», с секундами — «03:20:15» без дней
        el('d').parentElement.hidden = dd === 0;
        if (!sec) el('h').parentElement.hidden = dd === 0 && hh === 0;
        box.classList.toggle('jcount--clock', sec);
        el('row').hidden = false;
        return true;
      }
      el('row').hidden = true;
      const past = now >= until;
      box.classList.toggle('jcount--now', !past); box.classList.toggle('jcount--past', past);
      el('eye').textContent = past ? 'Праздник прошёл' : 'Праздник идёт';
      el('note').textContent = past ? 'Спасибо, что были вместе. С\u00a0Новым годом!' : 'Мы уже собрались\u00a0— ждём вас!';
      return !past;
    };
    if (tick()) t = setInterval(() => { if (!tick()) clearInterval(t); }, sec ? 1e3 : 15e3);
  });

  // «Скопировать ссылку» — прямую ссылку на запись удобно переслать
  $$('[data-share]').forEach((b) => b.addEventListener('click', async () => {
    const url = location.href.split('#')[0];
    let ok = false;
    try { await navigator.clipboard.writeText(url); ok = true; } catch (e) {
      const t = d.createElement('textarea'); t.value = url; t.style.cssText = 'position:fixed;opacity:0'; d.body.append(t); t.select();
      try { ok = d.execCommand('copy'); } catch (e2) { ok = false; }
      t.remove();
    }
    if (B.toast) B.toast(ok ? 'Ссылка скопирована' : url);
  }));
})();
