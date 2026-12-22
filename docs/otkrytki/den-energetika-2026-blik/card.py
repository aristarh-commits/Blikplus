#!/usr/bin/env python3
"""Открытка БЛИК+ ко Дню энергетика (22 декабря).

Собирает HTML-страницы открытки (card-messendzhery.html и card.html) с рисунком в SVG:
трансформаторная подстанция зимней ночью — порталы, изоляторы, силовой трансформатор,
прожекторная мачта, снег. Картинку снимает render.cjs (Playwright): PNG и JPEG.

    python3 docs/otkrytki/den-energetika-2026-blik/card.py
    node docs/otkrytki/den-energetika-2026-blik/render.cjs
"""
import base64, os, random

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..'))

def f(v):
    return ('%.1f' % v).rstrip('0').rstrip('.')

class Pen:
    """Рисует в местных координатах сцены (начало — земля под трансформатором, y вверх отрицательный)."""
    def __init__(self, cx, by, s, lw=1.0):
        self.cx, self.by, self.s, self.lw = cx, by, s, lw
    def p(self, x, y):
        return self.cx + x * self.s, self.by + y * self.s
    def pt(self, x, y):
        a, b = self.p(x, y)
        return '%s %s' % (f(a), f(b))
    def line(self, *pts):
        return 'M' + ' L'.join(self.pt(x, y) for x, y in pts)
    def rect(self, x, y, w, h, r=0, cls='', extra=''):
        a, b = self.p(x, y)
        return '<rect class="%s" x="%s" y="%s" width="%s" height="%s" rx="%s"%s/>' % (cls, f(a), f(b), f(w * self.s), f(h * self.s), f(r * self.s), extra)
    def w(self, v):
        return f(max(.5, v * self.lw * (.5 + .5 * self.s)))

