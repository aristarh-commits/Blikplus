<?php
/**
 * Журнал (blik_journal, адрес /journal/<slug>/): тип записи, блок «Оформление записи» (рубрика и сцена первого экрана).
 * Текст записи — обычный редактор WordPress, анонс — «Отрывок». Вывод — тема: single-blik_journal.php, inc/journal.php.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		register_post_type(
			'blik_journal',
			array(
				'labels'              => array(
					'name'                   => 'Журнал',
					'singular_name'          => 'Запись журнала',
					'menu_name'              => 'Журнал',
					'all_items'              => 'Все записи',
					'add_new'                => 'Добавить запись',
					'add_new_item'           => 'Новая запись журнала',
					'edit_item'              => 'Запись журнала',
					'new_item'               => 'Новая запись',
					'view_item'              => 'Открыть на сайте',
					'view_items'             => 'Смотреть журнал',
					'search_items'           => 'Найти запись',
					'not_found'              => 'Записей пока нет',
					'not_found_in_trash'     => 'В корзине записей нет',
					'item_published'         => 'Запись опубликована.',
					'item_updated'           => 'Запись сохранена.',
					'item_reverted_to_draft' => 'Запись снята с публикации.',
					'item_scheduled'         => 'Запись запланирована.',
				),
				'description'         => 'Чем живёт компания: встречи, конкурсы, внутренние проекты.',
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
					'slug'       => 'journal',
					'with_front' => false,
				),
				'menu_position'       => 21,
				'menu_icon'           => 'dashicons-format-aside',
				'supports'            => array( 'title', 'editor', 'excerpt', 'revisions' ),
			)
		);
	}
);

/** Подсказка в поле «Отрывок»: это анонс под заголовком и в ленте. */
add_filter(
	'gettext',
	static function ( $text, $original ) {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'blik_journal' === $screen->post_type ) {
			if ( 'Excerpt' === $original ) {
				return 'Анонс';
			}
			if ( str_starts_with( $original, 'Excerpts are optional hand-crafted summaries' ) ) {
				return 'Две-три фразы под заголовком записи и в ленте журнала.';
			}
		}
		return $text;
	},
	10,
	2
);

add_action(
	'add_meta_boxes_blik_journal',
	static function () {
		add_meta_box( 'blik_journal_box', 'Оформление записи', 'blik_journal_box', 'blik_journal', 'side', 'high' );
	}
);

/** Блок «Оформление записи»: рубрика и сцена первого экрана. */
function blik_journal_box( WP_Post $post ): void {
	wp_nonce_field( 'blik_journal_' . $post->ID, 'blik_journal_nonce' );
	$kicker = (string) get_post_meta( $post->ID, '_blik_kicker', true );
	$scene  = (string) get_post_meta( $post->ID, '_blik_scene', true );
	$scenes = function_exists( 'blik_journal_scenes' ) ? blik_journal_scenes() : array( '' => 'Без сцены' );
	?>
	<p><label for="blik-journal-kicker"><b>Рубрика</b></label><br>
		<input type="text" class="widefat" id="blik-journal-kicker" name="blik_journal[kicker]" value="<?php echo esc_attr( $kicker ); ?>" maxlength="40" placeholder="Например: Встречи, Конкурс, Новости">
	</p>
	<p><label for="blik-journal-scene"><b>Картинка первого экрана</b></label><br>
		<select class="widefat" id="blik-journal-scene" name="blik_journal[scene]">
			<?php foreach ( $scenes as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $scene, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p class="description">Та&nbsp;же картинка&nbsp;— обложка записи в&nbsp;ленте журнала. Анонс&nbsp;— поле «Анонс» под текстом.</p>
	<?php
}

add_action(
	'save_post_blik_journal',
	static function ( $post_id ) {
		if ( ! isset( $_POST['blik_journal_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_journal_nonce'] ) ), 'blik_journal_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in     = isset( $_POST['blik_journal'] ) && is_array( $_POST['blik_journal'] ) ? wp_unslash( $_POST['blik_journal'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается поштучно.
		$kicker = mb_substr( sanitize_text_field( (string) ( $in['kicker'] ?? '' ) ), 0, 40 );
		$scene  = sanitize_key( (string) ( $in['scene'] ?? '' ) );
		$scenes = function_exists( 'blik_journal_scenes' ) ? blik_journal_scenes() : array();
		update_post_meta( $post_id, '_blik_kicker', $kicker );
		update_post_meta( $post_id, '_blik_scene', isset( $scenes[ $scene ] ) ? $scene : '' );
	}
);

/** Колонки списка: рубрика и картинка. */
add_filter(
	'manage_blik_journal_posts_columns',
	static function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['blik_kicker'] = 'Рубрика';
				$out['blik_scene']  = 'Картинка';
			}
		}
		return $out;
	}
);
add_action(
	'manage_blik_journal_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'blik_kicker' === $col ) {
			echo esc_html( (string) get_post_meta( $post_id, '_blik_kicker', true ) );
		}
		if ( 'blik_scene' === $col && function_exists( 'blik_journal_scenes' ) ) {
			$scene = (string) get_post_meta( $post_id, '_blik_scene', true );
			echo esc_html( blik_journal_scenes()[ $scene ] ?? '' );
		}
	},
	10,
	2
);
