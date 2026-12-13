#!/usr/bin/env node
/*
 * Проверка плагина без Figma: заглушка API figma, прогон plugin/code.js на JSON из figma/data.
 *   node mock-figma.cjs [файлы.json…]        по умолчанию — все из data/ (кроме manifest)
 *   --no-fonts                               как будто Unbounded и Golos Text не установлены
 *   --no-pages                               как будто новую страницу создать нельзя (лимит тарифа)
 * Проверяет форму красок/эффектов так же строго, как Figma (лишние ключи — ошибка), считает слои по страницам.
 */
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const DATA = path.resolve(__dirname, '../data');
const args = process.argv.slice(2);
const NO_FONTS = args.includes('--no-fonts');
const NO_PAGES = args.includes('--no-pages');
let files = args.filter((a) => !a.startsWith('--'));
if (!files.length) files = fs.readdirSync(DATA).filter((f) => f.endsWith('.json') && f !== 'manifest.json').map((f) => path.join(DATA, f));

let idc = 0;
const fail = (m) => { throw new Error(m); };
const onlyKeys = (o, keys, what) => { for (const k of Object.keys(o)) if (!keys.includes(k)) fail(`${what}: лишний ключ «${k}»`); };
const num = (v, what) => { if (typeof v !== 'number' || !isFinite(v)) fail(`${what}: не число (${v})`); };
const col = (c, alpha, what) => { onlyKeys(c, alpha ? ['r', 'g', 'b', 'a'] : ['r', 'g', 'b'], what); ['r', 'g', 'b'].concat(alpha ? ['a'] : []).forEach((k) => { num(c[k], what + '.' + k); if (c[k] < 0 || c[k] > 1) fail(`${what}.${k} вне 0..1`); }); };
const images = new Set();
function checkPaint(p, what) {
  if (p.type === 'SOLID') { onlyKeys(p, ['type', 'color', 'opacity', 'visible', 'blendMode'], what); col(p.color, false, what + '.color'); if (p.opacity !== undefined) { num(p.opacity, what); if (p.opacity < 0 || p.opacity > 1) fail(what + ' opacity'); } return; }
  if (/^GRADIENT_/.test(p.type)) {
    onlyKeys(p, ['type', 'gradientTransform', 'gradientStops', 'opacity', 'visible', 'blendMode'], what);
    if (!Array.isArray(p.gradientTransform) || p.gradientTransform.length !== 2) fail(what + ': gradientTransform');
    p.gradientTransform.forEach((r) => { if (r.length !== 3) fail(what + ': строка матрицы'); r.forEach((v) => num(v, what + ' transform')); });
    const [[a, b], [c, d]] = p.gradientTransform; if (Math.abs(a * d - b * c) < 1e-9) fail(what + ': вырожденная матрица');
    if (!p.gradientStops.length) fail(what + ': нет точек');
    p.gradientStops.forEach((s) => { onlyKeys(s, ['position', 'color', 'boundVariables'], what + ' stop'); num(s.position, 'stop'); if (s.position < 0 || s.position > 1) fail('stop position'); col(s.color, true, what + ' stop.color'); });
    return;
  }
  if (p.type === 'IMAGE') { onlyKeys(p, ['type', 'imageHash', 'scaleMode', 'visible', 'opacity'], what); if (!images.has(p.imageHash)) fail(what + ': неизвестный imageHash'); return; }
  fail(what + ': тип ' + p.type);
}
function checkEffect(e) {
  if (e.type === 'DROP_SHADOW' || e.type === 'INNER_SHADOW') {
    onlyKeys(e, ['type', 'color', 'offset', 'radius', 'spread', 'visible', 'blendMode', 'showShadowBehindNode'], 'effect');
    col(e.color, true, 'effect.color'); onlyKeys(e.offset, ['x', 'y'], 'offset'); num(e.offset.x, 'offset'); num(e.offset.y, 'offset'); num(e.radius, 'radius'); if (e.radius < 0) fail('radius < 0');
    if (typeof e.visible !== 'boolean' || !e.blendMode) fail('effect: visible/blendMode обязательны');
    return;
  }
  if (e.type === 'LAYER_BLUR' || e.type === 'BACKGROUND_BLUR') { onlyKeys(e, ['type', 'radius', 'visible', 'blurType'], 'blur'); num(e.radius, 'blur'); return; }
  fail('effect type ' + e.type);
}

