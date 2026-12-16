<?php
/**
 * Команда `wp blik setup` (ARCHITECTURE.md, §4.6): создаёт недостающие страницы по setup/pages.php темы
 * (по мета _blik_view, родители — раньше детей), назначает главную, при первом запуске — примеры проектов
 * из setup/samples.php, дополняет настройки и включает индексацию. Повторный запуск ничего не перезаписывает.
 */

defined( 'ABSPATH' ) || exit;

/** Прочитать файл темы setup/<name>.php (массив или null). */
function blik_setup_read( string $name ): ?array {
	$file = get_template_directory() . '/setup/' . $name . '.php';
	if ( ! is_readable( $file ) ) {
		return null;
	}
	$data = ( static fn() => require $file )();
	return is_array( $data ) ? $data : null;
}

/** Страницы по виду: [ view => WP_Post ] (сначала не в корзине). */
function blik_setup_view_posts(): array {
	$map   = array();
	$posts = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
			'posts_per_page' => -1,
			'meta_key'       => '_blik_view', // phpcs:ignore WordPress.DB.SlowDBQuery -- разовая команда.
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);
	foreach ( $posts as $post ) {
		$view = (string) get_post_meta( $post->ID, '_blik_view', true );
		if ( '' === $view ) {
			continue;
		}
		if ( ! isset( $map[ $view ] ) || ( 'trash' === $map[ $view ]->post_status && 'trash' !== $post->post_status ) ) {
			$map[ $view ] = $post;
		}
	}
	return $map;
}

/** Удалить стандартную запись или страницу WordPress, если её не редактировали. */
function blik_setup_drop_default( string $type, string $slug ): bool {
	$post = get_page_by_path( $slug, OBJECT, $type );
	if ( $post instanceof WP_Post && $post->post_modified_gmt === $post->post_date_gmt && ! get_post_meta( $post->ID, '_blik_view', true ) ) {
		return (bool) wp_delete_post( $post->ID, true );
	}
	return false;
}

/**
 * Выполнить настройку. Возвращает строки отчёта: [ [ 'log'|'warning', текст ], … ].
 */
/** Тексты страницы решения из setup/samples.php ('fields'): ключ поля вида «case» → HTML. */
function blik_setup_case_fields( array $s ): array {
	$out = array();
	foreach ( (array) ( $s['fields'] ?? array() ) as $key => $value ) {
		if ( is_string( $key ) && preg_match( '/^[a-z0-9_.-]+$/i', $key ) && is_scalar( $value ) ) {
			$out[ $key ] = blik_kses( (string) $value );
		}
	}
	return $out;
}

/**
 * Обновление содержимого сайта, созданного прошлыми версиями темы (option blik_content_version).
 * 2: примеры проектов → типовые решения (только записи с нетронутым заголовком «Пример: …»; у остальных —
 *    только значок «Пример формата» и заказчик-заглушка),
 *    черновики-примеры вакансий с «XXX» в зарплате → в корзину, страница «Проекты» → «Решения»,
 *    срок хранения заявок 0 → 12 месяцев (так написано в политике обработки персональных данных).
 */
