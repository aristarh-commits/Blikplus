// Мобильная матрица: живой сайт × устройства (эмуляция Chromium: мобильный UA, касания, isMobile).
// Для каждой страницы: ошибки, горизонтальный вылет, обрезанный текст, мелкий шрифт, маленькие и перекрытые цели касания,
// шрифт полей < 16px (iOS увеличивает страницу при фокусе), битые и избыточные картинки. Ничего не отправляет.
const { chromium, devices } = require('playwright');
const fs = require('fs');
const BASE = process.env.BASE || 'https://blik-pkb.ru';
const OUT = process.env.OUT || __dirname + '/out';
fs.mkdirSync(OUT + '/shots', { recursive: true });
const ALL = JSON.parse(fs.readFileSync(__dirname + '/pages.json'));
const U = (path) => BASE.includes('127.0.0.1') || BASE.includes('localhost') ? BASE + (path === '/' ? '/index.html' : path.replace(/\/$/, '.html')) : BASE + path; // локальная копия site/ — файлы .html
const MAIN = ALL.filter((p) => !p.startsWith('/cases/') || p === '/cases/plan-fact-shift/');
const DEV = (process.env.DEV || 'Galaxy S24,iPhone SE (3rd gen),iPhone 13,iPhone 15 Pro Max,Pixel 7,Galaxy S9+,iPad Mini,iPad Pro 11,iPhone 13 landscape,Pixel 7 landscape').split(',');
const SHOTS = new Set((process.env.SHOTS || 'Galaxy S24,iPhone 13 landscape,iPad Mini').split(','));

const audit = () => {
  const W = innerWidth, H = innerHeight, out = { overflow: [], clipped: [], tiny: [], small: [], targets: [], inputs: [], imgs: [], covered: [] };
  const vis = (e) => { const s = getComputedStyle(e); if (s.visibility === 'hidden' || s.display === 'none' || +s.opacity === 0) return false; const r = e.getBoundingClientRect(); return r.width > 0 && r.height > 0; };
  const hiddenUp = (e) => { for (let x = e; x && x !== document.body; x = x.parentElement) { const s = getComputedStyle(x); if (s.display === 'none' || s.visibility === 'hidden' || +s.opacity < .05 || x.getAttribute('aria-hidden') === 'true' && x.closest('svg') === null && false) return true; } return false; };
  const sel = (e) => { let s = e.tagName.toLowerCase(); if (e.id) s += '#' + e.id; const c = (typeof e.className === 'string' ? e.className : (e.className && e.className.baseVal) || '').trim().split(/\s+/).filter(Boolean).slice(0, 2); if (c.length) s += '.' + c.join('.'); const p = e.parentElement && e.parentElement.closest('[class]'); return (p ? (typeof p.className === 'string' ? p.className.split(' ')[0] : '') + ' > ' : '') + s; };
  const scrollerX = (e) => { for (let x = e.parentElement; x && x !== document.documentElement; x = x.parentElement) { const s = getComputedStyle(x); if (/(auto|scroll)/.test(s.overflowX) && x.scrollWidth > x.clientWidth + 1) return true; if (/(hidden|clip)/.test(s.overflowX) && x !== document.body) { const r = x.getBoundingClientRect(); if (r.right <= W + 1 && r.left >= -1) return 'clipped'; } } return false; };
  const directText = (e) => [...e.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim().length > 1);
  const marquee = (e) => !!e.closest('[class*="marquee"], [class*="ticker"], [data-marquee], .band-marquee');
  const els = [...document.body.querySelectorAll('*')].filter((e) => !(e.closest('svg') && e.tagName !== 'svg'));
  const sx = scrollX;
  for (const e of els) {
    if (!vis(e) || hiddenUp(e)) continue;
    const r = e.getBoundingClientRect(), s = getComputedStyle(e);
    if (s.position === 'fixed') continue;
    const txt = directText(e);
    // 1) вылет за край экрана (текст или интерактив), кроме бегущих строк и прокручиваемых каруселей
    if ((txt || e.matches('a,button,input,img,svg')) && (r.right > W + 2 || r.left < -2) && !marquee(e)) {
      const sc = scrollerX(e);
      if (!sc) out.overflow.push(sel(e) + ' [' + Math.round(r.left) + '…' + Math.round(r.right) + '] ' + (e.innerText || '').trim().slice(0, 40));
    }
    // 2) обрезанный текст: блок с текстом, у которого содержимое шире/выше рамки при overflow hidden
    if (txt && /(hidden|clip)/.test(s.overflowX + s.overflowY) && s.textOverflow !== 'ellipsis' && !s.webkitLineClamp?.match(/\d/)) {
      if (e.scrollWidth > e.clientWidth + 2 || e.scrollHeight > e.clientHeight + 3) out.clipped.push(sel(e) + ' ' + e.scrollWidth + '×' + e.scrollHeight + '>' + e.clientWidth + '×' + e.clientHeight + ' «' + e.innerText.trim().slice(0, 40) + '»');
    }
    // 3) мелкий шрифт
    if (txt) { const fs = parseFloat(s.fontSize); if (fs < 11) out.tiny.push(sel(e) + ' ' + fs + 'px «' + e.innerText.trim().slice(0, 30) + '»'); else if (fs < 12) out.small.push(sel(e) + ' ' + fs + 'px'); }
    // 4) цели касания
    if (e.matches('a[href], button, [role=button], input:not([type=hidden]), select, textarea, summary, label[for]')) {
      const inline = e.matches('a') && s.display === 'inline' && e.closest('p, li') && (e.closest('p, li').innerText.length > (e.innerText || '').length + 10);
      if (!inline && !e.matches('input[type=checkbox], input[type=radio]') && (r.width < 24 || r.height < 24)) out.targets.push(sel(e) + ' ' + Math.round(r.width) + '×' + Math.round(r.height) + ' «' + (e.innerText || e.getAttribute('aria-label') || '').trim().slice(0, 25) + '»');
      if (e.matches('input[type=checkbox], input[type=radio]')) { const l = e.closest('label') || document.querySelector(`label[for="${e.id}"]`); const lr = l ? l.getBoundingClientRect() : r; if (lr.height < 24) out.targets.push('чекбокс ' + sel(e) + ' метка ' + Math.round(lr.width) + '×' + Math.round(lr.height)); }
    }
    // 6) картинки
    if (e.tagName === 'IMG') { if (e.complete && e.naturalWidth === 0) out.imgs.push('битая ' + e.currentSrc); else if (e.naturalWidth > r.width * devicePixelRatio * 2.5 && e.naturalWidth > 600) out.imgs.push('крупная ' + e.currentSrc.split('/').pop() + ' ' + e.naturalWidth + 'px на ' + Math.round(r.width) + 'px'); }
  }
  // 5) поля ввода: шрифт < 16px → iOS Safari увеличивает страницу при фокусе
  document.querySelectorAll('input:not([type=hidden]):not([type=checkbox]):not([type=radio]), textarea, select').forEach((e) => { const f = parseFloat(getComputedStyle(e).fontSize); if (f < 16) out.inputs.push(sel(e) + '[name=' + e.name + '] ' + f + 'px'); });
  for (const k of Object.keys(out)) out[k] = [...new Set(out[k])];
  out.scrollW = document.documentElement.scrollWidth; out.W = W; out.docH = document.documentElement.scrollHeight;
  out.vp = (document.querySelector('meta[name=viewport]') || {}).content || 'нет';
  return out;
};
// перекрытые цели: в видимой части экрана центр кнопки/ссылки занят чужим элементом
const covered = () => {
  const r = [];
  document.querySelectorAll('a[href], button, input:not([type=hidden]), textarea, select').forEach((e) => {
    const b = e.getBoundingClientRect(); if (!b.width || !b.height) return;
    const s = getComputedStyle(e); if (s.visibility === 'hidden' || +s.opacity === 0) return;
    for (let x = e; x; x = x.parentElement) { const t = getComputedStyle(x); if (t.display === 'none' || +t.opacity < .05 || t.visibility === 'hidden' || t.pointerEvents === 'none') return; }
    const cx = b.left + b.width / 2, cy = b.top + b.height / 2; if (cx < 0 || cy < 70 || cx > innerWidth || cy > innerHeight - 4) return;
    const top = document.elementFromPoint(cx, cy); if (!top || e.contains(top) || top.contains(e) || top.closest('label') === e.closest('label') && e.closest('label')) return;
    const nm = (n) => n.tagName.toLowerCase() + (typeof n.className === 'string' && n.className ? '.' + n.className.split(' ')[0] : '');
    r.push(nm(e) + ' «' + (e.innerText || e.getAttribute('aria-label') || e.name || '').trim().slice(0, 25) + '» под ' + nm(top));
  });
  return r;
};

