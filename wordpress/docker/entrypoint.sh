#!/usr/bin/env bash
# Запуск контейнера wp (сайт ПКБ БЛИК+).
#
# При каждом старте:
#   1. проверяет .env;
#   2. копирует тему и mu-плагин из образа (/opt/blik/wp-content) в том wp-content;
#   3. создаёт ключи и соли (один раз);
#   4. ждёт базу данных;
#   5. при первом запуске устанавливает WordPress (русский язык, тема, ссылки);
#   6. обновляет базу, выполняет `wp blik setup`, сбрасывает правила ссылок;
#   7. запускает Apache.
# Скрипт можно запускать сколько угодно раз: повторный запуск ничего не ломает.

set -euo pipefail

WP_ROOT=/var/www/blik
SRC=/opt/blik/wp-content          # что лежит в образе
DST=$WP_ROOT/wp-content           # том wp_content
THEME=pkb-blikplus
FALLBACK_THEME=twentytwentyfive
SITE_TITLE='ПКБ БЛИК+'

log()  { printf '[blik] %s\n' "$*"; }
warn() { printf '[blik] ВНИМАНИЕ: %s\n' "$*" >&2; }
die()  { printf '[blik] ОШИБКА: %s\n' "$*" >&2; exit 1; }

# Выполнить шаг; если он не удался — предупредить, но сайт всё равно запустить.
try() {
	if ! "$@"; then
		warn "не удалось: $* (подробности выше). Сайт всё равно запускается."
	fi
}

# wp-cli «только ядро»: без плагинов, тем и mu-плагинов. Так установка и служебные
# шаги работают, даже если в теме или плагине ошибка PHP.
NO_MU_DIR=/nonexistent/mu-plugins
wpc() {
	wp --skip-plugins --skip-themes --exec="define( 'WPMU_PLUGIN_DIR', '$NO_MU_DIR' );" "$@"
}

# Любая команда, кроме Apache (например, `docker compose run wp bash`), — без подготовки.
if [ "${1:-}" != "apache2-foreground" ]; then
	exec "$@"
fi

# ---------------------------------------------------------------- 1. .env

# Адрес сайта: SITE_URL, иначе https://DOMAIN (с портом, если HTTPS_PORT не 443).
# То же правило — в wp-config.php.
site_url() {
	if [ -n "${SITE_URL:-}" ]; then
		printf '%s' "${SITE_URL%/}"
		return
	fi
	local port="${HTTPS_PORT:-443}"
	if [ "$port" = "443" ]; then
		printf 'https://%s' "$DOMAIN"
	else
		printf 'https://%s:%s' "$DOMAIN" "$port"
	fi
}

check_env() {
	[ -n "${DOMAIN:-}" ]      || die "в .env не задан DOMAIN (домен сайта, например pkb-blik.ru)."
	[ -n "${DB_PASSWORD:-}" ] || die "в .env не задан DB_PASSWORD (пароль базы данных)."
	local name
	for name in DOMAIN SITE_URL DB_PASSWORD WP_ADMIN_USER WP_ADMIN_PASSWORD WP_ADMIN_EMAIL; do
		case "${!name:-}" in
			*CHANGE_ME*) die "в .env осталась заглушка: $name. Впишите настоящее значение и запустите снова: docker compose up -d" ;;
		esac
	done
}

# ---------------------------------------------------------------- 2. файлы

# Сделать папку DST точной копией SRC (как rsync --delete): копируем рядом и меняем местами.
replace_dir() {
	local src=$1 dst=$2
	local tmp="$dst.blik-new" old="$dst.blik-old"
	rm -rf "$tmp" "$old"
	cp -R "$src" "$tmp"
	if [ -e "$dst" ]; then
		mv "$dst" "$old"
	fi
	mv "$tmp" "$dst"
	rm -rf "$old"
}