function blik_setup_migrate(): array {
	$out     = array();
	$version = (int) get_option( 'blik_content_version', 0 );
	if ( $version >= 2 ) {
		return $out;
	}

	$samples = blik_setup_read( 'samples' );
	$updated = 0;
	foreach ( (array) $samples as $s ) {
		if ( ! is_array( $s ) || empty( $s['slug'] ) || empty( $s['title'] ) ) {
			continue;
		}
		$found = get_posts(
			array(
				'post_type'      => 'blik_case',
				'name'           => sanitize_title( (string) $s['slug'] ),
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 1,
			)
		);
		$post  = $found[0] ?? null;
		if ( ! $post || ! str_starts_with( $post->post_title, 'Пример:' ) ) {
			continue; // нет записи или её уже переписал редактор
		}
		$meta = blik_case_meta( $post->ID );
		wp_update_post(
			wp_slash(
				array(
					'ID'         => $post->ID,
					'post_title' => (string) $s['title'],
				)
			)
		);
		$meta['summary'] = blik_typograph( blik_kses( (string) ( $s['summary'] ?? '' ) ) );
		$meta['tags']    = array_values( array_filter( array_map( static fn( $t ) => sanitize_text_field( (string) $t ), (array) ( $s['tags'] ?? array() ) ) ) );
		$meta['client']  = '';
		$meta['badge']   = '';
		update_post_meta( $post->ID, '_blik_case', wp_slash( $meta ) );
		$fields = blik_setup_case_fields( $s );
		if ( $fields ) {
			update_post_meta( $post->ID, '_blik_fields', wp_slash( $fields ) );
		} else {
			delete_post_meta( $post->ID, '_blik_fields' );
		}
		update_post_meta(
			$post->ID,
			'_blik_seo_default',
			wp_slash(
				array(
					'title'       => '',
					'description' => (string) ( $s['seo_desc'] ?? '' ),
				)
			)
		);
		++$updated;
	}
	if ( $updated ) {
		$out[] = array( 'log', 'Решения: примеры проектов переписаны как типовые решения (' . $updated . ').' );
	}

	// у остальных записей — только явные следы примеров: значок «Пример формата» и заказчик-заглушка
	$cleaned = 0;
	foreach ( get_posts( array( 'post_type' => 'blik_case', 'post_status' => 'any', 'numberposts' => -1 ) ) as $c ) {
		$meta  = blik_case_meta( $c->ID );
		$dirty = false;
		if ( 'Пример формата' === trim( (string) $meta['badge'] ) ) {
			$meta['badge'] = '';
			$dirty         = true;
		}
		if ( str_contains( (string) $meta['client'], 'class="ph"' ) ) {
			$meta['client'] = '';
			$dirty          = true;
		}
		if ( $dirty ) {
			update_post_meta( $c->ID, '_blik_case', wp_slash( $meta ) );
			++$cleaned;
		}
	}
	if ( $cleaned ) {
		$out[] = array( 'log', 'Решения: убраны значок «Пример формата» и заказчик-заглушка у записей, которые уже правил редактор (' . $cleaned . ').' );
	}

	// черновики-примеры вакансий, которые никто не заполнял
	$trashed = 0;
	foreach ( get_posts( array( 'post_type' => 'blik_vacancy', 'post_status' => 'draft', 'numberposts' => -1 ) ) as $v ) {
		$salary = (string) ( blik_vacancy_meta( $v->ID )['salary'] ?? '' );
		if ( str_contains( $salary, 'XXX' ) && wp_trash_post( $v->ID ) ) {
			++$trashed;
		}
	}
	if ( $trashed ) {
		$out[] = array( 'log', 'Вакансии: незаполненные черновики-примеры перенесены в корзину (' . $trashed . ').' );
	}

	// раздел «Проекты» теперь «Решения»
	$cases = blik_setup_view_posts()['cases'] ?? null;
	if ( $cases && 'Проекты' === $cases->post_title ) {
		wp_update_post(
			array(
				'ID'         => $cases->ID,
				'post_title' => 'Решения',
			)
		);
		$out[] = array( 'log', 'Страница «Проекты» переименована в «Решения».' );
	}

	// срок хранения заявок — как в политике (12 месяцев), если раньше было «не удалять»
	$saved = get_option( 'blik_settings', array() );
	if ( is_array( $saved ) && array_key_exists( 'retention_months', $saved ) && 0 === (int) $saved['retention_months'] ) {
		$saved['retention_months'] = 12;
		update_option( 'blik_settings', $saved );
		$out[] = array( 'log', 'Срок хранения заявок: 12 месяцев (как в политике обработки персональных данных).' );
	}

	update_option( 'blik_content_version', 2, false );
	return $out;
}

