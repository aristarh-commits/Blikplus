<?php
/**
 * Журнал: записи blik_journal (адрес /journal/<slug>/), лента на странице «Журнал».
 * Мета: _blik_scene — сцена первого экрана (cosmos — космос с нейронами, plan — чертёж, newyear — новогодняя ёлка-плата,
 *       пусто — мягкое свечение), _blik_kicker — рубрика («Встречи», «Конкурс», «Праздник»). Анонс — «Отрывок» записи, текст — содержимое записи.
 * Метки в тексте: {email}, {phone}, {phone_href}, {url-<вид>} — подставляются при выводе (ARCHITECTURE.md §3.4).
 */
defined( 'ABSPATH' ) || exit;

/** Сцены первого экрана: ключ → название в админке. */
function blik_journal_scenes(): array {
	return array(
		'cosmos'  => 'Космос с нейронами',
		'plan'    => 'Чертёж: от рисунка к изделию',
		'newyear' => 'Новый год: ёлка-плата, Дед Мороз и Снегурочка',
		''        => 'Без сцены — мягкое свечение',
	);
}

function blik_journal_scene( int $post_id ): string {
	$scene = (string) get_post_meta( $post_id, '_blik_scene', true );
	return isset( blik_journal_scenes()[ $scene ] ) ? $scene : '';
}

function blik_journal_kicker( int $post_id ): string {
	return trim( (string) get_post_meta( $post_id, '_blik_kicker', true ) );
}

/** Цвет света страницы записи: чертёж и Новый год — зелёный, остальное — бирюзовый (группа «Данные и ИИ»). */
function blik_journal_beam( int $post_id = 0 ): string {
	return in_array( blik_journal_scene( $post_id ? $post_id : (int) get_queried_object_id() ), array( 'plan', 'newyear' ), true ) ? '1' : '3';
}

/** Опубликованные записи, новые сверху. */
function blik_journal_posts( int $limit = 60 ): array {
	return get_posts(
		array(
			'post_type'      => 'blik_journal',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'date'       => 'DESC',
				'menu_order' => 'ASC',
			),
		)
	);
}

/** «16 декабря 2026». */
function blik_journal_date( WP_Post $post ): string {
	return wp_date( 'j F Y', get_post_timestamp( $post ) );
}

/** Минуты чтения: 180 слов в минуту, не меньше одной. */
function blik_journal_minutes( WP_Post $post ): string {
	$text  = html_entity_decode( wp_strip_all_tags( (string) $post->post_content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ); // &nbsp; — не слово
	$words = preg_match_all( '/[\p{L}\p{N}]+/u', $text );
	$n     = max( 1, (int) ceil( $words / 180 ) );
	$word  = function_exists( 'blik_plural' ) ? blik_plural( $n, 'минута', 'минуты', 'минут' ) : 'мин';
	return $n . "\u{00A0}" . $word . ' чтения';
}

/** Заголовок: часть после двоеточия — зелёным акцентом, как в вёрстке. */
function blik_journal_title_html( WP_Post $post ): string {
	$title = esc_html( get_the_title( $post ) );
	if ( function_exists( 'blik_typograph' ) ) {
		$title = blik_typograph( $title );
	}
	// число не отрывается от слова после него: «29 декабря», «3 метра»
	$title = preg_replace( '/(?<![\p{L}\p{N}])(\d{1,3}) +(?=\p{L})/u', "\$1\u{00A0}", $title ) ?? $title;
	if ( preg_match( '/^(.+?:)\s+(.+)$/su', $title, $m ) ) {
		return $m[1] . ' <em>' . $m[2] . '</em>';
	}
	return $title;
}

/** Анонс записи (отрывок) — текстом с типографикой. */
function blik_journal_excerpt( WP_Post $post ): string {
	$text = esc_html( trim( (string) $post->post_excerpt ) );
	return function_exists( 'blik_typograph' ) ? blik_typograph( $text ) : $text;
}

/** Текст записи: абзацы (если в тексте нет своих <p>), шорткоды, метки контактов и ссылок. */
function blik_journal_content( WP_Post $post ): string {
	$raw  = (string) $post->post_content;
	$html = str_contains( $raw, '<p' ) ? $raw : wpautop( $raw );
	return blik_journal_tokens( do_shortcode( $html ) );
}

/** Метки {email}, {phone}, {phone_href}, {url-<вид>} → значения из настроек и адреса страниц. */
function blik_journal_tokens( string $html ): string {
	if ( ! str_contains( $html, '{' ) ) {
		return $html;
	}
	$html = strtr(
		$html,
		array(
			'{phone_href}' => esc_attr( blik_phone_href() ),
			'{phone}'      => esc_html( str_replace( ' ', "\u{00A0}", blik_contact( 'phone' ) ) ),
			'{email}'      => esc_html( blik_contact( 'email' ) ),
		)
	);
	$html = (string) preg_replace_callback(
		'/\{asset-([A-Za-z0-9_\/.-]+)\}/',
		static fn( $m ) => str_contains( $m[1], '..' ) ? '' : esc_url( blik_asset( $m[1] ) ),
		$html
	);
	return (string) preg_replace_callback(
		'/\{url-([a-z0-9_~-]+(?:#[a-z0-9_-]+)?)\}/',
		static fn( $m ) => esc_url( blik_url( str_replace( '~', ':', $m[1] ) ) ),
		$html
	);
}

/** Обложка записи в ленте и сцена первого экрана: сгенерированная сцена или мягкое свечение. */
function blik_journal_scene_html( int $post_id ): void {
	$scene = blik_journal_scene( $post_id );
	if ( '' !== $scene && is_readable( BLIK_THEME_DIR . '/parts/scene-' . $scene . '.php' ) ) {
		blik_part( 'scene-' . $scene );
		return;
	}
	echo '<div class="jscene jscene--glow" aria-hidden="true"><div class="jscene__veil"></div></div>';
}
