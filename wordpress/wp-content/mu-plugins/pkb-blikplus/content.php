<?php
/**
 * Решения (blik_case, адрес /cases/<slug>/) и вакансии (blik_vacancy, без своих страниц):
 * типы записей, блоки «Карточка решения» и «Вакансия», колонки и порядок в списках.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'blik_case',
			array(
				'labels'              => array(
					'name'                  => 'Решения',
					'singular_name'         => 'Решение',
					'menu_name'             => 'Решения',
					'all_items'             => 'Все решения',
					'add_new'               => 'Добавить решение',
					'add_new_item'          => 'Новое решение',
					'edit_item'             => 'Решение',
					'new_item'              => 'Новое решение',
					'view_item'             => 'Открыть на сайте',
					'view_items'            => 'Смотреть решения',
					'search_items'          => 'Найти решение',
					'not_found'             => 'Решений пока нет',
					'not_found_in_trash'    => 'В корзине решений нет',
					'item_published'        => 'Решение опубликовано.',
					'item_updated'          => 'Решение сохранено.',
					'item_reverted_to_draft' => 'Решение снято с публикации.',
					'attributes'            => 'Порядок',
				),
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => false,
				'has_archive'         => false,
				'hierarchical'        => false,
				'rewrite'             => array(
					'slug'       => 'cases',
					'with_front' => false,
				),
				'menu_position'       => 21,
				'menu_icon'           => 'dashicons-portfolio',
				'supports'            => array( 'title', 'page-attributes' ),
			)
		);

		register_post_type(
			'blik_vacancy',
			array(
				'labels'              => array(
					'name'               => 'Вакансии',
					'singular_name'      => 'Вакансия',
					'menu_name'          => 'Вакансии',
					'all_items'          => 'Все вакансии',
					'add_new'            => 'Добавить вакансию',
					'add_new_item'       => 'Новая вакансия',
					'edit_item'          => 'Вакансия',
					'new_item'           => 'Новая вакансия',
					'search_items'       => 'Найти вакансию',
					'not_found'          => 'Вакансий пока нет',
					'not_found_in_trash' => 'В корзине вакансий нет',
					'item_published'     => 'Вакансия опубликована.',
					'item_updated'       => 'Вакансия сохранена.',
					'attributes'         => 'Порядок',
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_position'       => 22,
				'menu_icon'           => 'dashicons-id-alt',
				'supports'            => array( 'title', 'page-attributes' ),
			)
		);
	}
);

/** Карточка решения (мета _blik_case) с умолчаниями. */
function blik_case_meta( int $post_id ): array {
	$meta = get_post_meta( $post_id, '_blik_case', true );
	return array_merge(
		array(
			'group'    => '',
			'summary'  => '',
			'tags'     => array(),
			'cover'    => '',
			'seed'     => '',
			'client'   => '',
			'featured' => false,
			'badge'    => '',
		),
		is_array( $meta ) ? $meta : array()
	);
}

/** Вакансия (мета _blik_vacancy) с умолчаниями. */
function blik_vacancy_meta( int $post_id ): array {
	$meta = get_post_meta( $post_id, '_blik_vacancy', true );
	return array_merge(
		array_fill_keys( array( 'group', 'format', 'employment', 'salary', 'summary', 'duties', 'requirements', 'conditions' ), '' ),
		is_array( $meta ) ? $meta : array()
	);
}

/** Группы для вакансий: четыре группы и «весь спектр». */
function blik_vacancy_groups(): array {
	return blik_groups() + array( 'all' => 'Через весь спектр' );
}

