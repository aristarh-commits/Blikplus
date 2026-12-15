// Анимации на телефонах (живой сайт, эмуляция Chromium).
// 1) Переход логотипа на главной: реальное проигрывание (кадры по времени), положение знака на экране, доход до финала,
//    то же при замедлении процессора в 4 раза; раскадровка по __hlogo.at(t).
// 2) Каждая страница: прокрутка «как пальцем», затем проверка, что все появляющиеся блоки раскрылись (.on) и видимы,
//    сцены (крупные svg/canvas) не вылезают за край, их подписи читаемы, снимок каждой сцены после её анимации.
// Ничего не отправляет: запросы заявок перехватываются.
const { chromium, devices } = require('playwright');
const fs = require('fs');
const BASE = process.env.BASE || 'https://blik-pkb.ru';
const U = (path) => BASE.includes('127.0.0.1') || BASE.includes('localhost') ? BASE + (path === '/' ? '/index.html' : path.replace(/\/$/, '.html')) : BASE + path;
const OUT = (process.env.OUT || __dirname + '/out') + '/anim';
fs.mkdirSync(OUT, { recursive: true });
const ALL = JSON.parse(fs.readFileSync(__dirname + '/pages.json'));
const PAGES = (process.env.PAGES ? process.env.PAGES.split(',') : ALL.filter((p) => !p.startsWith('/cases/') || p === '/cases/plan-fact-shift/'));
const DEV = (process.env.DEV || 'iPhone 13,Galaxy S9+,iPhone SE (3rd gen),iPhone 13 landscape,iPad Mini').split(',');
const SHOT = new Set((process.env.SHOT || 'iPhone 13,Galaxy S9+,iPhone 13 landscape').split(','));
const slug = (s) => s.replace(/[^a-z0-9]+/gi, '_').replace(/^_|_$/g, '') || 'home';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

// сцены: крупные svg/canvas вне шапки/подвала, без вложенных друг в друга
const findScenes = () => {
  const W = innerWidth;
  const big = [...document.querySelectorAll('main svg, main canvas, main [class*="scene"], main [class*="smap"], main [class*="sg-board"]')].filter((e) => {
    if (e.closest('header, footer, .modal, [aria-hidden="true"] svg') && e.tagName !== 'svg') return false;
    if (e.tagName === 'svg' && e.parentElement.closest('svg')) return false;
    const r = e.getBoundingClientRect(); const s = getComputedStyle(e);
    return s.display !== 'none' && r.width >= Math.min(160, W * .4) && r.height >= 90;
  });
  const top = big.filter((e) => !big.some((o) => o !== e && o.contains(e)));
  return top.map((e, i) => { e.setAttribute('data-anim-qa', i); const r = e.getBoundingClientRect(); return { i, tag: e.tagName.toLowerCase(), cls: (typeof e.className === 'string' ? e.className : e.className.baseVal || '').split(' ')[0], y: r.top + scrollY, h: r.height, w: r.width }; });
};

