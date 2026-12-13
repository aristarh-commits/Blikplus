<?php
/**
 * Заявки с сайта: тип записи blik_lead и приём заявок POST /wp-json/blik/v1/lead
 * (проверка полей, ловушка для ботов, лимит 5 заявок за 10 минут с одного IP).
 */

defined( 'ABSPATH' ) || exit;

/** Темы заявки. */
function blik_lead_topics(): array {
	return array(
		'task'    => 'Отдельная задача',
		'complex' => 'Комплексный проект',
		'partner' => 'Инженерное партнёрство',
		'other'   => 'Другое',
		'career'  => 'Отклик на вакансию',
	);
}

/** Статусы заявки. */
function blik_lead_statuses(): array {
	return array(
		'new'  => 'Новая',
		'work' => 'В работе',
		'done' => 'Готово',
		'spam' => 'Спам',
	);
}

/** Формы на сайте. */
function blik_lead_forms(): array {
	return array(
		'modal'    => 'Окно заявки',
		'contacts' => 'Страница «Контакты»',
		'careers'  => 'Страница «Карьера»',
		'page'     => 'Форма на странице',
	);
}

/** Мета-поля заявки (ARCHITECTURE.md, §4.2). */
function blik_lead_meta_keys(): array {
	return array( 'name', 'company', 'phone', 'email', 'message', 'topic', 'form', 'page', 'vacancy', 'status', 'ua', 'ip_hash' );
}

add_action(
	'init',
	static function () {
		register_post_type(
			'blik_lead',
			array(
				'labels'              => array(
					'name'               => 'Заявки',
					'singular_name'      => 'Заявка',
					'menu_name'          => 'Заявки',
					'all_items'          => 'Все заявки',
					'edit_item'          => 'Заявка',
					'view_item'          => 'Открыть заявку',
					'search_items'       => 'Найти заявку',
					'not_found'          => 'Заявок пока нет',
					'not_found_in_trash' => 'В корзине заявок нет',
					'items_list'         => 'Список заявок',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'query_var'           => false,
				'rewrite'             => false,
				'has_archive'         => false,
				'menu_position'       => 3,
				'menu_icon'           => 'dashicons-email-alt',
				'supports'            => false,
				'map_meta_cap'        => true,
				// видят и разбирают редакторы и администраторы; создать заявку из админки нельзя
				'capabilities'        => array(
					'create_posts'           => 'do_not_allow',
					'edit_posts'             => 'edit_others_posts',
					'edit_others_posts'      => 'edit_others_posts',
					'edit_published_posts'   => 'edit_others_posts',
					'edit_private_posts'     => 'edit_others_posts',
					'publish_posts'          => 'edit_others_posts',
					'read_private_posts'     => 'edit_others_posts',
					'delete_posts'           => 'delete_others_posts',
					'delete_others_posts'    => 'delete_others_posts',
					'delete_published_posts' => 'delete_others_posts',
					'delete_private_posts'   => 'delete_others_posts',
				),
			)
		);
	}
);

/** Данные заявки одним массивом. */
function blik_lead_get( int $post_id ): array {
	$lead = array( 'id' => $post_id );
	foreach ( blik_lead_meta_keys() as $key ) {
		$lead[ $key ] = (string) get_post_meta( $post_id, $key, true );
	}
	$lead['note']        = (string) get_post_meta( $post_id, 'note', true );
	$lead['date']        = (string) get_post_time( 'U', true, $post_id );
	$lead['topic_name']  = blik_lead_topics()[ $lead['topic'] ] ?? $lead['topic'];
	$lead['topic_label'] = $lead['topic_name'];
	if ( 'career' === $lead['topic'] && '' !== $lead['vacancy'] ) {
		$lead['topic_label'] .= ' «' . $lead['vacancy'] . '»';
	}
	$lead['phone_human'] = '' !== $lead['phone'] ? blik_phone_format( $lead['phone'] ) : '';
	$lead['status']      = isset( blik_lead_statuses()[ $lead['status'] ] ) ? $lead['status'] : 'new';
	return $lead;
}

/** Сменить статус заявки. */
function blik_lead_set_status( int $post_id, string $status ): bool {
	if ( 'blik_lead' !== get_post_type( $post_id ) || ! isset( blik_lead_statuses()[ $status ] ) ) {
		return false;
	}
	update_post_meta( $post_id, 'status', $status );
	wp_cache_delete( 'lead_counts', 'blik' );
	return true;
}

/** Число заявок по статусам (без корзины). */
function blik_lead_counts(): array {
	$counts = wp_cache_get( 'lead_counts', 'blik' );
	if ( is_array( $counts ) ) {
		return $counts;
	}
	global $wpdb;
	$rows   = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- счётчики, кешируются.
		$wpdb->prepare(
			"SELECT m.meta_value AS status, COUNT(*) AS n FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = %s
			WHERE p.post_type = %s AND p.post_status = %s GROUP BY m.meta_value",
			'status',
			'blik_lead',
			'publish'
		)
	);
	$counts = array_fill_keys( array_keys( blik_lead_statuses() ), 0 );
	foreach ( (array) $rows as $row ) {
		if ( isset( $counts[ $row->status ] ) ) {
			$counts[ $row->status ] = (int) $row->n;
		}
	}
	wp_cache_set( 'lead_counts', $counts, 'blik', HOUR_IN_SECONDS );
	return $counts;
}

