<?php
/* Запись журнала: заголовок (метка wp:part journal-title внутри h1) */
defined( 'ABSPATH' ) || exit;
$blik_post = get_post( get_queried_object_id() );
if ( $blik_post ) {
	echo blik_journal_title_html( $blik_post ); // phpcs:ignore WordPress.Security.EscapeOutput -- esc_html + типограф.
}
