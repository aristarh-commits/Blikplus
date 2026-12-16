<?php
/* Запись журнала: текст (метка wp:part journal-body). Текст очищен при сохранении (kses), метки контактов — подставлены */
defined( 'ABSPATH' ) || exit;
$blik_post = get_post( get_queried_object_id() );
if ( $blik_post ) {
	echo blik_journal_content( $blik_post ); // phpcs:ignore WordPress.Security.EscapeOutput -- содержимое записи.
}
