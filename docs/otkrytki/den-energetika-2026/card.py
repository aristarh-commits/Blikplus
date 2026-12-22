#!/usr/bin/env python3
"""Открытка ПКБ БЛИК+ ко Дню энергетика (22 декабря).

Собирает HTML-страницу открытки (card.html и card-vertical.html) с рисунком в SVG:
опора ЛЭП из дорожек платы, линия в перспективе уходит к огням города на горизонте.
Картинку снимает render.cjs (Playwright): PNG и JPEG.

    python3 docs/otkrytki/den-energetika-2026/card.py
    node docs/otkrytki/den-energetika-2026/render.cjs
"""
import math, os, random

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..'))
LIME, GREEN, MINT, TEXT = '#b4f06a', '#61b239', '#78e6c8', '#edf0eb'

def f(v):
    return ('%.1f' % v).rstrip('0').rstrip('.')

# ---------- опора ЛЭП в местных координатах: начало — середина основания, y вверх отрицательный ----------
LEVELS = [(0, 150), (-140, 112), (-270, 80), (-380, 54), (-480, 44), (-580, 36), (-670, 26)]
PEAK = -740
ARMS = [(3, 150), (4, 200), (5, 130)]   # (уровень, вылет траверсы) — «бочка»: средняя длиннее
INS = 52                                 # длина гирлянды изоляторов

def attach_points():
    pts = []
    for li, ln in ARMS:
        y, hw = LEVELS[li]
        for sd in (-1, 1):
            pts.append((sd * (hw + ln), y + INS))
    return pts + [(0, PEAK)]             # последняя — грозозащитный трос на вершине

def tower(cx, by, s, op=1.0, detail=True):
    """Опора как группа SVG. Линии не масштабируются по толщине (non-scaling-stroke)."""
    P = lambda x, y: (cx + x * s, by + y * s)
    legs, brace, chord, lace, pads, ins = [], [], [], [], [], []
    for sd in (-1, 1):
        legs.append('M' + ' L'.join('%s %s' % tuple(map(f, P(sd * hw, y))) for y, hw in LEVELS) + ' L%s %s' % tuple(map(f, P(0, PEAK))))
    for i in range(len(LEVELS) - 1):
        (y0, h0), (y1, h1) = LEVELS[i], LEVELS[i + 1]
        brace.append('M%s %s L%s %s' % (*map(f, P(-h0, y0)), *map(f, P(h0, y0))))
        if detail and i < 2:   # широкие нижние пролёты — К-образные раскосы с узлом посередине
            ym, hm = (y0 + y1) / 2, (h0 + h1) / 2
            for sd in (-1, 1):
                brace.append('M%s %s L%s %s L%s %s' % (*map(f, P(sd * h0, y0)), *map(f, P(0, ym)), *map(f, P(sd * h1, y1))))
                brace.append('M%s %s L%s %s' % (*map(f, P(sd * hm, ym)), *map(f, P(0, ym))))
            pads.append(P(0, ym))
        else:
            brace.append('M%s %s L%s %s M%s %s L%s %s' % (*map(f, P(-h0, y0)), *map(f, P(h1, y1)), *map(f, P(h0, y0)), *map(f, P(-h1, y1))))
    y6, h6 = LEVELS[-1]
    brace.append('M%s %s L%s %s' % (*map(f, P(-h6, y6)), *map(f, P(h6, y6))))
    for y, hw in LEVELS:
        pads += [P(-hw, y), P(hw, y)]
    for li, ln in ARMS:
        y, hw = LEVELS[li]
        for sd in (-1, 1):
            tip = (sd * (hw + ln), y)
            top = (sd * hw * .96, y - 36)
            chord.append('M%s %s L%s %s L%s %s' % (*map(f, P(sd * hw, y)), *map(f, P(*tip)), *map(f, P(*top))))
            if detail:   # решётка траверсы
                n = 5
                pts = []
                for k in range(n + 1):
                    t = k / n
                    bx = sd * hw + (tip[0] - sd * hw) * t
                    tx = top[0] + (tip[0] - top[0]) * t
                    ty = top[1] + (tip[1] - top[1]) * t
                    pts.append(P(bx, y) if k % 2 == 0 else P(tx, ty))
                lace.append('M' + ' L'.join('%s %s' % (f(a), f(b)) for a, b in pts))
            pads.append(P(*tip))
            # гирлянда изоляторов
            x0, y0 = P(*tip)
            x1, y1 = P(tip[0], y + INS)
            ins.append('<path d="M%s %s L%s %s"/>' % (f(x0), f(y0), f(x1), f(y1)))
            if detail:
                for k in range(1, 7):
                    yy = y0 + (y1 - y0) * k / 7
                    ins.append('<ellipse cx="%s" cy="%s" rx="%s" ry="%s"/>' % (f(x0), f(yy), f(7.5 * s), f(2.2 * s)))
    # вершина с тросостойкой
    pads.append(P(0, PEAK))
    sw = lambda w: max(.6, w * (.55 + .45 * s))
    out = ['<g class="tw" opacity="%s">' % f(op)]
    out.append('<path class="tw-brace" d="%s" stroke-width="%s"/>' % (' '.join(brace), f(sw(1.1))))
    out.append('<path class="tw-lace" d="%s" stroke-width="%s"/>' % (' '.join(lace), f(sw(.9))))
    out.append('<path class="tw-chord" d="%s" stroke-width="%s"/>' % (' '.join(chord), f(sw(1.8))))
    out.append('<path class="tw-leg" d="%s" stroke-width="%s"/>' % (' '.join(legs), f(sw(2.6))))
    out.append('<g class="tw-ins" stroke-width="%s">%s</g>' % (f(sw(1.2)), ''.join(ins)))
    if detail:
        r = max(1.2, 3.6 * s)
        out.append('<g class="tw-pad">' + ''.join('<circle cx="%s" cy="%s" r="%s"/>' % (f(a), f(b), f(r)) for a, b in pads) + '</g>')
    out.append('</g>')
    return '\n'.join(out)

