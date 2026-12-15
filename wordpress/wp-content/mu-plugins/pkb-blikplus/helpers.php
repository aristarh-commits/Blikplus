<?php
/**
 * Общие функции: настройки сайта (опция blik_settings), телефон, группы направлений,
 * типы обложек проектов, очистка HTML полей (blik_kses) и типограф (blik_typograph).
 * Тема может вызывать blik_opt, blik_phone_href, blik_kses, blik_typograph, blik_groups.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Настройки ---------- */

/** Значения настроек по умолчанию. Телефон — с неразрывными дефисами (U+2011), как на сайте. */
function blik_settings_defaults(): array {
	return array(
		'phone'            => "+7 (962) 760\u{2011}01\u{2011}76",
		'email'            => 'pkb.blik@yandex.ru',
		'leads_emails'     => '',
		'tg_token'         => '',
		'tg_chat'          => '',
		'webhook'          => '',
		'smtp_host'        => '',
		'smtp_port'        => '',
		'smtp_user'        => '',
		'smtp_pass'        => '',
		'smtp_secure'      => '',
		'mail_from'        => '',
		'mail_from_name'   => '',
		'metrika'          => '',
		'head_code'        => '',
		'body_code'        => '',
		'retention_months' => 12,
	);
}

/** Все настройки: сохранённые поверх умолчаний. */
function blik_settings(): array {
	$saved = get_option( 'blik_settings', array() );
	return array_merge( blik_settings_defaults(), is_array( $saved ) ? $saved : array() );
}

/**
 * Значение настройки. Пустое сохранённое значение заменяется на $default,
 * а если он не задан — на встроенное умолчание (телефон и почта никогда не пустые).
 */
function blik_opt( string $key, $default = '' ) {
	$saved = get_option( 'blik_settings', array() );
	$value = is_array( $saved ) ? ( $saved[ $key ] ?? null ) : null;
	if ( null !== $value && '' !== $value ) {
		return $value;
	}
	if ( null !== $default && '' !== $default ) {
		return $default;
	}
	return blik_settings_defaults()[ $key ] ?? $default;
}

/** Обновить часть настроек. */
function blik_settings_update( array $changes ): void {
	$saved = get_option( 'blik_settings', array() );
	$saved = is_array( $saved ) ? $saved : array();
	update_option( 'blik_settings', array_merge( $saved, $changes ) );
}

/** Значение переменной окружения (пустая строка, если не задана). */
function blik_env( string $name ): string {
	$value = getenv( $name );
	return false === $value ? '' : trim( (string) $value );
}

/* ---------- Телефон ---------- */

/** Номер в виде +7XXXXXXXXXX или null, если это не российский номер из 11 цифр. */
function blik_phone_normalize( string $phone ): ?string {
	$digits = preg_replace( '/\D+/', '', $phone ) ?? '';
	if ( 10 === strlen( $digits ) && '9' === $digits[0] ) {
		$digits = '7' . $digits;
	}
	if ( 11 === strlen( $digits ) && '8' === $digits[0] ) {
		$digits = '7' . substr( $digits, 1 );
	}
	return ( 11 === strlen( $digits ) && '7' === $digits[0] ) ? '+' . $digits : null;
}

/** Номер для показа: +7 (962) 760-01-76. Если номер не распознан — как есть. */
function blik_phone_format( string $phone ): string {
	$norm = blik_phone_normalize( $phone );
	if ( null === $norm ) {
		return $phone;
	}
	return sprintf( '+7 (%s) %s-%s-%s', substr( $norm, 2, 3 ), substr( $norm, 5, 3 ), substr( $norm, 8, 2 ), substr( $norm, 10, 2 ) );
}

/** Ссылка tel: для телефона из настроек: tel:+79627600176. */
function blik_phone_href(): string {
	$phone = (string) blik_opt( 'phone' );
	$norm  = blik_phone_normalize( $phone );
	if ( null === $norm ) {
		$norm = '+' . ltrim( preg_replace( '/[^\d]+/', '', $phone ) ?? '', '+' );
	}
	return 'tel:' . $norm;
}

/* ---------- Справочники ---------- */

/** Группы направлений. Цвет группы в вёрстке — var(--c1)…var(--c4). */
function blik_groups(): array {
	return array(
		'g1' => 'Устройства и производство',
		'g2' => 'Бизнес и разработка',
		'g3' => 'Данные и ИИ',
		'g4' => 'Инфраструктура и защита',
	);
}

/** Цвета групп для админки (как --c1…--c4 на сайте). */
function blik_group_colors(): array {
	return array(
		'g1'  => '#b4f06a',
		'g2'  => '#61b239',
		'g3'  => '#5fd4c4',
		'g4'  => '#c9d1cc',
		'all' => '#8c948e',
	);
}

