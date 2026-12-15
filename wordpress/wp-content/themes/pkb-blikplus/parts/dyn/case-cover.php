<?php
/*
 * Решение: световая обложка записи — как figure.ex-cover в site/cases/<slug>.html (метка wp:part case-cover).
 * Тип и зерно обложки, группа — из меты _blik_case; подпись справа — «Метка на обложке» или «Типовое решение».
 */
defined( 'ABSPATH' ) || exit;

$blik_post = get_queried_object();
if ( ! $blik_post instanceof WP_Post ) {
	return;
}
$blik_c = blik_case_card( $blik_post );
?>
    <figure class="ex-cover" data-in="scale">
      <div class="ex-cover__box" data-tilt="2">
        <svg data-cover="<?php echo esc_attr( $blik_c['cover'] ); ?>" data-seed="<?php echo esc_attr( $blik_c['seed'] ); ?>"></svg>
        <span class="ex-cover__hud ex-cover__hud--tl" aria-hidden="true"><i></i><?php echo esc_html( $blik_c['group_name'] ); ?></span>
        <span class="ex-cover__hud ex-cover__hud--br" aria-hidden="true"><?php echo esc_html( '' !== $blik_c['badge'] ? $blik_c['badge'] : 'Типовое решение' ); ?></span>
      </div>
    </figure>
