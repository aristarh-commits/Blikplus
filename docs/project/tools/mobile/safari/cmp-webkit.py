# Safari (WebKitGTK): размеры сцен и блоков с aspect-ratio на всех страницах. Запуск: python3 cmp-webkit.py 390 (ширина окна)
# Нужны пакеты webkit2gtk-driver, xvfb и selenium; Xvfb на :99. Через прокси: GIO_USE_PROXY_RESOLVER=libproxy.
import os, sys, time, json
from selenium import webdriver
from selenium.webdriver.webkitgtk.options import Options
from selenium.webdriver.webkitgtk.service import Service
os.environ['DISPLAY'] = ':99'
W = int(sys.argv[1]) if len(sys.argv) > 1 else 390
D = os.path.dirname(os.path.abspath(__file__))
PAGES = json.load(open(D + '/../pages.json'))
BASE = os.environ.get('BASE', 'https://blik-pkb.ru')
OUT = os.environ.get('OUT', D + '/../out'); os.makedirs(OUT, exist_ok=True)
local = '127.0.0.1' in BASE or 'localhost' in BASE  # локальная копия site/ — файлы .html
U = lambda p: BASE + ('/index.html' if p == '/' else p.rstrip('/') + '.html') if local else BASE + p
code = ''.join(l for l in open(D + '/collect.js') if not l.startswith('//'))
o = Options(); o.binary_location = '/usr/lib/x86_64-linux-gnu/webkit2gtk-4.1/MiniBrowser'; o.add_argument('--automation')
d = webdriver.WebKitGTK(options=o, service=Service('/usr/bin/WebKitWebDriver'))
res = {}
try:
    d.set_window_size(W, 844 if W < 1000 else 900)
    d.get(U('/contacts/')); time.sleep(3)  # прогрев: первый заход нового MiniBrowser иногда обрывается
    for u in PAGES:
        d.get(U(u)); time.sleep(1.5)
        res[u] = d.execute_script('return ' + code)
    res['_vw'] = d.execute_script('return innerWidth')
finally:
    json.dump(res, open(f'{OUT}/wk-{W}.json', 'w')); d.quit()
