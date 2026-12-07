<?php
/**
 * На сайте нет блога: меню «Записи» и «Комментарии» скрыты, комментарии и пинги выключены
 * * везде — в типах записей, панели администратора, REST API и лентах. Аватары Gravatar выключены.
 */

defined( 'ABSPATH' ) || exit;

// комментарии и пинги закрыты
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );
add_filter(
	'pre_option_default_comment_status',
	static fn() => 'closed'
);
add_filter(
	'pre_option_default_ping_status',
	static fn() => 'closed'
);

add_action(
	'init',
	static function () {
		foreach ( get_post_types() as $type ) {
			if ( post_type_supports( $type, 'comments' ) ) {
				remove_post_type_support( $type, 'comments' );
			}
			if ( post_type_supports( $type, 'trackbacks' ) ) {
				remove_post_type_support( $type, 'trackbacks' );
			}
		}
	},
	100
);

// меню
add_action(
	'admin_menu',
	static function () {
		remove_menu_page( 'edit.php' );
		remove_menu_page( 'edit-comments.php' );
		remove_submenu_page( 'options-general.php', 'options-discussion.php' );
		remove_submenu_page( 'options-general.php', 'options-writing.php' );
	},
	999
);

// прямые адреса скрытых экранов ведут в консоль
add_action(
	'admin_init',
	static function () {
		global $pagenow;
		$type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : 'post'; // phpcs:ignore WordPress.Security.NonceVerification -- только переадресация.
		$hide = in_array( $pagenow, array( 'edit-comments.php', 'comment.php', 'options-discussion.php' ), true )
			|| ( in_array( $pagenow, array( 'edit.php', 'post-new.php' ), true ) && 'post' === $type )
			|| ( 'edit-tags.php' === $pagenow && in_array( $_GET['taxonomy'] ?? '', array( 'category', 'post_tag' ), true ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( $hide ) {
			wp_safe_redirect( admin_url() );
			exit;
		}
	}
);

// панель администратора
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		$bar->remove_node( 'comments' );
		$bar->remove_node( 'new-post' );
	},
	999
);

// REST API: без комментариев
add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/comments' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

// ссылки на ленты комментариев и X-Pingback
add_filter( 'feed_links_show_comments_feed', '__return_false' );
add_filter(
	'wp_headers',
	static function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

// виджеты консоли про записи и комментарии
add_action(
	'wp_dashboard_setup',
	static function () {
		remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
		remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
	},
	20
);

// без аватаров: комментариев нет, а картинки Gravatar — лишний запрос к внешнему сервису из админки
add_filter( 'pre_option_show_avatars', '__return_zero' );
