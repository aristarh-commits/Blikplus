#!/usr/bin/env python3
"""Грамоты и дипломы конкурса «Придумай стол для переговорной».

Пишет HTML-листы A4 (альбомная ориентация) в эту папку; build.cjs снимает их в PDF и PNG.

    python3 docs/konkurs-stol/gramoty/src/gramoty.py              # пустые бланки: имя вписывается от руки
    python3 docs/konkurs-stol/gramoty/src/gramoty.py spisok.csv   # плюс именные листы по списку

Список — CSV с разделителем «;» и строкой заголовков: вид;имя;проект;номинация
вид: 1, 2, 3, гран-при, участник или номинация. Пример: 1;Маша Иванова;Стол-волна;

Номинации — как на странице конкурса: https://blik-pkb.ru/journal/table-contest/
"""
import csv, html, json, math, os, re, sys

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..', '..'))
REL = lambda p: os.path.relpath(os.path.join(ROOT, p), HERE)

def f(v):
    return ('%.2f' % v).rstrip('0').rstrip('.')

# с сайта, в том же порядке и теми же словами
NOMINATIONS = [
    ('Гран‑при', 'Лучший итог: высокие баллы жюри и много звёзд от зрителей.'),
    ('Выбор зала', 'Работа, которой сотрудники отдали больше всего звёзд.'),
    ('Полёт фантазии', 'Идея, до которой не додумался никто. Даже искусственный интеллект.'),
    ('Станок, держись!', 'Самый сложный в изготовлении стол: мастера фабрики посмотрели и вздохнули.'),
    ('До горизонта', 'Самый длинный стол. За ним поместился бы весь офис — хотя бы на бумаге.'),
    ('Гость из будущего', 'Самый хай‑тек, будто стол прилетел из 2126 года.'),
    ('Главный конструктор', 'Самые продуманные размеры, опоры и место для ног.'),
    ('Цифровой двойник', 'Лучшая 3D‑модель.'),
    ('Золотой карандаш', 'Лучший рисунок на бумаге.'),
    ('Маленькое КБ', 'Стол, который придумали вместе: с братьями, сёстрами или друзьями.'),
    ('«Ого!»', 'Деталь, после которой жюри сказало «ого»: тайник, подсветка или полка для кота.'),
]
norm = lambda s: s.replace('‑', '-').replace('«', '').replace('»', '').strip().lower()

# металл: тёмный, средний, светлый, текст на медали
METAL = {
    'gold':   ('#7d5c14', '#d2a93c', '#fff3c4', '#4e3a0c'),
    'silver': ('#5f686e', '#b9c3c9', '#ffffff', '#30383d'),
    'bronze': ('#6a3a1a', '#bf7a44', '#f7cfa6', '#44230d'),
    'green':  ('#2d5a1b', '#61b239', '#e2f8c8', '#1c3a10'),
}
# акцент листа для печати: тёмный, средний, светлый
ACCENT = {
    'gold':   ('#8a6516', '#c2932a', '#efd690'),
    'silver': ('#56606a', '#909ba2', '#d9dfe3'),
    'bronze': ('#7a4220', '#b06a36', '#ecc19a'),
    'green':  ('#2f6a1c', '#52972f', '#bfe59a'),
}

TEXTS = {
    '1': 'Конкуренция была жёсткой: юные конструкторы прислали смелые, красивые и&nbsp;по‑настоящему инженерные проекты, а&nbsp;жюри спорило до&nbsp;последней минуты. Твой стол оказался лучшим&nbsp;— в&nbsp;нём есть всё, что нужно победителю: яркая идея, точный расчёт и&nbsp;характер. Так держать!',
    '2': 'Борьба шла на&nbsp;равных, и&nbsp;каждый балл давался с&nbsp;боем. Твой проект поднялся на&nbsp;вторую ступень пьедестала: смелая идея, продуманные детали и&nbsp;настоящая инженерная хватка. До&nbsp;золота оставался всего один шаг&nbsp;— и&nbsp;мы уверены, что он ещё впереди!',
    '3': 'В&nbsp;конкурсе сошлись сильнейшие юные конструкторы, и&nbsp;попасть в&nbsp;тройку лучших было очень непросто. Твой стол справился: яркая идея, уверенная рука и&nbsp;любовь к&nbsp;делу. Место в&nbsp;тройке лидеров&nbsp;— заслуженное, гордимся!',
    'g': 'Главная награда международного конкурса. Твой проект покорил и&nbsp;строгое жюри, и&nbsp;зрителей: высокие баллы инженеров и&nbsp;россыпь звёзд от&nbsp;сотрудников. В&nbsp;борьбе сильнейших идей эта оказалась самой яркой. Поздравляем с&nbsp;Гран‑при!',
    'u': 'Конкурс собрал юных конструкторов, и&nbsp;каждый проект был достоин внимания жюри. Твой стол&nbsp;— это смелая идея, старание и&nbsp;настоящий конструкторский характер. Великие вещи начинаются с&nbsp;одного рисунка, и&nbsp;твой уже готов. Спасибо за&nbsp;участие&nbsp;— так держать!',
    'n': 'Среди сильных работ международного конкурса твой проект выделился и&nbsp;заслужил отдельную награду жюри. Это признание таланта, смелости и&nbsp;умения думать как настоящий конструктор. Гордимся и&nbsp;ждём новых идей!',
}

def mix(a, b, t):
    """Смешать два цвета #rrggbb: t — доля второго. Сплошные цвета вместо прозрачности надёжнее печатаются из PDF."""
    ca = [int(a[i:i + 2], 16) for i in (1, 3, 5)]
    cb = [int(b[i:i + 2], 16) for i in (1, 3, 5)]
    return '#%02x%02x%02x' % tuple(round(x + (y - x) * t) for x, y in zip(ca, cb))

def pts(L):
    return ' '.join('%s,%s' % (f(a), f(b)) for a, b in L)

def star(cx, cy, r):
    s = r / 12
    P = [(12, 0), (12.6, 6.6), (17.4, 11.4), (24, 12), (17.4, 12.6), (12.6, 17.4), (12, 24), (11.4, 17.4), (6.6, 12.6), (0, 12), (6.6, 11.4), (11.4, 6.6)]
    return 'M' + ' L'.join('%s %s' % (f(cx + (x - 12) * s), f(cy + (y - 12) * s)) for x, y in P) + 'Z'

