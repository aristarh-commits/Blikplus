#!/usr/bin/env node
/*
 * Экспорт сайта ПКБ БЛИК+ (site/*.html) в JSON для плагина Figma (figma/plugin).
 *   cd figma/tools && npm i && node export.cjs            всё
 *   node export.cjs --only=index,mes                      выборочно (по id страниц)
 *   node export.cjs --no-states --no-ds                   без состояний / без дизайн-системы
 * Результат: figma/data/*.json + figma/data/manifest.json
 */
const http = require('http');
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');
const { chromium } = require('playwright');

const ROOT = path.resolve(__dirname, '../..');
const SITE = path.join(ROOT, 'site');
const OUT = path.resolve(process.argv.find((a) => a.startsWith('--out='))?.slice(6) || path.join(ROOT, 'figma/data'));
const ONLY = (process.argv.find((a) => a.startsWith('--only='))?.slice(7) || '').split(',').filter(Boolean);
const NO_STATES = process.argv.includes('--no-states');
const NO_DS = process.argv.includes('--no-ds');
const WALKER = fs.readFileSync(path.join(__dirname, 'lib/walker.js'), 'utf8');
const MAX_FILE = 14 * 1024 * 1024;

const PAGES = [
  ['index', 'index.html', 'Главная'],
  ['directions', 'directions.html', 'Направления'],
  ['industries', 'industries.html', 'Отрасли'],
  ['approach', 'approach.html', 'Как работаем'],
  ['partnership', 'partnership.html', 'Инженерное партнёрство'],
  ['cases', 'cases.html', 'Решения'],
  ['case-example', 'cases/plan-fact-shift.html', 'Страница решения'],
  ['about', 'about.html', 'О компании'],
  ['careers', 'careers.html', 'Карьера'],
  ['contacts', 'contacts.html', 'Контакты'],
  ['privacy', 'privacy.html', 'Политика данных'],
  ['consent', 'consent.html', 'Согласие на обработку данных'],
  ['404', '404.html', '404'],
  ['electronics', 'directions/electronics.html', 'Электроника и встроенное ПО'],
  ['industrial-automation', 'directions/industrial-automation.html', 'Промышленная автоматизация'],
  ['mes', 'directions/mes.html', 'Производственные системы (MES)'],
  ['consulting', 'directions/consulting.html', 'ИТ-консалтинг'],
  ['business-apps', 'directions/business-apps.html', 'Бизнес-приложения'],
  ['custom-development', 'directions/custom-development.html', 'Заказная разработка'],
  ['analytics', 'directions/analytics.html', 'Сквозная аналитика'],
  ['ai', 'directions/ai.html', 'Искусственный интеллект'],
  ['infrastructure', 'directions/infrastructure.html', 'ИТ-инфраструктура'],
  ['security', 'directions/security.html', 'Информационная безопасность'],
].map(([id, file, title]) => ({ id, file, title }));
const P = Object.fromEntries(PAGES.map((p) => [p.id, p]));

