/* Информационная безопасность: сцена «роли × системы» и журнал изменений.
   Режим «Как настраиваем» — права по ролям и разделённые сети, «Как часто бывает» — общая учётка и одна сеть.
   Все роли, права и события — пример. */
(() => {
  const B = window.Blik || {};
  const box = document.querySelector('[data-rx]');
  if (!box) return;
  const $ = (s) => box.querySelector(s);
  const NB = ' ';

  const SYS = ['АСУ ТП', 'MES', '1С', 'Документы', 'Отчёты'];
  const LV = { 0: 'нет доступа', r: 'чтение', t: 'временный доступ', w: 'изменение', a: 'полный доступ' };
  const RANK = { 0: 0, r: 1, t: 2, w: 3, a: 4 };
  const ROLES = [
    { k: 'op', name: 'Оператор линии', after: ['w', 'r', '0', 'r', '0'], before: ['a', 'w', 'w', 'w', 'w'],
      txt: `Управляет линией со${NB}своего пульта. Видит сменное задание и${NB}инструкции, но${NB}не${NB}меняет их. Бухгалтерия из${NB}сети цеха недоступна.`,
      risk: `Под общей учёткой оператор может открыть бухгалтерию и${NB}поменять сменное задание.` },
    { k: 'ms', name: 'Мастер смены', after: ['r', 'w', '0', 'r', 'r'], before: ['a', 'w', 'w', 'w', 'w'],
      txt: `Меняет сменные задания в${NB}MES, видит состояние линии и${NB}отчёты. Управлять линией из${NB}офиса не${NB}может.`,
      risk: `Мастер может изменить программу контроллера, хотя это не${NB}его работа.` },
    { k: 'tech', name: 'Технолог', after: ['r', 'w', '0', 'w', 'r'], before: ['a', 'w', 'w', 'w', 'w'],
      txt: `Меняет рецептуры и${NB}регламенты. Каждое изменение рецептуры в${NB}журнале: кто, когда, что было и${NB}что стало.`,
      risk: `Изменение рецептуры записано как «admin»${NB}— кто его сделал, не${NB}установить.` },
    { k: 'acc', name: 'Бухгалтер', after: ['0', '0', 'w', 'r', 'r'], before: ['a', 'w', 'a', 'w', 'w'],
      txt: `Работает в${NB}1С и${NB}видит отчёты. В${NB}сеть цеха доступа нет: шлюз пропускает только данные о${NB}выпуске.`,
      risk: `Из${NB}бухгалтерии виден контроллер линии: одна сеть на${NB}всех.` },
    { k: 'ctr', name: 'Подрядчик', after: ['t', '0', '0', 'r', '0'], before: ['a', 'w', 'w', 'w', 'w'],
      txt: `Получает доступ к${NB}АСУ${NB}ТП по${NB}заявке и${NB}только на${NB}время работ. Окно закончилось${NB}— доступ закрылся сам.`,
      risk: `Доступ подрядчика не${NB}закрыт после работ и${NB}действует в${NB}любое время.` },
    { k: 'adm', name: 'Администратор ИТ', after: ['a', 'a', 'a', 'a', 'a'], before: ['a', 'a', 'a', 'a', 'a'],
      txt: `Выдаёт и${NB}отзывает права. Его действия тоже пишутся в${NB}журнал под${NB}своим именем.`,
      risk: `Права у${NB}всех почти как у${NB}администратора: его действия не${NB}отличить от${NB}чужих.` },
  ];
  const EV = [
    ['08:02', 'op', 'АСУ ТП', `Пуск линии${NB}2`, 'ok'],
    ['08:15', 'ms', 'MES', `Сменное задание №${NB}214: изменён объём`, 'ok'],
    ['09:40', 'tech', 'MES', `Рецептура Р‑12: температура 182${NB}→${NB}185${NB}°C`, 'ok'],
    ['10:05', 'ctr', 'АСУ ТП', `Вход вне окна работ`, 'deny'],
    ['10:30', 'adm', 'АСУ ТП', `Временный доступ подрядчику до${NB}18:00`, 'ok'],
    ['11:12', 'acc', '1С', `Проведена реализация №${NB}318`, 'ok'],
    ['11:48', 'op', '1С', `Попытка открыть бухгалтерию`, 'deny'],
    ['12:20', 'ctr', 'АСУ ТП', `Загружена программа ПЛК`, 'ok'],
    ['13:05', 'tech', 'Документы', `Регламент линии${NB}2: новая редакция`, 'ok'],
    ['14:30', 'ms', 'АСУ ТП', `Попытка изменить уставку`, 'deny'],
  ];
  const roleName = Object.fromEntries(ROLES.map((r) => [r.k, r.name]));

  const tbody = $('tbody'), lines = $('.rx__lines'), bars = $('.rx__bars');
  const modeBtns = [...box.querySelectorAll('[data-mode]')];
  const out = { n: $('[data-rx-n]'), role: $('[data-rx-role]'), txt: $('[data-rx-txt]'), st: $('[data-rx-st]') };
  let mode = 'after', cur = 0, touched = false, timer = 0, logTimer = 0, evi = 0;

  // строки таблицы
  tbody.innerHTML = ROLES.map((r, i) => `<tr data-i="${i}"><th scope="row"><button class="rx__r" type="button" aria-pressed="false" tabindex="-1"><b>${String(i + 1).padStart(2, '0')}</b>${r.name}</button></th>${SYS.map((_, c) => `<td${c === 2 ? ' class="z"' : ''} style="--c:${c}"><span class="rx__c"></span><span class="sr-only"></span></td>`).join('')}</tr>`).join('');
  const rows = [...tbody.rows];
  const btns = rows.map((tr) => tr.querySelector('.rx__r'));
  bars.innerHTML = ROLES.map(() => '<i></i>').join('');
  const ticks = [...bars.children];

  const level = (r, c) => (mode === 'after' ? r.after[c] : r.before[c]);
  const extra = (r, c) => mode === 'before' && RANK[r.before[c]] > RANK[r.after[c]];
  const paint = (anim) => {
    rows.forEach((tr, i) => {
      const r = ROLES[i];
      [...tr.cells].slice(1).forEach((td, c) => {
        const ic = td.firstElementChild, l = level(r, c);
        ic.dataset.l = l; ic.classList.toggle('is-x', extra(r, c));
        td.lastElementChild.textContent = LV[l] + (extra(r, c) ? ', лишнее право' : '');
        if (anim && !B.reduced) { ic.classList.remove('is-pop'); void ic.offsetWidth; ic.style.setProperty('--dl', ((i + c) * 0.04).toFixed(2) + 's'); ic.classList.add('is-pop'); }
      });
    });
  };

  const info = () => {
    const r = ROLES[cur];
    out.n.textContent = `${String(cur + 1).padStart(2, '0')} / ${String(ROLES.length).padStart(2, '0')}`;
    out.role.textContent = r.name;
    if (mode === 'after') {
      out.txt.textContent = r.txt;
      out.st.className = 'rx__st';
      out.st.innerHTML = `<svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><span><b>Права по${NB}роли</b>Лишних прав нет, действия записаны в${NB}журнал под${NB}своим именем.</span>`;
    } else {
      const n = r.after.filter((_, c) => extra(r, c)).length;
      out.txt.textContent = r.risk;
      out.st.className = 'rx__st is-warn';
      out.st.innerHTML = `<span class="wi" aria-hidden="true">≠</span><span><b>${n ? `Лишних прав: ${n} из${NB}${SYS.length}` : 'Общая учётная запись'}</b>Все входят как «admin»: в${NB}журнале не${NB}видно, кто именно внёс изменение.</span>`;
    }
  };

  const lineHTML = (e) => {
    const [t, k, sys, act, res] = e;
    const anon = mode === 'before';
    const r = anon ? (res === 'deny' ? 'x' : 'ok') : res;
    const label = { ok: 'выполнено', deny: 'отклонено', x: 'выполнено' }[r];
    return `<span class="t">${t}</span><span class="who${anon ? ' is-anon' : ''}">${anon ? 'admin (общая)' : roleName[k]}</span><span class="sys">${sys.replace(' ', NB)}</span><span class="act" title="${act.replace(/ /g, ' ')}">${act}</span><span class="res ${r}">${label}</span>`;
  };
  const markMe = () => [...lines.children].forEach((li) => li.classList.toggle('is-me', li.dataset.k === ROLES[cur].k));
  const renderLog = () => [...lines.children].forEach((li) => { li.innerHTML = lineHTML(EV[+li.dataset.e]); });
  const MAX = 6;
  const addLine = (anim) => {
    const e = EV[evi % EV.length], idx = evi % EV.length; evi++;
    const li = document.createElement('li');
    li.dataset.e = idx; li.dataset.k = e[1]; li.innerHTML = lineHTML(e);
    // FLIP: старые строки плавно сдвигаются вниз, новая печатается сверху
    const old = [...lines.children], first = old.map((x) => x.getBoundingClientRect().top);
    lines.prepend(li);
    if (anim && !B.reduced) {
      old.forEach((x, i) => {
        const dy = first[i] - x.getBoundingClientRect().top;
        x.style.transition = 'none'; x.style.transform = `translateY(${dy}px)`;
        requestAnimationFrame(() => requestAnimationFrame(() => { x.style.transition = 'transform .7s var(--ease), background .5s, box-shadow .5s'; x.style.transform = ''; }));
      });
      li.classList.add('is-new');
    }
    while (lines.children.length > MAX) lines.lastElementChild.remove();
    markMe();
  };

  const sel = (i, focus) => {
    cur = (i + ROLES.length) % ROLES.length;
    rows.forEach((tr, k) => { const on = k === cur; tr.classList.toggle('is-on', on); btns[k].setAttribute('aria-pressed', on); btns[k].tabIndex = on ? 0 : -1; });
    ticks.forEach((t, k) => t.classList.toggle('is-on', k <= cur));
    info(); markMe();
    if (focus) btns[cur].focus();
  };
  const setMode = (m) => {
    if (m === mode) return;
    mode = m;
    box.classList.toggle('is-before', m === 'before'); box.classList.toggle('is-after', m === 'after');
    modeBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.mode === m));
    paint(true); info(); renderLog();
  };
  const stop = () => { touched = true; clearInterval(timer); timer = 0; };

  btns.forEach((b, k) => {
    b.addEventListener('click', () => { stop(); sel(k); });
    b.addEventListener('keydown', (e) => {
      const d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); stop(); sel(cur + d, true); }
      if (e.key === 'Home' || e.key === 'End') { e.preventDefault(); stop(); sel(e.key === 'Home' ? 0 : ROLES.length - 1, true); }
    });
  });
  box.querySelectorAll('[data-rx-step]').forEach((b) => b.addEventListener('click', () => { stop(); sel(cur + +b.dataset.rxStep); }));
  modeBtns.forEach((b) => b.addEventListener('click', () => { stop(); setMode(b.dataset.mode); }));

  paint(false);
  for (let k = 0; k < MAX; k++) addLine(false);
  sel(0);

  // пока сцена на экране: роли перебираются сами (до первого касания), журнал пополняется
  if (!B.reduced) {
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting) {
        if (!touched && !timer) timer = setInterval(() => sel(cur + 1), 3800);
        if (!logTimer) logTimer = setInterval(() => addLine(true), 2600);
      } else { clearInterval(timer); timer = 0; clearInterval(logTimer); logTimer = 0; }
    }, { threshold: .3 }).observe(box);
  }
})();
