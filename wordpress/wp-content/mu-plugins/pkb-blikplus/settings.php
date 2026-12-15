<?php
/**
 * Меню «ПКБ БЛИК+» в админке и страница «Настройки» с вкладками:
 * контакты, заявки и уведомления, почта, аналитика и код.
 * Сохранение — один обработчик admin-post с проверкой nonce и права manage_options.
 */

defined( 'ABSPATH' ) || exit;

/** Значок меню: искра ✦ — «плюс» из логотипа. */
function blik_menu_icon(): string {
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="black" d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>';
	return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions -- значок меню.
}

add_action(
	'admin_menu',
	static function () {
		add_menu_page( 'ПКБ БЛИК+', 'ПКБ&nbsp;БЛИК+', 'edit_pages', 'blik-globals', 'blik_globals_page', blik_menu_icon(), 26 );
		add_submenu_page( 'blik-globals', 'Общие блоки', 'Общие блоки', 'edit_pages', 'blik-globals', 'blik_globals_page' );
		add_submenu_page( 'blik-globals', 'Что заполнить', 'Что заполнить', 'edit_pages', 'blik-todo', 'blik_todo_page' );
		add_submenu_page( 'blik-globals', 'Настройки', 'Настройки', 'manage_options', 'blik-settings', 'blik_settings_page' );
	}
);

/** Шапка страниц плагина. */
function blik_page_header( string $title, string $lead = '' ): void {
	echo '<header class="blik-head">';
	echo '<p class="blik-head__brand"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>ПКБ&nbsp;БЛИК+</p>';
	echo '<h1 class="blik-head__title">' . esc_html( $title ) . '</h1>';
	if ( '' !== $lead ) {
		echo '<p class="blik-head__lead">' . wp_kses( $lead, array( 'a' => array( 'href' => true ), 'b' => array(), 'code' => array(), 'br' => array() ) ) . '</p>';
	}
	echo '</header>';
	echo '<hr class="wp-header-end">';
}

/** Вкладки страницы «Настройки». */
function blik_settings_tabs(): array {
	return array(
		'contacts' => 'Контакты',
		'leads'    => 'Заявки и уведомления',
		'mail'     => 'Почта',
		'code'     => 'Аналитика и код',
	);
}

add_action(
	'admin_enqueue_scripts',
	static function ( string $hook ) {
		if ( str_contains( $hook, 'blik-settings' ) ) {
			blik_fe_enqueue();
		}
	}
);

/** Строка формы настроек. */
function blik_settings_row( string $id, string $label, string $control, string $hint = '' ): void {
	echo '<div class="blik-row">';
	echo '<label class="blik-row__label" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
	echo '<div class="blik-row__control">' . $control; // phpcs:ignore WordPress.Security.EscapeOutput -- элементы формы собраны с экранированием ниже.
	if ( '' !== $hint ) {
		// label и input — для галочек «удалить пароль» / «удалить токен» в подсказке (без них галочки вырезались)
		$allowed = array(
			'a'     => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
			'b'     => array(),
			'code'  => array(),
			'br'    => array(),
			'label' => array( 'class' => true ),
			'input' => array(
				'type'  => true,
				'name'  => true,
				'value' => true,
			),
		);
		echo '<p class="blik-row__hint">' . wp_kses( $hint, $allowed ) . '</p>';
	}
	echo '</div></div>';
}

/** Поле ввода настроек. */
function blik_settings_input( string $key, string $value, array $attrs = array() ): string {
	$attrs = array_merge(
		array(
			'type'  => 'text',
			'id'    => 'blik-' . $key,
			'name'  => 'blik[' . $key . ']',
			'value' => $value,
			'class' => 'regular-text',
		),
		$attrs
	);
	$html = '<input';
	foreach ( $attrs as $name => $val ) {
		if ( true === $val ) {
			$html .= ' ' . esc_attr( $name );
		} elseif ( false !== $val && null !== $val ) {
			$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $val ) . '"';
		}
	}
	return $html . '>';
}

