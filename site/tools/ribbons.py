#!/usr/bin/env python3
"""Металлические ленты «БЛИК+» для перехода логотипа на главной: вырезает их из рендера на белом фоне.

    python3 site/tools/ribbons.py [docs/blik-brand/logo-blik-metal.png]

Пишет site/assets/img/ribbon-green.webp и ribbon-white.webp (прозрачный фон) и печатает, где каждая
лента лежит в исходной картинке: эти числа стоят в site/index.html (x/y/width/height у <image>)
и в home.js (осевые линии лент заданы в тех же координатах исходной картинки).

Как вырезаем (простое «убрать белое» не подходит: белые блики на металле стали бы прозрачными,
а мягкая тень под лентами на тёмном фоне выглядела бы светлой подложкой):
1. Watershed по границам: фон — почти белое, связанное с краем картинки; ленты — насыщенно-зелёное
   и тёмно-серое. Резкий край металла держит разметку, плавная тень уходит в фон.
2. Модель фона: белый × тень, тень = силуэт лент со сдвигом и размытием (подбирается по картинке).
   Светлые фаски, которые отличаются от такого фона, возвращаются в ленты.
3. Мягкий край: смешение пикселя с предсказанным фоном и цветом ленты рядом — без белой каймы.
4. Вторая лента в рендере графитовая, на сайте — серебряная, как белые дорожки знака ПКБ БЛИК+
   (палитры материнской и дочерней компании совпадают: зелёный металл и серебро). Тон берём
   из яркости графита через палитру серебра — блики и тени металла остаются на своих местах;
   по краям, обращённым к свету (вверх-влево), — ровный контровой свет.
Нужны numpy, scipy, Pillow. С --contours (нужен scikit-image) печатает ещё контуры лент для SVG
(линии, которые светом обводят ленты в начале перехода, — атрибут d у .ho-line в index.html).
"""
import json
import pathlib
import sys

import numpy as np
from PIL import Image
from scipy import ndimage as nd

ROOT = pathlib.Path(__file__).resolve().parents[2]
ARGS = [a for a in sys.argv[1:] if not a.startswith('--')]
SRC = pathlib.Path(ARGS[0]) if ARGS else ROOT / 'docs/blik-brand/logo-blik-metal.png'
TAILS = {'green': (385, 16), 'white': (200, 757)}   # хвосты лент: с них начинается обводка
OUT = ROOT / 'site/assets/img'
# серебро белых дорожек знака ПКБ БЛИК+ (site/tools/metal-logo.cjs): от тени к блику, с лёгким холодным оттенком
SILVER_AT = [0, .1, .25, .5, 1]
SILVER = np.array([[88., 96, 92], [152, 160, 156], [205, 210, 207], [237, 240, 238], [255, 255, 255]])

im = np.asarray(Image.open(SRC).convert('RGB')).astype(float)
H, W, _ = im.shape
r, g, b = im[..., 0], im[..., 1], im[..., 2]
lum = .299 * r + .587 * g + .114 * b
chroma = g - np.maximum(r, b)


def biggest(mask, min_size=0):
    lab, n = nd.label(mask)
    if not n:
        return mask
    sz = nd.sum(mask, lab, range(1, n + 1))
    if min_size:
        return np.isin(lab, [i + 1 for i, s in enumerate(sz) if s > min_size])
    return lab == (np.argmax(sz) + 1)


# 1. watershed по модулю градиента
grad = np.zeros((H, W))
for c in range(3):
    ch = nd.gaussian_filter(im[..., c], .7)
    grad = np.maximum(grad, np.hypot(nd.sobel(ch, 0), nd.sobel(ch, 1)))
grad = np.clip(grad / grad.max() * 255 * 3, 0, 255).astype(np.uint8)
lab, _ = nd.label(np.abs(im - 254).max(2) < 5)
border = set(np.unique(np.r_[lab[0], lab[-1], lab[:, 0], lab[:, -1]])) - {0}
seed_bg = np.isin(lab, list(border))
seed_g = biggest(nd.binary_erosion(nd.binary_opening(chroma > 45, iterations=2), iterations=2))
seed_d = (lum < 95) & (np.abs(g - r) < 18) & (np.abs(g - b) < 18)
seed_d = biggest(nd.binary_erosion(nd.binary_opening(seed_d, iterations=2), iterations=2), 3000)
markers = np.zeros((H, W), np.int16)
markers[seed_bg], markers[seed_g], markers[seed_d] = 1, 2, 3
ws = nd.watershed_ift(grad, markers)

# 2. модель фона: белый с тенью от силуэта
S0 = (ws >= 2).astype(float)
dbg = nd.distance_transform_edt(ws == 1)
near = (ws == 1) & (dbg > 1.5) & (nd.distance_transform_edt(ws != 1) < 30)
obs = 254 - lum[near]
best = None
for sig in range(3, 14):
    bl = nd.gaussian_filter(S0, sig)
    for dx in range(0, 12):
        for dy in range(0, 12):
            sh = nd.shift(bl, (dy, dx), order=1)[near] * 254
            k = (sh * obs).sum() / max((sh * sh).sum(), 1)
            err = ((obs - k * sh) ** 2).mean()
            if best is None or err < best[0]:
                best = (err, sig, dx, dy, k)
