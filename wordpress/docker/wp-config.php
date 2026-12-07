<?php
/**
 * Настройки WordPress для Docker-образа ПКБ БЛИК+.
 *
 * Файл лежит в образе (/var/www/blik/wp-config.php) и ничего не хранит сам:
 * все значения приходят из переменных окружения (.env → docker-compose.yml).
 * Ключи и соли — в wp-content/blik-secrets.php (создаётся при первом запуске
 * контейнера, лежит в томе, из веба закрыт).
 */

defined( 'ABSPATH' ) || exit;

$blik_env = static function ( string $name, string $default = '' ): string {
	$value = getenv( $name );
	return ( false === $value || '' === trim( $value ) ) ? $default : trim( $value );
};

// ---- База данных ----
define( 'DB_NAME', $blik_env( 'DB_NAME', 'blik' ) );
define( 'DB_USER', $blik_env( 'DB_USER', 'blik' ) );
define( 'DB_PASSWORD', $blik_env( 'DB_PASSWORD' ) );
define( 'DB_HOST', $blik_env( 'DB_HOST', 'db' ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = 'blik_';

// ---- Адрес сайта ----
// SITE_URL, иначе https://DOMAIN (с портом, если HTTPS_PORT не 443).
// То же правило — в entrypoint.sh (функция site_url).
$blik_site_url = $blik_env( 'SITE_URL' );
if ( '' === $blik_site_url ) {
	$blik_port     = $blik_env( 'HTTPS_PORT', '443' );
	$blik_site_url = 'https://' . $blik_env( 'DOMAIN', 'localhost' ) . ( '443' === $blik_port ? '' : ':' . $blik_port );
}
$blik_site_url = rtrim( $blik_site_url, '/' );
define( 'WP_HOME', $blik_site_url );
define( 'WP_SITEURL', $blik_site_url );

// Сайт стоит за Caddy: HTTPS снаружи, HTTP внутри. Caddy сообщает исходный
// протокол в X-Forwarded-Proto — без этого WordPress уходит в бесконечные
// перенаправления на https. Контейнер wp наружу не опубликован, заголовок
// может прийти только от Caddy.
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] )
	&& 'https' === strtolower( trim( explode( ',', $_SERVER['HTTP_X_FORWARDED_PROTO'] )[0] ) ) ) {
	$_SERVER['HTTPS']       = 'on';
	$_SERVER['SERVER_PORT'] = 443;
}

// ---- Ключи и соли ----
$blik_secrets = __DIR__ . '/wp-content/blik-secrets.php';
if ( ! is_readable( $blik_secrets ) ) {
	error_log( '[blik] Нет файла ' . $blik_secrets . ' — его создаёт entrypoint.sh при запуске контейнера.' );
	if ( PHP_SAPI !== 'cli' && ! headers_sent() ) {
		http_response_code( 503 );
		header( 'Retry-After: 30' );
	}
	exit( 'Сайт запускается, попробуйте через минуту.' . PHP_EOL );
}
require $blik_secrets;

// ---- Режим работы ----
define( 'WP_ENVIRONMENT_TYPE', 'production' );
define( 'DISALLOW_FILE_EDIT', true );     // редактор файлов темы и плагинов в админке выключен
define( 'WP_AUTO_UPDATE_CORE', false );   // ядро обновляется вместе с образом
define( 'WP_POST_REVISIONS', 10 );
define( 'FS_METHOD', 'direct' );          // плагины ставятся в том без запроса FTP-доступа
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '256M' );
define( 'CONCATENATE_SCRIPTS', false );

// Отладка: WP_DEBUG=1 в .env. Ошибки пишутся в wp-content/debug.log
// (из веба закрыт) и никогда не показываются на страницах.
$blik_debug = in_array( strtolower( $blik_env( 'WP_DEBUG', '0' ) ), array( '1', 'true', 'yes', 'on' ), true );
define( 'WP_DEBUG', $blik_debug );
define( 'WP_DEBUG_LOG', $blik_debug ? __DIR__ . '/wp-content/debug.log' : false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', false );
@ini_set( 'display_errors', '0' );

unset( $blik_env, $blik_site_url, $blik_port, $blik_secrets, $blik_debug );

require_once ABSPATH . 'wp-settings.php';
