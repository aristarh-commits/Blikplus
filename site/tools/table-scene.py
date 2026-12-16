# Сцена записи о конкурсе стола: детский набросок -> параметрический стол из фанеры.
# Пишет <svg class="jplan"> в site/journal/table-contest.html и в обложку карточки в site/journal.html.
# Запуск из корня репозитория: python3 site/tools/table-scene.py  (нужен shapely: pip install shapely)
# После запуска: node site/tools/sync.mjs --check и node wordpress/tools/build-theme.mjs
import math, os, random, re, sys
from shapely.geometry import Polygon, LineString, MultiLineString, GeometryCollection
from shapely.ops import unary_union

random.seed(7)
F = lambda v: f'{v:.1f}'.rstrip('0').rstrip('.') if abs(v - round(v)) > 1e-9 else str(int(round(v)))


def make_proj(th, ph):
    ct, st, cp, sp = math.cos(th), math.sin(th), math.cos(ph), math.sin(ph)
    def P(x, y, z):
        xr = x * ct - y * st
        yr = x * st + y * ct
        return (xr, -(z * cp + yr * sp))
    def depth(x, y, z):
        return (x * st + y * ct) * cp - z * sp
    return P, depth


def slab_xy(L, W, n=96, ex=4.6, taper=0.14):
    pts = []
    for i in range(n):
        t = 2 * math.pi * i / n
        c, s = math.cos(t), math.sin(t)
        x = L * math.copysign(abs(c) ** (2 / ex), c)
        y = W * math.copysign(abs(s) ** (2 / ex), s) * (1 - taper * (x / L) ** 2)
        pts.append((x, y))
    return pts


def fin_profile(j, n, zt=0.705, steps=28, twist=0.13, kid=False):
    """Пластина опоры j из n: песочные часы; центр талии смещается от пластины к пластине — опора закручена."""
    t = (j - (n - 1) / 2) / ((n - 1) / 2)          # -1 … 1
    f = math.sqrt(max(0.0, 1 - (t * 0.82) ** 2))
    af = 0.36 * f + 0.04
    at = 0.42 * f + 0.06
    aw = (0.09 if kid else 0.075) + 0.05 * f
    zw = zt * (0.46 + 0.06 * t)
    cw = twist * t
    def a(z):
        if z <= zw:
            return aw + (af - aw) * ((zw - z) / zw) ** 1.8
        return aw + (at - aw) * ((z - zw) / (zt - zw)) ** 2.0
    def c(z):
        return cw * math.exp(-((z - zw) / (0.26 * zt)) ** 2)
    zs = [zt * (1 - math.cos(math.pi * i / steps)) / 2 for i in range(steps + 1)]
    right = [(c(z) + a(z), z) for z in zs]
    left = [(c(z) - a(z), z) for z in reversed(zs)]
    return right + left


def fit(points, box):
    xs = [p[0] for p in points]; ys = [p[1] for p in points]
    x0, y0, x1, y1 = box
    k = min((x1 - x0) / (max(xs) - min(xs)), (y1 - y0) / (max(ys) - min(ys)))
    ox = (x0 + x1) / 2 - k * (max(xs) + min(xs)) / 2
    oy = (y0 + y1) / 2 - k * (max(ys) + min(ys)) / 2
    return lambda p: (ox + k * p[0], oy + k * p[1]), k


def path_poly(pts, close=True, tol=0.18):
    g = Polygon(pts) if close else LineString(pts)
    g = g.simplify(tol, preserve_topology=True)
    cs = list(g.exterior.coords)[:-1] if close else list(g.coords)
    d = 'M' + ' L'.join(f'{F(x)} {F(y)}' for x, y in cs)
    return d + ('Z' if close else '')


def lines_of(g):
    if g.is_empty:
        return []
    if isinstance(g, LineString):
        return [g]
    if isinstance(g, (MultiLineString, GeometryCollection)):
        out = []
        for h in g.geoms:
            out += lines_of(h)
        return out
    return []


