#!/usr/bin/env node
/*
 * Генератор темы WordPress «pkb-blikplus» из статического сайта site/.
 *
 *   cd wordpress/tools && npm install && node build-theme.mjs        — собрать
 *   node build-theme.mjs --check                                     — проверить, что тема актуальна (код 1, если нет)
 *
 * Что делает (подробно — wordpress/ARCHITECTURE.md, §3):
 *   site/<страница>.html  → views/<вид>.php   (страница целиком; тексты → blik_t(), ссылки → blik_url(), файлы → blik_asset())
 *                         → fields/<вид>.php  (схема текстовых полей: секции, подписи, тексты по умолчанию)
 *   site/partials/*.html  → parts/*.php + fields/_global.php
 *   список страниц        → setup/pages.php;  карточки cases.html → setup/samples.php;  версии файлов → setup/assets.php
 *   site/assets/          → assets/   (шрифты из css/fonts.css — отдельными файлами assets/fonts/*.woff2)
 * Файлы, которые пишутся руками (inc/, parts/dyn/, functions.php, шаблоны WordPress), генератор не трогает.
 */
import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import { fileURLToPath } from 'node:url';
import { parse, parseFragment } from 'parse5';
import { decodeHTML } from 'entities';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const ROOT = path.resolve(HERE, '../..');
const SITE = path.join(ROOT, 'site');
const THEME = path.join(ROOT, 'wordpress/wp-content/themes/pkb-blikplus');
const CHECK = process.argv.includes('--check');

const PHONE_TEXT = ['+7 (962) 760‑01‑76', '+7 (962) 760-01-76'];
const PHONE_HREF = 'tel:+79627600176';
const EMAIL = 'pkb.blik@yandex.ru';

/* ---------------- вспомогательное ---------------- */

const posix = path.posix;
const attrs = (el) => Object.fromEntries((el.attrs || []).map((a) => [a.name, a.value]));
const attr = (el, n) => (el.attrs || []).find((a) => a.name === n)?.value;
const hasAttr = (el, n) => (el.attrs || []).some((a) => a.name === n);
const hash = (s, n = 4) => crypto.createHash('sha1').update(s).digest('hex').slice(0, n);
const phpStr = (s) => "'" + String(s).replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'";
const plain = (html) => decodeHTML(html.replace(/<[^>]+>/g, '')).replace(/[\s ]+/g, ' ').trim();

// сущности → символы (кроме тех, что нужны HTML): в поле редактор видит обычный текст, неразрывный пробел остаётся символом
function decodeSoft(html) {
  return html.replace(/&(#x?[0-9a-f]+|[a-z][a-z0-9]*);/gi, (m, e) => {
    if (/^(lt|gt|amp|quot|#60|#62|#38|#34|#x3c|#x3e|#x26|#x22)$/i.test(e)) return m;
    const d = decodeHTML(m);
    return d === m ? m : d;
  });
}

// в PHP-массив
function phpVal(v, ind = '') {
  if (v === null || v === undefined) return 'null';
  if (typeof v === 'boolean') return v ? 'true' : 'false';
  if (typeof v === 'number') return String(v);
  if (typeof v === 'string') return phpStr(v);
  const next = ind + '  ';
  if (Array.isArray(v)) {
    if (!v.length) return '[]';
    return '[\n' + v.map((x) => next + phpVal(x, next)).join(',\n') + ',\n' + ind + ']';
  }
  const ks = Object.keys(v);
  if (!ks.length) return '[]';
  return '[\n' + ks.map((k) => `${next}${phpStr(k)} => ${phpVal(v[k], next)}`).join(',\n') + ',\n' + ind + ']';
}
const phpFile = (comment, value) => `<?php\n/* ${comment}\n * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs — не правьте руками. */\ndefined( 'ABSPATH' ) || exit;\n\nreturn ${phpVal(value)};\n`;

/* ---------------- страницы сайта ---------------- */

const SKIP_DIRS = new Set(['partials', 'tools', 'assets', 'preview', 'node_modules']);
const pages = [];
(function walk(dir) {
  for (const f of fs.readdirSync(dir, { withFileTypes: true })) {
    if (f.isDirectory()) { if (!SKIP_DIRS.has(f.name)) walk(path.join(dir, f.name)); }
    else if (f.name.endsWith('.html')) pages.push(posix.relative(SITE.split(path.sep).join('/'), path.join(dir, f.name).split(path.sep).join('/')));
  }
})(SITE);
pages.sort();

// страница решения, из которой собран вид «case»; остальные cases/<slug>.html — тексты записей «Решение»
const CASE_TEMPLATE = 'cases/plan-fact-shift.html';
// запись журнала, из которой собран вид «journal-entry»; все journal/<slug>.html (и она тоже) — записи «Журнал»
const JOURNAL_TEMPLATE = 'journal/ai-meetings.html';
function viewOf(rel) {
  rel = rel.replace(/\.html$/, '');
  if (rel === CASE_TEMPLATE.replace(/\.html$/, '')) return 'case';
  if (rel.startsWith('cases/')) return 'case:' + rel.slice('cases/'.length);
  if (rel === JOURNAL_TEMPLATE.replace(/\.html$/, '')) return 'journal-entry';
  if (rel.startsWith('journal/')) return 'journal:' + rel.slice('journal/'.length);
  if (rel.startsWith('directions/')) return 'direction-' + rel.slice('directions/'.length);
  if (rel.includes('/')) throw new Error('Неизвестная вложенная страница: ' + rel);
  return rel;
}

// порядок страниц в админке
const ORDER = ['index', 'directions', 'industries', 'approach', 'partnership', 'cases', 'about', 'journal', 'careers', 'contacts', 'privacy', 'consent'];

/* ---------------- ссылки и файлы ---------------- */

const assetHashes = {};
function assetPhp(p) { return `<?php echo esc_url( blik_asset( ${phpStr(p)} ) ); ?>`; }

/* ---------------- шрифты ---------------- */
// В прототипе шрифты встроены в fonts.css (data URI), чтобы сайт открывался двойным щелчком из файла.
// В теме они — отдельные woff2: браузер скачивает только нужные начертания и наборы символов (unicode-range),
// а fonts.css (≈250 КБ) больше не задерживает первый показ страницы. Имя файла содержит хеш — кеш на год безопасен.
const FONT_FILES = new Map();                                     // 'fonts/<имя>.woff2' → содержимое
const FONT_PRELOAD = [['Golos Text', '400'], ['Unbounded', '300']]; // текст и заголовки первого экрана — <link rel="preload">
const fontPreload = [];
const fontsCss = fs.readFileSync(path.join(SITE, 'assets/css/fonts.css'), 'utf8')
  .replace(/^\/\*[\s\S]*?\*\//, '/* Шрифты SIL Open Font License 1.1 (@fontsource). СГЕНЕРИРОВАНО build-theme.mjs из site/assets/css/fonts.css: файлы шрифтов — в ../fonts/. */')
  .replace(/@font-face\{([^}]*)\}/g, (m, body) => {
    const fam = /font-family:"([^"]+)"/.exec(body)?.[1], w = /font-weight:(\d+)/.exec(body)?.[1];
    const data = /url\(data:font\/woff2;base64,([^)]+)\)/.exec(body);
    if (!fam || !w || !data) return m;
    const buf = Buffer.from(data[1], 'base64');
    const sub = /unicode-range:\s*U\+0301/.test(body) ? 'cyrillic' : 'latin';
    const name = `fonts/${fam.toLowerCase().replace(/\s+/g, '-')}-${w}-${sub}.${hash(buf, 8)}.woff2`;
    FONT_FILES.set(name, buf);
    if (FONT_PRELOAD.some(([f, fw]) => f === fam && fw === w)) fontPreload.push(name);
    return m.replace(data[0], `url(../${name})`);
  });

