// Собирает размеры «опорных» элементов: с aspect-ratio и крупные svg верхнего уровня. Ключ — путь из nth-child.
(() => {
  const path = (e) => { const p = []; for (let x = e; x && x !== document.body; x = x.parentElement) { const i = [...x.parentElement.children].indexOf(x) + 1; p.unshift(x.tagName.toLowerCase() + ':' + i); } return p.join('>'); };
  const name = (e) => { const c = (typeof e.className === 'string' ? e.className : (e.className && e.className.baseVal) || '').split(' ').filter((x) => x && x !== 'on')[0]; return e.tagName.toLowerCase() + (c ? '.' + c : ''); };
  const out = [];
  document.querySelectorAll('body *').forEach((e) => {
    if (e.closest('svg') && e.tagName.toLowerCase() !== 'svg') return;
    if (e.tagName.toLowerCase() === 'svg' && e.parentElement.closest('svg')) return;
    const s = getComputedStyle(e); if (s.display === 'none') return;
    const ar = s.aspectRatio && s.aspectRatio !== 'auto';
    const r = e.getBoundingClientRect();
    const svg = e.tagName.toLowerCase() === 'svg' || e.tagName.toLowerCase() === 'canvas' || e.tagName.toLowerCase() === 'img';
    if (ar || svg || /scene|art|stage|board|cover|map|core|loop|screen/.test(name(e))) out.push([path(e), name(e), Math.round(r.width), Math.round(r.height), ar ? s.aspectRatio : '']);
  });
  return out;
})()
