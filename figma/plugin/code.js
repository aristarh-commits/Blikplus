/*
 * Плагин Figma «ПКБ БЛИК+ — сборка макета сайта».
 * Получает из ui.html файлы figma/data/*.json (их делает figma/tools/export.cjs) и строит:
 *   страница «Дизайн-система» — цвета (Paint Styles), шрифты (Text Styles), сетки, компоненты;
 *   страница «Десктоп 1440»   — по фрейму на страницу сайта и состояния;
 *   страница «Мобильные 390»  — то же для телефона.
 * На бесплатном тарифе в файле не больше 3 страниц: если новую страницу создать нельзя,
 * всё ложится на текущую страницу секциями.
 * Обычный ES2017, без сборщика.
 */
figma.showUI(__html__, { width: 460, height: 640, themeColors: true });

var PAGE_NAMES = { ds: 'Дизайн-система', desktop: 'Десктоп 1440', mobile: 'Мобильные 390' };
var ROWS = { desktop: ['Страницы', 'Направления', 'Состояния'], mobile: ['Страницы', 'Состояния'] };
var GAP = { desktop: 240, mobile: 120 };
var WEIGHT_NAMES = { 100: ['thin', 'hairline'], 200: ['extralight', 'ultralight'], 300: ['light'], 400: ['regular', 'normal', 'book', 'roman'], 500: ['medium'], 600: ['semibold', 'demibold'], 700: ['bold'], 800: ['extrabold', 'ultrabold'], 900: ['black', 'heavy'] };

var S = null; // состояние сборки

function post(m) { figma.ui.postMessage(m); }
function tick() { return new Promise(function (r) { setTimeout(r, 0); }); }
function warn(t) { if (!S.warnings[t]) { S.warnings[t] = 1; post({ type: 'warn', text: t }); } }
function norm(s) { return String(s).toLowerCase().replace(/[\s_-]/g, ''); }
function hasOwn(o, k) { return Object.prototype.hasOwnProperty.call(o, k); }

/* ---------------- шрифты ---------------- */
async function loadFontList() {
  var list = await figma.listAvailableFontsAsync();
  var fam = {};
  for (var i = 0; i < list.length; i++) {
    var f = list[i].fontName; var n = norm(f.style); var w = null;
    if (n.indexOf('italic') >= 0 || n.indexOf('oblique') >= 0) continue;
    for (var k in WEIGHT_NAMES) if (WEIGHT_NAMES[k].indexOf(n) >= 0) w = +k;
    if (w === null) continue;
    (fam[f.family] = fam[f.family] || []).push({ style: f.style, w: w });
  }
  return fam;
}
function pickStyle(family, weight) {
  var st = S.fonts[family]; if (!st || !st.length) return null;
  var best = null;
  for (var i = 0; i < st.length; i++) if (!best || Math.abs(st[i].w - weight) < Math.abs(best.w - weight)) best = st[i];
  return best;
}
async function fontFor(family, weight) {
  var key = family + '|' + weight;
  if (S.fontCache[key]) return S.fontCache[key];
  var want = /^(Unbounded|Golos Text|Inter)$/.test(family) ? family : 'Inter';
  if (want !== family) warn('Шрифт «' + family + '» заменён на Inter');
  var p = pickStyle(want, weight), font;
  if (!p) {
    warn('Нет шрифта «' + want + '» — использую Inter. Установите Unbounded и Golos Text (Google Fonts) и пересоберите.');
    p = pickStyle('Inter', weight) || { style: 'Regular', w: 400 };
    font = { family: 'Inter', style: p.style };
  } else {
    font = { family: want, style: p.style };
    if (p.w !== weight) warn('«' + want + '» ' + weight + ' нет — взято ближайшее начертание ' + p.style);
  }
  try { await figma.loadFontAsync(font); }
  catch (e) { warn('Не загрузился ' + font.family + ' ' + font.style + ' — использую Inter Regular'); font = { family: 'Inter', style: 'Regular' }; await figma.loadFontAsync(font); }
  S.fontCache[key] = font;
  return font;
}

