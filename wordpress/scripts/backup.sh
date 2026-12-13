#!/usr/bin/env bash
# Резервная копия сайта ПКБ БЛИК+: база данных + файлы из тома wp_content
# (загрузки, сторонние плагины, их переводы, ключи WordPress).
# Тема и плагин pkb-blikplus и запасная тема не копируются — они в образе.
#
# Запуск из папки wordpress/:
#   ./scripts/backup.sh
# Результат: backups/ГГГГ-ММ-ДД_ЧЧММ/ (db.sql.gz, wp-content.tar.gz, README.txt).
# Хранятся последние 14 копий (другое число: BACKUP_KEEP=30 ./scripts/backup.sh).
#
# Каждый день в 03:15 (crontab -e):
#   15 3 * * * cd /opt/pkb-blikplus/wordpress && ./scripts/backup.sh >> backups/backup.log 2>&1

set -euo pipefail

cd "$(dirname "$0")/.."
KEEP="${BACKUP_KEEP:-14}"
# В копии — персональные данные из заявок и ключи WordPress: читать их может только владелец (root).
umask 077

log() { printf '[backup] %s\n' "$*"; }
die() { printf '[backup] ОШИБКА: %s\n' "$*" >&2; exit 1; }

command -v docker >/dev/null || die "не найден docker."
[ -f docker-compose.yml ] || die "запускайте из папки wordpress/ (там, где docker-compose.yml)."
[ -f .env ] || die "нет файла .env."

if [ -z "$(docker compose ps --status running -q db 2>/dev/null)" ]; then
	die "база не запущена. Запустите сайт: docker compose up -d"
fi

stamp=$(date +%Y-%m-%d_%H%M)
dir="backups/$stamp"
n=2
while [ -e "$dir" ]; do
	dir="backups/${stamp}-$n"
	n=$((n + 1))
done
mkdir -p "$dir"
log "Папка: $dir"

# Если что-то пойдёт не так — не оставляем половинчатую копию.
cleanup() {
	if [ "${done_ok:-0}" != 1 ]; then
		rm -rf "$dir"
		printf '[backup] Копия не создана, папка %s удалена.\n' "$dir" >&2
	fi
}
trap cleanup EXIT

log "База данных…"
docker compose exec -T db sh -c 'MYSQL_PWD="$MARIADB_PASSWORD" exec mariadb-dump \
	-u"$MARIADB_USER" --single-transaction --quick --no-tablespaces \
	--default-character-set=utf8mb4 "$MARIADB_DATABASE"' | gzip -c > "$dir/db.sql.gz"
gzip -cd "$dir/db.sql.gz" | tail -n 1 | grep -q 'Dump completed' || die "дамп базы оборван."

log "Файлы (том wp_content)…"
docker compose run --rm --no-deps -T --entrypoint tar wp \
	-czf - -C /var/www/blik/wp-content \
	--exclude=./themes/pkb-blikplus --exclude=./themes/twentytwentyfive \
	--exclude='./mu-plugins/pkb-blikplus*' \
	--exclude=./upgrade --exclude=./cache --exclude=./debug.log \
	. > "$dir/wp-content.tar.gz"
tar -tzf "$dir/wp-content.tar.gz" >/dev/null || die "архив файлов повреждён."

cat > "$dir/README.txt" <<EOF
Резервная копия сайта ПКБ БЛИК+ от $(date '+%d.%m.%Y %H:%M').
  db.sql.gz          — база данных (mariadb-dump)
  wp-content.tar.gz  — том wp_content: загрузки, сторонние плагины, ключи
                       (без темы и плагина pkb-blikplus — они в образе)
Восстановить (из папки wordpress/): ./scripts/restore.sh $dir
EOF

done_ok=1
log "Готово: $dir ($(du -sh "$dir" | cut -f1))"

# Старые копии: оставляем последние $KEEP.
mapfile -t all < <(find backups -mindepth 1 -maxdepth 1 -type d -name '20[0-9][0-9]-[0-9][0-9]-[0-9][0-9]_[0-9][0-9][0-9][0-9]*' | sort)
if [ "${#all[@]}" -gt "$KEEP" ]; then
	for old in "${all[@]:0:${#all[@]}-KEEP}"; do
		rm -rf "$old"
		log "Удалена старая копия: $old"
	done
fi
