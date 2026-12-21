# Сцена записи «Новый год»: ёлка из дорожек платы с гирляндой, кремлёвская звезда, советские стеклянные игрушки,
# бумажные снежинки, Дед Мороз и Снегурочка как ватные ёлочные фигурки.
# Пишет <svg class="jny"> в site/journal/new-year.html и в обложку карточки в site/journal.html.
# Запуск из корня репозитория: python3 site/tools/newyear-scene.py
# После запуска: node site/tools/sync.mjs --check и node wordpress/tools/build-theme.mjs
# Анимация — в site/assets/css/pages/journal.css (.jny), снег, гирлянда и отсчёт — в site/assets/js/pages/journal.js.
import math, os, re, sys
F = lambda v: ('%.1f' % v).rstrip('0').rstrip('.')
P = lambda pts: ' '.join(('M' if i == 0 else 'L') + F(x) + ' ' + F(y) for i, (x, y) in enumerate(pts))
CX = 430
out = []
add = out.append

# ---------- defs ----------
add('''<defs>
  <radialGradient id="nyGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="rgb(131 200 93)" stop-opacity=".16"/><stop offset="1" stop-color="rgb(131 200 93)" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyWarm" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ff5c66" stop-opacity=".42"/><stop offset=".45" stop-color="#ffb547" stop-opacity=".12"/><stop offset="1" stop-color="#ffb547" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyGround" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#e9f3ff" stop-opacity=".2"/><stop offset=".6" stop-color="#e9f3ff" stop-opacity=".06"/><stop offset="1" stop-color="#e9f3ff" stop-opacity="0"/></radialGradient>
  <linearGradient id="nyRim" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".5"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
  <linearGradient id="nyPour" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="rgb(97 178 57)" stop-opacity=".05"/><stop offset="1" stop-color="rgb(97 178 57)" stop-opacity=".16"/></linearGradient>
  <radialGradient id="nyHr" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ff7a82" stop-opacity=".9"/><stop offset=".35" stop-color="#ff525c" stop-opacity=".35"/><stop offset="1" stop-color="#ff525c" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyHg" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffe08a" stop-opacity=".9"/><stop offset=".35" stop-color="#ffc857" stop-opacity=".35"/><stop offset="1" stop-color="#ffc857" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyHl" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#d4ff9a" stop-opacity=".9"/><stop offset=".35" stop-color="#b4f06a" stop-opacity=".35"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyHb" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#c8ecff" stop-opacity=".9"/><stop offset=".35" stop-color="#8fd3ff" stop-opacity=".35"/><stop offset="1" stop-color="#8fd3ff" stop-opacity="0"/></radialGradient>
  <radialGradient id="nyBallR" cx=".35" cy=".3" r=".75"><stop offset="0" stop-color="#ff8f8f"/><stop offset=".45" stop-color="#d8303c"/><stop offset="1" stop-color="#6e0f1b"/></radialGradient>
  <radialGradient id="nyBallG" cx=".35" cy=".3" r=".75"><stop offset="0" stop-color="#fff0b8"/><stop offset=".45" stop-color="#e0a93b"/><stop offset="1" stop-color="#7a5212"/></radialGradient>
  <radialGradient id="nyBallS" cx=".35" cy=".3" r=".75"><stop offset="0" stop-color="#ffffff"/><stop offset=".45" stop-color="#b9c4cc"/><stop offset="1" stop-color="#4d5960"/></radialGradient>
  <radialGradient id="nyFace" cx=".5" cy=".4" r=".6"><stop offset="0" stop-color="#ffdcc0"/><stop offset="1" stop-color="#e9b08e"/></radialGradient>
  <linearGradient id="nySilver" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#6f7b82"/><stop offset=".45" stop-color="#f2f6f8"/><stop offset="1" stop-color="#8c979e"/></linearGradient>
  <linearGradient id="nyIce" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#5d8fb3"/><stop offset=".45" stop-color="#e6f6ff"/><stop offset="1" stop-color="#7fb0d4"/></linearGradient>
  <linearGradient id="nyCone" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7a5212"/><stop offset=".5" stop-color="#f0c45a"/><stop offset="1" stop-color="#8c6118"/></linearGradient>
  <linearGradient id="nyCoatR" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e2434b"/><stop offset=".55" stop-color="#b4212e"/><stop offset="1" stop-color="#6f0f1a"/></linearGradient>
  <linearGradient id="nyCoatB" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#d9efff"/><stop offset=".5" stop-color="#8cc0ea"/><stop offset="1" stop-color="#3f73a6"/></linearGradient>
  <linearGradient id="nyFur" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#cfdbe6"/></linearGradient>
  <linearGradient id="nySack" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#b8333c"/><stop offset="1" stop-color="#5a0d16"/></linearGradient>
  <linearGradient id="nyBoxL" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#8fd25c"/><stop offset="1" stop-color="#3d7a25"/></linearGradient>
  <linearGradient id="nyBoxR" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e5505a"/><stop offset="1" stop-color="#7c1320"/></linearGradient>
  <radialGradient id="nyMand" cx=".36" cy=".32" r=".8"><stop offset="0" stop-color="#ffd27a"/><stop offset=".35" stop-color="#ff9a1f"/><stop offset=".8" stop-color="#e0640c"/><stop offset="1" stop-color="#9e3f06"/></radialGradient>
  <linearGradient id="nyGold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff1b5"/><stop offset=".5" stop-color="#e1b04a"/><stop offset="1" stop-color="#9a6d1c"/></linearGradient>
  <linearGradient id="nyBraid" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#c99a3e"/><stop offset=".5" stop-color="#f4d98a"/><stop offset="1" stop-color="#b9862f"/></linearGradient>
</defs>''')