(async () => {
  const b = await chromium.launch();
  const results = [];
  for (const dn of DEV) {
    const d = { ...devices[dn] }; delete d.defaultBrowserType;
    const ctx = await b.newContext({ ...d, deviceScaleFactor: 1 });
    const pages = dn === 'Galaxy S24' ? ALL : MAIN;
    for (const path of pages) {
      const p = await ctx.newPage(); const errs = [];
      p.on('console', (m) => m.type() === 'error' && errs.push(m.text().slice(0, 160)));
      p.on('pageerror', (e) => errs.push(String(e).slice(0, 160)));
      p.on('response', (r) => r.status() >= 400 && errs.push(r.status() + ' ' + r.url()));
      p.on('requestfailed', (r) => errs.push('FAIL ' + r.url()));
      // заявки не отправляем ни при каких условиях
      await p.route('**/wp-json/blik/v1/lead', (r) => r.abort());
      try { await p.goto(U(path), { waitUntil: 'load', timeout: 45000 }); } catch (e) { errs.push('goto ' + e.message.slice(0, 80)); }
      await p.waitForTimeout(path === '/' ? 7200 : 900);
      const cov = new Set();
      const H = await p.evaluate(() => document.documentElement.scrollHeight);
      for (let y = 0; y < H; y += Math.round(d.viewport.height * .8)) {
        await p.evaluate((y) => scrollTo(0, y), y); await p.waitForTimeout(260);
        (await p.evaluate(covered)).forEach((c) => cov.add(c));
      }
      await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(400);
      const a = await p.evaluate(audit);
      a.covered = [...cov];
      if (SHOTS.has(dn)) {
        const name = (path.replace(/^\/|\/$/g, '').replace(/\//g, '_') || 'home');
        await p.screenshot({ path: `${OUT}/shots/${dn.replace(/\W+/g, '-')}--${name}.png`, fullPage: true });
      }
      results.push({ device: dn, path, errs: [...new Set(errs)], ...a });
      const flag = ['overflow', 'clipped', 'tiny', 'targets', 'covered', 'imgs'].filter((k) => a[k].length).map((k) => k + ':' + a[k].length).join(' ');
      console.log(dn.padEnd(20), path.padEnd(36), a.scrollW > a.W ? 'HSCROLL ' + a.scrollW : '', flag, errs.length ? 'ERR:' + errs.length : '');
      await p.close();
    }
    await ctx.close();
    fs.writeFileSync(`${OUT}/matrix-${process.env.TAG || 'all'}.json`, JSON.stringify(results, null, 1));
  }
  await b.close();
})();
