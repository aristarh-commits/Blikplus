#!/usr/bin/env python3
"""Грамоты и дипломы конкурса «Придумай стол для переговорной».

Пишет HTML-листы A4 (альбомная ориентация) в эту папку; build.cjs снимает их в PDF и PNG.

    python3 docs/konkurs-stol/gramoty/src/gramoty.py              # пустые бланки: имя вписывается от руки
    python3 docs/konkurs-stol/gramoty/src/gramoty.py spisok.csv   # плюс именные листы по списку

Список — CSV с разделителем «;» и строкой заголовков: вид;имя;проект;номинация
вид: 1, 2, 3, участник или номинация. Пример: 1;Маша Иванова;Стол-волна;
"""
import csv, html, math, os, random, sys

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..', '..'))
REL = lambda p: os.path.relpath(os.path.join(ROOT, p), HERE)

def f(v):
    return ('%.2f' % v).rstrip('0').rstrip('.')

NOMINATIONS = [
    ('Выбор зала', 'Работа, которой сотрудники отдали больше всего звёзд.'),
    ('Полёт фантазии', 'Идея, до которой не додумался никто. Даже искусственный интеллект.'),
    ('Станок, держись!', 'Самый сложный в изготовлении стол: мастера фабрики посмотрели и вздохнули.'),
    ('До горизонта', 'Самый длинный стол. За ним поместился бы весь офис — хотя бы на бумаге.'),
    ('Гость из будущего', 'Самый хай‑тек, будто стол прилетел из 2126 года.'),
    ('Главный конструктор', 'Самые продуманные размеры, опоры и место для ног.'),
    ('Цифровой двойник', 'Лучшая 3D‑модель.'),
    ('Золотой карандаш', 'Лучший рисунок на бумаге.'),
    ('Маленькое КБ', 'Стол, который придумали вместе: с братьями, сёстрами или друзьями.'),
    ('Ого!', 'Деталь, после которой жюри сказало «ого»: тайник, подсветка или полка для кота.'),
]

# металл медали: тёмный, средний, светлый блик, текст
METAL = {
    'gold':   ('#7d5c14', '#d2a93c', '#fff3c4', '#4e3a0c'),
    'silver': ('#5f686e', '#b9c3c9', '#ffffff', '#30383d'),
    'bronze': ('#6a3a1a', '#bf7a44', '#f7cfa6', '#44230d'),
    'green':  ('#2d5a1b', '#61b239', '#e2f8c8', '#1c3a10'),
}

TEXTS = {
    '1': 'Конкуренция была жёсткой: юные конструкторы прислали смелые, красивые и&nbsp;по‑настоящему инженерные проекты, а&nbsp;жюри спорило до&nbsp;последней минуты. Твой стол оказался лучшим&nbsp;— в&nbsp;нём есть всё, что нужно победителю: яркая идея, точный расчёт и&nbsp;характер. Так держать!',
    '2': 'Борьба шла на&nbsp;равных, и&nbsp;каждый балл давался с&nbsp;боем. Твой проект поднялся на&nbsp;вторую ступень пьедестала: смелая идея, продуманные детали и&nbsp;настоящая инженерная хватка. До&nbsp;золота оставался всего один шаг&nbsp;— и&nbsp;мы уверены, что он ещё впереди!',
    '3': 'В&nbsp;конкурсе сошлись сильнейшие юные конструкторы, и&nbsp;попасть в&nbsp;тройку лучших было очень непросто. Твой стол справился: яркая идея, уверенная рука и&nbsp;любовь к&nbsp;делу. Место в&nbsp;тройке лидеров&nbsp;— заслуженное, гордимся!',
    'u': 'Конкурс собрал юных конструкторов, и&nbsp;каждый проект был достоин внимания жюри. Твой стол&nbsp;— это смелая идея, старание и&nbsp;настоящий конструкторский характер. Великие вещи начинаются с&nbsp;одного рисунка, и&nbsp;твой уже готов. Спасибо за&nbsp;участие&nbsp;— так держать!',
    'n': 'Среди сильных работ международного конкурса твой проект выделился и&nbsp;заслужил отдельную награду жюри. Это признание таланта, смелости и&nbsp;умения думать как настоящий конструктор. Гордимся и&nbsp;ждём новых идей!',
}