function mapUrl(value, dir, ctx) {
  if (!value || value.startsWith('#') || /^(https?:|data:|javascript:)/i.test(value)) return null;
  if (value === PHONE_HREF) return `<?php echo esc_attr( blik_phone_href() ); ?>`;
  if (value === 'mailto:' + EMAIL) return `mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>`;
  if (/^(tel|mailto):/i.test(value)) return null;
  const [p, hashPart] = value.split('#');
  const anchor = hashPart !== undefined ? '#' + hashPart : '';
  const target = posix.normalize(posix.join(dir, p));
  if (target.startsWith('assets/')) return assetPhp(target.slice('assets/'.length));
  if (target.endsWith('.html')) {
    if (!pages.includes(target)) ctx.warn(`ссылка на несуществующую страницу: ${value}`);
    // ссылка на решение — на его запись (blik_url понимает «case:<slug>»)
    const v = target.startsWith('cases/') ? 'case:' + target.slice('cases/'.length, -'.html'.length)
      : target.startsWith('journal/') ? 'journal:' + target.slice('journal/'.length, -'.html'.length) : viewOf(target);
    ctx.links.add(v);
    return `<?php echo esc_url( blik_url( ${phpStr(v + anchor)} ) ); ?>`;
  }
  ctx.warn(`непонятная ссылка: ${value}`);
  return null;
}

