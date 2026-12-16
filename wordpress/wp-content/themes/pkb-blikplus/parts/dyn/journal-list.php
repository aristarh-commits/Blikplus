<?php
/* Журнал: лента записей, новые сверху (метка wp:part journal-list в site/journal.html). Обложка — сцена записи */
defined( 'ABSPATH' ) || exit;
$blik_all = blik_journal_posts();
if ( ! $blik_all ) :
	?>
      <p class="jempty">Записей пока нет&nbsp;— скоро появятся.</p>
	<?php
	return;
endif;
foreach ( $blik_all as $blik_p ) :
	$blik_scene  = blik_journal_scene( $blik_p->ID );
	$blik_kicker = blik_journal_kicker( $blik_p->ID );
	?>
      <article class="jcard jcard--<?php echo esc_attr( '' !== $blik_scene ? $blik_scene : 'glow' ); ?>" data-in>
        <div class="jcard__cover" aria-hidden="true">
<?php blik_journal_scene_html( $blik_p->ID ); ?>
        </div>
        <div class="jcard__body">
          <p class="jcard__meta"><?php if ( '' !== $blik_kicker ) : ?><span class="jtag"><?php echo esc_html( $blik_kicker ); ?></span><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $blik_p ) ); ?>"><?php echo esc_html( blik_journal_date( $blik_p ) ); ?></time></p>
          <h2 class="jcard__t"><a href="<?php echo esc_url( get_permalink( $blik_p ) ); ?>"><?php echo esc_html( get_the_title( $blik_p ) ); ?></a></h2>
<?php if ( '' !== trim( (string) $blik_p->post_excerpt ) ) : ?>
          <p class="jcard__x"><?php echo blik_journal_excerpt( $blik_p ); // phpcs:ignore WordPress.Security.EscapeOutput -- esc_html + типограф. ?></p>
<?php endif; ?>
          <p class="jcard__more"><span class="more"><span>Читать</span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></span></p>
        </div>
      </article>
<?php endforeach; ?>
