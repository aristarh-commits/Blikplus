// Полностраничные скриншоты страниц на нескольких ширинах (Node + Playwright).
// Запуск: node shoot.js <папка> <ширины через запятую: d1920,d1440,t768,m390> "<url>|<имя>" ...
// Пример: node shoot.js ../screenshots/pages d1440,m390 "https://www.reksoft.com/|home"
// Перед съёмкой ставит cookie согласия и прокручивает страницу, чтобы сработали анимации и ленивые картинки.
const { chromium } = require('playwright');
const fs = require('fs');
const [,, outDir, vpCsv, ...pages] = process.argv;
const VPS = { d1920: [1920,1080], d1440: [1440,900], t768: [768,1024], m390: [390,844] };
const vps = vpCsv.split(',');
fs.mkdirSync(outDir, { recursive: true });
(async () => {
  const browser = await chromium.launch();
  for (const vp of vps) {
    const [w,h] = VPS[vp];
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, deviceScaleFactor: 1, locale: 'ru-RU' });
    await ctx.addCookies([{ name: 'cookie_consent', value: 'technical', domain: '.reksoft.com', path: '/' }]);
    for (const p of pages) {
      const [url, name] = p.split('|');
      const page = await ctx.newPage();
      try {
        await page.goto(url, { waitUntil: 'networkidle', timeout: 60000 });
        // scroll through to trigger observers/lazy images
        const total = await page.evaluate(() => document.documentElement.scrollHeight);
        for (let y = 0; y < total; y += Math.round(h*0.6)) {
          await page.evaluate(y => window.scrollTo(0, y), y);
          await page.waitForTimeout(250);
        }
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.waitForTimeout(1200);
        await page.screenshot({ path: `${outDir}/${name}__${vp}__fold.png` });
        await page.screenshot({ path: `${outDir}/${name}__${vp}__full.png`, fullPage: true });
        const H = await page.evaluate(() => document.documentElement.scrollHeight);
        console.log('ok', vp, name, H);
      } catch (e) { console.log('ERR', vp, name, e.message.split('\n')[0]); }
      await page.close();
    }
    await ctx.close();
  }
  await browser.close();
})();
