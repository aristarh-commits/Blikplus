<?php
/**
 * Почта: SMTP из переменных окружения (важнее) или из настроек, адрес и имя отправителя,
 * запись ошибок отправки в журнал, предупреждение в админке, если SMTP не настроен.
 */

defined( 'ABSPATH' ) || exit;

/** Почтовые переменные окружения. */
function blik_mail_env(): array {
	return array(
		'host'      => blik_env( 'SMTP_HOST' ),
		'port'      => blik_env( 'SMTP_PORT' ),
		'user'      => blik_env( 'SMTP_USER' ),
		'pass'      => (string) ( getenv( 'SMTP_PASSWORD' ) ?: '' ),
		'secure'    => strtolower( blik_env( 'SMTP_SECURE' ) ),
		'from'      => blik_env( 'MAIL_FROM' ),
		'from_name' => blik_env( 'MAIL_FROM_NAME' ),
	);
}

/** Действующие настройки SMTP: окружение, иначе админка; host пустой — SMTP не настроен. */
function blik_mail_config(): array {
	$env = blik_mail_env();
	if ( '' !== $env['host'] ) {
		$cfg           = $env;
		$cfg['source'] = 'env';
	} else {
		$s   = blik_settings();
		$cfg = array(
			'host'      => (string) $s['smtp_host'],
			'port'      => (string) $s['smtp_port'],
			'user'      => (string) $s['smtp_user'],
			'pass'      => (string) $s['smtp_pass'],
			'secure'    => (string) $s['smtp_secure'],
			'from'      => '',
			'from_name' => '',
			'source'    => '' !== (string) $s['smtp_host'] ? 'settings' : '',
		);
	}
	// отправитель: окружение важнее настроек и в случае, когда SMTP задан в админке
	$cfg['from']      = '' !== $env['from'] ? $env['from'] : (string) blik_opt( 'mail_from' );
	$cfg['from_name'] = '' !== $env['from_name'] ? $env['from_name'] : (string) blik_opt( 'mail_from_name' );
	$cfg['secure']    = in_array( $cfg['secure'], array( 'ssl', 'tls' ), true ) ? $cfg['secure'] : '';
	return $cfg;
}

/**
 * Адрес отправителя по умолчанию: wordpress@домен сайта.
 * Домен без точки (localhost на своём компьютере) PHPMailer не принимает — письмо не уходило вовсе,
 * поэтому для него — wordpress@localhost.localdomain.
 */
function blik_mail_default_from(): string {
	$host = (string) wp_parse_url( network_home_url(), PHP_URL_HOST );
	$host = str_starts_with( $host, 'www.' ) ? substr( $host, 4 ) : $host;
	if ( '' === $host || ! str_contains( $host, '.' ) ) {
		$host = 'localhost.localdomain';
	}
	return 'wordpress@' . $host;
}

add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		$cfg = blik_mail_config();
		if ( '' === $cfg['host'] ) {
			return;
		}
		$phpmailer->isSMTP();
		$phpmailer->Host     = $cfg['host']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName -- свойства PHPMailer.
		$phpmailer->Port     = (int) ( '' !== $cfg['port'] ? $cfg['port'] : ( 'ssl' === $cfg['secure'] ? 465 : ( 'tls' === $cfg['secure'] ? 587 : 25 ) ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		$phpmailer->SMTPAuth = '' !== $cfg['user']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		if ( $phpmailer->SMTPAuth ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName
			$phpmailer->Username = $cfg['user']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
			$phpmailer->Password = $cfg['pass']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		}
		$phpmailer->SMTPSecure = $cfg['secure']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		if ( '' === $cfg['secure'] && ! $phpmailer->SMTPAuth ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName
			$phpmailer->SMTPAutoTLS = false; // phpcs:ignore WordPress.NamingConventions.ValidVariableName -- локальный релей без шифрования (например, mailpit).
		}
		$phpmailer->Timeout = 15; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		if ( is_email( $phpmailer->From ) ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName
			$phpmailer->Sender = $phpmailer->From; // phpcs:ignore WordPress.NamingConventions.ValidVariableName -- адрес возврата = отправитель (SPF).
		}
	}
);

add_filter(
	'wp_mail_from',
	static function ( $from ) {
		$cfg = blik_mail_config();
		if ( is_email( $cfg['from'] ) ) {
			return $cfg['from'];
		}
		// SMTP с логином-почтой: отправляем от этого ящика, иначе сервер может отклонить письмо
		if ( '' !== $cfg['host'] && is_email( $cfg['user'] ) && str_starts_with( (string) $from, 'wordpress@' ) ) {
			return $cfg['user'];
		}
		// адрес WordPress по умолчанию: на localhost он «wordpress@localhost», и PHPMailer его отклоняет
		return str_starts_with( (string) $from, 'wordpress@' ) ? blik_mail_default_from() : $from;
	}
);