/** Выпадающий список групп. */
function blik_group_select( string $name, string $id, string $value, array $groups, string $empty = '— выберите —' ): string {
	$colors = blik_group_colors();
	$html   = '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" class="blik-group-select">';
	$html  .= '<option value="">' . esc_html( $empty ) . '</option>';
	foreach ( $groups as $key => $label ) {
		$html .= '<option value="' . esc_attr( $key ) . '" data-color="' . esc_attr( $colors[ $key ] ?? '' ) . '"' . selected( $value, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	return $html . '</select>';
}

add_action(
	'add_meta_boxes',
	static function ( $post_type ) {
		if ( 'blik_case' === $post_type ) {
			add_meta_box( 'blik_case_card', 'Карточка решения', 'blik_case_box', 'blik_case', 'normal', 'high' );
		}
		if ( 'blik_vacancy' === $post_type ) {
			add_meta_box( 'blik_vacancy_box', 'Вакансия', 'blik_vacancy_box', 'blik_vacancy', 'normal', 'high' );
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	static function () {
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->post_type, array( 'blik_case', 'blik_vacancy' ), true ) ) {
			blik_admin_assets();
		}
	}
);

/** Блок «Карточка решения»: как решение выглядит в списке на странице «Решения». */
function blik_case_box( WP_Post $post ): void {
	$m = blik_case_meta( $post->ID );
	wp_nonce_field( 'blik_case_' . $post->ID, 'blik_case_nonce' );

	$covers = '<select name="blik_case[cover]" id="blik-case-cover" class="blik-cover-select"><option value="">— выберите —</option>';
	foreach ( blik_cover_types() as $key => $type ) {
		$covers .= '<option value="' . esc_attr( $key ) . '" data-group="' . esc_attr( $type['g'] ) . '"' . selected( (string) $m['cover'], $key, false ) . '>' . esc_html( $type['name'] ) . '</option>';
	}
	$covers .= '</select>';
	?>
	<div class="blik-card-grid">
		<div class="blik-card-grid__main">
			<?php
			echo blik_fe_field( // phpcs:ignore WordPress.Security.EscapeOutput -- поле собрано с экранированием.
				array(
					'name'      => 'blik_case[summary]',
					'id'        => 'blik-case-summary',
					'label'     => 'Коротко о решении',
					'value'     => (string) $m['summary'],
					'multiline' => true,
					'hint'      => 'Две-три фразы под заголовком карточки: что меняется для предприятия.',
				)
			);
			echo blik_fe_field( // phpcs:ignore WordPress.Security.EscapeOutput
				array(
					'name'      => 'blik_case[client]',
					'id'        => 'blik-case-client',
					'label'     => 'Заказчик',
					'value'     => (string) $m['client'],
					'multiline' => false,
					'hint'      => 'Пока название не согласовано — оставьте заглушку «по согласованию».',
				)
			);
			?>
			<div class="blik-row">
				<label class="blik-row__label" for="blik-case-tags">Метки</label>
				<div class="blik-row__control">
					<input type="text" class="large-text" id="blik-case-tags" name="blik_case[tags]" value="<?php echo esc_attr( implode( ', ', array_map( 'strval', (array) $m['tags'] ) ) ); ?>" placeholder="MES, Промышленная автоматизация, ERP и 1С">
					<p class="blik-row__hint">Через запятую — показываются под текстом карточки.</p>
				</div>
			</div>
		</div>
		<aside class="blik-card-grid__side">
			<div class="blik-row blik-row--stack">
				<label class="blik-row__label" for="blik-case-group">Группа направлений</label>
				<div class="blik-row__control"><?php echo blik_group_select( 'blik_case[group]', 'blik-case-group', (string) $m['group'], blik_groups() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<p class="blik-row__hint">Цвет света карточки и фильтр на странице «Решения».</p></div>
			</div>
			<div class="blik-row blik-row--stack">
				<label class="blik-row__label" for="blik-case-cover">Обложка</label>
				<div class="blik-row__control"><?php echo $covers; // phpcs:ignore WordPress.Security.EscapeOutput -- собрано с экранированием выше. ?>
				<p class="blik-row__hint">Световой рисунок по направлению — рисуется на сайте сам.</p></div>
			</div>
			<div class="blik-row blik-row--stack">
				<label class="blik-row__label" for="blik-case-seed">Вариант рисунка</label>
				<div class="blik-row__control"><input type="text" class="widefat code" id="blik-case-seed" name="blik_case[seed]" value="<?php echo esc_attr( (string) $m['seed'] ); ?>" placeholder="<?php echo esc_attr( '' !== $post->post_name ? $post->post_name : 'по адресу решения' ); ?>">
				<p class="blik-row__hint">Любое слово латиницей. Другое слово — другой рисунок обложки. Пусто — по адресу решения.</p></div>
			</div>
			<div class="blik-row blik-row--stack">
				<label class="blik-row__label" for="blik-case-badge">Значок на обложке</label>
				<div class="blik-row__control"><input type="text" class="widefat" id="blik-case-badge" name="blik_case[badge]" value="<?php echo esc_attr( (string) $m['badge'] ); ?>" placeholder="Например: Внедрено в 2027">
				<p class="blik-row__hint">Пусто — в списке без значка, на странице решения подпись «Типовое решение».</p></div>
			</div>
			<label class="blik-check"><input type="checkbox" name="blik_case[featured]" value="1" <?php checked( ! empty( $m['featured'] ) ); ?>> <span><b>Главное решение</b><br>большая карточка первой в списке</span></label>
		</aside>
	</div>
	<?php
}

add_action(
	'save_post_blik_case',
	static function ( $post_id, $post ) {
		if ( ! isset( $_POST['blik_case_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_case_nonce'] ) ), 'blik_case_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in  = isset( $_POST['blik_case'] ) && is_array( $_POST['blik_case'] ) ? wp_unslash( $_POST['blik_case'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается поштучно.
		$str = static fn( string $key ): string => isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? trim( $in[ $key ] ) : '';
		$old = blik_case_meta( (int) $post_id );

		$tags = array();
		foreach ( explode( ',', $str( 'tags' ) ) as $tag ) {
			$tag = trim( sanitize_text_field( $tag ) );
			if ( '' !== $tag && ! in_array( $tag, $tags, true ) ) {
				$tags[] = mb_substr( $tag, 0, 60 );
			}
		}
		$seed = sanitize_title( $str( 'seed' ) );
		$meta = array(
			'group'    => isset( blik_groups()[ $str( 'group' ) ] ) ? $str( 'group' ) : '',
			'summary'  => blik_fe_clean_free( $str( 'summary' ), (string) $old['summary'] ),
			'tags'     => $tags,
			'cover'    => isset( blik_cover_types()[ $str( 'cover' ) ] ) ? $str( 'cover' ) : '',
			'seed'     => '' !== $seed ? $seed : (string) $post->post_name,
			'client'   => blik_fe_clean_free( $str( 'client' ), (string) $old['client'] ),
			'featured' => '' !== $str( 'featured' ),
			'badge'    => mb_substr( sanitize_text_field( $str( 'badge' ) ), 0, 60 ),
		);
		update_post_meta( (int) $post_id, '_blik_case', wp_slash( $meta ) );
	},
	10,
	2
);

/** Блок «Вакансия». */
function blik_vacancy_box( WP_Post $post ): void {
	$m = blik_vacancy_meta( $post->ID );
	wp_nonce_field( 'blik_vacancy_' . $post->ID, 'blik_vacancy_nonce' );
	$text = static function ( string $key, string $label, string $placeholder, string $hint = '' ) use ( $m ) {
		blik_settings_row( 'blik-vac-' . $key, $label, '<input type="text" class="large-text" id="blik-vac-' . esc_attr( $key ) . '" name="blik_vacancy[' . esc_attr( $key ) . ']" value="' . esc_attr( (string) $m[ $key ] ) . '" placeholder="' . esc_attr( $placeholder ) . '">', $hint );
	};
	$area = static function ( string $key, string $label, string $placeholder ) use ( $m ) {
		blik_settings_row( 'blik-vac-' . $key, $label, '<textarea class="large-text blik-autogrow" rows="4" id="blik-vac-' . esc_attr( $key ) . '" name="blik_vacancy[' . esc_attr( $key ) . ']" placeholder="' . esc_attr( $placeholder ) . '">' . esc_textarea( (string) $m[ $key ] ) . '</textarea>', 'По пункту в строке.' );
	};
	echo '<div class="blik-form blik-form--box">';
	blik_settings_row( 'blik-vac-group', 'Группа направлений', blik_group_select( 'blik_vacancy[group]', 'blik-vac-group', (string) $m['group'], blik_vacancy_groups() ), 'Цвет строки в списке вакансий на странице «Карьера».' );
	$text( 'format', 'Город и формат', 'Москва · офис или удалённо' );
	$text( 'employment', 'Занятость', 'Полная занятость' );
	$text( 'salary', 'Зарплата', 'от 150 000 ₽ на руки', 'Можно оставить пустым.' );
	blik_settings_row( 'blik-vac-summary', 'Коротко о роли', '<textarea class="large-text blik-autogrow" rows="3" id="blik-vac-summary" name="blik_vacancy[summary]" placeholder="Чем будет заниматься человек — в двух фразах">' . esc_textarea( (string) $m['summary'] ) . '</textarea>' );
	$area( 'duties', 'Что делать', "Проектировать схемы и платы\nПисать прошивку" );
	$area( 'requirements', 'Что важно', "Опыт с микроконтроллерами от 2 лет\nЧтение схем" );
	$area( 'conditions', 'Условия', "Оформление по ТК РФ\nСтенд и оборудование для испытаний" );
	echo '</div>';
}

add_action(
	'save_post_blik_vacancy',
	static function ( $post_id ) {
		if ( ! isset( $_POST['blik_vacancy_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_vacancy_nonce'] ) ), 'blik_vacancy_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in   = isset( $_POST['blik_vacancy'] ) && is_array( $_POST['blik_vacancy'] ) ? wp_unslash( $_POST['blik_vacancy'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается поштучно.
		$str  = static fn( string $key ): string => isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? trim( $in[ $key ] ) : '';
		$line = static fn( string $key ): string => blik_typograph( mb_substr( sanitize_text_field( $str( $key ) ), 0, 200 ) );
		$list = static function ( string $key ) use ( $str ): string {
			$items = array();
			foreach ( preg_split( '/\R/u', sanitize_textarea_field( $str( $key ) ) ) ?: array() as $item ) {
				$item = trim( preg_replace( '/^[\s•·\-–—*]+/u', '', $item ) ?? '' );
				if ( '' !== $item ) {
					$items[] = blik_typograph( mb_substr( $item, 0, 300 ) );
				}
			}
			return implode( "\n", $items );
		};
		$meta = array(
			'group'        => isset( blik_vacancy_groups()[ $str( 'group' ) ] ) ? $str( 'group' ) : '',
			'format'       => $line( 'format' ),
			'employment'   => $line( 'employment' ),
			'salary'       => $line( 'salary' ),
			'summary'      => blik_typograph( mb_substr( sanitize_textarea_field( $str( 'summary' ) ), 0, 1000 ) ),
			'duties'       => $list( 'duties' ),
			'requirements' => $list( 'requirements' ),
			'conditions'   => $list( 'conditions' ),
		);
		update_post_meta( (int) $post_id, '_blik_vacancy', wp_slash( $meta ) );
	}
);

/* ---------- Колонки и порядок в списках ---------- */

/** Метка группы с цветной точкой. */
function blik_group_label( string $group ): string {
	$groups = blik_vacancy_groups();
	if ( ! isset( $groups[ $group ] ) ) {
		return '<span class="blik-muted">—</span>';
	}
	return '<span class="blik-group"><i style="background:' . esc_attr( blik_group_colors()[ $group ] ?? '#8c948e' ) . '"></i>' . esc_html( $groups[ $group ] ) . '</span>';
}

add_filter(
	'manage_blik_case_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'           => $cols['cb'] ?? '<input type="checkbox">',
			'title'        => 'Решение',
			'blik_group'   => 'Группа',
			'blik_cover'   => 'Обложка',
			'blik_order'   => 'Порядок',
			'blik_ph'      => 'Заглушек',
			'date'         => $cols['date'] ?? 'Дата',
		);
	}
);

add_filter(
	'manage_blik_vacancy_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'          => $cols['cb'] ?? '<input type="checkbox">',
			'title'       => 'Вакансия',
			'blik_group'  => 'Группа',
			'blik_format' => 'Город и формат',
			'blik_order'  => 'Порядок',
			'date'        => $cols['date'] ?? 'Дата',
		);
	}
);