// атрибуты в открывающих тегах готового шаблона (вставки генератора — только в тексте между тегами)
function rewriteAttrs(html, dir, ctx, { partial = false } = {}) {
  return html.replace(/<([a-z][a-z0-9-]*)(\s[^<>]*)?>/gi, (tag, name, rest = '') => {
    if (!rest) return tag;
    let current = false;
    // src-file — видео знака для просмотра из файла: в теме не нужно
    rest = rest.replace(/\ssrc-file="[^"]*"/, '');
    // src-small — облегчённое видео знака на главной (<blik-transition>)
    rest = rest.replace(/(\s)(href|src|src-small|poster|data-src|action)="([^"<]*)"/g, (m, sp, an, value) => {
      const val = value.replaceAll('{{root}}', '');
      const mapped = mapUrl(val, dir, ctx);
      if (mapped === null) return m;
      let out = `${sp}${an}="${mapped}"`;
      // общие блоки: aria-current у ссылки на текущую страницу (как sync.mjs)
      if (partial && an === 'href' && val.endsWith('.html') && !val.includes('#') && !/aria-current/.test(rest)) {
        out += `<?php blik_aria_current( ${phpStr(viewOf(posix.normalize(val)))} ); ?>`;
        current = true;
      }
      return out;
    });
    // пункт главного меню текущего раздела — если ссылка уже не отмечена как текущая страница
    if (partial) rest = rest.replace(/data-nav="([\w-]+)"/, (m, s) => current ? `${m}<?php blik_nav_current( ${phpStr(s)}, ${phpStr(viewOfNav(rest))} ); ?>` : `${m}<?php blik_nav_current( ${phpStr(s)} ); ?>`);
    // кнопки «скопировать»
    rest = rest.replace(/data-copy="([^"]*)"/g, (m, v) => {
      if (PHONE_TEXT.includes(v)) return `data-copy="<?php echo esc_attr( blik_opt( 'phone' ) ); ?>"`;
      if (v === EMAIL) return `data-copy="<?php echo esc_attr( blik_opt( 'email' ) ); ?>"`;
      return m;
    });
    return `<${name}${rest}>`;
  });
}
// вид, на который ведёт ссылка тега (для пары aria-current + data-nav)
function viewOfNav(rest) {
  const m = rest.match(/blik_url\( '([\w-]+)/);
  return m ? m[1] : '';
}

/* ---------------- тексты → поля ---------------- */

const INLINE = new Set(['em', 'b', 'strong', 'i', 'br', 'small', 'sup', 'sub', 'wbr', 'span', 'abbr', 'mark', 's', 'u', 'q']);
const SKIP_TAGS = new Set(['script', 'style', 'svg', 'textarea', 'template', 'noscript', 'title', 'head', 'select', 'iframe', 'canvas', 'video', 'audio', 'picture', 'img', 'input']);
const SECTION_TAGS = new Set(['section', 'header', 'footer', 'nav', 'aside', 'article']);

function isInline(el) {
  if (!el.tagName || !INLINE.has(el.tagName)) return false;
  for (const a of el.attrs) if (a.name !== 'class' && a.name !== 'title') return false;
  return el.childNodes.every((c) => c.nodeName === '#text' || isInline(c));
}

const MODE_NOTE = { lead: ' — для заявки', career: ' — для отклика на вакансию' };
function kindOf(el, run) {
  const t = el.tagName, cls = attr(el, 'class') || '';
  // вариант текста для режима окна (data-mode="lead|career") — подпись по родителю + режим
  const mode = attr(el, 'data-mode');
  if (MODE_NOTE[mode] && el.parentNode?.tagName) {
    const up = el.parentNode.tagName === 'span' && el.parentNode.parentNode?.tagName ? el.parentNode.parentNode : el.parentNode;
    return kindOf(up, run) + (MODE_NOTE[mode] || '');
  }
  if (hasAttr(el, 'data-count')) return 'Число';
  if (t === 'h1') return 'Главный заголовок';
  if (t === 'h2') return 'Заголовок';
  if (/^h[3-6]$/.test(t)) return 'Подзаголовок';
  if (t === 'p') return /\beyebrow\b/.test(cls) ? 'Надзаголовок' : /\blead\b/.test(cls) ? 'Вводный текст' : 'Текст';
  if (t === 'li') return 'Пункт';
  if (t === 'dt') return 'Название';
  if (t === 'dd') return 'Значение';
  if (t === 'button' || (t === 'a' && /\b(btn|more)\b/.test(cls))) return 'Кнопка';
  if (t === 'a') return 'Ссылка';
  if (t === 'th' || t === 'td') return 'Ячейка';
  if (t === 'figcaption' || t === 'caption') return 'Подпись';
  if (t === 'label' || el.parentNode?.tagName === 'label') return 'Подпись поля';
  if (t === 'blockquote' || t === 'q') return 'Цитата';
  return 'Подпись';
}

/*
 * Разбор одной страницы или общего блока.
 *   src      — исходный HTML
 *   opts.rel — путь страницы относительно site/ (для ссылок), opts.view — вид, opts.partial — имя общего блока
 * Возвращает { php, sections, meta }
 */
function transform(src, opts) {
  const ctx = { warn: (m) => console.warn(`! ${opts.rel}: ${m}`), links: new Set() };
  const dir = opts.partial ? '' : posix.dirname(opts.rel);
  const edits = [];   // { s, e, text }
  const cuts = [];    // диапазоны, внутри которых тексты не ищем
  const add = (s, e, text) => edits.push({ s, e, text });

  // 1. общие блоки и динамические части — заменяются целиком
  if (!opts.partial) {
    for (const m of src.matchAll(/<!-- @([\w-]+) -->[\s\S]*?<!-- \/@\1 -->/g)) {
      add(m.index, m.index + m[0].length, `<?php blik_part( ${phpStr(m[1])} ); ?>`);
      cuts.push([m.index, m.index + m[0].length]);
    }
  }
  for (const m of src.matchAll(/<!-- wp:part ([\w-]+) -->[\s\S]*?<!-- \/wp:part -->/g)) {
    add(m.index, m.index + m[0].length, `<?php blik_part( ${phpStr(m[1])} ); ?>`);
    cuts.push([m.index, m.index + m[0].length]);
  }
  const inCut = (s) => cuts.some(([a, b]) => s >= a && s < b);

  const doc = opts.partial ? parseFragment(src, { sourceCodeLocationInfo: true }) : parse(src, { sourceCodeLocationInfo: true });

  // id → элемент (для подписей секций)
  const byId = {};
  (function idx(n) { if (n.attrs) { const id = attr(n, 'id'); if (id) byId[id] = n; } (n.childNodes || []).forEach(idx); if (n.content) idx(n.content); })(doc);

  // 2. <head>: title и description уходят в SEO
  const meta = {};
  if (!opts.partial) {
    const head = doc.childNodes.find((n) => n.tagName === 'html')?.childNodes.find((n) => n.tagName === 'head');
    for (const n of head?.childNodes || []) {
      const L = n.sourceCodeLocation; if (!L) continue;
      if (n.tagName === 'title') { meta.title = plain(src.slice(L.startTag.endOffset, L.endTag.startOffset)); add(L.startOffset, eol(L.endOffset), ''); }
      if (n.tagName === 'meta' && attr(n, 'name') === 'description') { meta.description = decodeHTML(attr(n, 'content') || '').replace(/ /g, ' '); add(L.startOffset, eol(L.endOffset), ''); }
    }
    const body = doc.childNodes.find((n) => n.tagName === 'html')?.childNodes.find((n) => n.tagName === 'body');
    meta.section = attr(body, 'data-page') || '';
    const bl = body.sourceCodeLocation;
    add(bl.startTag.endOffset, bl.startTag.endOffset, `\n<?php wp_body_open(); ?>`);
    // wp_footer — перед </body>
    const close = src.lastIndexOf('</body>');
    add(close, close, `<?php wp_footer(); ?>\n`);
  }
  function eol(i) { return src[i] === '\n' ? i + 1 : i; }

  // 3. секции
  const sections = new Map(); // id → { id, label, fields: [] }
  let anon = 0;
  const secCache = new Map();
  function sectionFor(el) {
    for (let p = el; p && p.tagName; p = p.parentNode) {
      if (secCache.has(p)) return secCache.get(p);
      const cls = attr(p, 'class') || '';
      if (opts.partial && /\bmodal\b/.test(cls)) return remember(p, sec('modal', 'Окно заявки'));
      if (!opts.partial && (SECTION_TAGS.has(p.tagName) || /\b(phero|hero)\b/.test(cls))) {
        const lb = attr(p, 'aria-labelledby');
        const id = attr(p, 'id') || (lb ? lb.split(' ')[0] : null) || `s${++anon}`;
        let label = '';
        if (lb && byId[lb.split(' ')[0]]) label = textOf(byId[lb.split(' ')[0]]);
        if (!label) { const h = findFirst(p, (n) => /^h[1-3]$/.test(n.tagName)); if (h) label = textOf(h); }
        if (!label) label = attr(p, 'aria-label') || 'Блок';
        return remember(p, sec(id, label));
      }
    }
    if (opts.partial) return sec(opts.partial, { header: 'Шапка и меню', footer: 'Подвал', cta: 'Блок «Заявка» внизу страниц' }[opts.partial] || opts.partial);
    return sec('page', 'Прочее');
  }
  function remember(p, s) { secCache.set(p, s); return s; }
  function sec(id, label) {
    if (!sections.has(id)) sections.set(id, { id, label: label.replace(/\s+/g, ' ').trim(), fields: [] });
    return sections.get(id);
  }
  function findFirst(n, f) { for (const c of n.childNodes || []) { if (c.tagName && f(c)) return c; const r = c.tagName && findFirst(c, f); if (r) return r; } return null; }
  // подпись секции: надзаголовок <small> отделяется точкой («Для договоров и счетов · Реквизиты компании»)
  function textOf(n) { const L = n.sourceCodeLocation; return L ? plain(src.slice(L.startTag ? L.startTag.endOffset : L.startOffset, L.endTag ? L.endTag.startOffset : L.endOffset).replace(/<\/small>\s*/gi, '</small> · ')).replace(/^· |· $/g, '').trim() : ''; }

  // 4. обход: тексты → поля
  const keys = new Set();
  function walk(el) {
    if (!el.tagName) return;
    const L = el.sourceCodeLocation;
    if (!L || inCut(L.startOffset)) return;
    if (SKIP_TAGS.has(el.tagName)) return;
    // aria-hidden: подписи схем и украшения — не поля; меню и окно заявки скрыты только до открытия — поля
    if (attr(el, 'aria-hidden') === 'true' && attr(el, 'role') !== 'dialog' && !/\b(modal|menu)\b/.test(attr(el, 'class') || '')) return;
    if (hasAttr(el, 'data-wp-skip') || hasAttr(el, 'data-year')) return;
    if (hasAttr(el, 'data-proto')) { add(lineStart(L.startOffset), eol(L.endOffset), ''); return; }
    children(el);
  }
  function lineStart(i) { let j = i; while (j > 0 && (src[j - 1] === ' ' || src[j - 1] === '\t')) j--; return src[j - 1] === '\n' ? j : i; }
  function children(el) {
    let run = [];
    const flush = () => { if (run.length) handleRun(run, el); run = []; };
    for (const c of el.childNodes || []) {
      if (c.nodeName === '#text') run.push(c);
      else if (c.nodeName === '#comment') flush();
      else if (isInline(c)) run.push(c);
      else { flush(); walk(c); }
    }
    flush();
  }
  function handleRun(run, parent) {
    const direct = run.some((n) => n.nodeName === '#text' && /[\p{L}\p{N}]/u.test(decodeHTML(n.value)));
    // рамка заглушки <span class="ph"> — часть поля: редактор снимает её вместе с текстом
    const ph = run.some((n) => n.tagName === 'span' && /\bph\b/.test(attr(n, 'class') || ''));
    if (!direct && !ph) { for (const n of run) if (n.tagName) { if (inCut(n.sourceCodeLocation.startOffset)) continue; children(n); } return; }
    let s = run[0].sourceCodeLocation.startOffset, e = run.at(-1).sourceCodeLocation.endOffset;
    if (inCut(s)) return;
    const raw = src.slice(s, e);
    s += raw.length - raw.trimStart().length; e -= raw.length - raw.trimEnd().length;
    const html = src.slice(s, e);
    const text = plain(html);
    if (!text) return;
    // номера пунктов «01», «02» и знаки без букв — не поля (кроме счётчиков data-count)
    if (!/\p{L}/u.test(text) && !hasAttr(parent, 'data-count') && text.length <= 3) return;
    if (PHONE_TEXT.includes(text)) { add(s, e, `<?php echo esc_html( blik_opt( 'phone' ) ); ?>`); return; }
    if (text === EMAIL) { add(s, e, `<?php echo esc_html( blik_opt( 'email' ) ); ?>`); return; }
    let def = decodeSoft(html).replace(/\s*\n\s*/g, ' ');
    for (const p of PHONE_TEXT) def = def.replaceAll(p, '{phone}');
    def = def.replaceAll(EMAIL, '{email}');
    const section = sectionFor(parent);
    let key = `${section.id}.${parent.tagName}-${hash(text)}`, k = key, i = 2;
    while (keys.has(k)) k = `${key}-${i++}`;
    keys.add(k);
    const field = { key: k, label: kindOf(parent, run), multiline: text.length > 90 || /<br\b/i.test(html), default: def };
    if (attr(parent, 'data-wp-bind') === 'title') field.bind = 'title';
    section.fields.push(field);
    add(s, e, `<?php blik_t( ${phpStr(k)}${opts.partial ? ", '_global'" : ''} ); ?>`);
  }

  const startEl = opts.partial ? doc : doc.childNodes.find((n) => n.tagName === 'html')?.childNodes.find((n) => n.tagName === 'body');
  if (opts.partial) children(doc); else walk(startEl);

  // 5. применяем правки с конца
  edits.sort((a, b) => b.s - a.s || b.e - a.e);
  let out = src;
  let lastStart = Infinity;
  for (const ed of edits) {
    if (ed.e > lastStart) { ctx.warn(`пересечение правок в ${ed.s}–${ed.e}`); continue; }
    out = out.slice(0, ed.s) + ed.text + out.slice(ed.e);
    lastStart = ed.s;
  }
  out = rewriteAttrs(out, dir, ctx, { partial: !!opts.partial });
  // контакты в остальных атрибутах (aria-label и т. п.) — тоже из настроек
  out = out.replace(/="([^"<]*)"/g, (m, v) => {
    let r = v;
    for (const p of PHONE_TEXT) r = r.replaceAll(p, `<?php echo esc_attr( blik_opt( 'phone' ) ); ?>`);
    r = r.replaceAll(EMAIL, `<?php echo esc_attr( blik_opt( 'email' ) ); ?>`);
    return r === v ? m : `="${r}"`;
  });
  for (const p of [...PHONE_TEXT, EMAIL]) if (out.includes(p)) ctx.warn(`осталось «${p}» вне настроек`);
  return { php: out, sections: [...sections.values()].filter((s) => s.fields.length), meta, links: ctx.links };
}