# ---------- рисунок: параметрический стол из пластин фанеры ----------
def table_svg(box, k):
    """Аксонометрия стола 2,4 × 1,0 × 0,75 м: столешница-«суперэллипс» и основание из пластин фанеры.
    box = (x0, y0, x1, y1): рисунок вписывается в эту рамку по центру."""
    ax, ay = k * math.cos(math.radians(14)), k * math.sin(math.radians(14))
    bx, by = -k * .82 * math.cos(math.radians(22)), k * .82 * math.sin(math.radians(22))
    raw = lambda x, y, z: (x * ax + y * bx, x * ay + y * by - z * k)
    ext = [raw(x, y, z) for x in (-1200, 1200) for y in (-500, 500) for z in (0, 752)] + [raw(1200, 500, 0), raw(-1200, 560, 0)]
    mnx, mxx = min(p[0] for p in ext), max(p[0] for p in ext)
    mny, mxy = min(p[1] for p in ext), max(p[1] for p in ext)
    cx = (box[0] + box[2]) / 2 - (mnx + mxx) / 2
    cy = (box[1] + box[3]) / 2 - (mny + mxy) / 2
    P = lambda x, y, z: (cx + x * ax + y * bx, cy + x * ay + y * by - z * k)
    pts = lambda L: ' '.join('%s,%s' % (f(a), f(b)) for a, b in L)
    o = []
    A, B, N = 1200, 500, 2.8
    outline = []
    for i in range(160):
        t = 2 * math.pi * i / 160
        c, s = math.cos(t), math.sin(t)
        outline.append((A * math.copysign(abs(c) ** (2 / N), c), B * math.copysign(abs(s) ** (2 / N), s)))
    # тень на полу
    sh = [P(x * .9, y * .95 + 30, 0) for x, y in outline]
    o.append('<polygon class="tb-shadow" points="%s"/>' % pts(sh))
    # основание: две закрученные опоры, каждая — стопка пластин вдоль длины стола
    T, H = 22, 712
    ys = [-420 + 52.5 * i for i in range(17)]
    fins = []
    for x0 in (-640, 640):
        for y0 in ys:
            v = y0 / 420
            prof_l, prof_r = [], []
            for j in range(25):
                z = H * j / 24
                u = 2 * z / H - 1
                hl = 250 * (.30 + .70 * u * u) * math.sqrt(max(.05, 1 - .55 * v * v))
                c = 120 * math.sin(math.pi * z / H) * v * (1 if x0 > 0 else -1)
                prof_l.append((x0 + c - hl, z)); prof_r.append((x0 + c + hl, z))
            fins.append((y0, prof_l + prof_r[::-1]))
    fins.sort(key=lambda t: t[0])
    for y0, loop in fins:
        o.append('<polygon class="tb-edge" points="%s"/>' % pts([P(x, y0, z) for x, z in loop]))
        o.append('<polygon class="tb-fin" points="%s"/>' % pts([P(x, y0 + T, z) for x, z in loop]))
    # столешница: нижний контур (кромка), слои фанеры, верх
    z0, z1 = 712, 752
    o.append('<polygon class="tb-edge" points="%s"/>' % pts([P(x, y, z0) for x, y in outline]))
    front = []
    for i, (x, y) in enumerate(outline):
        x2, y2 = outline[(i + 1) % len(outline)]
        nx, ny = (y2 - y), -(x2 - x)   # нормаль наружу (контур против часовой)
        front.append(nx * ay + ny * by > 0)
    for zz in (z0 + 8, z0 + 16, z0 + 24, z0 + 32):
        seg, segs = [], []
        for i, (x, y) in enumerate(outline):
            if front[i]:
                seg.append(P(x, y, zz))
            elif seg:
                segs.append(seg); seg = []
        if seg: segs.append(seg)
        for sgm in segs:
            if len(sgm) > 1:
                o.append('<polyline class="tb-ply" points="%s"/>' % pts(sgm))
    o.append('<polygon class="tb-top" points="%s"/>' % pts([P(x, y, z1) for x, y in outline]))
    # блик и годичные «волокна» на столешнице
    for r in (.82, .64, .46):
        o.append('<polygon class="tb-grain" points="%s"/>' % pts([P(x * r, y * r * .9, z1) for x, y in outline]))
    o.append('<polygon class="tb-sheen" points="%s"/>' % pts([P(x * .55 - 260, y * .28 - 160, z1) for x, y in outline]))
    # размерные линии чертежа
    def dim(p1, p2, off, label, side=1):
        (x1, y1), (x2, y2) = p1, p2
        dx, dy = x2 - x1, y2 - y1
        L = math.hypot(dx, dy); nx, ny = -dy / L * off * side, dx / L * off * side
        a, b = (x1 + nx, y1 + ny), (x2 + nx, y2 + ny)
        mid = ((a[0] + b[0]) / 2, (a[1] + b[1]) / 2)
        ang = math.degrees(math.atan2(dy, dx))
        return ('<path class="dim" d="M%s %s L%s %s M%s %s L%s %s M%s %s L%s %s"/>' % (f(x1), f(y1), f(a[0]), f(a[1]), f(x2), f(y2), f(b[0]), f(b[1]), f(a[0]), f(a[1]), f(b[0]), f(b[1]))
                + '<circle class="dim-dot" cx="%s" cy="%s" r=".45"/><circle class="dim-dot" cx="%s" cy="%s" r=".45"/>' % (f(a[0]), f(a[1]), f(b[0]), f(b[1]))
                + '<text class="dim-t" transform="translate(%s %s) rotate(%s)" y="-1">%s</text>' % (f(mid[0]), f(mid[1]), f(ang), label))
    o.append(dim(P(-A, B * 1.06, 0), P(A, B * 1.06, 0), 3.5, 'до 3 м'))
    hx = P(A, 0, 0); hy = P(A, 0, z1)
    o.append(dim(hy, hx, 5, '75 см', -1))
    return '\n'.join(o)