# ---------- фон: свечение, сугроб, бумажные снежинки на «окне» ----------
add(f'<circle class="ny-bg" cx="{CX}" cy="300" r="330" fill="url(#nyGlow)"/>')
add(f'<circle class="ny-warm" cx="{CX}" cy="70" r="110" fill="url(#nyWarm)"/>')
add('<ellipse class="ny-drift" cx="430" cy="552" rx="390" ry="30" fill="url(#nyGround)"/>')
add('<path class="ny-drift ny-rim" d="M70 548C200 532 330 529 430 529S660 532 790 548"/>')
def paper_flake(x, y, R, kind, k):
    arms = []
    for i in range(6):
        t = math.radians(60 * i)
        c, s_ = math.cos(t), math.sin(t)
        rot = lambda px, py: (x + px * c - py * s_, y + px * s_ + py * c)
        segs = [((0, 0), (0, -R))]
        if kind == 0:
            segs += [((0, -R * .45), (-R * .22, -R * .68)), ((0, -R * .45), (R * .22, -R * .68)), ((0, -R * .75), (-R * .14, -R * .9)), ((0, -R * .75), (R * .14, -R * .9))]
        elif kind == 1:
            segs += [((0, -R * .6), (-R * .3, -R * .6)), ((0, -R * .6), (R * .3, -R * .6)), ((-R * .3, -R * .6), (0, -R * .85)), ((R * .3, -R * .6), (0, -R * .85))]
        else:
            segs += [((0, -R * .35), (-R * .28, -R * .55)), ((0, -R * .35), (R * .28, -R * .55)), ((0, -R * .62), (-R * .2, -R * .8)), ((0, -R * .62), (R * .2, -R * .8))]
        for (a1, b1) in segs:
            p1, p2 = rot(*a1), rot(*b1)
            arms.append(f'M{F(p1[0])} {F(p1[1])}L{F(p2[0])} {F(p2[1])}')
    ring = f'<circle cx="{F(x)}" cy="{F(y)}" r="{F(R * .18)}"/>' if kind != 1 else ''
    return f'<g class="ny-flake" style="--k:{k}"><path d="{"".join(arms)}"/>{ring}</g>'
add('<g class="ny-paper">' + paper_flake(96, 150, 34, 0, 0) + paper_flake(760, 110, 26, 1, 1) + paper_flake(776, 250, 16, 2, 2) + paper_flake(40, 290, 18, 1, 3) + '</g>')

