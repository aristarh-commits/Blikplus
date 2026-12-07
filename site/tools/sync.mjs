#!/usr/bin/env node
/*
 * Вставляет общие блоки (partials/*.html) во все страницы сайта.
 * В странице блок отмечен парой комментариев:  <!-- @header --> … <!-- /@header -->
 * Содержимое между ними заменяется на partials/header.html. Страницы остаются обычными HTML-файлами
 * и открываются из папки без сервера.
 *
 *   {{root}}  → относительный путь к корню сайта ("" или "../")
 *   ссылка на текущую страницу получает aria-current="page";
 *   пункт главного меню с data-nav, равным <body data-page>, — тоже.
 *
 * Запуск:  node site/tools/sync.mjs          — обновить все страницы
 *          node site/tools/sync.mjs about.html directions/mes.html — только эти страницы
 *          node site/tools/sync.mjs --check  — только проверить, что всё актуально (код 1, если нет)
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const SITE = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const SKIP = new Set(['partials', 'tools', 'assets', 'node_modules']);
const check = process.argv.includes('--check');

const only = process.argv.slice(2).filter((a) => !a.startsWith('--')).map((f) => path.resolve(process.cwd(), f));
const pages = [];
(function walk(dir) {
  for (const f of fs.readdirSync(dir, { withFileTypes: true })) {
    if (f.isDirectory()) { if (!SKIP.has(f.name)) walk(path.join(dir, f.name)); }
    else if (f.name.endsWith('.html')) pages.push(path.join(dir, f.name));
  }
})(SITE);
if (only.length) pages.splice(0, pages.length, ...pages.filter((p) => only.includes(p)));

const cache = {};
const partial = (name) => (cache[name] ??= fs.readFileSync(path.join(SITE, 'partials', name + '.html'), 'utf8').trimEnd());

let changed = 0, problems = 0;
for (const file of pages) {
  const rel = path.relative(SITE, file).split(path.sep).join('/');
  const dir = path.posix.dirname(rel);
  const root = '../'.repeat(rel.split('/').length - 1);
  const src = fs.readFileSync(file, 'utf8');
  const section = (src.match(/<body[^>]*\bdata-page="([^"]+)"/) || [])[1] || '';

  const out = src.replace(/<!-- @([\w-]+) -->[\s\S]*?<!-- \/@\1 -->/g, (_, name) => {
    if (!fs.existsSync(path.join(SITE, 'partials', name + '.html'))) { console.warn(`! ${rel}: нет partials/${name}.html`); problems++; return _; }
    let html = partial(name).replaceAll('{{root}}', root);
    // текущая страница
    html = html.replace(/<a ([^>]*?)href="([^"#]+\.html)"/g, (m, pre, href) => {
      const target = path.posix.normalize(path.posix.join(dir, href));
      return target === rel && !/aria-current/.test(pre) ? `<a ${pre}href="${href}" aria-current="page"` : m;
    });
    // раздел главного меню
    if (section) html = html.replace(/<(a|button)\b[^>]*>/g, (tag) => tag.includes('aria-current') ? tag : tag.replace(`data-nav="${section}"`, `data-nav="${section}" aria-current="page"`));
    return `<!-- @${name} -->\n${html}\n<!-- /@${name} -->`;
  });

  if (!/<!-- @header -->/.test(src)) { console.warn(`! ${rel}: нет блока @header`); problems++; }
  if (out !== src) { changed++; if (!check) fs.writeFileSync(file, out); console.log((check ? 'устарела  ' : 'обновлена ') + rel); }
}
console.log(`страниц: ${pages.length}, ${check ? 'устаревших' : 'обновлено'}: ${changed}${problems ? `, проблем: ${problems}` : ''}`);
if (check && changed) process.exit(1);