def hand(line, amp=1.5, over=3.0):
    """Рука ребёнка: дрожание, лёгкий перелёт на концах, сглаживание."""
    L = line.length
    if L < 5:
        return ''
    n = max(3, int(L / 10))
    pts = [line.interpolate(L * i / n) for i in range(n + 1)]
    pts = [(p.x, p.y) for p in pts]
    # перелёт на концах
    def ext(a, b, d):
        dx, dy = a[0] - b[0], a[1] - b[1]; m = math.hypot(dx, dy) or 1
        return (a[0] + dx / m * d, a[1] + dy / m * d)
    pts = [ext(pts[0], pts[1], over * random.uniform(.4, 1.2))] + pts + [ext(pts[-1], pts[-2], over * random.uniform(.4, 1.2))]
    p1, p2, f1, f2 = random.uniform(0, 6), random.uniform(0, 6), 1 / random.uniform(28, 40), 1 / random.uniform(10, 15)
    out, acc = [], 0.0
    for i, (x, y) in enumerate(pts):
        if i:
            acc += math.hypot(x - pts[i - 1][0], y - pts[i - 1][1])
        a = pts[max(i - 1, 0)]; b = pts[min(i + 1, len(pts) - 1)]
        tx, ty = b[0] - a[0], b[1] - a[1]; m = math.hypot(tx, ty) or 1
        nx, ny = -ty / m, tx / m
        o = amp * (0.65 * math.sin(acc * f1 * 2 * math.pi / 6 + p1) + 0.35 * math.sin(acc * f2 * 2 * math.pi / 6 + p2))
        out.append((x + nx * o, y + ny * o))
    # Catmull-Rom -> кубические Безье, относительные координаты от округлённых точек
    R = lambda v: round(v, 1)
    out = [(R(x), R(y)) for x, y in out]
    d = f'M{F(out[0][0])} {F(out[0][1])}c'
    for i in range(len(out) - 1):
        p0 = out[max(i - 1, 0)]; p1_ = out[i]; p2_ = out[i + 1]; p3 = out[min(i + 2, len(out) - 1)]
        c1 = (R(p1_[0] + (p2_[0] - p0[0]) / 6), R(p1_[1] + (p2_[1] - p0[1]) / 6))
        c2 = (R(p2_[0] - (p3[0] - p1_[0]) / 6), R(p2_[1] - (p3[1] - p1_[1]) / 6))
        nums = [c1[0] - p1_[0], c1[1] - p1_[1], c2[0] - p1_[0], c2[1] - p1_[1], p2_[0] - p1_[0], p2_[1] - p1_[1]]
        seg = ''
        for v in nums:
            t = F(R(v))
            seg += t if (t.startswith('-') or not seg) else ' ' + t
        d += (' ' if i and not seg.startswith('-') else '') + seg
    return d


# ---------------------------------------------------------------- изделие
P, depth = make_proj(math.radians(-36), math.radians(21))
L2, W2, ZT, ZB = 1.5, 0.6, 0.75, 0.705
top3 = [(x, y, ZT) for x, y in slab_xy(L2, W2)]
bot3 = [(x, y, ZB) for x, y in slab_xy(L2, W2)]
fins = []
NF, GAP = 8, 0.085
for x0, sgn in ((-0.86, -1), (0.86, 1)):
    for j in range(NF):
        x = x0 + (j - (NF - 1) / 2) * GAP
        fins.append((x, [(x, u, z) for u, z in fin_profile(j, NF, twist=0.13 * sgn)]))
dims3 = [(-L2, -0.98, 0), (L2, -0.98, 0), (L2 + 0.26, -0.6, 0), (L2 + 0.26, 0.6, 0), (L2 + 0.26, -0.6, ZT)]
allp = [P(*p) for p in top3 + bot3 + dims3] + [P(*p) for _, fp in fins for p in fp]
T, k = fit(allp, (338, 122, 788, 384))
Q = lambda p3: T(P(*p3))

top2 = [Q(p) for p in top3]
bot2 = [Q(p) for p in bot3]
topP = Polygon(top2)
hull = Polygon(top2 + bot2).convex_hull
prod = []
# тень на полу
shd = [Q((x * 0.9, y * 0.8, 0)) for x, y in slab_xy(L2, W2, n=48)]
prod.append(f'<path class="shd" filter="url(#jpBlur)" d="{path_poly(shd)}"/>')
# пластины основания: от дальней к ближней
order = sorted(range(len(fins)), key=lambda i: -depth(fins[i][0], 0, 0.35))
for i in order:
    x, fp = fins[i]
    kk = 1 + i * 0.26
    prod.append(f'<path class="bp bp--rib fin" style="--k:{kk:.2f}" pathLength="1" d="{path_poly([Q(p) for p in fp])}"/>')
# столешница: торец (кромка фанеры), слои, верх
prod.append(f'<path class="bp slab" style="--k:.3" pathLength="1" d="{path_poly(list(hull.exterior.coords)[:-1])}"/>')
for zm in (ZB + (ZT - ZB) * t for t in (0.33, 0.66)):
    ln = LineString([Q((x, y, zm)) for x, y in slab_xy(L2, W2)] + [Q((L2, 0, zm))])
    vis = [l for l in lines_of(ln.difference(topP.buffer(0.4))) if l.length > 8]
    for l in vis:
        prod.append(f'<path class="ply" d="{path_poly(list(l.coords), close=False, tol=0.15)}"/>')
prod.append(f'<path class="bp slab slab--top" style="--k:.5" pathLength="1" d="{path_poly(top2)}"/>')
prod.append(f'<path class="sheen" d="{path_poly([Q((x * 0.82, y * 0.55 - 0.08, ZT)) for x, y in slab_xy(L2, W2, n=48)])}"/>')

