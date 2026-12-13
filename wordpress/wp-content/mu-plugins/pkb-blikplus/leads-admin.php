<?php
/**
 * Заявки в админке: число новых в меню, колонки и фильтр по статусу, смена статуса,
 * массовые действия, поиск, выгрузка CSV, карточка заявки и виджет в консоли.
 */

defined( 'ABSPATH' ) || exit;

/** Может ли пользователь разбирать заявки. */
function blik_leads_can_manage(): bool {
	$type = get_post_type_object( 'blik_lead' );
	return $type && current_user_can( $type->cap->edit_posts );
}

/** Пилюля статуса. */
function blik_lead_pill( string $status ): string {
	$labels = blik_lead_statuses();
	$status = isset( $labels[ $status ] ) ? $status : 'new';
	return '<span class="blik-pill blik-pill--' . esc_attr( $status ) . '">' . esc_html( $labels[ $status ] ) . '</span>';
}

/* ---------- Меню: число новых ---------- */

add_action(
	'admin_menu',
	static function () {
		global $menu, $submenu;
		$slug = 'edit.php?post_type=blik_lead';
		if ( isset( $submenu[ $slug ] ) ) {
			foreach ( $submenu[ $slug ] as $i => $item ) {
				if ( $slug === $item[2] ) {
					$submenu[ $slug ][ $i ][0] = 'Все заявки'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- подпись пункта меню.
				}
			}
		}
		$new = blik_leads_can_manage() ? blik_lead_counts()['new'] : 0;
		if ( ! $new ) {
			return;
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( isset( $item[2] ) && $slug === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod count-' . (int) $new . '"><span class="pending-count">' . (int) $new . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- счётчик новых заявок.
			}
		}
	},
	99
);

/* ---------- Список заявок ---------- */

add_filter(
	'manage_blik_lead_posts_columns',
	static function () {
		return array(
			'cb'          => '<input type="checkbox">',
			'blik_date'   => 'Дата',
			'blik_name'   => 'Имя',
			'blik_phone'  => 'Телефон',
			'blik_email'  => 'E‑mail',
			'blik_topic'  => 'Тема',
			'blik_page'   => 'Страница',
			'blik_status' => 'Статус',
		);
	}
);

add_filter(
	'manage_edit-blik_lead_sortable_columns',
	static function () {
		return array( 'blik_date' => array( 'date', true ) );
	}
);

add_filter(
	'list_table_primary_column',
	static function ( $column, $screen ) {
		return 'edit-blik_lead' === $screen ? 'blik_name' : $column;
	},
	10,
	2
);

