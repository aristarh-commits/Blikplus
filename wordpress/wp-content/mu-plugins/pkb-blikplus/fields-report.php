<?php
/**
 * «ПКБ БЛИК+ → Что заполнить»: все поля, где ещё стоит заглушка (<span class="ph"> в тексте поля
 * или в вёрстке вокруг него, см. blik_fe_layout_ph()), по страницам, проектам и общим блокам —
 * со ссылками на редактирование.
 * Плюс колонка «Заглушек» в списке страниц и число в меню.
 */

defined( 'ABSPATH' ) || exit;

/** Страницы с видом: [ view => [ WP_Post, … ] ], без корзины. */
function blik_todo_view_pages(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => -1,
			'meta_key'       => '_blik_view', // phpcs:ignore WordPress.DB.SlowDBQuery -- десятки страниц.
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		)
	);
	$map   = array();
	foreach ( $posts as $post ) {
		$view = blik_fe_post_view( $post );
		if ( '' !== $view ) {
			$map[ $view ][] = $post;
		}
	}
	return $map;
}

/** Поля вида с заглушкой: [ [ key, section, label, value, hints ], … ]. */
function blik_todo_items( string $view, array $overrides, ?WP_Post $post = null ): array {
	$schema = blik_fe_schema( $view );
	$items  = array();
	if ( ! $schema ) {
		return $items;
	}
	foreach ( blik_fe_flat( $schema ) as $key => $field ) {
		$value = blik_fe_value( $field, $overrides, $post );
		$hints = blik_fe_ph_hints( $view, $field, $value, blik_fe_field_default( $field, $post ) );
		if ( $hints ) {
			$items[] = array(
				'key'     => $key,
				'section' => (string) $field['section_label'],
				'label'   => (string) ( $field['label'] ?? '' ),
				'value'   => $value,
				'hints'   => $hints,
			);
		}
	}
	return $items;
}

/** Заглушки в карточке решения (заказчик, описание). */
function blik_todo_case_card_items( WP_Post $post ): array {
	$meta  = blik_case_meta( $post->ID );
	$items = array();
	foreach ( array(
		'client'  => 'Заказчик',
		'summary' => 'Коротко о решении',
	) as $key => $label ) {
		$value = (string) $meta[ $key ];
		if ( blik_has_placeholder( $value ) ) {
			$items[] = array(
				'key'     => 'blik-case-' . $key,
				'anchor'  => 'blik-f-blik-case-' . $key,
				'section' => 'Карточка решения',
				'label'   => $label,
				'value'   => $value,
				'hints'   => blik_placeholder_hints( $value ),
			);
		}
	}
	return $items;
}

/** Правки полей записи. */
function blik_todo_post_overrides( int $post_id ): array {
	$o = get_post_meta( $post_id, '_blik_fields', true );
	return is_array( $o ) ? $o : array();
}

/** Число заглушек у страницы или проекта (для колонок). */
function blik_todo_count_post( int $post_id ): int {
	static $cache = array();
	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}
	$post = get_post( $post_id );
	$view = $post ? blik_fe_post_view( $post ) : '';
	$n    = 0;
	if ( '' !== $view ) {
		$n = count( blik_todo_items( $view, blik_todo_post_overrides( $post_id ), $post ) );
		if ( 'blik_case' === $post->post_type ) {
			$n += count( blik_todo_case_card_items( $post ) );
		}
	}
	return $cache[ $post_id ] = $n; // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments
}