foreach ( array( 'save_post_blik_lead', 'deleted_post', 'trashed_post', 'untrashed_post' ) as $blik_hook ) {
	add_action(
		$blik_hook,
		static function () {
			wp_cache_delete( 'lead_counts', 'blik' );
		}
	);
}
unset( $blik_hook );

/* ---------- Приём заявок ---------- */

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'blik/v1',
			'/lead',
			array(
				'methods'             => 'POST',
				'callback'            => 'blik_lead_rest_submit',
				'permission_callback' => '__return_true', // форма на сайте открыта всем; защита — лимит, ловушка и проверка полей
			)
		);
	}
);

/** Обрезать строку до $max символов. */
function blik_lead_cut( string $value, int $max ): string {
	return mb_strlen( $value ) > $max ? mb_substr( $value, 0, $max ) : $value;
}

/** Очистить поля заявки из запроса. Возвращает [ данные, ошибки ]. */
function blik_lead_sanitize( array $in ): array {
	$str = static fn( string $key ): string => isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? trim( (string) $in[ $key ] ) : '';

	$data = array(
		'name'    => blik_lead_cut( sanitize_text_field( $str( 'name' ) ), 100 ),
		'company' => blik_lead_cut( sanitize_text_field( $str( 'company' ) ), 150 ),
		'phone'   => '',
		'email'   => '',
		'message' => blik_lead_cut( sanitize_textarea_field( $str( 'message' ) ), 2000 ),
		'topic'   => sanitize_key( $str( 'topic' ) ),
		'form'    => blik_lead_cut( sanitize_key( $str( 'form' ) ), 30 ),
		'page'    => '',
		'vacancy' => blik_lead_cut( sanitize_text_field( $str( 'vacancy' ) ), 150 ),
	);
	$errors = array();

	if ( '' === $data['name'] ) {
		$errors['name'] = 'Как к вам обращаться?';
	}

	$phone = blik_lead_cut( $str( 'phone' ), 40 );
	$norm  = blik_phone_normalize( $phone );
	if ( null === $norm ) {
		$errors['phone'] = '' === $phone ? 'Нужен номер, чтобы перезвонить' : 'Проверьте номер: нужно 11 цифр, например +7 900 123-45-67';
	} else {
		$data['phone'] = $norm;
	}

	$email = $str( 'email' );
	if ( '' !== $email ) {
		if ( mb_strlen( $email ) > 150 || ! is_email( $email ) ) {
			$errors['email'] = 'Проверьте адрес почты';
		} else {
			$data['email'] = sanitize_email( $email );
		}
	}

	$consent = $in['consent'] ?? false;
	if ( true !== $consent && ! in_array( strtolower( (string) ( is_scalar( $consent ) ? $consent : '' ) ), array( '1', 'true', 'on', 'yes' ), true ) ) {
		$errors['consent'] = 'Нужно согласие на обработку персональных данных';
	}

	if ( ! isset( blik_lead_topics()[ $data['topic'] ] ) ) {
		$data['topic'] = '' !== $data['vacancy'] ? 'career' : 'other';
	}
	// форма — только из известного списка (иначе в заявку попадал бы любой присланный текст)
	if ( '' !== $data['form'] && ! isset( blik_lead_forms()[ $data['form'] ] ) ) {
		$data['form'] = 'page';
	}

	// страница, откуда отправили: только путь на этом сайте
	$page = $str( 'page' );
	if ( '' !== $page ) {
		$path = (string) wp_parse_url( $page, PHP_URL_PATH );
		$path = '/' . ltrim( preg_replace( '#[^\p{L}\p{N}/_\-.%~]#u', '', $path ) ?? '', '/' );
		$data['page'] = blik_lead_cut( $path, 200 );
	}

	return array( $data, $errors );
}

/**
 * Превышен ли лимит заявок с этого IP (и учесть новую, если $count): 5 за 10 минут.
 * Частный адрес (шлюз Docker вместо IPv6-посетителя, см. blik_ip_is_shared) — общий для многих людей, лимит 30.
 */