foreach ( array( 'blik_case', 'blik_vacancy' ) as $blik_type ) {
	add_action(
		'manage_' . $blik_type . '_posts_custom_column',
		static function ( $column, $post_id ) {
			$post_id = (int) $post_id;
			$type    = get_post_type( $post_id );
			$meta    = 'blik_case' === $type ? blik_case_meta( $post_id ) : blik_vacancy_meta( $post_id );
			switch ( $column ) {
				case 'blik_group':
					echo blik_group_label( (string) $meta['group'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- экранировано внутри.
					if ( ! empty( $meta['featured'] ) ) {
						echo '<br><small class="blik-badge">★ главный</small>';
					}
					break;
				case 'blik_cover':
					echo esc_html( blik_cover_types()[ (string) $meta['cover'] ]['name'] ?? '—' );
					break;
				case 'blik_format':
					echo esc_html( trim( (string) $meta['format'] . ( '' !== (string) $meta['employment'] ? ' · ' . $meta['employment'] : '' ), ' ·' ) );
					break;
				case 'blik_order':
					echo (int) get_post_field( 'menu_order', $post_id );
					break;
				case 'blik_ph':
					$n = function_exists( 'blik_todo_count_post' ) ? blik_todo_count_post( $post_id ) : 0;
					echo $n ? '<a class="blik-ph-count" href="' . esc_url( (string) get_edit_post_link( $post_id ) ) . '#blik-only-ph">' . (int) $n . '</a>' : '<span class="blik-ok" title="Все поля заполнены">✓</span>';
					break;
			}
		},
		10,
		2
	);
	add_filter(
		'manage_edit-' . $blik_type . '_sortable_columns',
		static function ( $cols ) {
			$cols['blik_order'] = 'menu_order';
			return $cols;
		}
	);
}
unset( $blik_type );

add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || ! in_array( $query->get( 'post_type' ), array( 'blik_case', 'blik_vacancy' ), true ) ) {
			return;
		}
		if ( ! $query->get( 'orderby' ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				)
			);
		}
	}
);

