<?php
/**
 * Редактирование текстов сайта (ARCHITECTURE.md, §3.2 и §4.4).
 * На страницах с видом (_blik_view) и в проектах вместо редактора WordPress — блок «Тексты страницы»
 * по схеме темы; «ПКБ БЛИК+ → Общие блоки» — те же поля для шапки, подвала, заявки и страницы 404.
 * В базе хранятся только правки (отличия от текста по умолчанию), очищенные blik_kses и типографом.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Схема и значения ---------- */

/** Тема с полями подключена. */
function blik_fe_theme_ready(): bool {
	return function_exists( 'blik_schema' );
}

/** Схема вида или null. */
function blik_fe_schema( string $view ): ?array {
	if ( '' === $view || ! blik_fe_theme_ready() ) {
		return null;
	}
	$schema = blik_schema( $view );
	return is_array( $schema ) && ! empty( $schema['sections'] ) ? $schema : null;
}

/** Вид записи: «case» у проектов, _blik_view у страниц; пусто — обычная запись. */
function blik_fe_post_view( $post ): string {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( 'blik_case' === $post->post_type ) {
		return 'case';
	}
	if ( 'page' !== $post->post_type ) {
		return '';
	}
	$view = (string) get_post_meta( $post->ID, '_blik_view', true );
	return preg_match( '/^[a-z0-9_][a-z0-9_-]*$/', $view ) ? $view : '';
}

/** Текст по умолчанию для поля; у поля bind=title в проекте — заголовок записи. */
function blik_fe_field_default( array $field, ?WP_Post $post = null ): string {
	if ( $post && 'title' === ( $field['bind'] ?? '' ) && 'blik_case' === $post->post_type ) {
		return esc_html( $post->post_title );
	}
	return (string) ( $field['default'] ?? '' );
}

/** Нормализация для сравнения с умолчанием: неразрывный пробел = пробел, пробелы схлопнуты. */
function blik_fe_norm( string $html ): string {
	$s = str_replace( array( '&nbsp;', '&#160;', '&#xA0;', "\u{00A0}" ), ' ', $html );
	$s = str_replace( array( '&shy;', '&#173;', "\u{00AD}" ), '', $s );
	$s = preg_replace( '/\s*<br\s*\/?>\s*/iu', '<br>', $s ) ?? $s;
	$s = preg_replace( '/\s+/u', ' ', $s ) ?? $s;
	return trim( $s );
}

/** Значение для поля ввода: сущности пробелов — символами, после <br> — перевод строки. */
function blik_fe_display( string $html ): string {
	$s = str_replace( array( '&nbsp;', '&#160;', '&#xA0;' ), "\u{00A0}", $html );
	$s = str_replace( array( '&shy;', '&#173;' ), "\u{00AD}", $s );
	return preg_replace( '/<br\s*\/?>\s*/iu', "<br>\n", $s ) ?? $s;
}

/** Схлопнуть пробелы и переводы строк (неразрывные пробелы сохраняются). */
function blik_fe_squash( string $html ): string {
	$s = preg_replace( '/[ \t\r\n]+/u', ' ', $html ) ?? $html;
	$s = preg_replace( '/ ?<br\s*\/?> ?/iu', '<br>', $s ) ?? $s;
	return preg_replace( '/^[\s\x{00A0}]+|[\s\x{00A0}]+$/u', '', $s ) ?? $s;
}

/** Тексты внутри заглушек <span class="ph">…</span>. */
function blik_fe_ph_inners( string $html ): array {
	$inners = array();
	if ( blik_has_placeholder( $html ) && preg_match_all( '/<span\b([^>]*)>(.*?)<\/span>/isu', $html, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $span ) {
			if ( preg_match( '/\bclass\s*=\s*(["\'])(?:[^"\']*\s)?ph(?:\s[^"\']*)?\1/i', $span[1] ) ) {
				$inners[] = blik_fe_norm( $span[2] );
			}
		}
	}
	return $inners;
}

/**
 * Снять пометку заглушки, если текст внутри неё уже заменён:
 * <span class="ph" title="…">по согласованию</span> → «ООО Ромашка» без рамки.
 */
