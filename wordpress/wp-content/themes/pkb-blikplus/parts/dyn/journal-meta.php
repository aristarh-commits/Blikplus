<?php
/* Запись журнала: рубрика, дата, время чтения (метка wp:part journal-meta) */
defined( 'ABSPATH' ) || exit;
$blik_post = get_post( get_queried_object_id() );
if ( ! $blik_post ) {
	return;
}
$blik_kicker = blik_journal_kicker( $blik_post->ID );
?>
        <p class="jmeta" data-in="fade" style="--i:2"><?php if ( '' !== $blik_kicker ) : ?><span class="jtag"><?php echo esc_html( $blik_kicker ); ?></span><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $blik_post ) ); ?>"><?php echo esc_html( blik_journal_date( $blik_post ) ); ?></time><span><?php echo esc_html( blik_journal_minutes( $blik_post ) ); ?></span></p>
