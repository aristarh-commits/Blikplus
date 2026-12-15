<?php
/**
 * Консоль и навигация: виджет «С чего начать», без шумных виджетов WordPress,
 * удобный порядок пунктов меню, без логотипа WordPress в панели.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_dashboard_setup',
	static function () {
		global $wp_meta_boxes;
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );      // события и новости WordPress
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );  // быстрый черновик
		remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );  // «На виду» — заменяет «С чего начать»
		remove_action( 'welcome_panel', 'wp_welcome_panel' );

		wp_add_dashboard_widget( 'blik_start', 'С чего начать', 'blik_dashboard_start' );

		// «С чего начать» — первым
		$normal = $wp_meta_boxes['dashboard']['normal']['core'] ?? array();
		if ( isset( $normal['blik_start'] ) ) {
			$wp_meta_boxes['dashboard']['normal']['core'] = array( 'blik_start' => $normal['blik_start'] ) + $normal; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- порядок виджетов.
		}
	},
	30
);

/** Плитка виджета. */
function blik_dashboard_tile( string $url, string $icon, string $title, string $text, string $badge = '', string $badge_class = '' ): string {
	return sprintf(
		'<a class="blik-tile" href="%1$s"><span class="blik-tile__icon dashicons %2$s" aria-hidden="true"></span><span class="blik-tile__body"><b>%3$s%4$s</b><span>%5$s</span></span></a>',
		esc_url( $url ),
		esc_attr( $icon ),
		esc_html( $title ),
		'' !== $badge ? ' <span class="blik-count ' . esc_attr( $badge_class ) . '">' . esc_html( $badge ) . '</span>' : '',
		esc_html( $text )
	);
}

/** Виджет «С чего начать». */
function blik_dashboard_start(): void {
	$tiles = array();
	if ( current_user_can( 'edit_pages' ) ) {
		$tiles[] = blik_dashboard_tile( admin_url( 'edit.php?post_type=page' ), 'dashicons-admin-page', 'Тексты страниц', 'Откройте страницу и меняйте тексты в блоке «Тексты страницы»' );
	}
	if ( blik_leads_can_manage() ) {
		$new     = blik_lead_counts()['new'];
		$tiles[] = blik_dashboard_tile( admin_url( 'edit.php?post_type=blik_lead' . ( $new ? '&blik_status=new' : '' ) ), 'dashicons-email-alt', 'Заявки', $new ? 'Есть новые — ответьте клиентам' : 'Все заявки с сайта, статусы, выгрузка в Excel', $new ? (string) $new : '', 'is-hot' );
	}
	if ( current_user_can( 'edit_posts' ) ) {
		$cases   = (int) ( wp_count_posts( 'blik_case' )->publish ?? 0 );
		$vacs    = (int) ( wp_count_posts( 'blik_vacancy' )->publish ?? 0 );
		$tiles[] = blik_dashboard_tile( admin_url( 'edit.php?post_type=blik_case' ), 'dashicons-portfolio', 'Решения', 'Карточки на странице «Решения»: ' . $cases . ' ' . blik_plural( $cases, 'опубликовано', 'опубликовано', 'опубликовано' ) );
		$tiles[] = blik_dashboard_tile( admin_url( 'edit.php?post_type=blik_vacancy' ), 'dashicons-id-alt', 'Вакансии', $vacs ? 'На странице «Карьера»: ' . $vacs : 'Пока нет — на сайте: «Сейчас открытых вакансий нет»' );
	}
	if ( current_user_can( 'edit_pages' ) ) {
		$tiles[] = blik_dashboard_tile( admin_url( 'admin.php?page=blik-globals' ), 'dashicons-align-wide', 'Общие блоки', 'Шапка, меню, подвал, форма заявки, страница 404' );
	}
	if ( current_user_can( 'edit_pages' ) ) {
		$todo    = function_exists( 'blik_todo_total' ) ? blik_todo_total() : 0;
		$tiles[] = blik_dashboard_tile( admin_url( 'admin.php?page=blik-todo' ), 'dashicons-flag', 'Что заполнить', $todo ? 'Заглушки, которые ждут настоящих данных' : 'Все заглушки заполнены', $todo ? (string) $todo : '✓', $todo ? 'is-warn' : 'is-ok' );
	}
	if ( current_user_can( 'manage_options' ) ) {
		$tiles[] = blik_dashboard_tile( admin_url( 'admin.php?page=blik-settings' ), 'dashicons-admin-generic', 'Настройки', 'Телефон и почта, куда слать заявки, Telegram, Метрика' );
	}
	echo '<div class="blik-tiles">' . implode( '', $tiles ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- плитки собраны с экранированием.
	echo '<p class="blik-widget-foot"><a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">Открыть сайт ↗</a></p>';
}

/* ---------- Порядок меню ---------- */

add_filter( 'custom_menu_order', '__return_true' );
add_filter(
	'menu_order',
	static function ( $order ) {
		$order = (array) $order;
		$first = array(
			'index.php',
			'edit.php?post_type=blik_lead',
			'separator1',
			'edit.php?post_type=page',
			'edit.php?post_type=blik_case',
			'edit.php?post_type=blik_vacancy',
			'upload.php',
			'blik-globals',
			'separator2',
		);
		$head  = array_values( array_filter( $first, static fn( $slug ) => in_array( $slug, $order, true ) ) );
		return array_merge( $head, array_values( array_diff( $order, $head ) ) );
	}
);

// «Консоль → Обновления» не нужна: ядро и тема обновляются вместе с образом Docker (см. security.php)
add_action(
	'admin_menu',
	static function () {
		remove_submenu_page( 'index.php', 'update-core.php' );
	},
	999
);

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		$bar->remove_node( 'wp-logo' );
	},
	999
);

add_filter(
	'admin_footer_text',
	static fn() => '<span class="blik-footer">ПКБ&nbsp;БЛИК+ · управление сайтом</span>'
);

// заголовок вкладки браузера: «Заявки ‹ ПКБ БЛИК+», без «— WordPress»
$blik_strip_wp_title = static fn( $title ) => preg_replace( '/\s*(?:&#8212;|&mdash;|—)\s*WordPress\s*$/u', '', (string) $title ) ?? $title;
add_filter( 'admin_title', $blik_strip_wp_title );
add_filter( 'login_title', $blik_strip_wp_title );
unset( $blik_strip_wp_title );