function blik_setup_run(): array {
	$out   = array();
	$first = ! get_option( 'blik_setup_done' );

	/* --- Страницы --- */
	$manifest = blik_setup_read( 'pages' );
	$front_id = 0;
	$ids      = array();
	if ( null === $manifest ) {
		$out[] = array( 'warning', 'В теме нет setup/pages.php — страницы не созданы. Проверьте, что включена тема «ПКБ БЛИК+».' );
	} else {
		$entries = isset( $manifest['pages'] ) && is_array( $manifest['pages'] ) ? $manifest['pages'] : ( array_is_list( $manifest ) ? $manifest : array() );
		$posts   = blik_setup_view_posts();
		$created = array();
		$kept    = 0;
		$revived = array();

		$pending = array();
		foreach ( $entries as $entry ) {
			if ( is_array( $entry ) && ! empty( $entry['view'] ) && preg_match( '/^[a-z0-9_][a-z0-9_-]*$/', (string) $entry['view'] ) ) {
				$pending[] = $entry;
			}
		}

		// родители — раньше детей: несколько проходов, пока список уменьшается
		for ( $pass = 0; $pending && $pass < 10; $pass++ ) {
			foreach ( $pending as $i => $p ) {
				$view   = (string) $p['view'];
				$parent = isset( $p['parent'] ) && '' !== (string) $p['parent'] ? (string) $p['parent'] : null;
				if ( null !== $parent && ! isset( $ids[ $parent ] ) ) {
					continue;
				}
				unset( $pending[ $i ] );

				$seo_default = array(
					'title'       => (string) ( $p['seo_title'] ?? '' ),
					'description' => (string) ( $p['seo_desc'] ?? '' ),
				);

				$post = $posts[ $view ] ?? null;
				if ( $post ) {
					if ( 'trash' === $post->post_status ) {
						wp_untrash_post( $post->ID );
						wp_update_post(
							array(
								'ID'          => $post->ID,
								'post_status' => 'publish',
							)
						);
						$revived[] = get_the_title( $post->ID );
					} else {
						++$kept;
					}
					$id = $post->ID;
				} else {
					$title = trim( (string) ( $p['title'] ?? '' ) );
					$slug  = (string) ( $p['slug'] ?? '' );
					$id    = wp_insert_post(
						wp_slash(
							array(
								'post_type'      => 'page',
								'post_status'    => 'publish',
								'post_title'     => '' !== $title ? $title : $view,
								'post_name'      => '' !== $slug ? sanitize_title( $slug ) : ( ! empty( $p['front'] ) ? 'home' : sanitize_title( $view ) ),
								'post_parent'    => null !== $parent ? (int) $ids[ $parent ] : 0,
								'menu_order'     => (int) ( $p['order'] ?? 0 ),
								'comment_status' => 'closed',
								'ping_status'    => 'closed',
								'post_author'    => (int) ( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) )[0] ?? 0 ),
								'meta_input'     => array( '_blik_view' => $view ),
							)
						),
						true
					);
					if ( is_wp_error( $id ) ) {
						$out[] = array( 'warning', 'Страница «' . $title . '» не создана: ' . $id->get_error_message() );
						continue;
					}
					$created[] = $title;
					$real_slug = (string) get_post_field( 'post_name', $id );
					if ( '' !== $slug && $real_slug !== sanitize_title( $slug ) ) {
						$out[] = array( 'warning', 'Адрес «' . $slug . '» занят другой страницей — страница «' . $title . '» создана с адресом «' . $real_slug . '».' );
					}
				}
				$id         = (int) $id;
				$ids[ $view ] = $id;
				// умолчания SEO из макета — не правка редактора, обновляем всегда
				if ( get_post_meta( $id, '_blik_seo_default', true ) !== $seo_default ) {
					update_post_meta( $id, '_blik_seo_default', wp_slash( $seo_default ) );
				}
				if ( ! empty( $p['front'] ) ) {
					$front_id = $id;
				}
			}
		}
		foreach ( $pending as $p ) {
			$out[] = array( 'warning', 'Страница вида «' . $p['view'] . '» не создана: нет родительской страницы «' . $p['parent'] . '».' );
		}

		$out[] = array( 'log', sprintf( 'Страницы: создано %d, уже были %d%s.', count( $created ), $kept, $revived ? ', восстановлено из корзины ' . count( $revived ) . ' (' . implode( ', ', $revived ) . ')' : '' ) );
		if ( $created ) {
			$out[] = array( 'log', '  новые: ' . implode( ', ', $created ) );
		}
	}

	/* --- Главная --- */
	if ( $front_id ) {
		$current = (int) get_option( 'page_on_front' );
		$valid   = 'page' === get_option( 'show_on_front' ) && $current && 'publish' === get_post_status( $current );
		if ( $first || ! $valid ) {
			if ( 'page' !== get_option( 'show_on_front' ) || $current !== $front_id ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $front_id );
				update_option( 'page_for_posts', 0 );
				$out[] = array( 'log', 'Главная страница: «' . get_the_title( $front_id ) . '».' );
			}
		}
	}

	/* --- Политика конфиденциальности и стандартное содержимое WordPress (первый запуск) --- */
	if ( $first ) {
		if ( isset( $ids['privacy'] ) ) {
			$old = (int) get_option( 'wp_page_for_privacy_policy' );
			if ( $old && $old !== $ids['privacy'] && 'draft' === get_post_status( $old ) && ! get_post_meta( $old, '_blik_view', true ) ) {
				wp_delete_post( $old, true );
			}
			update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
		}
		$dropped = array_filter(
			array(
				blik_setup_drop_default( 'post', 'hello-world' ) ? '«Привет, мир!»' : '',
				blik_setup_drop_default( 'page', 'sample-page' ) ? '«Пример страницы»' : '',
			)
		);
		if ( $dropped ) {
			$out[] = array( 'log', 'Удалено стандартное содержимое WordPress: ' . implode( ', ', $dropped ) . '.' );
		}
	}

	/* --- Решения (только при первом запуске) --- */
	if ( get_option( 'blik_setup_samples_done' ) ) {
		$out[] = array( 'log', 'Решения: пропущено — уже создавались при первом запуске.' );
	} else {
		$samples = blik_setup_read( 'samples' );
		if ( null === $samples ) {
			$out[] = array( 'warning', 'В теме нет setup/samples.php — решения не созданы.' );
		} else {
			$made = 0;
			foreach ( $samples as $s ) {
				if ( ! is_array( $s ) || empty( $s['slug'] ) || empty( $s['title'] ) ) {
					continue;
				}
				$slug = sanitize_title( (string) $s['slug'] );
				if ( get_posts(
					array(
						'post_type'      => 'blik_case',
						'name'           => $slug,
						'post_status'    => 'any',
						'posts_per_page' => 1,
						'fields'         => 'ids',
					)
				) ) {
					continue;
				}
				$tags = array_values( array_filter( array_map( static fn( $t ) => sanitize_text_field( (string) $t ), (array) ( $s['tags'] ?? array() ) ) ) );
				$id   = wp_insert_post(
					wp_slash(
						array(
							'post_type'      => 'blik_case',
							'post_status'    => 'publish',
							'post_title'     => (string) $s['title'],
							'post_name'      => $slug,
							'menu_order'     => (int) ( $s['order'] ?? 0 ),
							'comment_status' => 'closed',
							'ping_status'    => 'closed',
							'meta_input'     => array(
								'_blik_case' => array(
									'group'    => isset( blik_groups()[ $s['group'] ?? '' ] ) ? (string) $s['group'] : '',
									'summary'  => blik_typograph( blik_kses( (string) ( $s['summary'] ?? '' ) ) ),
									'tags'     => $tags,
									'cover'    => isset( blik_cover_types()[ $s['cover'] ?? '' ] ) ? (string) $s['cover'] : '',
									'seed'     => '' !== (string) ( $s['seed'] ?? '' ) ? sanitize_title( (string) $s['seed'] ) : $slug,
									'client'   => blik_typograph( blik_kses( (string) ( $s['client'] ?? '' ) ) ),
									'featured' => ! empty( $s['featured'] ),
									'badge'    => sanitize_text_field( (string) ( $s['badge'] ?? '' ) ),
								),
								'_blik_fields'       => blik_setup_case_fields( $s ),
								'_blik_seo_default'  => array(
									'title'       => '',
									'description' => (string) ( $s['seo_desc'] ?? '' ),
								),
							),
						)
					),
					true
				);
				if ( ! is_wp_error( $id ) ) {
					++$made;
				}
			}
			update_option( 'blik_setup_samples_done', 1, false );
			$out[] = array( 'log', 'Решения: создано ' . $made . '.' );
		}
	}

	/* --- Вакансии из вёрстки (только при первом запуске; черновики — на сайте не видны) --- */
	if ( get_option( 'blik_setup_vacancies_done' ) ) {
		$out[] = array( 'log', 'Черновики вакансий: пропущено — уже создавались при первом запуске.' );
	} else {
		$vacancies = blik_setup_read( 'vacancies' );
		if ( null === $vacancies ) {
			$out[] = array( 'warning', 'В теме нет setup/vacancies.php — черновики вакансий не созданы.' );
		} else {
			$made = 0;
			$line = static fn( $v ): string => blik_typograph( sanitize_text_field( is_scalar( $v ) ? (string) $v : '' ) );
			$list = static fn( $v ): string => implode( "\n", array_filter( array_map( $line, (array) $v ), 'strlen' ) );
			foreach ( $vacancies as $v ) {
				if ( ! is_array( $v ) || empty( $v['title'] ) ) {
					continue;
				}
				$id = wp_insert_post(
					wp_slash(
						array(
							'post_type'      => 'blik_vacancy',
							'post_status'    => 'draft',
							'post_title'     => sanitize_text_field( (string) $v['title'] ),
							'menu_order'     => (int) ( $v['order'] ?? 0 ),
							'comment_status' => 'closed',
							'ping_status'    => 'closed',
							'meta_input'     => array(
								'_blik_vacancy' => array(
									'group'        => isset( blik_vacancy_groups()[ $v['group'] ?? '' ] ) ? (string) $v['group'] : '',
									'format'       => $line( $v['format'] ?? '' ),
									'employment'   => $line( $v['employment'] ?? '' ),
									'salary'       => $line( $v['salary'] ?? '' ),
									'summary'      => $line( $v['summary'] ?? '' ),
									'duties'       => $list( $v['duties'] ?? array() ),
									'requirements' => $list( $v['requirements'] ?? array() ),
									'conditions'   => $list( $v['conditions'] ?? array() ),
								),
							),
						)
					),
					true
				);
				if ( ! is_wp_error( $id ) ) {
					++$made;
				}
			}
			update_option( 'blik_setup_vacancies_done', 1, false );
			$out[] = array( 'log', $made ? 'Вакансии: создано черновиков ' . $made . ' — заполните и опубликуйте в разделе «Вакансии».' : 'Вакансии: открытых нет — на «Карьере» показано «Сейчас открытых вакансий нет».' );
		}
	}

	/* --- Журнал: записи из вёрстки, каждая — один раз (удалённая редактором не вернётся) --- */
	$out = array_merge( $out, blik_setup_journal() );

	/* --- Настройки --- */
	$saved = get_option( 'blik_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();
	$fill  = blik_settings_defaults();
	$env   = array_filter( preg_split( '/[\s,;]+/', blik_env( 'LEADS_EMAIL' ) ) ?: array(), 'is_email' );

	$fill['leads_emails'] = $env ? implode( ', ', $env ) : (string) get_option( 'admin_email' );
	$added                = array();
	foreach ( $fill as $key => $value ) {
		if ( ! array_key_exists( $key, $saved ) ) {
			$saved[ $key ] = $value;
			$added[]       = $key;
		}
	}
	if ( $added ) {
		update_option( 'blik_settings', $saved );
		$out[] = array( 'log', 'Настройки: заполнены умолчания (' . count( $added ) . '); заявки приходят на ' . $saved['leads_emails'] . '.' );
	} else {
		$out[] = array( 'log', 'Настройки: без изменений.' );
	}

	/* --- Обновление содержимого (один раз на версию) --- */
	$out = array_merge( $out, blik_setup_migrate() );

	/* --- Первый запуск: индексация, часовой пояс, описание --- */
	if ( $first ) {
		update_option( 'blog_public', 1 );
		$out[] = array( 'log', 'Индексация поисковиками включена.' );
		if ( '' === (string) get_option( 'timezone_string' ) && 0.0 === (float) get_option( 'gmt_offset' ) ) {
			update_option( 'timezone_string', 'Europe/Moscow' );
			$out[] = array( 'log', 'Часовой пояс: Москва.' );
		}
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		update_option( 'blik_setup_done', time(), false );
	}

	flush_rewrite_rules( false );
	wp_cache_delete( 'view_pages', 'blik' );
	delete_transient( 'blik_todo_total' );
	$out[] = array( 'log', 'Правила адресов обновлены.' );
	return $out;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Команды сайта ПКБ БЛИК+.
	 */
	class Blik_CLI_Command {
		/**
		 * Создаёт недостающие страницы, примеры проектов (один раз) и настройки по умолчанию.
		 * Повторный запуск ничего не перезаписывает.
		 *
		 * ## EXAMPLES
		 *
		 *     wp blik setup
		 *
		 * @param array $args       Аргументы.
		 * @param array $assoc_args Параметры.
		 */
		public function setup( $args, $assoc_args ): void {
			foreach ( blik_setup_run() as [ $level, $text ] ) {
				if ( 'warning' === $level ) {
					WP_CLI::warning( $text );
				} else {
					WP_CLI::log( $text );
				}
			}
			WP_CLI::success( 'ПКБ БЛИК+: настройка завершена.' );
		}
	}
	WP_CLI::add_command( 'blik', 'Blik_CLI_Command' );
}