# ---------- медаль: розетка из пластин ----------
def medal_svg(cx, cy, R, metal, center, uid):
    d, m, l, t = METAL[metal]
    o = []
    # ленты: зелёная и графитовая, как дорожки знака
    def tail(x0, ang, col, cid):
        a = math.radians(ang)
        L, w = R * 2.05, R * .5
        ex, ey = x0 + L * math.sin(a), cy + L * math.cos(a)
        px, py = math.cos(a) * w / 2, -math.sin(a) * w / 2
        notch = (ex - math.sin(a) * w * .42, ey - math.cos(a) * w * .42)
        p = [(x0 - px, cy - py), (x0 + px, cy + py), (ex + px, ey + py), notch, (ex - px, ey - py)]
        return '<polygon fill="url(#%s)" points="%s"/>' % (cid, ' '.join('%s,%s' % (f(a1), f(b1)) for a1, b1 in p))
    o.append(tail(cx - R * .3, -17, '#52972f', 'rg-' + uid))
    o.append(tail(cx + R * .3, 17, '#242a28', 'rd-' + uid))
    # пластины розетки
    n = 72
    wedges = []
    for i in range(n):
        a0, a1 = 2 * math.pi * i / n, 2 * math.pi * (i + 1) / n
        r1 = R * .78
        r2 = lambda a: R * (1 + .045 * math.sin(6 * a))
        pa = [(cx + r1 * math.cos(a0), cy + r1 * math.sin(a0)), (cx + r2(a0) * math.cos(a0), cy + r2(a0) * math.sin(a0)),
              (cx + r2(a1) * math.cos(a1), cy + r2(a1) * math.sin(a1)), (cx + r1 * math.cos(a1), cy + r1 * math.sin(a1))]
        wedges.append('<polygon class="%s" points="%s"/>' % ('w1' if i % 2 else 'w2', ' '.join('%s,%s' % (f(x), f(y)) for x, y in pa)))
    o.append('<g class="rosette" fill="url(#mt-%s)">%s</g>' % (uid, ''.join(wedges)))
    o.append('<circle cx="%s" cy="%s" r="%s" fill="url(#mt-%s)" stroke="%s" stroke-width=".35"/>' % (f(cx), f(cy), f(R * .78), uid, d))
    o.append('<circle cx="%s" cy="%s" r="%s" fill="url(#mr-%s)" stroke="%s" stroke-width=".25"/>' % (f(cx), f(cy), f(R * .62), uid, d))
    # надпись по кругу
    rr = R * .70
    o.append('<path id="arc-%s" d="M%s %s a%s %s 0 1 1 %s 0 a%s %s 0 1 1 %s 0" fill="none"/>' % (uid, f(cx - rr), f(cy), f(rr), f(rr), f(2 * rr), f(rr), f(rr), f(-2 * rr)))
    o.append('<text class="ring-t" fill="%s"><textPath href="#arc-%s" startOffset="0" textLength="%s" lengthAdjust="spacing">МЕЖДУНАРОДНЫЙ ДЕТСКИЙ КОНКУРС • 2026 • ПКБ БЛИК+ •</textPath></text>' % (t, uid, f(2 * math.pi * rr - 1.2)))
    o.append(center.replace('{t}', t).replace('{cx}', f(cx)).replace('{cy}', f(cy)).replace('{l}', l))
    return '\n'.join(o)