add_action(
	'manage_blik_lead_posts_custom_column',
	static function ( $column, $post_id ) {
		$lead = blik_lead_get( (int) $post_id );
		switch ( $column ) {
			case 'blik_date':
				$ts = (int) $lead['date'];
				$day = wp_date( 'Y', $ts ) === wp_date( 'Y' ) ? 'j F' : 'j F Y';
				echo '<span class="blik-nowrap">' . esc_html( wp_date( $day, $ts ) ) . '</span><br><small class="blik-muted blik-nowrap">' . esc_html( wp_date( 'H:i', $ts ) );
				if ( time() - $ts < DAY_IN_SECONDS ) {
					echo ' · ' . esc_html( human_time_diff( $ts ) ) . ' назад';
				}
				echo '</small>';
				break;
			case 'blik_name':
				printf( '<a class="row-title" href="%s">%s</a>', esc_url( (string) get_edit_post_link( (int) $post_id ) ), esc_html( '' !== $lead['name'] ? $lead['name'] : 'Без имени' ) );
				if ( '' !== $lead['company'] ) {
					echo '<br><span class="blik-muted">' . esc_html( $lead['company'] ) . '</span>';
				}
				if ( '' !== $lead['message'] ) {
					echo '<p class="blik-excerpt">' . esc_html( blik_excerpt( $lead['message'], 110 ) ) . '</p>';
				}
				break;
			case 'blik_phone':
				if ( '' !== $lead['phone'] ) {
					printf( '<a class="blik-nowrap" href="tel:%s">%s</a>', esc_attr( $lead['phone'] ), esc_html( $lead['phone_human'] ) );
				}
				break;
			case 'blik_email':
				if ( '' !== $lead['email'] ) {
					printf( '<a href="mailto:%1$s">%2$s</a>', esc_attr( $lead['email'] ), esc_html( $lead['email'] ) );
				} else {
					echo '<span class="blik-muted">—</span>';
				}
				break;
			case 'blik_topic':
				echo esc_html( $lead['topic_name'] );
				if ( '' !== $lead['vacancy'] ) {
					echo '<br><small class="blik-muted">' . esc_html( $lead['vacancy'] ) . '</small>';
				}
				break;
			case 'blik_page':
				if ( '' !== $lead['page'] ) {
					printf( '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>', esc_url( home_url( $lead['page'] ) ), esc_html( urldecode( $lead['page'] ) ) );
				}
				if ( '' !== $lead['form'] ) {
					echo '<br><small class="blik-muted">' . esc_html( blik_lead_forms()[ $lead['form'] ] ?? $lead['form'] ) . '</small>';
				}
				break;
			case 'blik_status':
				echo blik_lead_pill( $lead['status'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- экранировано в blik_lead_pill().
				$note = (string) get_post_meta( (int) $post_id, 'note', true );
				if ( '' !== $note ) {
					echo '<p class="blik-excerpt" title="' . esc_attr( $note ) . '"><span class="dashicons dashicons-format-chat" aria-hidden="true" style="font-size:14px;width:14px;height:14px;vertical-align:-2px;margin-right:3px"></span>' . esc_html( blik_excerpt( $note, 60 ) ) . '</p>';
				}
				break;
		}
	},
	10,
	2
);

/** Подсветка новых заявок в списке. */
add_filter(
	'post_class',
	static function ( $classes, $class, $post_id ) {
		if ( is_admin() && 'blik_lead' === get_post_type( (int) $post_id ) ) {
			$classes[] = 'blik-lead-row--' . sanitize_html_class( (string) get_post_meta( (int) $post_id, 'status', true ) );
		}
		return $classes;
	},
	10,
	3
);

/** Ссылка на смену статуса (с nonce). */
function blik_lead_status_url( int $post_id, string $status ): string {
	return wp_nonce_url( admin_url( 'admin-post.php?action=blik_lead_status&post=' . $post_id . '&status=' . $status ), 'blik_lead_status_' . $post_id );
}

add_filter(
	'post_row_actions',
	static function ( $actions, $post ) {
		if ( 'blik_lead' !== $post->post_type ) {
			return $actions;
		}
		unset( $actions['inline hide-if-no-js'], $actions['view'], $actions['edit'] );
		if ( 'trash' === $post->post_status || ! current_user_can( 'edit_post', $post->ID ) ) {
			return $actions;
		}
		$status = (string) get_post_meta( $post->ID, 'status', true );
		$new    = array( 'blik_open' => '<a href="' . esc_url( (string) get_edit_post_link( $post->ID ) ) . '">Открыть</a>' );
		$labels = array(
			'work' => 'В работу',
			'done' => 'Готово',
			'new'  => 'Новая',
			'spam' => 'Спам',
		);
		if ( 'spam' === $status ) {
			$labels = array( 'new' => 'Не спам' );
		}
		foreach ( $labels as $to => $label ) {
			if ( $to !== $status ) {
				$new[ 'blik_' . $to ] = '<a href="' . esc_url( blik_lead_status_url( $post->ID, $to ) ) . '">' . esc_html( $label ) . '</a>';
			}
		}
		return $new + $actions;
	},
	10,
	2
);

add_action(
	'admin_post_blik_lead_status',
	static function () {
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		check_admin_referer( 'blik_lead_status_' . $post_id );
		if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( 'Недостаточно прав.', 403 );
		}
		$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
		if ( blik_lead_set_status( $post_id, $status ) ) {
			blik_flash( 'Статус заявки: <b>' . esc_html( blik_lead_statuses()[ $status ] ) . '</b>.' );
		}
		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url( 'edit.php?post_type=blik_lead' ) );
		exit;
	}
);

/* Фильтр по статусу */