/**
 * Записи журнала из setup/journal.php. Каждую создаём один раз: её адрес запоминается в опции blik_setup_journal_done,
 * поэтому удалённая или переименованная редактором запись при следующем запуске не появится снова.
 * Текст записи — доверенная вёрстка темы, поэтому сохраняем его без фильтра kses (в нём классы блоков и метки {email}, {url-…}).
 */
function blik_setup_journal(): array {
	$items = blik_setup_read( 'journal' );
	if ( null === $items ) {
		return array( array( 'warning', 'В теме нет setup/journal.php — записи журнала не созданы.' ) );
	}
	$done = get_option( 'blik_setup_journal_done', array() );
	$done = is_array( $done ) ? $done : array();
	$made = array();
	$upd  = array();
	$kses = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses ) {
		kses_remove_filters();
	}
	foreach ( $items as $i => $j ) {
		if ( ! is_array( $j ) || empty( $j['slug'] ) || empty( $j['title'] ) ) {
			continue;
		}
		$slug = sanitize_title( (string) $j['slug'] );
		if ( in_array( $slug, $done, true ) ) {
			if ( blik_setup_journal_refresh( $slug, $j ) ) {
				$upd[] = '«' . $j['title'] . '»';
			}
			continue;
		}
		$exists = get_posts(
			array(
				'post_type'      => 'blik_journal',
				'name'           => $slug,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! $exists ) {
			$date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) ( $j['date'] ?? '' ) ) ? (string) $j['date'] : current_time( 'Y-m-d' );
			// порядок в ленте — как в вёрстке: у первой записи время позже
			$time = gmdate( 'H:i:s', 12 * HOUR_IN_SECONDS - (int) $i * MINUTE_IN_SECONDS );
			// дата в будущем сделала бы запись «запланированной» — тогда ставим «сейчас»
			$stamp = strtotime( $date . ' ' . $time );
			$now   = strtotime( current_time( 'mysql' ) );
			if ( false === $stamp || $stamp > $now ) {
				$date = gmdate( 'Y-m-d', $now - (int) $i * MINUTE_IN_SECONDS );
				$time = gmdate( 'H:i:s', $now - (int) $i * MINUTE_IN_SECONDS );
			}
			$id   = wp_insert_post(
				wp_slash(
					array(
						'post_type'      => 'blik_journal',
						'post_status'    => 'publish',
						'post_title'     => sanitize_text_field( (string) $j['title'] ),
						'post_name'      => $slug,
						'post_date'      => $date . ' ' . $time,
						'post_excerpt'   => sanitize_textarea_field( (string) ( $j['excerpt'] ?? '' ) ),
						'post_content'   => (string) ( $j['body'] ?? '' ),
						'comment_status' => 'closed',
						'ping_status'    => 'closed',
						'meta_input'     => array(
							'_blik_kicker'      => sanitize_text_field( (string) ( $j['kicker'] ?? '' ) ),
							'_blik_scene'       => sanitize_key( (string) ( $j['scene'] ?? '' ) ),
							'_blik_seo_default' => array(
								'title'       => '',
								'description' => (string) ( $j['seo_desc'] ?? '' ),
							),
						),
					)
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, '_blik_seed_hash', blik_setup_journal_hash( get_post( $id ) ) );
			$made[] = '«' . $j['title'] . '»';
		}
		$done[] = $slug;
	}
	if ( $kses ) {
		kses_init_filters();
	}
	update_option( 'blik_setup_journal_done', array_values( array_unique( $done ) ), false );
	$log = $made ? 'Журнал: опубликованы записи ' . implode( ', ', $made ) . '.' : 'Журнал: новых записей нет.';
	if ( $upd ) {
		$log .= ' Обновлён текст стартовых записей, которые никто не правил: ' . implode( ', ', $upd ) . '.';
	}
	return array( array( 'log', $log ) );
}