// подсказка в поле названия
add_filter(
	'enter_title_here',
	static function ( $text, $post ) {
		$hints = array(
			'blik_case'    => 'Название решения, например «План и факт смены на одном экране»',
			'blik_vacancy' => 'Название вакансии, например «Инженер АСУ ТП»',
		);
		return $hints[ $post->post_type ?? '' ] ?? $text;
	},
	10,
	2
);

// сообщения после сохранения: «Проект обновлён», «Вакансия опубликована»
add_filter(
	'post_updated_messages',
	static function ( $messages ) {
		$post = get_post();
		$link = '';
		if ( $post && 'blik_case' === $post->post_type && 'publish' === $post->post_status ) {
			$link = ' <a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank" rel="noopener">Открыть на сайте ↗</a>';
		}
		$messages['blik_case']    = array(
			0  => '',
			1  => 'Решение обновлено.' . $link,
			4  => 'Решение обновлено.',
			6  => 'Решение опубликовано.' . $link,
			7  => 'Решение сохранено.',
			8  => 'Решение отправлено на проверку.',
			9  => 'Решение запланировано.',
			10 => 'Черновик решения обновлён.',
		);
		$careers                  = function_exists( 'blik_url' ) ? ' <a href="' . esc_url( blik_url( 'careers' ) ) . '" target="_blank" rel="noopener">Страница «Карьера» ↗</a>' : '';
		$messages['blik_vacancy'] = array(
			0  => '',
			1  => 'Вакансия обновлена.' . $careers,
			4  => 'Вакансия обновлена.',
			6  => 'Вакансия опубликована.' . $careers,
			7  => 'Вакансия сохранена.',
			8  => 'Вакансия отправлена на проверку.',
			9  => 'Вакансия запланирована.',
			10 => 'Черновик вакансии обновлён.',
		);
		return $messages;
	}
);
