#!/usr/bin/env python3
"""Матрица трассировки: какие БТ, ФТ/НФТ, UC/US и ТК ссылаются на каждую функцию F-xx из реестра.

Запуск из корня репозитория:  python3 docs/project/tools/trassirovka.py
Печатает таблицу Markdown и список пробелов (функция без ссылок в документе).
Связь считается, если номер требования и F-xx стоят в одной строке документа
(в строке таблицы с несколькими парами «F-xx | требования» — в одной паре).
"""
import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parent.parent
DOCS = {
    'БА': ('01-BA-biznes-analiz.md', ['БТ']),
    'ТЗ': ('02-TZ-tehnicheskoe-zadanie.md', ['ФТ', 'НФТ']),
    'СА': ('03-SA-sistemnyj-analiz.md', ['UC', 'US']),
    'ПМИ': ('04-PMI-programma-ispytanij.md', ['ТК']),
}


def functions():
    text = (ROOT / '00-reestr.md').read_text(encoding='utf-8')
    return [(f, re.sub(r'\s+', ' ', name.split(':')[0]).strip()) for f, name in re.findall(r'^\| (F-\d\d) \| ([^|]+)\|', text, re.M)]


def f_refs(line):
    """F-xx в строке, включая диапазоны «F-01…F-12»."""
    refs = set(re.findall(r'F-\d\d', line))
    for a, b in re.findall(r'F-(\d\d)\s*[…–-]\s*F-(\d\d)', line):
        refs |= {f'F-{i:02d}' for i in range(int(a), int(b) + 1)}
    return refs


def pieces(line):
    """Строка таблицы вида «| F-03 | БТ-03 | F-23 | БТ-06 |» (несколько пар в ряд) — по паре на кусок."""
    if not line.startswith('|'):
        return [line]
    cells = line.strip().strip('|').split('|')
    starts = [i for i, c in enumerate(cells) if re.fullmatch(r'\s*F-\d\d\s*', c)]
    if len(starts) < 2:
        return [line]
    return ['|'.join(cells[a:b]) for a, b in zip(starts, starts[1:] + [len(cells)])]


def sort_key(x):
    p, n = x.rsplit('-', 1)
    return (p, int(n))


def short(ids, limit=6):
    ids = sorted(ids, key=sort_key)
    if not ids:
        return '—'
    return ', '.join(ids[:limit]) + (f' … (+{len(ids) - limit})' if len(ids) > limit else '')


def main():
    fs = functions()
    cover = {f: {k: set() for k in DOCS} for f, _ in fs}
    for key, (name, prefixes) in DOCS.items():
        for line in (ROOT / name).read_text(encoding='utf-8').splitlines():
            for part in pieces(line):
                ids = set()
                for p in prefixes:
                    ids |= set(re.findall(rf'(?<![\w-]){p}-\d+', part))
                if ids:
                    for f in f_refs(part):
                        if f in cover:
                            cover[f][key] |= ids
    print('| F | Функция | ' + ' | '.join(DOCS) + ' |')
    print('|---|---|' + '---|' * len(DOCS))
    for f, name in fs:
        print(f'| {f} | {name[:60]} | ' + ' | '.join(short(cover[f][k]) for k in DOCS) + ' |')
    gaps = [f'{f} ({k})' for f, _ in fs for k in DOCS if not cover[f][k]]
    print()
    print('Пробелов нет.' if not gaps else 'Пробелы: ' + ', '.join(gaps))
    return 0


if __name__ == '__main__':
    sys.exit(main())