/** Полный отчёт: группы с полями-заглушками. */
function blik_todo_collect(): array {
	$groups = array();
	if ( ! blik_fe_theme_ready() ) {
		return $groups;
	}
	$pages = blik_todo_view_pages();
	$views = function_exists( 'blik_views' ) ? (array) blik_views() : array_keys( $pages );
	$views = array_values( array_unique( array_map( 'strval', array_is_list( $views ) ? $views : array_keys( $views ) ) ) );

	foreach ( $views as $view ) {
		if ( in_array( $view, array( 'case', '404', '_global' ), true ) ) {
			continue;
		}
		foreach ( $pages[ $view ] ?? array() as $post ) {
			$items = blik_todo_items( $view, blik_todo_post_overrides( $post->ID ), $post );
			if ( $items ) {
				$groups[] = array(
					'title' => get_the_title( $post ),
					'kind'  => 'Страница',
					'edit'  => (string) get_edit_post_link( $post->ID, 'raw' ),
					'view'  => 'publish' === $post->post_status ? (string) get_permalink( $post ) : '',
					'items' => $items,
				);
			}
		}
	}

	$cases = get_posts(
		array(
			'post_type'      => 'blik_case',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
	foreach ( $cases as $post ) {
		$items = array_merge( blik_todo_case_card_items( $post ), blik_todo_items( 'case', blik_todo_post_overrides( $post->ID ), $post ) );
		if ( $items ) {
			$groups[] = array(
				'title' => get_the_title( $post ),
				'kind'  => 'Решение',
				'edit'  => (string) get_edit_post_link( $post->ID, 'raw' ),
				'view'  => 'publish' === $post->post_status ? (string) get_permalink( $post ) : '',
				'items' => $items,
			);
		}
	}

	foreach ( blik_globals_tabs() as $view => $info ) {
		$saved = get_option( $info[1], array() );
		$items = blik_todo_items( $view, is_array( $saved ) ? $saved : array() );
		if ( $items ) {
			$groups[] = array(
				'title' => $info[0],
				'kind'  => 'Общие блоки',
				'edit'  => admin_url( 'admin.php?page=blik-globals&tab=' . rawurlencode( $view ) ),
				'view'  => '_global' === $view ? home_url( '/' ) : '',
				'items' => $items,
			);
		}
	}
	return $groups;
}

/** Всего заглушек (кешируется до ближайшего сохранения). */
function blik_todo_total(): int {
	$total = get_transient( 'blik_todo_total' );
	if ( false === $total ) {
		$total = 0;
		foreach ( blik_todo_collect() as $group ) {
			$total += count( $group['items'] );
		}
		set_transient( 'blik_todo_total', $total, 12 * HOUR_IN_SECONDS );
	}
	return (int) $total;
}

/** Сбросить счётчик при изменениях. */
function blik_todo_flush(): void {
	delete_transient( 'blik_todo_total' );
}
add_action(
	'save_post',
	static function ( $post_id, $post ) {
		if ( in_array( $post->post_type, array( 'page', 'blik_case' ), true ) ) {
			blik_todo_flush();
		}
	},
	99,
	2
);
foreach ( array( 'deleted_post', 'trashed_post', 'untrashed_post', 'switch_theme' ) as $blik_hook ) {
	add_action( $blik_hook, 'blik_todo_flush' );
}
foreach ( array( 'blik_fields__global', 'blik_fields_404' ) as $blik_option ) {
	add_action( 'add_option_' . $blik_option, 'blik_todo_flush' );
	add_action( 'update_option_' . $blik_option, 'blik_todo_flush' );
	add_action( 'delete_option_' . $blik_option, 'blik_todo_flush' );
}
unset( $blik_hook, $blik_option );

/** Число заглушек у пункта меню «Что заполнить». */
add_action(
	'admin_menu',
	static function () {
		global $submenu;
		if ( empty( $submenu['blik-globals'] ) || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		$n = blik_todo_total();
		if ( ! $n ) {
			return;
		}
		foreach ( $submenu['blik-globals'] as $i => $item ) {
			if ( 'blik-todo' === $item[2] ) {
				$submenu['blik-globals'][ $i ][0] .= ' <span class="awaiting-mod blik-menu-count"><span>' . (int) $n . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- счётчик в меню.
			}
		}
	},
	100
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( str_contains( $hook, 'blik-todo' ) ) {
			blik_fe_enqueue();
		}
	}
);

/** Страница «Что заполнить». */
function blik_todo_page(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'Недостаточно прав.', 403 );
	}
	echo '<div class="wrap blik-wrap">';
	blik_page_header( 'Что заполнить', 'Поля, где осталась заглушка из макета: срок, цифра, название, адрес. Замените их настоящими данными перед запуском — пунктирная рамка на сайте исчезнет.' );

	if ( ! blik_fe_theme_ready() ) {
		echo '<div class="blik-callout blik-callout--warn"><p><b>Тема ПКБ БЛИК+ не включена</b> — проверить тексты нельзя.</p></div></div>';
		return;
	}

	$groups = blik_todo_collect();
	$total  = 0;
	foreach ( $groups as $group ) {
		$total += count( $group['items'] );
	}
	set_transient( 'blik_todo_total', $total, 12 * HOUR_IN_SECONDS );

	if ( ! $total ) {
		echo '<div class="blik-done"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span><div><h2>Все заглушки заполнены</h2><p>На сайте не осталось пометок «нужны данные».</p></div></div></div>';
		return;
	}

	$pages = count( $groups );
	echo '<div class="blik-todo-sum"><b>' . (int) $total . '</b><span>' . esc_html( blik_plural( $total, 'заглушка', 'заглушки', 'заглушек' ) ) . ' на ' . (int) $pages . ' ' . esc_html( blik_plural( $pages, 'странице', 'страницах', 'страницах' ) ) . '</span></div>';

	echo '<nav class="blik-todo-toc" aria-label="Страницы">';
	foreach ( $groups as $i => $group ) {
		printf( '<a href="#blik-todo-%1$d">%2$s <span class="blik-count">%3$d</span></a>', (int) $i, esc_html( $group['title'] ), count( $group['items'] ) );
	}
	echo '</nav>';

	foreach ( $groups as $i => $group ) {
		$n = count( $group['items'] );
		echo '<section class="blik-card blik-todo" id="blik-todo-' . (int) $i . '">';
		echo '<header class="blik-todo__head"><div><span class="blik-todo__kind">' . esc_html( $group['kind'] ) . '</span><h2>' . esc_html( $group['title'] ) . ' <span class="blik-count">' . (int) $n . '</span></h2></div><div class="blik-todo__actions">';
		if ( '' !== $group['view'] ) {
			echo '<a class="button" href="' . esc_url( $group['view'] ) . '" target="_blank" rel="noopener">На сайте ↗</a>';
		}
		echo '<a class="button button-primary" href="' . esc_url( $group['edit'] . '#blik-only-ph' ) . '">Заполнить</a></div></header>';
		echo '<ol class="blik-todo__list">';
		foreach ( $group['items'] as $item ) {
			$anchor = $item['anchor'] ?? 'blik-f-' . $item['key'];
			echo '<li class="blik-todo__item">';
			echo '<div class="blik-todo__where"><span>' . esc_html( blik_excerpt( $item['section'], 60 ) ) . '</span> › <b>' . esc_html( $item['label'] ) . '</b></div>';
			// заглушка из вёрстки (вокруг поля) — показываем рамкой весь текст
			$shown = blik_has_placeholder( $item['value'] ) ? $item['value'] : '<span class="ph">' . $item['value'] . '</span>';
			echo '<div class="blik-todo__value">' . blik_kses( $shown ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- очищено blik_kses().
			if ( $item['hints'] ) {
				echo '<ul class="blik-todo__hints">';
				foreach ( $item['hints'] as $hint ) {
					echo '<li><span class="dashicons dashicons-flag" aria-hidden="true"></span>' . esc_html( $hint ) . '</li>';
				}
				echo '</ul>';
			}
			echo '<a class="blik-todo__go" href="' . esc_url( $group['edit'] . '#' . $anchor ) . '">Заполнить →</a>';
			echo '</li>';
		}
		echo '</ol></section>';
	}
	echo '</div>';
}

/* ---------- Колонка «Заглушек» в списке страниц ---------- */

add_filter(
	'manage_page_posts_columns',
	static function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['blik_ph'] = 'Заглушек';
			}
		}
		return $out;
	}
);

add_action(
	'manage_page_posts_custom_column',
	static function ( $column, $post_id ) {
		if ( 'blik_ph' !== $column ) {
			return;
		}
		if ( '' === blik_fe_post_view( (int) $post_id ) ) {
			echo '<span class="blik-muted" title="Обычная страница без текстов из макета">—</span>';
			return;
		}
		$n = blik_todo_count_post( (int) $post_id );
		echo $n
			? '<a class="blik-ph-count" href="' . esc_url( (string) get_edit_post_link( (int) $post_id ) ) . '#blik-only-ph" title="Открыть и заполнить">' . (int) $n . '</a>'
			: '<span class="blik-ok" title="Все поля заполнены">✓</span>';
	},
	10,
	2
);

/** Подсказка над списком страниц. */
add_action(
	'admin_notices',
	static function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-page' !== $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info blik-notice blik-notice--soft"><p><b>Как поменять текст на странице:</b> откройте страницу и правьте блок «Тексты страницы». Шапку, подвал и форму заявки — в <a href="' . esc_url( admin_url( 'admin.php?page=blik-globals' ) ) . '">«Общих блоках»</a>. Колонка «Заглушек» показывает, сколько данных ещё нужно вписать.</p></div>';
	}
);
