// Снимок открытки: PNG и JPEG. Запуск: node docs/otkrytki/den-energetika-2026-blik/render.cjs
const path = require('path');
const { chromium } = require('playwright');
const HERE = __dirname;
(async () => {
  const b = await chromium.launch();
  for (const [file, out, W, H, k] of [['card-messendzhery.html', 'den-energetika-blik-messendzhery', 1080, 1350, 1.5], ['card.html', 'den-energetika-blik', 1600, 1000, 1.5]]) {
    const ctx = await b.newContext({ viewport: { width: W, height: H }, deviceScaleFactor: k });
    const p = await ctx.newPage();
    await p.goto('file://' + path.join(HERE, file));
    await p.evaluate(() => document.fonts.ready);
    await p.waitForTimeout(300);
    const el = await p.$('.card');
    await el.screenshot({ path: path.join(HERE, out + '.png') });
    await el.screenshot({ path: path.join(HERE, out + '.jpg'), type: 'jpeg', quality: 92 });
    console.log(out, W * k + '×' + H * k);
    await ctx.close();
  }
  await b.close();
})();