def scene(W, H, cx, by, vp, s0=1.0, seed=7):
    """Рисунок целиком в координатах открытки W×H. vp — точка схода линии на горизонте."""
    rnd = random.Random(seed)
    vx, vy = vp
    hom = lambda p, k: (vx + (p[0] - vx) * k, vy + (p[1] - vy) * k)
    A = attach_points()
    base = lambda k: hom((cx, by), k)
    scales = [2.0, 1.0, .5, .25, .125, .0625, .03125]
    # точки подвеса проводов на каждой опоре (опора k — гомотетия главной с центром в точке схода)
    att = {k: [hom((cx + x * s0, by + y * s0), k) for x, y in A] for k in scales}
    o = []
    # --- небо: звёзды
    stars = []
    for _ in range(170):
        x, y = rnd.uniform(0, W), rnd.uniform(0, vy - 30) ** 1.0
        y = (rnd.random() ** 1.6) * (vy - 40)
        r = rnd.choice([.6, .7, .8, 1, 1.2, 1.5])
        stars.append('<circle cx="%s" cy="%s" r="%s" opacity="%s"/>' % (f(x), f(y), f(r), f(rnd.uniform(.12, .55))))
    o.append('<g class="stars">' + ''.join(stars) + '</g>')
    # --- горизонт и земля: перспективная сетка, сходящаяся в точку схода
    o.append('<path class="hz" d="M0 %s H%s"/>' % (f(vy), f(W)))
    grid = []
    for k in range(-14, 15):
        gx = vx + k * 150
        grid.append('M%s %s L%s %s' % (f(vx + (gx - vx) * .02), f(vy), f(vx + (gx - vx) * 3), f(vy + (H - vy) * 3)))
    for j in range(1, 9):
        yy = vy + (H - vy) * (j / 8) ** 2.1
        grid.append('M0 %s H%s' % (f(yy), f(W)))
    o.append('<path class="grid" d="%s"/>' % ' '.join(grid))
    # --- огни города у точки схода
    city = []
    for _ in range(90):
        dx = rnd.gauss(0, 95); dy = -abs(rnd.gauss(0, 7)) - 1
        r = rnd.choice([.8, 1, 1.2, 1.5, 1.8])
        city.append('<circle cx="%s" cy="%s" r="%s" opacity="%s"/>' % (f(vx + dx), f(vy + dy), f(r), f(rnd.uniform(.35, 1))))
    o.append('<g class="city">' + ''.join(city) + '</g>')
    # --- провода между соседними опорами: провисают, провис масштабируется вместе с пролётом
    wires, pulses = [], []
    ks = scales
    for i in range(len(ks) - 1):
        a, b = ks[i], ks[i + 1]
        for j in range(len(A)):
            if a == 2.0 and (j == len(A) - 1 or A[j][0] < 0):
                continue   # ближний пролёт рисуем только справа: левые фазы и трос перечёркивали бы опору
            p, q = att[a][j], att[b][j]
            sag = 46 * s0 * (a + b) / 2 * (1 if j < len(A) - 1 else .7)
            mx, my = (p[0] + q[0]) / 2, (p[1] + q[1]) / 2 + sag
            cls = 'gw' if j == len(A) - 1 else 'pw'
            wires.append('<path class="%s %s" d="M%s %s Q%s %s %s %s" stroke-width="%s"/>' % (
                cls, 'near' if a == 2.0 else '', f(p[0]), f(p[1]), f(mx), f(my), f(q[0]), f(q[1]), f(max(.5, 1.5 * min(1, (a + b) / 2)))))
            # импульсы энергии бегут к городу по фазным проводам
            if cls == 'pw' and a <= 1 and rnd.random() < .75:
                t = rnd.uniform(.3, .8)
                Q = lambda t: ((1 - t) ** 2 * p[0] + 2 * (1 - t) * t * mx + t * t * q[0], (1 - t) ** 2 * p[1] + 2 * (1 - t) * t * my + t * t * q[1])
                pts = [Q(t - .16 * k / 10) for k in range(11)]
                pulses.append((pts, (a + b) / 2))
    o.append('<g class="wires">' + ''.join(wires) + '</g>')
    # --- опоры от дальней к ближней
    for k in reversed(scales[1:]):
        bx, bby = base(k)
        o.append(tower(bx, bby, s0 * k, op=min(1, .35 + .65 * k ** .5), detail=k >= .25))
    # --- плата под главной опорой: «подстанция-микросхема» и дорожки
    cw, ch = 380 * s0, 40 * s0
    x0, y0 = cx - cw / 2, by - 2
    chip = ['<rect class="chip" x="%s" y="%s" width="%s" height="%s" rx="%s"/>' % (f(x0), f(y0), f(cw), f(ch), f(6 * s0))]
    pins = []
    for k in range(14):
        px = x0 + 20 * s0 + k * (cw - 40 * s0) / 13
        pins.append('M%s %s V%s' % (f(px), f(y0 + ch), f(y0 + ch + 9 * s0)))
    chip.append('<path class="pins" d="%s"/>' % ' '.join(pins))
    chip.append('<rect class="led" x="%s" y="%s" width="%s" height="%s" rx="%s"/>' % (f(cx - 26 * s0), f(y0 + 13 * s0), f(52 * s0), f(14 * s0), f(3 * s0)))
    for sd in (-1, 1):
        chip.append('<circle class="dot" cx="%s" cy="%s" r="%s"/>' % (f(cx + sd * 150 * s0), f(y0 + ch / 2), f(3.2 * s0)))
    # дорожки от выводов микросхемы: вниз, затем под 45° в стороны, на концах — площадки
    traces, ends = [], []
    py = y0 + ch + 9 * s0
    for k, (dx, run, drop) in enumerate([(-6, -260, 18), (-4, -170, 34), (-2, -330, 52), (3, 240, 22), (5, 150, 40), (7, 320, 58)]):
        px = x0 + 20 * s0 + (dx + 6.5) * (cw - 40 * s0) / 13
        yA = py + drop * s0 * .5
        sd = -1 if run < 0 else 1
        d1 = drop * s0 * .5
        xB, yB = px + sd * d1, yA + d1
        xC = px + run * s0
        traces.append('M%s %s V%s L%s %s H%s' % (f(px), f(py), f(yA), f(xB), f(yB), f(xC)))
        ends.append((xC, yB))
    o.append('<g class="board"><path class="traces" d="%s"/>%s</g>' % (' '.join(traces), ''.join(chip)))
    o.append('<g class="ends">' + ''.join('<circle cx="%s" cy="%s" r="%s"/>' % (f(a), f(b), f(4.2 * s0)) for a, b in ends) + '</g>')
    # --- импульсы поверх всего
    pl = []
    for pts, k in pulses:
        w = 1.2 + 2.6 * k
        d = 'M' + ' L'.join('%s %s' % (f(x), f(y)) for x, y in pts)
        pl.append('<path class="tail" d="%s" stroke-width="%s"/>' % (d, f(w)))
        pl.append('<circle cx="%s" cy="%s" r="%s"/>' % (f(pts[0][0]), f(pts[0][1]), f(w * .95)))
    o.append('<g class="pulse">' + ''.join(pl) + '</g>')
    return '\n'.join(o)

