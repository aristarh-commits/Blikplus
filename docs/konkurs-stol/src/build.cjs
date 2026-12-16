// Сборка PDF и превью: node docs/konkurs-stol/src/build.cjs (нужен Playwright с Chromium)
const { chromium } = require('playwright');
const path = require('path');
const DIR = __dirname, OUT = path.join(DIR, '..');
const JOBS = [
  ['shablon-risunka.html', 'shablon-risunka.pdf', true],
  ['byulleten.html', 'byulleten.pdf', false],
];
(async () => {
  const b = await chromium.launch();
  for (const [src, pdf, landscape] of JOBS) {
    const p = await b.newPage();
    await p.goto('file://' + path.join(DIR, src));
    await p.evaluate(() => document.fonts.ready);
    await p.pdf({ path: path.join(OUT, pdf), format: 'A4', landscape, printBackground: true, preferCSSPageSize: true });
    if (process.argv[2]) { // превью листов: node build.cjs <папка>
      const w = landscape ? 1123 : 794, h = landscape ? 794 : 1123;
      await p.setViewportSize({ width: w, height: h });
      const n = await p.$$eval('.page', (a) => a.length);
      for (let i = 0; i < n; i++) {
        const el = (await p.$$('.page'))[i];
        await el.screenshot({ path: path.join(process.argv[2], pdf.replace('.pdf', `-${i + 1}.png`)) });
      }
    }
    await p.close();
    console.log('готово', pdf);
  }
  await b.close();
})();