const VIEW = {
  desktop: { width: 1440, height: 900, deviceScaleFactor: 1 },
  mobile: { width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true },
};
const STATES = {
  mega: { page: 'index', title: 'Мега-меню «Направления»', act: async (p) => { await p.evaluate(() => document.querySelector('[data-mega-btn]').click()); } },
  menu: { page: 'index', title: 'Мобильное меню', act: async (p) => { await p.click('[data-burger]'); } },
  modal: { page: 'index', title: 'Окно заявки', act: async (p) => { await p.evaluate(() => window.Blik.openModal('contact', { topic: 'task' })); } },
  career: { page: 'careers', title: 'Отклик на вакансию', act: async (p) => {
    await p.evaluate(() => { const b = document.querySelector('[data-topic="career"][data-vacancy]') || document.querySelector('[data-topic="career"]'); window.Blik.openModal('contact', { topic: 'career', vacancy: b?.dataset.vacancy || '' }); });
  } },
};
const GROUPS = [
  { name: 'desktop-pages', kind: 'desktop', row: 'Страницы', pages: ['index', 'directions', 'industries', 'approach', 'partnership', 'cases', 'case-example', 'about', 'careers', 'contacts', 'privacy', 'consent', '404'] },
  { name: 'desktop-directions', kind: 'desktop', row: 'Направления', pages: ['electronics', 'industrial-automation', 'mes', 'consulting', 'business-apps', 'custom-development', 'analytics', 'ai', 'infrastructure', 'security'] },
  { name: 'desktop-states', kind: 'desktop', row: 'Состояния', states: ['mega', 'modal', 'career'] },
  { name: 'mobile-pages', kind: 'mobile', row: 'Страницы', pages: ['index', 'mes', 'cases', 'about', 'careers', 'contacts', 'directions', 'approach', 'partnership', 'industries', 'case-example', 'privacy', '404'] },
  { name: 'mobile-states', kind: 'mobile', row: 'Состояния', states: ['menu', 'modal', 'career'] },
];
// фрагменты для компонентов дизайн-системы: [страница, селектор, имя, нужно открыть окно заявки]
const COMPONENTS = [
  ['index', '.hero .btn:not(.btn--glass)', 'Кнопка/Основная'],
  ['index', '.hero .btn--glass', 'Кнопка/Стеклянная'],
  ['index', '.hdr .btn--sm', 'Кнопка/Маленькая'],
  ['index', '.spectrum__all .more', 'Ссылка со стрелкой'],
  ['directions', '.drows .row .arrow', 'Круг со стрелкой'],
  ['index', '#about .eyebrow, .eyebrow', 'Надзаголовок'],
  ['directions', '.dfilter .chip[aria-pressed="true"]', 'Чип/Активный'],
  ['directions', '.dfilter .chip[aria-pressed="false"]', 'Чип/Обычный'],
  ['index', '#modal-contact .field:not(.full)', 'Поле/Строка', true],
  ['index', '#modal-contact .field.full', 'Поле/Многострочное', true],
  ['index', '#modal-contact .check', 'Поле/Согласие', true],
  ['index', '.ask__form', 'Форма/Быстрая заявка'],
  ['cases', '.pcard.glass:not(.pcard--feat):not(.pcard--ask)', 'Карточка/Решение'],
  ['directions', '.drows .row', 'Карточка/Направление (строка)'],
  ['index', '.spectrum .band.on', 'Карточка/Группа направлений'],
  ['index', '.glass.card.fmt', 'Карточка/Формат'],
  ['index', '.hdr', 'Шапка'],
  ['index', '.ftr', 'Подвал'],
];
const TEXT_STYLES = [
  ['Display', 'display', 'p'], ['H1', 'h1', 'h1'], ['H2', 'h2', 'h2'], ['H3', 'h3', 'h3'], ['H4', 'h4', 'h4'],
  ['Лид', 'lead', 'p'], ['Текст', '', 'p'], ['Мелкий', 'small', 'p'], ['Надзаголовок', 'eyebrow', 'p'], ['Кнопка', 'btn', 'span'],
];

/* ---------- локальный сервер сайта ---------- */
const MIME = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg', '.json': 'application/json', '.woff2': 'font/woff2' };
function serve() {
  return new Promise((res) => {
    const srv = http.createServer((req, rsp) => {
      let f = path.join(SITE, decodeURIComponent(req.url.split('?')[0]));
      if (!f.startsWith(SITE)) { rsp.writeHead(403); rsp.end(); return; }
      if (fs.existsSync(f) && fs.statSync(f).isDirectory()) f = path.join(f, 'index.html');
      fs.readFile(f, (e, buf) => { if (e) { rsp.writeHead(404); rsp.end(); return; } rsp.writeHead(200, { 'Content-Type': MIME[path.extname(f)] || 'application/octet-stream' }); rsp.end(buf); });
    });
    srv.listen(0, '127.0.0.1', () => res(srv));
  });
}

/* ---------- одна страница ---------- */
async function openPage(ctx, base, file) {
  const p = await ctx.newPage();
  const errs = [];
  p.on('pageerror', (e) => errs.push(e.message));
  await p.goto(base + file, { waitUntil: 'load' });
  await p.evaluate(() => document.fonts.ready);
  await p.waitForTimeout(400);
  // прокрутка — чтобы сработали наблюдатели появления в скриптах страниц
  const H = await p.evaluate(() => document.documentElement.scrollHeight);
  for (let y = 0; y < H; y += 700) { await p.evaluate((yy) => scrollTo(0, yy), y); await p.waitForTimeout(40); }
  await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(300);
  await p.addScriptTag({ content: WALKER });
  const prep = await p.evaluate(() => window.__fx.prepare());
  await p.evaluate(() => scrollTo(0, 0));
  await p.waitForTimeout(500);
  return { p, errs, prep };
}

