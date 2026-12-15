<?php
/*
 * Решение: блок «Что ещё делаем» — три других опубликованных решения, сначала из той же группы направлений
 * (метка wp:part cases-related в site/cases/<slug>.html). Номер карточки — её место в общем списке на странице «Решения».
 */
defined( 'ABSPATH' ) || exit;

$blik_cur   = get_queried_object();
$blik_cur   = $blik_cur instanceof WP_Post ? $blik_cur : null;
$blik_group = $blik_cur ? blik_case_card( $blik_cur )['group'] : '';
$blik_list  = array();
foreach ( blik_case_posts() as $blik_i => $blik_p ) {
	if ( $blik_cur && $blik_p->ID === $blik_cur->ID ) {
		continue;
	}
	$blik_card   = blik_case_card( $blik_p );
	$blik_list[] = array(
		'post' => $blik_p,
		'card' => $blik_card,
		'n'    => $blik_i + 1,
		'away' => $blik_card['group'] === $blik_group ? 0 : 1,
	);
}
usort( $blik_list, static fn( $a, $b ) => ( $a['away'] <=> $b['away'] ) ?: ( $a['n'] <=> $b['n'] ) );

foreach ( array_slice( $blik_list, 0, 3 ) as $blik_item ) :
	$blik_c = $blik_item['card'];
	?>
      <a class="pcard glass" href="<?php echo esc_url( get_permalink( $blik_item['post'] ) ); ?>" data-spot data-in style="--beam: var(--c<?php echo esc_attr( substr( $blik_c['group'], 1 ) ); ?>)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="<?php echo esc_attr( $blik_c['cover'] ); ?>" data-seed="<?php echo esc_attr( $blik_c['seed'] ); ?>"></svg><?php if ( '' !== $blik_c['badge'] ) : ?><span class="pcard__badge"><?php echo esc_html( $blik_c['badge'] ); ?></span><?php endif; ?></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label"><?php echo esc_html( sprintf( '%02d', $blik_item['n'] ) ); ?></span><span><?php echo esc_html( $blik_c['group_name'] ); ?></span></p>
          <h3><?php echo $blik_c['title']; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_kses без тегов ?></h3>
<?php if ( $blik_c['tags'] ) : ?>
          <ul class="pcard__tags"><?php foreach ( $blik_c['tags'] as $blik_tag ) : ?><li><?php echo esc_html( $blik_tag ); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
          <p class="pcard__foot"><span></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>
<?php endforeach; ?>