/* ---------------- краски и эффекты ---------------- */
function rgb(c) { return { r: +c.r || 0, g: +c.g || 0, b: +c.b || 0 }; }
function rgba(c) { return { r: +c.r || 0, g: +c.g || 0, b: +c.b || 0, a: c.a === undefined ? 1 : +c.a }; }
function imageHash(id, images) {
  if (S.imageCache[id]) return S.imageCache[id];
  var b64 = images && images[id]; if (!b64) return null;
  var bytes = figma.base64Decode(b64);
  var h = figma.createImage(bytes).hash;
  S.imageCache[id] = h;
  return h;
}
function paint(p, images) {
  if (!p) return null;
  if (p.type === 'SOLID') return { type: 'SOLID', color: rgb(p.color), opacity: p.opacity === undefined ? 1 : +p.opacity };
  if (p.type === 'GRADIENT_LINEAR' || p.type === 'GRADIENT_RADIAL') {
    var t = p.gradientTransform;
    var g = { type: p.type, gradientTransform: [[+t[0][0], +t[0][1], +t[0][2]], [+t[1][0], +t[1][1], +t[1][2]]], gradientStops: p.gradientStops.map(function (s) { return { position: Math.min(1, Math.max(0, +s.position)), color: rgba(s.color) }; }) };
    if (p.opacity !== undefined) g.opacity = +p.opacity;
    return g;
  }
  if (p.type === 'IMAGE') { var h = imageHash(p.img, images); return h ? { type: 'IMAGE', imageHash: h, scaleMode: p.scaleMode || 'FILL' } : null; }
  return null;
}
function paints(list, images) { var out = []; (list || []).forEach(function (p) { var q = paint(p, images); if (q) out.push(q); }); return out; }
function effects(list) {
  return (list || []).map(function (e) {
    if (e.type === 'DROP_SHADOW' || e.type === 'INNER_SHADOW') {
      var o = { type: e.type, color: rgba(e.color), offset: { x: +e.offset.x || 0, y: +e.offset.y || 0 }, radius: Math.max(0, +e.radius || 0), spread: +e.spread || 0, visible: true, blendMode: 'NORMAL' };
      if (e.type === 'DROP_SHADOW') o.showShadowBehindNode = false;
      return o;
    }
    if (e.type === 'LAYER_BLUR' || e.type === 'BACKGROUND_BLUR') return { type: e.type, radius: Math.max(0, +e.radius || 0), visible: true };
    return null;
  }).filter(Boolean);
}

/* ---------------- узлы ---------------- */
function common(node, n) {
  node.name = n.n || node.name;
  if (n.o !== undefined && n.o < 1) node.opacity = Math.max(0, +n.o);
  if (n.blend) { try { node.blendMode = n.blend; } catch (e) { /* режим не поддерживается */ } }
}
function boxVisuals(node, n, images) {
  node.fills = paints(n.fills, images);
  if (n.strokes && n.strokes.length) {
    node.strokes = paints(n.strokes, images);
    node.strokeAlign = 'INSIDE';
    if (Array.isArray(n.sw)) {
      try { node.strokeTopWeight = n.sw[0]; node.strokeRightWeight = n.sw[1]; node.strokeBottomWeight = n.sw[2]; node.strokeLeftWeight = n.sw[3]; }
      catch (e) { node.strokeWeight = Math.max.apply(null, n.sw); }
    } else node.strokeWeight = +n.sw || 1;
    if (n.dash) node.dashPattern = n.dash;
  }
  if (n.r !== undefined) {
    if (Array.isArray(n.r)) { node.topLeftRadius = n.r[0]; node.topRightRadius = n.r[1]; node.bottomRightRadius = n.r[2]; node.bottomLeftRadius = n.r[3]; }
    else node.cornerRadius = +n.r;
  }
  if (n.fx && n.fx.length) node.effects = effects(n.fx);
}
async function linkFill(node, n) {
  if (!S.opts.link || !n.fills || n.fills.length !== 1 || n.fills[0].type !== 'SOLID') return;
  var id = S.paintIndex[colorKey(n.fills[0])]; if (!id) return;
  try { if (node.setFillStyleIdAsync) await node.setFillStyleIdAsync(id); else node.fillStyleId = id; } catch (e) { /* без привязки */ }
}
function colorKey(p) { var c = p.color; return [Math.round(c.r * 255), Math.round(c.g * 255), Math.round(c.b * 255), Math.round((p.opacity === undefined ? 1 : p.opacity) * 100)].join(','); }
function textKey(r) { return [r.f, r.w, Math.round(r.z * 10), Math.round(r.lh * 10), Math.round(r.ls * 10), r.tc || ''].join('|'); }