async function capture(p, res, images, dsf) {
  for (const r of res.rasters) {
    const clip = await p.evaluate((id) => window.__fx.mark(id), r.id);
    if (!clip) continue;
    const tiles = [];
    const maxH = Math.floor(4000 / dsf);
    for (let y = 0; y < clip.h; y += maxH) {
      const h = Math.min(maxH, clip.h - y);
      const small = clip.w * h * dsf * dsf < 25000;
      const buf = await p.screenshot({ fullPage: true, clip: { x: clip.x, y: clip.y + y, width: clip.w, height: h }, type: small ? 'png' : 'jpeg', quality: small ? undefined : 82, animations: 'disabled', caret: 'hide' });
      const id = 'i' + crypto.createHash('sha1').update(buf).digest('hex').slice(0, 12);
      images[id] = buf.toString('base64');
      tiles.push({ id, y, h });
    }
    r.tiles = tiles;
  }
  await p.evaluate(() => window.__fx.unmark());
  // подставить картинки в дерево
  const byId = Object.fromEntries(res.rasters.map((r) => [r.id, r]));
  const fix = (n) => {
    if (n.fills) n.fills = n.fills.map((f) => (f.type === 'IMAGE' && f.rid !== undefined ? { type: 'IMAGE', img: byId[f.rid]?.tiles?.[0]?.id, scaleMode: 'FILL' } : f)).filter((f) => f.type !== 'IMAGE' || f.img);
    if (n.t === 'I') {
      const t = byId[n.rid]?.tiles || [];
      if (t.length === 1) n.img = t[0].id;
      else if (t.length > 1) { n.t = 'F'; n.fills = []; n.ch = t.map((x) => ({ t: 'I', n: 'фрагмент', x: 0, y: x.y, w: n.w, h: x.h, img: x.id })); }
      else n.t = 'R';
    }
    delete n.rid;
    (n.ch || []).forEach(fix);
  };
  fix(res.tree);
}

function countNodes(n) { return 1 + (n.ch || []).reduce((a, c) => a + countNodes(c), 0) + (n.t === 'S' ? Math.min(40, (n.svg.match(/<(path|circle|rect|line|polyline|polygon|ellipse)\b/g) || []).length) : 0); }

async function exportFrame(ctx, base, kind, item) {
  const t0 = Date.now();
  const page = P[item.page || item.id];
  const { p, errs, prep } = await openPage(ctx, base, page.file);
  if (item.act) { await item.act(p); await p.waitForTimeout(900); }
  const res = await p.evaluate((o) => window.__fx.walk(o), { viewport: !!item.act, name: item.title });
  const images = {};
  await capture(p, res, images, VIEW[kind].deviceScaleFactor);
  await p.close();
  const nodes = countNodes(res.tree);
  console.log(`  ${kind} ${item.id.padEnd(22)} ${String(res.tree.w)}×${Math.round(res.tree.h)}  узлов ${nodes}, растров ${res.rasters.length} ${JSON.stringify(res.stats)}  псевдо +${prep.made}/-${prep.reverted}  ${((Date.now() - t0) / 1000).toFixed(1)} с${errs.length ? '  ОШИБКИ: ' + errs.join(' | ') : ''}`);
  return { frame: { id: item.id, title: item.title, file: page.file, state: !!item.act, w: res.tree.w, h: res.tree.h, nodes, node: res.tree }, images };
}