def guilloche(cx, cy, bands):
    """Гильош: переплетённые волнистые кольца r = R0 + a·sin(n·t + φ)."""
    out = []
    for R0, a, n, m, cls in bands:
        for j in range(m):
            ph = 2 * math.pi * j / (m * n) * n / 2
            p = []
            for i in range(721):
                t = 2 * math.pi * i / 720
                r = R0 + a * math.sin(n * t + ph * 2)
                p.append('%s %s' % (f(cx + r * math.cos(t)), f(cy + r * math.sin(t))))
            out.append('<path class="%s" d="M%sZ"/>' % (cls, ' L'.join(p)))
    return ''.join(out)

# ---------- медаль ----------
def medal_svg(cx, cy, R, metal, center, uid):
    d, m, l, t = METAL[metal]
    o = []
    def tail(x0, ang, cid, sc):
        a = math.radians(ang)
        L, w = R * 1.9, R * .5
        ex, ey = x0 + L * math.sin(a), cy + L * math.cos(a)
        px, py = math.cos(a) * w / 2, -math.sin(a) * w / 2
        notch = (ex - math.sin(a) * w * .42, ey - math.cos(a) * w * .42)
        P = [(x0 - px, cy - py), (x0 + px, cy + py), (ex + px, ey + py), notch, (ex - px, ey - py)]
        stripe = [(x0, cy), (ex - math.sin(a) * w * .2, ey - math.cos(a) * w * .2)]
        return ('<polygon fill="url(#%s)" points="%s"/>' % (cid, pts(P))
                + '<path class="rib-s" stroke="%s" d="M%s %s L%s %s"/>' % (sc, f(stripe[0][0]), f(stripe[0][1]), f(stripe[1][0]), f(stripe[1][1])))
    # лавровые ветви из «листьев-пластин»
    for side in (-1, 1):
        for k in range(12):
            ang = math.radians(104 + k * 11.5) if side < 0 else math.radians(76 - k * 11.5)
            rr = R * 1.12
            x, y = cx + rr * math.cos(ang), cy + rr * math.sin(ang)
            rot = math.degrees(ang) + (90 if side < 0 else -90) + (-34 if side < 0 else 34)
            Lf = R * (.215 - .006 * k)
            o.append('<ellipse class="leaf" cx="%s" cy="%s" rx="%s" ry="%s" transform="rotate(%s %s %s)" fill="url(#mt-%s)" stroke="%s"/>' % (f(x), f(y), f(Lf), f(Lf * .38), f(rot), f(x), f(y), uid, d))
    o.append(tail(cx - R * .3, -17, 'rg-' + uid, '#93d468'))
    o.append(tail(cx + R * .3, 17, 'rd-' + uid, '#6d7873'))
    n = 72
    wedges = []
    for i in range(n):
        a0, a1 = 2 * math.pi * i / n, 2 * math.pi * (i + 1) / n
        r1 = R * .78
        r2 = lambda a: R * (1 + .045 * math.sin(6 * a))
        pa = [(cx + r1 * math.cos(a0), cy + r1 * math.sin(a0)), (cx + r2(a0) * math.cos(a0), cy + r2(a0) * math.sin(a0)),
              (cx + r2(a1) * math.cos(a1), cy + r2(a1) * math.sin(a1)), (cx + r1 * math.cos(a1), cy + r1 * math.sin(a1))]
        wedges.append('<polygon class="%s" points="%s"/>' % ('w1' if i % 2 else 'w2', pts(pa)))
    o.append('<g fill="url(#mt-%s)">%s</g>' % (uid, ''.join(w.replace(' class="w1"', '') for w in wedges if 'w1' in w)))
    o.append('<g fill="url(#mtd-%s)">%s</g>' % (uid, ''.join(w.replace(' class="w2"', '') for w in wedges if 'w2' in w)))
    o.append('<circle cx="%s" cy="%s" r="%s" fill="url(#mt-%s)" stroke="%s" stroke-width=".35"/>' % (f(cx), f(cy), f(R * .78), uid, d))
    o.append('<circle cx="%s" cy="%s" r="%s" fill="url(#mr-%s)" stroke="%s" stroke-width=".25"/>' % (f(cx), f(cy), f(R * .62), uid, d))
    # блик на диске
    gr = R * .55
    o.append('<path class="glint" stroke="%s" d=' % mix(l, '#ffffff', .6) + '"M%s %s A%s %s 0 0 1 %s %s"/>' % (f(cx - gr * math.cos(math.radians(30))), f(cy - gr * math.sin(math.radians(30)) + gr * .02), f(gr), f(gr), f(cx - gr * math.sin(math.radians(20))), f(cy - gr * math.cos(math.radians(20)))))
    rr = R * .70
    o.append('<path id="arc-%s" d="M%s %s a%s %s 0 1 1 %s 0 a%s %s 0 1 1 %s 0" fill="none"/>' % (uid, f(cx - rr), f(cy), f(rr), f(rr), f(2 * rr), f(rr), f(rr), f(-2 * rr)))
    o.append('<text class="ring-t" fill="%s"><textPath href="#arc-%s" textLength="%s" lengthAdjust="spacing">МЕЖДУНАРОДНЫЙ ДЕТСКИЙ КОНКУРС • 2026 • ПКБ БЛИК+ •</textPath></text>' % (t, uid, f(2 * math.pi * rr - 1.2)))
    o.append(center.replace('{t}', t).replace('{cx}', f(cx)).replace('{cy}', f(cy)).replace('{l}', l))
    # искры вокруг
    for dx, dy, s in ((1.55, -.95, 2.6), (-1.6, -.55, 1.7), (1.32, .28, 1.3), (-1.05, -1.22, 1.1)):
        o.append('<path class="spark" d="%s"/>' % star(cx + dx * R, cy + dy * R, s))
    return '\n'.join(o)

def defs(uid, metal, acc):
    d, m, l, t = METAL[metal]
    ad, am, al = ACCENT[acc]
    return f"""
<linearGradient id="mt-{uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{d}"/><stop offset=".32" stop-color="{m}"/><stop offset=".5" stop-color="{l}"/><stop offset=".68" stop-color="{m}"/><stop offset="1" stop-color="{d}"/></linearGradient>
<linearGradient id="mtd-{uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{mix(d, '#000000', .12)}"/><stop offset=".32" stop-color="{mix(m, '#000000', .12)}"/><stop offset=".5" stop-color="{mix(l, '#000000', .12)}"/><stop offset=".68" stop-color="{mix(m, '#000000', .12)}"/><stop offset="1" stop-color="{mix(d, '#000000', .12)}"/></linearGradient>
<radialGradient id="mr-{uid}" cx=".38" cy=".32" r=".8"><stop offset="0" stop-color="{l}"/><stop offset=".55" stop-color="{m}"/><stop offset="1" stop-color="{d}"/></radialGradient>
<linearGradient id="rg-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#2f5f1d"/><stop offset=".5" stop-color="#61b239"/><stop offset="1" stop-color="#3d7a25"/></linearGradient>
<linearGradient id="rd-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#1a1f1d"/><stop offset=".5" stop-color="#4a5450"/><stop offset="1" stop-color="#242a28"/></linearGradient>
<linearGradient id="fr-{uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{ad}"/><stop offset=".3" stop-color="{am}"/><stop offset=".5" stop-color="{al}"/><stop offset=".7" stop-color="{am}"/><stop offset="1" stop-color="{ad}"/></linearGradient>
<linearGradient id="pn-{uid}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f6fbf2"/><stop offset=".55" stop-color="#eef6e7"/><stop offset="1" stop-color="#e3efd8"/></linearGradient>"""