sync_content() {
	log "Копирую тему и плагин из образа в том wp-content…"
	mkdir -p "$DST/themes" "$DST/plugins" "$DST/mu-plugins" "$DST/languages" "$DST/uploads"

	# Заглушки index.php ядра и запасная тема — только если их ещё нет.
	local f
	for f in index.php themes/index.php plugins/index.php; do
		if [ -f "$SRC/$f" ] && [ ! -e "$DST/$f" ]; then
			cp "$SRC/$f" "$DST/$f"
		fi
	done
	if [ -d "$SRC/themes/$FALLBACK_THEME" ] && [ ! -d "$DST/themes/$FALLBACK_THEME" ]; then
		cp -R "$SRC/themes/$FALLBACK_THEME" "$DST/themes/"
	fi

	# Тема: точная копия (лишние файлы удаляются).
	if [ -f "$SRC/themes/$THEME/style.css" ]; then
		replace_dir "$SRC/themes/$THEME" "$DST/themes/$THEME"
	else
		warn "в образе нет темы $THEME (wp-content/themes/$THEME/style.css). Оставляю то, что уже есть в томе."
	fi

	# mu-плагин: mu-plugins/pkb-blikplus.php и mu-plugins/pkb-blikplus/ (и всё pkb-blikplus*).
	local found=0 entry
	for entry in "$SRC"/mu-plugins/pkb-blikplus*; do
		[ -e "$entry" ] || continue
		found=1
		if [ -d "$entry" ]; then
			replace_dir "$entry" "$DST/mu-plugins/$(basename "$entry")"
		else
			cp "$entry" "$DST/mu-plugins/"
		fi
	done
	if [ "$found" = 0 ]; then
		warn "в образе нет плагина mu-plugins/pkb-blikplus*. Оставляю то, что уже есть в томе."
	fi

	# Переводы: добавляем и обновляем, ничего не удаляем (там же переводы сторонних плагинов).
	if [ -d "$SRC/languages" ]; then
		cp -R "$SRC/languages/." "$DST/languages/"
	fi
}

# Всё в томе — владельцу www-data (кроме ключей). find трогает только «чужие» файлы,
# поэтому даже с большими загрузками это быстро.
fix_owner() {
	find "$DST" \( ! -user www-data -o ! -group www-data \) ! -name blik-secrets.php \
		-exec chown -h www-data:www-data {} +
}

# ---------------------------------------------------------------- 3. ключи

ensure_secrets() {
	local file="$DST/blik-secrets.php"
	if [ ! -s "$file" ]; then
		log "Создаю ключи и соли WordPress (wp-content/blik-secrets.php)…"
		php > "$file.tmp" <<'PHP'
<?php
$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#%^&*()-_[]{}<>~+=,.;:/?|';
$out   = "<?php\n"
	. "// Ключи и соли WordPress. Созданы при первом запуске контейнера " . gmdate( 'Y-m-d H:i' ) . " UTC.\n"
	. "// Если удалить файл, при следующем запуске появятся новые ключи и всем придётся войти заново.\n"
	. "defined( 'ABSPATH' ) || exit;\n";
foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as $name ) {
	$value = '';
	for ( $i = 0; $i < 64; $i++ ) {
		$value .= $chars[ random_int( 0, strlen( $chars ) - 1 ) ];
	}
	$out .= "define( '" . $name . "', " . var_export( $value, true ) . " );\n";
}
echo $out;
PHP
		php -l "$file.tmp" >/dev/null || die "не удалось создать blik-secrets.php"
		mv "$file.tmp" "$file"
	fi
	# Читать может PHP (группа www-data), менять — нет.
	chown root:www-data "$file"
	chmod 0640 "$file"
}

# ---------------------------------------------------------------- 4. база

# Одна попытка подключиться к базе теми же данными, что у WordPress.
db_ping() {
	php <<'PHP'
<?php
mysqli_report( MYSQLI_REPORT_OFF );
$env  = static function ( $name, $default = '' ) { $v = getenv( $name ); return ( false === $v || '' === trim( $v ) ) ? $default : trim( $v ); };
$host = $env( 'DB_HOST', 'db' );
$port = 3306;
if ( preg_match( '/^(.+):(\d+)$/', $host, $m ) ) {
	$host = $m[1];
	$port = (int) $m[2];
}
$link = @mysqli_connect( $host, $env( 'DB_USER', 'blik' ), $env( 'DB_PASSWORD' ), $env( 'DB_NAME', 'blik' ), $port );
if ( ! $link ) {
	echo mysqli_connect_errno() . ' ' . mysqli_connect_error();
	exit( 1 );
}
exit( 0 );
PHP
}