/** Типы световых обложек проектов — как window.BlikCover.TYPES в site/assets/js/pages/case.js. */
function blik_cover_types(): array {
	return array(
		'electronics'           => array( 'name' => 'Электроника и встроенное ПО', 'g' => 'g1' ),
		'industrial-automation' => array( 'name' => 'Промышленная автоматизация', 'g' => 'g1' ),
		'mes'                   => array( 'name' => 'Производственные системы (MES)', 'g' => 'g1' ),
		'consulting'            => array( 'name' => "ИТ\u{2011}консалтинг и стратегия", 'g' => 'g2' ),
		'business-apps'         => array( 'name' => "Бизнес\u{2011}приложения (ERP, 1С)", 'g' => 'g2' ),
		'custom-development'    => array( 'name' => 'Заказная разработка ПО', 'g' => 'g2' ),
		'analytics'             => array( 'name' => 'Обработка данных и аналитика', 'g' => 'g3' ),
		'ai'                    => array( 'name' => 'Искусственный интеллект', 'g' => 'g3' ),
		'infrastructure'        => array( 'name' => "ИТ\u{2011}инфраструктура", 'g' => 'g4' ),
		'security'              => array( 'name' => 'Информационная безопасность', 'g' => 'g4' ),
	);
}

/** Название компании: ПКБ БЛИК+ с неразрывным пробелом (обычный текст, не HTML). */
function blik_brand(): string {
	return "ПКБ\u{00A0}БЛИК+";
}

/* ---------- HTML полей ---------- */

/**
 * Разрешённый HTML в значениях полей (ARCHITECTURE.md, §3.2).
 * Плюс то, что генератор темы уже ставит в тексты по умолчанию: i[class] (цвет в схемах), s, wbr —
 * иначе правка такого поля теряла бы оформление.
 */
function blik_kses_allowed(): array {
	return array(
		'em'     => array(),
		'b'      => array(),
		'strong' => array(),
		'i'      => array( 'class' => true ),
		's'      => array(),
		'wbr'    => array(),
		'br'     => array(),
		'small'  => array(),
		'sup'    => array(),
		'sub'    => array(),
		'span'   => array(
			'class' => true,
			'title' => true,
		),
		'a'      => array(
			'href'   => true,
			'class'  => true,
			'target' => true,
			'rel'    => true,
		),
	);
}

/** Очистить HTML поля: только разрешённые теги, содержимое script/style удаляется целиком. */
function blik_kses( string $html ): string {
	if ( '' === $html ) {
		return '';
	}
	$html = preg_replace( '#<(script|style|iframe|object|embed|noscript|template|textarea|svg|math)\b[^>]*>.*?</\1\s*>#is', '', $html ) ?? '';
	return wp_kses( $html, blik_kses_allowed() );
}

/** Короткие слова, после которых ставится неразрывный пробел. */
function blik_typograph_words(): string {
	return 'в|во|и|к|ко|с|со|у|о|об|а|на|за|по|до|от|из|не|ни|но|для|без|при|про|под|над|что|как|или|же|ли|бы';
}

/**
 * Типограф: неразрывный пробел (символ U+00A0, как в умолчаниях темы) после коротких
 * предлогов, союзов и частиц и перед тире. Работает только с текстом между тегами:
 * теги, атрибуты и сущности (&nbsp; и др.) не трогает.
 * Повторный вызов ничего не меняет.
 */
function blik_typograph( string $html ): string {
	if ( '' === $html ) {
		return '';
	}
	$parts = preg_split( '/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	if ( false === $parts ) {
		return $html; // не UTF-8 — не трогаем
	}
	$words = blik_typograph_words();
	$word  = '[\p{L}\p{N}«„"(\[{]';
	$count = count( $parts );
	foreach ( $parts as $i => $part ) {
		if ( '<' === $part[0] ) {
			continue;
		}
		// слово может продолжиться после тега: «в <em>цех</em>»
		$next = '';
		for ( $j = $i + 1; $j < $count; $j++ ) {
			if ( '<' !== $parts[ $j ][0] ) {
				$next = $parts[ $j ];
				break;
			}
		}
		$tail = ( '' !== $next && preg_match( '/^' . $word . '/u', $next ) ) ? '|$' : '';

		$part = preg_replace( '/(?<![\p{L}\p{N}_\-\x{2011}])(' . $words . ')[ \t\r\n]+(?=' . $word . $tail . ')/iu', "\$1\u{00A0}", $part ) ?? $part;
		$part = preg_replace( '/[ \t\r\n]+(?=—)/u', "\u{00A0}", $part ) ?? $part;

		$parts[ $i ] = $part;
	}
	return implode( '', $parts );
}

/** В значении есть заглушка (<span class="ph">). */
function blik_has_placeholder( string $html ): bool {
	return '' !== $html && (bool) preg_match( '/<span\b[^>]*\bclass\s*=\s*(["\'])(?:[^"\']*\s)?ph(?:\s[^"\']*)?\1/i', $html );
}