# ---------- ёлка-плата ----------
tiers = []
for k in range(9):
    y0 = 110 + k * 41
    d = 12 + k * 3
    w = 34 + k * 20
    t = 7 + k * 1.2
    tiers.append((y0, d, w, t))
tr, runs, pads, vias, lamps = [], [], [], [], []
# ствол: шина из трёх дорожек от микросхемы к звезде
trunk = [(CX - 6, 104, CX - 6, 506), (CX, 98, CX, 506), (CX + 6, 104, CX + 6, 506)]
for i, (x1, y1, x2, y2) in enumerate(trunk):
    tr.append(f'<path class="ny-tr {"ny-tr--g" if i == 1 else "ny-tr--s"}" style="--k:0" pathLength="1" d="M{x1} {y1}L{x2} {y2}"/>')
runs.append(f'<path class="ny-run ny-run--trunk" pathLength="1" d="M{CX} 506L{CX} 98"/>')
# медная заливка в форме ёлки: ярусы с опущенными концами ветвей
left = [(CX, 92)]
for k, (y0, d, w, t) in enumerate(tiers):
    left.append((CX - (w + t + 9), y0 + d + t + 5))
    nxt = tiers[k + 1] if k + 1 < len(tiers) else None
    left.append((CX - (w * .58 + 6), y0 + d + 16) if nxt else (CX - 46, 500))
pour = left + [(2 * CX - x, y) for x, y in reversed(left[1:])]
pour_d = P(pour) + 'Z'
for k, (y0, d, w, t) in enumerate(tiers):
    for s in (-1, 1):
        x0 = CX + s * 6
        main = [(x0, y0), (x0 + s * d, y0 + d), (CX + s * w, y0 + d), (CX + s * (w + t), y0 + d + t)]
        tr.append(f'<path class="ny-tr ny-tr--g" style="--k:{k}" pathLength="1" d="{P(main)}"/>')
        runs.append(f'<path class="ny-run" style="--k:{k};--s:{0 if s < 0 else 1}" pathLength="1" d="{P(main)}"/>')
        pads.append((CX + s * (w + t + 4.4), y0 + d + t + 4.4, 'g', k))
        y1 = y0 + 11
        if k >= 1:
            sec = [(x0, y1), (x0 + s * d, y1 + d), (CX + s * (w * .6 + 8), y1 + d)]
            tr.append(f'<path class="ny-tr ny-tr--s" style="--k:{k + .4}" pathLength="1" d="{P(sec)}"/>')
            vias.append((CX + s * (w * .6 + 13), y1 + d, k))
        if k >= 2:
            for f in (.42, .74):
                bx = CX + s * (d + 6 + (w - d - 6) * f)
                tr.append(f'<path class="ny-tr ny-tr--n" style="--k:{k + .7}" pathLength="1" d="{P([(bx, y0 + d), (bx + s * 8, y0 + d - 8)])}"/>')
order = []
for k in range(len(tiers)):
    row = [p for p in pads if p[3] == k] + [(v[0], v[1], 's', v[2]) for v in vias if v[2] == k]
    row.sort(key=lambda p: p[0], reverse=(k % 2 == 1))
    order += row
COL = ['r', 'g', 'l', 'b']
for i, (x, y, kind, k) in enumerate(order):
    c = COL[i % 4]
    big = kind == 'g'
    ring = f'<circle class="ny-pad{" ny-pad--s" if not big else ""}" style="--k:{k}" cx="{F(x)}" cy="{F(y)}" r="{6.4 if big else 3.8}"/>'
    lamp = (f'<g class="ny-lamp ny-lamp--{c}{" ny-lamp--sm" if not big else ""}" style="--n:{i};--g:{i % 4}">'
            f'<circle class="ny-halo" cx="{F(x)}" cy="{F(y)}" r="{19 if big else 12}" fill="url(#nyH{c})"/>'
            f'<circle class="ny-bulb" cx="{F(x)}" cy="{F(y)}" r="{4 if big else 2.4}"/></g>')
    lamps.append(ring + lamp)
