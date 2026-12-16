<?php
/**
 * Ядро темы: виды, схемы полей, значения полей, адреса страниц.
 * Договорённости — wordpress/ARCHITECTURE.md, §3.
 */
defined( 'ABSPATH' ) || exit;

/** Список страниц из setup/pages.php: [ 'pages' => [...], 'special' => [ 'case' => [...], '404' => [...] ] ]. */
function blik_manifest(): array {
	static $m = null;
	if ( null === $m ) {
		$file = BLIK_THEME_DIR . '/setup/pages.php';
		$m    = is_readable( $file ) ? (array) require $file : array( 'pages' => array(), 'special' => array() );
	}
	return $m;
}

/** Запись манифеста по виду (для страниц) или служебного вида. */
function blik_manifest_entry( string $view ): ?array {
	foreach ( blik_manifest()['pages'] as $p ) {
		if ( $p['view'] === $view ) {
			return $p;
		}
	}
	return blik_manifest()['special'][ $view ] ?? null;
}

/** Все виды: страницы из манифеста + «case», «journal-entry», «404», «_global». */
function blik_views(): array {
	$views = array_column( blik_manifest()['pages'], 'view' );
	return array_merge( $views, array( 'case', 'journal-entry', '404', '_global' ) );
}

/** Ключ вида безопасен для имени файла. */
function blik_valid_view( string $view ): bool {
	return (bool) preg_match( '/^[a-z0-9_][a-z0-9_-]*$/', $view );
}

/** Схема текстовых полей вида (fields/<view>.php) или null. */
function blik_schema( string $view ): ?array {
	static $cache = array();
	if ( ! array_key_exists( $view, $cache ) ) {
		$file           = BLIK_THEME_DIR . '/fields/' . $view . '.php';
		$cache[ $view ] = ( blik_valid_view( $view ) && is_readable( $file ) ) ? (array) require $file : null;
	}
	return $cache[ $view ];
}

/** Поля вида плоским списком: key => описание поля (с ключом section). */
function blik_schema_fields( string $view ): array {
	static $cache = array();
	if ( ! isset( $cache[ $view ] ) ) {
		$cache[ $view ] = array();
		foreach ( ( blik_schema( $view )['sections'] ?? array() ) as $section ) {
			foreach ( $section['fields'] as $field ) {
				$field['section']                = $section['id'];
				$cache[ $view ][ $field['key'] ] = $field;
			}
		}
	}
	return $cache[ $view ];
}

/** Вид страницы WordPress (мета _blik_view) или пустая строка. */
function blik_view_of_post( int $post_id ): string {
	if ( ! $post_id ) {
		return '';
	}
	if ( 'blik_case' === get_post_type( $post_id ) ) {
		return 'case';
	}
	if ( 'blik_journal' === get_post_type( $post_id ) ) {
		return 'journal-entry';
	}
	$view = (string) get_post_meta( $post_id, '_blik_view', true );
	return ( $view && blik_schema( $view ) ) ? $view : '';
}

/** Вид текущего запроса. Задаётся в blik_render(); до него — по запросу WordPress. */
function blik_current_view(): string {
	global $blik_current_view;
	if ( ! empty( $blik_current_view ) ) {
		return $blik_current_view;
	}
	if ( is_front_page() ) {
		return 'index';
	}
	if ( is_404() ) {
		return '404';
	}
	if ( is_singular() ) {
		return blik_view_of_post( get_queried_object_id() );
	}
	return '';
}

/** Где хранятся правки полей вида: [ 'option', имя ] или [ 'post', ID ]. */
function blik_fields_store( string $view, ?int $post_id = null ): array {
	if ( '_global' === $view ) {
		return array( 'option', 'blik_fields__global' );
	}
	if ( '404' === $view ) {
		return array( 'option', 'blik_fields_404' );
	}
	return array( 'post', $post_id ?? (int) get_queried_object_id() );
}