// проверка одной сцены в кадре
const checkScene = (i) => {
  const e = document.querySelector(`[data-anim-qa="${i}"]`); const W = innerWidth, H = innerHeight;
  const r = e.getBoundingClientRect(); const out = { i, issues: [] };
  // вылет за край экрана, если никакой предок не обрезает
  if (r.left < -2 || r.right > W + 2) {
    let clip = false;
    for (let x = e.parentElement; x && x !== document.documentElement; x = x.parentElement) { const s = getComputedStyle(x); if (/(hidden|clip|auto|scroll)/.test(s.overflowX)) { const b = x.getBoundingClientRect(); if (b.left >= -2 && b.right <= W + 2) { clip = /(auto|scroll)/.test(s.overflowX) ? 'scroll' : 'clip'; break; } } }
    out.issues.push(`за краем [${Math.round(r.left)}…${Math.round(r.right)}] при ширине ${W}` + (clip ? ` (обрезано контейнером: ${clip})` : ''));
  }
  // подписи внутри svg: реальная высота букв на экране
  const tiny = [];
  e.querySelectorAll('text').forEach((t) => { const s = getComputedStyle(t); if (s.display === 'none' || +s.opacity === 0 || !t.textContent.trim()) return; const b = t.getBoundingClientRect(); if (b.height > 0 && b.height < 9) tiny.push(`«${t.textContent.trim().slice(0, 18)}» ${b.height.toFixed(1)}px`); });
  if (tiny.length) out.issues.push('мелкие подписи в svg: ' + [...new Set(tiny)].slice(0, 6).join(', ') + (tiny.length > 6 ? ` …ещё ${tiny.length - 6}` : ''));
  // html-текст внутри сцены мельче 10px
  const tinyH = [];
  e.querySelectorAll('*').forEach((x) => { if (x.closest('svg')) return; if (![...x.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim())) return; const s = getComputedStyle(x); const f = parseFloat(s.fontSize); const b = x.getBoundingClientRect(); if (b.width && f < 10 && +s.opacity > .05) tinyH.push(`«${x.textContent.trim().slice(0, 18)}» ${f}px`); });
  if (tinyH.length) out.issues.push('мелкий текст в сцене: ' + [...new Set(tinyH)].slice(0, 6).join(', '));
  // текст сцены, перекрытый соседом / вылезший из рамки сцены
  const over = [];
  e.querySelectorAll('text, span, p, b, strong, em, small').forEach((x) => { const s = getComputedStyle(x); if (+s.opacity < .05 || s.visibility === 'hidden' || !x.textContent.trim()) return; const b = x.getBoundingClientRect(); if (!b.width) return; if (b.right > r.right + 3 || b.left < r.left - 3) over.push(`«${x.textContent.trim().slice(0, 18)}» [${Math.round(b.left)}…${Math.round(b.right)}] вне сцены [${Math.round(r.left)}…${Math.round(r.right)}]`); });
  if (over.length) out.issues.push('текст за рамкой сцены: ' + [...new Set(over)].slice(0, 4).join('; '));
  // canvas: размер буфера против экрана
  if (e.tagName === 'CANVAS') { const k = e.width / (r.width * devicePixelRatio); if (k < .7) out.issues.push(`canvas мутный: буфер ${e.width}px на ${Math.round(r.width)}css×${devicePixelRatio}`); }
  out.box = [Math.round(r.left), Math.round(r.top), Math.round(r.width), Math.round(r.height)];
  out.tall = r.height > H * .95;
  return out;
};

// раскрывающиеся блоки, которые после прокрутки так и не появились
const notRevealed = () => {
  const sel = (e) => (e.tagName.toLowerCase() + '.' + ((typeof e.className === 'string' ? e.className : e.className.baseVal) || '').split(' ').filter((c) => c !== 'on' && c !== 'sweep').slice(0, 2).join('.')).replace(/\.$/, '');
  const res = [];
  document.querySelectorAll('[data-in], [data-sweep], [data-split], [data-draw], [data-count], [data-reveal]').forEach((e) => {
    const s = getComputedStyle(e); if (s.display === 'none') return; const r = e.getBoundingClientRect(); if (!r.width && !r.height) return;
    if (!e.classList.contains('on')) res.push('нет .on: ' + sel(e) + ' «' + (e.textContent || '').trim().slice(0, 30) + '»');
    else if (+s.opacity < .1) res.push('невидим после .on: ' + sel(e) + ' opacity ' + s.opacity);
  });
  document.querySelectorAll('[data-count]').forEach((e) => { if (/^\D*0\D*$/.test(e.textContent.trim()) && !/^0/.test(e.dataset.count || '')) res.push('счётчик остался на нуле: «' + e.textContent.trim() + '»'); });
  return res;
};