/** Подсказки заглушек: значения title у <span class="ph" title="Заглушка: …">. */
function blik_placeholder_hints( string $html ): array {
	$hints = array();
	if ( ! blik_has_placeholder( $html ) ) {
		return $hints;
	}
	if ( preg_match_all( '/<span\b[^>]*>/i', $html, $m ) ) {
		foreach ( $m[0] as $tag ) {
			if ( ! preg_match( '/\bclass\s*=\s*(["\'])(?:[^"\']*\s)?ph(?:\s[^"\']*)?\1/i', $tag ) ) {
				continue;
			}
			if ( preg_match( '/\btitle\s*=\s*(["\'])(.*?)\1/is', $tag, $t ) ) {
				$hint = trim( html_entity_decode( $t[2], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
				if ( '' !== $hint && ! in_array( $hint, $hints, true ) ) {
					$hints[] = $hint;
				}
			}
		}
	}
	return $hints;
}

/** Короткий текст из HTML: без тегов, с раскрытыми сущностями, не длиннее $len символов. */
function blik_excerpt( string $html, int $len = 90 ): string {
	$text = html_entity_decode( wp_strip_all_tags( str_ireplace( array( '<br>', '<br/>', '<br />' ), ' ', $html ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = trim( preg_replace( '/[\s\x{00A0}\x{00AD}]+/u', ' ', $text ) ?? '' );
	if ( mb_strlen( $text ) > $len ) {
		$text = rtrim( mb_substr( $text, 0, $len - 1 ) ) . '…';
	}
	return $text;
}

/* ---------- Прочее ---------- */

/** IP посетителя (за прокси — его настраивает Apache mod_remoteip). */
function blik_client_ip(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/**
 * Адрес из частной или служебной сети. Так бывает, когда посетитель пришёл по IPv6, а сеть Docker —
 * только IPv4: docker-proxy подменяет адрес шлюзом (172.16/12, 10/8, 192.168/16), и все такие
 * посетители выглядят одним IP. Для них лимиты мягче, чтобы не блокировать всех разом.
 */
function blik_ip_is_shared( ?string $ip = null ): bool {
	$ip = $ip ?? blik_client_ip();
	return false === filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
}

/** Необратимый отпечаток IP (для лимитов и мета ip_hash; сам адрес не храним). */
function blik_ip_hash( ?string $ip = null ): string {
	return substr( hash( 'sha256', ( $ip ?? blik_client_ip() ) . wp_salt( 'nonce' ) ), 0, 32 );
}

/** Сообщение в админке после перенаправления (хранится минуту для текущего пользователя). */
function blik_flash( string $message, string $type = 'success' ): void {
	$key   = 'blik_flash_' . get_current_user_id();
	$queue = get_transient( $key );
	$queue = is_array( $queue ) ? $queue : array();

	$queue[] = array(
		'type'    => in_array( $type, array( 'success', 'error', 'warning', 'info' ), true ) ? $type : 'info',
		'message' => $message,
	);
	set_transient( $key, $queue, MINUTE_IN_SECONDS );
}

add_action(
	'admin_notices',
	static function () {
		$key   = 'blik_flash_' . get_current_user_id();
		$queue = get_transient( $key );
		if ( ! is_array( $queue ) || ! $queue ) {
			return;
		}
		delete_transient( $key );
		foreach ( $queue as $item ) {
			printf(
				'<div class="notice notice-%1$s is-dismissible blik-notice"><p>%2$s</p></div>',
				esc_attr( (string) ( $item['type'] ?? 'info' ) ),
				wp_kses( (string) ( $item['message'] ?? '' ), array( 'b' => array(), 'br' => array(), 'code' => array(), 'a' => array( 'href' => true ) ) )
			);
		}
	}
);

/** Подключить стили и скрипт админки плагина. */
function blik_admin_assets( bool $with_script = true ): void {
	$css = BLIK_PLUGIN_DIR . 'assets/admin.css';
	wp_enqueue_style( 'blik-admin', BLIK_PLUGIN_URL . 'assets/admin.css', array(), (string) ( file_exists( $css ) ? filemtime( $css ) : BLIK_PLUGIN_VERSION ) );
	if ( $with_script ) {
		$js = BLIK_PLUGIN_DIR . 'assets/admin.js';
		wp_enqueue_script( 'blik-admin', BLIK_PLUGIN_URL . 'assets/admin.js', array(), (string) ( file_exists( $js ) ? filemtime( $js ) : BLIK_PLUGIN_VERSION ), true );
		wp_localize_script(
			'blik-admin',
			'BLIK_ADMIN',
			array(
				'phone' => (string) blik_opt( 'phone' ),
				'email' => (string) blik_opt( 'email' ),
			)
		);
	}
}

/** Стили админки — на всех экранах (лёгкие: пилюли статусов, иконки меню, виджеты). */
add_action(
	'admin_enqueue_scripts',
	static function () {
		blik_admin_assets( false );
	}
);