# размеры
def arrow(a, b, size=6, ang=24):
    dx, dy = b[0] - a[0], b[1] - a[1]; m = math.hypot(dx, dy); ux, uy = dx / m, dy / m
    r = math.radians(ang)
    l = (b[0] - size * (ux * math.cos(r) - uy * math.sin(r)), b[1] - size * (uy * math.cos(r) + ux * math.sin(r)))
    rr = (b[0] - size * (ux * math.cos(-r) - uy * math.sin(-r)), b[1] - size * (uy * math.cos(-r) + ux * math.sin(-r)))
    return f'M{F(l[0])} {F(l[1])}L{F(b[0])} {F(b[1])}L{F(rr[0])} {F(rr[1])}'

def dim(a3, b3, tick3):
    a, b = Q(a3), Q(b3)
    t0 = Q(tuple(a3[i] + tick3[i] for i in range(3))); t1 = Q(tuple(a3[i] - tick3[i] for i in range(3)))
    u0 = Q(tuple(b3[i] + tick3[i] for i in range(3))); u1 = Q(tuple(b3[i] - tick3[i] for i in range(3)))
    d = f'M{F(a[0])} {F(a[1])}L{F(b[0])} {F(b[1])}M{F(t0[0])} {F(t0[1])}L{F(t1[0])} {F(t1[1])}M{F(u0[0])} {F(u0[1])}L{F(u1[0])} {F(u1[1])}'
    d += arrow(b, a) + arrow(a, b)
    ang = math.degrees(math.atan2(b[1] - a[1], b[0] - a[0]))
    if ang > 90: ang -= 180
    if ang < -90: ang += 180
    return d, ((a[0] + b[0]) / 2, (a[1] + b[1]) / 2), ang

dl, ml, al = dim((-L2, -0.98, 0), (L2, -0.98, 0), (0, 0.07, 0))
dw, mw, aw_ = dim((L2 + 0.26, -0.6, 0), (L2 + 0.26, 0.6, 0), (0.07, 0, 0))
dh, mh, ah = dim((L2 + 0.26, -0.6, 0), (L2 + 0.26, -0.6, ZT), (0.07, 0, 0))
# выносные линии от столешницы к размерам
ext = []
for a3, b3 in [((-L2, 0, 0.0), (-L2, -1.04, 0)), ((L2, 0, 0.0), (L2, -1.04, 0)), ((L2, -0.6 * 0.86, ZT), (L2 + 0.33, -0.6, ZT))]:
    a, b = Q(a3), Q(b3)
    ext.append(f'M{F(a[0])} {F(a[1])}L{F(b[0])} {F(b[1])}')

def lbl(text, mid, ang, off, k, cls='lbl'):
    r = math.radians(ang)
    x, y = mid[0] - off * math.sin(r), mid[1] + off * math.cos(r)
    return f'<text class="{cls}" style="--k:{k}" x="{F(x)}" y="{F(y)}" text-anchor="middle" transform="rotate({F(ang)} {F(x)} {F(y)})">{text}</text>'

dims = [
    f'<path class="dim dim--x" style="--k:0" d="{" ".join(ext)}"/>',
    f'<path class="dim" style="--k:0" d="{dl}"/>',
    f'<path class="dim" style="--k:.5" d="{dw}"/>',
    f'<path class="dim" style="--k:1" d="{dh}"/>',
    lbl('ДО&nbsp;3&nbsp;М', ml, al, 17, 1),
    lbl('ДО&nbsp;1,2&nbsp;М', mw, aw_, 16, 1.5),
    lbl('75&nbsp;СМ', mh, ah, 17, 2),
]

# ---------------------------------------------------------------- набросок
Ps, ds = make_proj(math.radians(-30), math.radians(24))
sl = [(x, y) for x, y in slab_xy(1.5, 0.6, n=40, ex=3.4, taper=0.05)]
s_top3 = [(x, y, 0.75) for x, y in sl]
s_top3 = [(x, y, 0.95) for x, y in sl]
s_bot3 = [(x, y, 0.86) for x, y in sl]
s_fins = []
for x0, sgn in ((-0.82, -1), (0.82, 1)):
    for j in range(4):
        x = x0 + (j - 1.5) * 0.16
        s_fins.append((x, [(x, u, z) for u, z in fin_profile(j, 4, zt=0.86, steps=14, twist=0.1 * sgn, kid=True)]))