function blik_fe_ph_unwrap( string $html, string $reference ): string {
	if ( ! blik_has_placeholder( $html ) ) {
		return $html;
	}
	$keep = blik_fe_ph_inners( $reference );
	return preg_replace_callback(
		'/<span\b([^>]*)>(.*?)<\/span>/isu',
		static function ( $m ) use ( $keep ) {
			if ( ! preg_match( '/\bclass\s*=\s*(["\'])(?:[^"\']*\s)?ph(?:\s[^"\']*)?\1/i', $m[1] ) ) {
				return $m[0];
			}
			return in_array( blik_fe_norm( $m[2] ), $keep, true ) ? $m[0] : $m[2];
		},
		$html
	) ?? $html;
}

/** Очистить введённый HTML: kses, пробелы, типограф, снятые заглушки. */
function blik_fe_clean( string $raw, string $reference ): string {
	// переводы строк становятся пробелами (в HTML они ничего не значат); перенос строки — только <br>
	$v = blik_fe_squash( blik_kses( str_replace( array( "\r\n", "\r" ), "\n", $raw ) ) );
	$v = blik_typograph( $v );
	return blik_fe_ph_unwrap( $v, $reference );
}

/** Пустое ли значение (нет ни текста, ни переноса). */
function blik_fe_is_blank( string $html ): bool {
	return '' === trim( str_replace( "\u{00A0}", ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
}

/**
 * Правка поля или null, если поле совпадает с текстом по умолчанию или пустое.
 * $also_default — ещё один вариант «без изменений» (заголовок записи до сохранения).
 */
function blik_fe_clean_value( string $raw, array $field, string $default, string $also_default = '' ): ?string {
	if ( blik_fe_is_blank( $raw ) ) {
		return null;
	}
	$same = static fn( string $v ): bool => blik_fe_norm( $v ) === blik_fe_norm( $default ) || ( '' !== $also_default && blik_fe_norm( $v ) === blik_fe_norm( $also_default ) );
	if ( $same( $raw ) ) {
		return null;
	}
	$v = blik_fe_clean( $raw, $default );
	return ( blik_fe_is_blank( $v ) || $same( $v ) ) ? null : $v;
}

/** Очистить свободное HTML-поле без умолчания (карточка проекта). */
function blik_fe_clean_free( string $raw, string $old ): string {
	return blik_fe_is_blank( $raw ) ? '' : blik_fe_clean( $raw, $old );
}

/** Поля схемы плоским списком: key => поле (+ section_label). */
function blik_fe_flat( array $schema ): array {
	$out = array();
	foreach ( (array) ( $schema['sections'] ?? array() ) as $section ) {
		foreach ( (array) ( $section['fields'] ?? array() ) as $field ) {
			if ( isset( $field['key'] ) ) {
				$field['section_label']        = (string) ( $section['label'] ?? '' );
				$out[ (string) $field['key'] ] = $field;
			}
		}
	}
	return $out;
}

/** Собрать новые правки из формы. Ключи, которых нет в схеме, не трогаем. */
function blik_fe_collect( string $view, array $submitted, array $existing, ?WP_Post $post = null, string $title_was = '' ): array {
	$schema = blik_fe_schema( $view );
	if ( ! $schema ) {
		return $existing;
	}
	foreach ( blik_fe_flat( $schema ) as $key => $field ) {
		if ( ! array_key_exists( $key, $submitted ) ) {
			continue;
		}
		$raw   = is_string( $submitted[ $key ] ) ? $submitted[ $key ] : '';
		$also  = ( 'title' === ( $field['bind'] ?? '' ) && '' !== $title_was ) ? esc_html( $title_was ) : '';
		$value = blik_fe_clean_value( $raw, $field, blik_fe_field_default( $field, $post ), $also );
		if ( null === $value ) {
			unset( $existing[ $key ] );
		} else {
			$existing[ $key ] = $value;
		}
	}
	return $existing;
}

/** Текущее значение поля: правка или умолчание. */
function blik_fe_value( array $field, array $overrides, ?WP_Post $post = null ): string {
	$key = (string) $field['key'];
	if ( isset( $overrides[ $key ] ) && ! blik_fe_is_blank( (string) $overrides[ $key ] ) ) {
		return (string) $overrides[ $key ];
	}
	return blik_fe_field_default( $field, $post );
}

/**
 * Заглушки, которые тема поставила в вёрстке вокруг поля, а не в его тексте:
 * <span class="ph" title="…"><?php blik_t( 'ключ' ); ?></span>. Возвращает ключ => подсказка.
 * Такое поле считается незаполненным, пока его текст не изменён.
 */
function blik_fe_layout_ph( string $view ): array {
	static $cache = array();
	if ( isset( $cache[ $view ] ) ) {
		return $cache[ $view ];
	}
	$map = array();
	if ( preg_match( '/^[a-z0-9_-]+$/', $view ) && function_exists( 'get_template_directory' ) ) {
		$dir   = get_template_directory();
		$files = '_global' === $view ? (array) glob( $dir . '/parts/*.php' ) : array( $dir . '/views/' . $view . '.php' );
		foreach ( $files as $file ) {
			$src = ( is_string( $file ) && is_readable( $file ) ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions -- локальный файл темы.
			if ( '' === $src || ! str_contains( $src, 'ph' ) ) {
				continue;
			}
			if ( preg_match_all( '/<span\b([^>]*)>\s*<\?php\s+blik_t\(\s*([\'"])([^\'"]+)\2[^)]*\)\s*;?\s*\?>\s*<\/span>/u', $src, $m, PREG_SET_ORDER ) ) {
				foreach ( $m as $span ) {
					if ( ! blik_has_placeholder( '<span' . $span[1] . '>' ) ) {
						continue;
					}
					$hints           = blik_placeholder_hints( '<span' . $span[1] . '>' );
					$map[ $span[3] ] = $hints ? $hints[0] : 'Заглушка';
				}
			}
		}
	}
	return $cache[ $view ] = $map; // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments
}

/**
 * Подсказки заглушек поля; пустой массив — заглушки нет.
 * Заглушка — <span class="ph"> в тексте поля или в вёрстке вокруг поля, пока текст не изменён.
 */
function blik_fe_ph_hints( string $view, array $field, string $value, string $default ): array {
	if ( blik_has_placeholder( $value ) ) {
		$hints = blik_placeholder_hints( $value );
		return $hints ? $hints : array( 'Заглушка' );
	}
	$layout = blik_fe_layout_ph( $view );
	$key    = (string) ( $field['key'] ?? '' );
	if ( isset( $layout[ $key ] ) && blik_fe_norm( $value ) === blik_fe_norm( $default ) ) {
		return array( $layout[ $key ] );
	}
	return array();
}

/* ---------- Отрисовка ---------- */

/** Похоже ли поле на заголовок (для шрифта в предпросмотре). */
function blik_fe_is_heading( array $field ): bool {
	return (bool) preg_match( '/заголов|цифр|число|значение/ui', (string) ( $field['label'] ?? '' ) );
}

/**
 * Одно поле: подпись, исходный текст, панель оформления, поле ввода, предпросмотр.
 * $a: name, id, label, value (HTML), default (HTML или null — без «Вернуть исходный»), multiline, hint, key, heading, bind,
 * layout_ph — подсказка заглушки, которая стоит в вёрстке вокруг поля (см. blik_fe_layout_ph()).
 */
function blik_fe_field( array $a ): string {
	$value     = (string) ( $a['value'] ?? '' );
	$default   = isset( $a['default'] ) ? (string) $a['default'] : null;
	$multiline = ! empty( $a['multiline'] );
	$changed   = null !== $default && blik_fe_norm( $value ) !== blik_fe_norm( $default );
	$layout_ph = null !== $default ? (string) ( $a['layout_ph'] ?? '' ) : '';
	$hints     = blik_placeholder_hints( $value );
	$is_ph     = (bool) $hints || blik_has_placeholder( $value );
	if ( ! $is_ph && '' !== $layout_ph && ! $changed ) {
		$is_ph = true;
		$hints = array( $layout_ph );
	}
	$id        = (string) $a['id'];
	$excerpt   = null !== $default ? blik_excerpt( $default, 90 ) : '';

	$classes = array( 'blik-f' );
	if ( $changed ) {
		$classes[] = 'is-changed';
	}
	if ( $is_ph ) {
		$classes[] = 'is-ph';
	}
	$attrs = array(
		'class'       => implode( ' ', $classes ),
		'id'          => 'blik-f-' . ( $a['key'] ?? $id ),
		'data-search' => mb_strtolower( (string) ( $a['label'] ?? '' ) . ' ' . blik_excerpt( (string) $default, 400 ) . ' ' . blik_excerpt( $value, 400 ) ),
	);
	if ( null !== $default ) {
		$attrs['data-default'] = blik_fe_display( $default );
		$attrs['data-ph-def']   = wp_json_encode( blik_fe_ph_inners( $default ), JSON_UNESCAPED_UNICODE );
	}
	if ( $multiline ) {
		$attrs['data-ml'] = '1';
	}
	if ( ! empty( $a['heading'] ) ) {
		$attrs['data-heading'] = '1';
	}
	if ( ! empty( $a['bind'] ) ) {
		$attrs['data-bind'] = (string) $a['bind'];
	}
	if ( '' !== $layout_ph ) {
		$attrs['data-ph-layout'] = $layout_ph;
	}

	$html = '<div';
	foreach ( $attrs as $name => $val ) {
		$html .= ' ' . $name . '="' . esc_attr( (string) $val ) . '"';
	}
	$html .= '>';

	$html .= '<div class="blik-f__head">';
	$html .= '<label class="blik-f__label" for="' . esc_attr( $id ) . '">' . esc_html( (string) ( $a['label'] ?? '' ) ) . '</label>';
	$html .= '<span class="blik-f__tag blik-f__tag--changed">изменено</span>';
	$html .= '<span class="blik-f__tag blik-f__tag--ph">заглушка</span>';
	if ( '' !== $excerpt ) {
		$html .= '<span class="blik-f__excerpt" title="' . esc_attr( 'Исходный текст: ' . blik_excerpt( (string) $default, 600 ) ) . '">' . esc_html( $excerpt ) . '</span>';
	}
	$html .= '<span class="blik-f__tools" role="toolbar" aria-label="Оформление текста">';
	$html .= '<button type="button" class="blik-tb blik-tb--em" data-cmd="em" title="Выделите слова и нажмите: на сайте они станут зелёными. Ctrl+I">Акцент</button>';
	$html .= '<button type="button" class="blik-tb blik-tb--b" data-cmd="b" title="Ctrl+B">Жирный</button>';
	if ( $multiline ) {
		$html .= '<button type="button" class="blik-tb" data-cmd="br" title="Новая строка в этом же абзаце. Можно просто нажать Enter">↵ Перенос</button>';
	} else {
		$html .= '<button type="button" class="blik-tb" data-cmd="br" title="Перенос строки внутри заголовка">↵ Перенос</button>';
	}
	$html .= '<button type="button" class="blik-tb blik-tb--unph" data-cmd="unph" title="Убрать пунктирную рамку: текст уже настоящий">Снять заглушку</button>';
	if ( null !== $default ) {
		$html .= '<button type="button" class="blik-tb blik-tb--reset" data-cmd="reset" title="Вернуть текст с исходной вёрстки">Вернуть исходный</button>';
	}
	$html .= '</span></div>';

	$html .= '<textarea class="blik-f__input' . ( $multiline ? '' : ' is-single' ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( (string) $a['name'] ) . '" rows="' . ( $multiline ? 2 : 1 ) . '" spellcheck="true">' . esc_textarea( blik_fe_display( $value ) ) . '</textarea>';

	$hint_text = $hints ? implode( ' · ', $hints ) : '';
	$html     .= '<p class="blik-f__ph-hint"><span class="dashicons dashicons-flag" aria-hidden="true"></span><span data-ph-text>' . esc_html( '' !== $hint_text ? $hint_text : 'Заглушка: замените текст в рамке настоящим' ) . '</span></p>';
	if ( ! empty( $a['hint'] ) ) {
		$html .= '<p class="blik-f__hint">' . esc_html( (string) $a['hint'] ) . '</p>';
	}
	$html .= '<div class="blik-f__preview" aria-hidden="true"></div>';
	return $html . '</div>';
}

/** Подсказка над полями. */
function blik_fe_help(): string {
	return '<details class="blik-fe__help" data-blik-help><summary>Как редактировать</summary><ul>'
		. '<li>Меняйте текст прямо в полях — на сайте он заменит исходный. Пустое поле — вернётся исходный текст.</li>'
		. '<li><b>Акцент</b>: выделите слова и нажмите «Акцент» — на сайте они станут <em class="blik-accent">зелёными</em>, как в заголовках. Под полем видно, как это будет выглядеть.</li>'
		. '<li><code>{phone}</code> и <code>{email}</code> подставят телефон и почту из настроек — их не нужно менять в каждом тексте.</li>'
		. '<li>Текст в <span class="blik-ph-sample">пунктирной рамке</span> — заглушка: замените его настоящими данными, рамка снимется сама.</li>'
		. '<li>Неразрывные пробелы после коротких слов и перед тире расставятся сами при сохранении.</li>'
		. '</ul></details>';
}

/**
 * Редактор текстов вида: панель поиска и фильтров, секции-панели, поля.
 * $opts: name (имя массива в форме), save_label, post.
 */
function blik_fe_editor( string $view, array $overrides, array $opts = array() ): void {
	if ( ! blik_fe_theme_ready() ) {
		echo '<div class="blik-callout blik-callout--warn"><p><b>Тема ПКБ БЛИК+ не включена.</b> Тексты страниц редактируются, когда активна тема «ПКБ БЛИК+» («Внешний вид → Темы»).</p></div>';
		return;
	}
	$schema = blik_fe_schema( $view );
	if ( ! $schema ) {
		echo '<div class="blik-callout blik-callout--warn"><p>Для этой страницы в теме нет списка текстов (вид <code>' . esc_html( $view ) . '</code>). Возможно, тема устарела — обновите сайт.</p></div>';
		return;
	}
	$post  = $opts['post'] ?? null;
	$name  = (string) ( $opts['name'] ?? 'blik_fields' );
	$total  = 0;
	$ph     = 0;
	$chg    = 0;
	$out    = '';
	$layout = blik_fe_layout_ph( $view );

	foreach ( array_values( (array) $schema['sections'] ) as $i => $section ) {
		$fields = (array) ( $section['fields'] ?? array() );
		if ( ! $fields ) {
			continue;
		}
		$body    = '';
		$s_ph    = 0;
		$s_chg   = 0;
		foreach ( $fields as $field ) {
			if ( empty( $field['key'] ) ) {
				continue;
			}
			$key     = (string) $field['key'];
			$default = blik_fe_field_default( $field, $post );
			$value   = blik_fe_value( $field, $overrides, $post );
			$body   .= blik_fe_field(
				array(
					'key'       => $key,
					'name'      => $name . '[' . $key . ']',
					'id'        => 'blik-in-' . preg_replace( '/[^A-Za-z0-9_-]/', '_', $key ),
					'label'     => (string) ( $field['label'] ?? 'Текст' ),
					'value'     => $value,
					'default'   => $default,
					'multiline' => ! empty( $field['multiline'] ),
					'heading'   => blik_fe_is_heading( $field ),
					'bind'      => (string) ( $field['bind'] ?? '' ),
					'layout_ph' => (string) ( $layout[ $key ] ?? '' ),
				)
			);
			++$total;
			if ( blik_fe_ph_hints( $view, $field, $value, $default ) ) {
				++$s_ph;
			}
			if ( blik_fe_norm( $value ) !== blik_fe_norm( $default ) ) {
				++$s_chg;
			}
		}
		$ph  += $s_ph;
		$chg += $s_chg;

		$n     = count( $fields );
		$label = (string) ( $section['label'] ?? '' );
		$label = '' !== $label ? blik_excerpt( $label, 80 ) : 'Блок ' . ( $i + 1 );
		$out  .= '<details class="blik-sec" data-sec' . ( 0 === $i ? ' open' : '' ) . '>';
		$out  .= '<summary class="blik-sec__head"><span class="blik-sec__n">' . esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</span>';
		$out  .= '<span class="blik-sec__label">' . esc_html( $label ) . '</span>';
		$out  .= '<span class="blik-sec__meta"><span class="blik-sec__count">' . esc_html( $n . ' ' . blik_plural( $n, 'поле', 'поля', 'полей' ) ) . '</span>';
		$out  .= '<span class="blik-sec__chg" data-sec-chg' . ( $s_chg ? '' : ' hidden' ) . '>изменено: <b>' . (int) $s_chg . '</b></span>';
		$out  .= '<span class="blik-sec__ph" data-sec-ph' . ( $s_ph ? '' : ' hidden' ) . '>заглушек: <b>' . (int) $s_ph . '</b></span></span>';
		$out  .= '<span class="blik-sec__chev" aria-hidden="true"></span></summary>';
		$out  .= '<div class="blik-sec__body">' . $body . '</div></details>';
	}
	?>
	<div class="blik-fe" data-blik-fe data-total="<?php echo (int) $total; ?>">
		<div class="blik-fe__bar">
			<label class="blik-fe__search"><span class="dashicons dashicons-search" aria-hidden="true"></span><span class="blik-sr">Поиск по текстам</span><input type="search" data-fe-search placeholder="<?php echo esc_attr( 'Найти среди ' . $total . ' ' . blik_plural( $total, 'текста', 'текстов', 'текстов' ) . '…' ); ?>" autocomplete="off"></label>
			<label class="blik-switch" title="Поля, где текст отличается от исходного"><input type="checkbox" data-fe-filter="changed"><span class="blik-switch__ui" aria-hidden="true"></span><span>Изменённые <b class="blik-count is-ok" data-fe-chg><?php echo (int) $chg; ?></b></span></label>
			<label class="blik-switch" title="Поля, где ещё стоит заглушка"><input type="checkbox" data-fe-filter="ph" id="blik-only-ph"><span class="blik-switch__ui" aria-hidden="true"></span><span>Заглушки <b class="blik-count" data-fe-ph><?php echo (int) $ph; ?></b></span></label>
			<span class="blik-fe__spacer"></span>
			<button type="button" class="button blik-fe__toggle" data-fe-toggle>Развернуть все</button>
			<button type="button" class="button button-primary" data-fe-save><?php echo esc_html( (string) ( $opts['save_label'] ?? 'Сохранить' ) ); ?></button>
		</div>
		<?php echo blik_fe_help(); // phpcs:ignore WordPress.Security.EscapeOutput -- статичный HTML. ?>
		<p class="blik-fe__empty" data-fe-empty hidden>Ничего не нашлось. Попробуйте другое слово или выключите фильтры.</p>
		<div class="blik-fe__sections">
			<?php echo $out; // phpcs:ignore WordPress.Security.EscapeOutput -- поля собраны с экранированием в blik_fe_field(). ?>
		</div>
	</div>
	<?php
}

/* ---------- Экран страницы и проекта ---------- */

/** Блочный редактор выключен для страниц с видом и для проектов. */
add_filter(
	'use_block_editor_for_post',
	static function ( $use, $post ) {
		return ( $post && '' !== blik_fe_post_view( $post ) ) ? false : $use;
	},
	20,
	2
);
add_filter(
	'use_block_editor_for_post_type',
	static function ( $use, $type ) {
		return 'blik_case' === $type ? false : $use;
	},
	20,
	2
);

/** ID записи на экране редактирования. */
function blik_fe_screen_post_id(): int {
	// phpcs:disable WordPress.Security.NonceVerification -- только определяем экран.
	if ( isset( $_GET['post'] ) ) {
		return absint( $_GET['post'] );
	}
	return isset( $_POST['post_ID'] ) ? absint( $_POST['post_ID'] ) : 0;
	// phpcs:enable
}

// без редактора содержимого, картинки записи и произвольных полей: тексты — в блоке «Тексты страницы»
add_action(
	'load-post.php',
	static function () {
		$post = get_post( blik_fe_screen_post_id() );
		if ( ! $post || '' === blik_fe_post_view( $post ) ) {
			return;
		}
		foreach ( array( 'editor', 'thumbnail', 'custom-fields', 'comments', 'trackbacks', 'author', 'revisions', 'excerpt' ) as $feature ) {
			remove_post_type_support( $post->post_type, $feature );
		}
	}
);

add_action(
	'add_meta_boxes',
	static function ( $post_type, $post ) {
		if ( ! $post instanceof WP_Post || '' === blik_fe_post_view( $post ) ) {
			return;
		}
		add_meta_box( 'blik_fields', 'Тексты страницы', 'blik_fe_box', $post_type, 'normal', 'high' );
		remove_meta_box( 'postcustom', $post_type, 'normal' );
		remove_meta_box( 'commentstatusdiv', $post_type, 'normal' );
		remove_meta_box( 'commentsdiv', $post_type, 'normal' );
		remove_meta_box( 'authordiv', $post_type, 'normal' );
		remove_meta_box( 'slugdiv', $post_type, 'normal' );
	},
	10,
	2
);

/** Блок «Тексты страницы». */
function blik_fe_box( WP_Post $post ): void {
	$view      = blik_fe_post_view( $post );
	$overrides = get_post_meta( $post->ID, '_blik_fields', true );
	wp_nonce_field( 'blik_fields_' . $post->ID, 'blik_fields_nonce' );
	echo '<input type="hidden" name="blik_fields_title_was" value="' . esc_attr( $post->post_title ) . '">';
	blik_fe_editor(
		$view,
		is_array( $overrides ) ? $overrides : array(),
		array(
			'post'       => $post,
			'save_label' => 'publish' === $post->post_status ? 'Сохранить' : 'Сохранить черновик',
		)
	);
}

add_action(
	'save_post',
	static function ( $post_id, $post ) {
		if ( ! isset( $_POST['blik_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_fields_nonce'] ) ), 'blik_fields_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$view = blik_fe_post_view( $post );
		if ( '' === $view ) {
			return;
		}
		$submitted = isset( $_POST['blik_fields'] ) && is_array( $_POST['blik_fields'] ) ? wp_unslash( $_POST['blik_fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается в blik_fe_collect().
		$title_was = isset( $_POST['blik_fields_title_was'] ) ? sanitize_text_field( wp_unslash( $_POST['blik_fields_title_was'] ) ) : '';
		$existing  = get_post_meta( (int) $post_id, '_blik_fields', true );
		$new       = blik_fe_collect( $view, $submitted, is_array( $existing ) ? $existing : array(), $post, $title_was );
		if ( $new ) {
			update_post_meta( (int) $post_id, '_blik_fields', wp_slash( $new ) );
		} else {
			delete_post_meta( (int) $post_id, '_blik_fields' );
		}
	},
	10,
	2
);

/** Пояснение под заголовком. */
add_action(
	'edit_form_after_title',
	static function ( $post ) {
		$view = blik_fe_post_view( $post );
		if ( '' === $view ) {
			return;
		}
		if ( 'case' === $view ) {
			$text = 'Название проекта — это заголовок карточки в списке и на странице проекта.';
		} else {
			$text = 'Название видно только в админке. Тексты на сайте, включая главный заголовок, — в блоке «Тексты страницы» ниже.';
		}
		$url = get_permalink( $post );
		echo '<p class="blik-title-note"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span> ' . esc_html( $text );
		if ( 'publish' === $post->post_status && $url ) {
			echo ' <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Открыть на сайте ↗</a>';
		}
		echo '</p>';
	}
);

/** Шаблон страницы у страниц с видом не выбирается: вид задаёт тема. */
add_filter(
	'theme_page_templates',
	static function ( $templates, $theme, $post ) {
		return ( $post instanceof WP_Post && '' !== blik_fe_post_view( $post ) ) ? array() : $templates;
	},
	20,
	3
);

/** У главной страницы адрес не редактируется. */
add_filter(
	'get_sample_permalink_html',
	static function ( $html, $post_id ) {
		if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $post_id ) {
			return '<strong>Адрес:</strong> <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">' . esc_html( home_url( '/' ) ) . '</a> <span class="blik-muted">— главная страница</span>';
		}
		return $html;
	},
	10,
	2
);

/** Стили, скрипт и шрифты сайта (для предпросмотра) на экранах с полями. */
function blik_fe_enqueue(): void {
	blik_admin_assets();
	if ( function_exists( 'get_template_directory' ) && file_exists( get_template_directory() . '/assets/css/fonts.css' ) ) {
		wp_enqueue_style( 'blik-site-fonts', get_template_directory_uri() . '/assets/css/fonts.css', array(), (string) filemtime( get_template_directory() . '/assets/css/fonts.css' ) );
	}
}

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			$post = get_post();
			if ( $post && '' !== blik_fe_post_view( $post ) ) {
				blik_fe_enqueue();
			}
		}
		if ( 'toplevel_page_blik-globals' === $hook ) {
			blik_fe_enqueue();
		}
	}
);

/* ---------- «Общие блоки» ---------- */

/** Вкладки страницы «Общие блоки»: вид => [ подпись, опция ]. */
function blik_globals_tabs(): array {
	return array(
		'_global' => array( 'Шапка, подвал и заявка', 'blik_fields__global' ),
		'404'     => array( 'Страница 404', 'blik_fields_404' ),
	);
}

/** Страница «ПКБ БЛИК+ → Общие блоки». */
function blik_globals_page(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( 'Недостаточно прав.', 403 );
	}
	$tabs = blik_globals_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : '_global'; // phpcs:ignore WordPress.Security.NonceVerification -- выбор вкладки.
	$tab  = isset( $tabs[ $tab ] ) ? $tab : '_global';

	echo '<div class="wrap blik-wrap blik-wrap--wide">';
	blik_page_header( 'Общие блоки', 'Тексты, которые повторяются на всех страницах: шапка и меню, подвал, блок заявки и окно заявки. И страница «не найдено» (404).' );
	echo '<nav class="blik-tabs" aria-label="Общие блоки">';
	foreach ( $tabs as $key => $info ) {
		printf(
			'<a href="%1$s" class="blik-tabs__tab%2$s"%3$s>%4$s</a>',
			esc_url( admin_url( 'admin.php?page=blik-globals&tab=' . rawurlencode( $key ) ) ),
			$key === $tab ? ' is-active' : '',
			$key === $tab ? ' aria-current="page"' : '',
			esc_html( $info[0] )
		);
	}
	if ( '404' === $tab ) {
		echo '<a class="blik-tabs__link" href="' . esc_url( home_url( '/net-takoy-stranitsy-404/' ) ) . '" target="_blank" rel="noopener">Посмотреть страницу 404 ↗</a>';
	} else {
		echo '<a class="blik-tabs__link" href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">Открыть сайт ↗</a>';
	}
	echo '</nav>';

	$saved = get_option( $tabs[ $tab ][1], array() );
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="blik-fe-form" data-blik-fe-form>';
	wp_nonce_field( 'blik_globals' );
	echo '<input type="hidden" name="action" value="blik_save_globals"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	echo '<div class="blik-card blik-card--flush">';
	blik_fe_editor( $tab, is_array( $saved ) ? $saved : array() );
	echo '</div></form></div>';
}

add_action(
	'admin_post_blik_save_globals',
	static function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'Недостаточно прав.', 403 );
		}
		check_admin_referer( 'blik_globals' );
		$tabs = blik_globals_tabs();
		$tab  = isset( $_POST['tab'] ) ? sanitize_text_field( wp_unslash( $_POST['tab'] ) ) : '';
		if ( ! isset( $tabs[ $tab ] ) ) {
			wp_die( 'Неизвестный блок.', 400 );
		}
		$option    = $tabs[ $tab ][1];
		$submitted = isset( $_POST['blik_fields'] ) && is_array( $_POST['blik_fields'] ) ? wp_unslash( $_POST['blik_fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается в blik_fe_collect().
		$existing  = get_option( $option, array() );
		$new       = blik_fe_collect( $tab, $submitted, is_array( $existing ) ? $existing : array() );
		if ( $new ) {
			update_option( $option, $new, '_global' === $tab );
		} else {
			delete_option( $option );
		}
		$n = count( $new );
		blik_flash( 'Сохранено. ' . ( $n ? 'Изменено полей: ' . $n . '.' : 'Все тексты — исходные.' ) );
		wp_safe_redirect( admin_url( 'admin.php?page=blik-globals&tab=' . rawurlencode( $tab ) ) );
		exit;
	}
);