/* ---------------- сборка ---------------- */

const outFiles = new Map(); // путь в теме → содержимое
const put = (rel, content) => outFiles.set(rel, content);
const header = (what) => `<?php /* ${what}\n * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>\n`;

// общие блоки
const globalSections = [];
for (const name of ['head', 'header', 'cta', 'footer']) {
  const src = fs.readFileSync(path.join(SITE, 'partials', name + '.html'), 'utf8').trimEnd() + '\n';
  const r = transform(src, { rel: `partials/${name}.html`, view: '_global', partial: name });
  let php = r.php;
  if (name === 'head') {
    php = php.replace(/<meta name="robots"[^>]*>\n?/, '');
    php = `<?php if ( function_exists( 'blik_seo_head' ) ) { blik_seo_head(); } else { blik_fallback_title(); } ?>\n` + php + `<?php wp_head(); ?>\n`;
    // шрифты первого экрана грузятся параллельно со стилями (адрес — ровно как в fonts.css, без ?v=)
    const pre = fontPreload.map((f) => `<link rel="preload" href="${assetPhp(f)}" as="font" type="font/woff2" crossorigin>\n`).join('');
    php = php.replace(/<link rel="stylesheet" href="[^"]*'css\/fonts\.css'/, (m) => pre + m);
    if (fontPreload.length && !php.includes('rel="preload"')) throw new Error('head: не нашёл подключение fonts.css');
  }
  if (name === 'footer') {
    php = php.replace(/(<script src="[^"]*blik_asset\( 'js\/blik\.js' \)[^"]*"><\/script>)/, `<?php blik_front_config(); ?>\n$1`);
    if (!php.includes('blik_front_config')) throw new Error('footer: не нашёл подключение blik.js');
  }
  put(`parts/${name}.php`, header(`Общий блок «${name}»`) + php);
  globalSections.push(...r.sections);
}
// сообщения формы — тоже общие тексты (в вёрстке их нет, их показывает blik.js)
globalSections.push({ id: 'form', label: 'Сообщения формы заявки', fields: [
  { key: 'form.done-title', label: 'Заголовок после отправки', multiline: false, default: 'Спасибо! Заявка у нас' },
  { key: 'form.done-text', label: 'Текст после отправки', multiline: true, default: 'Ответим в течение 1 рабочего дня. Если вопрос срочный — позвоните: {phone}' },
  { key: 'form.fail', label: 'Ошибка отправки', multiline: true, default: 'Не получилось отправить заявку. Попробуйте ещё раз или позвоните: {phone}' },
] });
put('fields/_global.php', phpFile('Общие блоки: шапка, подвал, заявка, окно заявки, сообщения формы', { view: '_global', title: 'Общие блоки', sections: globalSections }));