def defs(uid, metal):
    d, m, l, t = METAL[metal]
    return f'''
<linearGradient id="mt-{uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{d}"/><stop offset=".32" stop-color="{m}"/><stop offset=".5" stop-color="{l}"/><stop offset=".68" stop-color="{m}"/><stop offset="1" stop-color="{d}"/></linearGradient>
<radialGradient id="mr-{uid}" cx=".38" cy=".32" r=".8"><stop offset="0" stop-color="{l}"/><stop offset=".55" stop-color="{m}"/><stop offset="1" stop-color="{d}"/></radialGradient>
<linearGradient id="rg-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#2f5f1d"/><stop offset=".5" stop-color="#61b239"/><stop offset="1" stop-color="#3d7a25"/></linearGradient>
<linearGradient id="rd-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#1a1f1d"/><stop offset=".5" stop-color="#4a5450"/><stop offset="1" stop-color="#242a28"/></linearGradient>'''

def contours(x0, y0, x1, y1, seed):
    rnd = random.Random(seed)
    out = []
    y = y0 - 6
    i = 0
    while y < y1 + 6:
        ph, ph2 = rnd.uniform(0, 6.3), rnd.uniform(0, 6.3)
        p = []
        for j in range(61):
            x = x0 + (x1 - x0) * j / 60
            yy = y + 2.6 * math.sin(x * .07 + ph + i * .21) + 1.4 * math.sin(x * .17 + ph2) + 5 * math.exp(-((x - (x0 + x1) / 2) / 26) ** 2) * math.sin(i * .35)
            p.append('%s %s' % (f(x), f(yy)))
        out.append('M' + ' L'.join(p))
        y += 3.1; i += 1
    return ' '.join(out)

def star(cx, cy, r):
    s = r / 12
    pts = [(12, 0), (12.6, 6.6), (17.4, 11.4), (24, 12), (17.4, 12.6), (12.6, 17.4), (12, 24), (11.4, 17.4), (6.6, 12.6), (0, 12), (6.6, 11.4), (11.4, 6.6)]
    return 'M' + ' L'.join('%s %s' % (f(cx + (x - 12) * s), f(cy + (y - 12) * s)) for x, y in pts) + 'Z'

# ---------- лист ----------
PX0, PY0, PX1, PY1 = 186, 15, 281, 195   # панель с рисунком

