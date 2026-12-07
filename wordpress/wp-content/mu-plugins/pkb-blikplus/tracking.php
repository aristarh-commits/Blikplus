<?php
/**
 * Счётчики и свой код на сайте: Яндекс Метрика (с целью «lead» при отправке заявки),
 * код администратора в <head> и в начало <body>.
 */

defined( 'ABSPATH' ) || exit;

/** Номер счётчика Метрики или пустая строка. */
function blik_metrika_id(): string {
	return preg_replace( '/\D+/', '', (string) blik_opt( 'metrika' ) ) ?? '';
}

/** Печатать ли счётчики (не в предпросмотре настройщика). */
function blik_tracking_enabled(): bool {
	return ! is_admin() && ! is_customize_preview() && ! is_robots() && ! is_feed();
}

add_action(
	'wp_head',
	static function () {
		if ( ! blik_tracking_enabled() ) {
			return;
		}
		$id = blik_metrika_id();
		if ( '' !== $id ) {
			// Стандартный код tag.js; цель «lead» — по событию blik:lead, которое шлёт форма после успешной отправки.
			?>
<!-- Yandex.Metrika counter -->
<script>
(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
m[i].l=1*new Date();
for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
ym(<?php echo (int) $id; ?>, "init", { clickmap: true, trackLinks: true, accurateTrackBounce: true, webvisor: true });
document.addEventListener("blik:lead", function () { try { ym(<?php echo (int) $id; ?>, "reachGoal", "lead"); } catch (e) {} });
</script>
<!-- /Yandex.Metrika counter -->
			<?php
		}
		$code = (string) blik_opt( 'head_code' );
		if ( '' !== trim( $code ) ) {
			echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- код администратора с правом unfiltered_html.
		}
	},
	20
);

add_action(
	'wp_body_open',
	static function () {
		if ( ! blik_tracking_enabled() ) {
			return;
		}
		$id = blik_metrika_id();
		if ( '' !== $id ) {
			echo '<noscript><div><img src="https://mc.yandex.ru/watch/' . (int) $id . '" style="position:absolute;left:-9999px" alt=""></div></noscript>' . "\n";
		}
		$code = (string) blik_opt( 'body_code' );
		if ( '' !== trim( $code ) ) {
			echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- код администратора с правом unfiltered_html.
		}
	},
	1
);
