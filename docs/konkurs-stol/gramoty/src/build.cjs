// PDF и превью грамот: node docs/konkurs-stol/gramoty/src/build.cjs (нужен Playwright с Chromium)
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');
const DIR = __dirname, OUT = path.join(DIR, '..'), PREV = path.join(OUT, 'prevyu');
const JOBS = ['diplom-1-mesto', 'diplom-2-mesto', 'diplom-3-mesto', 'gramota-uchastnika', 'diplomy-nominacii', 'imennye']
  .filter((n) => fs.existsSync(path.join(DIR, n + '.html')));
(async () => {
  fs.mkdirSync(PREV, { recursive: true });
  const b = await chromium.launch();
  for (const n of JOBS) {
    const p = await b.newPage({ viewport: { width: 1123, height: 794 }, deviceScaleFactor: 1.5 });
    await p.goto('file://' + path.join(DIR, n + '.html'));
    await p.evaluate(() => document.fonts.ready);
    await p.waitForTimeout(200);
    await p.pdf({ path: path.join(OUT, n + '.pdf'), format: 'A4', landscape: true, printBackground: true, preferCSSPageSize: true });
    if (n !== 'imennye') {
      const pages = await p.$$('.page');
      const shots = n === 'diplomy-nominacii' ? [0, 1, pages.length - 1] : [0];
      for (const i of shots) await pages[i].screenshot({ path: path.join(PREV, n + (shots.length > 1 ? `-${i + 1}` : '') + '.png') });
    }
    await p.close();
    console.log('готово', n);
  }
  await b.close();
})();