/* ---------- дизайн-система ---------- */
async function exportDesignSystem(browser, base) {
  const ds = { format: 'blik-figma/1', group: 'design-system', kind: 'design-system', tokens: {}, textStyles: [], components: [], images: {} };
  const css = fs.readFileSync(path.join(SITE, 'assets/css/blik.css'), 'utf8');
  const rootBlock = /:root\s*\{([^}]*)\}/.exec(css)[1];
  const vars = [...rootBlock.matchAll(/(--[\w-]+)\s*:\s*([^;]+);/g)].map((m) => [m[1], m[2].trim()]);
  for (const kind of ['desktop', 'mobile']) {
    const ctx = await browser.newContext({ viewport: VIEW[kind], deviceScaleFactor: 1, reducedMotion: 'reduce', isMobile: !!VIEW[kind].isMobile });
    const p = await ctx.newPage();
    await p.goto(base + 'index.html', { waitUntil: 'load' });
    await p.evaluate(() => document.fonts.ready);
    await p.addScriptTag({ content: WALKER });
    const out = await p.evaluate(({ vars, TEXT_STYLES }) => {
      const probe = document.createElement('div'); document.body.appendChild(probe);
      const colors = [], sizes = [];
      const read = (css, prop) => { const e = document.createElement('i'); e.style.cssText = 'position:absolute;display:block;transition:none!important;' + css; document.body.appendChild(e); const v = getComputedStyle(e)[prop]; e.remove(); return v; };
      for (const [name, raw] of vars) {
        if (/^\s*\d+\s+\d+\s+\d+\s*$/.test(raw)) { colors.push({ name, raw, c: window.__fx.color(read(`color:rgb(var(${name}))`, 'color')) }); continue; }
        if (/^(#|rgb|hsl)/.test(raw) || /^var\(--c/.test(raw)) { const c = window.__fx.color(read(`color:var(${name})`, 'color')); if (c) colors.push({ name, raw, c }); continue; }
        if (/rem|px/.test(raw)) sizes.push({ name, raw, px: parseFloat(read(`width:var(${name})`, 'width')) });
      }
      const ts = TEXT_STYLES.map(([name, cls, tag]) => {
        const e = document.createElement(tag); if (cls) e.className = cls; e.textContent = 'Проба'; document.querySelector('main').appendChild(e);
        const cs = getComputedStyle(e); const z = parseFloat(cs.fontSize);
        const r = { name, cls, f: cs.fontFamily.split(',')[0].replace(/["']/g, '').trim(), w: +cs.fontWeight, z: Math.round(z * 100) / 100, lh: Math.round((cs.lineHeight === 'normal' ? z * 1.2 : parseFloat(cs.lineHeight)) * 100) / 100, ls: Math.round((cs.letterSpacing === 'normal' ? 0 : parseFloat(cs.letterSpacing)) * 100) / 100, tc: cs.textTransform === 'uppercase' ? 'UPPER' : null, c: window.__fx.color(cs.color) };
        e.remove(); return r;
      });
      probe.remove();
      return { colors, sizes, ts };
    }, { vars, TEXT_STYLES });
    if (kind === 'desktop') ds.tokens.colors = out.colors;
    ds.tokens['sizes_' + kind] = out.sizes;
    out.ts.forEach((t) => ds.textStyles.push({ ...t, name: (kind === 'desktop' ? 'Десктоп/' : 'Мобильные/') + t.name }));
    await ctx.close();
  }
  // компоненты
  const ctx = await browser.newContext({ viewport: VIEW.desktop, deviceScaleFactor: 2, reducedMotion: 'reduce' });
  const byPage = {};
  COMPONENTS.forEach((c) => (byPage[c[0]] ||= []).push(c));
  for (const [pid, list] of Object.entries(byPage)) {
    for (const modal of [false, true]) {
      const items = list.filter((c) => !!c[3] === modal); if (!items.length) continue;
      const { p } = await openPage(ctx, base, P[pid].file);
      if (modal) { await p.evaluate(() => window.Blik.openModal('contact', { topic: 'task' })); await p.waitForTimeout(800); }
      for (const [, sel, name] of items) {
        const has = await p.evaluate(({ sel, name }) => { const el = document.querySelector(sel); if (!el) return null; window.__fxRes = window.__fx.fragment(el, name); return { n: window.__fxRes.rasters.length }; }, { sel, name });
        if (!has) { console.log('  компонент не найден:', name, sel); continue; }
        const res = await p.evaluate(() => window.__fxRes);
        await capture(p, res, ds.images, 2);
        res.tree.x = 0; res.tree.y = 0;
        ds.components.push({ name, page: pid, node: res.tree, nodes: countNodes(res.tree) });
      }
      await p.close();
    }
  }
  await ctx.close();
  console.log(`  дизайн-система: цветов ${ds.tokens.colors.length}, текстовых стилей ${ds.textStyles.length}, компонентов ${ds.components.length}`);
  return ds;
}

/* ---------- запись файлов ---------- */
function writeJson(name, obj) {
  const f = path.join(OUT, name + '.json');
  const s = JSON.stringify(obj);
  fs.writeFileSync(f, s);
  return s.length;
}

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const srv = await serve();
  const base = `http://127.0.0.1:${srv.address().port}/`;
  const browser = await chromium.launch();
  const manifest = { format: 'blik-figma/1', generated: new Date().toISOString(), site: 'ПКБ БЛИК+', files: [] };
  const old = fs.existsSync(path.join(OUT, 'manifest.json')) && ONLY.length ? JSON.parse(fs.readFileSync(path.join(OUT, 'manifest.json'), 'utf8')) : null;
  try {
    if (!NO_DS && !ONLY.length) {
      console.log('Дизайн-система…');
      const ds = await exportDesignSystem(browser, base);
      const bytes = writeJson('design-system', ds);
      manifest.files.push({ file: 'design-system.json', group: 'design-system', kind: 'design-system', bytes, components: ds.components.map((c) => ({ name: c.name, nodes: c.nodes })) });
    }
    for (const g of GROUPS) {
      const items = g.states ? (NO_STATES ? [] : g.states.map((s) => ({ id: s, ...STATES[s] }))) : g.pages.map((id) => ({ id, title: P[id].title }));
      const sel = ONLY.length ? items.filter((i) => ONLY.includes(i.id)) : items;
      if (!sel.length) continue;
      console.log(`Группа ${g.name}…`);
      const ctx = await browser.newContext({ viewport: { width: VIEW[g.kind].width, height: VIEW[g.kind].height }, deviceScaleFactor: VIEW[g.kind].deviceScaleFactor, isMobile: !!VIEW[g.kind].isMobile, hasTouch: !!VIEW[g.kind].hasTouch, reducedMotion: 'reduce' });
      let part = 1, cur = null;
      const flush = () => {
        if (!cur || !cur.frames.length) return;
        const name = g.name + (part > 1 ? '-' + part : '');
        delete cur.size;
        const bytes = writeJson(name, cur);
        manifest.files.push({ file: name + '.json', group: g.name, kind: g.kind, row: g.row, bytes, frames: cur.frames.map((f) => ({ id: f.id, title: f.title, file: f.file, w: f.w, h: Math.round(f.h), nodes: f.nodes })) });
        console.log(`  → ${name}.json ${(bytes / 1048576).toFixed(1)} МБ`);
        part++; cur = null;
      };
      for (const it of sel) {
        const { frame, images } = await exportFrame(ctx, base, g.kind, it);
        const add = JSON.stringify(frame).length + Object.values(images).reduce((a, s) => a + s.length, 0);
        if (cur && cur.size + add > MAX_FILE) flush();
        if (!cur) cur = { format: 'blik-figma/1', group: g.name, kind: g.kind, row: g.row, width: VIEW[g.kind].width, frames: [], images: {}, size: 0 };
        cur.frames.push(frame); Object.assign(cur.images, images); cur.size += add;
      }
      flush();
      await ctx.close();
    }
  } finally {
    await browser.close(); srv.close();
  }
  if (old) { // выборочный экспорт: старые записи о других файлах сохраняем
    const seen = new Set(manifest.files.map((f) => f.file));
    manifest.files = [...old.files.filter((f) => !seen.has(f.file)), ...manifest.files];
  }
  manifest.totalBytes = manifest.files.reduce((a, f) => a + f.bytes, 0);
  fs.writeFileSync(path.join(OUT, 'manifest.json'), JSON.stringify(manifest, null, 1));
  console.log(`Готово: ${manifest.files.length} файлов, ${(manifest.totalBytes / 1048576).toFixed(1)} МБ → ${OUT}`);
})().catch((e) => { console.error(e); process.exit(1); });