async function step() {
  S.count++;
  if (S.count % 120 === 0) { post({ type: 'progress', done: S.count, total: S.total, label: S.label }); await tick(); }
}

async function makeText(n, parent) {
  var t = figma.createText();
  parent.appendChild(t);
  var runs = n.runs && n.runs.length ? n.runs : [{ i: 0, j: n.s.length, f: 'Inter', w: 400, z: 16, lh: 20, ls: 0, c: { type: 'SOLID', color: { r: 1, g: 1, b: 1 } } }];
  var f0 = await fontFor(runs[0].f, runs[0].w);
  t.fontName = f0;
  t.characters = n.s;
  var len = n.s.length;
  for (var k = 0; k < runs.length; k++) {
    var r = runs[k], whole = runs.length === 1;
    var i = Math.max(0, Math.min(len, r.i)), j = Math.max(i, Math.min(len, r.j));
    if (!whole && j <= i) continue;
    var font = await fontFor(r.f, r.w);
    var fill = paint(r.c);
    if (whole) {
      t.fontName = font; t.fontSize = Math.max(1, r.z); t.lineHeight = { unit: 'PIXELS', value: r.lh }; t.letterSpacing = { unit: 'PIXELS', value: r.ls || 0 };
      if (fill) t.fills = [fill];
      if (r.tc) t.textCase = r.tc;
      if (r.td) t.textDecoration = r.td;
    } else {
      t.setRangeFontName(i, j, font); t.setRangeFontSize(i, j, Math.max(1, r.z));
      t.setRangeLineHeight(i, j, { unit: 'PIXELS', value: r.lh }); t.setRangeLetterSpacing(i, j, { unit: 'PIXELS', value: r.ls || 0 });
      if (fill) t.setRangeFills(i, j, [fill]);
      if (r.tc) t.setRangeTextCase(i, j, r.tc);
      if (r.td) t.setRangeTextDecoration(i, j, r.td);
    }
  }
  t.textAutoResize = 'WIDTH_AND_HEIGHT';
  t.textAlignHorizontal = n.al || 'LEFT';
  common(t, n);
  if (n.fx && n.fx.length) t.effects = effects(n.fx);
  var x = n.x;
  if (n.al === 'CENTER') x = n.x + n.w / 2 - t.width / 2;
  else if (n.al === 'RIGHT') x = n.x + n.w - t.width;
  t.x = x; t.y = n.y;
  // привязка к текстовому стилю и цвету
  if (S.opts.link) {
    var key = textKey(runs[0]), same = runs.every(function (r) { return textKey(r) === key; });
    var sid = same && S.textIndex[key];
    if (sid) { try { if (t.setTextStyleIdAsync) await t.setTextStyleIdAsync(sid); else t.textStyleId = sid; } catch (e) { /* без привязки */ } }
    if (runs.length === 1 && runs[0].c && runs[0].c.type === 'SOLID') await linkFill(t, { fills: [runs[0].c] });
  }
  return t;
}

