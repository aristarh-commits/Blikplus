/* Шаблон страницы направления: фильтр карты услуг.
   Разметка: .dsvc > .chips > button.chip[data-f]; .dsvc__i[data-cat="a b"]
   data-f="" — показать все. */
(() => {
  document.querySelectorAll('.dsvc').forEach((box) => {
    const chips = [...box.querySelectorAll('.chip[data-f]')];
    const items = [...box.querySelectorAll('.dsvc__i')];
    const live = box.querySelector('[data-live]');
    const pick = (chip) => {
      const f = chip.dataset.f;
      chips.forEach((c) => c.setAttribute('aria-pressed', c === chip));
      box.classList.toggle('is-filtered', !!f);
      let n = 0;
      items.forEach((it) => { const ok = !f || it.dataset.cat.split(' ').includes(f); it.classList.toggle('is-match', ok && !!f); if (ok) n++; });
      if (live) live.textContent = f ? `Выбрано: ${chip.textContent.trim()}, ${n}` : '';
    };
    chips.forEach((c) => c.addEventListener('click', () => pick(c)));
  });
})();