def band(b0, b1, W, H, per=8):
    """Гильош-лента между линиями рамки: три переплетённые волны по каждой стороне (явными путями — в PDF это вектор)."""
    mid, out = (b0 + b1) / 2, {'bw1': [], 'bw2': [], 'bw3': []}
    for cls, ph, k, amp in (('bw1', 0, 1, .95), ('bw2', math.pi, 1, .95), ('bw3', 0, 2, .45)):
        for horiz, c in ((True, mid), (True, H - mid), (False, mid), (False, W - mid)):
            L = (W if horiz else H) - 2 * b0
            n = int(L / per * 12)
            p = []
            for i in range(n + 1):
                u = L * i / n
                v = c + amp * math.sin(2 * math.pi * k * u / per + ph)
                p.append('%s %s' % ((f(b0 + u), f(v)) if horiz else (f(v), f(b0 + u))))
            out[cls].append('M' + ' L'.join(p))
    return ''.join('<path class="%s" d="%s"/>' % (k, ' '.join(v)) for k, v in out.items())

def wave(L, h, ph, k=1, amp=.95):
    p = []
    for i in range(41):
        x = L * i / 40
        p.append('%s %s' % (f(x), f(h / 2 + amp * math.sin(2 * math.pi * k * x / L + ph))))
    return 'M' + ' L'.join(p)

def _mark_paths():
    """Контуры знака ПКБ БЛИК+ из site/assets/img/logo-mark.svg (система координат 0…100)."""
    svg = open(os.path.join(ROOT, 'site/assets/img/logo-mark.svg'), encoding='utf-8').read()
    inner = re.search(r'<g fill-rule="evenodd">(.*)</g></svg>', svg, re.S).group(1)
    return re.sub(r' fill="#[0-9A-Fa-f]{6}"', '', inner)
MARK = _mark_paths()

def spiro(cx, cy, R, r, d, turns, n=900):
    """Гипотрохоида — розетка, как на гильошированных бланках."""
    p = []
    for i in range(n + 1):
        t = 2 * math.pi * turns * i / n
        x = (R - r) * math.cos(t) + d * math.cos((R - r) / r * t)
        y = (R - r) * math.sin(t) - d * math.sin((R - r) / r * t)
        p.append('%s %s' % (f(cx + x), f(cy + y)))
    return 'M' + ' L'.join(p)

# Светлая берёзовая фанера: на сайте стол тёмный (под тёмную сцену), на грамоте — цвета обычной светлой фанеры.
# Оттенки дерева со сцены переводятся по яркости в эту шкалу: от тени на пластинах до светлой кромки.
PLY_RAMP = [(0, '#ab8e66'), (.3, '#c8ab82'), (.55, '#dec69e'), (.78, '#ecdbba'), (1, '#f8efdc')]
PLY_LINE = (138, 104, 62)   # линии слоёв и кромки пластин