wait_for_db() {
	local timeout="${DB_WAIT_TIMEOUT:-90}" start=$SECONDS last_note=$SECONDS err
	log "Подключаюсь к базе данных (${DB_HOST:-db})…"
	while true; do
		if err=$(db_ping 2>&1); then
			log "База данных доступна."
			return 0
		fi
		case "$err" in
			1045\ *|1044\ *)
				die "база отклонила логин или пароль ($err).
[blik] Пароль базы задаётся ОДИН раз — при первом запуске, когда создаётся том db_data.
[blik] Если DB_PASSWORD в .env поменяли позже, верните прежний пароль
[blik] (или удалите базу: docker compose down -v — это сотрёт все данные сайта)." ;;
		esac
		if (( SECONDS - start >= timeout )); then
			die "база данных не ответила за ${timeout} с: $err
[blik] Проверьте контейнер базы: docker compose ps и docker compose logs db"
		fi
		if (( SECONDS - last_note >= 15 )); then
			log "Жду базу данных… ($err)"
			last_note=$SECONDS
		fi
		sleep 2
	done
}

# ---------------------------------------------------------------- 5. установка

gen_password() {
	php -r '$a = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789"; $s = ""; for ($i = 0; $i < 20; $i++) { $s .= $a[random_int(0, strlen($a) - 1)]; } echo $s;'
}

set_language() {
	if [ ! -f "$DST/languages/ru_RU.l10n.php" ] && [ ! -f "$DST/languages/ru_RU.mo" ]; then
		warn "нет файлов русского перевода в wp-content/languages — админка будет на английском."
		return 0
	fi
	# `wp core install --locale=ru_RU` обычно уже включает русский. Если нет —
	# switch-language (проверяет файлы перевода, в интернет не ходит),
	# а если и он не сработал — ставим опцию напрямую.
	if [ "$(wpc option get WPLANG 2>/dev/null || true)" = "ru_RU" ]; then
		log "Язык сайта и админки — русский."
		return 0
	fi
	if ! wpc site switch-language ru_RU; then
		wpc option update WPLANG ru_RU
	fi
}

delete_default_content() {
	local ids
	ids=$(wpc post list --post_type=post,page --post_status=any --field=ID)
	if [ -n "$ids" ]; then
		# shellcheck disable=SC2086
		wpc post delete $ids --force >/dev/null
	fi
	wpc option update wp_page_for_privacy_policy 0 >/dev/null
	log "Демо-содержимое WordPress удалено (запись «Привет, мир!», пример страницы, черновик политики)."
}

install_wp() {
	local url=$1
	local user="${WP_ADMIN_USER:-admin}"
	local email="${WP_ADMIN_EMAIL:-}"
	local pass="${WP_ADMIN_PASSWORD:-}"
	local generated=0

	[ -n "$email" ] || die "в .env не задан WP_ADMIN_EMAIL — он нужен для первой установки."
	if [ -z "$pass" ]; then
		pass=$(gen_password)
		generated=1
	fi

	log "WordPress ещё не установлен — устанавливаю: $url"
	wpc core install --url="$url" --title="$SITE_TITLE" \
		--admin_user="$user" --admin_password="$pass" --admin_email="$email" \
		--locale=ru_RU --skip-email

	set_language
	# Если рубрику по умолчанию создали по-английски — переименовываем.
	wpc term update category 1 --name='Без рубрики' --slug='bez-rubriki' >/dev/null 2>&1 || true

	local opt
	for opt in \
		"timezone_string Europe/Moscow" \
		"date_format d.m.Y" \
		"time_format H:i" \
		"start_of_week 1" \
		"blogdescription " \
		"default_comment_status closed" \
		"default_ping_status closed" \
		"default_pingback_flag 0" \
		"comment_registration 1" \
		"users_can_register 0"; do
		# shellcheck disable=SC2086
		wpc option update ${opt%% *} "${opt#* }" >/dev/null
	done
	log "Часовой пояс — Москва, формат даты — д.м.Г, комментарии и пинги выключены."

	delete_default_content
	# Только опция: правила целиком пересоберёт `wp rewrite flush` ниже, уже с темой и плагином.
	wpc option update permalink_structure '/%postname%/' >/dev/null
	log "Постоянные ссылки: /%postname%/"

	log "================================================================"
	log " WordPress установлен."
	log "   Админка: $url/wp-admin/"
	log "   Логин:   $user"
	if [ "$generated" = 1 ]; then
		log "   Пароль:  $pass"
		log " Пароль создан автоматически и показан ТОЛЬКО ОДИН РАЗ."
		log " Сохраните его в надёжном месте (или смените в профиле после входа)."
	else
		log "   Пароль:  из WP_ADMIN_PASSWORD в .env"
	fi
	log "================================================================"
}