/** Текущий фильтр списка по статусу (пусто — все, кроме спама). */
function blik_leads_current_status(): string {
	$status = isset( $_GET['blik_status'] ) ? sanitize_key( wp_unslash( $_GET['blik_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- фильтр списка.
	return isset( blik_lead_statuses()[ $status ] ) ? $status : '';
}

/** Условия выборки заявок по фильтрам списка. */
function blik_leads_query_args( string $status, bool $trash = false ): array {
	if ( $trash ) {
		return array();
	}
	return array(
		'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery -- фильтр по статусу заявки.
			'' !== $status
				? array(
					'key'   => 'status',
					'value' => $status,
				)
				: array(
					'key'     => 'status',
					'value'   => 'spam',
					'compare' => '!=',
				),
		),
	);
}

add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'blik_lead' !== $query->get( 'post_type' ) ) {
			return;
		}
		$trash = 'trash' === $query->get( 'post_status' );
		foreach ( blik_leads_query_args( blik_leads_current_status(), $trash ) as $key => $value ) {
			$query->set( $key, $value );
		}
		$query->set( 'blik_lead_search', 1 );
		if ( ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', 'date' );
			$query->set( 'order', 'DESC' );
		}
	}
);

/** Поиск по имени, телефону, почте, компании и тексту заявки. */
add_filter(
	'posts_search',
	static function ( $search, WP_Query $query ) {
		if ( ! $query->get( 'blik_lead_search' ) || '' === trim( (string) $query->get( 's' ) ) ) {
			return $search;
		}
		global $wpdb;
		$term    = trim( (string) $query->get( 's' ) );
		$like    = '%' . $wpdb->esc_like( $term ) . '%';
		$clauses = array(
			$wpdb->prepare( "{$wpdb->posts}.post_title LIKE %s", $like ),
			$wpdb->prepare( "EXISTS (SELECT 1 FROM {$wpdb->postmeta} blm WHERE blm.post_id = {$wpdb->posts}.ID AND blm.meta_key IN ('name','company','email','message','vacancy','note') AND blm.meta_value LIKE %s)", $like ),
		);
		$digits = preg_replace( '/\D+/', '', $term ) ?? '';
		if ( strlen( $digits ) >= 4 ) {
			if ( 11 === strlen( $digits ) && '8' === $digits[0] ) {
				$digits = '7' . substr( $digits, 1 );
			}
			$clauses[] = $wpdb->prepare( "EXISTS (SELECT 1 FROM {$wpdb->postmeta} blp WHERE blp.post_id = {$wpdb->posts}.ID AND blp.meta_key = 'phone' AND blp.meta_value LIKE %s)", '%' . $wpdb->esc_like( $digits ) . '%' );
		}
		return ' AND (' . implode( ' OR ', $clauses ) . ') ';
	},
	10,
	2
);

