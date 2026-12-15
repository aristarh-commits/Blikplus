<?php
/**
 * Решения (записи blik_case): данные карточки и ссылки на направления — для частей parts/dyn/case-*.php и cases-*.php.
 * Мета _blik_case: group, summary (HTML), tags, cover, seed, client (HTML), featured, badge — ARCHITECTURE.md §4.3.
 */
defined( 'ABSPATH' ) || exit;

/** Группы направлений: из плагина или запасной список. */
function blik_case_groups(): array {
	return function_exists( 'blik_groups' ) ? blik_groups() : array(
		'g1' => 'Устройства и производство',
		'g2' => 'Бизнес и разработка',
		'g3' => 'Данные и ИИ',
		'g4' => 'Инфраструктура и защита',
	);
}

/** Тип обложки → группа (как window.BlikCover.TYPES в case.js). */
function blik_case_cover_groups(): array {
	if ( function_exists( 'blik_cover_types' ) ) {
		return array_map( static fn( $info ) => $info['g'], blik_cover_types() );
	}
	return array(
		'electronics'           => 'g1',
		'industrial-automation' => 'g1',
		'mes'                   => 'g1',
		'consulting'            => 'g2',
		'business-apps'         => 'g2',
		'custom-development'    => 'g2',
		'analytics'             => 'g3',
		'ai'                    => 'g3',
		'infrastructure'        => 'g4',
		'security'              => 'g4',
	);
}

/** HTML из меты: очищенный. */
function blik_case_html( $html ): string {
	$html = is_scalar( $html ) ? (string) $html : '';
	return function_exists( 'blik_kses' ) ? blik_kses( $html ) : wp_kses_post( $html );
}

/**
 * Данные карточки решения с умолчаниями: группа — по обложке, обложка — по группе, зерно — адрес записи.
 *
 * @return array{group:string,group_name:string,cover:string,seed:string,featured:bool,badge:string,summary:string,client:string,tags:string[],title:string}
 */
function blik_case_card( WP_Post $post ): array {
	$m      = get_post_meta( $post->ID, '_blik_case', true );
	$m      = is_array( $m ) ? $m : array();
	$groups = blik_case_groups();
	$covers = blik_case_cover_groups();
	$def    = array(
		'g1' => 'mes',
		'g2' => 'business-apps',
		'g3' => 'analytics',
		'g4' => 'infrastructure',
	);

	$cover = isset( $m['cover'] ) && is_string( $m['cover'] ) ? $m['cover'] : '';
	$group = isset( $m['group'] ) && is_string( $m['group'] ) ? $m['group'] : '';
	if ( ! isset( $groups[ $group ] ) ) {
		$group = $covers[ $cover ] ?? 'g1'; // группа не задана — по обложке
	}
	if ( ! isset( $covers[ $cover ] ) ) {
		$cover = $def[ $group ] ?? 'mes';
	}
	$seed = isset( $m['seed'] ) && is_scalar( $m['seed'] ) && '' !== trim( (string) $m['seed'] ) ? trim( (string) $m['seed'] ) : ( $post->post_name ? $post->post_name : (string) $post->ID );
	$tags = $m['tags'] ?? array();
	if ( is_string( $tags ) ) {
		$tags = preg_split( '/\R|,/u', $tags );
	}
	$tags = array_values( array_filter( array_map( static fn( $t ) => is_scalar( $t ) ? trim( (string) $t ) : '', (array) $tags ), 'strlen' ) );

	return array(
		'group'      => $group,
		'group_name' => $groups[ $group ],
		'cover'      => $cover,
		'seed'       => $seed,
		'featured'   => ! empty( $m['featured'] ),
		'badge'      => isset( $m['badge'] ) && is_scalar( $m['badge'] ) ? trim( (string) $m['badge'] ) : '',
		'summary'    => blik_case_html( $m['summary'] ?? '' ),
		'client'     => blik_case_html( $m['client'] ?? '' ),
		'tags'       => $tags,
		// заголовок без тегов; сущности вроде &nbsp; остаются как есть (не кодируются второй раз)
		'title'      => wp_kses( get_the_title( $post ), array() ),
	);
}

/** Опубликованные решения по порядку: menu_order, затем новые выше. */
function blik_case_posts(): array {
	return get_posts(
		array(
			'post_type'   => 'blik_case',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
}

/**
 * Теги решения → ссылки на страницы направлений (известные названия), остальные — текстом.
 * Одно направление — одна ссылка.
 */
function blik_case_dir_links( array $tags ): string {
	$map  = array(
		'mes'                         => 'mes',
		'производственные системы'    => 'mes',
		'промышленная автоматизация'  => 'industrial-automation',
		'асу тп'                      => 'industrial-automation',
		'erp и 1с'                    => 'business-apps',
		'1с'                          => 'business-apps',
		'бизнес-приложения'           => 'business-apps',
		'электроника'                 => 'electronics',
		'встроенное по'               => 'electronics',
		'аналитика'                   => 'analytics',
		'данные'                      => 'analytics',
		'искусственный интеллект'     => 'ai',
		'ии'                          => 'ai',
		'заказная разработка'         => 'custom-development',
		'мобильное приложение'        => 'custom-development',
		'it-инфраструктура'           => 'infrastructure',
		'ит-инфраструктура'           => 'infrastructure',
		'мониторинг'                  => 'infrastructure',
		'информационная безопасность' => 'security',
		'безопасность'                => 'security',
		'консалтинг'                  => 'consulting',
		'ит-консалтинг'               => 'consulting',
	);
	$out  = array();
	$seen = array();
	foreach ( $tags as $tag ) {
		$key = mb_strtolower( str_replace( array( "\u{00A0}", "\u{2011}", "\u{2010}" ), array( ' ', '-', '-' ), $tag ) );
		$dir = $map[ $key ] ?? '';
		if ( '' !== $dir ) {
			if ( isset( $seen[ $dir ] ) ) {
				continue;
			}
			$seen[ $dir ] = true;
			$out[]        = '<a href="' . esc_url( blik_url( 'direction-' . $dir ) ) . '">' . esc_html( $tag ) . '</a>';
		} else {
			$out[] = esc_html( $tag );
		}
	}
	return implode( ', ', $out );
}

/** Цвет луча страницы решения: номер группы 1…4 (body style="--beam: var(--cN)"). */
function blik_case_beam(): string {
	$post = get_queried_object();
	return $post instanceof WP_Post && 'blik_case' === $post->post_type ? substr( blik_case_card( $post )['group'], 1 ) : '1';
}
