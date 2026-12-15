// Chromium: те же размеры, что cmp-webkit.py. W=447 H=806 node cmp-chromium.cjs (447 — минимальная ширина окна MiniBrowser)
const { chromium, devices } = require('playwright'); const fs = require('fs');
const W = +(process.env.W || 447), H = +(process.env.H || 806);
const PAGES = JSON.parse(fs.readFileSync(__dirname + '/../pages.json'));
const BASE = process.env.BASE || 'https://blik-pkb.ru';
const OUT = process.env.OUT || __dirname + '/../out';
fs.mkdirSync(OUT, { recursive: true });
const U = (path) => BASE.includes('127.0.0.1') || BASE.includes('localhost') ? BASE + (path === '/' ? '/index.html' : path.replace(/\/$/, '.html')) : BASE + path; // локальная копия site/ — файлы .html
const code = fs.readFileSync(__dirname + '/collect.js', 'utf8');
(async () => {
  const b = await chromium.launch(); const { defaultBrowserType, viewport, ...d } = devices['iPhone 13'];
  const ctx = await b.newContext(W > 1000 ? { viewport: { width: W, height: H } } : { ...d, viewport: { width: W, height: H } });
  await ctx.route('**/wp-json/blik/v1/lead**', (r) => r.abort());
  const p = await ctx.newPage(); const res = {};
  for (const u of PAGES) { await p.goto(U(u), { waitUntil: 'load' }); await p.waitForTimeout(1500); res[u] = await p.evaluate(code); }
  fs.writeFileSync(OUT + `/ch-${W}.json`, JSON.stringify(res)); await b.close();
})();