def ply(hexc):
    r, g, b = (int(hexc[i:i + 2], 16) for i in (1, 3, 5))
    t = min(1, (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255 / 0.78)
    for (t0, c0), (t1, c1) in zip(PLY_RAMP, PLY_RAMP[1:]):
        if t <= t1:
            return mix(c0, c1, (t - t0) / (t1 - t0))
    return PLY_RAMP[-1][1]


def light_plywood(defs, body):
    def hx(r, g, b):
        return '#%02x%02x%02x' % (r, g, b)

    def wood(r, g, b):   # тёплые серо-коричневые оттенки дерева; зелёный свет, чёрные тени и белые блики не трогаем
        return r >= g >= b and (r, g, b) != (0, 0, 0) and r - b < 90 and not (r > 250 and g > 250)

    def stop(m):
        c = m.group(1)
        r, g, b = (int(c[i:i + 2], 16) for i in (1, 3, 5))
        if wood(r, g, b):
            return 'stop-color="%s"' % ply(c)
        if g > r + 10 and g < 200:   # отблеск светодиода на кромке — светло-зелёный на светлой фанере
            return 'stop-color="%s"' % mix(ply(c), '#b4f06a', .45)
        return m.group(0)
    defs = re.sub(r'stop-color="(#[0-9a-fA-F]{6})"', stop, defs)

    def col(m):
        r, g, b = int(m.group(2)), int(m.group(3)), int(m.group(4))
        a = m.group(5)
        if m.group(1) == 'stroke' and (r, g, b) == (237, 240, 235):   # светлая обводка пластин -> кромка фанеры
            return 'stroke:rgba(%d, %d, %d, 0.55)' % PLY_LINE
        if not wood(r, g, b):
            return m.group(0)
        c = ply(hx(r, g, b))
        if a is None:
            return '%s:%s' % (m.group(1), c)
        if float(a) >= .5:   # волокна и линии слоёв: тоньше и светлее, как у берёзы
            return '%s:rgba(%d, %d, %d, %.2f)' % ((m.group(1),) + PLY_LINE + (float(a) * .6,))
        return '%s:rgba(%s, %s)' % (m.group(1), ', '.join(str(int(c[i:i + 2], 16)) for i in (1, 3, 5)), a)
    body = re.sub(r'(fill|stroke):rgba?\((\d+), (\d+), (\d+)(?:, ([\d.]+))?\)', col, body)
    # беспроводные зарядки на столешнице: лаймовый контур на светлой фанере не виден — берём фирменный зелёный
    body = body.replace('fill:rgba(180, 240, 106, 0.04);stroke:rgba(180, 240, 106, 0.5)',
                        'fill:rgba(82, 151, 47, 0.07);stroke:rgba(82, 151, 47, 0.6)')
    # тень под светлым столом — тёплая и мягче
    body = body.replace('fill:rgb(0, 0, 0);stroke:none;opacity:0.7', 'fill:rgb(92, 72, 44);stroke:none;opacity:0.5')
    return defs, body


def site_table(uid):
    """Стол с сайта: финальный стол с первого экрана записи о конкурсе (https://blik-pkb.ru/journal/table-contest/).
    Снимок лежит в stol-s-sajta.svg; обновить его со страницы — node stol-s-sajta.cjs.
    Возвращает (defs, рисунок, рамка рисунка в координатах сцены)."""
    svg = open(os.path.join(HERE, 'stol-s-sajta.svg'), encoding='utf-8').read()
    x0, y0, x1, y1 = map(float, re.search(r'data-box="([^"]+)"', svg).group(1).split())
    defs = re.search(r'<defs>(.*?)</defs>', svg, re.S).group(1)
    body = re.search(r'</defs>(.*)</svg>', svg, re.S).group(1)
    defs, body = light_plywood(defs, body)
    # Полупрозрачная обводка поверх градиентной заливки: poppler (просмотрщики PDF в Linux) рисует такие пластины
    # бледными. Заменяем обводку сплошным цветом — тем же оттенком, смешанным с серединой градиента.
    stops = {gid: re.findall(r'stop-color="(#[0-9a-fA-F]{6})"', g)
             for gid, g in re.findall(r'<linearGradient id="([^"]+)"[^>]*>(.*?)</linearGradient>', defs, re.S)}
    def solid_stroke(m):
        st = m.group(0)
        g = re.search(r'fill:url\(#([^)]+)\)', st)
        c = re.search(r'stroke:rgba\((\d+), (\d+), (\d+), ([\d.]+)\)', st)
        if not g or not c or g.group(1) not in stops:
            return st
        cs = stops[g.group(1)]
        base = cs[len(cs) // 2]
        top = '#%02x%02x%02x' % tuple(int(c.group(k)) for k in (1, 2, 3))
        return st.replace(c.group(0), 'stroke:' + mix(base, top, float(c.group(4))))
    body = re.sub(r'style="[^"]*"', solid_stroke, body)
    ids = re.findall(r'id="([^"]+)"', defs)
    for i in ids:   # на одной странице PDF несколько листов: id у каждого свои
        defs = defs.replace('id="%s"' % i, 'id="%s-%s"' % (i, uid))
        body = body.replace('url(#%s)' % i, 'url(#%s-%s)' % (i, uid))
        defs = defs.replace('url(#%s)' % i, 'url(#%s-%s)' % (i, uid)).replace('href="#%s"' % i, 'href="#%s-%s"' % (i, uid))
    return defs, body, (x0 - 4, y0 - 4, x1 + 4, y1 + 2)

QR_URL = 'https://blik-pkb.ru/journal/table-contest/'

def load_qr():
    """QR-код страницы конкурса: готовый лежит в qr-konkurs.json. Если адрес поменяли, код
    пересчитывается библиотекой segno (pip install segno) и сохраняется туда же."""
    path = os.path.join(HERE, 'qr-konkurs.json')
    if os.path.exists(path):
        q = json.load(open(path, encoding='utf-8'))
        if q.get('url') == QR_URL:
            return q
    import segno
    rows = [list(r) for r in segno.make(QR_URL, error='m', micro=False).matrix]
    d = []
    for y, r in enumerate(rows):
        x = 0
        while x < len(r):
            if r[x]:
                x0 = x
                while x < len(r) and r[x]:
                    x += 1
                d.append('M%d %dh%dv1h-%dz' % (x0, y, x - x0, x - x0))
            else:
                x += 1
    q = {'url': QR_URL, 'size': len(rows), 'd': ''.join(d)}
    json.dump(q, open(path, 'w', encoding='utf-8'))
    return q

QR = load_qr()

# ---------- фон за текстом: защищённый бланк ----------
PX0, PY0, PX1, PY1 = 186, 16, 281, 194   # панель с рисунком
TXT_X0, TXT_X1, TXT_Y0, TXT_Y1 = 13.6, PX0 - 3.4, 15.2, 194.8


def paper(uid, wx, wy, am, al):
    """Фон за текстом, как у ценных бумаг: поле тонких волнистых линий с «линзой» вокруг водяного знака,
    мягкое металлическое сияние за заголовком, лавровый венок, гильош-розетки, кольцо микротекста и знак ПКБ БЛИК+.
    Всё сплошными светлыми цветами, без прозрачности — одинаково печатается и выглядит в любом просмотрщике."""
    o = []
    # сияние за заголовком и подзаголовком, цвета награды
    o.append(f'<radialGradient id="hw-{uid}" gradientUnits="userSpaceOnUse" cx="78" cy="84" r="70" gradientTransform="translate(78 84) scale(1 .42) translate(-78 -84)">'
             f'<stop offset="0" stop-color="{mix(al, "#ffffff", .62)}"/><stop offset=".45" stop-color="{mix(al, "#ffffff", .84)}"/><stop offset="1" stop-color="#ffffff"/></radialGradient>')
    o.append(f'<rect x="{TXT_X0}" y="{TXT_Y0}" width="{f(TXT_X1 - TXT_X0)}" height="{f(TXT_Y1 - TXT_Y0)}" fill="url(#hw-{uid})"/>')
    # поле волнистых линий: линии раздвигаются вокруг водяного знака, как под лупой
    lines = []
    y0 = TXT_Y0 + .9
    k = 0
    while y0 < TXT_Y1 - .5:
        p = []
        n = int((TXT_X1 - TXT_X0) / 1.1)
        for i in range(n + 1):
            x = TXT_X0 + (TXT_X1 - TXT_X0) * i / n
            dx, dy = x - wx, y0 - wy
            lens = .55 * math.exp(-(dx * dx + dy * dy) / (46 * 46))
            y = y0 + dy * lens + .42 * math.sin(2 * math.pi * x / 11.5 + k * .55) * (1 - lens)
            p.append('%s %s' % (f(x), f(min(TXT_Y1, max(TXT_Y0, y)))))
        lines.append('M' + ' L'.join(p))
        y0 += 1.55
        k += 1
    o.append(f'<path class="pf" stroke="{mix(am, "#ffffff", .86)}" d="{" ".join(lines)}"/>')
    o.append(f'<rect class="pf-b" x="{TXT_X0}" y="{TXT_Y0}" width="{f(TXT_X1 - TXT_X0)}" height="{f(TXT_Y1 - TXT_Y0)}" rx="3" stroke="{mix(am, "#ffffff", .6)}"/>')
    # лавровые ветви вокруг водяного знака: стебель по дуге, пары заострённых листьев к вершине
    stems, leaves = [], []
    def leaf(x, y, dx, dy, L, w):
        tx, ty = x + dx * L, y + dy * L
        mx, my = x + dx * L * .48, y + dy * L * .48
        px, py = -dy * w, dx * w
        return 'M%s %sQ%s %s %s %sQ%s %s %s %sZ' % (f(x), f(y), f(mx + px), f(my + py), f(tx), f(ty), f(mx - px), f(my - py), f(x), f(y))
    RB = 50.5
    for side in (-1, 1):
        a0, a1 = (math.radians(122), math.radians(222)) if side < 0 else (math.radians(58), math.radians(-42))
        n = 40
        stems.append('M' + ' L'.join('%s %s' % (f(wx + RB * math.cos(a0 + (a1 - a0) * i / n)), f(wy + RB * math.sin(a0 + (a1 - a0) * i / n))) for i in range(n + 1)))
        pairs = 10
        for j in range(pairs):
            u = (j + .5) / pairs
            a = a0 + (a1 - a0) * u
            x, y = wx + RB * math.cos(a), wy + RB * math.sin(a)
            tx, ty = (-math.sin(a), math.cos(a)) if side < 0 else (math.sin(a), -math.cos(a))   # к вершине ветви
            rx, ry = math.cos(a), math.sin(a)                                                     # от центра
            L = 6.4 - 2.6 * u
            for out in (1, -1):
                c, sn = math.cos(math.radians(38)), math.sin(math.radians(38)) * out
                dx, dy = tx * c + rx * sn, ty * c + ry * sn
                leaves.append(leaf(x, y, dx, dy, L, L * .2))
        a = a1
        x, y = wx + RB * math.cos(a), wy + RB * math.sin(a)
        tx, ty = (-math.sin(a), math.cos(a)) if side < 0 else (math.sin(a), -math.cos(a))
        leaves.append(leaf(x, y, tx, ty, 3.6, .72))
    o.append(f'<path class="stem" stroke="{mix(am, "#ffffff", .62)}" d="{" ".join(stems)}"/>')
    o.append(f'<path class="lf" fill="{mix(am, "#ffffff", .9)}" stroke="{mix(am, "#ffffff", .62)}" d="{"".join(leaves)}"/>')
    # гильош-розетки и знак
    o.append(f'<circle cx="{wx}" cy="{wy}" r="43.6" fill="#ffffff"/>')
    o.append(f'<path class="rs" stroke="{mix(am, "#ffffff", .74)}" d="{spiro(wx, wy, 42, 11.6, 18, 29, 1800)}"/>')
    o.append(f'<path class="rs" stroke="{mix("#52972f", "#ffffff", .8)}" d="{spiro(wx, wy, 31, 7.4, 11, 31, 1400)}"/>')
    o.append(f'<path class="rs" stroke="{mix(am, "#ffffff", .78)}" d="{spiro(wx, wy, 17.5, 4.1, 6.2, 37, 1100)}"/>')
    o.append(f'<circle cx="{wx}" cy="{wy}" r="12.6" fill="#ffffff" stroke="{mix(am, "#ffffff", .7)}" stroke-width=".18"/>')
    o.append(f'<g fill="{mix("#52972f", "#ffffff", .8)}" transform="translate({wx - 9.6} {wy - 9.6}) scale(.192)">{MARK}</g>')
    # кольцо микротекста
    rr = 45.6
    o.append(f'<path id="mt-ring-{uid}" d="M{f(wx - rr)} {wy} a{rr} {rr} 0 1 1 {f(2 * rr)} 0 a{rr} {rr} 0 1 1 {f(-2 * rr)} 0" fill="none"/>')
    ring = 'ПКБ БЛИК+ • МЕЖДУНАРОДНЫЙ ДЕТСКИЙ КОНКУРС «ПРИДУМАЙ СТОЛ ДЛЯ ПЕРЕГОВОРНОЙ» • 2026 • '
    o.append(f'<text class="mt-ring" fill="{mix(am, "#ffffff", .58)}"><textPath href="#mt-ring-{uid}" textLength="{f(2 * math.pi * rr - .8)}" lengthAdjust="spacing">{ring * 2}</textPath></text>')
    return '<g class="paper">' + ''.join(o) + '</g>'


# ---------- лист ----------

def sheet(kind, uid, name='', project='', nom=None, no=''):
    metal = {'1': 'gold', '2': 'silver', '3': 'bronze', 'g': 'gold'}.get(kind, 'green')
    acc = metal
    ad, am, al = ACCENT[acc]
    mcx, mcy, R = (PX0 + PX1) / 2, 58, 23.5
    if kind in '123':
        center = ('<text class="m-num" x="{cx}" y="%s" fill="{l}" transform="translate(.35 .35)">%s</text>'
                  '<text class="m-num" x="{cx}" y="%s" fill="{t}">%s</text>'
                  '<text class="m-cap" x="{cx}" y="%s" fill="{t}">МЕСТО</text>') % (f(mcy + 6.3), kind, f(mcy + 6.3), kind, f(mcy + 11))
    else:
        cap = {'u': 'УЧАСТНИК', 'g': 'ГРАН-ПРИ'}.get(kind, 'ЛАУРЕАТ')
        center = ('<path d="%s" fill="{l}" transform="translate(.35 .35)"/><path d="%s" fill="{t}"/>'
                  '<text class="m-cap" x="{cx}" y="%s" fill="{t}">%s</text>') % (star(mcx, mcy - 2.2, 7.2), star(mcx, mcy - 2.2, 7.2), f(mcy + 10.6), cap)
    title = 'ГРАМОТА' if kind == 'u' else 'ДИПЛОМ'
    md, mm, ml, mt = METAL[metal]
    def foil(text):
        """Подзаголовок «металлом», как медаль: градиент и светлый оттиск под буквами."""
        g = 'sg-' + uid
        return ('<p class="sub" aria-label="%s"><svg viewBox="0 0 152 10" width="152mm" height="10mm" aria-hidden="true">'
                '<defs><linearGradient id="%s" x1="0" x2="1" gradientUnits="objectBoundingBox">'
                '<stop offset="0" stop-color="%s"/><stop offset=".35" stop-color="%s"/><stop offset=".55" stop-color="%s"/><stop offset=".8" stop-color="%s"/><stop offset="1" stop-color="%s"/></linearGradient></defs>'
                '<text x=".2" y="7.9" fill="%s" transform="translate(.28 .28)">%s</text><text x=".2" y="7.9" fill="url(#%s)">%s</text></svg></p>') % (
            text, g, md, mix(mm, md, .35), md, mix(mm, md, .2), md, mix(ml, '#ffffff', .2) if metal != 'silver' else '#dfe5e8', text, g, text)
    if kind in '123':
        sub = foil('%s место' % {'1': 'I', '2': 'II', '3': 'III'}[kind])
    elif kind == 'u':
        sub = foil('участника конкурса')
    elif kind == 'g':
        sub = foil('Гран-при') + '<p class="nom-d">%s</p>' % html.escape(NOMINATIONS[0][1])
    else:
        if nom and nom[0]:
            nn = nom[0] if nom[0].startswith('«') else '«%s»' % nom[0]
            sub = ('<p class="sub sub--s">в&nbsp;номинации</p><p class="nom">%s</p>' % html.escape(nn)
                   + ('<p class="nom-d">%s</p>' % html.escape(nom[1]) if nom[1] else ''))
        else:
            sub = '<p class="sub sub--s">в&nbsp;номинации</p><p class="nom nom--blank">«<i></i>»</p>'
    nm = '<span class="fill">%s</span>' % html.escape(name) if name else ''
    pj = '<span class="fill fill--s">%s</span>' % html.escape(project) if project else ''
    W, H = 297, 210
    # рамка: внешняя линия, гильош-лента, внутренняя линия, розетки в углах
    b0, b1 = 7.2, 9.8
    frame = band(b0, b1, W, H) + (f'<rect class="fr1" x="{b0}" y="{b0}" width="{W - 2 * b0}" height="{H - 2 * b0}" stroke="url(#fr-{uid})"/>'
             f'<rect class="fr2" x="{b1}" y="{b1}" width="{W - 2 * b1}" height="{H - 2 * b1}"/>')
    for x, y in ((b0 + 1.3, b0 + 1.3), (W - b0 - 1.3, b0 + 1.3), (W - b0 - 1.3, H - b0 - 1.3), (b0 + 1.3, H - b0 - 1.3)):
        frame += (f'<circle cx="{f(x)}" cy="{f(y)}" r="3" class="crn" stroke="url(#fr-{uid})"/>'
                  f'<path class="crn-r" stroke="{am}" d="{spiro(x, y, 2.6, .65, 1.15, 13, 520)}"/>'
                  f'<path class="crn-s" d="{star(x, y, 1.05)}" fill="{ad}"/>')
    frame += f'<path class="tick" stroke="{am}" d="M5.2 15 V5.2 H15 M282 5.2 H291.8 V15 M291.8 195 V204.8 H282 M15 204.8 H5.2 V195"/>'
    micro = 'МЕЖДУНАРОДНЫЙ ДЕТСКИЙ КОНКУРС «ПРИДУМАЙ СТОЛ ДЛЯ ПЕРЕГОВОРНОЙ» • ПКБ БЛИК+ • 2026 • '
    frame += (f'<text class="micro" x="{W / 2}" y="12.4" textLength="{W - 34}" lengthAdjust="spacing" fill="{am}">{micro * 2}</text>'
              f'<text class="micro" x="{W / 2}" y="199.1" textLength="{W - 34}" lengthAdjust="spacing" fill="{am}">{micro * 2}</text>')
    wx, wy = 128, 132
    wm = paper(uid, wx, wy, am, al)
    # панель: сетка чертежа, гильош вокруг медали, стол, QR и дата
    grid = []
    for gx in range(int(PX0) + 5, int(PX1), 5):
        grid.append(f'<path class="{"g1" if gx % 10 == 0 else "g2"}" d="M{gx} {PY0} V{PY1}"/>')
    for gy in range(int(PY0) + 4, int(PY1), 5):
        grid.append(f'<path class="{"g1" if gy % 10 == 0 else "g2"}" d="M{PX0} {gy} H{PX1}"/>')
    gl = guilloche(mcx, mcy, [(32, 1.6, 22, 6, 'gl1'), (38.5, 2.4, 30, 8, 'gl2'), (45.5, 1.4, 44, 5, 'gl1')]).replace('class="gl1"', 'class="gl1" stroke="%s"' % mix(am, '#eef6e7', .45))
    # стол с сайта — финальный кадр сцены записи о конкурсе, прямо на светлой панели
    tdefs, tbody, (sx0, sy0, sx1, sy1) = site_table(uid)
    tx0, tx1 = PX0 + 3, PX1 - 3
    sc = (tx1 - tx0) / (sx1 - sx0)
    ty0 = 113
    ty1 = ty0 + (sy1 - sy0) * sc
    tile = (f'<defs>{tdefs}</defs>'
            f'<g transform="translate({tx0} {f(ty0)}) scale({f(sc)}) translate({f(-sx0)} {f(-sy0)})">{tbody}</g>'
            f'<text class="tb-cap" x="{f((PX0 + PX1) / 2)}" y="{f(ty1 + 6)}" fill="{ad}">ФАНЕРА · ЧПУ · ДО&#160;3&#160;М</text>')
    qs = 13.5 / QR['size']
    qx, qy = PX0 + 6, PY1 - 6 - 13.5
    panel = (f'<rect x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4" fill="url(#pn-{uid})"/>'
             f'<rect x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4" fill="url(#ph-{uid})"/>'
             f'<g clip-path="url(#cp-{uid})"><g class="grid">{"".join(grid)}</g><g class="glc">{gl}</g>'
             f'</g>'
             f'<rect class="pn-b" x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4"/>'
             f'<path class="tick" stroke="{am}" d="M{PX0 - 2.5} {PY0 + 6} V{PY0 - 2.5} H{PX0 + 6} M{PX1 - 6} {PY0 - 2.5} H{PX1 + 2.5} V{PY0 + 6} M{PX1 + 2.5} {PY1 - 6} V{PY1 + 2.5} H{PX1 - 6} M{PX0 + 6} {PY1 + 2.5} H{PX0 - 2.5} V{PY1 - 6}"/>'
             + tile +
             f'<rect x="{f(qx - 1.2)}" y="{f(qy - 1.2)}" width="15.9" height="15.9" rx="1.4" class="qr-bg"/>'
             f'<path class="qr" transform="translate({f(qx)} {f(qy)}) scale({f(qs)})" d="{QR["d"]}"/>'
             f'<text class="pn-cap" x="{f(qx + 17.5)}" y="{f(qy + 5.6)}">Конкурс в&#160;журнале</text>'
             f'<text class="pn-cap2" x="{f(qx + 17.5)}" y="{f(qy + 9.6)}">blik-pkb.ru</text>'
             f'<text class="pn-date" x="{PX1 - 6}" y="{f(qy + 5.6)}" fill="{ad}">29 декабря</text>'
             f'<text class="pn-date2" x="{PX1 - 6}" y="{f(qy + 9.6)}">2026 года</text>')
    art = f"""<svg class="art" viewBox="0 0 {W} {H}" aria-hidden="true">
<defs>{defs(uid, metal, acc)}
<radialGradient id="ph-{uid}" gradientUnits="userSpaceOnUse" cx="{f(mcx)}" cy="{mcy}" r="150"><stop offset="0" stop-color="{mix(al, '#f6fbf2', .45)}"/><stop offset=".22" stop-color="#f4faf0"/><stop offset=".55" stop-color="#eef6e7"/><stop offset="1" stop-color="#e2eed7"/></radialGradient>
<clipPath id="cp-{uid}"><rect x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4"/></clipPath>
</defs>
{wm}
{frame}
{panel}
<g class="medal">{medal_svg(mcx, mcy, R, metal, center, uid)}</g>
</svg>"""
    # заголовок: слои «фанеры» под буквами и градиент спереди
    layers = ''.join('<text x="%s" y="%s" class="h-l" fill="%s">%s</text>' % (f(-.6 + i * .3), f(18.6 + i * .3), c, title)
                     for i, c in zip(range(5, 0, -1), ('#9a7444', '#bd935e', '#d3ae78', '#e3c693', '#efdcb6')))
    return f"""<section class="page" style="--ad:{ad};--am:{am};--al:{al}">
{art}
<div class="txt">
  <img class="logo" src="{REL('site/assets/img/logo.svg')}" alt="ПКБ БЛИК+">
  <p class="no">№&nbsp;<span>{html.escape(no)}</span></p>
  <p class="kick"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><ellipse cx="12" cy="12" rx="4.2" ry="10"/><path d="M2 12h20M4 6.6h16M4 17.4h16"/></svg>Международный детский конкурс</p>
  <p class="contest">«Придумай стол для&nbsp;переговорной»</p>
  <h1 aria-label="{title}"><svg viewBox="0 0 152 22" width="152mm" height="22mm" aria-hidden="true"><defs><linearGradient id="h1g-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#1a1f1d"/><stop offset=".55" stop-color="#2f3a35"/><stop offset="1" stop-color="#3f7a22"/></linearGradient></defs>{layers}<text x="-.6" y="18.6" fill="url(#h1g-{uid})">{title}</text></svg></h1>
  {sub}
  <p class="aw"><i></i>награждается<i></i></p>
  <p class="line line--name">{nm}</p>
  <p class="proj">за&nbsp;проект «<span class="line line--proj">{pj}</span>»</p>
  <p class="body">{TEXTS[kind]}</p>
</div>
<div class="sig">
  <div><p class="sig__t">Генеральный директор<br>ПКБ&nbsp;БЛИК+</p><i></i><p class="sig__n">О.&nbsp;В.&nbsp;Иванько</p></div>
  <div><p class="sig__t">Председатель<br>жюри конкурса</p><i></i><p class="sig__n sig__n--blank"></p></div>
</div>
</section>"""

CSS = r"""
@page { size: A4 landscape; margin: 0; }
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
body { color: #1f2522; font-family: "Golos Text", sans-serif; }
.page { position: relative; width: 297mm; height: 210mm; overflow: hidden; break-after: page; page-break-after: always; }
.page:last-child { break-after: auto; page-break-after: auto; }
.art { position: absolute; inset: 0; width: 297mm; height: 210mm; }
.fr1 { fill: none; stroke-width: .55; }
.fr2 { fill: none; stroke: #52972f; stroke-width: .2; }
.bw1, .bw2, .bw3 { fill: none; stroke-width: .13; }
.bw1 { stroke: var(--am); }
.bw2 { stroke: #75ac59; }
.bw3 { stroke: var(--al); stroke-width: .1; }
.crn { fill: #fff; stroke-width: .3; }
.tick { fill: none; stroke-width: .5; }
.micro { font: 600 1.25px "Golos Text", sans-serif; letter-spacing: .1px; text-anchor: middle; }
.g1 { stroke: #d3e5c6; stroke-width: .12; }
.g2 { stroke: #e2eedb; stroke-width: .08; }
.gl1, .gl2 { fill: none; stroke-width: .11; }
.gl1 { stroke: var(--am); }
.gl2 { stroke: #a8cd94; }
.pn-b { fill: none; stroke: #b5d4a4; stroke-width: .25; }
.tb-cap { font: 600 2.3px "Golos Text", sans-serif; letter-spacing: .5px; text-anchor: middle; }
.qr-bg { fill: #fff; stroke: #b5d4a4; stroke-width: .2; }
.qr { fill: #242a28; }
.pn-cap { font: 600 2.6px "Golos Text", sans-serif; fill: #242a28; }
.pn-cap2 { font: 400 2.4px "Golos Text", sans-serif; fill: #5c665f; }
.pn-date { font: 500 3.6px "Unbounded", sans-serif; text-anchor: end; }
.pn-date2 { font: 400 2.4px "Golos Text", sans-serif; fill: #5c665f; text-anchor: end; letter-spacing: .1px; }

.leaf { stroke-width: .08; }
.rib-s { stroke-width: .5; }
.glint { fill: none; stroke-width: 1.1; stroke-linecap: round; }
.spark { fill: var(--am); }
.ring-t { font: 600 2.05px "Golos Text", sans-serif; letter-spacing: .2px; }
.m-num { font: 500 16.5px "Unbounded", sans-serif; text-anchor: middle; }
.m-cap { font: 600 2.5px "Golos Text", sans-serif; text-anchor: middle; letter-spacing: .45px; }

.txt { position: absolute; left: 22mm; top: 18mm; width: 154mm; }
.logo { display: block; height: 12mm; width: auto; }
.kick { display: inline-flex; align-items: center; gap: 2.2mm; margin-top: 8.5mm; padding: 1.6mm 3.4mm 1.6mm 2.4mm; border: .3mm solid #9cc784; border-radius: 10mm; background: #f3f9ee;
  font: 600 10.5pt/1 "Golos Text", sans-serif; letter-spacing: .15em; text-transform: uppercase; color: #2f6a1c; }
.kick svg { width: 4.6mm; height: 4.6mm; fill: none; stroke: #52972f; stroke-width: 1.6; }
.contest { margin-top: 3mm; font: 300 14.5pt/1.25 "Unbounded", sans-serif; letter-spacing: -.01em; color: #242a28; }
h1 { margin-top: 5mm; height: 22mm; }
h1 svg { display: block; overflow: visible; }
h1 text { font: 500 20.5px "Unbounded", sans-serif; letter-spacing: .2px; }
.sub { margin-top: 1.4mm; font: 400 20pt/1.15 "Unbounded", sans-serif; letter-spacing: .01em; color: var(--ad); }
.sub--s { font-size: 13pt; color: #3f7a22; }
.nom { margin-top: 1mm; font: 500 18pt/1.15 "Unbounded", sans-serif; color: #242a28; }
.nom--blank { display: flex; align-items: flex-end; gap: 1mm; }
.nom--blank i { display: block; width: 112mm; height: 8mm; border-bottom: .3mm solid #242a28; }
.nom-d { margin-top: 1.4mm; font: 400 10pt/1.35 "Golos Text", sans-serif; color: #5c665f; max-width: 146mm; }
.aw { display: flex; align-items: center; gap: 2.4mm; margin-top: 7mm; font: 500 9pt/1 "Golos Text", sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #6b756e; }
.aw i { display: block; width: 8mm; height: .3mm; background: var(--am); }
.aw i:first-child { display: none; }
.line { display: block; border-bottom: .35mm solid #242a28; }
.line--name { position: relative; width: 150mm; height: 14mm; margin-top: 1mm; display: flex; align-items: flex-end; padding-bottom: 1.2mm; }
.line--name::after { content: ""; position: absolute; right: -1mm; bottom: -1.15mm; width: 1.9mm; height: 1.9mm; background: var(--am); transform: rotate(45deg); }
.fill { font: 400 21pt/1 "Unbounded", sans-serif; color: #1f2522; }
.proj { display: flex; align-items: flex-end; margin-top: 4mm; font: 400 11pt/1 "Golos Text", sans-serif; color: #3a423d; white-space: nowrap; }
.line--proj { width: 121mm; height: 6.5mm; border-bottom-width: .25mm; display: flex; align-items: flex-end; padding: 0 1mm .9mm; }
.fill--s { font: 500 11pt/1 "Golos Text", sans-serif; }
.nw { white-space: nowrap; }
.body { margin-top: 6mm; font: 400 11.4pt/1.5 "Golos Text", sans-serif; color: #343c37; text-wrap: pretty; }

.paper .pf { fill: none; stroke-width: .13; }
.paper .pf-b { fill: none; stroke-width: .2; }
.paper .lf { stroke-width: .15; }
.paper .stem { fill: none; stroke-width: .32; stroke-linecap: round; }
.paper .rs { fill: none; stroke-width: .12; }
.mt-ring { font: 500 1.55px "Golos Text", sans-serif; letter-spacing: .12px; }
.crn-r { fill: none; stroke-width: .1; }
.no { position: absolute; top: 3.2mm; right: 0; font: 500 8.5pt/1 "Golos Text", sans-serif; letter-spacing: .08em; color: #6b756e; display: flex; align-items: flex-end; gap: 1mm; }
.no span { display: inline-block; min-width: 26mm; border-bottom: .25mm solid #9aa39c; padding: 0 1mm .6mm; font: 500 9.5pt/1 "Unbounded", sans-serif; color: var(--ad); text-align: center; }
.sub svg { display: block; overflow: visible; }
.sub text { font: 400 7.05px "Unbounded", sans-serif; letter-spacing: .05px; }
.sig { position: absolute; left: 22mm; bottom: 18mm; width: 154mm; display: grid; grid-template-columns: 1fr 1fr; gap: 10mm; }
.sig > div { position: relative; display: grid; grid-template-columns: auto 1fr; grid-template-rows: auto auto; column-gap: 3mm; align-items: end; }
.sig__t { grid-row: 1 / 3; font: 400 8pt/1.3 "Golos Text", sans-serif; color: #5c665f; }
.sig i { display: block; height: 9mm; border-bottom: .3mm solid #242a28; }
.sig__n { margin-top: 1mm; font: 500 8.5pt/1 "Golos Text", sans-serif; color: #242a28; min-height: 3mm; display: flex; justify-content: space-between; align-items: baseline; }
.mp { font: 500 7pt/1 "Golos Text", sans-serif; color: #9aa39c; letter-spacing: .08em; }
"""

def nobreak(htm):
    """Неразрывный дефис U+2011 есть не во всех шрифтах (в PDF его подменил бы чужой шрифт):
    слова с ним пишем обычным дефисом и не даём переносить. SVG-фрагменты не трогаем."""
    import re
    parts = re.split(r'(<svg.*?</svg>)', htm, flags=re.S)
    fix = lambda t: re.sub(r'[^\s<>«»"]*\u2011[^\s<>«»",.!:;]*', lambda m: '<span class="nw">%s</span>' % m.group(0).replace('\u2011', '-'), t)
    return ''.join(x if x.startswith('<svg') else fix(x) for x in parts)

def doc(title, pages):
    return f"""<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><title>{title}</title>
<link rel="stylesheet" href="{REL('site/assets/css/fonts.css')}">
<style>{CSS}</style></head><body>
{nobreak(''.join(pages))}
</body></html>"""

def main():
    noms = [sheet('g', 'n0')] + [sheet('n', 'n%d' % i, nom=n) for i, n in enumerate(NOMINATIONS) if i] + [sheet('n', 'nx', nom=('', ''))]
    jobs = [
        ('diplom-1-mesto.html', 'Диплом I место', [sheet('1', 'a')]),
        ('diplom-2-mesto.html', 'Диплом II место', [sheet('2', 'a')]),
        ('diplom-3-mesto.html', 'Диплом III место', [sheet('3', 'a')]),
        ('gramota-uchastnika.html', 'Грамота участника', [sheet('u', 'a')]),
        ('diplomy-nominacii.html', 'Дипломы в номинациях', noms),
    ]
    if len(sys.argv) > 1:
        pages = []
        byname = {norm(n): (n, d) for n, d in NOMINATIONS}
        with open(sys.argv[1], encoding='utf-8-sig') as fh:
            for i, row in enumerate(csv.DictReader(fh, delimiter=';')):
                v = norm(row['вид'])
                nn = byname.get(norm(row.get('номинация') or ''), ((row.get('номинация') or '').strip(), ''))
                kind = {'1': '1', '2': '2', '3': '3', 'участник': 'u', 'номинация': 'n', 'гран-при': 'g'}[v]
                if kind == 'n' and norm(nn[0]) == 'гран-при':
                    kind = 'g'
                pages.append(sheet(kind, 'p%d' % i, (row.get('имя') or '').strip(), (row.get('проект') or '').strip(), nn, '2026/%03d' % (i + 1)))
        jobs.append(('imennye.html', 'Именные грамоты', pages))
    for name, title, pages in jobs:
        open(os.path.join(HERE, name), 'w', encoding='utf-8').write(doc(title, pages))
        print(name, len(pages))

if __name__ == '__main__':
    main()
