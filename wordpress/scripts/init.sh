#!/usr/bin/env bash
# Первичная настройка: создаёт .env из .env.example — домен, почта администратора
# и случайные пароли базы. Остальное (почта для заявок, SMTP) можно дописать в .env потом.
#
# Запуск из папки wordpress/:
#   ./scripts/init.sh pkb-blik.ru admin@pkb-blik.ru
#   docker compose up -d --build
#
# Для запуска на своём компьютере (с перехватом писем в Mailpit):
#   ./scripts/init.sh localhost admin@example.com
#   docker compose --profile dev up -d --build

set -euo pipefail

cd "$(dirname "$0")/.."

die() { printf '[init] ОШИБКА: %s\n' "$*" >&2; exit 1; }

domain="${1:-}"
email="${2:-}"
[ -n "$domain" ] && [ -n "$email" ] || die "укажите домен и почту администратора: ./scripts/init.sh pkb-blik.ru admin@pkb-blik.ru"
[ -f .env.example ] || die "нет .env.example — запускайте из папки wordpress/."
[ ! -e .env ] || die "файл .env уже есть. Пароли базы задаются один раз: правьте .env вручную, а не создавайте заново."

domain="${domain#http://}"; domain="${domain#https://}"; domain="${domain%%/*}"
[[ "$domain" =~ ^[A-Za-z0-9.-]+$ ]] || die "домен «$domain» выглядит неверно. Пример: pkb-blik.ru"
[[ "$email" =~ ^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$ ]] || die "почта «$email» выглядит неверно."

# пароль без символов, которые надо экранировать в .env и в оболочке
pass() { LC_ALL=C tr -dc 'A-Za-z0-9' </dev/urandom | head -c 32 || true; }

db_pass="$(pass)"
root_pass="$(pass)"
[ ${#db_pass} -eq 32 ] && [ ${#root_pass} -eq 32 ] || die "не удалось создать пароли."

set_var() { # заменить строку NAME=... в файле
	local name="$1" value="$2" file="$3"
	grep -q "^${name}=" "$file" || die "в .env.example нет строки ${name}=."
	awk -v n="$name" -v v="$value" 'BEGIN { p = n "=" } index($0, p) == 1 { print p v; next } { print }' "$file" >"$file.tmp" && mv "$file.tmp" "$file"
}

umask 077
cp .env.example .env
set_var DOMAIN "$domain" .env
set_var WP_ADMIN_EMAIL "$email" .env
set_var DB_PASSWORD "$db_pass" .env
set_var DB_ROOT_PASSWORD "$root_pass" .env

case "$domain" in
localhost | *.localhost)
	# на своём компьютере письма перехватывает Mailpit (docker compose --profile dev)
	set_var SMTP_HOST mailpit .env
	set_var SMTP_PORT 1025 .env
	set_var SMTP_SECURE "" .env
	next="docker compose --profile dev up -d --build"
	;;
*)
	next="docker compose up -d --build"
	;;
esac

cat <<EOF
[init] Готово: создан .env (домен ${domain}, почта администратора ${email}, пароли базы — случайные).
[init] Файл .env никому не пересылайте и не добавляйте в git.
[init] Почту для заявок и SMTP можно задать в .env сейчас или позже — см. README.md, «Почта».
[init] Запуск:  ${next}
EOF