// страницы
const manifest = [];
let samples = [];
let vacancies = [];
const report = [];
const caseSrc = new Map(); // slug → site/cases/<slug>.html (кроме шаблона)
let caseTemplate = null;    // секции и поля вида «case»
const journalSrc = [];      // все записи журнала (site/journal/*.html)
for (const rel of pages) {
  const view = viewOf(rel);
  if (view.startsWith('case:')) { caseSrc.set(view.slice('case:'.length), rel); continue; }
  if (view.startsWith('journal:')) { journalSrc.push(rel); continue; }
  const src = fs.readFileSync(path.join(SITE, rel), 'utf8');
  const r = transform(src, { rel, view });
  if (view === 'case') {
    caseTemplate = r.sections;
    // цвет луча страницы — по группе записи
    r.php = r.php.replace(/(<body[^>]*\bstyle="--beam: var\(--c)\d(\)")/, (m, a, b) => `${a}<?php echo esc_attr( blik_case_beam() ); ?>${b}`);
    if (!r.php.includes('blik_case_beam')) throw new Error(`${rel}: не нашёл --beam в <body>`);
    put('parts/case-scheme.php', caseScheme(src, rel));
  }
  if (view === 'journal-entry') {
    journalSrc.push(rel);
    // цвет света страницы — по сцене записи
    r.php = r.php.replace(/(<body[^>]*\bstyle="--beam: var\(--c)\d(\)")/, (m, a, b) => `${a}<?php echo esc_attr( blik_journal_beam() ); ?>${b}`);
    if (!r.php.includes('blik_journal_beam')) throw new Error(`${rel}: не нашёл --beam в <body>`);
  }
  put(`views/${view}.php`, header(`Вид «${view}» — из site/${rel}`) + r.php);
  const title = view === 'index' ? 'Главная' : (r.meta.title || view).split(' — ')[0].replace(/\s+/g, ' ').trim();
  put(`fields/${view}.php`, phpFile(`Тексты: ${title} (site/${rel})`, { view, title, sections: r.sections }));
  const n = r.sections.reduce((a, s) => a + s.fields.length, 0);
  report.push(`${view.padEnd(32)} ${String(n).padStart(4)} полей, секций ${r.sections.length}`);
  if (view === 'case' || view === '404' || view === 'journal-entry') continue;
  const isDir = view.startsWith('direction-');
  manifest.push({
    view,
    slug: view === 'index' ? '' : isDir ? view.slice('direction-'.length) : view,
    parent: isDir ? 'directions' : null,
    title,
    front: view === 'index',
    order: isDir ? 100 + pages.filter((p) => p.startsWith('directions/')).indexOf(rel) : (ORDER.indexOf(view) + 1 || 50),
    section: r.meta.section,
    seo_title: r.meta.title || '',
    seo_desc: r.meta.description || '',
  });
  if (view === 'cases') samples = readSamples(src);
  if (view === 'careers') vacancies = readVacancies(src);
}
// решения: тексты страниц cases/<slug>.html → правки полей вида «case» у записи (по порядку полей в секции)
for (const s of samples) {
  const rel = caseSrc.get(s.slug);
  if (!rel) {
    if ('cases/' + s.slug + '.html' !== CASE_TEMPLATE) console.warn(`! cases.html: у карточки «${s.slug}» нет страницы cases/${s.slug}.html`);
    continue;
  }
  caseSrc.delete(s.slug);
  const r = transform(fs.readFileSync(path.join(SITE, rel), 'utf8'), { rel, view: 'case' });
  s.fields = caseFields(rel, r.sections);
  s.seo_desc = r.meta.description || '';
}
for (const rel of caseSrc.values()) console.warn(`! ${rel}: нет карточки на cases.html — страница в WordPress не попадёт`);
const tplSample = samples.find((s) => 'cases/' + s.slug + '.html' === CASE_TEMPLATE);
if (tplSample) tplSample.seo_desc = special_desc(CASE_TEMPLATE);