add_filter(
	'views_edit-blik_lead',
	static function ( $views ) {
		$counts  = blik_lead_counts();
		$current = blik_leads_current_status();
		$trash   = isset( $_GET['post_status'] ) && 'trash' === sanitize_key( wp_unslash( $_GET['post_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification -- фильтр списка.
		$base    = admin_url( 'edit.php?post_type=blik_lead' );
		$link    = static function ( string $url, string $label, int $count, bool $active ) {
			return sprintf( '<a href="%1$s"%2$s>%3$s <span class="count">(%4$d)</span></a>', esc_url( $url ), $active ? ' class="current" aria-current="page"' : '', esc_html( $label ), $count );
		};
		$out     = array(
			'all' => $link( $base, 'Все', $counts['new'] + $counts['work'] + $counts['done'], '' === $current && ! $trash ),
		);
		foreach ( array(
			'new'  => 'Новые',
			'work' => 'В работе',
			'done' => 'Готово',
			'spam' => 'Спам',
		) as $status => $label ) {
			$out[ $status ] = $link( add_query_arg( 'blik_status', $status, $base ), $label, $counts[ $status ], $current === $status && ! $trash );
		}
		if ( isset( $views['trash'] ) ) {
			$out['trash'] = $views['trash'];
		}
		return $out;
	}
);

/* Массовые действия */

add_filter(
	'bulk_actions-edit-blik_lead',
	static function ( $actions ) {
		unset( $actions['edit'] );
		return array(
			'blik_work' => 'Отметить: в работе',
			'blik_done' => 'Отметить: готово',
			'blik_new'  => 'Отметить: новая',
			'blik_spam' => 'Отметить: спам',
		) + $actions;
	}
);

add_filter(
	'handle_bulk_actions-edit-blik_lead',
	static function ( $redirect, $action, $ids ) {
		if ( ! str_starts_with( (string) $action, 'blik_' ) ) {
			return $redirect;
		}
		$status = substr( (string) $action, 5 );
		$done   = 0;
		foreach ( (array) $ids as $id ) {
			if ( current_user_can( 'edit_post', (int) $id ) && blik_lead_set_status( (int) $id, $status ) ) {
				++$done;
			}
		}
		if ( $done ) {
			blik_flash( sprintf( 'Статус «%s» — у %d %s.', esc_html( blik_lead_statuses()[ $status ] ?? $status ), $done, esc_html( blik_plural( $done, 'заявки', 'заявок', 'заявок' ) ) ) );
		}
		return $redirect;
	},
	10,
	3
);

/** Склонение: 1 заявка, 2 заявки, 5 заявок. */
function blik_plural( int $n, string $one, string $few, string $many ): string {
	$a = $n % 10;
	$b = $n % 100;
	if ( 1 === $a && 11 !== $b ) {
		return $one;
	}
	return ( $a >= 2 && $a <= 4 && ( $b < 12 || $b > 14 ) ) ? $few : $many;
}

/* Выгрузка CSV */

add_action(
	'manage_posts_extra_tablenav',
	static function ( $which ) {
		$screen = get_current_screen();
		if ( 'top' !== $which || ! $screen || 'edit-blik_lead' !== $screen->id ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification -- переносим текущие фильтры списка в ссылку выгрузки.
		$args = array(
			'action'      => 'blik_leads_csv',
			'blik_status' => blik_leads_current_status(),
			's'           => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
			'm'           => isset( $_GET['m'] ) ? absint( $_GET['m'] ) : '',
			'post_status' => isset( $_GET['post_status'] ) ? sanitize_key( wp_unslash( $_GET['post_status'] ) ) : '',
		);
		// phpcs:enable
		$url = wp_nonce_url( add_query_arg( array_filter( array_map( 'strval', $args ) ), admin_url( 'admin-post.php' ) ), 'blik_leads_csv' );
		echo '<div class="alignleft actions"><a class="button blik-csv" href="' . esc_url( $url ) . '"><span class="dashicons dashicons-download" aria-hidden="true"></span> Скачать CSV</a></div>';
	}
);

/** Ячейка CSV без формул (защита от CSV-инъекций в Excel). */
function blik_csv_cell( string $value ): string {
	$value = str_replace( array( "\r\n", "\r" ), "\n", $value );
	return ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@', "\t" ), true ) ) ? "'" . $value : $value;
}

add_action(
	'admin_post_blik_leads_csv',
	static function () {
		if ( ! blik_leads_can_manage() ) {
			wp_die( 'Недостаточно прав.', 403 );
		}
		check_admin_referer( 'blik_leads_csv' );

		$status = blik_leads_current_status();
		$trash  = isset( $_GET['post_status'] ) && 'trash' === sanitize_key( wp_unslash( $_GET['post_status'] ) );
		$args   = array(
			'post_type'        => 'blik_lead',
			'post_status'      => $trash ? 'trash' : 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'orderby'          => 'date',
			'order'            => 'DESC',
			'no_found_rows'    => true,
			'blik_lead_search' => 1,
			's'                => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
			'm'                => isset( $_GET['m'] ) ? absint( $_GET['m'] ) : 0,
		) + blik_leads_query_args( $status, $trash );
		$ids    = ( new WP_Query( $args ) )->posts;

		$name = 'zayavki-' . ( '' !== $status ? $status . '-' : '' ) . wp_date( 'Y-m-d' ) . '.csv';
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $name . '"' );
		header( 'X-Content-Type-Options: nosniff' );

		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- поток ответа.
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- BOM: Excel откроет кириллицу.
		fputcsv( $out, array( 'Дата', 'Статус', 'Имя', 'Компания', 'Телефон', 'E-mail', 'Тема', 'Вакансия', 'Сообщение', 'Страница', 'Форма', 'Комментарий менеджера' ), ';', '"', '', "\r\n" );
		foreach ( array_chunk( $ids, 200 ) as $chunk ) {
			update_meta_cache( 'post', $chunk );
			foreach ( $chunk as $id ) {
				$l = blik_lead_get( (int) $id );
				fputcsv(
					$out,
					array(
						wp_date( 'd.m.Y H:i', (int) $l['date'] ),
						blik_lead_statuses()[ $l['status'] ],
						blik_csv_cell( $l['name'] ),
						blik_csv_cell( $l['company'] ),
						$l['phone_human'], // формат задаём сами — безопасен
						blik_csv_cell( $l['email'] ),
						$l['topic_name'],
						blik_csv_cell( $l['vacancy'] ),
						blik_csv_cell( $l['message'] ),
						'' !== $l['page'] ? home_url( $l['page'] ) : '',
						blik_lead_forms()[ $l['form'] ] ?? $l['form'],
						blik_csv_cell( $l['note'] ),
					),
					';',
					'"',
					'',
					"\r\n"
				);
			}
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

/* ---------- Карточка заявки ---------- */

add_action(
	'add_meta_boxes_blik_lead',
	static function ( $post ) {
		remove_meta_box( 'submitdiv', 'blik_lead', 'side' );
		remove_meta_box( 'slugdiv', 'blik_lead', 'normal' );
		add_meta_box( 'blik_lead_details', 'Заявка', 'blik_lead_box_details', 'blik_lead', 'normal', 'high' );
		add_meta_box( 'blik_lead_status', 'Статус и комментарий', 'blik_lead_box_status', 'blik_lead', 'side', 'high' );
		add_meta_box( 'blik_lead_log', 'Уведомления', 'blik_lead_box_log', 'blik_lead', 'normal', 'low' );
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		$screen = get_current_screen();
		if ( $screen && 'blik_lead' === $screen->post_type ) {
			blik_admin_assets();
		}
	}
);

/** Блок «Заявка»: все данные только для чтения. */
function blik_lead_box_details( WP_Post $post ): void {
	$l   = blik_lead_get( $post->ID );
	$ts  = (int) $l['date'];
	$dl  = array();
	$dl['Тема'] = esc_html( $l['topic_name'] );
	if ( '' !== $l['vacancy'] ) {
		$dl['Вакансия'] = esc_html( $l['vacancy'] );
	}
	$dl['Получена'] = esc_html( wp_date( 'j F Y, H:i', $ts ) ) . ' <span class="blik-muted">(' . esc_html( human_time_diff( $ts ) ) . ' назад)</span>';
	if ( '' !== $l['page'] ) {
		$dl['Страница'] = '<a href="' . esc_url( home_url( $l['page'] ) ) . '" target="_blank" rel="noopener">' . esc_html( urldecode( $l['page'] ) ) . '</a>';
	}
	if ( '' !== $l['form'] ) {
		$dl['Форма'] = esc_html( blik_lead_forms()[ $l['form'] ] ?? $l['form'] );
	}
	if ( '' !== $l['ua'] ) {
		$dl['Браузер'] = '<span class="blik-muted blik-small">' . esc_html( $l['ua'] ) . '</span>';
	}
	?>
	<div class="blik-lead">
		<div class="blik-lead__head">
			<div>
				<h2 class="blik-lead__name"><?php echo esc_html( '' !== $l['name'] ? $l['name'] : 'Без имени' ); ?></h2>
				<?php if ( '' !== $l['company'] ) : ?>
					<p class="blik-lead__company"><?php echo esc_html( $l['company'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php echo blik_lead_pill( $l['status'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="blik-lead__contacts">
			<?php if ( '' !== $l['phone'] ) : ?>
				<a class="blik-contact" href="tel:<?php echo esc_attr( $l['phone'] ); ?>"><span class="dashicons dashicons-phone" aria-hidden="true"></span><span><small>Телефон</small><?php echo esc_html( $l['phone_human'] ); ?></span></a>
			<?php endif; ?>
			<?php if ( '' !== $l['email'] ) : ?>
				<a class="blik-contact" href="mailto:<?php echo esc_attr( $l['email'] ); ?>?subject=<?php echo rawurlencode( 'Ваша заявка на сайте ' . blik_brand() ); ?>"><span class="dashicons dashicons-email" aria-hidden="true"></span><span><small>Почта</small><?php echo esc_html( $l['email'] ); ?></span></a>
			<?php endif; ?>
		</div>
		<div class="blik-lead__message">
			<h3>Сообщение</h3>
			<?php if ( '' !== $l['message'] ) : ?>
				<p><?php echo nl2br( esc_html( $l['message'] ) ); ?></p>
			<?php else : ?>
				<p class="blik-muted">Клиент не написал сообщение.</p>
			<?php endif; ?>
		</div>
		<dl class="blik-dl blik-lead__dl">
			<?php foreach ( $dl as $label => $html ) : ?>
				<dt><?php echo esc_html( $label ); ?></dt><dd><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- собрано с экранированием выше. ?></dd>
			<?php endforeach; ?>
		</dl>
	</div>
	<?php
}

/** Блок «Статус и комментарий». Открытие новой заявки статус не меняет. */
function blik_lead_box_status( WP_Post $post ): void {
	$status = blik_lead_get( $post->ID )['status'];
	wp_nonce_field( 'blik_lead_save_' . $post->ID, 'blik_lead_nonce' );
	echo '<input type="hidden" name="post_status" value="' . esc_attr( 'trash' === $post->post_status ? 'trash' : 'publish' ) . '">';
	echo '<fieldset class="blik-status-pick"><legend class="blik-sr">Статус</legend>';
	foreach ( blik_lead_statuses() as $key => $label ) {
		printf(
			'<label class="blik-status-pick__item blik-status-pick__item--%1$s"><input type="radio" name="blik_status" value="%1$s"%2$s><span>%3$s</span></label>',
			esc_attr( $key ),
			checked( $status, $key, false ),
			esc_html( $label )
		);
	}
	echo '</fieldset>';
	if ( 'new' === $status ) {
		echo '<p class="blik-small blik-muted">Заявка остаётся «новой», пока вы не смените статус.</p>';
	}
	echo '<label class="blik-label" for="blik-note">Комментарий менеджера</label>';
	echo '<textarea id="blik-note" name="blik_note" rows="5" class="widefat" placeholder="Например: перезвонили, ждём ТЗ до пятницы">' . esc_textarea( (string) get_post_meta( $post->ID, 'note', true ) ) . '</textarea>';
	echo '<div class="blik-status-actions">';
	if ( current_user_can( 'delete_post', $post->ID ) && 'trash' !== $post->post_status ) {
		echo '<a class="submitdelete" href="' . esc_url( (string) get_delete_post_link( $post->ID ) ) . '">В корзину</a>';
	}
	echo '<button type="submit" name="save" class="button button-primary button-large">Сохранить</button>';
	echo '</div>';
}

/** Блок «Уведомления»: журнал отправки и повторная отправка. */
function blik_lead_box_log( WP_Post $post ): void {
	$log      = get_post_meta( $post->ID, 'notify_log', true );
	$log      = is_array( $log ) ? $log : array();
	$channels = blik_notify_channels();
	if ( ! $log ) {
		$status = (string) get_post_meta( $post->ID, 'status', true );
		echo '<p class="blik-muted">' . esc_html( 'spam' === $status ? 'Заявка похожа на спам — уведомления о ней не отправлялись.' : 'Уведомлений не было.' ) . '</p>';
	} else {
		echo '<table class="widefat striped blik-log"><thead><tr><th>Когда</th><th>Куда</th><th>Результат</th></tr></thead><tbody>';
		foreach ( array_reverse( $log ) as $row ) {
			$ok = ! empty( $row['ok'] );
			printf(
				'<tr><td class="blik-nowrap">%1$s</td><td>%2$s</td><td><span class="blik-log__state blik-log__state--%3$s">%4$s</span> %5$s</td></tr>',
				esc_html( wp_date( 'j M, H:i:s', (int) ( $row['t'] ?? 0 ) ) ),
				esc_html( $channels[ $row['channel'] ?? '' ] ?? (string) ( $row['channel'] ?? '' ) ),
				$ok ? 'ok' : 'fail',
				$ok ? 'Отправлено' : 'Ошибка',
				esc_html( (string) ( $row['message'] ?? '' ) )
			);
		}
		echo '</tbody></table>';
	}
	if ( current_user_can( 'edit_post', $post->ID ) ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=blik_lead_resend&post=' . $post->ID ), 'blik_lead_resend_' . $post->ID );
		echo '<p><a class="button" href="' . esc_url( $url ) . '">Отправить уведомления ещё раз</a></p>';
	}
}

add_action(
	'save_post_blik_lead',
	static function ( $post_id ) {
		if ( ! isset( $_POST['blik_lead_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_lead_nonce'] ) ), 'blik_lead_save_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( isset( $_POST['blik_status'] ) ) {
			blik_lead_set_status( (int) $post_id, sanitize_key( wp_unslash( $_POST['blik_status'] ) ) );
		}
		if ( isset( $_POST['blik_note'] ) ) {
			$note = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['blik_note'] ) ), 0, 5000 );
			if ( '' === $note ) {
				delete_post_meta( (int) $post_id, 'note' );
			} else {
				update_post_meta( (int) $post_id, 'note', wp_slash( $note ) );
			}
		}
	}
);

add_filter(
	'post_updated_messages',
	static function ( $messages ) {
		$messages['blik_lead'] = array_fill( 0, 11, '' );

		$messages['blik_lead'][1] = 'Заявка сохранена.';
		$messages['blik_lead'][4] = 'Заявка сохранена.';
		return $messages;
	}
);

add_action(
	'admin_post_blik_lead_resend',
	static function () {
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		check_admin_referer( 'blik_lead_resend_' . $post_id );
		if ( ! $post_id || 'blik_lead' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( 'Недостаточно прав.', 403 );
		}
		blik_lead_notify( $post_id );
		blik_flash( 'Уведомления отправлены ещё раз — результат в журнале ниже.' );
		wp_safe_redirect( blik_lead_admin_url( $post_id ) );
		exit;
	}
);

/* ---------- Виджет «Новые заявки» ---------- */

add_action(
	'wp_dashboard_setup',
	static function () {
		if ( blik_leads_can_manage() ) {
			wp_add_dashboard_widget( 'blik_leads', 'Новые заявки', 'blik_leads_widget', null, null, 'side', 'high' );
		}
	}
);

/** Последние 5 новых заявок. */
function blik_leads_widget(): void {
	$ids = get_posts(
		array(
			'post_type'      => 'blik_lead',
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'fields'         => 'ids',
			'meta_key'       => 'status', // phpcs:ignore WordPress.DB.SlowDBQuery -- пять записей.
			'meta_value'     => 'new', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$new = blik_lead_counts()['new'];
	if ( ! $ids ) {
		echo '<p class="blik-empty"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> Новых заявок нет — все разобраны.</p>';
	} else {
		echo '<ul class="blik-widget-leads">';
		foreach ( $ids as $id ) {
			$l = blik_lead_get( (int) $id );
			printf(
				'<li><a href="%1$s"><b>%2$s</b><span>%3$s</span></a><span class="blik-widget-leads__meta">%4$s<br>%5$s назад</span></li>',
				esc_url( blik_lead_admin_url( (int) $id ) ),
				esc_html( '' !== $l['name'] ? $l['name'] : 'Без имени' ),
				esc_html( $l['topic_label'] . ( '' !== $l['company'] ? ' · ' . $l['company'] : '' ) ),
				esc_html( $l['phone_human'] ),
				esc_html( human_time_diff( (int) $l['date'] ) )
			);
		}
		echo '</ul>';
	}
	printf(
		'<p class="blik-widget-foot"><a href="%1$s">%2$s →</a></p>',
		esc_url( admin_url( 'edit.php?post_type=blik_lead' . ( $new ? '&blik_status=new' : '' ) ) ),
		esc_html( $new ? sprintf( 'Все новые (%d)', $new ) : 'Все заявки' )
	);
}