async function build(n, parent, images, asComponent) {
  var node;
  if (n.t === 'T') { node = await makeText(n, parent); await step(); return node; }
  if (n.t === 'S') {
    try { node = figma.createNodeFromSvg(n.svg); }
    catch (e) { warn('Часть SVG не распознана — вместо неё пустые рамки'); node = figma.createFrame(); node.fills = []; }
    parent.appendChild(node);
    node.name = n.n || 'svg';
    if (Math.abs(node.width - n.w) > 0.5 || Math.abs(node.height - n.h) > 0.5) { try { node.resize(Math.max(0.01, n.w), Math.max(0.01, n.h)); } catch (e) { /* */ } }
    node.x = n.x; node.y = n.y;
    if ('clipsContent' in node) node.clipsContent = !n.ov;
    if (n.o !== undefined && n.o < 1) node.opacity = n.o;
    if (n.fx && n.fx.length) node.effects = effects(n.fx);
    await step(); return node;
  }
  if (n.t === 'I') {
    node = figma.createRectangle(); parent.appendChild(node);
    node.name = n.n || 'картинка';
    node.resize(Math.max(0.01, n.w), Math.max(0.01, n.h)); node.x = n.x; node.y = n.y;
    var ip = paint({ type: 'IMAGE', img: n.img }, images);
    node.fills = ip ? [ip] : [{ type: 'SOLID', color: { r: 0.2, g: 0.2, b: 0.2 }, opacity: 1 }];
    if (n.o !== undefined && n.o < 1) node.opacity = n.o;
    await step(); return node;
  }
  var kids = n.ch || [];
  if (asComponent) node = figma.createComponent();
  else if (n.t === 'R' && !kids.length) node = figma.createRectangle();
  else node = figma.createFrame();
  parent.appendChild(node);
  node.resize(Math.max(0.01, n.w), Math.max(0.01, n.h));
  node.x = n.x; node.y = n.y;
  common(node, n);
  boxVisuals(node, n, images);
  if (node.type !== 'RECTANGLE') node.clipsContent = !!n.clip;
  await linkFill(node, n);
  await step();
  for (var i = 0; i < kids.length; i++) {
    try { await build(kids[i], node, images, false); }
    catch (e) { S.errors++; if (S.errors < 6) post({ type: 'warn', text: 'Узел «' + (kids[i].n || kids[i].t) + '» пропущен: ' + (e && e.message ? e.message : e) }); }
  }
  return node;
}

/* ---------------- страницы и раскладка ---------------- */
async function findPage(name) {
  var ps = figma.root.children;
  for (var i = 0; i < ps.length; i++) if (ps[i].name === name) return ps[i];
  return null;
}
async function preparePages(kinds) {
  S.containers = {};
  var cur = figma.currentPage;
  if (cur.loadAsync) await cur.loadAsync();
  var curEmpty = cur.children.length === 0 && !/^(Дизайн-система|Десктоп 1440|Мобильные 390)$/.test(cur.name);
  for (var i = 0; i < kinds.length; i++) {
    var kind = kinds[i], name = PAGE_NAMES[kind];
    var pg = await findPage(name);
    if (!pg && curEmpty) { cur.name = name; pg = cur; curEmpty = false; }
    if (!pg && !S.sectionMode) {
      try { pg = figma.createPage(); pg.name = name; }
      catch (e) { S.sectionMode = true; warn('Новую страницу создать нельзя (лимит тарифа) — кладу всё на текущую страницу секциями.'); }
    }
    if (pg) {
      if (pg.loadAsync) await pg.loadAsync();
      S.containers[kind] = { page: pg, parent: pg, ox: 0, oy: 0 };
    }
  }
  // старые результаты прошлой сборки — убрать
  for (var kk in S.containers) {
    S.containers[kk].parent.children.slice().forEach(function (ch) { if (ch.getPluginData('blik') === '1') ch.remove(); });
  }
  if (S.sectionMode) {
    var page = figma.currentPage, y = 8000;
    page.children.forEach(function (c) { if (c.getPluginData && c.getPluginData('blik') === '1') c.remove(); });
    for (var k = 0; k < kinds.length; k++) {
      var kd = kinds[k]; if (S.containers[kd]) continue;
      var sec;
      if (figma.createSection) { sec = figma.createSection(); }
      else { sec = figma.createFrame(); sec.fills = []; sec.clipsContent = false; }
      page.appendChild(sec); sec.name = PAGE_NAMES[kd]; sec.x = 0; sec.y = y; sec.setPluginData('blik', '1');
      S.containers[kd] = { page: page, parent: sec, section: true };
      y += 40000;
    }
  }
}
function layout(summary) {
  // summary: [{kind,row,frames:[{id,w,h}]}]
  S.pos = {}; S.rowTitles = [];
  ['desktop', 'mobile'].forEach(function (kind) {
    var rows = ROWS[kind].slice();
    summary.forEach(function (f) { if (f.kind === kind && rows.indexOf(f.row) < 0) rows.push(f.row); });
    var y = 0;
    rows.forEach(function (row) {
      var frames = []; summary.forEach(function (f) { if (f.kind === kind && f.row === row) frames = frames.concat(f.frames); });
      if (!frames.length) return;
      S.rowTitles.push({ kind: kind, row: row, x: 0, y: y });
      var x = 0, maxH = 0, top = y + 400;
      frames.forEach(function (fr) { S.pos[kind + '/' + row + '/' + fr.id] = { x: x, y: top }; x += fr.w + GAP[kind]; maxH = Math.max(maxH, fr.h); });
      y = top + maxH + 800;
    });
  });
}
async function label(parent, text, x, y, size, color) {
  var f = await fontFor('Golos Text', size > 60 ? 500 : 400);
  var t = figma.createText(); parent.appendChild(t);
  t.fontName = f; t.characters = text; t.fontSize = size;
  t.fills = [{ type: 'SOLID', color: color || { r: 0.55, g: 0.58, b: 0.56 }, opacity: 1 }];
  t.x = x; t.y = y;
  return t;
}
function fitSection(kind) {
  var c = S.containers[kind]; if (!c || !c.section) return;
  var w = 100, h = 100;
  c.parent.children.forEach(function (ch) { w = Math.max(w, ch.x + ch.width + 200); h = Math.max(h, ch.y + ch.height + 200); });
  if (c.parent.resizeWithoutConstraints) c.parent.resizeWithoutConstraints(w, h); else c.parent.resize(w, h);
}

