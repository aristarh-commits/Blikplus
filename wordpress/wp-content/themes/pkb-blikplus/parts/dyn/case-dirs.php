<?php
/*
 * Решение: строка «Направления» в паспорте — ссылки на страницы направлений по тегам записи (метка wp:part case-dirs).
 * Теги, которых нет среди направлений, выводятся текстом; без тегов строки нет.
 */
defined( 'ABSPATH' ) || exit;

$blik_post = get_queried_object();
if ( ! $blik_post instanceof WP_Post ) {
	return;
}
$blik_c = blik_case_card( $blik_post );
if ( ! $blik_c['tags'] ) {
	return;
}
?>
      <div data-in><dt>Направления</dt><dd><?php echo blik_case_dir_links( $blik_c['tags'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- ссылки собраны с esc_url/esc_html ?></dd></div>