/** Правки полей вида (только изменённые редактором значения). */
function blik_overrides( string $view, ?int $post_id = null ): array {
	static $cache = array();
	[ $type, $id ] = blik_fields_store( $view, $post_id );
	$ck            = $type . ':' . $id;
	if ( ! isset( $cache[ $ck ] ) ) {
		$value        = 'option' === $type ? get_option( $id, array() ) : ( $id ? get_post_meta( $id, '_blik_fields', true ) : array() );
		$cache[ $ck ] = is_array( $value ) ? $value : array();
	}
	return $cache[ $ck ];
}

/**
 * Значение поля: правка редактора или текст по умолчанию из site/; с подстановками {phone}, {email}.
 * Поле с bind=title на странице записи без правки показывает заголовок записи.
 */
function blik_field( string $key, ?string $view = null, ?int $post_id = null ): string {
	$view   = $view ?? blik_current_view();
	$fields = blik_schema_fields( $view );
	$field  = $fields[ $key ] ?? null;
	$value  = $field['default'] ?? '';

	$over = blik_overrides( $view, $post_id );
	if ( isset( $over[ $key ] ) && '' !== trim( (string) $over[ $key ] ) ) {
		$value = function_exists( 'blik_kses' ) ? blik_kses( (string) $over[ $key ] ) : wp_kses_post( (string) $over[ $key ] );
	} elseif ( 'title' === ( $field['bind'] ?? '' ) && is_singular() && ! in_array( $view, array( '_global', '404' ), true ) ) {
		$value = esc_html( get_the_title( $post_id ?? get_queried_object_id() ) );
	}

	if ( str_contains( $value, '{' ) ) {
		$value = strtr(
			$value,
			array(
				'{phone}' => esc_html( str_replace( ' ', "\u{00A0}", blik_contact( 'phone' ) ) ), // номер не переносится
				'{email}' => esc_html( blik_contact( 'email' ) ),
			)
		);
	}
	return $value;
}

/** Вывести поле. */
function blik_t( string $key, ?string $view = null ): void {
	echo blik_field( $key, $view ); // phpcs:ignore WordPress.Security.EscapeOutput -- значение по умолчанию из темы или очищено blik_kses().
}

/** Контакты по умолчанию — пока в настройках ничего не задано. */
function blik_contact_default( string $key ): string {
	$defaults = array(
		'phone' => '+7 (962) 760‑01‑76',
		'email' => 'pkb.blik@yandex.ru',
	);
	return $defaults[ $key ] ?? '';
}

/** Контакты из настроек (плагин) с запасными значениями. */
function blik_contact( string $key ): string {
	$value = (string) blik_opt( $key, '' );
	return '' !== $value ? $value : blik_contact_default( $key );
}

if ( ! function_exists( 'blik_opt' ) ) {
	/** Запасной вариант, если плагин не загружен: только контакты по умолчанию. */
	function blik_opt( string $key, $fallback = '' ) {
		$value = blik_contact_default( $key );
		return '' !== $value ? $value : $fallback;
	}
}
if ( ! function_exists( 'blik_phone_href' ) ) {
	/** Запасной вариант, если плагин не загружен. */
	function blik_phone_href(): string {
		$digits = preg_replace( '/\D+/', '', blik_contact( 'phone' ) );
		if ( 11 === strlen( $digits ) && '8' === $digits[0] ) {
			$digits = '7' . substr( $digits, 1 );
		}
		return 'tel:+' . $digits;
	}
}

