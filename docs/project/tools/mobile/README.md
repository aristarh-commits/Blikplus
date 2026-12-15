# Мобильные проверки сайта

Скрипты, которыми проверялся сайт на телефонах и планшетах (отчёт — [09-mobilnoe-testirovanie.md](../../09-mobilnoe-testirovanie.md)).
Заявки ни один скрипт не отправляет: запросы к `/wp-json/blik/v1/lead` перехватываются.

| Файл | Что делает |
|---|---|
| `pages.json` | список страниц (28) |
| `matrix.cjs` | вёрстка на 10 эмулированных устройствах: горизонтальная прокрутка, обрезанный текст, мелкий шрифт, маленькие и перекрытые зоны нажатия, шрифт полей < 16 px (iPhone увеличивает страницу при фокусе), картинки, ошибки в консоли |
| `anim.cjs` | анимации: переход логотипа на главной (реальное проигрывание, замедление процессора в 4 раза, раскадровка), на каждой странице — раскрытие блоков при прокрутке, сцены не выходят за край, мелкие подписи в схемах, снимки сцен |
| `safari/` | сравнение размеров сцен в Safari (WebKitGTK) и Chrome: находит блоки, которые в Safari сжимаются |

## Запуск

Нужен Node.js и Playwright с Chromium (`npm i playwright`, затем `npx playwright install chromium`).

```bash
node docs/project/tools/mobile/matrix.cjs
```

```bash
DEV="iPhone 13,iPhone 13 landscape" node docs/project/tools/mobile/anim.cjs
```

Переменные: `BASE` — адрес сайта (по умолчанию https://blik-pkb.ru; для локальной копии `site/` — `http://127.0.0.1:8765`, поднятой командой `python3 -m http.server 8765` в папке `site`), `DEV` — устройства через запятую (имена из Playwright), `PAGES` — страницы через запятую, `OUT` — папка для результатов (по умолчанию `out/` рядом со скриптами).

Safari — только на Linux с WebKitGTK:

```bash
sudo apt-get install -y webkit2gtk-driver xvfb && pip install selenium
```

```bash
Xvfb :99 -screen 0 1920x1080x24 &
```

```bash
python3 docs/project/tools/mobile/safari/cmp-webkit.py 390 && W=447 H=806 node docs/project/tools/mobile/safari/cmp-chromium.cjs
```

```bash
python3 docs/project/tools/mobile/safari/diff.py docs/project/tools/mobile/out/wk-390.json docs/project/tools/mobile/out/ch-447.json
```

Окно MiniBrowser не бывает уже 447 px, поэтому «телефон» в Safari — 447 px, и Chrome для сравнения запускается на той же ширине.