async function buildFrames(data) {
  var kind = data.kind === 'mobile' ? 'mobile' : 'desktop';
  var c = S.containers[kind]; if (!c) return;
  for (var i = 0; i < data.frames.length; i++) {
    var fr = data.frames[i];
    S.label = (kind === 'desktop' ? 'Десктоп: ' : 'Мобильные: ') + fr.title;
    var p = S.pos[kind + '/' + data.row + '/' + fr.id] || { x: 0, y: 0 };
    var cap = await label(c.parent, fr.title + (fr.file ? '  ·  ' + fr.file : ''), p.x, p.y - 110, kind === 'desktop' ? 56 : 36, { r: 0.93, g: 0.94, b: 0.92 });
    cap.setPluginData('blik', '1');
    var root = Object.assign({}, fr.node, { x: p.x, y: p.y, n: fr.title + (fr.state ? ' (состояние)' : '') + ' — ' + (kind === 'desktop' ? '1440' : '390') });
    var node = await build(root, c.parent, data.images, false);
    node.setPluginData('blik', '1');
    node.clipsContent = true;
    try {
      node.layoutGrids = kind === 'desktop'
        ? [{ pattern: 'COLUMNS', alignment: 'STRETCH', gutterSize: 24, count: 12, offset: 56, visible: false, color: { r: 0.71, g: 0.94, b: 0.42, a: 0.08 } }]
        : [{ pattern: 'COLUMNS', alignment: 'STRETCH', gutterSize: 16, count: 4, offset: 20, visible: false, color: { r: 0.71, g: 0.94, b: 0.42, a: 0.08 } }];
    } catch (e) { /* без сетки */ }
    S.frames++;
    post({ type: 'progress', done: S.count, total: S.total, label: S.label });
    await tick();
  }
}