# Тема pkb-blikplus включается один раз — когда впервые появилась в томе.
# Если потом администратор сам выберет другую тему, мы её не переключаем.
activate_theme_once() {
	if [ ! -f "$DST/themes/$THEME/style.css" ]; then
		warn "темы $THEME нет — сайт показывает запасную тему $FALLBACK_THEME."
		return 0
	fi
	if [ "$(wpc option get blik_docker_theme_activated 2>/dev/null || true)" = "1" ]; then
		return 0
	fi
	if wpc theme activate "$THEME"; then
		wpc option update blik_docker_theme_activated 1 --autoload=no >/dev/null
	else
		warn "не удалось включить тему $THEME."
	fi
}

# Если адрес сайта (SITE_URL / DOMAIN) поменялся — обновляем home и siteurl в базе.
# update_option() тут не годится: WP_HOME в wp-config.php «подменяет» опцию.
sync_site_url() {
	local changed
	changed=$(wpc eval '
		global $wpdb;
		foreach ( array( "home" => WP_HOME, "siteurl" => WP_SITEURL ) as $name => $url ) {
			$current = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $name ) );
			if ( null !== $current && $current !== $url ) {
				$wpdb->update( $wpdb->options, array( "option_value" => $url ), array( "option_name" => $name ) );
				echo "$name: $current -> $url\n";
			}
		}
		wp_cache_flush();
	')
	if [ -n "$changed" ]; then
		log "Адрес сайта изменился, обновил настройки:"
		printf '%s\n' "$changed" | sed 's/^/[blik]   /'
	fi
}

# Загружается ли WordPress целиком — с темой и плагином? Если нет, печатаем
# суть ошибки PHP один раз (полный текст — в журнале Apache при открытии сайта).
wp_loads_fully() {
	local out
	if out=$(wp eval 'echo "blik-ok";' 2>&1) && grep -qx 'blik-ok' <<<"$out"; then
		return 0
	fi
	warn "WordPress с темой и плагином не загружается — пропускаю wp blik setup и сброс ссылок."
	printf '%s\n' "$out" | grep -m 3 -E 'Fatal error|Parse error|Uncaught|Error:' | sed 's/^/[blik]   /' >&2 || true
	warn "Исправьте ошибку и пересоберите: docker compose up -d --build"
	return 1
}

run_blik_setup() {
	if wp cli has-command 'blik setup' >/dev/null 2>&1; then
		log "Выполняю wp blik setup (страницы, настройки)…"
		wp blik setup
	else
		log "Команды wp blik setup пока нет в плагине — пропускаю."
	fi
}

# ---------------------------------------------------------------- запуск

main() {
	check_env
	local url
	url=$(site_url)
	log "Запуск сайта $url"

	sync_content
	ensure_secrets
	fix_owner
	wait_for_db

	local rc=0
	wpc core is-installed >/dev/null 2>&1 || rc=$?
	case "$rc" in
		0) log "WordPress уже установлен." ;;
		1) install_wp "$url" ;;
		*) warn "wp-cli не смог загрузить WordPress (код $rc). Пропускаю настройку, запускаю Apache — ошибка будет видна в журнале."
		   exec apache2-foreground "$@" ;;
	esac

	try wpc core update-db
	try sync_site_url
	try activate_theme_once
	if wp_loads_fully; then
		try run_blik_setup
		try wp rewrite flush
	fi

	# Файлы, созданные на шагах выше, — тоже www-data.
	fix_owner
	log "Готово. Запускаю Apache."
	exec apache2-foreground "$@"
}

shift || true
main "$@"