function special_desc(rel) {
  return decodeHTML((fs.readFileSync(path.join(SITE, rel), 'utf8').match(/<meta name="description" content="([^"]*)"/) || [])[1] || '').replace(/\u00a0/g, ' ');
}

// поля решения против шаблона: та же разметка, другие тексты; в записи храним только отличия
function caseFields(rel, secs) {
  if (!caseTemplate) throw new Error('нет шаблона решения ' + CASE_TEMPLATE);
  const tpl = new Map(caseTemplate.map((x) => [x.id, x]));
  const out = {};
  if (secs.length !== caseTemplate.length) throw new Error(`${rel}: секций ${secs.length}, в шаблоне ${CASE_TEMPLATE} — ${caseTemplate.length}`);
  for (const sec of secs) {
    const t = tpl.get(sec.id);
    if (!t || t.fields.length !== sec.fields.length) throw new Error(`${rel}: секция «${sec.label}» (${sec.id}) не совпадает с шаблоном ${CASE_TEMPLATE}: полей ${sec.fields.length}, в шаблоне ${t ? t.fields.length : 'нет секции'}`);
    sec.fields.forEach((f, i) => {
      const tf = t.fields[i];
      if (tf.bind === 'title') return; // заголовок — из записи
      if (f.default !== tf.default) out[tf.key] = f.default;
    });
  }
  return out;
}

// схема «было / стало» шаблона — только у его записи (у остальных решений схемы нет)
function caseScheme(src, rel) {
  const m = src.match(/<!-- wp:part case-scheme -->([\s\S]*?)<!-- \/wp:part -->/);
  if (!m) throw new Error(`${rel}: нет схемы (<!-- wp:part case-scheme -->)`);
  const ctx = { warn: (x) => console.warn(`! ${rel}: ${x}`), links: new Set() };
  const slug = posix.basename(CASE_TEMPLATE, '.html');
  return `<?php /* Схема «было / стало» решения «${slug}» — из site/${rel}\n * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit;\n`
    + `if ( ${phpStr(slug)} !== get_post_field( 'post_name', get_queried_object_id() ) ) {\n\treturn;\n} ?>\n`
    + rewriteAttrs(m[1].replace(/^\n/, ''), posix.dirname(rel), ctx);
}

// служебные виды: раздел (data-page) для подсветки меню
const special = {};
for (const rel of [CASE_TEMPLATE, JOURNAL_TEMPLATE, '404.html']) {
  const src = fs.readFileSync(path.join(SITE, rel), 'utf8');
  const v = viewOf(rel);
  special[v] = { section: (src.match(/<body[^>]*\bdata-page="([^"]+)"/) || [])[1] || '', seo_title: plain((src.match(/<title>([\s\S]*?)<\/title>/) || [])[1] || ''), seo_desc: decodeHTML((src.match(/<meta name="description" content="([^"]*)"/) || [])[1] || '') };
}
manifest.sort((a, b) => (a.parent ? 1 : 0) - (b.parent ? 1 : 0) || a.order - b.order);
put('setup/pages.php', phpFile('Страницы сайта: wp blik setup создаёт их по этому списку', { pages: manifest, special }));
put('setup/samples.php', phpFile('Решения из карточек site/cases.html и страниц site/cases/<slug>.html (создаются при первом запуске; fields — тексты страницы)', samples));
put('setup/vacancies.php', phpFile('Вакансии из site/careers.html (создаются один раз при первом запуске — черновиками)', vacancies));

/* ---------------- журнал ---------------- */
// Каждая site/journal/<slug>.html → запись «Журнал»: заголовок, рубрика, дата, анонс, сцена, текст (post_content).
// Сцены первого экрана (<!-- wp:part journal-scene --> с data-scene="имя") → parts/scene-<имя>.php.
// В тексте записи контакты и ссылки на страницы — метками: {email}, {phone}, {phone_href}, {url-<вид>} (blik_journal_tokens).
const scenes = new Map();
const listSrc = fs.readFileSync(path.join(SITE, 'journal.html'), 'utf8');
const journal = journalSrc.map((rel) => readJournal(rel)).sort((a, b) => a.order - b.order);
for (const [name, php] of scenes) put(`parts/scene-${name}.php`, header(`Сцена первого экрана записи журнала «${name}»`) + php + '\n');
put('setup/journal.php', phpFile('Записи журнала из site/journal/<slug>.html (создаются по одному разу; body — текст записи)', journal));