add('<g class="ny-tree">')
add(f'<path class="ny-pour" d="{pour_d}"/>')
add('<g class="ny-traces">' + ''.join(tr) + '</g>')
add('<g class="ny-runs">' + ''.join(runs) + '</g>')
add('<g class="ny-lamps">' + ''.join(lamps) + '</g>')
chip = [f'<rect class="ny-chip" x="{CX - 36}" y="506" width="72" height="30" rx="3"/>']
for j in range(5):
    yy = 511 + j * 5
    chip.append(f'<path class="ny-pin" d="M{CX - 36} {yy}h-7M{CX + 36} {yy}h7"/>')
chip.append(f'<circle class="ny-chip__dot" cx="{CX - 26}" cy="515" r="2.2"/>')
chip.append(f'<path class="ny-chip__die" d="M{CX - 12} 514h24v14h-24z"/>')
add('<g class="ny-stand">' + ''.join(chip) + '</g>')
add('</g>')

# ---------- кремлёвская звезда ----------
R, r = 34, 15.5
sx, sy = CX, 68
T = [(sx + R * math.sin(math.radians(72 * i)), sy - R * math.cos(math.radians(72 * i))) for i in range(5)]
I = [(sx + r * math.sin(math.radians(72 * i + 36)), sy - r * math.cos(math.radians(72 * i + 36))) for i in range(5)]
facets = []
for i in range(5):
    a, b = I[i - 1], I[i]
    facets.append(f'<path class="ny-sf ny-sf--l" d="M{F(sx)} {F(sy)}L{F(a[0])} {F(a[1])}L{F(T[i][0])} {F(T[i][1])}Z"/>')
    facets.append(f'<path class="ny-sf ny-sf--d" d="M{F(sx)} {F(sy)}L{F(T[i][0])} {F(T[i][1])}L{F(b[0])} {F(b[1])}Z"/>')
outline = 'M' + ' L'.join(f'{F(T[i][0])} {F(T[i][1])} {F(I[i][0])} {F(I[i][1])}' for i in range(5)) + 'Z'
add(f'<g class="ny-star"><circle class="ny-star__halo" cx="{sx}" cy="{sy}" r="60" fill="url(#nyWarm)"/>' + ''.join(facets) + f'<path class="ny-star__rim" d="{outline}"/><path class="ny-star__glint" d="M{sx} {sy - 26}l2.2 6.4 6.4 2.2-6.4 2.2-2.2 6.4-2.2-6.4-6.4-2.2 6.4-2.2z" transform="translate(-9 6)"/></g>')

# ---------- советские стеклянные игрушки ----------
def toy(x, y, k, body, length=14):
    return (f'<g class="ny-toy" style="--k:{k}" transform="translate({F(x)} {F(y)}) scale(1.18)"><g class="ny-swing" style="--sw:{3 + k % 3}s">'
            f'<path class="ny-thread" d="M0 0V{length}"/>{body}</g></g>')
cap = lambda y: f'<path class="ny-cap" d="M-3.6 {y}h7.2v5.4h-7.2z"/>'
# шар
ball_r = cap(14) + '<circle cx="0" cy="33" r="14" fill="url(#nyBallR)"/><path class="ny-band" d="M-13.6 31q13.6 7 27.2 0"/><path class="ny-hl" d="M-8 25q3-5 8-5.6"/>'
ball_g = cap(12) + '<circle cx="0" cy="28" r="11" fill="url(#nyBallG)"/><path class="ny-band ny-band--w" d="M-10.6 27q10.6 6 21.2 0"/><path class="ny-hl" d="M-6 21q2.4-4 6.4-4.4"/>'
# часы: на циферблате 16:00
ticks = ''.join(f'<path d="M{F(13 * math.sin(math.radians(30 * i)))} {F(30 - 13 * math.cos(math.radians(30 * i)))}L{F(10.6 * math.sin(math.radians(30 * i)))} {F(30 - 10.6 * math.cos(math.radians(30 * i)))}"/>' for i in range(12))
clock = (cap(10) + '<circle class="ny-clock" cx="0" cy="30" r="15.5"/>' + f'<g class="ny-ticks">{ticks}</g>'
         '<path class="ny-hand ny-hand--h" d="M0 30L7 34"/><path class="ny-hand" d="M0 30V19"/><circle class="ny-pivot" cx="0" cy="30" r="1.6"/><path class="ny-hl" d="M-9 21q4-5 10-5.6"/>')
