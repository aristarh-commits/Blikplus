<?php
/* Запись журнала: анонс — «Отрывок» записи (метка wp:part journal-lead) */
defined( 'ABSPATH' ) || exit;
$blik_post = get_post( get_queried_object_id() );
if ( ! $blik_post || '' === trim( (string) $blik_post->post_excerpt ) ) {
	return;
}
?>
        <p class="lead jhero__lead" data-in style="--i:5"><?php echo blik_journal_excerpt( $blik_post ); // phpcs:ignore WordPress.Security.EscapeOutput -- esc_html + типограф. ?></p>