add_filter(
	'wp_mail_from_name',
	static function ( $name ) {
		$cfg = blik_mail_config();
		if ( '' !== $cfg['from_name'] ) {
			return $cfg['from_name'];
		}
		// в имени отправителя — обычный пробел: неразрывный в заголовке письма ни к чему
		return ( 'WordPress' === $name || '' === (string) $name ) ? 'ПКБ БЛИК+' : $name;
	}
);

/** Последняя ошибка отправки (для проверок из админки). */
$GLOBALS['blik_mail_last_error'] = '';

add_action(
	'wp_mail_failed',
	static function ( $error ) {
		$message = is_wp_error( $error ) ? $error->get_error_message() : 'неизвестная ошибка';

		$GLOBALS['blik_mail_last_error'] = $message;
		error_log( '[ПКБ БЛИК+] Письмо не отправлено: ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions -- журнал ошибок почты.
	}
);

/** Отправить письмо и вернуть [ ok, message ] с текстом ошибки. */
function blik_mail_send( $to, string $subject, string $body, array $headers = array() ): array {
	$GLOBALS['blik_mail_last_error'] = '';
	$ok                              = wp_mail( $to, $subject, $body, $headers );
	$error                           = (string) $GLOBALS['blik_mail_last_error'];
	return array(
		'ok'      => (bool) $ok,
		'message' => $ok ? 'отправлено' : ( '' !== $error ? $error : 'wp_mail вернул ошибку' ),
	);
}

/** Тестовое письмо со страницы настроек. */
function blik_mail_test( string $to ): array {
	$cfg  = blik_mail_config();
	$via  = '' === $cfg['host'] ? 'без SMTP (через сервер сайта)' : 'через SMTP ' . $cfg['host'];
	$body = blik_mail_layout(
		'Проверка почты',
		'<p style="margin:0 0 12px">Если вы читаете это письмо, сайт умеет отправлять почту. Письма о заявках будут приходить так же.</p><p style="margin:0;color:#5a615c;font-size:13px">Отправлено ' . esc_html( $via ) . ', ' . esc_html( wp_date( 'j F Y, H:i' ) ) . '.</p>'
	);
	return blik_mail_send( $to, 'Проверка почты — ' . blik_brand(), $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/** Оформление HTML-письма: светлая карточка с полосой бренда. */
function blik_mail_layout( string $title, string $content_html, string $footer_html = '' ): string {
	$brand = esc_html( blik_brand() );
	$site  = esc_url( home_url( '/' ) );
	return '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>' . esc_html( $title ) . '</title></head>'
		. '<body style="margin:0;padding:24px 12px;background:#eef1ec;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Arial,sans-serif;color:#1b201d">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dde3da">'
		. '<tr><td style="background:#090b0a;padding:18px 24px;border-bottom:3px solid #b4f06a"><a href="' . $site . '" style="color:#f3f6ee;text-decoration:none;font-weight:600;letter-spacing:.04em;font-size:15px"><span style="color:#b4f06a">✦</span>&nbsp;' . $brand . '</a></td></tr>'
		. '<tr><td style="padding:24px 24px 8px"><h1 style="margin:0 0 16px;font-size:22px;line-height:1.25;font-weight:600;color:#090b0a">' . esc_html( $title ) . '</h1>' . $content_html . '</td></tr>'
		. '<tr><td style="padding:16px 24px 24px;color:#5a615c;font-size:12px;line-height:1.5">' . ( '' !== $footer_html ? $footer_html : 'Письмо отправлено сайтом <a href="' . $site . '" style="color:#3d7a1f">' . esc_html( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</a>.' ) . '</td></tr>'
		. '</table></body></html>';
}

/* ---------- Предупреждение: почта не настроена ---------- */

add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'manage_options' ) || '' !== blik_mail_config()['host'] ) {
			return;
		}
		$screen = get_current_screen();
		$ids    = array( 'dashboard', 'edit-blik_lead', 'toplevel_page_blik-globals' );
		if ( ! $screen || ( ! in_array( $screen->id, $ids, true ) && ! str_contains( $screen->id, 'blik-settings' ) ) ) {
			return;
		}
		if ( str_contains( $screen->id, 'blik-settings' ) && isset( $_GET['tab'] ) && 'mail' === sanitize_key( wp_unslash( $_GET['tab'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- только выбор вкладки.
			return; // на самой вкладке «Почта» об этом уже сказано
		}
		printf(
			'<div class="notice notice-warning blik-notice"><p><b>Почта не настроена.</b> Письма о заявках могут не доходить или попадать в спам. <a href="%s">Настроить SMTP</a></p></div>',
			esc_url( admin_url( 'admin.php?page=blik-settings&tab=mail' ) )
		);
	}
);