def svg_defs():
    return '''<defs>
  <filter id="glow" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="3.2" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
  <filter id="glow2" x="-300%" y="-300%" width="700%" height="700%"><feGaussianBlur stdDeviation="5" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
  <linearGradient id="tail" gradientUnits="objectBoundingBox" x1="0" x2="1"><stop offset="0" stop-color="#eaffc9" stop-opacity=".95"/><stop offset="1" stop-color="#b4f06a" stop-opacity=".0"/></linearGradient>
  <linearGradient id="fadeL" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".42" stop-color="#fff" stop-opacity="0"/><stop offset=".62" stop-color="#fff" stop-opacity="1"/></linearGradient>
  <mask id="mL" maskUnits="userSpaceOnUse" x="0" y="0" width="100%" height="100%"><rect width="100%" height="100%" fill="url(#fadeL)"/></mask>
</defs>'''

CSS = '''
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: #090b0a; }
.card { position: relative; overflow: hidden; width: var(--w); height: var(--h); background: #090b0a; color: #edf0eb; font-family: "Golos Text", sans-serif; }
.card::before { content: ""; position: absolute; inset: 0; background:
  radial-gradient(60% 55% at var(--gx) var(--gy), rgb(140 230 80 / 17%), transparent 70%),
  radial-gradient(34% 20% at var(--vx) var(--vy), rgb(200 255 150 / 16%), transparent 70%),
  radial-gradient(90% 60% at 0% 0%, rgb(97 178 57 / 8%), transparent 60%); }
.art { position: absolute; inset: 0; width: 100%; height: 100%; }
.stars circle { fill: #e9f5df; }
.hz { stroke: rgb(180 240 106 / 30%); stroke-width: 1; }
.grid { stroke: rgb(255 255 255 / 5.5%); stroke-width: 1; fill: none; }
.city circle { fill: #f4ffe6; filter: url(#glow); }
.wires path { fill: none; stroke: rgb(220 236 214 / 52%); }
.wires .gw { stroke: rgb(220 236 214 / 26%); }
.wires .near { stroke: rgb(220 236 214 / 34%); }
.tw path, .tw-ins ellipse { fill: none; }
.tw-leg { stroke: #b4f06a; filter: url(#glow); }
.tw-chord { stroke: #b4f06a; }
.tw-brace { stroke: rgb(180 240 106 / 55%); }
.tw-lace { stroke: rgb(180 240 106 / 42%); }
.tw-ins path, .tw-ins ellipse { stroke: #e7efe2; }
.tw-pad circle { fill: #0b0e0c; stroke: #b4f06a; stroke-width: 1.4; }
.board .traces { fill: none; stroke: rgb(180 240 106 / 55%); stroke-width: 2; stroke-linejoin: round; }
.board .pins { stroke: rgb(180 240 106 / 70%); stroke-width: 2.4; }
.board .chip { fill: #111612; stroke: rgb(180 240 106 / 70%); stroke-width: 1.6; }
.board .led { fill: rgb(180 240 106 / 85%); filter: url(#glow); }
.board .dot { fill: #b4f06a; }
.ends circle { fill: #0b0e0c; stroke: #b4f06a; stroke-width: 2; filter: url(#glow); }
.pulse circle { fill: #f8ffee; filter: url(#glow2); }
.pulse .tail { fill: none; stroke: url(#tail); stroke-linecap: round; filter: url(#glow); }
.frame { position: absolute; inset: var(--fi); border: 1px solid rgb(255 255 255 / 8%); border-radius: 2.4rem; pointer-events: none; }
.tick { position: absolute; width: 1.8rem; height: 1.8rem; border-color: rgb(180 240 106 / 55%); border-style: solid; border-width: 0; }
.t1 { left: calc(var(--fi) - .9rem); top: calc(var(--fi) - .9rem); border-left-width: 1px; border-top-width: 1px; }
.t2 { right: calc(var(--fi) - .9rem); top: calc(var(--fi) - .9rem); border-right-width: 1px; border-top-width: 1px; }
.t3 { left: calc(var(--fi) - .9rem); bottom: calc(var(--fi) - .9rem); border-left-width: 1px; border-bottom-width: 1px; }
.t4 { right: calc(var(--fi) - .9rem); bottom: calc(var(--fi) - .9rem); border-right-width: 1px; border-bottom-width: 1px; }
.logo { position: absolute; display: block; height: auto; }
.copy { position: absolute; }
.eye { display: flex; align-items: center; gap: 1.2rem; font: 500 1.5rem/1 "Golos Text", sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #b4f06a; }
.eye svg { width: 1.6rem; height: 1.6rem; fill: #b4f06a; filter: drop-shadow(0 0 .8rem rgb(180 240 106 / 70%)); }
.eye i { width: .5rem; height: .5rem; border-radius: 50%; background: rgb(180 240 106 / 60%); font-style: normal; }
h1 { font: 500 var(--h1)/1.04 "Unbounded", sans-serif; letter-spacing: -.02em; margin-top: 3.2rem; }
h1 b { display: block; font-weight: 500; background: linear-gradient(100deg, #61b239 0%, #b4f06a 45%, #eaffc9 100%); -webkit-background-clip: text; background-clip: text; color: transparent; filter: drop-shadow(0 0 2.4rem rgb(140 230 80 / 32%)); }
.to { margin-top: 4rem; font: 500 2.4rem/1.3 "Golos Text", sans-serif; color: #edf0eb; }
.txt { margin-top: 1.6rem; font: 400 2.1rem/1.55 "Golos Text", sans-serif; color: #b9c1b9; text-wrap: pretty; }
.txt + .txt { margin-top: 1.2rem; }
.txt em { font-style: normal; color: #edf0eb; }
.sign { display: flex; align-items: center; gap: 2rem; }
.sign__line { width: 4.8rem; height: 1px; background: rgb(180 240 106 / 60%); }
.sign p { font: 500 2rem/1.35 "Golos Text", sans-serif; color: #edf0eb; }
.sign p span { display: block; font-weight: 400; font-size: 1.6rem; color: #8c948e; letter-spacing: .02em; }
.fact { position: absolute; font: 400 1.45rem/1.45 "Golos Text", sans-serif; color: #7a817c; letter-spacing: .02em; }
.fact b { color: #b4f06a; font-weight: 500; }
'''

