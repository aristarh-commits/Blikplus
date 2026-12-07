<?php
/**
 * Вывод страниц: подключение сгенерированных видов и общих блоков, настройки формы для blik.js.
 */
defined( 'ABSPATH' ) || exit;

/** Отрисовать вид целиком (views/<view>.php) или обычную страницу (_plain). */
function blik_render( string $view ): void {
	global $blik_current_view;
	$file = '_plain' === $view ? BLIK_THEME_DIR . '/templates/plain.php' : BLIK_THEME_DIR . '/views/' . $view . '.php';
	if ( '_plain' !== $view && ( ! blik_valid_view( $view ) || ! is_readable( $file ) ) ) {
		$view = '404';
		$file = BLIK_THEME_DIR . '/views/404.php';
		status_header( 404 );
	}
	$blik_current_view = $view;
	if ( is_singular() ) {
		the_post();
		rewind_posts();
	}
	require $file;
}

/** Общий блок (parts/<name>.php) или динамическая часть (parts/dyn/<name>.php). */
function blik_part( string $name, array $args = array() ): void {
	if ( ! preg_match( '/^[a-z0-9_-]+$/', $name ) ) {
		return;
	}
	foreach ( array( 'parts/dyn/', 'parts/' ) as $dir ) {
		$file = BLIK_THEME_DIR . '/' . $dir . $name . '.php';
		if ( is_readable( $file ) ) {
			( static function () use ( $file, $args ) {
				require $file;
			} )();
			return;
		}
	}
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		echo '<!-- blik_part: нет части «' . esc_html( $name ) . '» -->';
	}
}

/**
 * Настройки для blik.js: куда отправлять заявку, тексты «спасибо» и ошибки, адрес сайта.
 * Печатается в подвале перед blik.js.
 */
function blik_front_config(): void {
	$config = array(
		'lead' => esc_url_raw( rest_url( 'blik/v1/lead' ) ),
		'base' => esc_url_raw( home_url( '/' ) ),
		'done' => array(
			'title' => blik_field( 'form.done-title', '_global' ),
			'text'  => blik_field( 'form.done-text', '_global' ),
		),
		'fail' => blik_field( 'form.fail', '_global' ),
	);
	echo '<script>window.BLIK_WP = ' . wp_json_encode( $config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . ";</script>\n";
}

/** <title> без плагина: заголовок из site/ (setup/pages.php) или стандартный WordPress. */
function blik_fallback_title(): void {
	$view  = blik_current_view();
	$entry = blik_manifest_entry( $view );
	$title = ( $entry && ! empty( $entry['seo_title'] ) && 'case' !== $view ) ? $entry['seo_title'] : wp_get_document_title();
	echo '<title>' . esc_html( $title ) . "</title>\n";
}