const loadedFonts = new Set();
const fk = (f) => f.family + '|' + f.style;
class Node {
  constructor(type) { this.id = (++idc) + ':1'; this.type = type; this.name = type; this.children = []; this.parent = null; this.x = 0; this.y = 0; this.width = 100; this.height = 100; this._pd = {}; this.removed = false; }
  appendChild(c) { if (c.parent) c.parent.children.splice(c.parent.children.indexOf(c), 1); c.parent = this; this.children.push(c); }
  insertChild(i, c) { this.appendChild(c); }
  remove() { if (this.parent) this.parent.children.splice(this.parent.children.indexOf(this), 1); this.removed = true; this.parent = null; }
  resize(w, h) { num(w, 'resize w'); num(h, 'resize h'); if (w < 0.01 || h < 0.01) fail(`resize: слишком мало (${w}×${h})`); this.width = w; this.height = h; }
  resizeWithoutConstraints(w, h) { this.resize(w, h); }
  setPluginData(k, v) { this._pd[k] = v; } getPluginData(k) { return this._pd[k] || ''; }
  findAll(fn) { const out = []; const w = (n) => n.children.forEach((c) => { if (!fn || fn(c)) out.push(c); w(c); }); w(this); return out; }
}
const PAINT_PROPS = ['fills', 'strokes'];
function makeNode(type) {
  const n = new Node(type);
  return new Proxy(n, {
    set(t, k, v) {
      if (PAINT_PROPS.includes(k)) { if (!Array.isArray(v)) fail(k + ' не массив'); v.forEach((p, i) => checkPaint(p, `${t.name}.${k}[${i}]`)); }
      else if (k === 'effects') { if (!Array.isArray(v)) fail('effects'); v.forEach(checkEffect); }
      else if (['x', 'y', 'opacity', 'cornerRadius', 'strokeWeight', 'topLeftRadius', 'topRightRadius', 'bottomLeftRadius', 'bottomRightRadius', 'strokeTopWeight', 'strokeRightWeight', 'strokeBottomWeight', 'strokeLeftWeight', 'fontSize'].includes(k)) { num(v, `${t.name}.${k}`); if (k === 'opacity' && (v < 0 || v > 1)) fail('opacity'); }
      else if (k === 'blendMode' && !/^(PASS_THROUGH|NORMAL|DARKEN|MULTIPLY|LINEAR_BURN|COLOR_BURN|LIGHTEN|SCREEN|LINEAR_DODGE|COLOR_DODGE|OVERLAY|SOFT_LIGHT|HARD_LIGHT|DIFFERENCE|EXCLUSION|HUE|SATURATION|COLOR|LUMINOSITY)$/.test(v)) fail('blendMode ' + v);
      else if (k === 'fontName') { if (!loadedFonts.has(fk(v))) fail('шрифт не загружен: ' + fk(v)); }
      else if (k === 'characters') { if (t.type !== 'TEXT') fail('characters'); if (!loadedFonts.has(fk(t.fontName))) fail('characters до загрузки шрифта ' + fk(t.fontName)); t.width = Math.max(1, String(v).split('\n').reduce((a, l) => Math.max(a, l.length), 0) * (t.fontSize || 12) * 0.55); }
      else if (k === 'lineHeight' || k === 'letterSpacing') { onlyKeys(v, ['unit', 'value'], k); num(v.value, k); }
      else if (k === 'textCase' && !/^(ORIGINAL|UPPER|LOWER|TITLE|SMALL_CAPS|SMALL_CAPS_FORCED)$/.test(v)) fail('textCase ' + v);
      else if (k === 'textAlignHorizontal' && !/^(LEFT|CENTER|RIGHT|JUSTIFIED)$/.test(v)) fail('align ' + v);
      else if (k === 'layoutGrids') v.forEach((g) => onlyKeys(g, ['pattern', 'alignment', 'gutterSize', 'count', 'offset', 'visible', 'color', 'sectionSize'], 'grid'));
      else if (k === 'dashPattern') v.forEach((x) => num(x, 'dash'));
      t[k] = v; return true;
    },
  });
}
function textNode() {
  const t = makeNode('TEXT'); Object.defineProperty(t, 'fontName', { value: { family: 'Inter', style: 'Regular' }, writable: true, configurable: true, enumerable: true }); t.fontSize = 12; Object.defineProperty(t, 'characters', { value: '', writable: true, configurable: true, enumerable: true });
  const rng = (name, check) => (i, j, v) => { if (!(i >= 0 && j <= t.characters.length && i < j)) fail(`${name}: диапазон ${i}..${j} при длине ${t.characters.length}`); if (check) check(v); };
  t.setRangeFontName = rng('setRangeFontName', (v) => { if (!loadedFonts.has(fk(v))) fail('range шрифт не загружен ' + fk(v)); });
  t.setRangeFontSize = rng('setRangeFontSize', (v) => num(v, 'size'));
  t.setRangeFills = rng('setRangeFills', (v) => v.forEach((p) => checkPaint(p, 'range fill')));
  t.setRangeLineHeight = rng('setRangeLineHeight', (v) => onlyKeys(v, ['unit', 'value'], 'lh'));
  t.setRangeLetterSpacing = rng('setRangeLetterSpacing', (v) => onlyKeys(v, ['unit', 'value'], 'ls'));
  t.setRangeTextCase = rng('setRangeTextCase'); t.setRangeTextDecoration = rng('setRangeTextDecoration');
  t.setTextStyleIdAsync = async (id) => { if (!styles.has(id)) fail('нет стиля ' + id); };
  t.setFillStyleIdAsync = async (id) => { if (!styles.has(id)) fail('нет стиля ' + id); };
  return t;
}
const styles = new Map();
const AVAILABLE = NO_FONTS ? ['Inter'] : ['Inter', 'Unbounded', 'Golos Text', 'Roboto'];
const STYLE_NAMES = { Inter: ['Thin', 'Extra Light', 'Light', 'Regular', 'Medium', 'Semi Bold', 'Bold', 'Extra Bold', 'Black', 'Italic'], Unbounded: ['ExtraLight', 'Light', 'Regular', 'Medium', 'SemiBold', 'Bold', 'ExtraBold', 'Black'], 'Golos Text': ['Regular', 'Medium', 'SemiBold', 'Bold', 'ExtraBold', 'Black'], Roboto: ['Regular', 'Bold'] };

