#!/usr/bin/env node
/* Металлическое название ПКБ БЛИК+ под знаком на первом экране главной (index.html, svg .hlogo__word).
   Сам знак там — видео (assets/blik/, см. DESIGN.md); раньше этот скрипт запекал и металлический знак.
   Рисует буквы как металл: заливка — градиент «отражения», объём — SVG‑фильтр рельефа
   (рассеянный и зеркальный свет по размытому силуэту). Рельеф в браузере зависит от масштаба экрана,
   поэтому слои «запекаются» один раз в WebP с прозрачностью и вставляются на страницу картинками.

   Запуск из корня репозитория:  node site/tools/metal-logo.cjs
   Нужен Playwright с Chromium (как для проверок сайта). Скрипт пишет site/assets/img/metal-*.webp
   и сам проставляет x / y / width / height у <image> с этими файлами в site/index.html.
   После запуска: node site/tools/sync.mjs и node wordpress/tools/build-theme.mjs. */
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright');

const SITE = path.join(__dirname, '..');
const IMG = path.join(SITE, 'assets/img');
const INDEX = path.join(SITE, 'index.html');

/* ---------- формы (координаты как в index.html) ---------- */
// название: координаты svg .hlogo__word; «БЛИК» и плюс — одна картинка, «ПКБ» — по букве (буквы въезжают по очереди)
const BLIK = [
  ['translate(110.50 46) scale(.79)', 'M1 0H43L40 10H12V21H25C38 21 46 28 46 40.5S38 60 25 60H1ZM12 31V50H24C31 50 35 47 35 40.5S31 31 24 31Z'],
  ['translate(151.58 46) scale(.79)', 'M0 60 21 0H33L54 60H42L27 15 12 60Z'],
  ['translate(198.98 46) scale(.79)', 'M1 0H12V41L37 0H48V60H37V19L12 60H1Z'],
  ['translate(242.43 46) scale(.79)', 'M1 0H12V25H17L35 0H48L26 29 49 60H35L17 35H12V60H1Z'],
];
const BLIK_PLUS = ['translate(285.88 46) scale(.79)', 'M13 11H22V24H35V33H22V46H13V33H0V24H13Z'];
const PKB = [
  ['translate(111.50000 34) scale(0.01171875 -0.01171875)', 'M1317 0H1077V1257H432V0H193V1462H1317Z'],
  ['translate(133.18359 34) scale(0.01171875 -0.01171875)', 'M1315 0H1034L432 741V0H193V1462H432V754L1024 1462H1286L696 756Z'],
  ['translate(152.59375 34) scale(0.01171875 -0.01171875)', 'M1182 440Q1182 0 618 0H193V1462H1085V1257H432V868H606Q1182 868 1182 440ZM432 201H604Q776 201 856.0 257.5Q936 314 936 440Q936 561 855.5 614.5Q775 668 575 668H432Z'],
];

/* ---------- материалы ---------- */
// зелёный металл (плюс) — палитра зелёной ленты старого знака (docs/blik-brand/logo-blik-metal.png)
const GREEN = [[0, '#b6f56c'], [.2, '#6ccc1c'], [.4, '#349406'], [.47, '#226b02'], [.53, '#8ee23f'], [.63, '#d8fda6'], [.78, '#66c41a'], [1, '#3a9708']];
// хром букв: горизонт поперёк всего слова. Градиент задан в координатах самих букв
// (у «БЛИК» высота 0…60, у «ПКБ» — 0…1462 в единицах шрифта, ось Y перевёрнута)
const CHROME = [[0, '#ffffff'], [.36, '#eef1ef'], [.49, '#b4bab7'], [.53, '#6e7672'], [.6, '#a9b0ac'], [.82, '#f2f4f3'], [1, '#cdd3d0']];

const grad = (id, stops, attrs) => `<linearGradient id="${id}" ${attrs}>${stops.map(([o, c]) => `<stop offset="${o}" stop-color="${c}"/>`).join('')}</linearGradient>`;

// рельеф: sd — ширина фаски (в единицах слоя), ss — крутизна (на пиксель запекания, поэтому умножается на масштаб)
const relief = (id, { sd, ss, amb = .45, kd = 1.1, el = 48, ks = .9, ex = 14, el2 = 42, kr = .45, exr = 26, elr = 22, az = 225 }, scale) => {
  const s = (ss * scale).toFixed(2);
  return `<filter id="${id}" x="-5%" y="-5%" width="110%" height="110%" color-interpolation-filters="sRGB">
  <feGaussianBlur in="SourceAlpha" stdDeviation="${sd}" result="h"/>
  <feDiffuseLighting in="h" surfaceScale="${s}" diffuseConstant="${kd}" lighting-color="#fff" result="dif"><feDistantLight azimuth="${az}" elevation="${el}"/></feDiffuseLighting>
  <feSpecularLighting in="h" surfaceScale="${s}" specularConstant="${ks}" specularExponent="${ex}" lighting-color="#fff" result="spe"><feDistantLight azimuth="${az}" elevation="${el2}"/></feSpecularLighting>
  <feSpecularLighting in="h" surfaceScale="${s}" specularConstant="${kr}" specularExponent="${exr}" lighting-color="#e4f2ff" result="rim"><feDistantLight azimuth="${az - 180}" elevation="${elr}"/></feSpecularLighting>
  <feComposite in="SourceGraphic" in2="dif" operator="arithmetic" k1="${1 - amb}" k2="${amb}" result="lit"/>
  <feComposite in="spe" in2="rim" operator="arithmetic" k2="1" k3="1" result="sp"/>
  <feComposite in="sp" in2="SourceAlpha" operator="in" result="sp2"/>
  <feComposite in="lit" in2="sp2" operator="arithmetic" k2="1" k3="1" result="o"/>
  <feComposite in="o" in2="SourceAlpha" operator="in"/>
</filter>`;
};

