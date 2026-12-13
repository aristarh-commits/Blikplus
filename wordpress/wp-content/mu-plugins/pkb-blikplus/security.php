<?php
/**
 * Защита и чистка: XML-RPC выключен, версия WordPress скрыта, перебор авторов закрыт,
 * ограничение попыток входа, общий текст ошибки входа, без паролей приложений, эмодзи, oEmbed и RSS.
 * Экран входа в фирменных цветах. Ядро обновляется вместе с образом Docker — обновление из админки выключено.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- XML-RPC ---------- */

if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
	http_response_code( 403 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo 'XML-RPC выключен.';
	exit;
}
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/* ---------- Версия WordPress ---------- */

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** Убрать ?ver=<версия WordPress> у стилей и скриптов на сайте (?v= темы не трогаем). */
function blik_strip_wp_ver( $src ) {
	if ( ! is_string( $src ) || is_admin() || ! str_contains( $src, 'ver=' ) ) {
		return $src;
	}
	$query = (string) wp_parse_url( $src, PHP_URL_QUERY );
	parse_str( $query, $args );
	if ( isset( $args['ver'] ) && get_bloginfo( 'version' ) === $args['ver'] ) {
		return remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'blik_strip_wp_ver', 99 );
add_filter( 'script_loader_src', 'blik_strip_wp_ver', 99 );

/* ---------- Авторы ---------- */

// ?author=N и /author/<имя>/ не выдают логины
add_action(
	'init',
	static function () {
		if ( ! is_admin() && isset( $_GET['author'] ) && ! wp_doing_ajax() ) { // phpcs:ignore WordPress.Security.NonceVerification -- только переадресация.
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);
add_action(
	'template_redirect',
	static function () {
		if ( is_author() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	},
	1
);
add_filter(
	'oembed_response_data',
	static function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);

// REST: список пользователей — только для вошедших.
// Маршруты REST сравниваются без учёта регистра (/wp/v2/Users — тот же маршрут), поэтому и здесь — в нижнем регистре.
add_filter(
	'rest_pre_dispatch',
	static function ( $result, $server, $request ) {
		if ( null === $result && preg_match( '#^/+wp/v2/users(?:/|$)#', strtolower( (string) $request->get_route() ) ) && ! is_user_logged_in() ) {
			return new WP_Error( 'rest_forbidden', 'Доступно только после входа.', array( 'status' => 401 ) );
		}
		return $result;
	},
	10,
	3
);

/* ---------- Вход ---------- */

add_filter( 'wp_is_application_passwords_available', '__return_false' );

// одна и та же ошибка для неверного логина и неверного пароля
add_filter(
	'login_errors',
	static function ( $message ) {
		global $errors;
		if ( $errors instanceof WP_Error && array_intersect( $errors->get_error_codes(), array( 'invalid_username', 'incorrect_password', 'invalid_email' ) ) ) {
			return '<strong>Ошибка:</strong> неверный логин или пароль.';
		}
		return $message;
	}
);

// «Забыли пароль?»: для несуществующего логина или почты — тот же переход «проверьте почту», что и для настоящего,
// иначе по разнице ответов можно перебрать логины. Пустое поле по-прежнему показывает ошибку.
add_action(
	'lostpassword_post',
	static function ( $errors, $user_data = false ) {
		if ( $user_data || ! $errors instanceof WP_Error || 'wp-login.php' !== ( $GLOBALS['pagenow'] ?? '' ) ) {
			return;
		}
		if ( array_diff( $errors->get_error_codes(), array( 'invalid_email', 'invalidcombo' ) ) ) {
			return; // другая ошибка (пустое поле и т. п.) — показываем как есть
		}
		wp_safe_redirect( add_query_arg( 'checkemail', 'confirm', wp_login_url() ) );
		exit;
	},
	99,
	2
);

/** Ключ счётчика неудачных входов для IP. */
function blik_login_key(): string {
	return 'blik_login_' . blik_ip_hash();
}

/** Сколько неудачных попыток входа разрешено за 15 минут: 5, а с общего частного адреса (шлюз Docker) — 20. */
function blik_login_limit(): int {
	return blik_ip_is_shared() ? 20 : 5;
}

// 5 неудачных попыток с одного IP за 15 минут — дальше вход закрыт до конца окна.
// Обычный GET /wp-login.php (проверка здоровья контейнера) не затрагивается.
add_filter(
	'authenticate',
	static function ( $user, $username ) {
		if ( '' === trim( (string) $username ) ) {
			return $user;
		}
		$data = get_transient( blik_login_key() );
		if ( is_array( $data ) && (int) ( $data['n'] ?? 0 ) >= blik_login_limit() ) {
			$left = max( 1, (int) ceil( ( (int) ( $data['t'] ?? time() ) + 15 * MINUTE_IN_SECONDS - time() ) / MINUTE_IN_SECONDS ) );
			wp_die(
				'<h1>Слишком много попыток входа</h1><p>С вашего адреса было ' . (int) blik_login_limit() . ' неудачных попыток. Попробуйте снова через ' . (int) $left . ' ' . esc_html( blik_plural( $left, 'минуту', 'минуты', 'минут' ) ) . '.</p><p>Забыли пароль? <a href="' . esc_url( wp_lostpassword_url() ) . '">Восстановить</a></p>',
				'Слишком много попыток входа',
				array( 'response' => 429 )
			);
		}
		return $user;
	},
	1,
	2
);

add_action(
	'wp_login_failed',
	static function () {
		$key  = blik_login_key();
		$data = get_transient( $key );
		$data = is_array( $data ) ? $data : array(
			'n' => 0,
			't' => time(),
		);
		++$data['n'];
		set_transient( $key, $data, max( MINUTE_IN_SECONDS, (int) $data['t'] + 15 * MINUTE_IN_SECONDS - time() ) );
	}
);

add_action(
	'wp_login',
	static function () {
		delete_transient( blik_login_key() );
	}
);

/* ---------- Эмодзи, oEmbed, RSS ---------- */

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
// в админке хуки эмодзи добавляются позже mu-плагинов (wp-admin/includes/admin-filters.php) — снимаем на admin_init
add_action(
	'admin_init',
	static function () {
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	}
);
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );
add_filter(
	'tiny_mce_plugins',
	static fn( $plugins ) => is_array( $plugins ) ? array_values( array_diff( $plugins, array( 'wpemoji' ) ) ) : $plugins
);
add_filter(
	'wp_resource_hints',
	static function ( $urls, $relation ) {
		if ( 'dns-prefetch' !== $relation ) {
			return $urls;
		}
		return array_values(
			array_filter(
				(array) $urls,
				static fn( $url ) => ! str_contains( is_array( $url ) ? (string) ( $url['href'] ?? '' ) : (string) $url, 's.w.org' )
			)
		);
	},
	10,
	2
);

remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
add_action(
	'wp_footer',
	static function () {
		wp_dequeue_script( 'wp-embed' );
	},
	1
);

remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
add_action(
	'template_redirect',
	static function () {
		if ( is_feed() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);

/* ---------- Экран входа ---------- */

add_action(
	'login_enqueue_scripts',
	static function () {
		$css = BLIK_PLUGIN_DIR . 'assets/login.css';
		wp_enqueue_style( 'blik-login', BLIK_PLUGIN_URL . 'assets/login.css', array(), (string) ( file_exists( $css ) ? filemtime( $css ) : BLIK_PLUGIN_VERSION ) );
		if ( function_exists( 'get_template_directory' ) ) {
			$dir = get_template_directory();
			if ( file_exists( $dir . '/assets/css/fonts.css' ) ) {
				wp_enqueue_style( 'blik-site-fonts', get_template_directory_uri() . '/assets/css/fonts.css', array(), (string) filemtime( $dir . '/assets/css/fonts.css' ) );
			}
			if ( file_exists( $dir . '/assets/img/logo-ondark.svg' ) ) {
				wp_add_inline_style( 'blik-login', '.login h1 a{background-image:url("' . esc_url( get_template_directory_uri() . '/assets/img/logo-ondark.svg' ) . '")}' );
			}
		}
	}
);
add_filter( 'login_headerurl', static fn() => home_url( '/' ) );
add_filter( 'login_headertext', static fn() => 'ПКБ БЛИК+' );
add_filter( 'login_display_language_dropdown', '__return_false' );
add_filter(
	'login_message',
	static function ( $message ) {
		$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification -- только подпись.
		return ( '' === (string) $message && 'login' === $action ) ? '<p class="blik-login-caption">Управление сайтом</p>' : $message;
	}
);

/* ---------- Обновления ядра — через образ Docker ---------- */

add_filter(
	'map_meta_cap',
	static function ( $caps, $cap, $user_id = 0 ) {
		// ядро и тема приходят из образа: обновлять ядро и править файлы из админки нельзя
		if ( in_array( $cap, array( 'update_core', 'edit_themes', 'edit_plugins', 'edit_files' ), true ) ) {
			return array( 'do_not_allow' );
		}
		// произвольный HTML и скрипты (в содержимом обычных страниц, в описаниях) — только администратору:
		// иначе редактор мог бы вставить скрипт на страницу, которую откроет администратор, и действовать от его имени
		if ( 'unfiltered_html' === $cap && $user_id && ! user_can( (int) $user_id, 'manage_options' ) ) {
			return array( 'do_not_allow' );
		}
		return $caps;
	},
	10,
	3
);
add_filter( 'auto_update_core', '__return_false' );
add_filter( 'allow_major_auto_core_updates', '__return_false' );
add_filter( 'allow_minor_auto_core_updates', '__return_false' );
add_filter( 'allow_dev_auto_core_updates', '__return_false' );
remove_action( 'wp_version_check', 'wp_version_check' );
remove_action( 'admin_init', '_maybe_update_core' );
// напоминания об обновлении ядра добавляются в wp-admin/includes/admin-filters.php — позже mu-плагинов
add_action(
	'admin_init',
	static function () {
		remove_action( 'admin_notices', 'update_nag', 3 );
		remove_action( 'network_admin_notices', 'update_nag', 3 );
		remove_action( 'admin_notices', 'maintenance_nag', 10 );
		remove_action( 'network_admin_notices', 'maintenance_nag', 10 );
	}
);
add_filter(
	'pre_site_transient_update_core',
	static function () {
		return (object) array(
			'last_checked'    => time(),
			'version_checked' => get_bloginfo( 'version' ),
			'updates'         => array(),
			'translations'    => array(),
		);
	}
);

add_action(
	'admin_notices',
	static function () {
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->id, array( 'update-core', 'update-core-network' ), true ) ) {
			echo '<div class="notice notice-info blik-notice"><p><b>WordPress обновляется вместе с сайтом.</b> Ядро WordPress и тема ПКБ&nbsp;БЛИК+ входят в образ Docker: чтобы обновить их, пересоберите и перезапустите сайт (<code>docker compose build &amp;&amp; docker compose up -d</code>). Плагины из каталога обновляются здесь, как обычно.</p></div>';
		}
	}
);

// «Здоровье сайта» не ругается на выключенные автообновления ядра
add_filter(
	'site_status_tests',
	static function ( $tests ) {
		unset( $tests['async']['background_updates'] );
		return $tests;
	}
);