/** Вид → ID страницы (кеш на запрос). */
function blik_view_pages(): array {
	static $map = null;
	if ( null === $map ) {
		$map = wp_cache_get( 'view_pages', 'blik' );
		if ( ! is_array( $map ) ) {
			$map = array();
			// записи целиком, а не только ID: так одним запросом в кеш попадают и записи, и их мета —
			// get_post_meta() и get_permalink() ниже уже не ходят в базу по разу на каждую страницу
			$posts = get_posts(
				array(
					'post_type'              => 'page',
					'post_status'            => 'publish',
					'posts_per_page'         => -1,
					'meta_key'               => '_blik_view', // phpcs:ignore WordPress.DB.SlowDBQuery -- десятки страниц, кешируется.
					'orderby'                => 'ID',
					'order'                  => 'ASC',
					'update_post_term_cache' => false,
				)
			);
			foreach ( $posts as $post ) {
				$view = (string) get_post_meta( $post->ID, '_blik_view', true );
				if ( $view && ! isset( $map[ $view ] ) ) {
					$map[ $view ] = (int) $post->ID;
				}
			}
			wp_cache_set( 'view_pages', $map, 'blik', HOUR_IN_SECONDS );
		}
	}
	return $map;
}
add_action(
	'save_post',
	static function () {
		wp_cache_delete( 'view_pages', 'blik' );
	}
);

/**
 * Адрес по виду: blik_url( 'about' ), blik_url( 'direction-mes' ), blik_url( 'index#formats' ).
 * Вид «case» — первый опубликованный проект (или раздел «Проекты»).
 */
function blik_url( string $target ): string {
	[ $view, $anchor ] = array_pad( explode( '#', $target, 2 ), 2, null );
	$anchor            = null !== $anchor && '' !== $anchor ? '#' . $anchor : '';

	if ( 'index' === $view ) {
		return home_url( '/' ) . $anchor;
	}
	// решение по адресу записи: «case:<slug>»; не опубликовано — первое решение
	if ( str_starts_with( $view, 'case:' ) ) {
		$found = get_posts(
			array(
				'post_type'      => 'blik_case',
				'post_status'    => 'publish',
				'name'           => sanitize_title( substr( $view, 5 ) ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ( $found ? get_permalink( $found[0] ) : blik_url( 'case' ) ) . $anchor;
	}
	// запись журнала: «journal:<slug>»; не опубликована — страница «Журнал»
	if ( str_starts_with( $view, 'journal:' ) ) {
		$found = get_posts(
			array(
				'post_type'      => 'blik_journal',
				'post_status'    => 'publish',
				'name'           => sanitize_title( substr( $view, 8 ) ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ( $found ? get_permalink( $found[0] ) : blik_url( 'journal' ) ) . $anchor;
	}
	if ( 'case' === $view ) {
		$first = get_posts(
			array(
				'post_type'      => 'blik_case',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'fields'         => 'ids',
			)
		);
		return ( $first ? get_permalink( $first[0] ) : blik_url( 'cases' ) ) . $anchor;
	}
	$pages = blik_view_pages();
	if ( isset( $pages[ $view ] ) ) {
		return get_permalink( $pages[ $view ] ) . $anchor;
	}
	// страница ещё не создана — адрес по той же схеме, что создаёт wp blik setup
	$path = str_starts_with( $view, 'direction-' ) ? 'directions/' . substr( $view, 10 ) : $view;
	return home_url( '/' . $path . '/' ) . $anchor;
}

/** Раздел (data-page из site/) текущего вида — для подсветки пункта меню. */
function blik_current_section(): string {
	$entry = blik_manifest_entry( blik_current_view() );
	return (string) ( $entry['section'] ?? '' );
}

/** aria-current у ссылки на текущую страницу. */
function blik_aria_current( string $view ): void {
	if ( blik_current_view() === $view ) {
		echo ' aria-current="page"';
	}
}

/** aria-current у пункта меню текущего раздела (если ссылка $link_view уже отмечена как текущая страница — не повторяем). */
function blik_nav_current( string $section, string $link_view = '' ): void {
	if ( '' !== $link_view && blik_current_view() === $link_view ) {
		return;
	}
	if ( blik_current_section() === $section ) {
		echo ' aria-current="page"';
	}
}