function blik_lead_rate_limited( bool $count = false ): bool {
	$key   = 'blik_rl_' . blik_ip_hash();
	$now   = time();
	$limit = blik_ip_is_shared() ? 30 : 5;
	$times = get_transient( $key );
	$times = array_values( array_filter( is_array( $times ) ? $times : array(), static fn( $t ) => is_int( $t ) && $t > $now - 10 * MINUTE_IN_SECONDS ) );
	if ( count( $times ) >= $limit ) {
		return true;
	}
	if ( $count ) {
		$times[] = $now;
		set_transient( $key, $times, 10 * MINUTE_IN_SECONDS );
	}
	return false;
}

/** POST /wp-json/blik/v1/lead */
function blik_lead_rest_submit( WP_REST_Request $request ): WP_REST_Response {
	$in = $request->get_json_params();
	if ( ! is_array( $in ) || ! $in ) {
		$in = $request->get_body_params();
	}
	$in = is_array( $in ) ? $in : array();

	if ( blik_lead_rate_limited() ) {
		return new WP_REST_Response(
			array(
				'ok'   => false,
				'code' => 'rate',
			),
			429
		);
	}

	[ $data, $errors ] = blik_lead_sanitize( $in );

	// ловушка: поле hp заполнено или форма отправлена быстрее, чем за 2,5 секунды
	$hp     = isset( $in['hp'] ) && is_scalar( $in['hp'] ) ? trim( (string) $in['hp'] ) : '';
	$timing = isset( $in['t'] ) && is_numeric( $in['t'] ) ? (int) $in['t'] : 0;
	$is_bot = '' !== $hp || $timing < 2500;

	if ( ! $is_bot && $errors ) {
		return new WP_REST_Response(
			array(
				'ok'     => false,
				'code'   => 'invalid',
				'fields' => $errors,
			),
			422
		);
	}

	blik_lead_rate_limited( true );

	// бот с пустыми или неверными полями (пустое тело, не JSON и т. п.) — отвечаем «ок», но не храним:
	// в такой «заявке» нет ни имени, ни телефона, а список «Спам» засорялся бы пустыми записями
	if ( $is_bot && $errors ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$data['status']  = $is_bot ? 'spam' : 'new';
	$data['ua']      = blik_lead_cut( sanitize_text_field( (string) $request->get_header( 'user_agent' ) ), 255 );
	$data['ip_hash'] = blik_ip_hash();

	$post_id = blik_lead_store( $data );
	if ( ! $post_id ) {
		return new WP_REST_Response(
			array(
				'ok'   => false,
				'code' => 'error',
			),
			500
		);
	}
	if ( ! $is_bot ) {
		blik_lead_notify( $post_id );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/** Сохранить заявку. Возвращает ID записи или 0. */
function blik_lead_store( array $data ): int {
	$topic = blik_lead_topics()[ $data['topic'] ] ?? '';
	if ( 'career' === $data['topic'] && '' !== $data['vacancy'] ) {
		$topic .= ' «' . $data['vacancy'] . '»';
	}
	$title = implode(
		' — ',
		array_filter(
			array(
				'' !== $data['name'] ? $data['name'] : 'Без имени',
				'' !== $data['phone'] ? blik_phone_format( $data['phone'] ) : '',
				$topic,
			)
		)
	);
	$meta  = array();
	foreach ( blik_lead_meta_keys() as $key ) {
		$meta[ $key ] = (string) ( $data[ $key ] ?? '' );
	}

	$post_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'   => 'blik_lead',
				'post_status' => 'publish',
				'post_title'  => $title,
				'post_author' => 0,
				'meta_input'  => $meta,
			)
		),
		true,
		false
	);
	if ( is_wp_error( $post_id ) ) {
		error_log( '[ПКБ БЛИК+] Заявка не сохранена: ' . $post_id->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return 0;
	}
	wp_cache_delete( 'lead_counts', 'blik' );
	return (int) $post_id;
}

/** Пример заявки (для проверки webhook). */
function blik_lead_sample(): array {
	return array(
		'id'          => 0,
		'name'        => 'Проверка',
		'company'     => blik_brand(),
		'phone'       => '+79000000000',
		'phone_human' => '+7 (900) 000-00-00',
		'email'       => 'test@example.com',
		'message'     => 'Тестовая заявка из настроек сайта.',
		'topic'       => 'other',
		'topic_name'  => blik_lead_topics()['other'],
		'topic_label' => blik_lead_topics()['other'],
		'form'        => 'modal',
		'page'        => '/',
		'vacancy'     => '',
		'status'      => 'new',
		'note'        => '',
		'date'        => (string) time(),
	);
}
