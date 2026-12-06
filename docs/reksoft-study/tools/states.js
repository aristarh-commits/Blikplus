// Скриншоты интерактивных состояний главной (шапка при скролле, мега-меню, навигация, поиск, модалка, ховеры).
// Запуск: node states.js <папка>   (снимает ширины 1440 и 390)
const { chromium } = require('playwright');
const out = process.argv[2];
require('fs').mkdirSync(out, { recursive: true });
const B = 'https://www.reksoft.com/';
(async () => {
  const browser = await chromium.launch();
  for (const [vp, w, h] of [['d1440',1440,900], ['m390',390,844]]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: h }, deviceScaleFactor: 1, locale: 'ru-RU' });
    await ctx.addCookies([{ name: 'cookie_consent', value: 'technical', domain: '.reksoft.com', path: '/' }]);
    const page = await ctx.newPage();
    const snap = async (n) => { await page.waitForTimeout(1500); await page.screenshot({ path: `${out}/state-${n}__${vp}.png` }); console.log('ok', vp, n); };
    const step = async (n, fn) => { try { await fn(); await snap(n); } catch (e) { console.log('ERR', vp, n, e.message.split('\n')[0]); } };
    await page.goto(B, { waitUntil: 'networkidle' });
    await page.waitForTimeout(1500);
    // header states
    await step('header-scrolled-down', async () => { await page.mouse.wheel(0, 1200); await page.waitForTimeout(800); });
    await step('header-scrolled-up', async () => { await page.mouse.wheel(0, -300); await page.waitForTimeout(800); });
    await page.evaluate(() => window.scrollTo(0, 0)); await page.waitForTimeout(800);
    if (vp === 'd1440') {
      await step('megamenu-industries', async () => { await page.hover('.header__menu a[data-dropdown-menu-key="0"]'); });
      await step('megamenu-services', async () => { await page.hover('.header__menu a[data-dropdown-menu-key="1"]'); });
      await page.mouse.move(700, 800); await page.waitForTimeout(800);
      await step('hover-menu-pill', async () => { await page.hover('.header__menu a[href="/solutions/"]'); });
      await page.mouse.move(700, 800);
    }
    await step('navigation-open', async () => { await page.click('[data-navigation-open]'); });
    if (vp === 'd1440') {
      await step('navigation-hover-box', async () => { await page.hover('.navigation__item[data-navigation-box] .navigation__link[href="/solutions/"]'); });
    }
    await step('navigation-sub', async () => { await page.click('.navigation__item[data-navigation-sub] button.navigation__link >> nth=0'); });
    await page.click('[data-navigation-close]').catch(()=>{}); await page.waitForTimeout(800);
    await step('search-open', async () => { await page.click('[data-search-open]'); await page.waitForTimeout(500); await page.fill('[data-search-input]', 'искусственный интеллект'); await page.waitForTimeout(2500); });
    await page.goto(B, { waitUntil: 'networkidle' }); await page.waitForTimeout(1000);
    await step('modal-feedback', async () => { await page.evaluate(() => { const a=document.querySelector('a[href="#modal-feedback"]'); a && a.click(); }); });
    await page.keyboard.press('Escape');
    // home sections hover
    await page.goto(B, { waitUntil: 'networkidle' }); await page.waitForTimeout(1000);
    await step('home-industries', async () => { await page.locator('.industries').scrollIntoViewIfNeeded(); await page.waitForTimeout(1200); if (vp==='d1440') await page.hover('.industry-item >> nth=2'); });
    await step('home-cases', async () => { await page.locator('.cases').scrollIntoViewIfNeeded(); await page.waitForTimeout(1200); if (vp==='d1440') await page.hover('.case-item >> nth=1'); });
    await step('home-services', async () => { await page.locator('.services').scrollIntoViewIfNeeded(); await page.waitForTimeout(1200); if (vp==='d1440') await page.hover('.service-item >> nth=1'); });
    await step('home-solutions', async () => { await page.locator('.solutions').scrollIntoViewIfNeeded(); await page.waitForTimeout(1200); if (vp==='d1440') await page.hover('.solutions__slide >> nth=0'); });
    await step('footer', async () => { await page.locator('.footer').scrollIntoViewIfNeeded(); await page.waitForTimeout(1200); });
    await ctx.close();
  }
  await browser.close();
})();