const pages = [];
const mkPage = (name) => { const p = makeNode('PAGE'); p.name = name; p.loadAsync = async () => {}; pages.push(p); return p; };
let current = mkPage('Page 1');
const root = { get children() { return pages; } };
let uiHandler = null; const fromPlugin = [];
const figma = {
  root, get currentPage() { return current; }, set currentPage(p) { fail('currentPage= недоступно при dynamic-page, нужен setCurrentPageAsync'); },
  setCurrentPageAsync: async (p) => { current = p; },
  showUI() {}, closePlugin() {}, notify(m) { console.log('  notify:', m); },
  ui: { postMessage: (m) => fromPlugin.push(m), set onmessage(fn) { uiHandler = fn; } },
  viewport: { scrollAndZoomIntoView() {} },
  createPage() { if (NO_PAGES || pages.length >= 3) fail('The Starter plan only comes with 3 pages'); return mkPage('Page'); },
  createFrame: () => { const n = makeNode('FRAME'); n.clipsContent = true; n.fills = [{ type: 'SOLID', color: { r: 1, g: 1, b: 1 } }]; return n; },
  createComponent: () => makeNode('COMPONENT'),
  createRectangle: () => makeNode('RECTANGLE'),
  createSection: () => makeNode('SECTION'),
  createText: textNode,
  createNodeFromSvg(svg) {
    if (typeof svg !== 'string' || !/^<svg[\s>]/.test(svg) || !/<\/svg>$/.test(svg)) fail('createNodeFromSvg: не SVG');
    if (/rgba\(|var\(|url\("/.test(svg)) fail('createNodeFromSvg: неподдерживаемое значение в SVG');
    const f = makeNode('FRAME'); const w = /width="([\d.]+)"/.exec(svg), h = /height="([\d.]+)"/.exec(svg); f.width = w ? +w[1] : 100; f.height = h ? +h[1] : 100;
    const k = (svg.match(/<(path|circle|rect|line|polyline|polygon|ellipse)\b/g) || []).length;
    for (let i = 0; i < k; i++) f.appendChild(makeNode('VECTOR'));
    return f;
  },
  createImage(bytes) { if (!(bytes instanceof Uint8Array) || bytes.length < 50) fail('createImage: не байты'); const sig = bytes[0] === 0x89 ? 'png' : bytes[0] === 0xff ? 'jpg' : null; if (!sig) fail('createImage: не PNG/JPEG'); const hash = 'h' + bytes.length + '_' + bytes[100]; images.add(hash); return { hash }; },
  base64Decode: (s) => new Uint8Array(Buffer.from(s, 'base64')),
  loadFontAsync: async (f) => { if (!AVAILABLE.includes(f.family) || !STYLE_NAMES[f.family].includes(f.style)) fail('loadFontAsync: нет ' + fk(f)); loadedFonts.add(fk(f)); },
  listAvailableFontsAsync: async () => AVAILABLE.flatMap((family) => STYLE_NAMES[family].map((style) => ({ fontName: { family, style } }))),
  createPaintStyle: () => { const s = { id: 'S:p' + (++idc), name: '', paints: [], description: '' }; styles.set(s.id, s); return new Proxy(s, { set(t, k, v) { if (k === 'paints') v.forEach((p) => checkPaint(p, 'style')); t[k] = v; return true; } }); },
  createTextStyle: () => { const s = { id: 'S:t' + (++idc), name: '', description: '' }; styles.set(s.id, s); return new Proxy(s, { set(t, k, v) { if (k === 'fontName' && !loadedFonts.has(fk(v))) fail('стиль: шрифт не загружен'); t[k] = v; return true; } }); },
  getLocalPaintStylesAsync: async () => [...styles.values()].filter((s) => s.id.startsWith('S:p')),
  getLocalTextStylesAsync: async () => [...styles.values()].filter((s) => s.id.startsWith('S:t')),
};

(async () => {
  const code = fs.readFileSync(path.resolve(__dirname, '../plugin/code.js'), 'utf8');
  const ctx = vm.createContext({ figma, __html__: '<html></html>', console, setTimeout, Promise, Object, Array, JSON, Math, String, Number, Uint8Array, Error });
  vm.runInContext(code, ctx, { filename: 'code.js' });
  const datas = files.map((f) => ({ name: path.basename(f), data: JSON.parse(fs.readFileSync(f, 'utf8')) }));
  const order = (d) => (d.data.kind === 'design-system' ? 0 : d.data.kind === 'desktop' ? 1 : 2);
  datas.sort((a, b) => order(a) - order(b) || a.name.localeCompare(b.name));
  const cnt = (n) => 1 + (n.ch || []).reduce((a, c) => a + cnt(c), 0);
  const total = datas.reduce((a, d) => a + (d.data.frames || []).reduce((x, f) => x + cnt(f.node), 0) + (d.data.components || []).reduce((x, c) => x + cnt(c.node), 0), 0);
  const summary = datas.map((d) => ({ kind: d.data.kind, row: d.data.row, frames: (d.data.frames || []).map((f) => ({ id: f.id, w: f.w, h: f.h })) }));
  const t0 = Date.now();
  const wait = async (type) => { for (let i = 0; i < 1e6; i++) { const k = fromPlugin.findIndex((m) => m.type === type || m.type === 'error'); if (k >= 0) { const m = fromPlugin.splice(k, 1)[0]; if (m.type === 'error') throw new Error('плагин: ' + m.text + '\n' + m.stack); return m; } await new Promise((r) => setImmediate(r)); } fail('нет ответа ' + type); };
  await uiHandler({ type: 'begin', summary, total, options: { link: true } }); await wait('ready');
  for (const d of datas) { const t1 = Date.now(); await uiHandler({ type: 'file', name: d.name, data: d.data }); await wait('file-done'); console.log(`  ${d.name}: ${((Date.now() - t1) / 1000).toFixed(1)} с`); }
  await uiHandler({ type: 'end' }); const fin = await wait('finished');
  const warns = fromPlugin.filter((m) => m.type === 'warn').map((m) => m.text);
  console.log(`\nГотово за ${((Date.now() - t0) / 1000).toFixed(1)} с: слоёв ${fin.count}, кадров ${fin.frames}, пропущено узлов ${fin.errors}`);
  const countAll = (n) => n.children.reduce((a, c) => a + 1 + countAll(c), 0);
  for (const p of pages) {
    console.log(`Страница «${p.name}»: ${countAll(p)} узлов (верхний уровень ${p.children.length})`);
    for (const c of p.children) if (c.type === 'FRAME' || c.type === 'SECTION') console.log(`   ${c.type === 'SECTION' ? 'секция' : 'кадр'} ${c.name}: ${countAll(c)} узлов, ${Math.round(c.width)}×${Math.round(c.height)} @ ${Math.round(c.x)},${Math.round(c.y)}`);
  }
  console.log('Стилей:', styles.size, ' Картинок:', images.size);
  if (warns.length) console.log('Предупреждения:\n  ' + [...new Set(warns)].join('\n  '));
  if (fin.errors) process.exitCode = 1;
})().catch((e) => { console.error('ОШИБКА:', e.stack || e); process.exit(1); });
