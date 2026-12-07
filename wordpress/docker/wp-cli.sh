#!/bin/sh
# Обёртка wp-cli: команды всегда выполняются от имени www-data, чтобы файлы,
# которые создаёт WordPress (загрузки, плагины, переводы), принадлежали веб-серверу.
# Поэтому `docker compose exec wp wp ...` работает без --allow-root.
# Переменные окружения (DB_*, SMTP_*, LEADS_EMAIL, ...) runuser сохраняет.
set -e
PHAR=/usr/local/lib/wp-cli.phar
if [ "$(id -u)" = "0" ]; then
	exec runuser -u www-data -- php "$PHAR" "$@"
fi
exec php "$PHAR" "$@"