/* ---------------- дизайн-система ---------------- */
async function findStyle(list, name) { for (var i = 0; i < list.length; i++) if (list[i].name === name) return list[i]; return null; }
async function buildDesignSystem(data) {
  var c = S.containers.ds; if (!c) return;
  var P = c.parent;
  S.label = 'Дизайн-система';
  var localPaint = figma.getLocalPaintStylesAsync ? await figma.getLocalPaintStylesAsync() : figma.getLocalPaintStyles();
  var localText = figma.getLocalTextStylesAsync ? await figma.getLocalTextStylesAsync() : figma.getLocalTextStyles();
  var GROUP = { '--bg': 'Фон', '--bg-2': 'Фон', '--bg-3': 'Фон', '--panel': 'Стекло', '--panel-2': 'Стекло', '--stroke': 'Линии', '--stroke-2': 'Линии', '--text': 'Текст', '--muted': 'Текст', '--dim': 'Текст', '--green': 'Акцент', '--lime': 'Акцент', '--glow': 'Акцент', '--c1': 'Группы', '--c2': 'Группы', '--c3': 'Группы', '--c4': 'Группы', '--beam': 'Группы' };
  var NOTE = { '--c1': 'устройства и производство', '--c2': 'бизнес и разработка', '--c3': 'данные и ИИ', '--c4': 'инфраструктура и защита' };
  var title = await label(P, 'ПКБ БЛИК+ — дизайн-система сайта', 0, -360, 120, { r: 0.93, g: 0.94, b: 0.92 }); title.setPluginData('blik', '1');
  var sub = await label(P, 'Собрано плагином из site/assets/css/blik.css и страниц сайта. Цвета — Paint Styles, шрифты — Text Styles, блоки — компоненты.', 0, -190, 36); sub.setPluginData('blik', '1');
  // цвета
  var colors = (data.tokens && data.tokens.colors) || [];
  var h1 = await label(P, 'Цвета', 0, 0, 72, { r: 0.93, g: 0.94, b: 0.92 }); h1.setPluginData('blik', '1');
  var x = 0, y = 140;
  for (var i = 0; i < colors.length; i++) {
    var col = colors[i]; if (col.name === '--beam') continue;
    var nm = (GROUP[col.name] || 'Прочее') + '/' + col.name.replace(/^--/, '') + (NOTE[col.name] ? ' — ' + NOTE[col.name] : '');
    var pnt = { type: 'SOLID', color: rgb(col.c), opacity: col.c.a === undefined ? 1 : col.c.a };
    var ps = await findStyle(localPaint, nm);
    if (!ps) { ps = figma.createPaintStyle(); ps.name = nm; }
    ps.paints = [pnt];
    ps.description = col.name + ': ' + col.raw;
    S.paintIndex[colorKey(pnt)] = S.paintIndex[colorKey(pnt)] || ps.id;
    var sw = figma.createFrame(); P.appendChild(sw); sw.name = nm; sw.resize(240, 300); sw.x = x; sw.y = y; sw.fills = [{ type: 'SOLID', color: { r: 0.08, g: 0.09, b: 0.09 }, opacity: 1 }]; sw.cornerRadius = 20; sw.setPluginData('blik', '1');
    var chip = figma.createRectangle(); sw.appendChild(chip); chip.resize(240, 180); chip.x = 0; chip.y = 0; chip.fills = [pnt]; chip.topLeftRadius = 20; chip.topRightRadius = 20;
    try { if (chip.setFillStyleIdAsync) await chip.setFillStyleIdAsync(ps.id); else chip.fillStyleId = ps.id; } catch (e) { /* */ }
    await label(sw, col.name, 18, 196, 26, { r: 0.93, g: 0.94, b: 0.92 });
    await label(sw, col.raw.length > 26 ? col.raw.slice(0, 26) + '…' : col.raw, 18, 238, 20);
    x += 264; if (x > 264 * 8) { x = 0; y += 330; }
  }
  // градиент заголовков
  var gp = { type: 'GRADIENT_LINEAR', gradientTransform: [[1, 0, 0], [0, 1, 0]], gradientStops: [{ position: 0, color: { r: 0.38, g: 0.7, b: 0.22, a: 1 } }, { position: 0.6, color: { r: 0.706, g: 0.941, b: 0.416, a: 1 } }, { position: 1, color: { r: 1, g: 1, b: 1, a: 1 } }] };
  var gs = await findStyle(localPaint, 'Акцент/Градиент выделения в заголовке');
  if (!gs) { gs = figma.createPaintStyle(); gs.name = 'Акцент/Градиент выделения в заголовке'; }
  gs.paints = [gp];
  y += 400;
  // шрифты
  var h2 = await label(P, 'Шрифты: Unbounded (заголовки, цифры) и Golos Text (текст, интерфейс)', 0, y, 72, { r: 0.93, g: 0.94, b: 0.92 }); h2.setPluginData('blik', '1');
  y += 160;
  var ts = data.textStyles || [], colX = { 'Десктоп': 0, 'Мобильные': 2600 }, ty = { 'Десктоп': y, 'Мобильные': y };
  for (var k = 0; k < ts.length; k++) {
    var s = ts[k], grp = s.name.split('/')[0];
    var font = await fontFor(s.f, s.w);
    var st = await findStyle(localText, s.name);
    if (!st) { st = figma.createTextStyle(); st.name = s.name; }
    st.fontName = font; st.fontSize = s.z; st.lineHeight = { unit: 'PIXELS', value: s.lh }; st.letterSpacing = { unit: 'PIXELS', value: s.ls || 0 };
    if (s.tc) st.textCase = s.tc; else st.textCase = 'ORIGINAL';
    st.description = s.f + ' ' + s.w + ', ' + s.z + '/' + s.lh + ' px' + (s.cls ? ', класс .' + s.cls : '');
    S.textIndex[textKey(s)] = st.id;
    var lb = await label(P, s.name + ' — ' + s.f + ' ' + s.w + ', ' + s.z + '/' + s.lh, colX[grp] || 0, ty[grp], 22); lb.setPluginData('blik', '1');
    var t = figma.createText(); P.appendChild(t); t.fontName = font; t.characters = s.z > 60 ? 'От микросхемы' : 'От микросхемы до ИИ-системы';
    t.fontSize = s.z; t.lineHeight = { unit: 'PIXELS', value: s.lh }; t.letterSpacing = { unit: 'PIXELS', value: s.ls || 0 };
    t.fills = [{ type: 'SOLID', color: rgb(s.c || { r: 0.93, g: 0.94, b: 0.92 }), opacity: 1 }];
    try { if (t.setTextStyleIdAsync) await t.setTextStyleIdAsync(st.id); else t.textStyleId = st.id; } catch (e) { /* */ }
    t.x = colX[grp] || 0; t.y = ty[grp] + 40; t.setPluginData('blik', '1');
    ty[grp] += 40 + Math.max(s.lh, 30) + 70;
  }
  y = Math.max(ty['Десктоп'], ty['Мобильные']) + 200;
  // отступы и сетки
  var h3 = await label(P, 'Отступы и сетки', 0, y, 72, { r: 0.93, g: 0.94, b: 0.92 }); h3.setPluginData('blik', '1');
  y += 160;
  var sizes = (data.tokens && data.tokens.sizes_desktop) || [], sx = 0;
  for (var m = 0; m < sizes.length; m++) {
    var z = sizes[m]; if (!(z.px > 0)) continue;
    var bar = figma.createRectangle(); P.appendChild(bar); bar.resize(Math.min(z.px, 400), 48); bar.x = sx; bar.y = y + 50; bar.fills = [{ type: 'SOLID', color: { r: 0.706, g: 0.941, b: 0.416 }, opacity: 0.8 }]; bar.name = z.name; bar.setPluginData('blik', '1');
    var l2 = await label(P, z.name + ' = ' + z.px + ' px (' + z.raw + ')', sx, y, 22); l2.setPluginData('blik', '1');
    sx += Math.max(Math.min(z.px, 400), 260) + 60;
  }
  y += 200;
  var grids = [['Сетка 1440: 12 колонок, поле 56, промежуток 24', 1440, 900, 12, 56, 24], ['Сетка 390: 4 колонки, поле 20, промежуток 16', 390, 844, 4, 20, 16]];
  var gx = 0;
  for (var g = 0; g < grids.length; g++) {
    var G = grids[g];
    var gf = figma.createFrame(); P.appendChild(gf); gf.name = G[0]; gf.resize(G[1], G[2]); gf.x = gx; gf.y = y + 60;
    gf.fills = [{ type: 'SOLID', color: { r: 0.035, g: 0.043, b: 0.039 }, opacity: 1 }];
    gf.layoutGrids = [{ pattern: 'COLUMNS', alignment: 'STRETCH', gutterSize: G[5], count: G[3], offset: G[4], visible: true, color: { r: 0.71, g: 0.94, b: 0.42, a: 0.12 } }];
    gf.setPluginData('blik', '1');
    var l3 = await label(P, G[0], gx, y, 26); l3.setPluginData('blik', '1');
    gx += G[1] + 200;
  }
  y += 1100;
  // компоненты
  var h4 = await label(P, 'Компоненты', 0, y, 72, { r: 0.93, g: 0.94, b: 0.92 }); h4.setPluginData('blik', '1');
  y += 180;
  var cx = 0, rowH = 0, comps = data.components || [];
  for (var q = 0; q < comps.length; q++) {
    var cp = comps[q];
    S.label = 'Компонент: ' + cp.name;
    var w = cp.node.w;
    if (cx > 0 && cx + w > 3200) { cx = 0; y += rowH + 160; rowH = 0; }
    var l4 = await label(P, cp.name, cx, y, 24); l4.setPluginData('blik', '1');
    var root = Object.assign({}, cp.node, { x: cx, y: y + 50, n: cp.name });
    var comp;
    try { comp = await build(root, P, data.images, true); }
    catch (e) { warn('Компонент «' + cp.name + '» не собран: ' + (e && e.message)); continue; }
    comp.setPluginData('blik', '1');
    comp.description = 'Из страницы сайта: ' + cp.page;
    cx += w + 120; rowH = Math.max(rowH, cp.node.h + 50);
    await tick();
  }
  S.frames++;
}

