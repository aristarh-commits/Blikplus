<?php
/**
 * Файлы темы и чистка <head>: стили и скрипты сайта подключены прямо в шаблонах (как в site/),
 * поэтому стандартные стили блоков WordPress не нужны.
 */
defined( 'ABSPATH' ) || exit;

/** URL файла из assets/ с версией (setup/assets.php — хеши содержимого). */
function blik_asset( string $path ): string {
	static $versions = null;
	if ( null === $versions ) {
		$file     = BLIK_THEME_DIR . '/setup/assets.php';
		$versions = is_readable( $file ) ? (array) require $file : array();
	}
	$path = ltrim( $path, '/' );
	$url  = get_template_directory_uri() . '/assets/' . $path;
	return isset( $versions[ $path ] ) ? $url . '?v=' . $versions[ $path ] : $url;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'html5', array( 'script', 'style' ) );
		remove_theme_support( 'core-block-patterns' );
	}
);

// стили блочного редактора на сайте не используются
add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports' ) as $handle ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
	},
	100
);
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

// панель администратора поверх фиксированной шапки сайта: сдвигаем шапку, меню и полосу прокрутки
add_action(
	'wp_head',
	static function () {
		if ( ! is_admin_bar_showing() ) {
			return;
		}
		echo "<style id=\"blik-adminbar\">.hdr{top:calc(2rem + 32px)}.mega{top:calc(9.6rem + 32px)}.menu,.progress{top:32px}@media screen and (max-width:782px){.hdr{top:calc(2rem + 46px)}.mega{top:calc(9.6rem + 46px)}.menu,.progress{top:46px}}</style>\n";
	},
	99
);

// обычные страницы, созданные в админке (не из site/): простая типографика содержимого
add_action(
	'wp_head',
	static function () {
		if ( '_plain' !== ( $GLOBALS['blik_current_view'] ?? '' ) ) {
			return;
		}
		echo '<style id="blik-plain">.prose{max-width:76rem;font-size:1.8rem;line-height:1.65;color:var(--muted)}.prose>*+*{margin-top:1.6rem}.prose h2{margin-top:4.8rem;font:400 3.6rem/1.1 var(--display);color:var(--fg,#f3f6ee);letter-spacing:-.03em}.prose h3{margin-top:3.2rem;font-size:2.4rem;color:var(--fg,#f3f6ee)}.prose a{color:var(--lime);text-decoration:underline;text-underline-offset:.2em}.prose ul,.prose ol{padding-left:2.4rem}.prose li+li{margin-top:.6rem}.prose ul{list-style:disc}.prose ol{list-style:decimal}.prose img{max-width:100%;height:auto;border-radius:1.6rem}.prose blockquote{padding-left:2rem;border-left:2px solid var(--lime)}</style>' . "\n";
	},
	99
);
