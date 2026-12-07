#!/usr/bin/env bash
# Восстановление сайта ПКБ БЛИК+ из резервной копии (scripts/backup.sh).
#
# Запуск из папки wordpress/:
#   ./scripts/restore.sh backups/2026-12-07_0315
#
# ВНИМАНИЕ: текущая база и файлы тома wp_content (загрузки, плагины) будут
# ЗАМЕНЕНЫ содержимым копии. Скрипт спросит подтверждение (или --yes).
# Подходит и для переезда на новый сервер: скопируйте папку wordpress/ с .env
# и папкой копии, затем запустите этот скрипт — сайт поднимется сам.

set -euo pipefail

cd "$(dirname "$0")/.."

log() { printf '[restore] %s\n' "$*"; }
die() { printf '[restore] ОШИБКА: %s\n' "$*" >&2; exit 1; }

src="" yes=0
for arg in "$@"; do
	case "$arg" in
		-y|--yes) yes=1 ;;
		-h|--help) sed -n '2,11p' "$0"; exit 0 ;;
		*) src="$arg" ;;
	esac
done
[ -n "$src" ] || die "укажите папку копии, например: ./scripts/restore.sh backups/2026-12-07_0315"
src="${src%/}"
[ -d "$src" ] || die "нет папки $src"
[ -f "$src/db.sql.gz" ] || die "в $src нет db.sql.gz"
[ -f docker-compose.yml ] || die "запускайте из папки wordpress/ (там, где docker-compose.yml)."
[ -f .env ] || die "нет файла .env."

log "Проверяю архивы…"
gzip -t "$src/db.sql.gz" || die "db.sql.gz повреждён."
has_files=0
if [ -f "$src/wp-content.tar.gz" ]; then
	tar -tzf "$src/wp-content.tar.gz" >/dev/null || die "wp-content.tar.gz повреждён."
	has_files=1
fi

echo
echo "  Восстановление из: $src"
echo "  Текущая база данных сайта будет УДАЛЕНА и заменена копией."
if [ "$has_files" = 1 ]; then
	echo "  Файлы тома wp_content (загрузки, плагины) будут заменены копией."
else
	echo "  Архива файлов в копии нет — файлы не трогаем."
fi
echo
if [ "$yes" != 1 ]; then
	read -r -p "Продолжить? Введите «да»: " answer
	case "$answer" in
		да|Да|ДА|yes|y) ;;
		*) die "отменено." ;;
	esac
fi

log "Останавливаю сайт (контейнер wp)…"
docker compose stop wp >/dev/null 2>&1 || true

log "Запускаю базу…"
docker compose up -d db >/dev/null
for i in $(seq 1 45); do
	if docker compose exec -T db healthcheck.sh --connect --innodb_initialized >/dev/null 2>&1; then
		break
	fi
	[ "$i" = 45 ] && die "база не запустилась: docker compose logs db"
	sleep 2
done

log "Восстанавливаю базу данных…"
docker compose exec -T db sh -c 'printf "DROP DATABASE IF EXISTS \`%s\`; CREATE DATABASE \`%s\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" \
	"$MARIADB_DATABASE" "$MARIADB_DATABASE" | MYSQL_PWD="$MARIADB_ROOT_PASSWORD" mariadb -uroot'
gzip -cd "$src/db.sql.gz" | docker compose exec -T db sh -c \
	'MYSQL_PWD="$MARIADB_PASSWORD" exec mariadb -u"$MARIADB_USER" "$MARIADB_DATABASE"'

if [ "$has_files" = 1 ]; then
	log "Восстанавливаю файлы…"
	docker compose run --rm --no-deps -T --entrypoint sh wp -c \
		'set -e; cd /var/www/blik/wp-content; find . -mindepth 1 -maxdepth 1 -exec rm -rf {} +; tar -xzf -' \
		< "$src/wp-content.tar.gz"
fi

log "Запускаю сайт…"
docker compose up -d
log "Готово. Сайт поднимется через 10–60 секунд. Журнал: docker compose logs -f wp"