/* ---------------- сообщения из интерфейса ---------------- */
figma.ui.onmessage = async function (msg) {
  try {
    if (msg.type === 'begin') {
      S = { warnings: {}, fontCache: {}, imageCache: {}, paintIndex: {}, textIndex: {}, count: 0, total: msg.total || 0, frames: 0, errors: 0, opts: msg.options || { link: true }, label: '' };
      post({ type: 'progress', done: 0, total: S.total, label: 'Шрифты…' });
      S.fonts = await loadFontList();
      if (!S.fonts['Unbounded']) warn('В Figma нет шрифта Unbounded — заголовки будут Inter. Установите Unbounded с Google Fonts и пересоберите.');
      if (!S.fonts['Golos Text']) warn('В Figma нет шрифта Golos Text — текст будет Inter. Установите Golos Text с Google Fonts и пересоберите.');
      await figma.loadFontAsync({ family: 'Inter', style: 'Regular' });
      var kinds = [];
      if (msg.summary.some(function (f) { return f.kind === 'design-system'; })) kinds.push('ds');
      if (msg.summary.some(function (f) { return f.kind === 'desktop'; })) kinds.push('desktop');
      if (msg.summary.some(function (f) { return f.kind === 'mobile'; })) kinds.push('mobile');
      await preparePages(kinds);
      layout(msg.summary.filter(function (f) { return f.kind !== 'design-system'; }));
      for (var i = 0; i < S.rowTitles.length; i++) {
        var r = S.rowTitles[i], c = S.containers[r.kind]; if (!c) continue;
        var t = await label(c.parent, r.row, r.x, r.y, r.kind === 'desktop' ? 160 : 110, { r: 0.706, g: 0.941, b: 0.416 }); t.setPluginData('blik', '1');
      }
      post({ type: 'ready' });
    } else if (msg.type === 'file') {
      var data = msg.data;
      if (data.kind === 'design-system') await buildDesignSystem(data);
      else await buildFrames(data);
      post({ type: 'file-done', name: msg.name, done: S.count });
    } else if (msg.type === 'end') {
      ['ds', 'desktop', 'mobile'].forEach(fitSection);
      var first = S.containers.desktop || S.containers.ds || S.containers.mobile;
      if (first && first.page !== figma.currentPage) {
        if (figma.setCurrentPageAsync) await figma.setCurrentPageAsync(first.page); else figma.currentPage = first.page;
      }
      var vis = figma.currentPage.children.filter(function (n) { return n.getPluginData && n.getPluginData('blik') === '1'; });
      if (vis.length) figma.viewport.scrollAndZoomIntoView(vis);
      post({ type: 'finished', count: S.count, frames: S.frames, warnings: Object.keys(S.warnings), errors: S.errors });
      figma.notify('Макет ПКБ БЛИК+ собран: ' + S.count + ' слоёв');
    } else if (msg.type === 'close') {
      figma.closePlugin();
    }
  } catch (e) {
    post({ type: 'error', text: String(e && e.message ? e.message : e), stack: e && e.stack ? String(e.stack).slice(0, 600) : '' });
  }
};