def page(kind):
    if kind == 'h':
        W, H = 1600, 1000
        cx, by, vp, s0 = 1236, 884, (790, 796), .98
        css_vars = '--w:1600px;--h:1000px;--gx:77%;--gy:42%;--vx:49%;--vy:80%;--fi:3.2rem;--h1:8.2rem'
        layout = '''
.logo { left: 9.6rem; top: 8.4rem; width: 22rem; }
.copy { left: 9.6rem; top: 20.4rem; width: 66rem; }
.sign { position: fixed; left: 9.6rem; bottom: 8.6rem; }
.fact { right: 9.6rem; top: 8.6rem; text-align: right; }
'''
    else:
        # для мессенджеров: в чате картинка шириной ~300 px, поэтому текст крупный, рисунок — полосой внизу
        W, H = 1080, 1350
        cx, by, vp, s0 = 864, 1258, (300, 1224), .46
        css_vars = '--w:1080px;--h:1350px;--gx:80%;--gy:84%;--vx:28%;--vy:91%;--fi:2.4rem;--h1:11.6rem'
        layout = '''
.logo { left: 6.4rem; top: 6.4rem; width: 23rem; }
.copy { left: 6.4rem; top: 16.4rem; width: 95.2rem; }
.eye { font-size: 2.5rem; gap: 1.4rem; }
.eye svg { width: 2.6rem; height: 2.6rem; }
.eye i { width: .7rem; height: .7rem; }
h1 { margin-top: 2.6rem; }
.to { margin-top: 3.4rem; font-size: 4rem; }
.txt { margin-top: 1.4rem; font-size: 3.7rem; line-height: 1.36; color: #c4ccc3; }
.txt + .txt { margin-top: 1.4rem; }
.sign { margin-top: 3.6rem; gap: 2.4rem; }
.sign__line { width: 5.6rem; }
.sign p { font-size: 3.4rem; }
.sign p span { font-size: 2.6rem; color: #98a099; }
.fact { right: 6.4rem; top: 6.6rem; text-align: right; font-size: 2.4rem; line-height: 1.35; color: #8c948e; }
.frame { border-radius: 2rem; }
'''
    fonts = os.path.relpath(os.path.join(ROOT, 'site', 'assets', 'css', 'fonts.css'), HERE)
    logo = open(os.path.join(ROOT, 'site', 'assets', 'img', 'logo-ondark.svg'), encoding='utf-8').read()
    logo = logo.replace('<svg ', '<svg class="logo" ', 1).replace('<title>ПКБ БЛИК+</title>', '')
    art = scene(W, H, cx, by, vp, s0)
    return f'''<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><title>ПКБ БЛИК+ — С Днём энергетика</title>
<link rel="stylesheet" href="{fonts}">
<style>html {{ font-size: 10px; }}{CSS}.card {{ {css_vars} }}{layout}</style></head>
<body><div class="card">
<svg class="art" viewBox="0 0 {W} {H}" aria-hidden="true">{svg_defs()}
{art}
</svg>
<div class="frame"></div><i class="tick t1"></i><i class="tick t2"></i><i class="tick t3"></i><i class="tick t4"></i>
{logo}
<p class="fact">22 декабря 1920 года<br>принят план <b>ГОЭЛРО</b></p>
<div class="copy">
  <p class="eye"><svg viewBox="0 0 24 24"><path d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>22 декабря<i></i>День энергетика</p>
  <h1>С Днём<b>энергетика!</b></h1>
  <p class="to">Дорогие коллеги и партнёры!</p>
  <p class="txt">Спасибо за&nbsp;работу, на&nbsp;которой держится всё остальное: <em>свет в&nbsp;домах, тепло в&nbsp;городах и&nbsp;энергию для&nbsp;каждого цеха.</em></p>
  <p class="txt">Желаем надёжных сетей, спокойных смен, точных расчётов&nbsp;— и&nbsp;чтобы каждый проект включался с&nbsp;первого&nbsp;раза.</p>
  <div class="sign"><span class="sign__line"></span><p>С&nbsp;праздником!<span>Команда ПКБ&nbsp;БЛИК+ · blik-pkb.ru</span></p></div>
</div>
</div></body></html>'''

if __name__ == '__main__':
    for kind, name in (('h', 'card.html'), ('v', 'card-vertical.html')):
        open(os.path.join(HERE, name), 'w', encoding='utf-8').write(page(kind))
        print(name, 'ok')