function readJournal(rel) {
  const src = fs.readFileSync(path.join(SITE, rel), 'utf8');
  const ctx = { warn: (x) => console.warn(`! ${rel}: ${x}`), links: new Set() };
  const part = (name) => {
    const m = src.match(new RegExp(`<!-- wp:part ${name} -->([\\s\\S]*?)<!-- \\/wp:part -->`));
    if (!m) throw new Error(`${rel}: нет <!-- wp:part ${name} -->`);
    return m[1];
  };
  const slug = posix.basename(rel, '.html');
  const scene = part('journal-scene');
  const sceneName = (scene.match(/data-scene="([a-z0-9-]+)"/) || [])[1] || '';
  if (sceneName) {
    const php = rewriteAttrs(scene.replace(/^\s*\n/, '').replace(/\s+$/, '').replace(/^ {6}/gm, ''), posix.dirname(rel), ctx);
    if (scenes.has(sceneName) && scenes.get(sceneName) !== php) ctx.warn(`сцена «${sceneName}» отличается от такой же сцены в другой записи — беру первую`);
    else scenes.set(sceneName, php);
  }
  const meta = part('journal-meta');
  const date = (meta.match(/datetime="(\d{4}-\d{2}-\d{2})"/) || [])[1];
  if (!date) throw new Error(`${rel}: нет даты (<time datetime>) в journal-meta`);
  const lead = part('journal-lead').match(/<p[^>]*>([\s\S]*?)<\/p>/);
  const pos = listSrc.indexOf(`href="journal/${slug}.html"`);
  if (pos < 0) ctx.warn('нет карточки в journal.html');
  return {
    slug,
    title: plain(part('journal-title')),
    kicker: plain((meta.match(/class="jtag">([\s\S]*?)<\/span>/) || [])[1] || ''),
    date,
    scene: sceneName,
    excerpt: lead ? plain(lead[1]) : '',
    body: journalBody(part('journal-body'), posix.dirname(rel), ctx),
    seo_desc: special_desc(rel),
    order: pos < 0 ? 999 : pos,
  };
}
function journalBody(html, dir, ctx) {
  let out = html.replace(/^\n+|\s+$/g, '').replace(/^ {10}/gm, '');
  out = out.replace(/(href|src)="([^"]+)"/g, (m, at, v) => {
    if (v === PHONE_HREF) return 'href="{phone_href}"';
    if (v.startsWith('mailto:' + EMAIL)) return `href="mailto:{email}${v.slice(('mailto:' + EMAIL).length)}"`;
    if (/^(https?:|mailto:|tel:|#|data:)/.test(v)) return m;
    const [p, a] = v.split('#');
    const target = posix.normalize(posix.join(dir, p));
    // файлы сайта (картинки, PDF) — из темы, с версией
    if (target.startsWith('assets/')) {
      if (!fs.existsSync(path.join(SITE, target))) ctx.warn(`нет файла: ${v}`);
      return `${at}="{asset-${target.slice('assets/'.length)}}"`;
    }
    if (at === 'src' || !target.endsWith('.html') || !pages.includes(target)) { ctx.warn(`ссылка в тексте записи: ${v}`); return m; }
    const view = target.startsWith('cases/') ? 'case~' + posix.basename(target, '.html') : target.startsWith('journal/') ? 'journal~' + posix.basename(target, '.html') : viewOf(target);
    return `href="{url-${view}${a ? '#' + a : ''}}"`;
  });
  for (const p of PHONE_TEXT) out = out.replaceAll(p, '{phone}');
  return out.replaceAll(EMAIL, '{email}');
}

