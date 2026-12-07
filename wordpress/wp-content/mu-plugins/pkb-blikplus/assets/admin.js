/*
 * Админка ПКБ БЛИК+: редактор текстов (поиск, фильтры, счётчики, кнопки оформления, предпросмотр),
 * блок «Поиск и соцсети», карточка проекта, мелочи настроек.
 * Без зависимостей; обработчики делегированы, чтобы 200 полей на странице не замедляли загрузку.
 */
(() => {
	'use strict';

	const d = document;
	const cfg = window.BLIK_ADMIN || {};
	const $ = (s, r = d) => r.querySelector(s);
	const $$ = (s, r = d) => Array.from(r.querySelectorAll(s));
	const sizing = !!(window.CSS && CSS.supports && CSS.supports('field-sizing', 'content'));

	/* ---------- Утилиты ---------- */

	// как blik_fe_norm() на сервере: неразрывный пробел = пробел, пробелы схлопнуты
	const norm = (s) => String(s || '')
		.replace(/&nbsp;|&#160;|&#xA0;| /gi, ' ')
		.replace(/&shy;|&#173;|­/gi, '')
		.replace(/\s*<br\s*\/?>\s*/gi, '<br>')
		.replace(/\s+/g, ' ')
		.trim();
	const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
	const fire = (el) => el.dispatchEvent(new Event('input', { bubbles: true }));

	const grow = (ta) => {
		if (sizing || !ta || ta.offsetParent === null) return;
		ta.style.height = 'auto';
		ta.style.height = ta.scrollHeight + 2 + 'px';
	};
	// сначала все записи, потом все чтения — одна перекладка вместо сотни
	const growAll = (root) => {
		if (sizing) return;
		const list = $$('textarea.blik-f__input, textarea.blik-autogrow', root).filter((t) => t.offsetParent !== null);
		list.forEach((t) => { t.style.height = 'auto'; });
		const h = list.map((t) => t.scrollHeight);
		list.forEach((t, i) => { t.style.height = h[i] + 2 + 'px'; });
	};

	// вставка с поддержкой «Отменить» (Ctrl+Z)
	const replaceRange = (ta, start, end, text, selStart, selEnd) => {
		ta.focus();
		ta.setSelectionRange(start, end);
		let ok = false;
		try { ok = d.execCommand('insertText', false, text); } catch (e) { ok = false; }
		if (!ok || ta.value.slice(start, start + text.length) !== text) {
			ta.setRangeText(text, start, end, 'end');
			fire(ta);
		}
		if (selStart !== undefined) ta.setSelectionRange(selStart, selEnd === undefined ? selStart : selEnd);
	};

	/* ---------- Предпросмотр: только разрешённые теги ---------- */

	const ALLOWED = { EM: [], B: [], STRONG: [], I: ['class'], S: [], WBR: [], BR: [], SMALL: [], SUP: [], SUB: [], SPAN: ['class', 'title'], A: ['title'] };
	const parser = new DOMParser();
	const subst = (html) => html
		.replace(/\{phone\}/g, '<span class="blik-pv-sub">' + esc(cfg.phone || '{phone}') + '</span>')
		.replace(/\{email\}/g, '<span class="blik-pv-sub">' + esc(cfg.email || '{email}') + '</span>');
	const renderInto = (target, html) => {
		const doc = parser.parseFromString('<body>' + subst(html) + '</body>', 'text/html');
		const walk = (src, dst) => {
			src.childNodes.forEach((n) => {
				if (n.nodeType === 3) { dst.appendChild(d.createTextNode(n.nodeValue)); return; }
				if (n.nodeType !== 1 || n.tagName === 'SCRIPT' || n.tagName === 'STYLE') return;
				const attrs = ALLOWED[n.tagName];
				if (!attrs) { walk(n, dst); return; }
				const el = d.createElement(n.tagName === 'A' ? 'span' : n.tagName.toLowerCase());
				attrs.forEach((a) => { if (n.hasAttribute(a)) el.setAttribute(a, n.getAttribute(a)); });
				if (n.tagName === 'A') el.className = 'blik-pv-link';
				if (n.tagName === 'SPAN' && el.classList.contains('blik-pv-sub')) el.className = 'blik-pv-sub';
				walk(n, el);
				dst.appendChild(el);
			});
		};
		target.textContent = '';
		walk(doc.body, target);
	};

	/* ---------- Поле ---------- */

	const PH_SPAN = /<span\b([^>]*)>([\s\S]*?)<\/span>/gi;
	const isPhAttrs = (a) => /\bclass\s*=\s*(["'])(?:[^"']*\s)?ph(?:\s[^"']*)?\1/i.test(a);
	const phInners = (html) => {
		const out = [];
		String(html || '').replace(PH_SPAN, (m, a, inner) => { if (isPhAttrs(a)) out.push(norm(inner)); return m; });
		return out;
	};
	const phTitles = (html) => {
		const out = [];
		String(html || '').replace(PH_SPAN, (m, a) => {
			if (isPhAttrs(a)) {
				const t = a.match(/\btitle\s*=\s*(["'])([\s\S]*?)\1/i);
				if (t && t[2] && !out.includes(t[2])) out.push(t[2]);
			}
			return m;
		});
		return out.map((t) => { const x = d.createElement('textarea'); x.innerHTML = t; return x.value; });
	};

	const ta = (f) => f._ta || (f._ta = $('textarea.blik-f__input', f));
	// заглушки, которые считаются «незаполненными»: те же, что в исходном тексте (или в сохранённом — у полей без исходного)
	const phRef = (f) => {
		if (!f._phRef) {
			try { f._phRef = f.dataset.phDef ? JSON.parse(f.dataset.phDef) : phInners(ta(f).defaultValue); } catch (e) { f._phRef = []; }
		}
		return f._phRef;
	};
	const hasPh = (f, value) => {
		const ref = phRef(f);
		let found = false;
		value.replace(PH_SPAN, (m, a, inner) => { if (isPhAttrs(a) && ref.includes(norm(inner))) found = true; return m; });
		return found;
	};

	const needsPreview = (f) => /[<{&]/.test(ta(f).value) || f.contains(d.activeElement);
	const preview = (f) => {
		const on = needsPreview(f);
		f.classList.toggle('has-preview', on);
		if (on) renderInto($('.blik-f__preview', f), ta(f).value);
	};

	// состояние поля: изменено, заглушка; возвращает true, если что-то поменялось
	const refresh = (f) => {
		const v = ta(f).value;
		const changed = f.dataset.default !== undefined && norm(v) !== norm(f.dataset.default);
		// заглушка в тексте поля или в вёрстке вокруг него (data-ph-layout) — пока текст не изменён
		const inText = hasPh(f, v);
		const ph = inText || (f.dataset.phLayout !== undefined && !changed);
		const was = f.classList.contains('is-changed') + ':' + f.classList.contains('is-ph');
		f.classList.toggle('is-changed', changed);
		f.classList.toggle('is-ph', ph);
		if (ph) {
			const titles = inText ? phTitles(v) : [f.dataset.phLayout];
			const out = $('[data-ph-text]', f);
			if (out && titles.length && titles[0]) out.textContent = titles.join(' · ');
		}
		return was !== changed + ':' + ph;
	};

	const wrap = (t, tag) => {
		const open = '<' + tag + '>', close = '</' + tag + '>';
		const s = t.selectionStart, e = t.selectionEnd, v = t.value;
		const sel = v.slice(s, e);
		if (v.slice(s - open.length, s) === open && v.slice(e, e + close.length) === close) {
			replaceRange(t, s - open.length, e + close.length, sel, s - open.length, e - open.length); // снять
			return;
		}
		if (sel.startsWith(open) && sel.endsWith(close)) {
			const inner = sel.slice(open.length, sel.length - close.length);
			replaceRange(t, s, e, inner, s, s + inner.length);
			return;
		}
		const lead = sel.match(/^\s*/)[0], trail = sel.match(/\s*$/)[0];
		const core = sel.slice(lead.length, sel.length - trail.length);
		const start = s + lead.length + open.length;
		replaceRange(t, s, e, lead + open + core + close + trail, start, start + core.length);
	};

	const commands = {
		em: (f) => wrap(ta(f), 'em'),
		b: (f) => wrap(ta(f), 'b'),
		br: (f) => { const t = ta(f); const p = t.selectionEnd; const ins = f.dataset.ml ? '<br>\n' : '<br>'; replaceRange(t, t.selectionStart, p, ins, t.selectionStart + ins.length); },
		unph: (f) => {
			const t = ta(f);
			const v = t.value.replace(PH_SPAN, (m, a, inner) => (isPhAttrs(a) ? inner : m));
			replaceRange(t, 0, t.value.length, v, v.length);
			f._phRef = [];
		},
		reset: (f) => {
			const t = ta(f);
			replaceRange(t, 0, t.value.length, f.dataset.default || '', 0);
			f._phRef = null;
		},
	};

	d.addEventListener('click', (e) => {
		const b = e.target.closest('.blik-tb[data-cmd]');
		if (!b) return;
		const f = b.closest('.blik-f');
		if (f && commands[b.dataset.cmd]) { e.preventDefault(); commands[b.dataset.cmd](f); }
	});

	d.addEventListener('keydown', (e) => {
		const t = e.target;
		if (!t.classList || !t.classList.contains('blik-f__input') || e.isComposing) return;
		const f = t.closest('.blik-f');
		const mod = e.ctrlKey || e.metaKey;
		if (mod && !e.shiftKey && !e.altKey && (e.key === 'i' || e.key === 'I' || e.code === 'KeyI')) { e.preventDefault(); commands.em(f); return; }
		if (mod && !e.shiftKey && !e.altKey && (e.key === 'b' || e.key === 'B' || e.code === 'KeyB')) { e.preventDefault(); commands.b(f); return; }
		if (e.key === 'Enter' && !mod) {
			e.preventDefault(); // однострочное поле — Enter не нужен; многострочное — перенос строки <br>
			if (f.dataset.ml) commands.br(f);
		}
	});

	let rafQueue = new Set(), raf = 0;
	const schedule = (f) => {
		rafQueue.add(f);
		if (raf) return;
		raf = requestAnimationFrame(() => {
			raf = 0;
			const list = Array.from(rafQueue); rafQueue = new Set();
			list.forEach((x) => {
				const changed = refresh(x);
				preview(x);
				grow(ta(x));
				if (changed && x._editor) x._editor.count();
			});
		});
	};
	d.addEventListener('input', (e) => {
		const f = e.target.closest && e.target.closest('.blik-f');
		if (f && e.target === ta(f)) schedule(f);
	});
	d.addEventListener('focusin', (e) => {
		const f = e.target.closest && e.target.closest('.blik-f');
		if (f) preview(f);
	});
	d.addEventListener('focusout', (e) => {
		const f = e.target.closest && e.target.closest('.blik-f');
		if (f) setTimeout(() => preview(f), 0);
	});

	// предпросмотр полей с разметкой — когда поле видно на экране
	const io = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
		entries.forEach((en) => { if (en.isIntersecting) { io.unobserve(en.target); preview(en.target); } });
	}, { rootMargin: '200px 0px' }) : null;

	/* ---------- Редактор текстов ---------- */

	const initEditor = (ed) => {
		const fields = $$('.blik-f', ed);
		const secs = $$('details.blik-sec', ed);
		const search = $('[data-fe-search]', ed);
		const onlyChanged = $('[data-fe-filter="changed"]', ed);
		const onlyPh = $('[data-fe-filter="ph"]', ed);
		const outChg = $('[data-fe-chg]', ed);
		const outPh = $('[data-fe-ph]', ed);
		const empty = $('[data-fe-empty]', ed);
		const toggle = $('[data-fe-toggle]', ed);
		const save = $('[data-fe-save]', ed);
		const form = ed.closest('form');
		let submitting = false;

		fields.forEach((f) => {
			f._init = ta(f).value;
			f._sec = f.closest('details.blik-sec');
			if (io && /[<{&]/.test(f._init)) io.observe(f);
		});

		function count() {
			let chg = 0, ph = 0;
			const per = new Map();
			fields.forEach((f) => {
				const c = f.classList.contains('is-changed'), p = f.classList.contains('is-ph');
				chg += c; ph += p;
				const s = per.get(f._sec) || { c: 0, p: 0 };
				s.c += c; s.p += p; per.set(f._sec, s);
			});
			if (outChg) outChg.textContent = chg;
			if (outPh) outPh.textContent = ph;
			secs.forEach((sec) => {
				const s = per.get(sec) || { c: 0, p: 0 };
				const c = $('[data-sec-chg]', sec), p = $('[data-sec-ph]', sec);
				if (c) { c.hidden = !s.c; $('b', c).textContent = s.c; }
				if (p) { p.hidden = !s.p; $('b', p).textContent = s.p; }
			});
		}
		const api = { count };
		fields.forEach((f) => { f._editor = api; });

		let filtering = false;
		const apply = () => {
			const q = (search ? search.value : '').trim().toLowerCase();
			const fc = onlyChanged && onlyChanged.checked, fp = onlyPh && onlyPh.checked;
			const active = !!(q || fc || fp);
			if (active && !filtering) secs.forEach((s) => { s._userOpen = s.open; });
			let any = false;
			const visible = new Map();
			fields.forEach((f) => {
				const ok = (!q || f.dataset.search.includes(q) || ta(f).value.toLowerCase().includes(q))
					&& (!fc || f.classList.contains('is-changed'))
					&& (!fp || f.classList.contains('is-ph'));
				f.hidden = !ok;
				if (ok) { any = true; visible.set(f._sec, true); }
			});
			secs.forEach((s) => {
				s.hidden = active && !visible.has(s);
				if (active) s.open = visible.has(s);
				else if (filtering) s.open = !!s._userOpen;
			});
			filtering = active;
			if (empty) empty.hidden = any;
			updateToggle();
			growAll(ed);
		};
		let timer = 0;
		if (search) {
			search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(apply, 120); });
			search.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); apply(); } });
		}
		[onlyChanged, onlyPh].forEach((c) => c && c.addEventListener('change', apply));

		const updateToggle = () => {
			if (!toggle) return;
			const open = secs.filter((s) => !s.hidden && s.open).length, all = secs.filter((s) => !s.hidden).length;
			toggle.textContent = open === all && all ? 'Свернуть все' : 'Развернуть все';
		};
		if (toggle) {
			toggle.addEventListener('click', () => {
				const shown = secs.filter((s) => !s.hidden);
				const openAll = shown.some((s) => !s.open);
				shown.forEach((s) => { s.open = openAll; });
				updateToggle();
				growAll(ed);
			});
		}
		secs.forEach((s) => s.addEventListener('toggle', () => { if (s.open) growAll(s); updateToggle(); }));

		if (save) {
			save.addEventListener('click', () => {
				if (form && form.id === 'post') {
					const btn = $('#save-post') || $('#publish');
					if (btn) btn.click();
					else form.requestSubmit ? form.requestSubmit() : form.submit();
				} else if (form) {
					form.requestSubmit ? form.requestSubmit() : form.submit();
				}
			});
		}

		// несохранённые правки — предупредить перед уходом со страницы
		if (form) form.addEventListener('submit', () => { submitting = true; });
		window.addEventListener('beforeunload', (e) => {
			if (submitting) return;
			if (fields.some((f) => ta(f).value !== f._init)) { e.preventDefault(); e.returnValue = ''; }
		});

		// заголовок проекта = H1 страницы проекта (поле bind=title), пока поле не меняли
		const title = $('#title');
		const bound = fields.filter((f) => f.dataset.bind === 'title');
		if (title && bound.length) {
			title.addEventListener('input', () => {
				const v = esc(title.value);
				bound.forEach((f) => {
					const same = norm(ta(f).value) === norm(f.dataset.default);
					f.dataset.default = v;
					if (same) { ta(f).value = v; f._init = v; }
					schedule(f);
				});
			});
		}

		// переход по ссылке из «Что заполнить»: #blik-f-<ключ> или #blik-only-ph
		const go = () => {
			const h = decodeURIComponent(location.hash || '').slice(1);
			if (!h) return;
			if (h === 'blik-only-ph' && onlyPh) {
				onlyPh.checked = true; apply();
				ed.scrollIntoView({ behavior: 'smooth', block: 'start' });
				return;
			}
			const f = d.getElementById(h);
			if (!f || !ed.contains(f)) return;
			if (f._sec) f._sec.open = true;
			f.hidden = false;
			growAll(f._sec || ed);
			setTimeout(() => {
				f.scrollIntoView({ behavior: 'smooth', block: 'center' });
				f.classList.add('is-flash');
				setTimeout(() => f.classList.remove('is-flash'), 1700);
				ta(f).focus({ preventScroll: true });
			}, 60);
		};

		// подсказка: открыта при первом знакомстве, дальше — как оставил пользователь
		const help = $('[data-blik-help]', ed);
		if (help) {
			let closed = false;
			try { closed = localStorage.getItem('blikHelpClosed') === '1'; } catch (e) { closed = false; }
			help.open = !closed;
			help.addEventListener('toggle', () => { try { localStorage.setItem('blikHelpClosed', help.open ? '0' : '1'); } catch (e) { /* без localStorage */ } });
		}

		growAll(ed);
		updateToggle();
		go();
		window.addEventListener('hashchange', go);
	};

	/* ---------- Поля вне редактора (карточка проекта) ---------- */

	const initLooseFields = () => {
		$$('.blik-f').filter((f) => !f.closest('[data-blik-fe]')).forEach((f) => {
			refresh(f);
			preview(f);
		});
		const h = decodeURIComponent(location.hash || '').slice(1);
		if (h.startsWith('blik-f-blik-case-')) {
			const f = d.getElementById(h);
			if (f) setTimeout(() => { f.scrollIntoView({ behavior: 'smooth', block: 'center' }); f.classList.add('is-flash'); ta(f).focus({ preventScroll: true }); }, 80);
		}
	};

	/* ---------- «Поиск и соцсети» ---------- */

	const initSeo = (box) => {
		const title = $('#blik-seo-title', box), desc = $('#blik-seo-desc', box);
		const sTitle = $('[data-snippet-title]', box), sDesc = $('[data-snippet-desc]', box);
		const counter = (input) => {
			const c = $('[data-counter-for="' + input.id + '"]', box);
			if (!c) return;
			const max = +c.dataset.max, own = input.value.trim().length, len = own || input.placeholder.length;
			c.textContent = own ? len + ' / ' + max : (len ? 'по умолчанию: ' + len + ' / ' + max : '0 / ' + max);
			c.classList.toggle('is-over', len > max);
			c.classList.toggle('is-good', !!own && len <= max && len >= max * 0.5);
			c.classList.toggle('is-default', !own);
		};
		const snippet = () => {
			if (sTitle) sTitle.textContent = (title.value.trim() || sTitle.dataset.default || '');
			if (sDesc) sDesc.textContent = (desc.value.trim() || sDesc.dataset.default || 'Поисковик возьмёт описание из текста страницы.');
		};
		[title, desc].forEach((i) => i && i.addEventListener('input', () => { counter(i); snippet(); grow(i); }));
		[title, desc].forEach((i) => i && counter(i));
		snippet();

		const og = $('[data-blik-ogimg]', box);
		if (!og) return;
		const id = $('[data-ogimg-id]', og), img = $('[data-ogimg-preview]', og), badge = $('[data-ogimg-default]', og), clear = $('[data-ogimg-clear]', og);
		let frame = null;
		$('[data-ogimg-pick]', og).addEventListener('click', () => {
			if (!window.wp || !wp.media) return;
			if (!frame) {
				frame = wp.media({ title: 'Картинка для соцсетей', library: { type: 'image' }, button: { text: 'Выбрать' }, multiple: false });
				frame.on('select', () => {
					const a = frame.state().get('selection').first().toJSON();
					id.value = a.id;
					img.src = (a.sizes && (a.sizes.large || a.sizes.medium) || a).url;
					img.hidden = false; badge.hidden = true; clear.hidden = false;
				});
			}
			frame.open();
		});
		clear.addEventListener('click', () => {
			id.value = '0';
			img.src = img.dataset.fallback || '';
			img.hidden = !img.dataset.fallback; badge.hidden = false; clear.hidden = true;
		});
	};

	/* ---------- Прочее ---------- */

	const initMisc = () => {
		// показать / скрыть токен
		$$('[data-blik-reveal]').forEach((b) => b.addEventListener('click', () => {
			const i = d.getElementById(b.dataset.blikReveal);
			if (!i) return;
			const show = i.type === 'password';
			i.type = show ? 'text' : 'password';
			b.textContent = show ? 'Скрыть' : 'Показать';
		}));
		// обложка проекта подсказывает группу
		const cover = $('#blik-case-cover'), group = $('#blik-case-group');
		if (cover && group) cover.addEventListener('change', () => {
			const o = cover.selectedOptions[0];
			if (o && o.dataset.group && !group.value) group.value = o.dataset.group;
		});
		// растущие поля
		d.addEventListener('input', (e) => { if (e.target.classList && e.target.classList.contains('blik-autogrow')) grow(e.target); });
		$$('textarea.blik-autogrow').forEach(grow);
	};

	const start = () => {
		$$('[data-blik-fe]').forEach(initEditor);
		initLooseFields();
		$$('[data-blik-seo]').forEach(initSeo);
		initMisc();
	};
	if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', start);
	else start();
})();