const WORD_RELIEF = { sd: 1.1, ss: .55, ex: 16, kr: .35 };
const letters = (list) => list.map(([t, d]) => `<path transform="${t}" d="${d}"/>`).join('');

/* ---------- слои: имя файла, масштаб (px на единицу слоя), поля, содержимое ---------- */
const LAYERS = [
  { name: 'metal-word', scale: 4.5, pad: 2, relief: WORD_RELIEF,
    defs: grad('m', CHROME, 'gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="0" y2="60"') + grad('g', GREEN, 'x1="0" y1="0" x2="1" y2="1"'),
    body: `<g fill-rule="evenodd"><g fill="url(#m)">${letters(BLIK)}</g><path fill="url(#g)" transform="${BLIK_PLUS[0]}" d="${BLIK_PLUS[1]}"/></g>` },
  ...PKB.map((l, i) => ({ name: `metal-pkb-${i + 1}`, scale: 4.5, pad: 2, relief: WORD_RELIEF,
    defs: grad('m', CHROME, 'gradientUnits="userSpaceOnUse" x1="0" y1="1462" x2="0" y2="0"'),
    body: `<g fill="url(#m)" fill-rule="evenodd">${letters([l])}</g>` })),
];

(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  await page.setContent('<!doctype html><body></body>');
  let html = fs.readFileSync(INDEX, 'utf8');
  const out = {};
  for (const L of LAYERS) {
    const r = await page.evaluate(async ({ L, filter }) => {
      const NS = 'http://www.w3.org/2000/svg';
      // рамка слоя — по силуэту
      const probe = document.createElementNS(NS, 'svg');
      probe.innerHTML = `<defs>${L.defs}</defs><g>${L.body}</g>`;
      document.body.append(probe);
      const b = probe.lastElementChild.getBBox();
      probe.remove();
      const x = Math.floor((b.x - L.pad) * 4) / 4, y = Math.floor((b.y - L.pad) * 4) / 4;
      const w = Math.ceil((b.x + b.width + L.pad - x) * 4) / 4, h = Math.ceil((b.y + b.height + L.pad - y) * 4) / 4;
      const W = Math.round(w * L.scale), H = Math.round(h * L.scale);
      const svg = `<svg xmlns="${NS}" viewBox="${x} ${y} ${w} ${h}" width="${W}" height="${H}"><defs>${L.defs}${filter}</defs><g filter="url(#relief)">${L.body}</g></svg>`;
      const img = new Image();
      img.src = URL.createObjectURL(new Blob([svg], { type: 'image/svg+xml' }));
      await img.decode();
      const c = document.createElement('canvas'); c.width = W; c.height = H;
      c.getContext('2d').drawImage(img, 0, 0, W, H);
      const blob = await new Promise((res) => c.toBlob(res, 'image/webp', .92));
      const buf = new Uint8Array(await blob.arrayBuffer());
      let s = ''; for (let i = 0; i < buf.length; i += 0x8000) s += String.fromCharCode(...buf.subarray(i, i + 0x8000));
      return { x, y, w, h, W, H, b64: btoa(s), type: blob.type };
    }, { L: { defs: L.defs, body: L.body, pad: L.pad, scale: L.scale }, filter: relief('relief', L.relief, L.scale) });
    if (r.type !== 'image/webp') throw new Error(`${L.name}: браузер не умеет WebP (${r.type})`);
    const file = path.join(IMG, `${L.name}.webp`);
    fs.writeFileSync(file, Buffer.from(r.b64, 'base64'));
    out[L.name] = { x: r.x, y: r.y, width: r.w, height: r.h, px: [r.W, r.H], kb: +(fs.statSync(file).size / 1024).toFixed(1) };
    // координаты картинки в index.html
    const re = new RegExp(`<image([^>]*?)href="assets/img/${L.name}\\.webp"([^>]*?)/>`, 'g');
    let n = 0;
    html = html.replace(re, (m) => { n++; return m.replace(/ (x|y|width|height)="[^"]*"/g, '').replace('<image', `<image x="${r.x}" y="${r.y}" width="${r.w}" height="${r.h}"`); });
    out[L.name].inIndex = n;
  }
  fs.writeFileSync(INDEX, html);
  await browser.close();
  console.log(JSON.stringify(out, null, 1));
})();
