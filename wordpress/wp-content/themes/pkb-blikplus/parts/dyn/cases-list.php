<?php
/*
 * Решения: карточки опубликованных записей «Решение» (blik_case) для сетки на странице «Решения».
 * Разметка повторяет карточки a.pcard из site/cases.html (метка wp:part cases-list); карточка-приглашение
 * .pcard--ask остаётся в шаблоне страницы. Порядок — menu_order, затем дата (новые выше).
 * Данные карточки — blik_case_card() (inc/cases.php).
 */
defined( 'ABSPATH' ) || exit;

$blik_items = blik_case_posts();
if ( ! $blik_items ) {
	return;
}

$blik_n = 0;
foreach ( $blik_items as $blik_post ) {
	$blik_c     = blik_case_card( $blik_post );
	$blik_group = $blik_c['group'];
	$blik_cover = $blik_c['cover'];
	$blik_seed  = $blik_c['seed'];
	$blik_feat  = $blik_c['featured'];
	$blik_badge = $blik_c['badge'];
	$blik_sum   = $blik_c['summary'];
	$blik_cli   = $blik_c['client'];
	$blik_tags  = $blik_c['tags'];
	$blik_title = $blik_c['title'];
	++$blik_n;
	?>

      <a class="pcard<?php echo $blik_feat ? ' pcard--feat' : ''; ?> glass" href="<?php echo esc_url( get_permalink( $blik_post ) ); ?>" data-spot data-group="<?php echo esc_attr( $blik_group ); ?>" style="--beam: var(--c<?php echo esc_attr( substr( $blik_group, 1 ) ); ?>)">
        <div class="pcard__cover" data-tilt="<?php echo $blik_feat ? '3' : '4'; ?>"><svg data-cover="<?php echo esc_attr( $blik_cover ); ?>" data-seed="<?php echo esc_attr( $blik_seed ); ?>"></svg><?php if ( '' !== $blik_badge ) : ?><span class="pcard__badge"><?php echo esc_html( $blik_badge ); ?></span><?php endif; ?></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label"><?php echo esc_html( sprintf( '%02d', $blik_n ) ); ?></span><span><?php echo esc_html( $blik_c['group_name'] ); ?></span></p>
          <h3><?php echo $blik_title; // phpcs:ignore WordPress.Security.EscapeOutput -- очищено wp_kses без тегов ?></h3>
<?php if ( '' !== $blik_sum ) : ?>
          <p><?php echo $blik_sum; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?></p>
<?php endif; ?>
<?php if ( $blik_tags ) : ?>
          <ul class="pcard__tags"><?php foreach ( $blik_tags as $blik_tag ) : ?><li><?php echo esc_html( $blik_tag ); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
          <p class="pcard__foot"><span><?php if ( '' !== $blik_cli ) : ?>Заказчик: <?php echo $blik_cli; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?><?php endif; ?></span><?php if ( $blik_feat ) : ?><span class="pcard__go">Подробнее<span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></span><?php else : ?><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span><?php endif; ?></p>
        </div>
      </a>
<?php
}