_, sig, dx, dy, k = best
Bpred = 254 * (1 - k * nd.shift(nd.gaussian_filter(S0, sig), (dy, dx), order=1))
Bp = np.repeat(Bpred[..., None], 3, 2)
D = np.abs(im - Bp).max(2)

# 3. маски лент
masks = {}
for idx, name in ((2, 'green'), (3, 'white')):
    base = ws == idx
    m = base.copy()
    if name == 'green':
        dist = nd.distance_transform_edt(~base)
        add = (D > 16 + 1.1 * np.maximum(0, 250 - Bpred)) & (dist <= 7)  # в тени порог выше: модель там неточна
        add |= (chroma > 14) & (dist <= 5)                                 # лаймовая кромка
        m |= add
    m = nd.binary_fill_holes(m)
    # светлые фаски между гранями (изгиб тёмной ленты): закрываем щели только там, где пиксель не похож на фон
    m = nd.binary_fill_holes(m | (nd.binary_closing(m, iterations=12) & (D > 9)))
    m = nd.binary_closing(nd.binary_opening(m, iterations=1), iterations=1)
    m = nd.binary_fill_holes(m)
    m = nd.gaussian_filter(m.astype(float), 1.1) > .5                     # без «лесенки» на границе
    masks[name] = biggest(m, 3000)
masks['white'] &= ~masks['green']

# 4. мягкий край, очистка цвета, контровой свет, серебро вместо графита
info = {}
for name, m in masks.items():
    inner = nd.binary_erosion(m, iterations=2)
    _, (iy, ix) = nd.distance_transform_edt(~inner, return_indices=True)
    F = im[iy, ix]
    fb, pb = F - Bp, im - Bp
    den = (fb * fb).sum(2)
    a_mix = np.clip((pb * fb).sum(2) / np.maximum(den, 1), 0, 1)
    a_geo = np.clip((nd.gaussian_filter(m.astype(float), .7) - .5) * 1.9 + .5, 0, 1)
    ring = (nd.distance_transform_edt(m) < 2.5) & (nd.distance_transform_edt(~m) < 2.5)
    a = np.where(ring, np.where(den > 50 ** 2, .5 * a_mix + .5 * a_geo, a_geo), m.astype(float))
    C = np.clip((im - (1 - a[..., None]) * Bp) / np.maximum(a[..., None], 1e-3), 0, 255)
    col = np.where(ring[..., None], np.where((a > .5)[..., None], C, F), im)
    if name == 'white':
        gy, gx = np.gradient(nd.gaussian_filter(m.astype(float), 1.6))
        gl = np.hypot(gx, gy) + 1e-6
        face = np.clip(((-gx / gl) * -.85 + (-gy / gl) * -.53 - .15) / .6, 0, 1) ** 1.5
        band = np.clip(1 - np.abs(nd.distance_transform_edt(m) - 1.4) / 1.3, 0, 1)
        rim = face * band * .72
        col = col + (np.array([226., 230., 228.]) - col) * rim[..., None]
        # графит → серебро: яркость (от тёмного к бликам) раскладываем по палитре серебра
        L = col @ np.array([.299, .587, .114])
        lo, hi = np.percentile(L[a > .5], [1, 99.5])
        t = np.clip((L - lo) / (hi - lo), 0, 1)
        col = np.stack([np.interp(t, SILVER_AT, SILVER[:, c]) for c in range(3)], -1)
    lay = np.dstack([col, a * 255])
    lay[a <= .004] = 0
    ys, xs = np.where(a > .004)
    x0, y0, x1, y1 = max(xs.min() - 2, 0), max(ys.min() - 2, 0), min(xs.max() + 3, W), min(ys.max() + 3, H)
    crop = Image.fromarray(lay[y0:y1, x0:x1].astype(np.uint8))
    path = OUT / f'ribbon-{name}.webp'
    crop.save(path, 'WEBP', quality=90, method=6, alpha_quality=100)
    info[name] = {'x': int(x0), 'y': int(y0), 'width': int(x1 - x0), 'height': int(y1 - y0), 'bytes': path.stat().st_size}
    if '--contours' in sys.argv:
        from skimage import measure
        cs = measure.find_contours(np.pad(a, 1), .5)
        c = max(cs, key=len)[:, ::-1] - 1                                   # (x, y)
        c = measure.approximate_polygon(c, tolerance=.9)[:-1]
        k0 = int(np.argmin(np.hypot(c[:, 0] - TAILS[name][0], c[:, 1] - TAILS[name][1])))
        c = np.roll(c, -k0, axis=0)
        info[name]['contour'] = 'M' + 'L'.join(f'{x:.1f} {y:.1f}' for x, y in c) + 'Z'

print(json.dumps({'source': [W, H], 'shadow': {'sigma': sig, 'dx': dx, 'dy': dy, 'k': round(k, 3)}, **info}, ensure_ascii=False))