// карточки проектов → примеры записей
function readSamples(src) {
  const m = src.match(/<!-- wp:part cases-list -->([\s\S]*?)<!-- \/wp:part -->/);
  const part = m ? m[1] : (src.match(/<div class="pgrid"[^>]*>([\s\S]*?)<div class="pcard pcard--ask/) || [])[1];
  if (!part) { console.warn('! cases.html: не нашёл карточки проектов'); return []; }
  const frag = parseFragment(part, { sourceCodeLocationInfo: true });
  const out = [];
  let order = 0;
  (function find(n) {
    for (const c of n.childNodes || []) {
      if (c.tagName === 'a' && /\bpcard\b/.test(attr(c, 'class') || '')) out.push(card(c, part, ++order));
      else if (c.tagName) find(c);
    }
  })(frag);
  return out;
}
function card(a, src, order) {
  const html = (n) => { const L = n.sourceCodeLocation; return decodeSoft(src.slice(L.startTag.endOffset, L.endTag.startOffset)).replace(/\s*\n\s*/g, ' ').trim(); };
  const q = (f) => { let r = null; (function s(n) { for (const c of n.childNodes || []) { if (r) return; if (c.tagName && f(c)) r = c; else if (c.tagName) s(c); } })(a); return r; };
  const cover = q((n) => n.tagName === 'svg' && hasAttr(n, 'data-cover'));
  const badge = q((n) => /\bpcard__badge\b/.test(attr(n, 'class') || ''));
  const h3 = q((n) => n.tagName === 'h3');
  const body = q((n) => /\bpcard__body\b/.test(attr(n, 'class') || ''));
  const summary = body.childNodes.find((n) => n.tagName === 'p' && !attr(n, 'class'));
  const tags = q((n) => /\bpcard__tags\b/.test(attr(n, 'class') || ''));
  const foot = q((n) => /\bpcard__foot\b/.test(attr(n, 'class') || ''));
  const client = foot && q((n) => n.tagName === 'span' && /^Заказчик:/.test(plain(src.slice(n.sourceCodeLocation.startOffset, n.sourceCodeLocation.endOffset))));
  const seed = attr(cover, 'data-seed');
  return {
    slug: seed,
    title: plain(html(h3)).replace(/ /g, (m) => m),
    title_html: html(h3),
    group: attr(a, 'data-group'),
    summary: summary ? html(summary) : '',
    tags: tags ? tags.childNodes.filter((n) => n.tagName === 'li').map((li) => decodeSoft(html(li))) : [],
    cover: attr(cover, 'data-cover'),
    seed,
    client: client ? html(client).replace(/^Заказчик:\s*/, '') : '',
    featured: /\bpcard--feat\b/.test(attr(a, 'class') || ''),
    badge: badge ? plain(html(badge)) : '',
    order,
  };
}

// вакансии careers.html → примеры-черновики: текст без разметки, неразрывные пробелы — символами
function readVacancies(src) {
  const m = src.match(/<!-- wp:part vacancies -->([\s\S]*?)<!-- \/wp:part -->/);
  if (!m) { console.warn('! careers.html: не нашёл вакансии (<!-- wp:part vacancies -->)'); return []; }
  const part = m[1];
  const text = (n) => { const L = n.sourceCodeLocation; return decodeHTML(part.slice(L.startTag.endOffset, L.endTag.startOffset).replace(/<[^>]+>/g, '')).replace(/[ \t\r\n]+/g, ' ').trim(); };
  const cls = (n, c) => new RegExp(`\\b${c}\\b`).test(attr(n, 'class') || '');
  const find = (root, f, all = []) => { for (const c of root.childNodes || []) { if (!c.tagName) continue; if (f(c)) all.push(c); find(c, f, all); } return all; };
  const lis = (col) => (col ? find(col, (n) => n.tagName === 'li').map(text) : []);
  let order = 0;
  return find(parseFragment(part, { sourceCodeLocationInfo: true }), (n) => n.tagName === 'article' && cls(n, 'job')).map((a) => {
    const q = (f) => find(a, f)[0];
    const meta = q((n) => cls(n, 'job__meta'));
    const metaLi = meta ? meta.childNodes.filter((n) => n.tagName === 'li') : [];
    const pay = metaLi.find((n) => cls(n, 'job__pay'));
    const rest = metaLi.filter((n) => n !== pay);
    return {
      title: text(q((n) => cls(n, 'job__t'))),
      group: attr(a, 'data-group') || '',
      format: rest[0] ? text(rest[0]) : '',
      employment: rest[1] ? text(rest[1]) : '',
      salary: pay ? text(pay) : '',
      summary: text(q((n) => cls(n, 'job__sum'))),
      duties: lis(q((n) => cls(n, 'job__col--do'))),
      requirements: lis(q((n) => cls(n, 'job__col--need'))),
      conditions: lis(q((n) => cls(n, 'job__col--give'))),
      order: ++order,
    };
  });
}

// файлы темы: site/assets как есть, кроме fonts.css (шрифты — отдельными файлами)
// и видео знака для просмотра из файла (blik/logo-file.js, 6 МБ): сайт на WordPress из файла не открывают
const ASSET_SKIP = new Set(['blik/logo-file.js']);
const assetOut = new Map(); // путь в assets/ → содержимое
(function walkAssets(dir, base) {
  for (const f of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, f.name), r = base ? base + '/' + f.name : f.name;
    if (ASSET_SKIP.has(r)) continue;
    if (f.isDirectory()) walkAssets(p, r);
    else assetOut.set(r, fs.readFileSync(p));
  }
})(path.join(SITE, 'assets'), '');
assetOut.set('css/fonts.css', Buffer.from(fontsCss));
for (const [r, b] of FONT_FILES) assetOut.set(r, b);
// версии файлов; у шрифтов версия уже в имени, а адрес должен совпадать с адресом в fonts.css
for (const [r, b] of assetOut) if (!FONT_FILES.has(r)) assetHashes[r] = hash(b, 8);
put('setup/assets.php', phpFile('Версии файлов темы (для сброса кеша браузера)', assetHashes));

/* ---------------- запись ---------------- */

const GENERATED_DIRS = ['views', 'fields', 'setup'];
let changed = 0;
const want = new Set(outFiles.keys());
for (const [rel, content] of outFiles) {
  const f = path.join(THEME, rel);
  const old = fs.existsSync(f) ? fs.readFileSync(f, 'utf8') : null;
  if (old !== content) { changed++; if (CHECK) console.log('устарел  ' + rel); else { fs.mkdirSync(path.dirname(f), { recursive: true }); fs.writeFileSync(f, content); } }
}
// лишние сгенерированные файлы (удалённые страницы)
for (const d of GENERATED_DIRS) {
  const full = path.join(THEME, d);
  if (!fs.existsSync(full)) continue;
  for (const f of fs.readdirSync(full)) {
    const rel = d + '/' + f;
    if (!want.has(rel)) { changed++; if (CHECK) console.log('лишний   ' + rel); else fs.rmSync(path.join(full, f)); }
  }
}
// assets: зеркало site/assets (с вынесенными шрифтами, см. assetOut)
const syncAssets = (to) => {
  let n = 0;
  // лишние файлы и папки
  (function prune(dir, base) {
    if (!fs.existsSync(dir)) return;
    for (const f of fs.readdirSync(dir, { withFileTypes: true })) {
      const p = path.join(dir, f.name), r = base ? base + '/' + f.name : f.name;
      if (f.isDirectory()) {
        const used = [...assetOut.keys()].some((k) => k.startsWith(r + '/')) || fs.existsSync(path.join(SITE, 'assets', r));
        if (!used) { n++; if (!CHECK) fs.rmSync(p, { recursive: true }); } else prune(p, r);
      } else if (!assetOut.has(r)) { n++; if (!CHECK) fs.rmSync(p); }
    }
  })(to, '');
  for (const [r, b] of assetOut) {
    const p = path.join(to, r);
    if (!fs.existsSync(p) || !fs.readFileSync(p).equals(b)) { n++; if (!CHECK) { fs.mkdirSync(path.dirname(p), { recursive: true }); fs.writeFileSync(p, b); } }
  }
  return n;
};
changed += syncAssets(path.join(THEME, 'assets'));

if (!CHECK) {
  console.log(report.join('\n'));
  console.log(`общие блоки: ${globalSections.reduce((a, s) => a + s.fields.length, 0)} полей; решений: ${samples.length}; вакансий-черновиков: ${vacancies.length}; записей журнала: ${journal.length} (сцены: ${[...scenes.keys()].join(', ')})`);
}
console.log(`${CHECK ? 'устаревших файлов' : 'изменено файлов'}: ${changed}`);
if (CHECK && changed) process.exit(1);