def lattice(P, x, top, hb, ht, step=46):
    """Решётчатая стойка: два пояса от земли до верха (ширина hb внизу, ht вверху) и зигзаг раскосов."""
    legs, br = [], []
    hw = lambda y: hb + (ht - hb) * (y / top)
    legs.append(P.line((x - hb, 0), (x - ht, top)))
    legs.append(P.line((x + hb, 0), (x + ht, top)))
    n = int(abs(top) // step)
    pts = []
    for k in range(n + 1):
        y = top * k / n
        sd = -1 if k % 2 == 0 else 1
        pts.append((x + sd * hw(y), y))
    br.append(P.line(*pts))
    for k in range(0, n + 1, 2):
        y = top * k / n
        br.append(P.line((x - hw(y), y), (x + hw(y), y)))
    return legs, br

def truss(P, x0, x1, y0, h, step=40):
    """Ферма ригеля портала: верхний и нижний пояса, зигзаг."""
    ch = [P.line((x0, y0), (x1, y0)), P.line((x0, y0 + h), (x1, y0 + h))]
    n = int((x1 - x0) // step)
    pts = [(x0 + (x1 - x0) * k / n, y0 + (h if k % 2 else 0)) for k in range(n + 1)]
    return ch, [P.line(*pts)]

def insulator_v(P, x, y0, y1, r=9, n=7):
    """Гирлянда/колонна изоляторов от y0 до y1: стержень и стеклянные «тарелки»."""
    out = ['<path class="ins-rod" d="%s" stroke-width="%s"/>' % (P.line((x, y0), (x, y1)), P.w(1.1))]
    for k in range(n):
        yy = y0 + (y1 - y0) * (k + .5) / n
        cx, cy = P.p(x, yy)
        out.append('<ellipse class="ins" cx="%s" cy="%s" rx="%s" ry="%s"/>' % (f(cx), f(cy), f(r * P.s), f(r * .3 * P.s)))
    return ''.join(out)

def bushing(P, x, base, top, rb=14, rt=7, n=11):
    """Ввод трансформатора: конусная покрышка с рёбрами и колпаком."""
    out = []
    for k in range(n):
        t = (k + .5) / n
        yy = base + (top - base) * t
        r = rb + (rt - rb) * t
        cx, cy = P.p(x, yy)
        out.append('<ellipse class="ins" cx="%s" cy="%s" rx="%s" ry="%s"/>' % (f(cx), f(cy), f(r * P.s), f(r * .28 * P.s)))
    body = P.line((x - rb * .55, base), (x - rt * .55, top), (x + rt * .55, top), (x + rb * .55, base))
    out.insert(0, '<path class="bush" d="%sZ" stroke-width="%s"/>' % (body, P.w(1)))
    out.append(P.rect(x - 6, top - 12, 12, 12, 2, 'cap'))
    return ''.join(out)

def scene(W, H, cx, by, s, parts, lw=1.0, seed=11):
    rnd = random.Random(seed)
    P = Pen(cx, by, s, lw)
    o = []
    # --- снег на заднем плане (мелкий и редкий), земля
    snow = []
    for _ in range(int(W * H / 5200)):
        x, y = rnd.uniform(0, W), rnd.uniform(0, H)
        r = rnd.choice([.7, .8, 1, 1.1, 1.3, 1.6, 2])
        snow.append('<circle cx="%s" cy="%s" r="%s" opacity="%s"/>' % (f(x), f(y), f(r), f(rnd.uniform(.15, .6) * (r / 2) ** .3)))
    o.append('<g class="snow">' + ''.join(snow) + '</g>')
    gy = by
    o.append('<rect class="ground" x="0" y="%s" width="%s" height="%s"/>' % (f(gy), f(W), f(H - gy)))
    o.append('<path class="hz" d="M0 %s H%s"/>' % (f(gy), f(W)))
    grav = []
    for _ in range(int(W / 3)):
        x = rnd.uniform(0, W); y = gy + rnd.random() ** 1.8 * (H - gy)
        grav.append('<circle cx="%s" cy="%s" r="%s" opacity="%s"/>' % (f(x), f(y), f(rnd.choice([.6, .8, 1, 1.2])), f(rnd.uniform(.12, .4))))
    o.append('<g class="gravel">' + ''.join(grav) + '</g>')
    # --- свет прожектора
    mx = parts.get('mast')
    if mx is not None:
        hx, hy = P.p(mx - 14 * (1 if mx > 0 else -1), -842)
        a1, b1 = P.p(-300, 0); a2, b2 = P.p(240, 0)
        o.append('<path class="beam" d="M%s %s L%s %s L%s %s Z"/>' % (f(hx), f(hy), f(a1), f(b1), f(a2), f(b2)))
        o.append('<ellipse class="pool" cx="%s" cy="%s" rx="%s" ry="%s"/>' % (*map(f, P.p(-30, 4)), f(330 * s), f(26 * s)))
    steel, brace, wires, live, eq = [], [], [], [], []
    # --- портал над трансформатором
    for x in (-340, 340):
        l, b = lattice(P, x, -620, 22, 14)
        steel += l; brace += b
    c, b = truss(P, -362, 362, -624, 36)
    steel += c; brace += b
    phases = (-112, 0, 112)
    att = []
    for x in phases:
        eq.append(insulator_v(P, x, -588, -526, 9, 6))
        att.append((x, -526))
    # --- портал А (вход линии) и оборудование ячейки — только в широкой сцене
    if 'yard' in parts:
        ax = -1000
        for x in (ax - 150, ax + 150):
            l, b = lattice(P, x, -560, 20, 13)
            steel += l; brace += b
        c, b = truss(P, ax - 170, ax + 170, -564, 32)
        steel += c; brace += b
        a_att = []
        for k, x in enumerate((-100, 0, 100)):
            eq.append(insulator_v(P, ax + x, -532, -476, 8, 5))
            a_att.append((ax + x, -476))
        # линия приходит слева из-за края
        for k, (x, y) in enumerate(a_att):
            ex, ey = -1560, -500 - k * 18
            mxx, myy = (x + ex) / 2, (y + ey) / 2 + 60
            wires.append('<path d="M%s Q%s %s"/>' % (P.pt(ex, ey), P.pt(mxx, myy), P.pt(x, y)))
        # ошиновка между порталами
        for (x0, y0), (x1, y1) in zip(a_att, att):
            mxx, myy = (x0 + x1) / 2, (y0 + y1) / 2 + 70
            live.append(('M%s Q%s %s' % (P.pt(x0, y0), P.pt(mxx, myy), P.pt(x1, y1)), (x0, y0, mxx, myy, x1, y1)))
        # оборудование ячейки: трансформатор тока, выключатель, разъединитель (по оси средней фазы)
        for ex, kind in ((-800, 'ct'), (-640, 'brk'), (-480, 'dis')):
            steel.append(P.line((ex - 26, 0), (ex - 18, -150), (ex + 18, -150), (ex + 26, 0)))
            brace.append(P.line((ex - 24, -10), (ex + 20, -75), (ex - 20, -140)))
            if kind == 'ct':
                eq.append(insulator_v(P, ex, -150, -300, 12, 9))
                eq.append(P.rect(ex - 22, -340, 44, 40, 10, 'box'))
                top = -340
            elif kind == 'brk':
                eq.append(P.rect(ex - 30, -196, 60, 46, 4, 'box'))
                eq.append(insulator_v(P, ex, -196, -330, 11, 8))
                eq.append(P.rect(ex - 16, -350, 32, 20, 4, 'cap'))
                eq.append(insulator_v(P, ex, -350, -420, 9, 4))
                top = -420
            else:
                eq.append(insulator_v(P, ex - 34, -150, -270, 9, 7))
                eq.append(insulator_v(P, ex + 34, -150, -270, 9, 7))
                eq.append('<path class="blade" d="%s" stroke-width="%s"/>' % (P.line((ex - 34, -274), (ex + 40, -300)), P.w(2.4)))
                top = -290
            # спуск от ошиновки к аппарату
            t = (ex - a_att[1][0]) / (att[1][0] - a_att[1][0])
            x0, y0 = a_att[1]; x1, y1 = att[1]
            mxx, myy = (x0 + x1) / 2, (y0 + y1) / 2 + 70
            bx = (1 - t) ** 2 * x0 + 2 * (1 - t) * t * mxx + t * t * x1
            byy = (1 - t) ** 2 * y0 + 2 * (1 - t) * t * myy + t * t * y1
            live.append(('M%s Q%s %s' % (P.pt(bx, byy), P.pt(ex + 10, (byy + top) / 2), P.pt(ex, top)), None))
    else:
        # без портала А провода уходят влево и растворяются
        for k, (x, y) in enumerate(att):
            ex, ey = -1050, -650 - k * 26
            mxx, myy = (x + ex) / 2, (y + ey) / 2 + 80
            live.append(('M%s Q%s %s' % (P.pt(ex, ey), P.pt(mxx, myy), P.pt(x, y)), (ex, ey, mxx, myy, x, y)))
    # --- силовой трансформатор
    tr = []
    tr.append(P.rect(-250, -26, 500, 26, 3, 'plinth'))
    tr.append(P.rect(-176, -262, 352, 236, 10, 'tank'))
    ribs = [P.line((x, -252), (x, -36)) for x in range(-136, 137, 34)]
    tr.append('<path class="rib" d="%s" stroke-width="%s"/>' % (' '.join(ribs), P.w(1)))
    tr.append(P.rect(-188, -276, 376, 16, 4, 'lid'))
    for sd in (-1, 1):   # радиаторы охлаждения
        x0, x1 = (-300, -184) if sd < 0 else (184, 300)
        fins = [P.line((x, -236), (x, -58)) for x in range(x0 + 6, x1 - 2, 9)]
        tr.append('<path class="fin" d="%s" stroke-width="%s"/>' % (' '.join(fins), P.w(2.2)))
        tr.append('<path class="pipe" d="%s %s" stroke-width="%s"/>' % (P.line((x0, -240), (x1, -240)), P.line((x0, -54), (x1, -54)), P.w(3)))
    for fy in (-196, -104):   # вентиляторы обдува: круглая решётка
        a, b = P.p(242, fy)
        tr.append('<circle class="fan" cx="%s" cy="%s" r="%s"/>' % (f(a), f(b), f(30 * s)))
        tr.append('<circle class="fan-b" cx="%s" cy="%s" r="%s" stroke-width="%s"/>' % (f(a), f(b), f(18 * s), P.w(1)))
        tr.append('<circle class="cap" cx="%s" cy="%s" r="%s"/>' % (f(a), f(b), f(5 * s)))
    # расширитель на кронштейне
    tr.append('<path class="pipe" d="%s %s" stroke-width="%s"/>' % (P.line((150, -276), (176, -330)), P.line((262, -276), (262, -330)), P.w(3)))
    tr.append(P.rect(140, -372, 168, 44, 22, 'cons'))
    tr.append(P.rect(-172, -312, 22, 36, 3, 'box'))   # газовое реле
    # вводы ВН
    for x in phases:
        tr.append(bushing(P, x, -276, -470))
    # вводы НН (низкие, у переднего края)
    for x in (-56, 56):
        tr.append(bushing(P, x, -276, -330, 8, 5, 5))
    # спуски с гирлянд портала на вводы
    for x in phases:
        live.append(('M%s Q%s %s' % (P.pt(x, -526), P.pt(x + 18, -500), P.pt(x, -482)), None))
    # --- прожекторная мачта
    if mx is not None:
        l, b = lattice(P, mx, -830, 20, 8, 52)
        steel += l; brace += b
        sd = -1 if mx > 0 else 1
        steel.append(P.line((mx - 26, -830), (mx + 26, -830)))
        lamps = []
        for k in range(3):
            lx = mx - 22 + k * 18
            lamps.append(P.rect(lx - 7, -852, 14, 18, 3, 'lamp'))
        eq.append(''.join(lamps))
    # --- сборка слоёв
    o.append('<path class="steel-b" d="%s" stroke-width="%s"/>' % (' '.join(brace), P.w(1)))
    o.append('<path class="steel" d="%s" stroke-width="%s"/>' % (' '.join(steel), P.w(1.8)))
    o.append('<g class="wires" stroke-width="%s">%s</g>' % (P.w(1.2), ''.join(wires)))
    o.append('<g class="live" stroke-width="%s">%s</g>' % (P.w(1.8), ''.join('<path d="%s"/>' % d for d, _ in live)))
    o.append('<g class="tr" style="--sw:%s">' % P.w(1.6) + ''.join(tr) + '</g>')
    o.append('<g class="eq">' + ''.join(eq) + '</g>')
    # свечение на колпаках вводов и импульсы по ошиновке
    glow = []
    for x in phases:
        a, b = P.p(x, -476)
        glow.append('<circle cx="%s" cy="%s" r="%s"/>' % (f(a), f(b), f(5 * s + 1.5)))
    pul = []
    for d, q in live:
        if not q:
            continue
        x0, y0, mxx, myy, x1, y1 = q
        for t in (rnd.uniform(.3, .55), rnd.uniform(.62, .85)):
            pts = []
            for k in range(11):
                tt = t - .14 * k / 10
                pts.append(P.p((1 - tt) ** 2 * x0 + 2 * (1 - tt) * tt * mxx + tt * tt * x1, (1 - tt) ** 2 * y0 + 2 * (1 - tt) * tt * myy + tt * tt * y1))
            wd = 1.2 + 2.6 * s
            pul.append('<path class="tail" d="M%s" stroke-width="%s"/>' % (' L'.join('%s %s' % (f(a), f(b)) for a, b in pts), f(wd)))
            pul.append('<circle cx="%s" cy="%s" r="%s"/>' % (f(pts[0][0]), f(pts[0][1]), f(wd * .95)))
    o.append('<g class="glow">' + ''.join(glow) + '</g>')
    o.append('<g class="pulse">' + ''.join(pul) + '</g>')
    # крупные снежинки впереди
    near = []
    for _ in range(int(W * H / 60000)):
        x, y = rnd.uniform(0, W), rnd.uniform(0, H)
        near.append('<circle cx="%s" cy="%s" r="%s" opacity="%s"/>' % (f(x), f(y), f(rnd.uniform(2.2, 3.6)), f(rnd.uniform(.25, .5))))
    o.append('<g class="snow near">' + ''.join(near) + '</g>')
    return '\n'.join(o)

DEFS = '''<defs>
  <filter id="glow" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="3" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
  <filter id="glow2" x="-300%" y="-300%" width="700%" height="700%"><feGaussianBlur stdDeviation="5" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
  <filter id="soft" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="1.6"/></filter>
  <linearGradient id="tail" gradientUnits="objectBoundingBox" x1="0" x2="1"><stop offset="0" stop-color="#eaffd2" stop-opacity=".95"/><stop offset="1" stop-color="#8fd35f" stop-opacity="0"/></linearGradient>
  <linearGradient id="beam" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f4fbe9" stop-opacity=".22"/><stop offset="1" stop-color="#d9f5c0" stop-opacity=".03"/></linearGradient>
  <radialGradient id="pool"><stop offset="0" stop-color="#e9f8dc" stop-opacity=".22"/><stop offset="1" stop-color="#e9f8dc" stop-opacity="0"/></radialGradient>
  <linearGradient id="tank" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3a4a3f"/><stop offset=".35" stop-color="#24302a"/><stop offset="1" stop-color="#141b17"/></linearGradient>
  <linearGradient id="cons" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a564e"/><stop offset=".45" stop-color="#232b26"/><stop offset="1" stop-color="#151b17"/></linearGradient>
  <linearGradient id="ground" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b2a20" stop-opacity=".9"/><stop offset="1" stop-color="#0b100d" stop-opacity="0"/></linearGradient>
  <linearGradient id="fadeL" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset=".64" stop-color="#fff" stop-opacity="1"/></linearGradient>
  <mask id="mL" maskUnits="userSpaceOnUse" x="0" y="0" width="100%" height="100%"><rect width="100%" height="100%" fill="url(#fadeL)"/></mask>
</defs>'''

CSS = '''
* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { background: #0a0e0b; }
.card { position: relative; overflow: hidden; width: var(--w); height: var(--h); background: #0a0e0b; color: #eef2ec; font-family: "Golos Text", sans-serif; }
.card::before { content: ""; position: absolute; inset: 0; background:
  radial-gradient(52% 40% at var(--gx) var(--gy), rgb(97 178 57 / 34%), transparent 70%),
  radial-gradient(70% 45% at 100% 0%, rgb(97 178 57 / 9%), transparent 65%),
  linear-gradient(180deg, #0c130f 0%, #0a0e0b 60%); }
.art { position: absolute; inset: 0; width: 100%; height: 100%; }
.snow circle { fill: #f2f7ee; }
.snow.near circle { filter: url(#soft); }
.ground { fill: url(#ground); }
.hz { stroke: rgb(143 211 95 / 32%); stroke-width: 1; }
.gravel circle { fill: #c9d6c4; }
.beam { fill: url(#beam); }
.pool { fill: url(#pool); }
.steel, .steel-b, .wires path, .live path, .rib, .fin, .pipe, .fan-b, .ins-rod { fill: none; }
.steel { stroke: #d5ddd2; stroke-linejoin: round; filter: drop-shadow(0 0 3px rgb(160 230 120 / 35%)); }
.steel-b { stroke: rgb(205 214 202 / 50%); }
.wires path { stroke: rgb(214 226 210 / 50%); }
.live path { stroke: #9fe36a; filter: url(#glow); }
.tr .plinth { fill: #1a211c; stroke: rgb(205 214 202 / 40%); stroke-width: 1; }
.tr .tank { fill: url(#tank); stroke: #d5ddd2; stroke-width: var(--sw); }
.tr .lid { fill: #2a352e; stroke: #d5ddd2; stroke-width: var(--sw); }
.tr .rib { stroke: rgb(205 214 202 / 26%); }
.tr .fin { stroke: rgb(205 214 202 / 46%); }
.tr .pipe { stroke: #aab5a6; }
.tr .fan { fill: #141b16; stroke: #d5ddd2; stroke-width: var(--sw); }
.tr .fan-b { stroke: rgb(205 214 202 / 55%); fill: none; }
.tr .cons { fill: url(#cons); stroke: #d5ddd2; stroke-width: var(--sw); }
.box { fill: #1c241f; stroke: #cdd6ca; stroke-width: 1.2; }
.cap { fill: #d7dfd3; }
.bush { fill: rgb(127 214 168 / 16%); stroke: rgb(170 230 196 / 55%); }
.ins { fill: rgb(127 214 168 / 34%); stroke: #a8ecc6; stroke-width: 1; }
.ins-rod { stroke: rgb(205 214 202 / 70%); }
.blade { stroke: #cdd6ca; stroke-linecap: round; fill: none; }
.lamp { fill: #f4fbe9; filter: url(#glow2); }
.glow circle { fill: #c9f59a; filter: url(#glow2); opacity: .9; }
.pulse circle { fill: #f6ffee; filter: url(#glow2); }
.pulse .tail { fill: none; stroke: url(#tail); stroke-linecap: round; filter: url(#glow); }
.frame { position: absolute; inset: var(--fi); border: 1px solid rgb(255 255 255 / 8%); border-radius: 2.4rem; pointer-events: none; }
.tick { position: absolute; width: 1.8rem; height: 1.8rem; border-color: rgb(143 211 95 / 60%); border-style: solid; border-width: 0; }
.t1 { left: calc(var(--fi) - .9rem); top: calc(var(--fi) - .9rem); border-left-width: 1px; border-top-width: 1px; }
.t2 { right: calc(var(--fi) - .9rem); top: calc(var(--fi) - .9rem); border-right-width: 1px; border-top-width: 1px; }
.t3 { left: calc(var(--fi) - .9rem); bottom: calc(var(--fi) - .9rem); border-left-width: 1px; border-bottom-width: 1px; }
.t4 { right: calc(var(--fi) - .9rem); bottom: calc(var(--fi) - .9rem); border-right-width: 1px; border-bottom-width: 1px; }
.logo { position: absolute; display: flex; align-items: center; gap: 1.6rem; }
.logo img { display: block; height: var(--lh); width: auto; filter: drop-shadow(0 .4rem 1.2rem rgb(0 0 0 / 55%)); }
.logo b { display: block; font: 600 var(--lw)/1 "Unbounded", sans-serif; letter-spacing: .01em; color: #eef2ec; }
.logo b i { font-style: normal; color: #61b239; margin-left: .06em; }
.logo small { display: block; margin-top: .7rem; font: 500 var(--ls)/1.2 "Golos Text", sans-serif; letter-spacing: .14em; text-transform: uppercase; color: #9aa596; }
.copy { position: absolute; }
.eye { display: flex; align-items: center; gap: 1.2rem; font: 500 1.5rem/1 "Golos Text", sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #8fd35f; }
.eye svg { width: 1.6rem; height: 1.6rem; fill: #8fd35f; filter: drop-shadow(0 0 .8rem rgb(143 211 95 / 70%)); }
.eye i { width: .5rem; height: .5rem; border-radius: 50%; background: rgb(143 211 95 / 60%); }
h1 { font: 500 var(--h1)/1.04 "Unbounded", sans-serif; letter-spacing: -.02em; margin-top: 3.2rem; }
h1 b { display: block; font-weight: 500; background: linear-gradient(100deg, #4f9d2c 0%, #61b239 30%, #9fe36a 70%, #e3fbcf 100%); -webkit-background-clip: text; background-clip: text; color: transparent; filter: drop-shadow(0 0 2.4rem rgb(97 178 57 / 38%)); }
.to { margin-top: 4rem; font: 500 2.4rem/1.3 "Golos Text", sans-serif; color: #eef2ec; }
.txt { margin-top: 1.6rem; font: 400 2.1rem/1.55 "Golos Text", sans-serif; color: #bac3b8; text-wrap: pretty; }
.txt + .txt { margin-top: 1.2rem; }
.txt em { font-style: normal; color: #eef2ec; }
.sign { display: flex; align-items: center; gap: 2rem; }
.sign__line { width: 4.8rem; height: 1px; background: rgb(143 211 95 / 60%); }
.sign p { font: 500 2rem/1.35 "Golos Text", sans-serif; color: #eef2ec; }
.sign p span { display: block; font-weight: 400; font-size: 1.6rem; color: #8c968a; letter-spacing: .02em; }
.fact { position: absolute; font: 400 1.45rem/1.45 "Golos Text", sans-serif; color: #7d877b; letter-spacing: .02em; }
.fact b { color: #8fd35f; font-weight: 500; }
'''

TEXT = '''
<div class="copy">
  <p class="eye"><svg viewBox="0 0 24 24"><path d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>22 декабря<i></i>День энергетика</p>
  <h1>С Днём<b>энергетика!</b></h1>
  <p class="to">Дорогие коллеги и партнёры!</p>
  <p class="txt">Спасибо за&nbsp;работу, на&nbsp;которой держится всё остальное: <em>свет в&nbsp;домах, тепло в&nbsp;городах и&nbsp;энергию для&nbsp;каждого цеха.</em></p>
  <p class="txt">Желаем надёжных сетей, безаварийных смен, точных измерений&nbsp;— и&nbsp;чтобы каждый объект включался с&nbsp;первого&nbsp;раза.</p>
  <div class="sign"><span class="sign__line"></span><p>С&nbsp;праздником!<span>Команда БЛИК+ · blikplus.ru</span></p></div>
</div>'''

def page(kind):
    if kind == 'm':   # для мессенджеров: в чате картинка шириной ~300 px — текст крупный, рисунок полосой внизу
        W, H = 1080, 1350
        cx, by, s, parts, lw = 748, 1262, .42, {'yard': 1, 'mast': 560}, 1.55
        css_vars = '--w:1080px;--h:1350px;--gx:69%;--gy:84%;--fi:2.4rem;--h1:11.6rem;--lh:7.6rem;--lw:4.6rem;--ls:1.55rem'
        layout = '''
.logo { left: 6.4rem; top: 5.8rem; }
.copy { left: 6.4rem; top: 17.4rem; width: 95.2rem; }
.eye { font-size: 2.5rem; gap: 1.4rem; }
.eye svg { width: 2.6rem; height: 2.6rem; }
.eye i { width: .7rem; height: .7rem; }
h1 { margin-top: 2.6rem; }
.to { margin-top: 3.4rem; font-size: 4rem; }
.txt { margin-top: 1.4rem; font-size: 3.7rem; line-height: 1.36; color: #c6cec4; }
.txt + .txt { margin-top: 1.4rem; }
.sign { margin-top: 3.6rem; gap: 2.4rem; }
.sign__line { width: 5.6rem; }
.sign p { font-size: 3.4rem; }
.sign p span { font-size: 2.6rem; color: #9aa596; }
.fact { right: 6.4rem; top: 6.6rem; text-align: right; font-size: 2.4rem; line-height: 1.35; color: #8c968a; }
.frame { border-radius: 2rem; }
'''
    else:              # для почты и презентаций
        W, H = 1600, 1000
        cx, by, s, parts, lw = 1166, 884, .76, {'mast': 470}, 1.15
        css_vars = '--w:1600px;--h:1000px;--gx:73%;--gy:58%;--fi:3.2rem;--h1:8.2rem;--lh:6.4rem;--lw:3.8rem;--ls:1.25rem'
        layout = '''
.logo { left: 9.6rem; top: 7.6rem; }
.copy { left: 9.6rem; top: 20.4rem; width: 66rem; }
.sign { margin-top: 4.4rem; }
.fact { right: 9.6rem; top: 8.6rem; text-align: right; }
'''
    fonts = os.path.relpath(os.path.join(ROOT, 'site', 'assets', 'css', 'fonts.css'), HERE)
    art = scene(W, H, cx, by, s, parts, lw)
    if 'yard' not in parts:   # провода, уходящие влево, растворяются до колонки текста
        art = art.replace('<g class="live"', '<g mask="url(#mL)"><g class="live"', 1).replace('</g>\n<g class="tr">', '</g></g>\n<g class="tr">', 1)
    return f'''<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><title>БЛИК+ — С Днём энергетика</title>
<link rel="stylesheet" href="{fonts}">
<style>html {{ font-size: 10px; }}{CSS}.card {{ {css_vars} }}{layout}</style></head>
<body><div class="card">
<svg class="art" viewBox="0 0 {W} {H}" aria-hidden="true">{DEFS}
{art}
</svg>
<div class="frame"></div><i class="tick t1"></i><i class="tick t2"></i><i class="tick t3"></i><i class="tick t4"></i>
<div class="logo"><img src="znak-blik-metall.png" alt=""><div><b>БЛИК<i>+</i></b><small>Электротехническая компания</small></div></div>
<p class="fact">22 декабря 1920 года<br>принят план <b>ГОЭЛРО</b></p>
{TEXT}
</div></body></html>'''

if __name__ == '__main__':
    for kind, name in (('m', 'card-messendzhery.html'), ('h', 'card.html')):
        open(os.path.join(HERE, name), 'w', encoding='utf-8').write(page(kind))
        print(name, 'ok')
