# Сравнение размеров: python3 diff.py out/wk-390.json out/ch-447.json — расхождения больше 15% по ширине или высоте.
# Окно MiniBrowser не уже 447 px, поэтому телефон в Chromium сравнивать на W=447.
import json, sys
wk=json.load(open(sys.argv[1])); ch=json.load(open(sys.argv[2]))
print('vw', wk.get('_vw'))
bad={}
for u,items in ch.items():
    if not wk.get(u): print('нет в wk', u); continue
    W={p:(n,w,h,ar) for p,n,w,h,ar in wk[u]}
    for p,n,w,h,ar in items:
        if p not in W or max(w,h)<40: continue
        n2,w2,h2,ar2=W[p]
        dw=abs(w-w2)/max(w,1); dh=abs(h-h2)/max(h,1)
        if dw>.15 or dh>.15:
            bad.setdefault(n,[]).append((u,(w,h),(w2,h2),ar))
for n,v in sorted(bad.items(), key=lambda a:-len(a[1])):
    print(f'{n:34s} x{len(v):2d}', v[0][0], 'ch', v[0][1], 'wk', v[0][2], v[0][3], '|', ' '.join(x[0] for x in v[1:4]))