/** Страница «Настройки». */
function blik_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Недостаточно прав.', 403 );
	}
	$tabs = blik_settings_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'contacts'; // phpcs:ignore WordPress.Security.NonceVerification -- только выбор вкладки.
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'contacts';
	$s    = blik_settings();

	echo '<div class="wrap blik-wrap">';
	blik_page_header( 'Настройки', 'Контакты на сайте, куда приходят заявки, почта и счётчик посещаемости.' );

	echo '<nav class="blik-tabs" aria-label="Разделы настроек">';
	foreach ( $tabs as $key => $label ) {
		printf(
			'<a href="%1$s" class="blik-tabs__tab%2$s"%3$s>%4$s</a>',
			esc_url( admin_url( 'admin.php?page=blik-settings&tab=' . $key ) ),
			$key === $tab ? ' is-active' : '',
			$key === $tab ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '</nav>';

	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="blik-form" autocomplete="off">';
	// кнопка по умолчанию для Enter — «Сохранить», а не «Отправить тест»
	echo '<button type="submit" name="blik_do" value="save" class="blik-sr" tabindex="-1" aria-hidden="true">Сохранить</button>';
	wp_nonce_field( 'blik_settings' );
	echo '<input type="hidden" name="action" value="blik_save_settings">';
	echo '<input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';

	call_user_func( 'blik_settings_tab_' . $tab, $s );

	echo '<p class="blik-form__submit"><button type="submit" name="blik_do" value="save" class="button button-primary button-hero">Сохранить</button></p>';
	echo '</form></div>';
}

/** Вкладка «Контакты». */
function blik_settings_tab_contacts( array $s ): void {
	echo '<section class="blik-card"><h2 class="blik-card__title">Контакты на сайте</h2>';
	blik_settings_row(
		'blik-phone',
		'Телефон',
		blik_settings_input( 'phone', (string) $s['phone'], array( 'placeholder' => blik_settings_defaults()['phone'], 'inputmode' => 'tel' ) ),
		'Так номер будет написан на сайте. Ссылка для звонка соберётся сама: <code>' . esc_html( blik_phone_href() ) . '</code>.'
	);
	blik_settings_row(
		'blik-email',
		'Почта',
		blik_settings_input( 'email', (string) $s['email'], array( 'type' => 'email', 'placeholder' => blik_settings_defaults()['email'] ) ),
		'Показывается на сайте. В текстах страниц вместо <code>{phone}</code> и <code>{email}</code> подставляются эти значения.'
	);
	echo '</section>';
}

/** Вкладка «Заявки и уведомления». */
function blik_settings_tab_leads( array $s ): void {
	echo '<section class="blik-card"><h2 class="blik-card__title">Письма о заявках</h2>';
	blik_settings_row(
		'blik-leads_emails',
		'Куда присылать заявки',
		blik_settings_input( 'leads_emails', (string) $s['leads_emails'], array( 'class' => 'large-text', 'placeholder' => get_option( 'admin_email' ) ) ),
		'Один или несколько адресов через запятую. Если пусто — письма уходят администратору сайта (' . esc_html( (string) get_option( 'admin_email' ) ) . '). В письме можно нажать «Ответить» — ответ уйдёт клиенту.'
	);
	echo '</section>';

	echo '<section class="blik-card"><h2 class="blik-card__title">Telegram</h2>';
	// сохранённый токен в страницу не выводим (как пароль SMTP): видны только номер бота и последние знаки
	$token = (string) $s['tg_token'];
	$saved = '' !== $token ? ( preg_match( '/^(\d+):/', $token, $m ) ? $m[1] . ':' : '' ) . '…' . substr( $token, -4 ) : '';
	blik_settings_row(
		'blik-tg_token',
		'Токен бота',
		'<span class="blik-secret">' . blik_settings_input(
			'tg_token',
			'',
			array(
				'type'         => 'password',
				'class'        => 'large-text code',
				'autocomplete' => 'new-password',
				'placeholder'  => '' !== $saved ? $saved . ' — сохранён' : '123456789:AA…',
				'spellcheck'   => 'false',
			)
		) . '<button type="button" class="button blik-secret__toggle" data-blik-reveal="blik-tg_token">Показать</button></span>',
		'' !== $saved
			? 'Токен сохранён. Оставьте поле пустым, чтобы его не менять. <label class="blik-inline"><input type="checkbox" name="blik[tg_token_clear]" value="1"> удалить токен</label>'
			: 'Создайте бота у <b>@BotFather</b> в Telegram и вставьте сюда токен, который он выдаст.'
	);
	blik_settings_row(
		'blik-tg_chat',
		'ID чата',
		blik_settings_input( 'tg_chat', (string) $s['tg_chat'], array( 'placeholder' => '-1001234567890', 'class' => 'regular-text code' ) ),
		'Добавьте бота в чат или группу, куда должны приходить заявки, и укажите ID чата. У групп он начинается с минуса. Узнать ID можно, например, у бота <b>@userinfobot</b>.'
	);
	echo '<div class="blik-row blik-row--action"><span class="blik-row__label"></span><div class="blik-row__control"><button type="submit" name="blik_do" value="test_telegram" class="button">Сохранить и отправить тест в Telegram</button></div></div>';
	echo '</section>';

	echo '<section class="blik-card"><h2 class="blik-card__title">CRM (webhook)</h2>';
	blik_settings_row(
		'blik-webhook',
		'Адрес webhook',
		blik_settings_input( 'webhook', (string) $s['webhook'], array( 'type' => 'url', 'class' => 'large-text code', 'placeholder' => 'https://…' ) ),
		'Необязательно. Каждая заявка уйдёт сюда POST-запросом в формате JSON — так её можно передать в CRM. Ожидание ответа — до 5 секунд.'
	);
	echo '<div class="blik-row blik-row--action"><span class="blik-row__label"></span><div class="blik-row__control"><button type="submit" name="blik_do" value="test_webhook" class="button">Сохранить и отправить тестовую заявку</button></div></div>';
	echo '</section>';

	echo '<section class="blik-card"><h2 class="blik-card__title">Хранение</h2>';
	blik_settings_row(
		'blik-retention_months',
		'Хранить заявки',
		blik_settings_input( 'retention_months', (string) (int) $s['retention_months'], array( 'type' => 'number', 'min' => '0', 'max' => '120', 'step' => '1', 'class' => 'small-text' ) ) . ' <span class="blik-unit">мес.</span>',
		'Заявки старше этого срока удаляются автоматически раз в сутки. <b>0</b> — не удалять. Срок указан в политике обработки персональных данных: меняйте их вместе.'
	);
	echo '</section>';
}

/** Вкладка «Почта». */
function blik_settings_tab_mail( array $s ): void {
	$env      = blik_mail_env();
	$env_smtp = '' !== $env['host'];

	echo '<section class="blik-card"><h2 class="blik-card__title">Сервер исходящей почты (SMTP)</h2>';
	if ( $env_smtp ) {
		echo '<div class="blik-callout blik-callout--info"><p><b>Почта настроена на сервере</b> (переменные окружения <code>SMTP_*</code> в файле <code>.env</code>). Они важнее настроек ниже, поэтому поля только для просмотра.</p></div>';
		$secure = array(
			''    => 'нет',
			'ssl' => 'SSL',
			'tls' => 'TLS',
		);
		$rows   = array(
			'Сервер'       => $env['host'],
			'Порт'         => '' !== $env['port'] ? $env['port'] : 'по умолчанию',
			'Шифрование'   => $secure[ $env['secure'] ] ?? $env['secure'],
			'Пользователь' => '' !== $env['user'] ? $env['user'] : 'без входа',
			'Пароль'       => '' !== $env['pass'] ? 'задан' : 'не задан',
		);
		echo '<dl class="blik-dl">';
		foreach ( $rows as $label => $value ) {
			echo '<dt>' . esc_html( $label ) . '</dt><dd><code>' . esc_html( $value ) . '</code></dd>';
		}
		echo '</dl>';
	} else {
		echo '<div class="blik-callout"><p>Без SMTP сайт отправляет письма сам — такие письма часто попадают в спам или не доходят. Укажите почтовый ящик, с которого сайт будет отправлять письма (например, отдельный ящик на Яндекс 360: сервер <code>smtp.yandex.ru</code>, порт <code>465</code>, SSL, пароль приложения).</p></div>';
		blik_settings_row( 'blik-smtp_host', 'Сервер', blik_settings_input( 'smtp_host', (string) $s['smtp_host'], array( 'placeholder' => 'smtp.yandex.ru', 'class' => 'regular-text code' ) ) );
		blik_settings_row( 'blik-smtp_port', 'Порт', blik_settings_input( 'smtp_port', (string) $s['smtp_port'], array( 'type' => 'number', 'min' => '1', 'max' => '65535', 'placeholder' => '465', 'class' => 'small-text' ) ) );
		$options = '';
		foreach ( array(
			''    => 'Нет',
			'ssl' => 'SSL (обычно порт 465)',
			'tls' => 'TLS / STARTTLS (обычно порт 587)',
		) as $value => $label ) {
			$options .= '<option value="' . esc_attr( $value ) . '"' . selected( (string) $s['smtp_secure'], $value, false ) . '>' . esc_html( $label ) . '</option>';
		}
		blik_settings_row( 'blik-smtp_secure', 'Шифрование', '<select id="blik-smtp_secure" name="blik[smtp_secure]">' . $options . '</select>' );
		blik_settings_row( 'blik-smtp_user', 'Логин', blik_settings_input( 'smtp_user', (string) $s['smtp_user'], array( 'placeholder' => 'site@example.ru', 'class' => 'regular-text code' ) ) );
		blik_settings_row(
			'blik-smtp_pass',
			'Пароль',
			blik_settings_input(
				'smtp_pass',
				'',
				array(
					'type'         => 'password',
					'autocomplete' => 'new-password',
					'placeholder'  => '' !== (string) $s['smtp_pass'] ? '•••••••• сохранён' : '',
				)
			),
			'' !== (string) $s['smtp_pass'] ? 'Пароль сохранён. Оставьте поле пустым, чтобы его не менять. <label class="blik-inline"><input type="checkbox" name="blik[smtp_pass_clear]" value="1"> удалить пароль</label>' : 'Для Яндекса и Mail.ru нужен «пароль приложения», а не пароль от ящика.'
		);
	}
	echo '</section>';

	echo '<section class="blik-card"><h2 class="blik-card__title">Отправитель</h2>';
	if ( '' !== $env['from'] ) {
		blik_settings_row( 'blik-mail_from', 'Адрес отправителя', '<code>' . esc_html( $env['from'] ) . '</code>', 'Задан на сервере (MAIL_FROM).' );
	} else {
		blik_settings_row( 'blik-mail_from', 'Адрес отправителя', blik_settings_input( 'mail_from', (string) $s['mail_from'], array( 'type' => 'email', 'placeholder' => blik_mail_default_from() ) ), 'Обычно совпадает с логином SMTP — иначе почтовый сервер может не принять письмо.' );
	}
	if ( '' !== $env['from_name'] ) {
		blik_settings_row( 'blik-mail_from_name', 'Имя отправителя', '<code>' . esc_html( $env['from_name'] ) . '</code>', 'Задано на сервере (MAIL_FROM_NAME).' );
	} else {
		blik_settings_row( 'blik-mail_from_name', 'Имя отправителя', blik_settings_input( 'mail_from_name', (string) $s['mail_from_name'], array( 'placeholder' => blik_brand() ) ) );
	}
	echo '</section>';

	$user = wp_get_current_user();
	echo '<section class="blik-card"><h2 class="blik-card__title">Проверка</h2>';
	blik_settings_row(
		'blik-test_to',
		'Отправить тестовое письмо на',
		'<span class="blik-inline-form">' . blik_settings_input( 'test_to', (string) $user->user_email, array( 'type' => 'email', 'name' => 'blik_test_to' ) ) . ' <button type="submit" name="blik_do" value="test_mail" class="button">Сохранить и отправить тестовое письмо</button></span>',
		'Если письмо не пришло за пару минут — проверьте папку «Спам» и настройки выше.'
	);
	echo '</section>';
}

/** Вкладка «Аналитика и код». */
function blik_settings_tab_code( array $s ): void {
	echo '<section class="blik-card"><h2 class="blik-card__title">Яндекс Метрика</h2>';
	blik_settings_row(
		'blik-metrika',
		'Номер счётчика',
		blik_settings_input( 'metrika', (string) $s['metrika'], array( 'inputmode' => 'numeric', 'placeholder' => '12345678', 'class' => 'regular-text code' ) ),
		'Только цифры, например <code>12345678</code> — в Метрике: «Настройки → Счётчик». Счётчик подключится сам, с Вебвизором и картой кликов. После успешной отправки заявки засчитывается цель <code>lead</code>: создайте в Метрике цель «JavaScript-событие» с идентификатором <b>lead</b>.'
	);
	echo '</section>';

	echo '<section class="blik-card"><h2 class="blik-card__title">Свой код</h2>';
	if ( current_user_can( 'unfiltered_html' ) ) {
		echo '<div class="blik-callout"><p>Для кодов подтверждения и счётчиков других сервисов. Код вставляется как есть — ошибка в нём может сломать сайт.</p></div>';
		blik_settings_row( 'blik-head_code', 'В <head>', '<textarea id="blik-head_code" name="blik[head_code]" rows="6" class="large-text code" spellcheck="false">' . esc_textarea( (string) $s['head_code'] ) . '</textarea>' );
		blik_settings_row( 'blik-body_code', 'В начало <body>', '<textarea id="blik-body_code" name="blik[body_code]" rows="6" class="large-text code" spellcheck="false">' . esc_textarea( (string) $s['body_code'] ) . '</textarea>' );
	} else {
		echo '<div class="blik-callout"><p>Вставлять свой код может только администратор с правом на произвольный HTML.</p></div>';
	}
	echo '</section>';
}

/* ---------- Сохранение ---------- */

add_action( 'admin_post_blik_save_settings', 'blik_settings_save' );

/** Обработчик формы настроек: сохраняет поля текущей вкладки и при необходимости запускает проверку. */
function blik_settings_save(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Недостаточно прав.', 403 );
	}
	check_admin_referer( 'blik_settings' );

	$tabs = blik_settings_tabs();
	$tab  = isset( $_POST['tab'] ) ? sanitize_key( wp_unslash( $_POST['tab'] ) ) : '';
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'contacts';
	$in   = isset( $_POST['blik'] ) && is_array( $_POST['blik'] ) ? wp_unslash( $_POST['blik'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается поштучно ниже.
	$str  = static fn( string $key ): string => isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? trim( (string) $in[ $key ] ) : '';
	$new  = array();

	switch ( $tab ) {
		case 'contacts':
			$phone = sanitize_text_field( $str( 'phone' ) );
			// дефис между цифрами — неразрывный, чтобы номер не переносился
			$new['phone'] = preg_replace( '/(?<=\d)-(?=\d)/u', "\u{2011}", $phone ) ?? $phone;
			$email        = sanitize_email( $str( 'email' ) );
			if ( '' !== $str( 'email' ) && ! is_email( $email ) ) {
				blik_flash( 'Почта указана с ошибкой — оставили прежнюю.', 'error' );
			} else {
				$new['email'] = $email;
			}
			break;

		case 'leads':
			$good = array();
			$bad  = array();
			foreach ( preg_split( '/[\s,;]+/', $str( 'leads_emails' ) ) ?: array() as $addr ) {
				if ( '' === $addr ) {
					continue;
				}
				if ( is_email( $addr ) ) {
					$good[] = sanitize_email( $addr );
				} else {
					$bad[] = $addr;
				}
			}
			if ( $bad ) {
				blik_flash( 'Не похожи на адреса почты и не сохранены: <b>' . esc_html( implode( ', ', $bad ) ) . '</b>', 'warning' );
			}
			$new['leads_emails'] = implode( ', ', array_unique( $good ) );

			// пустое поле — токен не меняется (сохранённый в форму не выводится), галочка — удалить
			$token = preg_replace( '/\s+/', '', $str( 'tg_token' ) ) ?? '';
			if ( '' !== $str( 'tg_token_clear' ) ) {
				$new['tg_token'] = '';
			} elseif ( '' !== $token ) {
				$new['tg_token'] = sanitize_text_field( $token );
				if ( ! preg_match( '/^\d+:[A-Za-z0-9_-]{20,}$/', $token ) ) {
					blik_flash( 'Токен Telegram выглядит необычно — проверьте, что скопировали его целиком.', 'warning' );
				}
			}
			$chat           = preg_replace( '/\s+/', '', $str( 'tg_chat' ) ) ?? '';
			$new['tg_chat'] = preg_match( '/^(-?\d+|@[A-Za-z0-9_]{4,})$/', $chat ) ? $chat : '';
			if ( '' !== $chat && '' === $new['tg_chat'] ) {
				blik_flash( 'ID чата Telegram — это число (у групп с минусом) или @имя канала. Значение не сохранено.', 'error' );
			}

			$hook = esc_url_raw( $str( 'webhook' ), array( 'http', 'https' ) );
			if ( '' !== $str( 'webhook' ) && '' === $hook ) {
				blik_flash( 'Адрес webhook должен начинаться с https:// или http://. Значение не сохранено.', 'error' );
			} elseif ( '' !== $hook && ! wp_http_validate_url( $hook ) ) {
				// внутренние адреса (localhost, сеть Docker, 169.254.169.254) и нестандартные порты запрещены — защита от SSRF
				blik_flash( 'Адрес webhook должен вести на внешний сервер (не localhost и не внутреннюю сеть), порт 80, 443 или 8080. Значение не сохранено.', 'error' );
				$hook = '';
			}
			$new['webhook']          = $hook;
			$new['retention_months'] = max( 0, min( 120, absint( $str( 'retention_months' ) ) ) );
			break;

		case 'mail':
			if ( '' === blik_mail_env()['host'] ) {
				$new['smtp_host']   = preg_replace( '/[^A-Za-z0-9.\-:\[\]]/', '', $str( 'smtp_host' ) ) ?? '';
				$port               = absint( $str( 'smtp_port' ) );
				$new['smtp_port']   = ( $port > 0 && $port < 65536 ) ? (string) $port : '';
				$new['smtp_secure'] = in_array( $str( 'smtp_secure' ), array( 'ssl', 'tls' ), true ) ? $str( 'smtp_secure' ) : '';
				$new['smtp_user']   = sanitize_text_field( $str( 'smtp_user' ) );
				if ( '' !== $str( 'smtp_pass_clear' ) ) {
					$new['smtp_pass'] = '';
				} elseif ( isset( $in['smtp_pass'] ) && is_string( $in['smtp_pass'] ) && '' !== $in['smtp_pass'] ) {
					$new['smtp_pass'] = $in['smtp_pass']; // пароль храним как есть: он может содержать любые символы
				}
			}
			if ( '' === blik_mail_env()['from'] && isset( $in['mail_from'] ) ) {
				$from = sanitize_email( $str( 'mail_from' ) );
				if ( '' !== $str( 'mail_from' ) && ! is_email( $from ) ) {
					blik_flash( 'Адрес отправителя указан с ошибкой — оставили прежний.', 'error' );
				} else {
					$new['mail_from'] = $from;
				}
			}
			if ( '' === blik_mail_env()['from_name'] && isset( $in['mail_from_name'] ) ) {
				$new['mail_from_name'] = sanitize_text_field( $str( 'mail_from_name' ) );
			}
			break;

		case 'code':
			$new['metrika'] = preg_replace( '/\D+/', '', $str( 'metrika' ) ) ?? '';
			if ( current_user_can( 'unfiltered_html' ) ) {
				$new['head_code'] = isset( $in['head_code'] ) && is_string( $in['head_code'] ) ? trim( $in['head_code'] ) : '';
				$new['body_code'] = isset( $in['body_code'] ) && is_string( $in['body_code'] ) ? trim( $in['body_code'] ) : '';
			}
			break;
	}

	blik_settings_update( $new );

	$do = isset( $_POST['blik_do'] ) ? sanitize_key( wp_unslash( $_POST['blik_do'] ) ) : 'save';
	if ( 'test_telegram' === $do ) {
		$s = blik_settings();
		if ( '' === $s['tg_token'] || '' === $s['tg_chat'] ) {
			blik_flash( 'Сохранено. Для проверки заполните токен бота и ID чата.', 'warning' );
		} else {
			$res = blik_tg_send( (string) $s['tg_token'], (string) $s['tg_chat'], '✦ <b>Проверка связи</b>' . "\n" . 'Уведомления о заявках с сайта ' . esc_html( blik_brand() ) . ' будут приходить сюда.' );
			blik_flash( $res['ok'] ? 'Сохранено. Тестовое сообщение отправлено в Telegram.' : 'Сохранено, но Telegram ответил ошибкой: <b>' . esc_html( $res['message'] ) . '</b>', $res['ok'] ? 'success' : 'error' );
		}
	} elseif ( 'test_webhook' === $do ) {
		$url = (string) blik_settings()['webhook'];
		if ( '' === $url ) {
			blik_flash( 'Сохранено. Для проверки укажите адрес webhook.', 'warning' );
		} else {
			$res = blik_webhook_post( $url, blik_lead_payload( blik_lead_sample(), true ) );
			blik_flash( $res['ok'] ? 'Сохранено. Тестовая заявка отправлена: ' . esc_html( $res['message'] ) . '.' : 'Сохранено, но отправить не получилось: <b>' . esc_html( $res['message'] ) . '</b>', $res['ok'] ? 'success' : 'error' );
		}
	} elseif ( 'test_mail' === $do ) {
		$to = isset( $_POST['blik_test_to'] ) ? sanitize_email( wp_unslash( $_POST['blik_test_to'] ) ) : '';
		if ( ! is_email( $to ) ) {
			blik_flash( 'Сохранено. Укажите адрес, куда отправить тестовое письмо.', 'warning' );
		} else {
			$res = blik_mail_test( $to );
			blik_flash( $res['ok'] ? 'Сохранено. Тестовое письмо отправлено на <b>' . esc_html( $to ) . '</b>.' : 'Сохранено, но письмо не отправилось: <b>' . esc_html( $res['message'] ) . '</b>', $res['ok'] ? 'success' : 'error' );
		}
	} else {
		blik_flash( 'Настройки сохранены.' );
	}

	wp_safe_redirect( admin_url( 'admin.php?page=blik-settings&tab=' . $tab ) );
	exit;
}