# ракета
rocket = (cap(8) + '<path class="ny-rkt" d="M0 13C6 19 7 30 6 44H-6C-7 30-6 19 0 13Z" fill="url(#nySilver)"/>'
          '<path class="ny-rkt-red" d="M0 13C3 16 4.6 19.6 5.4 23H-5.4C-4.6 19.6-3 16 0 13Z"/>'
          '<path class="ny-rkt-red" d="M-6 34L-12 47-5.6 44ZM6 34L12 47 5.6 44Z"/><path class="ny-rkt-red" d="M-2 44H2L1 50H-1Z"/>'
          '<circle class="ny-port" cx="0" cy="30" r="2.8"/><path class="ny-hl" d="M-3 18q-1.6 8-1 20"/>')
# сосулька
icicle = (cap(8) + '<path d="M-6.5 13.4H6.5L1 56Q0 58.6-1 56Z" fill="url(#nyIce)"/>'
          '<path class="ny-twist" d="M-6 18L5 24M-5.2 26L4.2 31.4M-4.4 34L3.4 38.4M-3.4 42L2.4 45.2"/>')
# шишка
scales = ''.join(f'<path d="M{F(-7.6 + j * 0.0)} {F(18 + i * 5.4)}q{F(3.8 - i * .1)} 4 {F(7.6 - i * .2)} 0q{F(3.8 - i * .1)} 4 {F(7.6 - i * .2)} 0"/>' for i in range(5) for j in range(1))
cone = cap(8) + f'<path d="M0 13.4C7 15 9.4 24 8.4 32 7.4 40 3.6 46 0 48-3.6 46-7.4 40-8.4 32-9.4 24-7 15 0 13.4Z" fill="url(#nyCone)"/><g class="ny-scales">{scales}</g>'
# спутник
sputnik = (cap(8) + '<path class="ny-ant" d="M-5 27L-27 58M-2 30L-13 63M2 30L13 63M5 27L27 58"/>'
           '<circle cx="0" cy="23" r="9.4" fill="url(#nyBallS)"/><path class="ny-hl" d="M-5 18q2.4-3.4 6-3.6"/>')
def on_branch(k, s, f):
    y0, d, w, t = tiers[k]
    x = CX + s * (d + 6 + (w - d - 6) * f)
    return x, y0 + d + 2
toys = [
    (*on_branch(1, -1, .5), 1.0, sputnik, 0),
    (*on_branch(2, 1, .58), 1.3, icicle, 0),
    (*on_branch(3, -1, .62), 1.6, rocket, 0),
    (*on_branch(4, 1, .55), 1.9, clock, 0),
    (*on_branch(5, -1, .45), 2.2, ball_r, 0),
    (*on_branch(6, 1, .7), 2.5, cone, 0),
    (*on_branch(7, -1, .78), 2.8, ball_g, 0),
    (*on_branch(7, 1, .3), 3.0, ball_r.replace('nyBallR', 'nyBallS'), 0),
]
add('<g class="ny-toys">' + ''.join(toy(x, y, k, b) for x, y, k, b, _ in toys) + '</g>')

# ---------- подарки ----------
def gift(x, w, h, fill, rib, k):
    return (f'<g class="ny-gift" style="--k:{k}" transform="translate({x} 540)">'
            f'<rect x="{-w/2}" y="{-h}" width="{w}" height="{h}" rx="2" fill="url(#{fill})"/>'
            f'<rect class="ny-lid" x="{-w/2 - 2.5}" y="{-h - 6}" width="{w + 5}" height="7" rx="1.6" fill="url(#{fill})"/>'
            f'<path class="ny-rib ny-rib--{rib}" d="M-3 {-h - 6}h6v{h + 6}h-6z"/>'
            f'<path class="ny-bow ny-rib--{rib}" d="M0 {-h - 6}c-4-9-15-10-14-3 1 5 9 4 14 3Zm0 0c4-9 15-10 14-3-1 5-9 4-14 3Z"/></g>')
