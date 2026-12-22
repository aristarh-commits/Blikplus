// Стол для грамот: финальный стол с первого экрана записи о конкурсе на сайте.
// Открывает страницу, берёт финальный кадр сцены (без анимации), переносит вычисленные стили в атрибуты
// и сохраняет только сам стол — без детского наброска, чертежа, размеров и звезды — в stol-s-sajta.svg.
//   node docs/konkurs-stol/gramoty/src/stol-s-sajta.cjs [адрес страницы]
const { chromium } = require('playwright');
(async () => { const b = await chromium.launch();
const ctx = await b.newContext({ viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' });
const p = await ctx.newPage();
const URL = process.argv[2] || 'https://blik-pkb.ru/journal/table-contest/';
await p.goto(URL, { waitUntil: 'load', timeout: 60000 }); await p.waitForTimeout(2500);
const res = await p.evaluate(() => {
  const src = document.querySelector('svg.jplan');
  const DROP = ['sk', 'beam', 'cad', 'cad-ax', 'dim', 'lbl', 'mir', 'star'];   // набросок, чертёж, размеры, отражение на тёмном полу, звезда
  const PROPS = ['fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-linecap', 'stroke-linejoin', 'stroke-dasharray', 'stroke-dashoffset', 'opacity', 'filter', 'clip-path', 'mix-blend-mode', 'font-family', 'font-size', 'font-weight', 'letter-spacing'];
  const transforms = [];
  const walk = (orig, copy) => {
    if (orig.closest('defs')) return;
    const cs = getComputedStyle(orig);
    const st = [];
    for (const k of PROPS) {
      let v = cs.getPropertyValue(k);
      if (!v || v === 'normal' && k !== 'letter-spacing') continue;
      if (['font-family', 'font-size', 'font-weight', 'letter-spacing'].includes(k) && orig.tagName !== 'text') continue;
      v = v.replace(/url\("?(#[^")]+)"?\)/g, 'url($1)');
      const DEF = { 'fill-opacity': '1', 'fill-rule': 'nonzero', 'stroke-opacity': '1', 'stroke-linecap': 'butt', 'stroke-linejoin': 'miter', 'stroke-dasharray': 'none', 'stroke-dashoffset': '0px', 'opacity': '1', 'filter': 'none', 'clip-path': 'none', 'mix-blend-mode': 'normal' };
      if (DEF[k] === v) continue;
      if (k === 'stroke-dasharray' && v === '1px') continue;   // pathLength=1 + dasharray 1 = сплошная линия
      if (k.startsWith('stroke') && k !== 'stroke' && cs.getPropertyValue('stroke') === 'none') continue;
      st.push(k + ':' + v);
    }
    if (cs.transform && cs.transform !== 'none') transforms.push(orig.getAttribute('class') + ' ' + cs.transform);
    copy.setAttribute('style', st.join(';'));
    copy.removeAttribute('class'); copy.removeAttribute('pathLength');
    for (let i = 0; i < orig.children.length; i++) walk(orig.children[i], copy.children[i]);
  };
  const clone = src.cloneNode(true);
  // убрать набросок, чертёж, размеры, лучи
  const kids = [...clone.children], okids = [...src.children];
  for (let i = 0; i < okids.length; i++) {
    const o = okids[i], c = kids[i];
    if (o.tagName === 'defs') continue;
    const cls = (o.getAttribute('class') || '').split(/\s+/);
    if (cls.some(x => DROP.includes(x))) { c.remove(); continue; }
    walk(o, c);
  }
  clone.removeAttribute('class');
  // рамка рисунка — по оставшимся элементам
  let x0 = 1e9, y0 = 1e9, x1 = -1e9, y1 = -1e9;
  for (const o of okids) {
    if (o.tagName === 'defs') continue;
    const cls = (o.getAttribute('class') || '').split(/\s+/);
    if (cls.some(x => DROP.includes(x))) continue;
    const r = o.getBBox(); x0 = Math.min(x0, r.x); y0 = Math.min(y0, r.y); x1 = Math.max(x1, r.x + r.width); y1 = Math.max(y1, r.y + r.height);
  }
  clone.setAttribute('data-box', [x0, y0, x1, y1].map(v => Math.round(v)).join(' '));
  return { svg: clone.outerHTML, transforms };
});
if (res.transforms.length) console.warn('CSS-трансформации не перенесены:', res.transforms.join('; '));
const out = require('path').join(__dirname, 'stol-s-sajta.svg');
require('fs').writeFileSync(out, '<!-- ' + URL + ' — финальный кадр сцены, ' + new Date().toISOString().slice(0, 10) + ' -->\n' + res.svg + '\n');
console.log(out, res.svg.length);
await b.close(); })();