/* ---------- Панель администратора на сайте ---------- */

add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		if ( is_admin() ) {
			return;
		}
		$icon = '<span class="ab-icon dashicons dashicons-edit" aria-hidden="true" style="top:2px"></span>';
		if ( is_404() ) {
			if ( current_user_can( 'edit_pages' ) ) {
				$bar->add_node(
					array(
						'id'    => 'blik-edit',
						'title' => $icon . 'Редактировать тексты',
						'href'  => admin_url( 'admin.php?page=blik-globals&tab=404' ),
					)
				);
			}
			return;
		}
		$id = is_singular() ? (int) get_queried_object_id() : 0;
		if ( $id && '' !== blik_fe_post_view( $id ) && current_user_can( 'edit_post', $id ) ) {
			$bar->remove_node( 'edit' );
			$bar->add_node(
				array(
					'id'    => 'blik-edit',
					'title' => $icon . 'Редактировать тексты',
					'href'  => (string) get_edit_post_link( $id ),
				)
			);
		}
		if ( $bar->get_node( 'blik-edit' ) && current_user_can( 'edit_pages' ) ) {
			$bar->add_node(
				array(
					'parent' => 'blik-edit',
					'id'     => 'blik-edit-globals',
					'title'  => 'Шапка, подвал и заявка',
					'href'   => admin_url( 'admin.php?page=blik-globals' ),
				)
			);
		}
	},
	80
);
