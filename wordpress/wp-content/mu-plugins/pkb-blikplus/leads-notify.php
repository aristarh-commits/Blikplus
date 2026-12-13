<?php
/**
 * Уведомления о заявке: письмо (Reply-To — почта клиента), Telegram, webhook в CRM.
 * Каждое уведомление — отдельно; ошибка пишется в мета notify_log и не теряет заявку.
 */

defined( 'ABSPATH' ) || exit;

/** Отправить все настроенные уведомления о заявке. */
function blik_lead_notify( int $post_id ): void {
	$lead     = blik_lead_get( $post_id );
	$channels = array(
		'email'    => 'blik_notify_email',
		'telegram' => 'blik_notify_telegram',
		'webhook'  => 'blik_notify_webhook',
	);
	foreach ( $channels as $channel => $callback ) {
		try {
			$res = $callback( $lead );
			if ( is_array( $res ) ) {
				blik_notify_log( $post_id, $channel, (bool) $res['ok'], (string) $res['message'] );
			}
		} catch ( \Throwable $e ) {
			blik_notify_log( $post_id, $channel, false, $e->getMessage() );
		}
	}
}

/** Записать результат уведомления в журнал заявки (последние 30 записей). */
function blik_notify_log( int $post_id, string $channel, bool $ok, string $message ): void {
	$log   = get_post_meta( $post_id, 'notify_log', true );
	$log   = is_array( $log ) ? $log : array();
	$log[] = array(
		't'       => time(),
		'channel' => $channel,
		'ok'      => $ok,
		'message' => mb_substr( $message, 0, 500 ),
	);
	update_post_meta( $post_id, 'notify_log', wp_slash( array_slice( $log, -30 ) ) );
	if ( ! $ok ) {
		error_log( sprintf( '[ПКБ БЛИК+] Уведомление о заявке #%d (%s) не отправлено: %s', $post_id, $channel, $message ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
}

/** Названия каналов уведомлений. */
function blik_notify_channels(): array {
	return array(
		'email'    => 'Письмо',
		'telegram' => 'Telegram',
		'webhook'  => 'CRM (webhook)',
	);
}

/** Адреса для писем о заявках. */
function blik_leads_recipients(): array {
	$list = array();
	foreach ( preg_split( '/[\s,;]+/', (string) blik_opt( 'leads_emails' ) ) ?: array() as $addr ) {
		if ( is_email( $addr ) ) {
			$list[] = $addr;
		}
	}
	if ( ! $list ) {
		$list[] = (string) get_option( 'admin_email' );
	}
	return array_values( array_unique( $list ) );
}

/** Ссылка на заявку в админке. */
function blik_lead_admin_url( int $post_id ): string {
	return $post_id ? admin_url( 'post.php?post=' . $post_id . '&action=edit' ) : admin_url( 'edit.php?post_type=blik_lead' );
}

/** Письмо о заявке. */
function blik_notify_email( array $lead ): array {
	$rows = array();
	$td   = 'padding:9px 0;border-top:1px solid #e6ebe3;vertical-align:top;font-size:15px;line-height:1.45';
	$th   = $td . ';width:120px;color:#5a615c;font-size:13px';
	$add  = static function ( string $label, string $html ) use ( &$rows, $td, $th ) {
		if ( '' !== $html ) {
			$rows[] = '<tr><td style="' . $th . '">' . esc_html( $label ) . '</td><td style="' . $td . '">' . $html . '</td></tr>';
		}
	};

	$add( 'Имя', '<b>' . esc_html( $lead['name'] ) . '</b>' );
	$add( 'Компания', esc_html( $lead['company'] ) );
	if ( '' !== $lead['phone'] ) {
		$add( 'Телефон', '<a href="tel:' . esc_attr( $lead['phone'] ) . '" style="color:#3d7a1f;font-weight:600;text-decoration:none;white-space:nowrap">' . esc_html( $lead['phone_human'] ) . '</a>' );
	}
	if ( '' !== $lead['email'] ) {
		$add( 'Почта', '<a href="mailto:' . esc_attr( $lead['email'] ) . '" style="color:#3d7a1f">' . esc_html( $lead['email'] ) . '</a>' );
	}
	$add( 'Тема', esc_html( $lead['topic_label'] ) );
	if ( 'career' !== $lead['topic'] ) {
		$add( 'Вакансия', esc_html( $lead['vacancy'] ) );
	}
	if ( '' !== $lead['message'] ) {
		$add( 'Сообщение', nl2br( esc_html( $lead['message'] ) ) );
	}
	if ( '' !== $lead['page'] ) {
		$url = home_url( $lead['page'] );
		$add( 'Страница', '<a href="' . esc_url( $url ) . '" style="color:#3d7a1f">' . esc_html( urldecode( $lead['page'] ) ) . '</a>' );
	}
	$add( 'Форма', esc_html( blik_lead_forms()[ $lead['form'] ] ?? $lead['form'] ) );
	$add( 'Время', esc_html( wp_date( 'j F Y, H:i', (int) $lead['date'] ) ) );

	$button = '<p style="margin:20px 0 4px"><a href="' . esc_url( blik_lead_admin_url( (int) $lead['id'] ) ) . '" style="display:inline-block;background:#b4f06a;color:#090b0a;font-weight:600;text-decoration:none;padding:11px 20px;border-radius:999px">Открыть заявку</a></p>';
	$intro  = '' !== $lead['email'] ? 'Чтобы ответить клиенту, просто нажмите «Ответить».' : 'Клиент не оставил почту — перезвоните по телефону.';
	$body   = blik_mail_layout(
		'Новая заявка с сайта',
		'<p style="margin:0 0 14px;color:#5a615c;font-size:14px">' . esc_html( $intro ) . '</p><table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . implode( '', $rows ) . '</table>' . $button
	);

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( '' !== $lead['email'] && is_email( $lead['email'] ) ) {
		$name      = trim( preg_replace( '/[\r\n,;:"<>\\\\]+/u', ' ', $lead['name'] ) ?? '' );
		$headers[] = 'Reply-To: ' . ( '' !== $name ? $name . ' <' . $lead['email'] . '>' : $lead['email'] );
	}
	$subject = 'Заявка с сайта: ' . ( '' !== $lead['name'] ? $lead['name'] : 'без имени' ) . ' — ' . $lead['topic_label'];
	$subject = preg_replace( '/[\r\n]+/', ' ', $subject ) ?? $subject;

	$res            = blik_mail_send( blik_leads_recipients(), $subject, $body, $headers );
	$res['message'] = $res['ok'] ? 'отправлено на ' . implode( ', ', blik_leads_recipients() ) : $res['message'];
	return $res;
}

/** Экранирование для Telegram (parse_mode=HTML). */
function blik_tg_escape( string $text ): string {
	return htmlspecialchars( $text, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/** Отправить сообщение в Telegram. Текст — в HTML Telegram (уже экранирован). */
function blik_tg_send( string $token, string $chat, string $html ): array {
	if ( ! preg_match( '/^\d+:[A-Za-z0-9_-]+$/', $token ) ) {
		return array(
			'ok'      => false,
			'message' => 'неверный токен бота',
		);
	}
	$res = wp_remote_post(
		'https://api.telegram.org/bot' . $token . '/sendMessage',
		array(
			'timeout' => 8,
			'body'    => array(
				'chat_id'                  => $chat,
				'text'                     => mb_substr( $html, 0, 4000 ),
				'parse_mode'               => 'HTML',
				'disable_web_page_preview' => 'true',
			),
		)
	);
	if ( is_wp_error( $res ) ) {
		return array(
			'ok'      => false,
			'message' => $res->get_error_message(),
		);
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$json = json_decode( (string) wp_remote_retrieve_body( $res ), true );
	if ( 200 === $code && ! empty( $json['ok'] ) ) {
		return array(
			'ok'      => true,
			'message' => 'отправлено',
		);
	}
	return array(
		'ok'      => false,
		'message' => 'Telegram не принял сообщение (HTTP ' . $code . ')' . ( isset( $json['description'] ) ? ': ' . sanitize_text_field( (string) $json['description'] ) : '' ),
	);
}

/** Уведомление о заявке в Telegram (если настроено). */
function blik_notify_telegram( array $lead ): ?array {
	$token = (string) blik_opt( 'tg_token' );
	$chat  = (string) blik_opt( 'tg_chat' );
	if ( '' === $token || '' === $chat ) {
		return null;
	}
	$e     = 'blik_tg_escape';
	$lines = array( '✦ <b>Новая заявка</b> · ' . $e( $lead['topic_label'] ) );
	$who   = '<b>' . $e( '' !== $lead['name'] ? $lead['name'] : 'Без имени' ) . '</b>' . ( '' !== $lead['company'] ? ', ' . $e( $lead['company'] ) : '' );
	$lines[] = $who;
	if ( '' !== $lead['phone'] ) {
		$lines[] = '📞 ' . $e( $lead['phone_human'] );
	}
	if ( '' !== $lead['email'] ) {
		$lines[] = '✉️ ' . $e( $lead['email'] );
	}
	if ( '' !== $lead['vacancy'] && 'career' !== $lead['topic'] ) {
		$lines[] = '💼 ' . $e( $lead['vacancy'] );
	}
	if ( '' !== $lead['message'] ) {
		$lines[] = "\n" . $e( mb_substr( $lead['message'], 0, 2500 ) );
	}
	$foot = array();
	if ( '' !== $lead['page'] ) {
		$foot[] = 'со страницы ' . $e( urldecode( $lead['page'] ) );
	}
	$foot[]  = '<a href="' . htmlspecialchars( esc_url_raw( blik_lead_admin_url( (int) $lead['id'] ) ), ENT_QUOTES, 'UTF-8' ) . '">открыть в админке</a>';
	$lines[] = "\n" . implode( ' · ', $foot );

	return blik_tg_send( $token, $chat, implode( "\n", $lines ) );
}

/** Данные заявки для webhook (JSON). */
function blik_lead_payload( array $lead, bool $test = false ): array {
	return array(
		'event'           => $test ? 'test' : 'lead',
		'id'              => (int) $lead['id'],
		'date'            => wp_date( 'c', (int) $lead['date'] ),
		'name'            => $lead['name'],
		'company'         => $lead['company'],
		'phone'           => $lead['phone'],
		'phone_formatted' => $lead['phone_human'],
		'email'           => $lead['email'],
		'message'         => $lead['message'],
		'topic'           => $lead['topic'],
		'topic_label'     => $lead['topic_label'],
		'form'            => $lead['form'],
		'page'            => $lead['page'],
		'page_url'        => '' !== $lead['page'] ? home_url( $lead['page'] ) : '',
		'vacancy'         => $lead['vacancy'],
		'admin_url'       => (int) $lead['id'] ? blik_lead_admin_url( (int) $lead['id'] ) : '',
		'site'            => home_url( '/' ),
	);
}

/**
 * POST JSON на адрес webhook. Как wp_safe_remote_post: только внешние адреса на портах 80, 443, 8080 —
 * чтобы через настройку webhook нельзя было стучаться во внутреннюю сеть (база db:3306, 127.0.0.1, 169.254.169.254).
 */
function blik_webhook_post( string $url, array $payload ): array {
	if ( ! wp_http_validate_url( $url ) ) {
		return array(
			'ok'      => false,
			'message' => 'адрес webhook должен быть внешним (не localhost и не внутренняя сеть), порт 80, 443 или 8080',
		);
	}
	$res = wp_remote_post(
		$url,
		array(
			'timeout'            => 5,
			'redirection'        => 0,
			'reject_unsafe_urls' => true,
			'headers'     => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'        => wp_json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
			'data_format' => 'body',
		)
	);
	if ( is_wp_error( $res ) ) {
		return array(
			'ok'      => false,
			'message' => $res->get_error_message(),
		);
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	return array(
		'ok'      => $code >= 200 && $code < 300,
		'message' => 'ответ HTTP ' . $code,
	);
}

/** Уведомление о заявке в CRM (если настроен webhook). */
function blik_notify_webhook( array $lead ): ?array {
	$url = (string) blik_opt( 'webhook' );
	if ( '' === $url ) {
		return null;
	}
	return blik_webhook_post( $url, blik_lead_payload( $lead ) );
}