def sheet(kind, uid, name='', project='', nom=None):
    metal = {'1': 'gold', '2': 'silver', '3': 'bronze'}.get(kind, 'green')
    mcx, mcy, R = (PX0 + PX1) / 2, 60, 25
    if kind in '123':
        center = ('<text class="m-num" x="{cx}" y="%s" fill="{l}" opacity=".7" transform="translate(.35 .35)">%s</text>'
                  '<text class="m-num" x="{cx}" y="%s" fill="{t}">%s</text>'
                  '<text class="m-cap" x="{cx}" y="%s" fill="{t}">МЕСТО</text>') % (f(mcy + 6.5), kind, f(mcy + 6.5), kind, f(mcy + 11.4))
    else:
        cap = 'УЧАСТНИК' if kind == 'u' else 'ЛАУРЕАТ'
        center = ('<path d="%s" fill="{l}" opacity=".75" transform="translate(.35 .35)"/><path d="%s" fill="{t}"/>'
                  '<text class="m-cap" x="{cx}" y="%s" fill="{t}">%s</text>') % (star(mcx, mcy - 2.2, 7.4), star(mcx, mcy - 2.2, 7.4), f(mcy + 11), cap)
    title = 'ГРАМОТА' if kind == 'u' else 'ДИПЛОМ'
    if kind in '123':
        sub = '<p class="sub sub--%s">%s&nbsp;место</p>' % (metal, {'1': 'I', '2': 'II', '3': 'III'}[kind])
    elif kind == 'u':
        sub = '<p class="sub sub--green">участника конкурса</p>'
    else:
        if nom and nom[0]:
            sub = ('<p class="sub sub--green">в&nbsp;номинации</p><p class="nom">«%s»</p>' % html.escape(nom[0])
                   + ('<p class="nom-d">%s</p>' % html.escape(nom[1]) if nom[1] else ''))
        else:
            sub = '<p class="sub sub--green">в&nbsp;номинации</p><p class="nom nom--blank">«<i></i>»</p>'
    nm = '<span class="fill">%s</span>' % html.escape(name) if name else ''
    pj = '<span class="fill fill--s">%s</span>' % html.escape(project) if project else ''
    art = f'''<svg class="art" viewBox="0 0 297 210" aria-hidden="true">
<defs>{defs(uid, metal)}
<linearGradient id="pn-{uid}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f4f9ef"/><stop offset="1" stop-color="#e8f2e0"/></linearGradient>
<clipPath id="cp-{uid}"><rect x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4"/></clipPath>
</defs>
<rect class="fr1" x="7" y="7" width="283" height="196" rx="3"/>
<rect class="fr2" x="9.2" y="9.2" width="278.6" height="191.6" rx="2"/>
<path class="tick" d="M5.2 13 V5.2 H13 M284 5.2 H291.8 V13 M291.8 197 V204.8 H284 M13 204.8 H5.2 V197"/>
<rect x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4" fill="url(#pn-{uid})"/>
<g clip-path="url(#cp-{uid})"><path class="cnt" d="{contours(PX0, PY0, PX1, PY1, 7)}"/></g>
<rect class="pn-b" x="{PX0}" y="{PY0}" width="{PX1 - PX0}" height="{PY1 - PY0}" rx="4"/>
<path class="tick tick--g" d="M{PX0 - 2.5} {PY0 + 6} V{PY0 - 2.5} H{PX0 + 6} M{PX1 - 6} {PY0 - 2.5} H{PX1 + 2.5} V{PY0 + 6} M{PX1 + 2.5} {PY1 - 6} V{PY1 + 2.5} H{PX1 - 6} M{PX0 + 6} {PY1 + 2.5} H{PX0 - 2.5} V{PY1 - 6}"/>
<g class="tb">{table_svg((PX0 + 7, 112, PX1 - 7, 184), .0276)}</g>
<g class="medal">{medal_svg(mcx, mcy, R, metal, center, uid)}</g>
<text class="pn-cap" x="{(PX0 + PX1) / 2}" y="{PY1 - 5}">29 декабря 2026 года</text>
</svg>'''
    return f'''<section class="page">
{art}
<div class="txt">
  <img class="logo" src="{REL('site/assets/img/logo.svg')}" alt="ПКБ БЛИК+">
  <p class="kick"><svg viewBox="0 0 24 24"><path d="{star(12, 12, 12)}"/></svg>Международный детский конкурс</p>
  <p class="contest">«Придумай стол для&nbsp;переговорной»</p>
  <h1 aria-label="{title}"><svg viewBox="0 0 150 20" width="150mm" height="20mm" aria-hidden="true"><defs><linearGradient id="h1g-{uid}" x1="0" x2="1"><stop offset="0" stop-color="#1a1f1d"/><stop offset=".55" stop-color="#2f3a35"/><stop offset="1" stop-color="#3f7a22"/></linearGradient></defs><text x="-.6" y="18.6" fill="url(#h1g-{uid})">{title}</text></svg></h1>
  {sub}
  <p class="aw">награждается</p>
  <p class="line line--name">{nm}</p>
  <p class="proj">за&nbsp;проект «<span class="line line--proj">{pj}</span>»</p>
  <p class="body">{TEXTS['n' if kind == 'n' else kind]}</p>
</div>
<div class="sig">
  <div><p class="sig__t">Генеральный директор<br>ПКБ&nbsp;БЛИК+</p><i></i><p class="sig__n"><span class="mp">М.&nbsp;П.</span>О.&nbsp;В.&nbsp;Иванько</p></div>
  <div><p class="sig__t">Председатель<br>жюри конкурса</p><i></i><p class="sig__n sig__n--blank"></p></div>
</div>
</section>'''