/** Отпечаток текста записи: заголовок, анонс, текст. */
function blik_setup_journal_hash( ?WP_Post $post ): string {
	return $post ? md5( $post->post_title . "\n" . $post->post_excerpt . "\n" . $post->post_content ) : '';
}

/**
 * Новая версия стартовой записи из темы заменяет старую, только если её никто не правил:
 * отпечаток совпадает с сохранённым при создании, а у записей прежних версий (без отпечатка) нет правок в истории.
 */
function blik_setup_journal_refresh( string $slug, array $j ): bool {
	$ids = get_posts(
		array(
			'post_type'      => 'blik_journal',
			'name'           => $slug,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	$post = $ids ? get_post( $ids[0] ) : null;
	if ( ! $post ) {
		return false;
	}
	$seed      = (string) get_post_meta( $post->ID, '_blik_seed_hash', true );
	$untouched = '' !== $seed ? hash_equals( $seed, blik_setup_journal_hash( $post ) ) : ! wp_get_post_revisions( $post->ID, array( 'fields' => 'ids' ) );
	$title     = sanitize_text_field( (string) $j['title'] );
	$excerpt   = sanitize_textarea_field( (string) ( $j['excerpt'] ?? '' ) );
	$body      = (string) ( $j['body'] ?? '' );
	if ( ! $untouched || ( $post->post_title === $title && $post->post_excerpt === $excerpt && $post->post_content === $body ) ) {
		return false;
	}
	$res = wp_update_post(
		wp_slash(
			array(
				'ID'           => $post->ID,
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_content' => $body,
			)
		),
		true
	);
	if ( is_wp_error( $res ) ) {
		return false;
	}
	update_post_meta( $post->ID, '_blik_kicker', sanitize_text_field( (string) ( $j['kicker'] ?? '' ) ) );
	update_post_meta( $post->ID, '_blik_scene', sanitize_key( (string) ( $j['scene'] ?? '' ) ) );
	update_post_meta( $post->ID, '_blik_seo_default', array( 'title' => '', 'description' => (string) ( $j['seo_desc'] ?? '' ) ) );
	update_post_meta( $post->ID, '_blik_seed_hash', blik_setup_journal_hash( get_post( $post->ID ) ) );
	return true;
}