allp = [Ps(*p) for p in s_top3 + s_bot3] + [Ps(*p) for _, fp in s_fins for p in fp]
Ts, ks = fit(allp, (30, 196, 268, 360))
S = lambda p3: Ts(Ps(*p3))
st2 = Polygon([S(p) for p in s_top3]); sh2 = Polygon([S(p) for p in s_top3] + [S(p) for p in s_bot3]).convex_hull
sketch = []
occl = sh2
sketch.append(('slab-top', 0, st2.exterior))
sketch.append(('slab-band', .5, sh2.exterior.difference(st2.buffer(0.6))))
for n_, i in enumerate(sorted(range(len(s_fins)), key=lambda i: ds(s_fins[i][0], 0, 0.3))):
    x, fp = s_fins[i]
    poly = Polygon([S(p) for p in fp])
    sketch.append((f'fin{i}', 1 + n_ * .2, poly.exterior.difference(occl)))
    occl = occl.union(poly)
# земля и звезда
miny = max(S((x, u, 0))[1] for x, fp in s_fins for (_, u, _) in fp)
ground = LineString([(34, miny + 5), (150, miny + 7), (266, miny + 4)])
sketch.append(('ground', 2.6, ground.difference(occl)))
sk = []
for name, kk, g in sketch:
    d = ''.join(hand(l) for l in lines_of(g))
    if d:
        sk.append(f'<path class="sk" style="--k:{kk:g}" pathLength="1" d="{d}"/>')
star = 'M78 112L85.5 132L107 133L90 146L96 166.5L78 154.5L60 166.5L66 146L49 133L70.5 132Z'
sk.append(f'<path class="sk" style="--k:2.9" pathLength="1" d="{hand(LineString([tuple(map(float, p.split())) for p in star[1:-1].split("L")] + [(78, 112)]), amp=1.1, over=1.5)}"/>')

# ---------------------------------------------------------------- сборка
tops = Q((-L2 * 0.55, -0.1, ZT))
defs = '''<defs>
            <linearGradient id="jpFin" x1="0" y1="0" x2=".6" y2="1"><stop offset="0" stop-color="#6f6452"/><stop offset=".5" stop-color="#3f392f"/><stop offset="1" stop-color="#1c1a16"/></linearGradient>
            <linearGradient id="jpTop" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7f735f"/><stop offset=".5" stop-color="#5f5646"/><stop offset="1" stop-color="#433d33"/></linearGradient>
            <linearGradient id="jpEdge" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#8f826b"/><stop offset="1" stop-color="#bfb092"/></linearGradient>
            <linearGradient id="jpSheen" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".09"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
            <filter id="jpBlur" x="-30%" y="-60%" width="160%" height="220%"><feGaussianBlur stdDeviation="9"/></filter>
          </defs>'''
beam_a = (276, 296); beam_b = Q((-L2 - 0.1, 0, 0.45))
beam = f'M{F(beam_a[0])} {F(beam_a[1])}C{F(beam_a[0] + 40)} {F(beam_a[1])} {F(beam_b[0] - 46)} {F(beam_b[1])} {F(beam_b[0])} {F(beam_b[1])}'
sx, sy = Q((-L2 * 0.2, 0.35, ZT))
sy -= 52
starp = f'M{F(sx)} {F(sy - 16)}C{F(sx + .9)} {F(sy - 5.4)} {F(sx + 5.4)} {F(sy - .9)} {F(sx + 16)} {F(sy)} {F(sx + 5.4)} {F(sy + .9)} {F(sx + .9)} {F(sy + 5.4)} {F(sx)} {F(sy + 16)} {F(sx - .9)} {F(sy + 5.4)} {F(sx - 5.4)} {F(sy + .9)} {F(sx - 16)} {F(sy)} {F(sx - 5.4)} {F(sy - .9)} {F(sx - .9)} {F(sy - 5.4)} {F(sx)} {F(sy - 16)}Z'
lines = ['<svg class="jplan" viewBox="0 0 800 480">', '  ' + defs]
lines += ['  ' + s for s in sk]
lines += ['  <text class="lbl lbl--hi" x="40" y="420">РИСУНОК</text>', f'  <path class="beam" pathLength="1" d="{beam}"/>']
lines += ['  ' + s for s in prod + dims]
lines += ['  <text class="lbl lbl--hi" style="--k:3" x="338" y="420">ФАНЕРА · ЧПУ</text>', f'  <path class="star" d="{starp}"/>', '</svg>']
svg = '\n'.join(lines)

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
for p in [os.path.join(ROOT, 'site/journal/table-contest.html'), os.path.join(ROOT, 'site/journal.html')]:
    s = open(p, encoding='utf-8').read()
    m = re.search(r'( *)<svg class="jplan" viewBox="0 0 800 480">.*?</svg>', s, re.S)
    ind = m.group(1)
    block = '\n'.join((ind + l) if i else l for i, l in enumerate(svg.split('\n')))
    s = s[:m.start()] + ind + block + s[m.end():]
    open(p, 'w', encoding='utf-8').write(s)
print('svg bytes', len(svg.encode()), 'scale', round(k, 1), 'sketch paths', len(sk))
