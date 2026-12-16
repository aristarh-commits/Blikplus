<?php
/* Запись журнала: «Ещё в журнале» — следующая по ленте запись, у последней — первая (метка wp:part journal-next) */
defined( 'ABSPATH' ) || exit;
$blik_id   = (int) get_queried_object_id();
$blik_all  = blik_journal_posts();
$blik_ids  = wp_list_pluck( $blik_all, 'ID' );
$blik_pos  = array_search( $blik_id, $blik_ids, true );
$blik_next = null;
if ( count( $blik_all ) > 1 ) {
	$blik_next = false === $blik_pos ? $blik_all[0] : $blik_all[ ( $blik_pos + 1 ) % count( $blik_all ) ];
}
if ( ! $blik_next || $blik_next->ID === $blik_id ) {
	return;
}
$blik_kicker = blik_journal_kicker( $blik_next->ID );
?>
    <section class="jnext wrap" aria-label="Ещё в&nbsp;журнале">
      <p class="eyebrow jnext__eye">Ещё в&nbsp;журнале</p>
      <a class="jnext__card" href="<?php echo esc_url( get_permalink( $blik_next ) ); ?>" style="--beam: var(--c<?php echo esc_attr( blik_journal_beam( $blik_next->ID ) ); ?>)">
        <span class="jnext__meta"><?php if ( '' !== $blik_kicker ) : ?><span class="jtag"><?php echo esc_html( $blik_kicker ); ?></span><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $blik_next ) ); ?>"><?php echo esc_html( blik_journal_date( $blik_next ) ); ?></time></span>
        <span class="jnext__t"><?php echo esc_html( get_the_title( $blik_next ) ); ?></span>
        <svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg>
      </a>
    </section>