(async () => {
  const browser = await chromium.launch();
  const report = {};
  for (const dn of DEV) {
    const { defaultBrowserType, ...d } = devices[dn];
    report[dn] = { pages: {} };
    const ctx = await browser.newContext({ ...d, locale: 'ru-RU' });
    await ctx.route('**/wp-json/blik/v1/lead**', (r) => r.abort());
    const p = await ctx.newPage();
    const errs = []; p.on('pageerror', (e) => errs.push(String(e).slice(0, 160))); p.on('console', (m) => { if (m.type() === 'error') errs.push(m.text().slice(0, 160)); });
    const dd = slug(dn);

    // ---------- 1. переход логотипа: реальное проигрывание ----------
    if (PAGES.includes('/')) {
      const hero = {};
      for (const cpu of [1, 4]) {
        const cdp = await ctx.newCDPSession(p);
        await cdp.send('Emulation.setCPUThrottlingRate', { rate: cpu });
        await p.goto(U('/') + '?qa=' + Date.now(), { waitUntil: 'commit' });
        const t0 = Date.now(); const states = []; const frames = [];
        await p.waitForSelector('.hlogo', { timeout: 30000 });
        await p.evaluate(() => { window.__ft = []; let l = performance.now(); const f = (n) => { window.__ft.push(n - l); l = n; if (window.__ft.length < 2000) requestAnimationFrame(f); }; requestAnimationFrame(f); });
        let k = 0;
        while (Date.now() - t0 < 12000) {
          const st = await p.evaluate(() => { const l = document.querySelector('.hlogo'); const r = l.getBoundingClientRect(); return { c: l.className.replace('hlogo', '').trim(), r: [Math.round(r.left), Math.round(r.top), Math.round(r.width), Math.round(r.height)] }; });
          states.push([Date.now() - t0, st.c]);
          if (cpu === 1 && SHOT.has(dn) && k % 2 === 0 && k < 30) { await p.screenshot({ path: `${OUT}/${dd}-hero-real-${String(k).padStart(2, '0')}.png` }); frames.push(Date.now() - t0); }
          k++;
          if (/is-idle/.test(st.c) && Date.now() - t0 > 1500) break;
          await sleep(cpu === 1 ? 180 : 300);
        }
        const done = states.find((s) => /is-idle/.test(s[1]));
        const startPlay = states.find((s) => /is-playing/.test(s[1]));
        const ft = await p.evaluate(() => { const a = window.__ft.slice(5).sort((x, y) => x - y); const q = (v) => a[Math.floor(a.length * v)] || 0; return { n: a.length, p50: +q(.5).toFixed(1), p90: +q(.9).toFixed(1), max: +(a[a.length - 1] || 0).toFixed(1), over50: a.filter((x) => x > 50).length }; });
        const geo = await p.evaluate(() => {
          const l = document.querySelector('.hlogo').getBoundingClientRect(); const h1 = document.querySelector('h1'); const hb = h1 && h1.getBoundingClientRect(); const hd = document.querySelector('header, .hdr'); const hdb = hd && hd.getBoundingClientRect();
          const inter = (a, b) => a && b ? Math.max(0, Math.min(a.right, b.right) - Math.max(a.left, b.left)) * Math.max(0, Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top)) : 0;
          return { W: innerWidth, H: innerHeight, logo: [Math.round(l.left), Math.round(l.top), Math.round(l.right), Math.round(l.bottom)], visibleShare: +(Math.max(0, Math.min(l.bottom, innerHeight) - Math.max(l.top, 0)) / l.height).toFixed(2), overH1: Math.round(inter(l, hb)), underHeader: hdb ? Math.round(Math.max(0, hdb.bottom - l.top)) : 0, h1: hb ? [Math.round(hb.top), Math.round(hb.bottom)] : null };
        });
        hero['cpu' + cpu] = { played: !!startPlay, startAt: startPlay && startPlay[0], idleAt: done && done[0], frames: ft, geo, shots: frames };
        await cdp.send('Emulation.setCPUThrottlingRate', { rate: 1 }); await cdp.detach();
      }
      // раскадровка по времени (детерминированно)
      if (SHOT.has(dn)) {
        await p.goto(U('/'), { waitUntil: 'load' }); await sleep(2500);
        await p.evaluate(() => scrollTo(0, 0));
        for (const t of [0.4, 0.9, 1.5, 2.1, 2.6, 3.0, 3.4, 3.9, 4.4, 4.9, 5.2, 5.6, 6.0, 6.4]) {
          await p.evaluate((t) => window.__hlogo.at(t), t); await sleep(120);
          const r = await p.evaluate(() => { const b = document.querySelector('.hlogo').getBoundingClientRect(); return { x: Math.max(0, b.left - 12), y: Math.max(0, b.top - 12), width: Math.min(innerWidth, b.width + 24), height: Math.min(innerHeight - Math.max(0, b.top - 12), b.height + 24) }; });
          await p.screenshot({ path: `${OUT}/${dd}-hero-t${t.toFixed(1)}.png`, clip: r });
        }
        await p.evaluate(() => window.__hlogo.finish());
      }
      report[dn].hero = hero;
      console.log(dn.padEnd(22), 'hero', JSON.stringify(hero));
    }

    // ---------- 2. страницы: прокрутка и сцены ----------
    for (const path of PAGES) {
      errs.length = 0;
      await p.goto(U(path), { waitUntil: 'load' }); await sleep(path === '/' ? 7500 : 1200);
      await p.evaluate(() => { window.__lt = 0; window.__ltMax = 0; try { new PerformanceObserver((l) => l.getEntries().forEach((e) => { window.__lt += e.duration; window.__ltMax = Math.max(window.__ltMax, e.duration); })).observe({ type: 'longtask', buffered: false }); } catch (e) {} });
      // прокрутка «пальцем»: шагами по 55% экрана
      const H = await p.evaluate(() => document.documentElement.scrollHeight);
      const vh = await p.evaluate(() => innerHeight);
      for (let y = 0; y < H; y += Math.round(vh * .55)) { await p.evaluate((y) => scrollTo(0, y), y); await sleep(140); }
      await p.evaluate(() => scrollTo(0, document.documentElement.scrollHeight)); await sleep(1600);
      const nr = await p.evaluate(notRevealed);
      const scenes = await p.evaluate(findScenes);
      const sres = [];
      for (const s of scenes) {
        await p.evaluate(({ y, h }) => scrollTo(0, Math.max(0, y + h / 2 - innerHeight / 2)), s); await sleep(2600);
        const c = await p.evaluate(checkScene, s.i); c.cls = s.tag + '.' + s.cls; sres.push(c);
        if (SHOT.has(dn)) {
          const vpH = await p.evaluate(() => innerHeight), vpW = await p.evaluate(() => innerWidth);
          const [x, y0, w, h] = c.box; const y = Math.max(0, y0 - 10), hh = Math.min(vpH - y, h + 20);
          if (w > 0 && hh > 20) await p.screenshot({ path: `${OUT}/${dd}-${slug(path)}-s${String(s.i).padStart(2, '0')}.png`, clip: { x: 0, y, width: vpW, height: hh } }).catch(() => {});
        }
      }
      const lt = await p.evaluate(() => [Math.round(window.__lt), Math.round(window.__ltMax)]);
      report[dn].pages[path] = { notRevealed: nr, scenes: sres, longTasks: lt, errs: [...errs] };
      const bad = sres.filter((x) => x.issues.length);
      console.log(dn.padEnd(22), path.padEnd(38), `сцен ${scenes.length}`, bad.length ? `проблем ${bad.length}` : '', nr.length ? `нераскрыто ${nr.length}` : '', errs.length ? `ERR ${errs.length}` : '', `LT ${lt.join('/')}`);
      fs.writeFileSync(`${OUT}/../anim-${process.env.TAG || 'all'}.json`, JSON.stringify(report, null, 1));
    }
    await ctx.close();
  }
  await browser.close();
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