add('<g class="ny-gifts">' + gift(352, 46, 30, 'nyBoxL', 'g', 0) + gift(512, 36, 24, 'nyBoxR', 'w', 1) + '</g>')

# ---------- мандарины под ёлкой: без них Новый год не наступает ----------
def mandarin(x, y, r, leaf):
    lf = (f'<path class="ny-leaf" d="M{F(x + 1)} {F(y - r + 1)}c{F(leaf * 5)} -7 {F(leaf * 12)} -6 {F(leaf * 13)} -3 {F(-leaf * 4)} 4 {F(-leaf * 9)} 5 {F(-leaf * 13)} 3Z"/>'
          if leaf else '')
    return (f'<circle cx="{F(x)}" cy="{F(y)}" r="{F(r)}" fill="url(#nyMand)"/>'
            f'<circle class="ny-pore" cx="{F(x - r * .1)}" cy="{F(y - r * .55)}" r="1.1"/>{lf}')
add('<g class="ny-gift ny-mand" style="--k:2">'
    + mandarin(552, 532, 8.6, 1) + mandarin(569, 533, 7.6, 0) + mandarin(560, 518.5, 7.8, -1)
    + mandarin(306, 533, 7.4, -1) + mandarin(292, 534, 6.6, 0) + '</g>')

