#!/usr/bin/env node
/*
 * Скриншоты страницы для проверки вёрстки (Playwright уже установлен в окружении).
 *   node site/tools/shot.cjs <страница.html> <папка> [ширины…]     по умолчанию 1440 390
 * Сохраняет <имя>-<ширина>-fold.png (первый экран) и <имя>-<ширина>-full.png (вся страница,
 * после прокрутки — чтобы сработали анимации появления). Печатает горизонтальное переполнение и ошибки консоли.
 */
const { chromium } = require('playwright');
const path = require('path'); const fs = require('fs');
(async () => {
  const [page, out = '.', ...ws] = process.argv.slice(2);
  if (!page) { console.log('usage: node shot.cjs <page.html> <outdir> [widths…]'); process.exit(1); }
  fs.mkdirSync(out, { recursive: true });
  const widths = ws.length ? ws.map(Number) : [1440, 390];
  const name = path.basename(page, '.html');
  const browser = await chromium.launch();
  for (const w of widths) {
    const ctx = await browser.newContext({ viewport: { width: w, height: w <= 640 ? 844 : 900 }, deviceScaleFactor: 1 });
    const p = await ctx.newPage(); const errs = [];
    p.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
    p.on('pageerror', (e) => errs.push('PAGEERROR ' + e.message));
    p.on('requestfailed', (r) => errs.push('REQFAIL ' + r.url()));
    await p.goto('file://' + path.resolve(page)); await p.waitForTimeout(2500);
    // главная: знак собирается к 8,3 с — снимаем первый экран с готовым знаком (из файла видео не рисуется — там и так неподвижный знак)
    if (await p.evaluate(() => !!(window.__hlogo && window.__hlogo.finish && (window.__hlogo.finish(), 1)))) await p.waitForTimeout(400);
    await p.screenshot({ path: path.join(out, `${name}-${w}-fold.png`) });
    const H = await p.evaluate(() => document.body.scrollHeight);
    for (let y = 0; y < H; y += 350) { await p.evaluate((y) => scrollTo(0, y), y); await p.waitForTimeout(70); }
    await p.waitForTimeout(1500);
    await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(700);
    await p.addStyleTag({ content: '.step{opacity:1!important}' });
    await p.screenshot({ path: path.join(out, `${name}-${w}-full.png`), fullPage: true });
    const sw = await p.evaluate(() => [document.documentElement.scrollWidth, innerWidth]);
    const wide = await p.evaluate(() => [...document.querySelectorAll('main *')].filter((e) => {
      const r = e.getBoundingClientRect(); if (!r.width || r.right <= innerWidth + 1 || e.closest('.marquee, [data-overflow-ok]') || getComputedStyle(e).position === 'fixed') return false;
      // не считаем то, что обрезано родителем с overflow (hidden/clip/auto) внутри окна
      for (let a = e.parentElement; a && a !== document.body; a = a.parentElement) { const o = getComputedStyle(a).overflowX; if (o !== 'visible' && a.getBoundingClientRect().right <= innerWidth + 1) return false; }
      return true; }).slice(0, 6).map((e) => (e.className && e.className.baseVal !== undefined ? e.tagName : e.tagName + '.' + e.className) + ' →' + Math.round(e.getBoundingClientRect().right)));
    console.log(`${w}px: высота ${H}, ширина документа ${sw[0]} (окно ${sw[1]})${sw[0] > sw[1] ? ' ← ГОРИЗОНТАЛЬНАЯ ПРОКРУТКА' : ''}; вылезают: ${JSON.stringify(wide)}; ошибки: ${JSON.stringify(errs)}`);
    await ctx.close();
  }
  await browser.close();
})();
