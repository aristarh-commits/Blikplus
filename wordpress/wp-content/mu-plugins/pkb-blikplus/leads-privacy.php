<?php
/**
 * Персональные данные в заявках: автоудаление старых заявок (раз в сутки, срок — в настройках)
 * и инструменты WordPress «Экспорт / Удаление персональных данных» по адресу почты.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		if ( ! wp_installing() && ! wp_next_scheduled( 'blik_leads_retention' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'blik_leads_retention' );
		}
	}
);

add_action( 'blik_leads_retention', 'blik_leads_retention_run' );

/** Удалить заявки старше срока хранения. Возвращает число удалённых. */
function blik_leads_retention_run(): int {
	$months = (int) blik_opt( 'retention_months', 0 );
	if ( $months <= 0 ) {
		return 0;
	}
	$before  = gmdate( 'Y-m-d H:i:s', strtotime( '-' . $months . ' months' ) );
	$deleted = 0;
	do {
		$ids = get_posts(
			array(
				'post_type'        => 'blik_lead',
				'post_status'      => array( 'publish', 'trash' ), // и из корзины: там тоже персональные данные
				'posts_per_page'   => 200,
				'fields'           => 'ids',
				'suppress_filters' => true,
				'date_query'       => array(
					array(
						'column' => 'post_date_gmt',
						'before' => $before,
					),
				),
			)
		);
		foreach ( $ids as $id ) {
			if ( wp_delete_post( (int) $id, true ) ) {
				++$deleted;
			}
		}
	} while ( count( $ids ) === 200 );
	if ( $deleted ) {
		wp_cache_delete( 'lead_counts', 'blik' );
	}
	return $deleted;
}

/** Заявки с этим адресом почты. */
function blik_leads_by_email( string $email, int $page = 1, int $per_page = 50 ): array {
	if ( ! is_email( $email ) ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'      => 'blik_lead',
			'post_status'    => array( 'publish', 'trash' ), // и из корзины: там тоже персональные данные
			'posts_per_page' => $per_page,
			'paged'          => max( 1, $page ),
			'fields'         => 'ids',
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'meta_key'       => 'email', // phpcs:ignore WordPress.DB.SlowDBQuery -- инструмент приватности, редкий запрос.
			'meta_value'     => $email, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

add_filter(
	'wp_privacy_personal_data_exporters',
	static function ( $exporters ) {
		$exporters['blik-leads'] = array(
			'exporter_friendly_name' => 'Заявки с сайта',
			'callback'               => static function ( $email, $page = 1 ) {
				$items = array();
				$ids   = blik_leads_by_email( (string) $email, (int) $page );
				foreach ( $ids as $id ) {
					$l    = blik_lead_get( (int) $id );
					$data = array(
						array(
							'name'  => 'Дата',
							'value' => wp_date( 'd.m.Y H:i', (int) $l['date'] ),
						),
						array(
							'name'  => 'Имя',
							'value' => $l['name'],
						),
						array(
							'name'  => 'Компания',
							'value' => $l['company'],
						),
						array(
							'name'  => 'Телефон',
							'value' => $l['phone_human'],
						),
						array(
							'name'  => 'E-mail',
							'value' => $l['email'],
						),
						array(
							'name'  => 'Тема',
							'value' => $l['topic_name'],
						),
						array(
							'name'  => 'Вакансия',
							'value' => $l['vacancy'],
						),
						array(
							'name'  => 'Сообщение',
							'value' => $l['message'],
						),
						array(
							'name'  => 'Страница',
							'value' => $l['page'],
						),
					);
					$items[] = array(
						'group_id'    => 'blik-leads',
						'group_label' => 'Заявки с сайта',
						'item_id'     => 'blik-lead-' . $id,
						'data'        => array_values( array_filter( $data, static fn( $row ) => '' !== (string) $row['value'] ) ),
					);
				}
				return array(
					'data' => $items,
					'done' => count( $ids ) < 50,
				);
			},
		);
		return $exporters;
	}
);

add_filter(
	'wp_privacy_personal_data_erasers',
	static function ( $erasers ) {
		$erasers['blik-leads'] = array(
			'eraser_friendly_name' => 'Заявки с сайта',
			'callback'             => static function ( $email, $page = 1 ) {
				// удаляем всегда первую страницу: после удаления список сдвигается
				$ids     = blik_leads_by_email( (string) $email, 1 );
				$removed = false;
				foreach ( $ids as $id ) {
					if ( wp_delete_post( (int) $id, true ) ) {
						$removed = true;
					}
				}
				wp_cache_delete( 'lead_counts', 'blik' );
				return array(
					'items_removed'  => $removed,
					'items_retained' => false,
					'messages'       => $removed ? array( 'Заявки с этим адресом удалены.' ) : array(),
					'done'           => count( $ids ) < 50,
				);
			},
		);
		return $erasers;
	}
);