CSS = r'''
@page { size: A4 landscape; margin: 0; }
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
body { color: #1f2522; font-family: "Golos Text", sans-serif; }
.page { position: relative; width: 297mm; height: 210mm; overflow: hidden; break-after: page; page-break-after: always; }
.page:last-child { break-after: auto; page-break-after: auto; }
.art { position: absolute; inset: 0; width: 297mm; height: 210mm; }
.fr1 { fill: none; stroke: #242a28; stroke-width: .45; }
.fr2 { fill: none; stroke: #52972f; stroke-width: .2; }
.tick { fill: none; stroke: #52972f; stroke-width: .5; }
.tick--g { stroke-width: .35; }
.cnt { fill: none; stroke: #52972f; stroke-width: .16; opacity: .32; }
.pn-b { fill: none; stroke: rgb(82 151 47 / 35%); stroke-width: .25; }
.pn-cap { font: 600 2.5px "Golos Text", sans-serif; letter-spacing: .14em; text-anchor: middle; fill: #52972f; text-transform: uppercase; }
.tb-shadow { fill: rgb(36 42 40 / 10%); }
.tb-edge { fill: #b68a55; stroke: #7d5a31; stroke-width: .12; stroke-linejoin: round; }
.tb-fin { fill: #ecd5a8; stroke: #8d6a3f; stroke-width: .12; stroke-linejoin: round; }
.tb-top { fill: #f1dcb2; stroke: #7d5a31; stroke-width: .18; }
.tb-ply { fill: none; stroke: #8a6538; stroke-width: .09; opacity: .75; }
.tb-grain { fill: none; stroke: #c9a46e; stroke-width: .1; opacity: .55; }
.tb-sheen { fill: #fff8e6; opacity: .55; }
.dim { fill: none; stroke: #52972f; stroke-width: .18; }
.dim-dot { fill: #52972f; }
.dim-t { font: 600 2.3px "Golos Text", sans-serif; fill: #3f7a22; text-anchor: middle; letter-spacing: .04em; }
.rosette .w1 { opacity: 1; }
.rosette .w2 { opacity: .82; }
.ring-t { font: 600 2.05px "Golos Text", sans-serif; letter-spacing: .2px; }
.m-num { font: 500 17px "Unbounded", sans-serif; text-anchor: middle; }
.m-cap { font: 600 2.6px "Golos Text", sans-serif; text-anchor: middle; letter-spacing: .5px; }

.txt { position: absolute; left: 22mm; top: 18mm; width: 152mm; }
.logo { display: block; height: 12mm; width: auto; }
.kick { display: flex; align-items: center; gap: 2.2mm; margin-top: 10mm; font: 600 11pt/1 "Golos Text", sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #3f7a22; }
.kick svg { width: 4mm; height: 4mm; fill: #61b239; }
.contest { margin-top: 2.6mm; font: 300 14.5pt/1.25 "Unbounded", sans-serif; letter-spacing: -.01em; color: #242a28; }
h1 { margin-top: 6mm; height: 20mm; }
h1 svg { display: block; overflow: visible; }
h1 text { font: 500 20.5px "Unbounded", sans-serif; letter-spacing: .2px; }
.sub { margin-top: 2.6mm; font: 400 20pt/1.15 "Unbounded", sans-serif; letter-spacing: .01em; }
.sub--gold { color: #9a7118; }
.sub--silver { color: #6a747a; }
.sub--bronze { color: #8f5228; }
.sub--green { color: #3f7a22; font-size: 16pt; }
.nom { margin-top: 1mm; font: 500 17pt/1.15 "Unbounded", sans-serif; color: #242a28; }
.nom--blank { display: flex; align-items: flex-end; gap: 1mm; }
.nom--blank i { display: block; width: 110mm; height: 8mm; border-bottom: .3mm solid #242a28; }
.nom-d { margin-top: 1.4mm; font: 400 10pt/1.35 "Golos Text", sans-serif; color: #5c665f; max-width: 140mm; }
.aw { margin-top: 8mm; font: 500 9pt/1 "Golos Text", sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #6b756e; }
.line { display: block; border-bottom: .35mm solid #242a28; }
.line--name { width: 148mm; height: 14mm; margin-top: 1mm; display: flex; align-items: flex-end; padding-bottom: 1.2mm; }
.fill { font: 400 21pt/1 "Unbounded", sans-serif; color: #1f2522; }
.proj { display: flex; align-items: flex-end; margin-top: 4.2mm; font: 400 11pt/1 "Golos Text", sans-serif; color: #3a423d; white-space: nowrap; }
.line--proj { width: 120mm; height: 6.5mm; border-bottom-width: .25mm; display: flex; align-items: flex-end; padding: 0 1mm .9mm; }
.fill--s { font: 500 11pt/1 "Golos Text", sans-serif; }
.body { margin-top: 6.5mm; font: 400 11.4pt/1.5 "Golos Text", sans-serif; color: #343c37; text-wrap: pretty; }

.sig { position: absolute; left: 22mm; bottom: 17mm; width: 152mm; display: grid; grid-template-columns: 1fr 1fr; gap: 10mm; }
.sig > div { position: relative; display: grid; grid-template-columns: auto 1fr; grid-template-rows: auto auto; column-gap: 3mm; align-items: end; }
.sig__t { grid-row: 1 / 3; font: 400 8pt/1.3 "Golos Text", sans-serif; color: #5c665f; }
.sig i { display: block; height: 9mm; border-bottom: .3mm solid #242a28; }
.sig__n { margin-top: 1mm; font: 500 8.5pt/1 "Golos Text", sans-serif; color: #242a28; text-align: right; min-height: 3mm; }
.sig__n { display: flex; justify-content: space-between; align-items: baseline; }
.mp { font: 500 7pt/1 "Golos Text", sans-serif; color: #9aa39c; letter-spacing: .08em; }
'''