# ---------- Дед Мороз (как ватная фигурка под ёлкой) ----------
dm = '''
<path class="ny-p ny-sack" style="--k:0" pathLength="1" d="M46 -88C76 -94 104 -66 104 -30 104 -6 86 2 62 2 46 2 38 -8 38 -20Z" fill="url(#nySack)"/>
<path class="ny-p" style="--k:.2" pathLength="1" d="M60 -92C66 -100 74 -100 76 -92 72 -86 64 -86 60 -92Z" fill="url(#nyGold)"/>
<path class="ny-p ny-staff" style="--k:.3" pathLength="1" d="M-80 -178V2" />
<path class="ny-p" style="--k:.5" pathLength="1" d="M-22 -150C-36 -148 -46 -140 -48 -126L-66 -6Q0 6 66 -6L48 -126C46 -140 36 -148 22 -150Z" fill="url(#nyCoatR)"/>
<path class="ny-p ny-fur" style="--k:.7" pathLength="1" d="M-66 -6Q0 6 66 -6L63.6 -22Q0 -10 -63.6 -22Z" fill="url(#nyFur)"/>
<path class="ny-p ny-fur" style="--k:.8" pathLength="1" d="M-8 -104H8V-8H-8Z" fill="url(#nyFur)"/>
<path class="ny-p" style="--k:.9" pathLength="1" d="M-49 -98Q0 -88 49 -98L50.4 -86Q0 -76 -50.4 -86Z" fill="url(#nyGold)"/>
<path class="ny-p" style="--k:1" pathLength="1" d="M-42 -136C-62 -126 -74 -106 -76 -88L-62 -82C-60 -98 -52 -112 -40 -120Z" fill="url(#nyCoatR)"/>
<path class="ny-p ny-fur" style="--k:1.1" pathLength="1" d="M-77 -90L-61.4 -83.4 -63 -76 -79 -82Z" fill="url(#nyFur)"/>
<circle class="ny-p" style="--k:1.2" pathLength="1" cx="-74" cy="-74" r="8" fill="#d8303c"/>
<path class="ny-p" style="--k:1.1" pathLength="1" d="M42 -136C58 -128 64 -110 62 -94L50 -92C52 -106 48 -116 38 -122Z" fill="url(#nyCoatR)"/>
<path class="ny-p ny-fur" style="--k:1.2" pathLength="1" d="M62.4 -96L49.4 -94.6 49.6 -88 63 -89Z" fill="url(#nyFur)"/>
<circle class="ny-p" style="--k:1.3" pathLength="1" cx="56" cy="-84" r="7.4" fill="#d8303c"/>
<circle class="ny-p" style="--k:1.3" pathLength="1" cx="0" cy="-168" r="15" fill="url(#nyFace)"/>
<path class="ny-p ny-fur" style="--k:1.5" pathLength="1" d="M-17 -166C-28 -146 -24 -116 -12 -100Q-6 -94 0 -102Q6 -94 12 -100C24 -116 28 -146 17 -166C12 -156 4 -153 0 -158C-4 -153 -12 -156 -17 -166Z" fill="url(#nyFur)"/>
<path class="ny-p ny-fur" style="--k:1.6" pathLength="1" d="M0 -160C-6 -166 -15 -164 -17 -157 -10 -156 -5 -156 0 -160ZM0 -160C6 -166 15 -164 17 -157 10 -156 5 -156 0 -160Z" fill="url(#nyFur)"/>
<path class="ny-p" style="--k:1.7" pathLength="1" d="M-17 -177C-18 -199 18 -199 17 -177Z" fill="url(#nyCoatR)"/>
<path class="ny-p ny-fur" style="--k:1.8" pathLength="1" d="M-20 -181H20A3.6 3.6 0 0 1 20 -173.8H-20A3.6 3.6 0 0 1 -20 -181Z" fill="url(#nyFur)"/>
<circle class="ny-cheek" cx="-9" cy="-164" r="3.2"/><circle class="ny-cheek" cx="9" cy="-164" r="3.2"/>
<path class="ny-eye" d="M-8.4 -170.6q2.4-2.4 4.8 0M3.6 -170.6q2.4-2.4 4.8 0"/>
<path class="ny-brow" d="M-9.6 -174.6q3.6-2.4 7.2 0M2.4 -174.6q3.6-2.4 7.2 0"/>
<circle class="ny-nose" cx="0" cy="-163" r="2.8"/>
<path class="ny-p ny-crys" style="--k:1.9" pathLength="1" d="M-80 -196L-73 -184 -80 -172 -87 -184Z" fill="url(#nyIce)"/>
<g class="ny-glit"><circle cx="-30" cy="-60" r="1.2"/><circle cx="26" cy="-44" r="1"/><circle cx="-18" cy="-120" r="1"/><circle cx="34" cy="-112" r=".9"/><circle cx="-44" cy="-30" r="1"/></g>
'''
add(f'<g class="ny-fig ny-dm" transform="translate(158 540)">{dm}</g>')