def doc(title, pages):
    return f'''<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><title>{title}</title>
<link rel="stylesheet" href="{REL('site/assets/css/fonts.css')}">
<style>{CSS}</style></head><body>
{''.join(pages)}
</body></html>'''

def main():
    jobs = [
        ('diplom-1-mesto.html', 'Диплом I место', [sheet('1', 'a')]),
        ('diplom-2-mesto.html', 'Диплом II место', [sheet('2', 'a')]),
        ('diplom-3-mesto.html', 'Диплом III место', [sheet('3', 'a')]),
        ('gramota-uchastnika.html', 'Грамота участника', [sheet('u', 'a')]),
        ('diplomy-nominacii.html', 'Дипломы в номинациях',
         [sheet('n', 'n%d' % i, nom=n) for i, n in enumerate(NOMINATIONS)] + [sheet('n', 'nx', nom=('', ''))]),
    ]
    if len(sys.argv) > 1:
        pages = []
        noms = dict(NOMINATIONS)
        with open(sys.argv[1], encoding='utf-8-sig') as fh:
            for i, row in enumerate(csv.DictReader(fh, delimiter=';')):
                kind = {'1': '1', '2': '2', '3': '3', 'участник': 'u', 'номинация': 'n'}[row['вид'].strip().lower()]
                nn = (row.get('номинация') or '').strip().strip('«»')
                pages.append(sheet(kind, 'p%d' % i, row.get('имя', '').strip(), row.get('проект', '').strip(), (nn, noms.get(nn, ''))))
        jobs.append(('imennye.html', 'Именные грамоты', pages))
    for name, title, pages in jobs:
        open(os.path.join(HERE, name), 'w', encoding='utf-8').write(doc(title, pages))
        print(name, len(pages))

if __name__ == '__main__':
    main()