# ---------- Снегурочка ----------
braid = ''.join(f'<ellipse class="ny-p" style="--k:{1.4 + i * .06}" pathLength="1" cx="{F(17 + i * .9)}" cy="{F(-134 + i * 10.6)}" rx="5.4" ry="6.6" fill="url(#nyBraid)"/>' for i in range(7))
sg = f'''
<path class="ny-p" style="--k:.4" pathLength="1" d="M-16 -134C-28 -132 -36 -124 -38 -112L-52 -6Q0 4 52 -6L38 -112C36 -124 28 -132 16 -134Z" fill="url(#nyCoatB)"/>
<path class="ny-p ny-fur" style="--k:.6" pathLength="1" d="M-52 -6Q0 4 52 -6L50 -20Q0 -11 -50 -20Z" fill="url(#nyFur)"/>
<path class="ny-p ny-fur" style="--k:.7" pathLength="1" d="M-6 -78H6V-8H-6Z" fill="url(#nyFur)"/>
<path class="ny-p" style="--k:.9" pathLength="1" d="M-34 -120C-44 -104 -32 -88 -12 -82L-10 -94C-22 -98 -26 -108 -23 -118Z" fill="url(#nyCoatB)"/>
<path class="ny-p" style="--k:.9" pathLength="1" d="M34 -120C44 -104 32 -88 12 -82L10 -94C22 -98 26 -108 23 -118Z" fill="url(#nyCoatB)"/>
<ellipse class="ny-p ny-fur" style="--k:1.1" pathLength="1" cx="0" cy="-86" rx="17" ry="10.6" fill="url(#nyFur)"/>
<path class="ny-p ny-fur" style="--k:1.2" pathLength="1" d="M-16 -134Q0 -124 16 -134L14 -126Q0 -117 -14 -126Z" fill="url(#nyFur)"/>
{braid}
<path class="ny-p" style="--k:1.85" pathLength="1" d="M19 -66l-6 8 9-3 6 3-4-8Z" fill="#7fb7e6"/>
<circle class="ny-p" style="--k:1.3" pathLength="1" cx="0" cy="-150" r="13" fill="url(#nyFace)"/>
<path class="ny-p ny-hair" style="--k:1.4" pathLength="1" d="M-13 -152C-14 -160 -8 -164 0 -164 8 -164 14 -160 13 -152 10 -157 4 -158 0 -157 -4 -158 -10 -157 -13 -152Z" fill="url(#nyBraid)"/>
<path class="ny-p" style="--k:1.6" pathLength="1" d="M-19 -158C-21 -180 -9 -194 0 -196 9 -194 21 -180 19 -158Z" fill="url(#nyCoatB)"/>
<path class="ny-kok" d="M-14 -164C-14 -178 -6 -188 0 -189.6 6 -188 14 -178 14 -164"/>
<path class="ny-p ny-fur" style="--k:1.7" pathLength="1" d="M-21 -161H21A3.4 3.4 0 0 1 21 -154.2H-21A3.4 3.4 0 0 1 -21 -161Z" fill="url(#nyFur)"/>
<g class="ny-pearl"><circle cx="-12" cy="-176" r="1.3"/><circle cx="-6" cy="-186" r="1.3"/><circle cx="0" cy="-191" r="1.5"/><circle cx="6" cy="-186" r="1.3"/><circle cx="12" cy="-176" r="1.3"/></g>
<path class="ny-p ny-crys" style="--k:1.9" pathLength="1" d="M0 -184L3.4 -178 0 -172 -3.4 -178Z" fill="url(#nyIce)"/>
<circle class="ny-cheek" cx="-7.6" cy="-146" r="2.8"/><circle class="ny-cheek" cx="7.6" cy="-146" r="2.8"/>
<path class="ny-eye" d="M-7 -152q2-2 4 0M3 -152q2-2 4 0"/>
<path class="ny-lips" d="M-2.6 -142.6q2.6 2 5.2 0"/>
<g class="ny-flakes"><path d="M-24 -60l3 3m0-3l-3 3M-22.5 -61.5v6M28 -44l3 3m0-3l-3 3M29.5 -45.5v6M-30 -30l3 3m0-3l-3 3M-28.5 -31.5v6M20 -100l3 3m0-3l-3 3M21.5 -101.5v6"/></g>
<g class="ny-glit"><circle cx="-20" cy="-40" r="1"/><circle cx="18" cy="-70" r="1.1"/><circle cx="-26" cy="-96" r=".9"/><circle cx="30" cy="-20" r="1"/></g>
'''
add(f'<g class="ny-fig ny-sg" transform="translate(704 540)">{sg}</g>')

svg = '<svg class="jny" viewBox="0 0 800 600">\n' + '\n'.join(out) + '\n</svg>'
if len(sys.argv) > 1:
    open(sys.argv[1], 'w').write(svg)
    sys.exit()
ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')
for rel in ('journal/new-year.html', 'journal.html'):
    path = os.path.join(ROOT, rel)
    html = open(path, encoding='utf-8').read()
    m = re.search(r'^( *)<svg class="jny"[\s\S]*?</svg>', html, re.M)
    if not m:
        sys.exit(f'{rel}: нет <svg class="jny">')
    pad = m.group(1)
    block = '\n'.join((pad + l) if (i and l.strip()) else l for i, l in enumerate(svg.split('\n')))
    html = html[:m.start()] + pad + block + html[m.end():]
    open(path, 'w', encoding='utf-8').write(html)
    print(rel, 'ok')
